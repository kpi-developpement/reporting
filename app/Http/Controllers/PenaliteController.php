<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

/**
 * Pénalités mensuelles : import du classeur « DATA PENA KYNTUS », affichage par feuille
 * (colonnes orange uniquement), commentaires KYNTUS saisis dans l'application et
 * carte du total des pénalités.
 */
class PenaliteController extends Controller
{
    private const MONTHS_FR = [
        '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
        '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
        '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre',
    ];

    private const MONTHS_ASCII = [
        'janvier' => '01', 'fevrier' => '02', 'mars' => '03', 'avril' => '04',
        'mai' => '05', 'juin' => '06', 'juillet' => '07', 'aout' => '08',
        'septembre' => '09', 'octobre' => '10', 'novembre' => '11', 'decembre' => '12',
    ];

    /** Pénalité par expertise perdue SAV (Résumé : 19 x 150 = 2 850). */
    private const EXPERTISE_UNIT = 150;

    /**
     * Feuilles et colonnes affichées (= colonnes orange du classeur, dans l'ordre d'Excel).
     * tone : gold = orange/jaune FFC000, orange = orange foncé ED7D31.
     * La colonne « Montant », « Commentaire KYNTUS » et « Montant » final sont ajoutés sur toutes les feuilles.
     */
    public const SHEETS = [
        'audits' => [
            'sheet' => 'Audits tech',
            'label' => 'Audits techniciens',
            'ref' => 'IDNT_RDV_INTR_AUDT',
            'editable' => true,
            'cols' => [
                ['IDNT_RDV_INTR_AUDT', 'gold'], ['ANNEE_MOIS_RDV_RACC', 'gold'], ['CODE_DEPARTEMENT', 'gold'],
                ['EPI', 'gold'], ['EPC', 'gold'], ['Echelle', 'gold'], ['Responsabilite', 'gold'],
                ['nb_majeures', 'gold'], ['nb_critiques', 'gold'],
            ],
        ],
        'check' => [
            'sheet' => 'Check-voisinage',
            'label' => 'Check-voisinage',
            'ref' => 'Intervention number',
            'editable' => true,
            'cols' => [
                ['AN_MOIS_TEXT', 'gold'], ['Intervention number', 'gold'], ['departement', 'gold'],
                ['typeIntervention', 'gold'], ['DATE_INTER', 'gold'], ['nombreVoisinsKO', 'gold'],
                ['codeCloture', 'gold'], ['motifContestation', 'gold'],
            ],
        ],
        'malfacons' => [
            'sheet' => 'Malfaçons OI',
            'label' => 'Malfaçons OI',
            'ref' => 'Numéro',
            'editable' => true,
            'cols' => [
                ['Numéro', 'gold'], ['Sous-catégorie', 'gold'], ['Date de création', 'gold'],
                ['Dernier CR', 'gold'], ['Département', 'gold'], ['Délais', 'gold'],
            ],
        ],
        'expertises' => [
            'sheet' => 'Expertises SAV',
            'label' => 'Expertises perdues SAV',
            'ref' => 'AUTO_Numéro_de_la_SIG',
            'editable' => true,
            'cols' => [
                ['AUTO_Numéro_de_la_SIG', 'gold'], ['AUTO_Numéro_du_ticket', 'gold'],
                ['BAT_Numero intervention maint', 'gold'], ['BAT_Responsabilité finale', 'gold'],
            ],
        ],
        'coupures' => [
            'sheet' => 'Taux de coupures',
            'label' => 'Coupures clients',
            'ref' => 'IDNT_RDV',
            'editable' => true,
            'cols' => [
                ['MOIS_COLLECTION', 'gold'], ['Département', 'gold'], ['ID_TECH', 'gold'], ['IDNT_RDV', 'gold'],
                ['Nb_clients_coupes_rdv', 'gold'], ['Nb_clients_coupes_mois', 'gold'],
                ['Nb_rdv_mois', 'gold'], ['Taux_coupure', 'gold'],
            ],
        ],
    ];

    /* ===================================================================== */
    /*  Page                                                                  */
    /* ===================================================================== */

    public function index(Request $request)
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        if (!in_array($company, ['kyntus', 'tisseo'], true)) {
            return view('penalites.choix-entreprise');
        }

        $months = DB::table('penalite_batches')->where('entreprise', $company)->orderByDesc('mois')->pluck('mois')->all();
        $selectedMois = (string) $request->query('mois', $months[0] ?? '');
        if ($selectedMois !== '' && !in_array($selectedMois, $months, true)) {
            $selectedMois = $months[0] ?? '';
        }

        $batch = $selectedMois !== ''
            ? DB::table('penalite_batches')->where('entreprise', $company)->where('mois', $selectedMois)->first()
            : null;

        $sheetKey = (string) $request->query('sheet', 'audits');
        if (!isset(self::SHEETS[$sheetKey])) {
            $sheetKey = 'audits';
        }
        $spec = self::SHEETS[$sheetKey];

        $q = trim((string) $request->query('q', ''));
        $st = (string) $request->query('st', '');

        $rows = null;
        $activeCols = [];
        $totals = $this->emptyTotals();
        if ($batch) {
            $totals = $this->totals((int) $batch->id);

            $query = DB::table('penalite_rows')
                ->where('batch_id', $batch->id)
                ->where('sheet', $sheetKey);

            if ($q !== '') {
                $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
                $query->whereRaw('CAST(data AS CHAR) LIKE ?', [$like]);
            }
            $flt = $this->cleanFlt($request->query('flt', []), $spec);
            $sel = $this->cleanSel($request->query('sel', []), $spec);
            $activeCols = array_values(array_unique(array_merge(array_keys($flt), array_keys($sel))));
            $this->applyColFilters($query, $spec, $flt, $sel);

            if ($spec['editable'] && $st !== '') {
                if ($st === 'none') {
                    $query->whereNull('statut');
                } elseif (in_array($st, ['valide', 'contestable'], true)) {
                    $query->where('statut', $st);
                }
            }

            $rows = $query->orderBy('row_number')->paginate(5000)->withQueryString();
            $rows->getCollection()->transform(function ($r) {
                $r->d = json_decode((string) $r->data, true) ?: [];
                return $r;
            });
        }

        $isAdmin = strtolower((string) (auth()->user()->role ?? '')) === 'admin';

        return view('penalites.index', [
            'entreprise' => $company,
            'entrepriseLabel' => $company === 'tisseo' ? 'TISSEO' : 'KYNTUS',
            'months' => $months,
            'selectedMois' => $selectedMois,
            'selectedMoisLabel' => $this->moisLabel($selectedMois),
            'batch' => $batch,
            'sheets' => self::SHEETS,
            'sheetKey' => $sheetKey,
            'spec' => $spec,
            'rows' => $rows,
            'totals' => $totals,
            'q' => $q,
            'st' => $st,
            'activeCols' => $activeCols,
            'isAdmin' => $isAdmin,
            'monthsFr' => self::MONTHS_FR,
        ]);
    }

    /* ===================================================================== */
    /*  Suivi annuel manuel des pénalités                                     */
    /* ===================================================================== */

    public function annual(Request $request): View
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        abort_unless(in_array($company, ['kyntus', 'tisseo'], true), 404);

        $year = (int) $request->query('annee', now()->year);
        if ($year < 2000 || $year > 2100) {
            $year = (int) now()->year;
        }

        $entries = DB::table('penalite_annual_entries')
            ->where('entreprise', $company)
            ->where('annee', $year)
            ->get()
            ->keyBy(fn ($r) => sprintf('%02d|%s', $r->mois, $r->fichier));

        $months = self::MONTHS_FR;
        $sheets = [];
        foreach (self::SHEETS as $key => $spec) {
            $sheets[$key] = $spec['label'];
        }

        $totals = ['all' => 0.0, 'en_traitement' => 0.0, 'validee' => 0.0];
        foreach ($entries as $entry) {
            $amount = (float) ($entry->montant ?? 0);
            $totals['all'] += $amount;
            if ($entry->statut === 'en_traitement') $totals['en_traitement'] += $amount;
            if ($entry->statut === 'validee') $totals['validee'] += $amount;
        }

        return view('penalites.annual', [
            'entreprise' => $company,
            'entrepriseLabel' => $company === 'tisseo' ? 'TISSEO' : 'KYNTUS',
            'annee' => $year,
            'months' => $months,
            'sheets' => $sheets,
            'entries' => $entries,
            'totals' => $totals,
            'isAdmin' => strtolower((string) (auth()->user()->role ?? '')) === 'admin',
        ]);
    }

    public function saveAnnual(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'entreprise' => ['required', 'in:kyntus,tisseo'],
            'annee' => ['required', 'integer', 'min:2000', 'max:2100'],
            'montants' => ['nullable', 'array'],
            'montants.*.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'statuts' => ['nullable', 'array'],
            'statuts.*.*' => ['nullable', 'in:en_traitement,validee'],
            'notes' => ['nullable', 'array'],
            'notes.*.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $company = $data['entreprise'];
        $year = (int) $data['annee'];
        $allowedSheets = array_keys(self::SHEETS);
        $now = now();

        DB::transaction(function () use ($request, $company, $year, $allowedSheets, $now) {
            for ($month = 1; $month <= 12; $month++) {
                $mm = sprintf('%02d', $month);
                foreach ($allowedSheets as $sheet) {
                    $rawAmount = data_get($request->input('montants', []), $mm . '.' . $sheet, '');
                    $status = data_get($request->input('statuts', []), $mm . '.' . $sheet, '');
                    $note = trim((string) data_get($request->input('notes', []), $mm . '.' . $sheet, ''));

                    if ($rawAmount === '' || $rawAmount === null) $amount = null;
                    else {
                        $normalized = str_replace(',', '.', (string) $rawAmount);
                        $amount = round((float) $normalized, 2);
                    }

                    if ($status === null) $status = '';
                    if ($amount === null && $status === '' && $note === '') {
                        DB::table('penalite_annual_entries')->where([
                            'entreprise' => $company, 'annee' => $year, 'mois' => $mm, 'fichier' => $sheet,
                        ])->delete();
                        continue;
                    }

                    DB::table('penalite_annual_entries')->updateOrInsert(
                        ['entreprise' => $company, 'annee' => $year, 'mois' => $mm, 'fichier' => $sheet],
                        ['montant' => $amount, 'statut' => $status !== '' ? $status : null,
                         'commentaire' => $note !== '' ? $note : null, 'updated_at' => $now, 'created_at' => $now]
                    );
                }
            }
        });

        return redirect()->route('penalites.annual', ['entreprise' => $company, 'annee' => $year])
            ->with('success', 'Suivi annuel ' . strtoupper($company) . ' ' . $year . ' enregistré.');
    }

    /* ===================================================================== */
    /*  Filtres par colonne                                                   */
    /* ===================================================================== */

    /** Colonnes filtrables d'une feuille : libellé => [expression SQL, bindings]. */
    private function colMap(array $spec): array
    {
        $map = [];
        foreach ($spec['cols'] as [$label]) {
            $map[$label] = ['JSON_UNQUOTE(JSON_EXTRACT(`data`, ?))', ['$."' . str_replace('"', '', $label) . '"']];
        }
        $map['Montant'] = ['`montant`', []];
        if ($spec['editable']) {
            $map['Commentaire KYNTUS'] = ['`commentaire`', []];
            $map['Montant final'] = ['`montant_final`', []];
        }
        return $map;
    }

    private function cleanFlt($raw, array $spec): array
    {
        $out = [];
        $map = $this->colMap($spec);
        foreach ((array) $raw as $col => $val) {
            if (isset($map[$col]) && is_string($val) && trim($val) !== '') {
                $out[$col] = trim($val);
            }
        }
        return $out;
    }

    private function cleanSel($raw, array $spec): array
    {
        $out = [];
        $map = $this->colMap($spec);
        foreach ((array) $raw as $col => $vals) {
            if (!isset($map[$col]) || !is_array($vals)) {
                continue;
            }
            $vals = array_values(array_filter(array_map(fn ($v) => is_scalar($v) ? (string) $v : null, $vals), fn ($v) => $v !== null));
            if ($vals) {
                $out[$col] = array_slice($vals, 0, 500);
            }
        }
        return $out;
    }

    private function applyColFilters($query, array $spec, array $flt, array $sel): void
    {
        $map = $this->colMap($spec);

        foreach ($flt as $col => $text) {
            [$expr, $bind] = $map[$col];
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $text) . '%';
            $query->whereRaw("COALESCE(CAST($expr AS CHAR), '') LIKE ?", array_merge($bind, [$like]));
        }

        foreach ($sel as $col => $vals) {
            [$expr, $bind] = $map[$col];
            $hasEmpty = in_array('', $vals, true);
            $vals = array_values(array_filter($vals, fn ($v) => $v !== ''));
            $parts = [];
            $bindings = [];
            if ($vals) {
                $parts[] = "CAST($expr AS CHAR) IN (" . implode(',', array_fill(0, count($vals), '?')) . ')';
                $bindings = array_merge($bind, $vals);
            }
            if ($hasEmpty) {
                $parts[] = "COALESCE(CAST($expr AS CHAR), '') = ''";
                $bindings = array_merge($bindings, $bind);
            }
            $query->whereRaw('(' . implode(' OR ', $parts) . ')', $bindings);
        }
    }

    /** Valeurs distinctes d'une colonne (liste cochable du filtre). */
    public function values(Request $request, int $batch): JsonResponse
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        abort_unless(in_array($company, ['kyntus', 'tisseo'], true), 404);

        $sheetKey = (string) $request->query('sheet', '');
        abort_unless(isset(self::SHEETS[$sheetKey]), 404);

        $spec = self::SHEETS[$sheetKey];
        $map = $this->colMap($spec);
        $col = (string) $request->query('col', '');
        abort_unless(isset($map[$col]), 404);

        $batchExists = DB::table('penalite_batches')
            ->where('id', $batch)
            ->where('entreprise', $company)
            ->exists();
        abort_unless($batchExists, 404);

        $directCols = [
            'Montant' => 'montant',
            'Commentaire KYNTUS' => 'commentaire',
            'Montant final' => 'montant_final',
        ];
        $selectCol = $directCols[$col] ?? 'data';

        $counts = [];
        $cursor = DB::table('penalite_rows')
            ->where('batch_id', $batch)
            ->where('sheet', $sheetKey)
            ->select($selectCol)
            ->cursor();

        foreach ($cursor as $r) {
            if ($selectCol === 'data') {
                $d = json_decode((string) $r->data, true) ?: [];
                $val = isset($d[$col]) && $d[$col] !== null ? (string) $d[$col] : '';
            } else {
                $raw = $r->{$selectCol};
                $val = $raw === null ? '' : (string) $raw;
            }
            $counts[$val] = ($counts[$val] ?? 0) + 1;
        }

        arsort($counts);
        $truncated = count($counts) > 300;
        $values = [];
        foreach (array_slice($counts, 0, 300, true) as $v => $n) {
            $values[] = ['v' => (string) $v, 'n' => (int) $n];
        }

        return response()->json([
            'truncated' => $truncated,
            'values' => $values,
        ]);
    }

    /* ===================================================================== */
    /*  Import mensuel                                                        */
    /* ===================================================================== */

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:512000'],
            'mois' => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
            'entreprise' => ['required', 'in:kyntus,tisseo'],
        ]);

        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        if (!class_exists(\OpenSpout\Reader\XLSX\Reader::class)) {
            return back()->withErrors(['file' => 'OpenSpout est requis pour importer le fichier Excel.']);
        }

        try {
            $path = $request->file('file')->getRealPath();
            [$sheetsData, $moisHint] = $this->readWorkbook($path);

            $mois = (string) $request->input('mois', '');
            if ($mois === '') {
                $mois = (string) $moisHint;
            }
            if (!preg_match('/^\d{4}-\d{2}$/', $mois)) {
                throw new RuntimeException('Mois introuvable : choisissez le mois dans le formulaire.');
            }
            if (empty($sheetsData)) {
                throw new RuntimeException('Aucune feuille reconnue (Audits tech, Check-voisinage, Malfaçons OI, Expertises SAV, Taux de coupures).');
            }

            $name = $request->file('file')->getClientOriginalName();
            $company = (string) $request->input('entreprise');

            DB::transaction(function () use ($mois, $name, $sheetsData, $company) {
                // Réimport du même mois : on remplace, en gardant les commentaires déjà saisis sur toutes les feuilles.
                $old = DB::table('penalite_batches')->where('entreprise', $company)->where('mois', $mois)->first();
                $keptComments = [];
                if ($old) {
                    $oldRows = DB::table('penalite_rows')
                        ->where('batch_id', $old->id)
                        ->whereNotNull('ref')->where('ref', '!=', '')
                        ->where(function ($q) {
                            $q->where(function ($qq) {
                                $qq->whereNotNull('commentaire')->where('commentaire', '!=', '');
                            })->orWhereNotNull('statut');
                        })
                        ->get(['sheet', 'ref', 'statut', 'commentaire']);
                    foreach ($oldRows as $oldRow) {
                        $keptComments[$oldRow->sheet][$oldRow->ref] = $oldRow;
                    }
                    DB::table('penalite_batches')->where('id', $old->id)->delete();
                }

                $now = now();
                $batchId = DB::table('penalite_batches')->insertGetId([
                    'entreprise' => $company,
                    'mois' => $mois,
                    'original_filename' => $name,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($sheetsData as $key => $rows) {
                    $chunk = [];
                    $n = 0;
                    foreach ($rows as $r) {
                        $n++;
                        $ref = $r['ref'] !== '' ? Str::limit($r['ref'], 100, '') : '';
                        $statut = $r['statut'];
                        $comment = $r['commentaire'];
                        if ($ref !== '' && isset($keptComments[$key][$ref]) && $comment === '' && $statut === null) {
                            $statut = $keptComments[$key][$ref]->statut;
                            $comment = (string) $keptComments[$key][$ref]->commentaire;
                        }
                        $chunk[] = [
                            'batch_id' => $batchId,
                            'sheet' => $key,
                            'row_number' => $n,
                            'ref' => $ref !== '' ? $ref : null,
                            'data' => json_encode($r['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
                            'montant' => $r['montant'],
                            'statut' => $statut,
                            'commentaire' => $comment !== '' ? $comment : null,
                            'montant_final' => $this->finalAmount($statut, $r['montant']),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        if (count($chunk) >= 500) {
                            DB::table('penalite_rows')->insert($chunk);
                            $chunk = [];
                        }
                    }
                    if ($chunk) {
                        DB::table('penalite_rows')->insert($chunk);
                    }
                }
            });

            return redirect()
                ->route('penalites.index', ['entreprise' => $company, 'mois' => $mois])
                ->with('success', 'Pénalités ' . $this->moisLabel($mois) . ' importées.');
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors(['file' => 'Import impossible : ' . $e->getMessage()]);
        }
    }

    public function destroy(Request $request, int $batch): RedirectResponse
    {
        $company = strtolower((string) $request->input('entreprise', $request->query('entreprise', '')));
        abort_unless(in_array($company, ['kyntus', 'tisseo'], true), 404);
        $row = DB::table('penalite_batches')->where('id', $batch)->where('entreprise', $company)->first();
        abort_if(!$row, 404);
        DB::table('penalite_batches')->where('id', $batch)->delete();

        return redirect()->route('penalites.index', ['entreprise' => $company])->with('success', 'Mois supprimé.');
    }

    /* ===================================================================== */
    /*  Commentaire KYNTUS (toutes les feuilles éditables)                    */
    /* ===================================================================== */

    public function comment(Request $request, int $row): JsonResponse
    {
        $data = $request->validate([
            'statut' => ['nullable', 'in:valide,contestable'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $company = strtolower((string) $request->input('entreprise', $request->query('entreprise', '')));
        abort_unless(in_array($company, ['kyntus', 'tisseo'], true), 404);
        $r = DB::table('penalite_rows')->join('penalite_batches', 'penalite_batches.id', '=', 'penalite_rows.batch_id')
            ->where('penalite_rows.id', $row)->where('penalite_batches.entreprise', $company)
            ->select('penalite_rows.*')->first();
        abort_if(!$r || !isset(self::SHEETS[$r->sheet]) || !self::SHEETS[$r->sheet]['editable'], 404);

        $statut = $data['statut'] ?? null;
        $statut = $statut === '' ? null : $statut;
        $note = trim((string) ($data['note'] ?? ''));

        $commentaire = '';
        if ($statut !== null) {
            $commentaire = ($statut === 'contestable' ? 'Contestable' : 'Validé') . ($note !== '' ? ' - ' . $note : '');
        } elseif ($note !== '') {
            $commentaire = $note;
        }

        $final = $this->finalAmount($statut, (float) $r->montant);

        DB::table('penalite_rows')->where('id', $row)->update([
            'statut' => $statut,
            'commentaire' => $commentaire !== '' ? $commentaire : null,
            'montant_final' => $final,
            'updated_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'commentaire' => $commentaire,
            'montant_final' => $final,
            'totals' => $this->totals((int) $r->batch_id),
        ]);
    }

    /* ===================================================================== */
    /*  Export Excel : une feuille ou tout le fichier                         */
    /* ===================================================================== */

    public function export(Request $request, int $batch, string $sheet): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        abort_unless(in_array($company, ['kyntus', 'tisseo'], true), 404);
        abort_unless($sheet === 'all' || isset(self::SHEETS[$sheet]), 404);
        $b = DB::table('penalite_batches')->where('id', $batch)->where('entreprise', $company)->first();
        abort_if(!$b, 404);
        abort_unless(class_exists(\OpenSpout\Writer\XLSX\Writer::class), 500, 'OpenSpout requis pour exporter.');

        $keys = $sheet === 'all' ? array_keys(self::SHEETS) : [$sheet];
        $tmp = tempnam(sys_get_temp_dir(), 'pen') . '.xlsx';

        $writer = new \OpenSpout\Writer\XLSX\Writer();
        $writer->openToFile($tmp);

        $head = (new \OpenSpout\Common\Entity\Style\Style())
            ->setFontBold()
            ->setFontColor(\OpenSpout\Common\Entity\Style\Color::WHITE)
            ->setBackgroundColor(\OpenSpout\Common\Entity\Style\Color::rgb(15, 42, 102));

        $first = true;

        if ($sheet === 'all') {
            // Feuille Résumé : montant par feuille + total
            $writer->getCurrentSheet()->setName('Résumé');
            $first = false;
            $t = $this->totals((int) $batch);
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(
                ['Pénalités ' . $this->moisLabel((string) $b->mois), 'Montant', 'Brut'], $head
            ));
            foreach (self::SHEETS as $k => $spec) {
                $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(
                    [$spec['label'], (float) $t['sheets'][$k]['net'], (float) $t['sheets'][$k]['brut']]
                ));
            }
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(['Total', (float) $t['net'], (float) $t['brut']], $head));
        }

        foreach ($keys as $k) {
            $spec = self::SHEETS[$k];
            if ($first) {
                $writer->getCurrentSheet()->setName($spec['label']);
                $first = false;
            } else {
                $writer->addNewSheetAndMakeItCurrent()->setName($spec['label']);
            }

            $labels = array_column($spec['cols'], 0);
            $cols = $labels;
            $cols[] = 'Montant';
            if ($spec['editable']) {
                $cols[] = 'Commentaire KYNTUS';
                $cols[] = 'Montant';
            }
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues($cols, $head));

            DB::table('penalite_rows')->where('batch_id', $batch)->where('sheet', $k)
                ->orderBy('id')->chunk(1000, function ($rows) use ($writer, $labels, $spec) {
                    foreach ($rows as $r) {
                        $d = json_decode((string) $r->data, true) ?: [];
                        $line = [];
                        foreach ($labels as $l) {
                            $v = $d[$l] ?? '';
                            $line[] = ($v !== '' && is_numeric($v) && !preg_match('/^0\d/', $v)) ? $v + 0 : $v;
                        }
                        $line[] = (float) $r->montant;
                        if ($spec['editable']) {
                            $line[] = (string) $r->commentaire;
                            $line[] = $r->montant_final === null ? '' : (float) $r->montant_final;
                        }
                        $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues($line));
                    }
                });
        }

        $writer->close();

        $name = 'penalites_' . $b->mois . '_' . ($sheet === 'all' ? 'complet' : Str::slug(self::SHEETS[$sheet]['label'], '_')) . '.xlsx';

        return response()->download($tmp, $name)->deleteFileAfterSend(true);
    }

    /* ===================================================================== */
    /*  Totaux                                                                */
    /* ===================================================================== */

    private function emptyTotals(): array
    {
        $t = ['sheets' => [], 'brut' => 0.0, 'net' => 0.0];
        foreach (self::SHEETS as $k => $s) {
            $t['sheets'][$k] = ['n' => 0, 'brut' => 0.0, 'net' => 0.0, 'valide' => 0, 'contestable' => 0, 'sans' => 0];
        }
        return $t;
    }

    /** net = pénalité après contestation (Contestable => 0, Validé ou sans commentaire => montant). */
    private function totals(int $batchId): array
    {
        $t = $this->emptyTotals();
        $rows = DB::table('penalite_rows')->where('batch_id', $batchId)
            ->selectRaw("sheet, COUNT(*) AS n, COALESCE(SUM(montant),0) AS brut,
                COALESCE(SUM(CASE WHEN statut = 'contestable' THEN 0 ELSE montant END),0) AS net,
                SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) AS nb_val,
                SUM(CASE WHEN statut = 'contestable' THEN 1 ELSE 0 END) AS nb_cont")
            ->groupBy('sheet')->get();

        foreach ($rows as $r) {
            if (!isset($t['sheets'][$r->sheet])) {
                continue;
            }
            $t['sheets'][$r->sheet] = [
                'n' => (int) $r->n,
                'brut' => round((float) $r->brut, 2),
                'net' => round((float) $r->net, 2),
                'valide' => (int) $r->nb_val,
                'contestable' => (int) $r->nb_cont,
                'sans' => (int) $r->n - (int) $r->nb_val - (int) $r->nb_cont,
            ];
            $t['brut'] += (float) $r->brut;
            $t['net'] += (float) $r->net;
        }
        $t['brut'] = round($t['brut'], 2);
        $t['net'] = round($t['net'], 2);

        return $t;
    }

    private function finalAmount(?string $statut, float $montant): ?float
    {
        if ($statut === 'contestable') {
            return 0.0;
        }
        if ($statut === 'valide') {
            return $montant;
        }
        return null;
    }

    private function moisLabel(string $mois): string
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $mois, $m)) {
            return '';
        }
        return (self::MONTHS_FR[$m[2]] ?? $m[2]) . ' ' . $m[1];
    }

    /* ===================================================================== */
    /*  Lecture du classeur                                                   */
    /* ===================================================================== */

    /**
     * @return array{0: array<string, array<int, array>>, 1: ?string}
     */
    private function readWorkbook(string $path): array
    {
        $byName = [];
        foreach (self::SHEETS as $key => $s) {
            $byName[$this->norm($s['sheet'])] = $key;
        }

        $result = [];
        $moisHint = null;

        $reader = new \OpenSpout\Reader\XLSX\Reader();
        $reader->open($path);
        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $name = $this->norm((string) $sheet->getName());

                if ($name === 'resume') {
                    foreach ($sheet->getRowIterator() as $row) {
                        $vals = $this->rowValues($row);
                        $first = $this->norm((string) ($vals[0] ?? ''));
                        if (preg_match('/(janvier|fevrier|mars|avril|mai|juin|juillet|aout|septembre|octobre|novembre|decembre)\s+(\d{4})/', $first, $m)) {
                            $moisHint = $m[2] . '-' . self::MONTHS_ASCII[$m[1]];
                        }
                        break;
                    }
                    continue;
                }

                $key = $byName[$name] ?? null;
                if ($key === null) {
                    continue;
                }
                $rows = $this->readSheet($sheet, $key);
                if ($rows !== null) {
                    $result[$key] = $rows;
                }
            }
        } finally {
            $reader->close();
        }

        return [$result, $moisHint];
    }

    private function readSheet($sheet, string $key): ?array
    {
        $spec = self::SHEETS[$key];
        $header = null;
        $idx = [];
        $idxMontant = null;
        $idxComment = null;
        $idxRef = null;
        $idxResp = null;
        $out = [];

        foreach ($sheet->getRowIterator() as $row) {
            $vals = $this->rowValues($row);

            if ($header === null) {
                $nonEmpty = 0;
                foreach ($vals as $v) {
                    if (trim((string) $v) !== '') {
                        $nonEmpty++;
                    }
                }
                if ($nonEmpty < 2) {
                    continue;
                }
                $header = array_map(fn ($v) => $this->norm((string) $v), $vals);
                foreach ($spec['cols'] as [$label]) {
                    $i = array_search($this->norm($label), $header, true);
                    $idx[$label] = $i === false ? null : $i;
                }
                $i = array_search('montant', $header, true);
                $idxMontant = $i === false ? null : $i;
                foreach (['commantaire kyntus', 'commentaire kyntus'] as $alias) {
                    $i = array_search($alias, $header, true);
                    if ($i !== false) {
                        $idxComment = $i;
                        break;
                    }
                }
                $idxRef = $idx[$spec['ref']] ?? null;
                if ($key === 'expertises') {
                    $i = array_search($this->norm('BAT_Responsabilité finale'), $header, true);
                    $idxResp = $i === false ? null : $i;
                }
                if (count(array_filter($idx, fn ($v) => $v !== null)) === 0) {
                    return null;
                }
                continue;
            }

            $data = [];
            $has = false;
            foreach ($idx as $label => $i) {
                $v = $i === null ? '' : $this->stringify($vals[$i] ?? null);
                if ($v !== '') {
                    $has = true;
                }
                $data[$label] = $v;
            }
            if (!$has) {
                continue;
            }

            if ($key === 'expertises') {
                $resp = $idxResp === null ? '' : $this->norm($this->stringify($vals[$idxResp] ?? null));
                $montant = preg_match('/\bmt\b/', $resp) ? (float) self::EXPERTISE_UNIT : 0.0;
            } else {
                $montant = $idxMontant === null ? 0.0 : $this->parseAmount($vals[$idxMontant] ?? null);
            }

            $comment = '';
            $statut = null;
            if ($spec['editable'] && $idxComment !== null) {
                $comment = $this->stringify($vals[$idxComment] ?? null);
                $statut = $this->statutFrom($comment);
            }

            $out[] = [
                'ref' => $idxRef === null ? '' : $this->stringify($vals[$idxRef] ?? null),
                'data' => $data,
                'montant' => $montant,
                'statut' => $statut,
                'commentaire' => $comment,
            ];
        }

        return $header === null ? null : $out;
    }

    private function statutFrom(string $comment): ?string
    {
        if (preg_match('/^\s*contestable/iu', $comment)) {
            return 'contestable';
        }
        if (preg_match('/^\s*valid/iu', $comment)) {
            return 'valide';
        }
        return null;
    }

    private function norm(string $s): string
    {
        $s = Str::lower(Str::ascii(trim($s)));
        return trim(preg_replace('/\s+/', ' ', $s) ?? $s);
    }

    /** Valeur calculée (pas le texte « =... ») pour les cellules formule. */
    private function rowValues($row): array
    {
        $out = [];
        foreach ($row->getCells() as $i => $cell) {
            if ($cell instanceof \OpenSpout\Common\Entity\Cell\FormulaCell) {
                $out[$i] = method_exists($cell, 'getComputedValue') ? $cell->getComputedValue() : null;
            } else {
                $out[$i] = $cell->getValue();
            }
        }
        return $out;
    }

    private function stringify($v): string
    {
        if ($v === null) {
            return '';
        }
        if ($v instanceof \DateTimeInterface) {
            return $v->format('H:i:s') === '00:00:00' ? $v->format('d/m/Y') : $v->format('d/m/Y H:i');
        }
        if (is_bool($v)) {
            return $v ? '1' : '0';
        }
        if (is_int($v)) {
            return (string) $v;
        }
        if (is_float($v)) {
            if (floor($v) == $v && abs($v) < 1e15) {
                return (string) (int) $v;
            }
            return rtrim(rtrim(sprintf('%.6F', $v), '0'), '.');
        }
        if (is_scalar($v) || $v instanceof \Stringable) {
            $s = trim((string) $v);
            if ($s !== '' && $s[0] === '#' && preg_match('/^#(N\/A|REF!|VALUE!|DIV\/0!|NAME\?|NULL!|NUM!|SPILL!|CALC!|VALEUR!|NOM\?|NUL!|NOMBRE!)$/i', $s)) {
                return '';
            }
            if ($s === '?') {
                return '?';
            }
            return $s;
        }
        return '';
    }

    private function parseAmount($v): float
    {
        if ($v === null || $v === '') {
            return 0.0;
        }
        if (is_int($v) || is_float($v)) {
            return (float) $v;
        }
        $s = str_replace(["\u{00A0}", ' ', '€'], '', trim((string) $v));
        $s = str_replace(',', '.', $s);
        return is_numeric($s) ? (float) $s : 0.0;
    }
}