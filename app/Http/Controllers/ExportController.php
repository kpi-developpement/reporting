<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Utilisateur\DashboardController as UserDashboardController;
use App\Models\ExportBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;
use RuntimeException;
use SplFileObject;

class ExportController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA'];

    private const SOCIETES = ['kyntus', 'tesseo'];

    // Lignes par INSERT (5 colonnes/ligne → bien sous la limite de variables SQLite/MySQL).
    private const INSERT_CHUNK_SIZE = 200;

    private function requireAuthenticatedUser(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->is_active && in_array($user->role, ['admin', 'viewer'], true),
            403,
            'Accès non autorisé.'
        );
    }

    private function requireAdmin(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->is_active && $user->role === 'admin',
            403,
            'Cette action est réservée à l’administrateur.'
        );
    }

    /**
     * Vérifier et récupérer la société sélectionnée.
     */
    private function getSociete(Request $request): string
    {
        $societe = strtolower(trim((string) $request->query('societe', 'kyntus')));

        abort_unless(
            in_array($societe, self::SOCIETES, true),
            404,
            'Société invalide.'
        );

        // ADMIN voit les deux sociétés. UTILISATEUR voit uniquement
        // les sociétés autorisées par son compte.
        $user = auth()->user();
        if ($user && $user->role !== 'admin') {
            $allowed = $societe === 'kyntus'
                ? (bool) $user->can_kyntus
                : (bool) $user->can_tesseo;

            abort_unless($allowed, 403, 'Vous n’avez pas accès à cette société.');
        }

        return $societe;
    }

    /**
     * Liste des exports de la société sélectionnée.
     */
    public function index(Request $request)
    {
        $this->requireAuthenticatedUser();

        $societe = $this->getSociete($request);

        // Utilisateurs (non-admin) : nouvelle interface dédiée, en lecture seule.
        if (auth()->user()?->role !== 'admin') {
            return app(UserDashboardController::class)->show($request, $societe);
        }

        $allBatches = ExportBatch::query()
            ->where('societe', $societe)
            ->orderByDesc('created_at')
            ->get([
                'id',
                'societe',
                'type',
                'original_filename',
                'row_count',
                'total',
                'total_brut',
                'materiel',
                'cq',
                'mt_facture',
                'period_totals',
                'created_at',
            ]);

        // Anciens imports RACC : calcule une seule fois le matériel par période (puis enregistré en base).
        foreach ($allBatches as $b) {
            if ($b->type !== 'RACC') {
                continue;
            }

            $pt = is_array($b->period_totals) ? $b->period_totals : json_decode((string) $b->period_totals, true);
            $firstPeriod = is_array($pt) && ! empty($pt) ? reset($pt) : null;

            if (is_array($firstPeriod) && ! array_key_exists('materiel', $firstPeriod)) {
                $b->setAttribute('period_totals', $this->backfillPeriodMateriel((int) $b->id, $pt));
            }
        }

        $latest = $allBatches
            ->unique('type')
            ->keyBy('type');

        if (auth()->user()?->role === 'admin') {
            foreach ($latest as $batch) {
                if ($batch->type === 'RACC' && $batch->materiel === null) {
                    $batch->materiel = $this->backfillMateriel((int) $batch->id);
                }
            }
        }

        // L'historique et les archives sont réservés à ADMIN.
        $history = auth()->user()->role === 'admin'
            ? ExportBatch::query()
                ->where('societe', $societe)
                ->latest()
                ->paginate(15)
                ->appends(['societe' => $societe])
            : null;

        return view(
            'exports.index',
            compact('latest', 'history', 'allBatches', 'societe')
        );
    }

    /**
     * Importer un fichier dans la société sélectionnée.
     */
    public function store(Request $request)
    {
        $this->requireAdmin();

        set_time_limit(0);
        ini_set('memory_limit', '2048M');
        DB::connection()->disableQueryLog();

        $validated = $request->validate([
            'societe' => ['required', 'in:kyntus,tesseo'],
            'type' => ['required', 'in:RACC,SAV,PRESTA'],
            'file' => [
                'required',
                'file',
                'max:2097152',
                'extensions:csv,txt,xlsx,xls',
            ],
        ], [
            'societe.required' => 'Veuillez sélectionner une société.',
            'societe.in' => 'Société invalide.',
            'file.max' => 'Le fichier ne doit pas dépasser 2 Go.',
            'file.extensions' => 'Formats acceptés : CSV, TXT, XLSX ou XLS.',
            'file.uploaded' => "Le fichier n'a pas pu être envoyé. Vérifiez les limites PHP du serveur.",
        ]);

        $societe = $validated['societe'];

        $file = $request->file('file');

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        // Dossier séparé pour chaque société
        $path = $file->store(
            'exports/' . $societe . '/originals',
            'local'
        );

        if (!$path) {
            return back()->withErrors([
                'file' => 'Impossible de sauvegarder le fichier original.'
            ]);
        }

        $absolutePath = Storage::disk('local')->path($path);

        $batch = null;

        try {
            [$headers, $rows] = $this->readFile(
                $absolutePath,
                $extension
            );

            if (empty($headers)) {
                throw new RuntimeException(
                    'Le fichier est vide ou ne contient pas de ligne d’en-tête.'
                );
            }

            $totalIndex = $this->findHeaderIndex($headers, 'TOTAL');
            $brutIndex = $this->findHeaderIndex($headers, 'TOTAL_BRUT');

            if ($totalIndex === null || $brutIndex === null) {
                throw new RuntimeException(
                    'Les colonnes TOTAL et TOTAL_BRUT sont obligatoires.'
                );
            }

            $materielIndex = $this->findHeaderIndex($headers, 'MATERIEL');
            $materiel = 0.0;

            $periodIndex = $this->findPeriodIndex($headers);
            $periods = [];

            // Une seule transaction pour tout l'import : un seul commit disque au lieu
            // d'un par paquet de lignes (très rapide sur SQLite). Les calculs ne changent pas.
            DB::beginTransaction();

            $batch = ExportBatch::create([
                'societe' => $societe,
                'type' => $validated['type'],
                'original_filename' => $file->getClientOriginalName(),
                'stored_path' => $path,
                'imported_by' => auth()->id() ?? session('user_id'),
                'row_count' => 0,
                'total' => 0,
                'total_brut' => 0,
                // Ne pas envoyer NULL : la migration définit cq à 100 par défaut.
                'mt_facture' => null,
            ]);

            $total = 0.0;
            $totalBrut = 0.0;
            $rowCount = 0;
            $buffer = [];
            $now = now();

            foreach ($rows as $values) {
                $values = array_values($values);

                if ($this->isEmptyRow($values)) {
                    continue;
                }

                $data = [];

                foreach ($headers as $index => $header) {
                    $data[$header] = $values[$index] ?? null;
                }

                $rowTotal = $this->number($values[$totalIndex] ?? 0);
                $rowBrut = $this->number($values[$brutIndex] ?? 0);

                $total += $rowTotal;
                $totalBrut += $rowBrut;

                if ($materielIndex !== null) {
                    $materiel += $this->number($values[$materielIndex] ?? 0);
                }

                if ($periodIndex !== null) {
                    $p = trim((string) ($values[$periodIndex] ?? ''));

                    if ($p !== '') {
                        $periods[$p]['total'] =
                            ($periods[$p]['total'] ?? 0) + $rowTotal;

                        $periods[$p]['total_brut'] =
                            ($periods[$p]['total_brut'] ?? 0) + $rowBrut;

                        $periods[$p]['materiel'] =
                            ($periods[$p]['materiel'] ?? 0) +
                            ($materielIndex !== null ? $this->number($values[$materielIndex] ?? 0) : 0);
                    }
                }

                $rowCount++;

                $buffer[] = [
                    'export_batch_id' => $batch->id,
                    'row_number' => $rowCount,
                    'data' => json_encode(
                        $data,
                        JSON_UNESCAPED_UNICODE |
                        JSON_INVALID_UTF8_SUBSTITUTE |
                        JSON_PARTIAL_OUTPUT_ON_ERROR
                    ),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($buffer) >= self::INSERT_CHUNK_SIZE) {
                    DB::table('export_rows')->insert($buffer);
                    $buffer = [];
                }
            }

            if (!empty($buffer)) {
                DB::table('export_rows')->insert($buffer);
            }

            $batch->update([
                'row_count' => $rowCount,
                'total' => round($total, 2),
                'total_brut' => round($totalBrut, 2),
            ]);

            ksort($periods);

            foreach ($periods as $k => $v) {
                $periods[$k] = [
                    'total' => round($v['total'], 2),
                    'total_brut' => round($v['total_brut'], 2),
                    'materiel' => round($v['materiel'] ?? 0, 2),
                    'cq' => null,
                    'mt_facture' => null,
                ];
            }

            DB::table('export_batches')
                ->where('id', $batch->id)
                ->update([
                    'period_totals' => json_encode($periods),
                    'materiel' => round($materiel, 2),
                ]);

            DB::commit();

            return redirect()
                ->route('exports.index', ['societe' => $societe])
                ->with(
                    'success',
                    "Import {$validated['type']} terminé pour " .
                    strtoupper($societe) .
                    " : {$rowCount} lignes archivées."
                );

        } catch (Throwable $e) {

            // Si la connexion est perdue (ex. paquet trop gros), rollBack() lève elle-même une
            // exception : on l'attrape pour afficher la vraie cause au lieu d'une page 500.
            while (DB::transactionLevel() > 0) {
                try {
                    DB::rollBack();
                } catch (Throwable $rollbackError) {
                    report($rollbackError);
                    break;
                }
            }

            try {
                if ($batch) {
                    DB::table('export_rows')
                        ->where('export_batch_id', $batch->id)
                        ->delete();

                    $batch->delete();
                }
            } catch (Throwable $cleanupError) {
                report($cleanupError);
            }

            try {
                Storage::disk('local')->delete($path);
            } catch (Throwable $storageError) {
                report($storageError);
            }

            report($e);

            return redirect()
                ->route('exports.index', ['societe' => $societe])
                ->withErrors([
                    'file' => 'Import impossible : ' . $e->getMessage()
                ]);
        }
    }

    /**
     * Enregistrer CQ et montant facturé uniquement pour la période sélectionnée.
     */
    public function saveCalc(Request $request, ExportBatch $batch)
    {
        $this->requireAdmin();

        $clean = fn ($v) => str_replace(
            [' ', "\xc2\xa0", "\xe2\x80\xaf"],
            '',
            (string) $v
        );

        $request->merge([
            'cq' => $clean($request->input('cq')),
            'mt_facture' => $clean($request->input('mt_facture')),
        ]);

        $data = $request->validate([
            'cq' => [
                'nullable',
                'regex:/^\d{1,3}([.,]\d{1,2})?$/'
            ],
            'mt_facture' => [
                'nullable',
                'regex:/^\d{1,13}([.,]\d{1,2})?$/'
            ],
            'period_key' => [
                'nullable',
                'string',
                'max:20',
            ],
        ], [
            'cq.regex' => 'Le CQ doit être un pourcentage valide (ex. 105 ou 102,5).',
            'mt_facture.regex' => 'Le montant facturé doit être un nombre positif (ex. 650000 ou 650000,50).',
        ]);

        $cqVal = ($data['cq'] ?? '') === ''
            ? null
            : (float) str_replace(',', '.', $data['cq']);

        if ($batch->type === 'PRESTA') {
            // PRESTA n'utilise pas de CQ spécifique : conserver la valeur par défaut.
            $cqVal = 100;
        }

        $mtFacVal = ($data['mt_facture'] ?? '') === ''
            ? null
            : (float) str_replace(',', '.', $data['mt_facture']);

        $periodKey = trim((string) ($data['period_key'] ?? ''));

        $pt = is_array($batch->period_totals)
            ? $batch->period_totals
            : json_decode((string) $batch->period_totals, true);

        if (!is_array($pt)) {
            $pt = [];
        }

        $update = [];

        if (preg_match('/^M-(20\d{2})-(\d{1,2})$/', $periodKey, $pm)) {
            $targetYr = (int) $pm[1];
            $targetMo = (int) $pm[2];
            $batchYear = $batch->created_at ? (int) $batch->created_at->format('Y') : (int) date('Y');

            if (!empty($pt)) {
                $matchedKey = null;

                foreach ($pt as $k => $v) {
                    $kStr = trim((string) $k);
                    $yr = $batchYear;
                    $mo = null;

                    if (preg_match('/(20\d{2})[-_\/\s]+M?[-_]?(\d{1,2})\b/i', $kStr, $m)) {
                        $yr = (int) $m[1];
                        $mo = (int) $m[2];
                    } elseif (preg_match('/\b(\d{1,2})[-_\/\s]+(20\d{2})\b/', $kStr, $m)) {
                        $mo = (int) $m[1];
                        $yr = (int) $m[2];
                    } elseif (preg_match('/M[-_\s]?(\d{1,2})\b/i', $kStr, $m)) {
                        $mo = (int) $m[1];
                    }

                    if ($yr === $targetYr && $mo === $targetMo) {
                        $matchedKey = $k;
                        break;
                    }
                }

                if ($matchedKey === null) {
                    $matchedKey = sprintf('%04d-M%02d', $targetYr, $targetMo);
                    $pt[$matchedKey] = [
                        'total' => 0,
                        'total_brut' => 0,
                        'materiel' => 0,
                    ];
                }

                $pt[$matchedKey]['cq'] = $cqVal;
                $pt[$matchedKey]['mt_facture'] = $mtFacVal;

                $update['period_totals'] = json_encode($pt);
            } else {
                // Fichier importé sans colonne PERIODE (un seul mois dans le batch).
                $update['cq'] = $cqVal;
                $update['mt_facture'] = $mtFacVal;
            }
        } elseif (preg_match('/^Y-(20\d{2})$/', $periodKey)) {
            $existingY = is_array($pt[$periodKey] ?? null) ? $pt[$periodKey] : [];
            $pt[$periodKey] = [
                'total' => (float) ($existingY['total'] ?? 0),
                'total_brut' => (float) ($existingY['total_brut'] ?? 0),
                'materiel' => (float) ($existingY['materiel'] ?? 0),
                'cq' => $cqVal,
                'mt_facture' => $mtFacVal,
            ];
            $update['period_totals'] = json_encode($pt);
        } else {
            $update['cq'] = $cqVal;
            $update['mt_facture'] = $mtFacVal;
        }

        if (!empty($update)) {
            DB::table('export_batches')
                ->where('id', $batch->id)
                ->where('societe', $batch->societe)
                ->update($update);
        }

        $redirectParams = ['societe' => $batch->societe];
        if ($periodKey !== '') {
            $redirectParams['period'] = $periodKey;
        }

        return redirect()
            ->route('exports.index', $redirectParams)
            ->with('success', "Calcul {$batch->type} enregistré.");
    }

    /**
     * Calcul du matériel pour les anciens exports.
     */
    private function backfillMateriel(int $batchId): float
    {
        $sum = 0.0;

        DB::table('export_rows')
            ->where('export_batch_id', $batchId)
            ->orderBy('id')
            ->chunk(1000, function ($rows) use (&$sum) {
                foreach ($rows as $row) {
                    $data = json_decode($row->data, true);

                    if (!is_array($data)) {
                        continue;
                    }

                    foreach ($data as $k => $v) {
                        if (strtoupper(trim((string) $k)) === 'MATERIEL') {
                            $sum += $this->number($v);
                            break;
                        }
                    }
                }
            });

        $sum = round($sum, 2);

        DB::table('export_batches')
            ->where('id', $batchId)
            ->update(['materiel' => $sum]);

        return $sum;
    }

    /**
     * Matériel par période pour les anciens exports RACC (period_totals sans « materiel »).
     */
    private function backfillPeriodMateriel(int $batchId, array $periods): array
    {
        set_time_limit(0);

        $sums = [];

        DB::table('export_rows')
            ->where('export_batch_id', $batchId)
            ->orderBy('id')
            ->chunk(1000, function ($rows) use (&$sums) {
                foreach ($rows as $row) {
                    $data = json_decode($row->data, true);

                    if (! is_array($data)) {
                        continue;
                    }

                    $period = null;
                    $mat = 0.0;

                    foreach ($data as $k => $v) {
                        $h = str_replace(['é', 'è'], 'e', strtolower(trim((string) $k)));

                        if ($period === null && in_array($h, ['periode', 'period'], true)) {
                            $period = trim((string) $v);
                        } elseif (strtoupper(trim((string) $k)) === 'MATERIEL') {
                            $mat = $this->number($v);
                        }
                    }

                    if ($period !== null && $period !== '') {
                        $sums[$period] = ($sums[$period] ?? 0) + $mat;
                    }
                }
            });

        foreach ($periods as $k => $v) {
            if (is_array($v)) {
                $periods[$k]['materiel'] = round($sums[$k] ?? 0, 2);
            }
        }

        DB::table('export_batches')
            ->where('id', $batchId)
            ->update(['period_totals' => json_encode($periods)]);

        return $periods;
    }

    /**
     * Afficher les détails d'un export.
     */
    public function show(ExportBatch $batch)
    {
        // Les archives détaillées sont réservées à ADMIN.
        $this->requireAdmin();

        $rows = $batch->rows()
            ->orderBy('row_number')
            ->paginate(50);

        $firstRow = $rows->first();

        $columns = $firstRow && is_array($firstRow->data)
            ? array_keys($firstRow->data)
            : [];

        $societe = $batch->societe;

        return view(
            'exports.show',
            compact('batch', 'rows', 'columns', 'societe')
        );
    }

    /**
     * Télécharger le fichier original.
     */
    public function downloadOriginal(ExportBatch $batch)
    {
        $this->requireAdmin();

        abort_unless(
            $batch->stored_path &&
            Storage::disk('local')->exists($batch->stored_path),
            404
        );

        return Storage::disk('local')->download(
            $batch->stored_path,
            $batch->original_filename
        );
    }

    private function readFile(
        string $path,
        string $extension
    ): array {
        if (in_array($extension, ['csv', 'txt'], true)) {
            $handle = new SplFileObject($path, 'r');

            $handle->setFlags(
                SplFileObject::READ_CSV |
                SplFileObject::SKIP_EMPTY
            );

            $handle->setCsvControl(';', '"', '\\');

            $first = $handle->fgetcsv();

            if (!$first || count($first) <= 1) {
                $handle->rewind();
                $handle->setCsvControl(',', '"', '\\');
                $first = $handle->fgetcsv();
            }

            $headers = $this->uniqueHeaders($first ?: []);

            $generator = (function () use ($handle) {
                while (!$handle->eof()) {
                    $line = $handle->fgetcsv();

                    if (
                        $line !== false &&
                        $line !== [null] &&
                        $line !== null
                    ) {
                        yield $line;
                    }
                }
            })();

            return [$headers, $generator];
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);

        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet();

        $highestColumn = $sheet->getHighestDataColumn();

        $highestColumnIndex =
            \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString(
                $highestColumn
            );

        $headerValues = [];

        for ($column = 1; $column <= $highestColumnIndex; $column++) {
            $headerValues[] = $sheet->getCell([$column, 1])->getValue();
        }

        $headers = $this->uniqueHeaders($headerValues);

        $generator = (function () use (
            $sheet,
            $highestColumnIndex,
            $spreadsheet
        ) {
            try {
                $highestRow = $sheet->getHighestDataRow();

                for ($rowNumber = 2; $rowNumber <= $highestRow; $rowNumber++) {
                    $values = [];

                    for (
                        $column = 1;
                        $column <= $highestColumnIndex;
                        $column++
                    ) {
                        $values[] = $sheet
                            ->getCell([$column, $rowNumber])
                            ->getFormattedValue();
                    }

                    yield $values;
                }
            } finally {
                $spreadsheet->disconnectWorksheets();
            }
        })();

        return [$headers, $generator];
    }

    private function findPeriodIndex(array $headers): ?int
    {
        foreach ($headers as $index => $header) {
            $h = strtolower(trim((string) $header));
            $h = str_replace(['é', 'è'], 'e', $h);

            if (in_array($h, ['periode', 'period'], true)) {
                return $index;
            }
        }

        return null;
    }

    private function uniqueHeaders(array $headers): array
    {
        $seen = [];
        $result = [];

        foreach ($headers as $index => $header) {
            $name = trim((string) $header);

            if ($index === 0) {
                $name = preg_replace('/^\xEF\xBB\xBF/', '', $name);
            }

            if ($name === '') {
                $name = 'COLONNE_' . ($index + 1);
            }

            $seen[$name] = ($seen[$name] ?? 0) + 1;

            $result[] = $seen[$name] === 1
                ? $name
                : $name . '__' . $seen[$name];
        }

        return $result;
    }

    private function findHeaderIndex(
        array $headers,
        string $name
    ): ?int {
        foreach ($headers as $index => $header) {
            if (strtoupper(trim($header)) === $name) {
                return $index;
            }
        }

        return null;
    }

    private function number(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = trim((string) $value);

        $value = str_replace(
            [' ', "\xc2\xa0", "\xe2\x80\xaf"],
            '',
            $value
        );

        if (
            str_contains($value, ',') &&
            str_contains($value, '.')
        ) {
            $value = strrpos($value, ',') > strrpos($value, '.')
                ? str_replace(',', '.', str_replace('.', '', $value))
                : str_replace(',', '', $value);
        } else {
            $value = str_replace(',', '.', $value);
        }

        return is_numeric($value) ? (float) $value : 0.0;
    }

    private function isEmptyRow(array $values): bool
    {
        foreach ($values as $value) {
            if (
                $value !== null &&
                trim((string) $value) !== ''
            ) {
                return false;
            }
        }

        return true;
    }
}