<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Utilisateur\DashboardController as UserDashboardController;
use App\Models\ExportBatch;
use App\Support\XlsxStreamReader;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use SplFileObject;
use Throwable;

class ExportController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA'];

    private const SOCIETES = ['kyntus', 'tesseo'];

    // JSON tolérant : un accent mal encodé ne doit jamais vider period_totals (cause d'erreurs sur RACC).
    private const JSON_SAFE = JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR;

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

    private function getSociete(Request $request): string
    {
        $societe = strtolower(trim((string) $request->query('societe', 'kyntus')));

        abort_unless(
            in_array($societe, self::SOCIETES, true),
            404,
            'Société invalide.'
        );

        $user = auth()->user();
        if ($user && $user->role !== 'admin') {
            $allowed = $societe === 'kyntus'
                ? (bool) $user->can_kyntus
                : (bool) $user->can_tesseo;

            abort_unless($allowed, 403, 'Vous n’avez pas accès à cette société.');
        }

        return $societe;
    }

    public function index(Request $request)
    {
        $this->requireAuthenticatedUser();

        $societe = $this->getSociete($request);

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

        foreach ($allBatches as $b) {
            if ($b->type !== 'RACC') {
                continue;
            }

            $pt = is_array($b->period_totals) ? $b->period_totals : json_decode((string) $b->period_totals, true);
            $firstPeriod = is_array($pt) && !empty($pt) ? reset($pt) : null;

            if (is_array($firstPeriod) && !array_key_exists('materiel', $firstPeriod)) {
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

    public function store(Request $request)
    {
        $this->requireAdmin();

        $t0 = microtime(true);

        // Gros fichiers RACC : pas de limite de temps, et on continue même si le navigateur coupe.
        @set_time_limit(0);
        @ini_set('max_execution_time', '0');
        @ini_set('memory_limit', '2048M');
        @ignore_user_abort(true);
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
        $extension = strtolower($file->getClientOriginalExtension());

        $path = $file->store(
            'exports/' . $societe . '/originals',
            'local'
        );

        if (!$path) {
            return back()->withErrors([
                'file' => 'Impossible de sauvegarder le fichier original.',
            ]);
        }

        $absolutePath = Storage::disk('local')->path($path);
        $batch = null;
        $importDone = false;

        // Si PHP meurt (erreur fatale, mémoire...), le catch ne passe pas : on nettoie ici et on log la vraie cause.
        register_shutdown_function(function () use (&$batch, &$importDone, $path) {
            if ($importDone) {
                return;
            }

            $err = error_get_last();
            if ($err && in_array($err['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE], true)) {
                Log::error('Import interrompu (erreur fatale) : ' . $err['message'] . ' @ ' . $err['file'] . ':' . $err['line']);
            }

            try {
                while (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
                if ($batch) {
                    DB::table('export_rows')->where('export_batch_id', $batch->id)->delete();
                    DB::table('export_batches')->where('id', $batch->id)->delete();
                }
                Storage::disk('local')->delete($path);
            } catch (Throwable $e) {
                // rien de plus à faire
            }
        });

        try {
            [$headers, $rows] = $this->readFile($absolutePath, $extension);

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
            $periodIndex = $this->findPeriodIndex($headers);

            $headerCount = count($headers);
            $driver = DB::getDriverName();
            $chunkSize = $driver === 'sqlite' ? 190 : 300;

            // Accélère fortement SQLite sur Windows (évite le blocage du journal disque)
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA journal_mode = WAL');
                DB::statement('PRAGMA synchronous = NORMAL');
                DB::statement('PRAGMA temp_store = MEMORY');
                DB::statement('PRAGMA cache_size = -200000');
            }

            if ($driver === 'mysql' || $driver === 'mariadb') {
                // Insertions en masse plus rapides (session courante uniquement)
                DB::statement('SET unique_checks = 0');
                DB::statement('SET foreign_key_checks = 0');
            }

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
                'mt_facture' => null,
            ]);

            $total = 0.0;
            $totalBrut = 0.0;
            $materiel = 0.0;
            $periods = [];
            $rowCount = 0;
            $buffer = [];
            $now = now()->format('Y-m-d H:i:s');
            $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR;

            foreach ($rows as $values) {
                if (!is_array($values)) {
                    continue;
                }

                $values = array_values($values);
                $data = [];
                $isEmpty = true;

                for ($i = 0; $i < $headerCount; $i++) {
                    $val = $values[$i] ?? null;

                    if ($isEmpty && $val !== null && trim((string) $val) !== '') {
                        $isEmpty = false;
                    }

                    $data[$headers[$i]] = $val;
                }

                if ($isEmpty) {
                    continue;
                }

                $rowTotal = $this->number($values[$totalIndex] ?? 0);
                $rowBrut = $this->number($values[$brutIndex] ?? 0);
                $rowMat = $materielIndex !== null ? $this->number($values[$materielIndex] ?? 0) : 0.0;

                $total += $rowTotal;
                $totalBrut += $rowBrut;
                $materiel += $rowMat;

                if ($periodIndex !== null) {
                    $p = trim((string) ($values[$periodIndex] ?? ''));

                    if ($p !== '') {
                        if (!isset($periods[$p])) {
                            $periods[$p] = ['total' => 0.0, 'total_brut' => 0.0, 'materiel' => 0.0];
                        }

                        $periods[$p]['total'] += $rowTotal;
                        $periods[$p]['total_brut'] += $rowBrut;
                        $periods[$p]['materiel'] += $rowMat;
                    }
                }

                $rowCount++;

                if ($rowCount % 20000 === 0) {
                    Log::info("Import {$validated['type']} ({$societe}) : {$rowCount} lignes... (" . round(microtime(true) - $t0) . "s)");
                }

                $buffer[] = [
                    'export_batch_id' => $batch->id,
                    'row_number' => $rowCount,
                    'data' => json_encode($data, $jsonFlags),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($buffer) >= $chunkSize) {
                    DB::table('export_rows')->insert($buffer);
                    $buffer = [];
                }
            }

            if (!empty($buffer)) {
                DB::table('export_rows')->insert($buffer);
                $buffer = [];
            }

            ksort($periods);

            foreach ($periods as $k => $v) {
                $periods[$k] = [
                    'total' => round($v['total'], 2),
                    'total_brut' => round($v['total_brut'], 2),
                    'materiel' => round($v['materiel'], 2),
                    'cq' => null,
                    'mt_facture' => null,
                    'bonus_pct' => null,
                    'bonus_mt_facture' => null,
                ];
            }

            DB::table('export_batches')
                ->where('id', $batch->id)
                ->update([
                    'row_count' => $rowCount,
                    'total' => round($total, 2),
                    'total_brut' => round($totalBrut, 2),
                    'materiel' => round($materiel, 2),
                    'period_totals' => json_encode($periods, self::JSON_SAFE),
                    'updated_at' => $now,
                ]);

            DB::commit();
            $importDone = true;

            $elapsed = round(microtime(true) - $t0, 2);
            Log::info("Import {$validated['type']} ({$societe}) terminé en {$elapsed}s : {$rowCount} lignes.");

            return redirect()
                ->route('exports.index', ['societe' => $societe])
                ->with(
                    'success',
                    "Import {$validated['type']} terminé en {$elapsed}s pour " .
                    strtoupper($societe) .
                    " : {$rowCount} lignes archivées."
                );
        } catch (Throwable $e) {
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

            $importDone = true;
            report($e);

            return redirect()
                ->route('exports.index', ['societe' => $societe])
                ->withErrors([
                    'file' => 'Import impossible : ' . $e->getMessage(),
                ]);
        }
    }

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
                'regex:/^\d{1,3}([.,]\d{1,2})?$/',
            ],
            'mt_facture' => [
                'nullable',
                'regex:/^\d{1,13}([.,]\d{1,2})?$/',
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

                $update['period_totals'] = json_encode($pt, self::JSON_SAFE);
            } else {
                $update['cq'] = $cqVal;
                $update['mt_facture'] = $mtFacVal;
            }
        } elseif (preg_match('/^Y-(20\d{2})$/', $periodKey)) {
            $existingY = is_array($pt[$periodKey] ?? null) ? $pt[$periodKey] : [];
            $pt[$periodKey] = array_merge($existingY, [
                'total' => (float) ($existingY['total'] ?? 0),
                'total_brut' => (float) ($existingY['total_brut'] ?? 0),
                'materiel' => (float) ($existingY['materiel'] ?? 0),
                'cq' => $cqVal,
                'mt_facture' => $mtFacVal,
            ]);
            $update['period_totals'] = json_encode($pt, self::JSON_SAFE);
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

    public function saveBonus(Request $request, ExportBatch $batch)
    {
        $this->requireAdmin();

        $clean = fn ($v) => str_replace(
            [' ', "\xc2\xa0", "\xe2\x80\xaf"],
            '',
            (string) $v
        );

        $request->merge([
            'bonus_pct' => $clean($request->input('bonus_pct')),
            'bonus_mt_facture' => $clean($request->input('bonus_mt_facture')),
        ]);

        $data = $request->validate([
            'bonus_pct' => [
                'nullable',
                'regex:/^\d{1,3}([.,]\d{1,2})?$/',
            ],
            'bonus_mt_facture' => [
                'nullable',
                'regex:/^\d{1,13}([.,]\d{1,2})?$/',
            ],
            'period_key' => [
                'nullable',
                'string',
                'max:20',
            ],
        ], [
            'bonus_pct.regex' => 'Le Bonus doit être un pourcentage valide (ex. 5 ou 2,5).',
            'bonus_mt_facture.regex' => 'Le montant facturé doit être un nombre positif (ex. 15000 ou 15000,50).',
        ]);

        $bonusPct = ($data['bonus_pct'] ?? '') === ''
            ? null
            : (float) str_replace(',', '.', $data['bonus_pct']);

        $bonusFac = ($data['bonus_mt_facture'] ?? '') === ''
            ? null
            : (float) str_replace(',', '.', $data['bonus_mt_facture']);

        $periodKey = trim((string) ($data['period_key'] ?? ''));

        $pt = is_array($batch->period_totals)
            ? $batch->period_totals
            : json_decode((string) $batch->period_totals, true);

        if (!is_array($pt)) {
            $pt = [];
        }

        if (preg_match('/^M-(20\d{2})-(\d{1,2})$/', $periodKey, $pm)) {
            $targetYr = (int) $pm[1];
            $targetMo = (int) $pm[2];
            $batchYear = $batch->created_at ? (int) $batch->created_at->format('Y') : (int) date('Y');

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
                    'cq' => null,
                    'mt_facture' => null,
                ];
            }

            $pt[$matchedKey]['bonus_pct'] = $bonusPct;
            $pt[$matchedKey]['bonus_mt_facture'] = $bonusFac;
        } elseif (preg_match('/^Y-(20\d{2})$/', $periodKey)) {
            $existingY = is_array($pt[$periodKey] ?? null) ? $pt[$periodKey] : [];
            $pt[$periodKey] = array_merge($existingY, [
                'total' => (float) ($existingY['total'] ?? 0),
                'total_brut' => (float) ($existingY['total_brut'] ?? 0),
                'materiel' => (float) ($existingY['materiel'] ?? 0),
                'bonus_pct' => $bonusPct,
                'bonus_mt_facture' => $bonusFac,
            ]);
        } else {
            $pt['_global_bonus'] = [
                'bonus_pct' => $bonusPct,
                'bonus_mt_facture' => $bonusFac,
            ];
        }

        DB::table('export_batches')
            ->where('id', $batch->id)
            ->where('societe', $batch->societe)
            ->update([
                'period_totals' => json_encode($pt, self::JSON_SAFE),
            ]);

        $redirectParams = ['societe' => $batch->societe];
        if ($periodKey !== '') {
            $redirectParams['period'] = $periodKey;
        }

        return redirect()
            ->route('exports.index', $redirectParams)
            ->with('success', "Bonus {$batch->type} enregistré.");
    }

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

    private function backfillPeriodMateriel(int $batchId, array $periods): array
    {
        @set_time_limit(0);

        $sums = [];

        DB::table('export_rows')
            ->where('export_batch_id', $batchId)
            ->orderBy('id')
            ->chunk(1000, function ($rows) use (&$sums) {
                foreach ($rows as $row) {
                    $data = json_decode($row->data, true);

                    if (!is_array($data)) {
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
            ->update(['period_totals' => json_encode($periods, self::JSON_SAFE)]);

        return $periods;
    }

    public function show(ExportBatch $batch)
    {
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

    private function readFile(string $path, string $extension): array
    {
        if (in_array($extension, ['csv', 'txt'], true)) {
            $handle = new SplFileObject($path, 'r');
            $handle->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY);
            $handle->setCsvControl(';', '"', '\\');

            $first = $handle->fgetcsv();

            if (!$first || count($first) <= 1) {
                $handle->rewind();
                $handle->setCsvControl(',', '"', '\\');
                $first = $handle->fgetcsv();
            }

            $headers = $this->uniqueHeaders($this->csvToUtf8($first ?: []));

            $generator = (function () use ($handle) {
                while (!$handle->eof()) {
                    $line = $handle->fgetcsv();

                    if ($line !== false && $line !== [null] && $line !== null) {
                        yield $this->csvToUtf8($line);
                    }
                }
            })();

            return [$headers, $generator];
        }

        // Lecteur XLSX maison (XMLReader) : ~5x plus rapide qu'OpenSpout. En cas de souci => repli OpenSpout.
        if ($extension === 'xlsx') {
            try {
                return XlsxStreamReader::open($path);
            } catch (Throwable $e) {
                Log::warning('Lecteur XLSX rapide indisponible, repli OpenSpout : ' . $e->getMessage());
            }
        }

        // Lecture XLSX en streaming via OpenSpout (rapide et très faible en RAM)
        if ($extension === 'xlsx' && class_exists(\OpenSpout\Reader\XLSX\Reader::class)) {
            $reader = new \OpenSpout\Reader\XLSX\Reader();
            $reader->open($path);

            $sheetIterator = $reader->getSheetIterator();
            $sheetIterator->rewind();

            if (!$sheetIterator->valid()) {
                $reader->close();
                return [[], []];
            }

            $sheet = $sheetIterator->current();
            $rowIterator = $sheet->getRowIterator();
            $rowIterator->rewind();

            if (!$rowIterator->valid()) {
                $reader->close();
                return [[], []];
            }

            $headers = $this->uniqueHeaders($rowIterator->current()->toArray());
            $rowIterator->next();

            $generator = (function () use ($rowIterator, $reader) {
                try {
                    while ($rowIterator->valid()) {
                        $values = $rowIterator->current()->toArray();

                        foreach ($values as $idx => $val) {
                            if ($val instanceof DateTimeInterface) {
                                $values[$idx] = $val->format('d/m/Y');
                            }
                        }

                        yield $values;
                        $rowIterator->next();
                    }
                } finally {
                    $reader->close();
                }
            })();

            return [$headers, $generator];
        }

        // Fallback PhpSpreadsheet par blocs pour .xls
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);

        if (method_exists($reader, 'setReadEmptyCells')) {
            $reader->setReadEmptyCells(false);
        }

        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $highestColumn = $sheet->getHighestDataColumn();

        $headerRow = $sheet->rangeToArray(
            "A1:{$highestColumn}1",
            null,
            false,
            false,
            false
        )[0] ?? [];

        $headers = $this->uniqueHeaders($headerRow);

        $generator = (function () use ($sheet, $highestColumn, $spreadsheet) {
            try {
                $highestRow = $sheet->getHighestDataRow();
                $blockSize = 500;

                for ($startRow = 2; $startRow <= $highestRow; $startRow += $blockSize) {
                    $endRow = min($startRow + $blockSize - 1, $highestRow);

                    $rowsChunk = $sheet->rangeToArray(
                        "A{$startRow}:{$highestColumn}{$endRow}",
                        null,
                        false,
                        false,
                        false
                    );

                    foreach ($rowsChunk as $offset => $values) {
                        $rowNumber = $startRow + $offset;

                        foreach ($values as $colIdx => $val) {
                            if (is_string($val) && str_starts_with($val, '=')) {
                                $cell = $sheet->getCell([$colIdx + 1, $rowNumber]);
                                $cached = $cell->getOldCalculatedValue();
                                $values[$colIdx] = $cached !== null ? $cached : $cell->getCalculatedValue();
                            }
                        }

                        yield $values;
                    }

                    unset($rowsChunk);
                }
            } finally {
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
                gc_collect_cycles();
            }
        })();

        return [$headers, $generator];
    }

    // CSV enregistré par Excel en Windows-1252 : on convertit en UTF-8 (accents corrects).
    private function csvToUtf8(array $cells): array
    {
        foreach ($cells as $i => $v) {
            if (is_string($v) && $v !== '' && !mb_check_encoding($v, 'UTF-8')) {
                $cells[$i] = mb_convert_encoding($v, 'UTF-8', 'Windows-1252');
            }
        }

        return $cells;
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
        // Supprime les colonnes vides à droite du fichier Excel
        while (!empty($headers) && trim((string) end($headers)) === '') {
            array_pop($headers);
        }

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

    private function findHeaderIndex(array $headers, string $name): ?int
    {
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
        $value = str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf"], '', $value);

        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = strrpos($value, ',') > strrpos($value, '.')
                ? str_replace(',', '.', str_replace('.', '', $value))
                : str_replace(',', '', $value);
        } else {
            $value = str_replace(',', '.', $value);
        }

        return is_numeric($value) ? (float) $value : 0.0;
    }
}