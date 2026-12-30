<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * Pénalités mensuelles : import du classeur Excel (complet ou par feuille),
 * affichage par feuille, commentaires saisis dans l'application (unitaire et en masse),
 * colonne EPS (Malfaçons OI), import d'export et suivi annuel manuel (KYNTUS / TISSEO).
 */
class PenaliteController extends Controller
{
    private const MONTHS_FR = [
        '01' => 'Janvier',   '02' => 'Février',   '03' => 'Mars',     '04' => 'Avril',
        '05' => 'Mai',       '06' => 'Juin',      '07' => 'Juillet',  '08' => 'Août',
        '09' => 'Septembre', '10' => 'Octobre',   '11' => 'Novembre', '12' => 'Décembre',
    ];

    private const MONTHS_ASCII = [
        'janvier' => '01',   'fevrier' => '02',   'mars' => '03',     'avril' => '04',
        'mai' => '05',       'juin' => '06',      'juillet' => '07',  'aout' => '08',
        'septembre' => '09', 'octobre' => '10',   'novembre' => '11', 'decembre' => '12',
    ];

    private const ALLOWED_COMPANIES = ['kyntus', 'tisseo'];
    private const ALLOWED_PER_PAGE  = [50, 100, 250, 500, 1000, 2500, 5000];
    private const DEFAULT_PER_PAGE  = 5000;
    private const EXPERTISE_UNIT    = 150;

    /**
     * Grille « Prix partenaire » : montant retenu => prix partenaire.
     * Les audits sont calculés à part (nb_critiques / nb_majeures), voir partnerPrice().
     */
    public const PARTNER_PRICES = [
        'check'      => ['68.00' => 90, '150.00' => 200, '300.00' => 400],
        'coupures'   => ['68.00' => 90, '150.00' => 200, '300.00' => 400],
        'malfacons'  => ['300.00' => 375, '600.00' => 675],
        'expertises' => ['150.00' => 200],
    ];

    /** Surcharges « Prix partenaire » spécifiques à TISSEO (Check-voisinage & Coupures). */
    public const PARTNER_PRICES_TISSEO = [
        'check'    => ['60.00' => 90, '70.00' => 90],
        'coupures' => ['60.00' => 90, '70.00' => 90],
    ];

    /** Audits : prix par intervention. Une critique prime sur les majeures. */
    private const AUDIT_PRICE_CRITIQUE = 150;
    private const AUDIT_PRICE_MAJEURES = [3 => 100, 2 => 50, 1 => 30]; // 3 = « 3 et plus »

    private ?bool $epsColExists = null;

    /**
     * Feuilles et colonnes affichées dans l'ordre Excel.
     * Les colonnes KYN, Etat/Code clôture export (si définies), Montant,
     * Commentaire entreprise, EPS (Malfaçons OI) et Montant final sont ajoutées dynamiquement.
     */
    public const SHEETS = [
        'audits' => [
            'sheet'    => 'Audits tech',
            'label'    => 'Audits techniciens',
            'ref'      => 'IDNT_RDV_INTR_AUDT',
            'editable' => true,
            'cols'     => [
                ['IDNT_RDV_INTR_AUDT', 'gold'],
                ['ANNEE_MOIS_RDV_RACC', 'gold'],
                ['CODE_DEPARTEMENT', 'gold'],
                ['EPI', 'gold'],
                ['EPC', 'gold'],
                ['Echelle', 'gold'],
                ['Responsabilite', 'gold'],
                ['nb_majeures', 'gold'],
                ['nb_critiques', 'gold'],
            ],
        ],
        'check' => [
            'sheet'      => 'Check-voisinage',
            'label'      => 'Check-voisinage',
            'ref'        => 'Intervention number',
            // Colonnes alimentées par l'import de l'export (etat + codeCloture), liées par « Intervention number ».
            'export_cols' => [
                'Etat export'         => 'etat_export',
                'Code clôture export' => 'code_cloture_export',
            ],
            'editable'   => true,
            'cols'       => [
                ['AN_MOIS_TEXT', 'gold'],
                ['Intervention number', 'gold'],
                ['departement', 'gold'],
                ['typeIntervention', 'gold'],
                ['DATE_INTER', 'gold'],
                ['nombreVoisinsKO', 'gold'],
                ['codeCloture', 'gold'],
                ['motifContestation', 'gold'],
            ],
        ],
        'malfacons' => [
            'sheet'    => 'Malfaçons OI',
            'label'    => 'Malfaçons OI',
            'ref'      => 'Numéro',
            'editable' => true,
            'cols'     => [
                ['Numéro', 'gold'],
                ['Sous-catégorie', 'gold'],
                ['Date de création', 'gold'],
                ['Dernier CR', 'gold'],
                ['Département', 'gold'],
                ['Délais', 'gold'],
            ],
        ],
        'expertises' => [
            'sheet'    => 'Expertises SAV',
            'label'    => 'Expertises perdues SAV',
            'ref'      => 'AUTO_Numéro_de_la_SIG',
            'editable' => true,
            'cols'     => [
                ['AUTO_Numéro_de_la_SIG', 'gold'],
                ['AUTO_Numéro_du_ticket', 'gold'],
                ['BAT_Numero intervention maint', 'gold'],
                ['BAT_Responsabilité finale', 'gold'],
            ],
        ],
        'coupures' => [
            'sheet'    => 'Taux de coupures',
            'label'    => 'Coupures clients',
            'ref'      => 'IDNT_RDV',
            'editable' => true,
            'cols'     => [
                ['MOIS_COLLECTION', 'gold'],
                ['Département', 'gold'],
                ['ID_TECH', 'gold'],
                ['IDNT_RDV', 'gold'],
                ['Nb_clients_coupes_rdv', 'gold'],
                ['Nb_clients_coupes_mois', 'gold'],
                ['Nb_rdv_mois', 'gold'],
                ['Taux_coupure', 'gold'],
            ],
        ],
    ];

    /* ===================================================================== */
    /*  1. Actions publiques                                                  */
    /* ===================================================================== */

    public function index(Request $request)
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        if (!in_array($company, self::ALLOWED_COMPANIES, true)) {
            return view('penalites.choix-entreprise');
        }

        $months = DB::table('penalite_batches')
            ->where('entreprise', $company)
            ->orderByDesc('mois')
            ->pluck('mois')
            ->all();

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
        $perPage = (int) $request->query('per_page', self::DEFAULT_PER_PAGE);
        if (!in_array($perPage, self::ALLOWED_PER_PAGE, true)) {
            $perPage = self::DEFAULT_PER_PAGE;
        }

        $rows = null;
        $activeFlt = [];
        $activeSel = [];
        $activeCols = [];
        $totals = $this->emptyTotals();
        $checkCoupureConflicts = [];
        $historicalDuplicates = [];

        if ($batch) {
            $totals = $this->totals((int) $batch->id);

            $query = DB::table('penalite_rows')
                ->where('batch_id', $batch->id)
                ->where('sheet', $sheetKey);

            if ($q !== '') {
                $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
                if ($this->hasEpsColumn()) {
                    $query->whereRaw(
                        "(CAST(data AS CHAR) LIKE ? OR COALESCE(etat_export, '') LIKE ? OR COALESCE(code_cloture_export, '') LIKE ? OR COALESCE(kyn, '') LIKE ? OR COALESCE(eps, '') LIKE ?)",
                        [$like, $like, $like, $like, $like]
                    );
                } else {
                    $query->whereRaw(
                        "(CAST(data AS CHAR) LIKE ? OR COALESCE(etat_export, '') LIKE ? OR COALESCE(code_cloture_export, '') LIKE ? OR COALESCE(kyn, '') LIKE ?)",
                        [$like, $like, $like, $like]
                    );
                }
            }

            $activeFlt = $this->cleanFlt($request->query('flt', []), $spec, $company);
            $activeSel = $this->cleanSel($request->query('sel', []), $spec, $company);
            $activeCols = array_values(array_unique(array_merge(array_keys($activeFlt), array_keys($activeSel))));

            if ($spec['editable'] && $st !== '') {
                if ($st === 'none') {
                    $query->whereNull('statut');
                } elseif (in_array($st, ['valide', 'contestable'], true)) {
                    $query->where('statut', $st);
                }
            }

            // Requête de base (recherche + statut) conservée pour le repli PHP des filtres de colonne.
            $baseQuery = clone $query;
            $this->applyColFilters($query, $spec, $company, $activeFlt, $activeSel);

            try {
                $rows = $query->orderBy('row_number')->paginate($perPage)->withQueryString();
            } catch (QueryException $e) {
                // Le serveur MySQL/MariaDB a refusé le SQL JSON du filtre : on journalise la vraie cause
                // (storage/logs/laravel.log) et on filtre côté PHP au lieu de renvoyer une erreur 500.
                if (!$activeFlt && !$activeSel) {
                    throw $e;
                }
                report($e);
                $rows = $this->phpFilteredPage($baseQuery, $spec, $company, $activeFlt, $activeSel, $perPage, $request);
            }
            $rows->getCollection()->transform(function ($r) use ($company) {
                $r->d = json_decode((string) $r->data, true) ?: [];
                // Prix partenaire si le montant initial est retenu.
                $r->prix_base = $this->partnerPrice($r->sheet, (float) $r->montant, $r->d, $company);
                return $r;
            });

            // Option 1 : Conflit Check-voisinage <-> Coupures clients (même mois, même ref, pénalité != 0 dans les 2)
            $checkCoupureConflicts = $this->detectCheckCoupureConflicts((int) $batch->id);

            // Option 2 : Doublons historiques (même feuille uniquement, mois précédents)
            $pageRefs = $rows->getCollection()
                ->pluck('ref')
                ->filter(fn ($v) => $v !== null && trim((string) $v) !== '')
                ->map(fn ($v) => mb_strtoupper(trim((string) $v)))
                ->unique()
                ->values()
                ->all();

            $historicalDuplicates = $this->detectHistoricalDuplicates(
                $company,
                $selectedMois,
                $sheetKey,
                $pageRefs
            );
        }

        return view('penalites.index', [
            'entreprise'            => $company,
            'entrepriseLabel'       => $this->companyLabel($company),
            'commentColLabel'       => $this->commentColLabel($company),
            'months'                => $months,
            'selectedMois'          => $selectedMois,
            'selectedMoisLabel'     => $this->moisLabel($selectedMois),
            'batch'                 => $batch,
            'sheets'                => self::SHEETS,
            'sheetKey'              => $sheetKey,
            'spec'                  => $spec,
            'rows'                  => $rows,
            'totals'                => $totals,
            'q'                     => $q,
            'st'                    => $st,
            'perPage'               => $perPage,
            'activeFlt'             => $activeFlt,
            'activeSel'             => $activeSel,
            'activeCols'            => $activeCols,
            'isAdmin'               => $this->isAdmin(),
            'hasPartner'            => $this->hasPartnerPrice($sheetKey),
            'montantCoLabel'        => $this->montantCoLabel($company),
            'monthsFr'              => self::MONTHS_FR,
            'checkCoupureConflicts' => $checkCoupureConflicts,
            'historicalDuplicates'  => $historicalDuplicates,
        ]);
    }

    public function annual(Request $request): View
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        abort_unless(in_array($company, self::ALLOWED_COMPANIES, true), 404);

        $year = (int) $request->query('annee', now()->year);
        if ($year < 2000 || $year > 2100) {
            $year = (int) now()->year;
        }

        $entries = DB::table('penalite_annual_entries')
            ->where('entreprise', $company)
            ->where('annee', $year)
            ->get()
            ->keyBy(fn ($r) => sprintf('%02d|%s', $r->mois, $r->fichier));

        $sheets = [];
        foreach (self::SHEETS as $key => $spec) {
            $sheets[$key] = $spec['label'];
        }

        $totals = ['all' => 0.0, 'en_traitement' => 0.0, 'validee' => 0.0];
        foreach ($entries as $entry) {
            $amount = (float) ($entry->montant ?? 0);
            $totals['all'] += $amount;
            if ($entry->statut === 'en_traitement') {
                $totals['en_traitement'] += $amount;
            }
            if ($entry->statut === 'validee') {
                $totals['validee'] += $amount;
            }
        }

        return view('penalites.annual', [
            'entreprise'      => $company,
            'entrepriseLabel' => $this->companyLabel($company),
            'annee'           => $year,
            'months'          => self::MONTHS_FR,
            'sheets'          => $sheets,
            'entries'         => $entries,
            'totals'          => $totals,
            'isAdmin'         => $this->isAdmin(),
        ]);
    }

    public function saveAnnual(Request $request): RedirectResponse
    {
        $this->requireAdmin();

        // Normalisation des décimales françaises (ex. "120,50") avant validation.
        $rawMontants = $request->input('montants', []);
        if (is_array($rawMontants)) {
            foreach ($rawMontants as $mm => $sheetValues) {
                if (!is_array($sheetValues)) {
                    continue;
                }
                foreach ($sheetValues as $sheet => $val) {
                    if (is_string($val)) {
                        $clean = str_replace(["\u{00A0}", ' '], '', trim($val));
                        $rawMontants[$mm][$sheet] = $clean === '' ? null : str_replace(',', '.', $clean);
                    }
                }
            }
            $request->merge(['montants' => $rawMontants]);
        }

        $data = $request->validate([
            'entreprise'   => ['required', 'in:kyntus,tisseo'],
            'annee'        => ['required', 'integer', 'min:2000', 'max:2100'],
            'montants'     => ['nullable', 'array'],
            'montants.*.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'statuts'      => ['nullable', 'array'],
            'statuts.*.*'  => ['nullable', 'in:en_traitement,validee'],
            'notes'        => ['nullable', 'array'],
            'notes.*.*'    => ['nullable', 'string', 'max:1000'],
        ]);

        $company = $data['entreprise'];
        $year = (int) $data['annee'];
        $allowedSheets = array_keys(self::SHEETS);
        $now = now();

        DB::transaction(function () use ($request, $company, $year, $allowedSheets, $now) {
            for ($month = 1; $month <= 12; $month++) {
                $mm = sprintf('%02d', $month);
                foreach ($allowedSheets as $sheet) {
                    $rawAmount = data_get($request->input('montants', []), "{$mm}.{$sheet}");
                    $status = (string) (data_get($request->input('statuts', []), "{$mm}.{$sheet}", '') ?? '');
                    $note = trim((string) (data_get($request->input('notes', []), "{$mm}.{$sheet}", '') ?? ''));

                    $amount = ($rawAmount === '' || $rawAmount === null)
                        ? null
                        : round((float) $rawAmount, 2);

                    $whereKey = [
                        'entreprise' => $company,
                        'annee'      => $year,
                        'mois'       => $mm,
                        'fichier'    => $sheet,
                    ];

                    if ($amount === null && $status === '' && $note === '') {
                        DB::table('penalite_annual_entries')->where($whereKey)->delete();
                        continue;
                    }

                    $payload = [
                        'montant'     => $amount,
                        'statut'      => $status !== '' ? $status : null,
                        'commentaire' => $note !== '' ? $note : null,
                        'updated_at'  => $now,
                    ];

                    $exists = DB::table('penalite_annual_entries')->where($whereKey)->exists();
                    if ($exists) {
                        DB::table('penalite_annual_entries')->where($whereKey)->update($payload);
                    } else {
                        DB::table('penalite_annual_entries')->insert(
                            array_merge($whereKey, $payload, ['created_at' => $now])
                        );
                    }
                }
            }
        });

        return redirect()
            ->route('penalites.annual', ['entreprise' => $company, 'annee' => $year])
            ->with('success', 'Suivi annuel ' . $this->companyLabel($company) . ' ' . $year . ' enregistré.');
    }

    public function values(Request $request, int $batch): JsonResponse
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        abort_unless(in_array($company, self::ALLOWED_COMPANIES, true), 404);

        $sheetKey = (string) $request->query('sheet', '');
        abort_unless(isset(self::SHEETS[$sheetKey]), 404);

        $spec = self::SHEETS[$sheetKey];
        $map = $this->colMap($spec, $company);
        $col = (string) $request->query('col', '');
        abort_unless(isset($map[$col]), 404);

        $batchExists = DB::table('penalite_batches')
            ->where('id', $batch)
            ->where('entreprise', $company)
            ->exists();
        abort_unless($batchExists, 404);

        $directCols = [
            'KYN'                 => 'kyn',
            'Etat export'         => 'etat_export',
            'Code clôture export' => 'code_cloture_export',
            'Montant'             => 'montant',
            'Commentaire KYNTUS'  => 'commentaire',
            'Commentaire TISSEO'  => 'commentaire',
            'EPS'                 => 'eps',
            'Montant final'       => 'montant_final',
            'Etat final'          => 'etat_final',
            'Prix partenaire'     => 'montant_final',
        ];
        $isCo = in_array($col, $this->montantCoLabels($company), true);
        $selectCol = $isCo ? 'montant' : ($directCols[$col] ?? 'data');

        $counts = [];
        $cursor = DB::table('penalite_rows')
            ->where('batch_id', $batch)
            ->where('sheet', $sheetKey)
            ->select($col === 'Prix partenaire' ? ['montant_final', 'data'] : ($isCo ? ['montant', 'statut'] : [$selectCol]))
            ->cursor();

        foreach ($cursor as $r) {
            if ($selectCol === 'data') {
                $d = json_decode((string) $r->data, true) ?: [];
                $val = isset($d[$col]) && $d[$col] !== null ? (string) $d[$col] : '';
            } else {
                $raw = $r->{$selectCol};
                $val = $raw === null ? '' : (string) $raw;
                if ($col === 'Prix partenaire') {
                    $val = $this->partnerPriceText($sheetKey, $raw, json_decode((string) $r->data, true) ?: [], $company);
                }
                if ($isCo) {
                    $val = $this->montantCoText($r->statut ?? null, $raw);
                }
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
            'values'    => $values,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->requireAdmin();

        if ($request->input('import_type') === 'check_comments') {
            return $this->importCheckComments($request);
        }

        $request->validate([
            'file'         => ['required', 'file', 'max:512000'],
            'mois'         => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
            'entreprise'   => ['required', 'in:kyntus,tisseo'],
            'target_sheet' => ['nullable', 'in:' . implode(',', array_keys(self::SHEETS))],
        ]);

        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        if (!class_exists(\OpenSpout\Reader\XLSX\Reader::class)) {
            return back()->withErrors(['file' => 'OpenSpout est requis pour importer le fichier Excel.']);
        }

        $targetSheet = (string) $request->input('target_sheet', '');
        $onlySheet = $targetSheet !== '' ? $targetSheet : null;

        try {
            $path = $request->file('file')->getRealPath();
            [$sheetsData, $moisHint, $autoDetected] = $this->readWorkbook($path, $onlySheet);

            $mois = (string) $request->input('mois', '');
            if ($mois === '') {
                $mois = (string) $moisHint;
            }
            if (!preg_match('/^\d{4}-\d{2}$/', $mois)) {
                throw new RuntimeException('Mois introuvable : sélectionnez le mois dans le formulaire.');
            }
            if (empty($sheetsData)) {
                if ($onlySheet !== null) {
                    throw new RuntimeException(
                        'Feuille « ' . self::SHEETS[$onlySheet]['label'] . ' » introuvable ou vide dans ce fichier Excel.'
                    );
                }
                throw new RuntimeException('Aucune feuille reconnue (Audits tech, Check-voisinage, Malfaçons OI, Expertises SAV, Taux de coupures).');
            }

            $filename = $request->file('file')->getClientOriginalName();
            $company = strtolower((string) $request->input('entreprise'));
            $hasEpsCol = $this->hasEpsColumn();

            DB::transaction(function () use ($mois, $filename, $sheetsData, $company, $hasEpsCol, $onlySheet) {
                $old = DB::table('penalite_batches')
                    ->where('entreprise', $company)
                    ->where('mois', $mois)
                    ->first();

                $keptComments = [];
                $now = now();

                if ($old) {
                    $selectCols = ['sheet', 'ref', 'statut', 'commentaire', 'etat_export', 'code_cloture_export', 'etat_final'];
                    if ($hasEpsCol) {
                        $selectCols[] = 'eps';
                    }

                    $oldRowsQuery = DB::table('penalite_rows')
                        ->where('batch_id', $old->id)
                        ->whereNotNull('ref')
                        ->where('ref', '!=', '');

                    if ($onlySheet !== null) {
                        $oldRowsQuery->where('sheet', $onlySheet);
                    }

                    $oldRows = $oldRowsQuery
                        ->where(function ($q) use ($hasEpsCol) {
                            $q->where(function ($qq) {
                                $qq->whereNotNull('commentaire')->where('commentaire', '!=', '');
                            })
                                ->orWhereNotNull('statut')
                                ->orWhereNotNull('etat_export')
                                ->orWhereNotNull('etat_final')
                                ->orWhereNotNull('code_cloture_export');

                            if ($hasEpsCol) {
                                $q->orWhere(function ($qq) {
                                    $qq->whereNotNull('eps')->where('eps', '!=', '');
                                });
                            }
                        })
                        ->get($selectCols);

                    foreach ($oldRows as $oldRow) {
                        $refKey = mb_strtoupper(trim((string) $oldRow->ref));
                        $keptComments[$oldRow->sheet][$refKey] = $oldRow;
                    }

                    if ($onlySheet !== null) {
                        // Remplace uniquement la feuille ciblée et conserve toutes les autres feuilles du mois.
                        DB::table('penalite_rows')
                            ->where('batch_id', $old->id)
                            ->where('sheet', $onlySheet)
                            ->delete();

                        $batchId = (int) $old->id;
                        DB::table('penalite_batches')
                            ->where('id', $batchId)
                            ->update(['updated_at' => $now]);
                    } else {
                        DB::table('penalite_rows')->where('batch_id', $old->id)->delete();
                        DB::table('penalite_batches')->where('id', $old->id)->delete();

                        $batchId = DB::table('penalite_batches')->insertGetId([
                            'entreprise'        => $company,
                            'mois'              => $mois,
                            'original_filename' => $filename,
                            'export_file'       => $old->export_file ?? null,
                            'export_at'         => $old->export_at ?? null,
                            'export_count'      => $old->export_count ?? null,
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ]);
                    }
                } else {
                    $batchId = DB::table('penalite_batches')->insertGetId([
                        'entreprise'        => $company,
                        'mois'              => $mois,
                        'original_filename' => $filename,
                        'export_file'       => null,
                        'export_at'         => null,
                        'export_count'      => null,
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ]);
                }

                foreach ($sheetsData as $key => $sheetRows) {
                    $chunk = [];
                    $rowNum = 0;

                    foreach ($sheetRows as $r) {
                        $rowNum++;
                        $ref = $r['ref'] !== '' ? Str::limit($r['ref'], 100, '') : '';
                        $refKey = $ref !== '' ? mb_strtoupper(trim($ref)) : '';
                        $statut = $r['statut'];
                        $comment = $r['commentaire'];

                        if (
                            $refKey !== ''
                            && isset($keptComments[$key][$refKey])
                            && $comment === ''
                            && $statut === null
                            && ($keptComments[$key][$refKey]->statut !== null || (string) $keptComments[$key][$refKey]->commentaire !== '')
                        ) {
                            $statut = $keptComments[$key][$refKey]->statut;
                            $comment = (string) $keptComments[$key][$refKey]->commentaire;
                        }

                        $kept = ($refKey !== '' && isset($keptComments[$key][$refKey])) ? $keptComments[$key][$refKey] : null;
                        $etatExport = $kept->etat_export ?? null;
                        $codeExport = $kept->code_cloture_export ?? null;
                        $etatFinal = $kept->etat_final ?? null;

                        $rowData = [
                            'batch_id'            => $batchId,
                            'sheet'               => $key,
                            'row_number'          => $rowNum,
                            'ref'                 => $ref !== '' ? $ref : null,
                            'etat_export'         => $etatExport,
                            'code_cloture_export' => $codeExport,
                            'kyn'                 => ($r['kyn'] ?? '') !== '' ? Str::limit($r['kyn'], 60, '') : null,
                            'data'                => json_encode(
                                $r['data'],
                                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
                            ),
                            'montant'             => $r['montant'],
                            'statut'              => $statut,
                            'commentaire'         => $comment !== '' ? $comment : null,
                            'etat_final'          => $etatFinal,
                            'montant_final'       => $this->finalAmount($statut, $r['montant'], $etatFinal),
                            'created_at'          => $now,
                            'updated_at'          => $now,
                        ];

                        if ($hasEpsCol) {
                            $rowData['eps'] = ($kept && property_exists($kept, 'eps')) ? $kept->eps : null;
                        }

                        $chunk[] = $rowData;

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

            if ($onlySheet !== null) {
                $msg = 'Feuille « ' . self::SHEETS[$onlySheet]['label'] . ' » (' . $this->moisLabel($mois) . ') mise à jour sans toucher aux autres feuilles.';
            } else {
                $msg = 'Pénalités ' . $this->moisLabel($mois) . ' importées.';
            }

            if (!empty($autoDetected)) {
                $msg .= ' (' . count($autoDetected) . ' colonne(s) détectée(s) automatiquement par contenu : '
                    . implode(', ', array_slice($autoDetected, 0, 6))
                    . (count($autoDetected) > 6 ? '…' : '') . ')';
            }

            $params = ['entreprise' => $company, 'mois' => $mois];
            if ($onlySheet !== null) {
                $params['sheet'] = $onlySheet;
            }

            return redirect()
                ->route('penalites.index', $params)
                ->with('success', $msg);
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors(['file' => 'Import impossible : ' . $e->getMessage()]);
        }
    }

    public function destroy(Request $request, int $batch): RedirectResponse
    {
        $this->requireAdmin();

        $company = strtolower((string) $request->input('entreprise', $request->query('entreprise', '')));
        abort_unless(in_array($company, self::ALLOWED_COMPANIES, true), 404);

        $row = DB::table('penalite_batches')->where('id', $batch)->where('entreprise', $company)->first();
        abort_if(!$row, 404);

        $sheet = (string) $request->input('sheet', $request->query('sheet', ''));
        if ($sheet !== '') {
            abort_unless(isset(self::SHEETS[$sheet]), 404);

            DB::table('penalite_rows')
                ->where('batch_id', $batch)
                ->where('sheet', $sheet)
                ->delete();

            return redirect()
                ->route('penalites.index', ['entreprise' => $company, 'mois' => $row->mois, 'sheet' => $sheet])
                ->with('success', 'Feuille « ' . self::SHEETS[$sheet]['label'] . ' » supprimée (les autres feuilles ont été conservées).');
        }

        DB::transaction(function () use ($batch) {
            DB::table('penalite_rows')->where('batch_id', $batch)->delete();
            DB::table('penalite_batches')->where('id', $batch)->delete();
        });

        return redirect()
            ->route('penalites.index', ['entreprise' => $company])
            ->with('success', 'Mois supprimé.');
    }

    public function comment(Request $request, int $row): JsonResponse
    {
        $this->requireAdmin();

        $data = $request->validate([
            'statut'     => ['nullable', 'in:valide,contestable'],
            'note'       => ['nullable', 'string', 'max:1000'],
            'eps'        => ['nullable', 'string', 'max:255'],
            'etat_final' => ['nullable', 'in:accepte,refuse'],
        ]);

        $company = strtolower((string) $request->input('entreprise', $request->query('entreprise', '')));
        abort_unless(in_array($company, self::ALLOWED_COMPANIES, true), 404);

        $r = DB::table('penalite_rows')
            ->join('penalite_batches', 'penalite_batches.id', '=', 'penalite_rows.batch_id')
            ->where('penalite_rows.id', $row)
            ->where('penalite_batches.entreprise', $company)
            ->select('penalite_rows.*')
            ->first();

        abort_if(!$r || !isset(self::SHEETS[$r->sheet]) || !self::SHEETS[$r->sheet]['editable'], 404);

        $statut = $data['statut'] ?? null;
        $statut = $statut === '' ? null : $statut;
        $commentaire = $this->formatComment($statut, (string) ($data['note'] ?? ''));
        $etatFinal = $request->has('etat_final') ? ($data['etat_final'] ?? null) : $r->etat_final;
        $etatFinal = $etatFinal ?: null;
        $final = $this->finalAmount($statut, (float) $r->montant, $etatFinal);

        $update = [
            'statut'        => $statut,
            'commentaire'   => $commentaire !== '' ? $commentaire : null,
            'etat_final'    => $etatFinal,
            'montant_final' => $final,
            'updated_at'    => now(),
        ];

        $epsVal = null;
        if ($request->has('eps') && $r->sheet === 'malfacons' && $this->hasEpsColumn()) {
            $epsTrim = trim((string) ($data['eps'] ?? ''));
            $epsVal = $epsTrim !== '' ? Str::limit($epsTrim, 255, '') : null;
            $update['eps'] = $epsVal;
        }

        DB::table('penalite_rows')->where('id', $row)->update($update);

        return response()->json([
            'ok'            => true,
            'commentaire'   => $commentaire,
            'eps'           => $epsVal,
            'montant_final' => $final,
            'totals'        => $this->totals((int) $r->batch_id),
        ]);
    }

    /**
     * Enregistrement groupé en une seule requête HTTP :
     * regroupe les lignes identiques pour exécuter un seul UPDATE WHERE id IN (...)
     * par combinaison distincte, dans une unique transaction, puis recalcule les totaux une seule fois.
     */
    public function bulkComment(Request $request): JsonResponse
    {
        $this->requireAdmin();

        $company = strtolower((string) $request->input('entreprise', $request->query('entreprise', '')));
        abort_unless(in_array($company, self::ALLOWED_COMPANIES, true), 404);

        $data = $request->validate([
            'items'              => ['required', 'array', 'min:1'],
            'items.*.id'         => ['required', 'integer'],
            'items.*.statut'     => ['nullable', 'in:valide,contestable'],
            'items.*.note'       => ['nullable', 'string', 'max:1000'],
            'items.*.eps'        => ['nullable', 'string', 'max:255'],
            'items.*.etat_final' => ['nullable', 'in:accepte,refuse'],
        ]);

        // Déduplique les IDs en conservant la dernière valeur reçue pour chaque ligne.
        $byId = [];
        foreach ($data['items'] as $item) {
            $byId[(int) $item['id']] = $item;
        }
        $allIds = array_keys($byId);

        $editableSheets = array_keys(array_filter(self::SHEETS, fn ($s) => !empty($s['editable'])));
        $allowedMap = [];
        $batchIds = [];

        foreach (array_chunk($allIds, 1000) as $idChunk) {
            $chunkRows = DB::table('penalite_rows')
                ->join('penalite_batches', 'penalite_batches.id', '=', 'penalite_rows.batch_id')
                ->where('penalite_batches.entreprise', $company)
                ->whereIn('penalite_rows.sheet', $editableSheets)
                ->whereIn('penalite_rows.id', $idChunk)
                ->select('penalite_rows.id', 'penalite_rows.batch_id', 'penalite_rows.sheet', 'penalite_rows.etat_final')
                ->get();

            foreach ($chunkRows as $cr) {
                $allowedMap[(int) $cr->id] = $cr;
                $batchIds[(int) $cr->batch_id] = true;
            }
        }

        abort_if(empty($allowedMap), 404);

        $hasEpsCol = $this->hasEpsColumn();
        $groups = [];

        foreach ($byId as $id => $item) {
            if (!isset($allowedMap[$id])) {
                continue;
            }

            $statut = $item['statut'] ?? null;
            $statut = $statut === '' ? null : $statut;
            $formatted = $this->formatComment($statut, (string) ($item['note'] ?? ''));
            $commentaire = $formatted !== '' ? $formatted : null;

            $includeEps = array_key_exists('eps', $item)
                && $hasEpsCol
                && $allowedMap[$id]->sheet === 'malfacons';

            $epsVal = null;
            if ($includeEps) {
                $epsTrim = trim((string) ($item['eps'] ?? ''));
                $epsVal = $epsTrim !== '' ? Str::limit($epsTrim, 255, '') : null;
            }

            $etatFinal = array_key_exists('etat_final', $item) ? $item['etat_final'] : $allowedMap[$id]->etat_final;
            $etatFinal = $etatFinal ?: null;

            $groupKey = json_encode([$statut, $commentaire, $includeEps, $epsVal, $etatFinal], JSON_UNESCAPED_UNICODE);
            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = [
                    'statut'      => $statut,
                    'commentaire' => $commentaire,
                    'include_eps' => $includeEps,
                    'eps'         => $epsVal,
                    'etat_final'  => $etatFinal,
                    'ids'         => [],
                ];
            }
            $groups[$groupKey]['ids'][] = $id;
        }

        $now = now();
        DB::transaction(function () use ($groups, $now) {
            foreach ($groups as $g) {
                $update = [
                    'statut'        => $g['statut'],
                    'commentaire'   => $g['commentaire'],
                    'etat_final'    => $g['etat_final'],
                    'montant_final' => ($g['statut'] === 'contestable' && $g['etat_final'] !== 'refuse')
                        ? 0.0
                        : DB::raw('ROUND(montant, 2)'),
                    'updated_at'    => $now,
                ];

                if ($g['include_eps']) {
                    $update['eps'] = $g['eps'];
                }

                foreach (array_chunk($g['ids'], 500) as $idChunk) {
                    DB::table('penalite_rows')->whereIn('id', $idChunk)->update($update);
                }
            }
        });

        $updatedIds = array_keys($allowedMap);
        $updated = [];
        foreach (array_chunk($updatedIds, 1000) as $idChunk) {
            $finals = DB::table('penalite_rows')
                ->whereIn('id', $idChunk)
                ->pluck('montant_final', 'id');

            foreach ($finals as $id => $mf) {
                $updated[(string) $id] = ['montant_final' => (float) $mf];
            }
        }

        $firstBatchId = array_key_first($batchIds);
        $totals = $firstBatchId ? $this->totals((int) $firstBatchId) : null;

        return response()->json([
            'ok'      => true,
            'count'   => count($updatedIds),
            'updated' => $updated,
            'totals'  => $totals,
        ]);
    }

    public function export(Request $request, int $batch, string $sheet): BinaryFileResponse
    {
        $company = strtolower((string) $request->query('entreprise', ''));
        abort_unless(in_array($company, self::ALLOWED_COMPANIES, true), 404);
        abort_unless($sheet === 'all' || isset(self::SHEETS[$sheet]), 404);

        $b = DB::table('penalite_batches')->where('id', $batch)->where('entreprise', $company)->first();
        abort_if(!$b, 404);
        abort_unless(class_exists(\OpenSpout\Writer\XLSX\Writer::class), 500, 'OpenSpout requis pour exporter.');

        $keys = $sheet === 'all' ? array_keys(self::SHEETS) : [$sheet];
        $commentLabel = $this->commentColLabel($company);
        $hasEpsCol = $this->hasEpsColumn();

        $baseTmp = tempnam(sys_get_temp_dir(), 'pen');
        $tmp = $baseTmp . '.xlsx';
        @unlink($baseTmp);

        $writer = new \OpenSpout\Writer\XLSX\Writer();
        $writer->openToFile($tmp);

        $headStyle = (new \OpenSpout\Common\Entity\Style\Style())
            ->setFontBold()
            ->setFontColor(\OpenSpout\Common\Entity\Style\Color::WHITE)
            ->setBackgroundColor(\OpenSpout\Common\Entity\Style\Color::rgb(15, 42, 102));

        $firstSheet = true;

        if ($sheet === 'all') {
            $writer->getCurrentSheet()->setName('Résumé');
            $firstSheet = false;

            $t = $this->totals((int) $batch);
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(
                ['Pénalités ' . $this->moisLabel((string) $b->mois), 'Montant net', 'Montant brut'],
                $headStyle
            ));
            foreach (self::SHEETS as $k => $spec) {
                $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(
                    [$spec['label'], (float) $t['sheets'][$k]['net'], (float) $t['sheets'][$k]['brut']]
                ));
            }
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(
                ['Total', (float) $t['net'], (float) $t['brut']],
                $headStyle
            ));
        }

        foreach ($keys as $k) {
            $spec = self::SHEETS[$k];
            $sheetName = $this->safeSheetName($spec['label']);
            $includeEps = ($k === 'malfacons' && $hasEpsCol);

            if ($firstSheet) {
                $writer->getCurrentSheet()->setName($sheetName);
                $firstSheet = false;
            } else {
                $writer->addNewSheetAndMakeItCurrent()->setName($sheetName);
            }

            $labels = array_column($spec['cols'], 0);
            $headers = [];
            foreach ($labels as $l) {
                $headers[] = $l;
                if ($l === $spec['ref']) {
                    $headers[] = 'KYN';
                }
            }
            foreach (array_keys($this->exportCols($spec)) as $ecl) {
                $headers[] = $ecl;
            }
            $headers[] = 'Montant';
            if ($spec['editable']) {
                $headers[] = $commentLabel;
                if ($includeEps) {
                    $headers[] = 'EPS';
                }
                $headers[] = $this->montantCoLabel($company);
                $headers[] = 'Etat final';
                $headers[] = 'Montant final';
                if ($this->hasPartnerPrice($k)) {
                    $headers[] = 'Prix partenaire';
                }
            }
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues($headers, $headStyle));

            DB::table('penalite_rows')
                ->where('batch_id', $batch)
                ->where('sheet', $k)
                ->orderBy('row_number')
                ->chunk(1000, function ($rows) use ($writer, $labels, $spec, $includeEps, $k, $company) {
                    foreach ($rows as $r) {
                        $d = json_decode((string) $r->data, true) ?: [];
                        $line = [];
                        foreach ($labels as $l) {
                            $vStr = (string) ($d[$l] ?? '');
                            $isSafeNum = $vStr !== ''
                                && is_numeric($vStr)
                                && !preg_match('/^0\d/', $vStr)
                                && !preg_match('/[eE]/', $vStr)
                                && strlen(preg_replace('/\D/', '', $vStr) ?? '') < 15;
                            $line[] = $isSafeNum ? $vStr + 0 : $vStr;

                            if ($l === $spec['ref']) {
                                $line[] = (string) ($r->kyn ?? '');
                            }
                        }
                        foreach ($this->exportCols($spec) as $ecDb) {
                            $line[] = (string) ($r->{$ecDb} ?? '');
                        }
                        $line[] = (float) $r->montant;
                        if ($spec['editable']) {
                            $line[] = (string) $r->commentaire;
                            if ($includeEps) {
                                $line[] = (string) ($r->eps ?? '');
                            }
                            $line[] = $this->montantCoValue($r->statut ?? null, $r->montant);
                            $line[] = match ($r->etat_final) { 'accepte' => 'Accepté', 'refuse' => 'Refusé', default => '' };
                            $line[] = $r->montant_final === null ? '' : (float) $r->montant_final;
                            if ($this->hasPartnerPrice($k)) {
                                $prix = $this->partnerPriceText($k, $r->montant_final, $d, $company);
                                $line[] = $prix === '' ? '' : (float) $prix;
                            }
                        }
                        $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues($line));
                    }
                });
        }

        $writer->close();

        $suffix = $sheet === 'all' ? 'complet' : Str::slug(self::SHEETS[$sheet]['label'], '_');
        $downloadName = "penalites_{$company}_{$b->mois}_{$suffix}.xlsx";

        return response()->download($tmp, $downloadName)->deleteFileAfterSend(true);
    }

    /* ===================================================================== */
    /*  2. Helpers : autorisation, totaux, doublons & formatage               */
    /* ===================================================================== */

    /**
     * Détecte les EPS/LOR présents à la fois dans "check" et "coupures"
     * pour le même mois (batch) avec une pénalité != 0 dans les DEUX feuilles.
     *
     * @return array<string, array{check: float, coupures: float}>
     */
    private function detectCheckCoupureConflicts(int $batchId): array
    {
        $rows = DB::table('penalite_rows')
            ->where('batch_id', $batchId)
            ->whereIn('sheet', ['check', 'coupures'])
            ->whereNotNull('ref')
            ->where('ref', '!=', '')
            ->whereRaw('COALESCE(montant_final, montant, 0) > 0')
            ->get(['sheet', 'ref', 'montant', 'montant_final']);

        $bySheet = ['check' => [], 'coupures' => []];

        foreach ($rows as $r) {
            $refKey = mb_strtoupper(trim((string) $r->ref));
            $val = (float) ($r->montant_final ?? $r->montant ?? 0);
            if ($val > 0) {
                $bySheet[$r->sheet][$refKey] = ($bySheet[$r->sheet][$refKey] ?? 0.0) + $val;
            }
        }

        $conflicts = [];
        foreach ($bySheet['check'] as $refKey => $checkAmt) {
            if (isset($bySheet['coupures'][$refKey])) {
                $conflicts[$refKey] = [
                    'check'    => round($checkAmt, 2),
                    'coupures' => round($bySheet['coupures'][$refKey], 2),
                ];
            }
        }

        return $conflicts;
    }

    /**
     * Détecte les doublons dans les mois précédents pour la MÊME feuille uniquement
     * (ex: audits avec audits, check avec check, etc.) et la même entreprise.
     *
     * @param  string[] $refs
     * @return array<string, string[]>  ['EPS123...' => ['2026-02', '2026-01']]
     */
    private function detectHistoricalDuplicates(string $company, string $currentMois, string $sheetKey, array $refs): array
    {
        if (empty($refs) || $currentMois === '') {
            return [];
        }

        $duplicates = [];

        foreach (array_chunk($refs, 500) as $chunk) {
            $matches = DB::table('penalite_rows')
                ->join('penalite_batches', 'penalite_batches.id', '=', 'penalite_rows.batch_id')
                ->where('penalite_batches.entreprise', $company)
                ->where('penalite_batches.mois', '<', $currentMois)
                ->where('penalite_rows.sheet', $sheetKey)
                ->whereIn(DB::raw('UPPER(TRIM(penalite_rows.ref))'), $chunk)
                ->orderByDesc('penalite_batches.mois')
                ->get([
                    DB::raw('UPPER(TRIM(penalite_rows.ref)) AS ref_key'),
                    'penalite_batches.mois',
                ]);

            foreach ($matches as $m) {
                $duplicates[$m->ref_key][] = (string) $m->mois;
            }
        }

        foreach ($duplicates as $refKey => $moisList) {
            $duplicates[$refKey] = array_values(array_unique($moisList));
        }

        return $duplicates;
    }

    private function isAdmin(): bool
    {
        return strtolower((string) (auth()->user()->role ?? '')) === 'admin';
    }

    private function requireAdmin(): void
    {
        abort_unless($this->isAdmin(), 403, 'Action réservée aux administrateurs.');
    }

    private function hasEpsColumn(): bool
    {
        if ($this->epsColExists === null) {
            $this->epsColExists = Schema::hasColumn('penalite_rows', 'eps');
        }
        return $this->epsColExists;
    }

    private function isMalfacon(array $spec): bool
    {
        return ($spec['sheet'] ?? '') === 'Malfaçons OI';
    }

    private function companyLabel(string $company): string
    {
        return $company === 'tisseo' ? 'TISSEO' : 'KYNTUS';
    }

    private function commentColLabel(string $company): string
    {
        return 'Commentaire ' . $this->companyLabel($company);
    }

    /** Libellé de la colonne « Montant KYNTUS » / « Montant TISSEO » (montant après NOTRE contestation, avant réponse Bouygues). */
    private function montantCoLabel(string $company): string
    {
        return 'Montant ' . $this->companyLabel($company);
    }

    /** @return string[] libellés acceptés pour cette colonne (anciens liens de filtre inclus). */
    private function montantCoLabels(string $company): array
    {
        return array_values(array_unique([$this->montantCoLabel($company), 'Montant KYNTUS', 'Montant TISSEO']));
    }

    /** Montant Kyntus : Contestable => 0, sinon montant initial (indépendant de la réponse Bouygues). */
    private function montantCoValue(?string $statut, $montant): float
    {
        return $statut === 'contestable' ? 0.0 : round((float) $montant, 2);
    }

    private function montantCoText(?string $statut, $montant): string
    {
        return number_format($this->montantCoValue($statut, $montant), 2, '.', '');
    }

    private function formatComment(?string $statut, string $note): string
    {
        $note = trim($note);
        if ($statut !== null) {
            return ($statut === 'contestable' ? 'Contestable' : 'Validé') . ($note !== '' ? ' - ' . $note : '');
        }
        return $note;
    }

    /** @return array<string, string> libellé de colonne => colonne SQL (feuilles qui reçoivent l'export). */
    private function exportCols(array $spec): array
    {
        return $spec['export_cols'] ?? [];
    }

    private function moisLabel(string $mois): string
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $mois, $m)) {
            return '';
        }
        return (self::MONTHS_FR[$m[2]] ?? $m[2]) . ' ' . $m[1];
    }

    private function safeSheetName(string $name): string
    {
        $clean = preg_replace('/[\\\\\\/\\?\\*\\[\\]:]/', ' ', $name) ?? $name;
        $clean = trim(preg_replace('/\s+/', ' ', $clean) ?? $clean);
        return mb_substr($clean !== '' ? $clean : 'Feuille', 0, 31);
    }

    private function emptyTotals(): array
    {
        $t = ['sheets' => [], 'brut' => 0.0, 'net' => 0.0];
        foreach (self::SHEETS as $k => $_) {
            $t['sheets'][$k] = [
                'n' => 0, 'brut' => 0.0, 'net' => 0.0,
                'valide' => 0, 'contestable' => 0, 'sans' => 0,
            ];
        }
        return $t;
    }

    private function totals(int $batchId): array
    {
        $t = $this->emptyTotals();
        $rows = DB::table('penalite_rows')
            ->where('batch_id', $batchId)
            ->selectRaw("
                sheet,
                COUNT(*) AS n,
                COALESCE(SUM(montant), 0) AS brut,
                COALESCE(SUM(CASE WHEN statut = 'contestable' AND COALESCE(etat_final, '') <> 'refuse' THEN 0 ELSE montant END), 0) AS net,
                SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) AS nb_val,
                SUM(CASE WHEN statut = 'contestable' THEN 1 ELSE 0 END) AS nb_cont
            ")
            ->groupBy('sheet')
            ->get();

        foreach ($rows as $r) {
            if (!isset($t['sheets'][$r->sheet])) {
                continue;
            }
            $t['sheets'][$r->sheet] = [
                'n'           => (int) $r->n,
                'brut'        => round((float) $r->brut, 2),
                'net'         => round((float) $r->net, 2),
                'valide'      => (int) $r->nb_val,
                'contestable' => (int) $r->nb_cont,
                'sans'        => (int) $r->n - (int) $r->nb_val - (int) $r->nb_cont,
            ];
            $t['brut'] += (float) $r->brut;
            $t['net'] += (float) $r->net;
        }

        $t['brut'] = round($t['brut'], 2);
        $t['net'] = round($t['net'], 2);

        return $t;
    }

    /** Contestation acceptée (ou en attente) : 0 ; contestation refusée : montant initial. */
    private function finalAmount(?string $statut, float $montant, ?string $etatFinal = null): float
    {
        return ($statut === 'contestable' && $etatFinal !== 'refuse') ? 0.0 : round($montant, 2);
    }

    private function hasPartnerPrice(string $sheetKey): bool
    {
        return $sheetKey === 'audits' || isset(self::PARTNER_PRICES[$sheetKey]);
    }

    /** Grille effective selon l'entreprise et la feuille. */
    private function partnerPriceGrid(string $sheetKey, string $company = 'kyntus'): array
    {
        $grid = self::PARTNER_PRICES[$sheetKey] ?? [];
        if (strtolower($company) === 'tisseo' && isset(self::PARTNER_PRICES_TISSEO[$sheetKey])) {
            $grid = array_replace($grid, self::PARTNER_PRICES_TISSEO[$sheetKey]);
        }

        return $grid;
    }

    /** Prix partenaire quand le montant initial est retenu ; null si inconnu. */
    private function partnerPrice(string $sheetKey, float $montant, array $data, string $company = 'kyntus'): ?float
    {
        if ($sheetKey === 'audits') {
            $crit = str_replace(',', '.', trim((string) ($data['nb_critiques'] ?? '')));
            $maj = str_replace(',', '.', trim((string) ($data['nb_majeures'] ?? '')));
            if ((float) $crit > 0) {
                return (float) self::AUDIT_PRICE_CRITIQUE;
            }
            foreach (self::AUDIT_PRICE_MAJEURES as $min => $prix) {
                if ((float) $maj >= $min) {
                    return (float) $prix;
                }
            }
            return 0.0;
        }

        $grid = $this->partnerPriceGrid($sheetKey, $company);
        $prix = $grid[number_format($montant, 2, '.', '')] ?? null;

        return $prix === null ? null : (float) $prix;
    }

    /** Prix partenaire affiché (« 90.00 ») selon le montant final ; vide si inconnu. */
    private function partnerPriceText(string $sheetKey, $montantFinal, array $data, string $company = 'kyntus'): string
    {
        if ($montantFinal === null || !$this->hasPartnerPrice($sheetKey)) {
            return '';
        }
        // Montant final = 0 => Prix partenaire = 0 (toutes les feuilles, audits compris).
        if (round((float) $montantFinal, 2) == 0.0) {
            return '0.00';
        }
        $prix = $this->partnerPrice($sheetKey, (float) $montantFinal, $data, $company);

        return $prix === null ? '' : number_format($prix, 2, '.', '');
    }

    private function partnerPriceSql(string $sheetKey, string $company = 'kyntus'): string
    {
        $sql = "CASE WHEN `montant_final` = 0 THEN '0.00'";

        if ($sheetKey === 'audits') {
            $num = fn (string $label) => "CAST(REPLACE(COALESCE(JSON_UNQUOTE(JSON_EXTRACT(`data`, "
                . $this->jsonPathLiteral($label) . ")), ''), ',', '.') AS DECIMAL(10,2))";
            $sql .= ' WHEN ' . $num('nb_critiques') . " > 0 THEN '" . number_format(self::AUDIT_PRICE_CRITIQUE, 2, '.', '') . "'";
            foreach (self::AUDIT_PRICE_MAJEURES as $min => $prix) {
                $sql .= ' WHEN ' . $num('nb_majeures') . " >= {$min} THEN '" . number_format((float) $prix, 2, '.', '') . "'";
            }

            return $sql . " ELSE '0.00' END";
        }

        foreach ($this->partnerPriceGrid($sheetKey, $company) as $montant => $prix) {
            $sql .= ' WHEN `montant_final` = ' . $montant . " THEN '" . number_format((float) $prix, 2, '.', '') . "'";
        }

        return $sql . " ELSE '' END";
    }

    private function norm(string $s): string
    {
        $s = Str::lower(Str::ascii(trim($s)));
        return trim(preg_replace('/\s+/', ' ', $s) ?? $s);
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

    /* ===================================================================== */
    /*  3. Helpers : filtres par colonne                                      */
    /* ===================================================================== */

    private function colMap(array $spec, string $company): array
    {
        $map = [];
        foreach ($spec['cols'] as [$label]) {
            $map[$label] = ['JSON_UNQUOTE(JSON_EXTRACT(`data`, ' . $this->jsonPathLiteral($label) . '))', []];
        }
        $map['KYN'] = ['`kyn`', []];
        foreach ($this->exportCols($spec) as $ecLabel => $ecDb) {
            $map[$ecLabel] = ['`' . $ecDb . '`', []];
        }
        $map['Montant'] = ['`montant`', []];
        if ($spec['editable']) {
            $map[$this->commentColLabel($company)] = ['`commentaire`', []];
            $map['Commentaire KYNTUS'] = ['`commentaire`', []];
            $map['Commentaire TISSEO'] = ['`commentaire`', []];
            if ($this->isMalfacon($spec) && $this->hasEpsColumn()) {
                $map['EPS'] = ['`eps`', []];
            }
            $coExpr = "CAST(CASE WHEN `statut` = 'contestable' THEN 0 ELSE ROUND(`montant`, 2) END AS DECIMAL(12,2))";
            foreach ($this->montantCoLabels($company) as $coLabel) {
                $map[$coLabel] = [$coExpr, []];
            }
            $map['Montant final'] = ['`montant_final`', []];
            $map['Etat final'] = ['`etat_final`', []];
            $sheetKey = array_search($spec, self::SHEETS, true);
            if ($this->hasPartnerPrice((string) $sheetKey)) {
                $map['Prix partenaire'] = [$this->partnerPriceSql($sheetKey, $company), []];
            }
        }
        return $map;
    }

    /** Chemin JSON inséré en littéral SQL (libellés issus de SHEETS uniquement, jamais de la saisie utilisateur). */
    private function jsonPathLiteral(string $label): string
    {
        $path = '$."' . str_replace(['\\', '"', "'", '?'], ['', '', "''", ''], $label) . '"';

        return "'" . $path . "'";
    }

    /**
     * Repli : applique les filtres de colonne en PHP quand le SQL JSON échoue sur le serveur.
     * La recherche et le statut restent filtrés en SQL (requête de base).
     */
    private function phpFilteredPage($base, array $spec, string $company, array $flt, array $sel, int $perPage, Request $request): LengthAwarePaginator
    {
        $direct = [
            'KYN'                => 'kyn',
            'Montant'            => 'montant',
            'Commentaire KYNTUS' => 'commentaire',
            'Commentaire TISSEO' => 'commentaire',
            'EPS'                => 'eps',
            'Montant final'      => 'montant_final',
            'Etat final'         => 'etat_final',
        ];
        foreach ($this->exportCols($spec) as $label => $dbCol) {
            $direct[$label] = $dbCol;
        }

        $coLabels = $this->montantCoLabels($company);
        $cell = function ($r, array $d, string $col) use ($direct, $coLabels, $company): string {
            if (in_array($col, $coLabels, true)) {
                return $this->montantCoText($r->statut ?? null, $r->montant);
            }
            if ($col === 'Prix partenaire') {
                return $this->partnerPriceText($r->sheet, $r->montant_final, $d, $company);
            }
            $v = isset($direct[$col]) ? ($r->{$direct[$col]} ?? null) : ($d[$col] ?? null);

            return $v === null ? '' : (string) $v;
        };

        $matched = [];
        foreach ($base->orderBy('row_number')->cursor() as $r) {
            $d = json_decode((string) $r->data, true) ?: [];

            foreach ($flt as $col => $text) {
                if (mb_stripos($cell($r, $d, $col), $text) === false) {
                    continue 2;
                }
            }
            foreach ($sel as $col => $vals) {
                if (!in_array($cell($r, $d, $col), $vals, true)) {
                    continue 2;
                }
            }
            $matched[] = $r;
        }

        $page = max(1, (int) $request->query('page', 1));

        return new LengthAwarePaginator(
            array_slice($matched, ($page - 1) * $perPage, $perPage),
            count($matched),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    private function cleanFlt($raw, array $spec, string $company): array
    {
        $out = [];
        $map = $this->colMap($spec, $company);
        foreach ((array) $raw as $col => $val) {
            if (isset($map[$col]) && is_string($val) && trim($val) !== '') {
                $out[$col] = trim($val);
            }
        }
        return $out;
    }

    private function cleanSel($raw, array $spec, string $company): array
    {
        $out = [];
        $map = $this->colMap($spec, $company);
        foreach ((array) $raw as $col => $vals) {
            if (!isset($map[$col]) || !is_array($vals)) {
                continue;
            }
            $vals = array_values(array_filter(
                array_map(fn ($v) => is_scalar($v) ? (string) $v : null, $vals),
                fn ($v) => $v !== null
            ));
            if ($vals) {
                $out[$col] = array_slice($vals, 0, 500);
            }
        }
        return $out;
    }

    private function applyColFilters($query, array $spec, string $company, array $flt, array $sel): void
    {
        $map = $this->colMap($spec, $company);

        foreach ($flt as $col => $text) {
            [$expr, $bind] = $map[$col];
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $text) . '%';
            $query->whereRaw("COALESCE(CAST({$expr} AS CHAR), '') LIKE ?", array_merge($bind, [$like]));
        }

        foreach ($sel as $col => $vals) {
            [$expr, $bind] = $map[$col];
            $hasEmpty = in_array('', $vals, true);
            $vals = array_values(array_filter($vals, fn ($v) => $v !== ''));
            $parts = [];
            $bindings = [];

            if ($vals) {
                $placeholders = implode(',', array_fill(0, count($vals), '?'));
                $parts[] = "CAST({$expr} AS CHAR) IN ({$placeholders})";
                $bindings = array_merge($bind, $vals);
            }
            if ($hasEmpty) {
                $parts[] = "COALESCE(CAST({$expr} AS CHAR), '') = ''";
                $bindings = array_merge($bindings, $bind);
            }
            if ($parts) {
                $query->whereRaw('(' . implode(' OR ', $parts) . ')', $bindings);
            }
        }
    }

    /* ===================================================================== */
    /*  4. Helpers : import Excel & commentaires export                       */
    /* ===================================================================== */

    private function importCheckComments(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'file'       => ['required', 'file', 'max:512000'],
            'entreprise' => ['required', 'in:kyntus,tisseo'],
            'batch_id'   => ['required', 'integer'],
        ]);

        $batch = DB::table('penalite_batches')
            ->where('id', $data['batch_id'])
            ->where('entreprise', $data['entreprise'])
            ->first();
        abort_if(!$batch, 404);

        $back = redirect()->route('penalites.index', [
            'entreprise' => $data['entreprise'],
            'mois'       => $batch->mois,
            'sheet'      => 'check',
        ]);

        $file = $request->file('file');
        if (strtolower((string) $file->getClientOriginalExtension()) !== 'xlsx') {
            return $back->withErrors(['file' => "Le fichier d'export doit être un .xlsx."]);
        }
        if (!class_exists(\OpenSpout\Reader\XLSX\Reader::class)) {
            return $back->withErrors(['file' => 'OpenSpout est requis pour lire le fichier.']);
        }

        @set_time_limit(0);
        @ini_set('memory_limit', '1024M');

        try {
            [$found] = $this->readCheckExport($file->getRealPath(), $data['entreprise']);
            $expectedPrefix = $data['entreprise'] === 'tisseo' ? 'LOR' : 'EPS';

            $rowIds = [];
            $checkRows = DB::table('penalite_rows')
                ->where('batch_id', $batch->id)
                ->where('sheet', 'check')
                ->get(['id', 'ref']);

            foreach ($checkRows as $r) {
                if ($r->ref === null || $r->ref === '') {
                    continue;
                }
                $ref = strtoupper(trim((string) $r->ref));
                if (str_starts_with($ref, $expectedPrefix)) {
                    $rowIds[$ref][] = (int) $r->id;
                }
            }

            $matched = array_intersect_key($found, $rowIds);
            if (!$matched) {
                throw new RuntimeException(
                    "Aucun ID RDV de l'export ne correspond aux interventions de ce mois (" . count($found) . " ID lus). Rien n'a été modifié."
                );
            }

            $linkedRowsCount = 0;
            DB::transaction(function () use ($batch, $matched, $rowIds, $file, &$linkedRowsCount) {
                DB::table('penalite_rows')
                    ->where('batch_id', $batch->id)
                    ->where('sheet', 'check')
                    ->update(['etat_export' => null, 'code_cloture_export' => null]);

                foreach ($matched as $key => $vals) {
                    DB::table('penalite_rows')
                        ->whereIn('id', $rowIds[$key])
                        ->update([
                            'etat_export'         => $vals['etat'] !== '' ? $vals['etat'] : null,
                            'code_cloture_export' => $vals['code'] !== '' ? $vals['code'] : null,
                        ]);
                    $linkedRowsCount += count($rowIds[$key]);
                }

                DB::table('penalite_batches')->where('id', $batch->id)->update([
                    'export_file'  => Str::limit($file->getClientOriginalName(), 250, ''),
                    'export_at'    => now(),
                    'export_count' => $linkedRowsCount,
                    'updated_at'   => now(),
                ]);
            });

            $notFound = count($found) - count($matched);
            return $back->with(
                'success',
                "Etat et code clôture importés : {$linkedRowsCount} ligne(s) liée(s) par ID RDV"
                . ($notFound > 0 ? " · {$notFound} ID du fichier absents de ce mois" : '')
                . ". L'ancien export a été remplacé."
            );
        } catch (Throwable $e) {
            report($e);
            return $back->withErrors(['file' => $e->getMessage()]);
        }
    }

    /**
     * Lit l'export (xlsx) : pour chaque numéro d'intervention, retourne « etat » et « codeCloture ».
     *
     * @return array{0: array<string, array{etat: string, code: string}>, 1: int}
     */
    private function readCheckExport(string $path, string $company): array
    {
        $expectedPrefix = strtolower($company) === 'tisseo' ? 'LOR' : 'EPS';
        $seenHeaders = [];
        $key = fn ($v) => preg_replace('/[^a-z0-9]/', '', $this->norm($this->stringify($v))) ?? '';

        $idHeaders   = ['numintervention', 'numerointervention', 'interventionnumber', 'idintervention', 'idrdv', 'numrdv'];
        $etatHeaders = ['etat', 'etatintervention'];
        $codeHeaders = ['codecloture', 'codedecloture'];

        $reader = new \OpenSpout\Reader\XLSX\Reader();
        $reader->open($path);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $hdr = null;
                $idCol = $etatCol = $codeCol = null;
                $buffer = [];
                $decided = false;
                $out = [];
                $scan = 0;

                $decide = function () use (&$hdr, &$idCol, &$buffer, &$decided, $expectedPrefix, $idHeaders) {
                    $decided = true;
                    foreach ($hdr as $i => $h) {
                        if (in_array($h, $idHeaders, true)) {
                            $idCol = $i;
                            return;
                        }
                    }
                    $best = 0;
                    foreach ($hdr as $i => $_) {
                        $hit = 0;
                        foreach ($buffer as $row) {
                            if (str_starts_with(strtoupper(trim($this->stringify($row[$i] ?? null))), $expectedPrefix)) {
                                $hit++;
                            }
                        }
                        if ($hit > $best) {
                            $best = $hit;
                            $idCol = $i;
                        }
                    }
                };

                $collect = function (array $vals) use (&$idCol, &$etatCol, &$codeCol, &$out) {
                    $id = strtoupper(trim($this->stringify($vals[$idCol] ?? null)));
                    if ($id === '') {
                        return;
                    }
                    $etat = $etatCol === null ? '' : trim($this->stringify($vals[$etatCol] ?? null));
                    $code = $codeCol === null ? '' : trim($this->stringify($vals[$codeCol] ?? null));
                    if ($etat === '' && $code === '') {
                        return;
                    }
                    $out[$id] = [
                        'etat' => mb_substr($etat, 0, 60),
                        'code' => mb_substr($code, 0, 120),
                    ];
                };

                foreach ($sheet->getRowIterator() as $row) {
                    $vals = $this->rowValues($row);

                    if ($hdr === null) {
                        $nonEmpty = count(array_filter($vals, fn ($v) => trim($this->stringify($v)) !== ''));
                        if ($nonEmpty < 2) {
                            if (++$scan > 30) {
                                break;
                            }
                            continue;
                        }
                        $hdr = array_map($key, $vals);
                        $seenHeaders = array_values(array_unique(array_merge(
                            $seenHeaders,
                            array_filter(array_map(fn ($v) => trim($this->stringify($v)), $vals))
                        )));
                        foreach ($hdr as $i => $h) {
                            if ($etatCol === null && in_array($h, $etatHeaders, true)) {
                                $etatCol = $i;
                            }
                            if ($codeCol === null && in_array($h, $codeHeaders, true)) {
                                $codeCol = $i;
                            }
                        }
                        if ($etatCol === null && $codeCol === null) {
                            break; // cette feuille n'a ni etat ni codeCloture
                        }
                        continue;
                    }

                    if (!$decided) {
                        $buffer[] = $vals;
                        if (count($buffer) >= 50) {
                            $decide();
                            if ($idCol === null) {
                                break;
                            }
                            foreach ($buffer as $b) {
                                $collect($b);
                            }
                            $buffer = [];
                        }
                        continue;
                    }

                    $collect($vals);
                }

                if ($hdr !== null && !$decided && ($etatCol !== null || $codeCol !== null)) {
                    $decide();
                    if ($idCol !== null) {
                        foreach ($buffer as $b) {
                            $collect($b);
                        }
                    }
                }

                if ($decided && $idCol !== null && $out) {
                    return [$out, count($out)];
                }
            }
        } finally {
            $reader->close();
        }

        throw new RuntimeException(
            "Colonnes introuvables dans l'export : il faut une colonne numIntervention ({$expectedPrefix}...) et les colonnes « etat » et/ou « codeCloture »."
            . ($seenHeaders ? ' Colonnes lues : ' . implode(', ', array_slice($seenHeaders, 0, 14)) . '.' : '')
        );
    }

    /**
     * @return array{0: array<string, array<int, array>>, 1: ?string, 2: array<int, string>}
     */
    private function readWorkbook(string $path, ?string $onlySheet = null): array
    {
        $byName = [];
        foreach (self::SHEETS as $key => $spec) {
            $byName[$this->norm($spec['sheet'])] = $key;
        }

        $result = [];
        $moisHint = null;
        $autoDetected = [];
        $nonResumeCount = 0;
        $lastNonResumeIdx = null;

        $reader = new \OpenSpout\Reader\XLSX\Reader();
        $reader->open($path);
        try {
            $sheetIdx = 0;
            foreach ($reader->getSheetIterator() as $sheet) {
                $sheetIdx++;
                $name = $this->norm((string) $sheet->getName());

                if ($name === 'resume') {
                    $rowCount = 0;
                    foreach ($sheet->getRowIterator() as $row) {
                        $rowCount++;
                        $joined = $this->norm(implode(' ', array_map(fn ($v) => $this->stringify($v), $this->rowValues($row))));
                        if (preg_match('/(janvier|fevrier|mars|avril|mai|juin|juillet|aout|septembre|octobre|novembre|decembre)\s+(\d{4})/', $joined, $m)) {
                            $moisHint = $m[2] . '-' . self::MONTHS_ASCII[$m[1]];
                            break;
                        }
                        if ($rowCount >= 10) {
                            break;
                        }
                    }
                    continue;
                }

                $nonResumeCount++;
                $lastNonResumeIdx = $sheetIdx;

                $key = $byName[$name] ?? $this->matchSheetKey($name);
                if ($key === null || isset($result[$key])) {
                    continue;
                }
                if ($onlySheet !== null && $key !== $onlySheet) {
                    continue;
                }

                $rows = $this->readSheet($sheet, $key, $autoDetected);
                if ($rows !== null) {
                    $result[$key] = $rows;
                }
            }
        } finally {
            $reader->close();
        }

        // Si l'utilisateur importe un fichier à 1 seule feuille (ex: "Feuil1") en ayant choisi la feuille cible :
        if ($onlySheet !== null && empty($result[$onlySheet]) && $nonResumeCount === 1 && $lastNonResumeIdx !== null) {
            $reader2 = new \OpenSpout\Reader\XLSX\Reader();
            $reader2->open($path);
            try {
                $sheetIdx = 0;
                foreach ($reader2->getSheetIterator() as $sheet) {
                    $sheetIdx++;
                    if ($sheetIdx === $lastNonResumeIdx) {
                        $rows = $this->readSheet($sheet, $onlySheet, $autoDetected);
                        if ($rows !== null) {
                            $result[$onlySheet] = $rows;
                        }
                        break;
                    }
                }
            } finally {
                $reader2->close();
            }
        }

        return [$result, $moisHint, $autoDetected];
    }

    /**
     * Tolère de légères variations sur le nom d'onglet (sans jamais prendre "Mal" ou "Feuil1").
     */
    private function matchSheetKey(string $normName): ?string
    {
        $compact = preg_replace('/[^a-z0-9]/', '', $normName) ?? '';
        if (strlen($compact) < 5) {
            return null;
        }
        return match (true) {
            str_contains($compact, 'audit')     => 'audits',
            str_contains($compact, 'voisinage') => 'check',
            str_contains($compact, 'malfacon')  => 'malfacons',
            str_contains($compact, 'expertise') => 'expertises',
            str_contains($compact, 'coupure')   => 'coupures',
            default                             => null,
        };
    }

    private function readSheet($sheet, string $key, array &$autoDetected = []): ?array
    {
        $spec = self::SHEETS[$key];
        $header = null;
        $buffer = [];
        $resolved = false;
        $mapping = null;
        $out = [];
        $sampleLimit = 300;

        $emitRow = function (array $vals) use (&$mapping, $spec, $key, &$out): void {
            $idx = $mapping['idx'];
            $data = [];
            $hasValue = false;

            foreach ($idx as $label => $i) {
                $v = $i === null ? '' : $this->stringify($vals[$i] ?? null);
                if ($v !== '') {
                    $hasValue = true;
                }
                $data[$label] = $v;
            }
            if (!$hasValue) {
                return;
            }

            if ($key === 'expertises') {
                $idxResp = $mapping['resp'];
                $resp = $idxResp === null ? '' : $this->norm($this->stringify($vals[$idxResp] ?? null));
                $montant = preg_match('/\bmt\b/', $resp) ? (float) self::EXPERTISE_UNIT : 0.0;
            } else {
                $idxMontant = $mapping['montant'];
                $montant = $idxMontant === null ? 0.0 : $this->parseAmount($vals[$idxMontant] ?? null);
            }

            $comment = '';
            $statut = null;
            $idxComment = $mapping['comment'];
            if ($spec['editable'] && $idxComment !== null) {
                $comment = $this->stringify($vals[$idxComment] ?? null);
                $statut = $this->statutFrom($comment);
            }

            $idxRef = $mapping['ref'];
            $idxKyn = $mapping['kyn'];

            $out[] = [
                'ref'         => $idxRef === null ? '' : $this->stringify($vals[$idxRef] ?? null),
                'kyn'         => $idxKyn === null ? '' : $this->stringify($vals[$idxKyn] ?? null),
                'data'        => $data,
                'montant'     => $montant,
                'statut'      => $statut,
                'commentaire' => $comment,
            ];
        };

        foreach ($sheet->getRowIterator() as $row) {
            $vals = $this->rowValues($row);

            if ($header === null) {
                $nonEmpty = 0;
                foreach ($vals as $v) {
                    if ($this->stringify($v) !== '') {
                        $nonEmpty++;
                    }
                }
                if ($nonEmpty < 2) {
                    continue;
                }
                $header = array_map(fn ($v) => $this->norm($this->stringify($v)), $vals);
                continue;
            }

            if (!$resolved) {
                $hasAny = false;
                foreach ($vals as $v) {
                    if ($this->stringify($v) !== '') {
                        $hasAny = true;
                        break;
                    }
                }
                if (!$hasAny) {
                    continue;
                }

                $buffer[] = $vals;
                if (count($buffer) >= $sampleLimit) {
                    $mapping = $this->resolveSheetColumns($key, $header, $buffer, $autoDetected);
                    if ($mapping === null) {
                        return null;
                    }
                    $resolved = true;
                    foreach ($buffer as $b) {
                        $emitRow($b);
                    }
                    $buffer = [];
                }
                continue;
            }

            $emitRow($vals);
        }

        if ($header === null) {
            return null;
        }

        if (!$resolved) {
            $mapping = $this->resolveSheetColumns($key, $header, $buffer, $autoDetected);
            if ($mapping === null) {
                return null;
            }
            foreach ($buffer as $b) {
                $emitRow($b);
            }
        }

        return $out;
    }

    /**
     * Résout les colonnes d'une feuille en 3 niveaux :
     * 1) Nom exact / sans ponctuation  2) Alias d'en-tête  3) Analyse du contenu des cellules.
     */
    private function resolveSheetColumns(string $key, array $header, array $sampleRows, array &$autoDetected): ?array
    {
        $spec = self::SHEETS[$key];
        $colCount = count($header);
        foreach ($sampleRows as $r) {
            $colCount = max($colCount, count($r));
        }

        $stats = $this->analyzeSampleColumns($sampleRows, $colCount);
        $compactHeader = [];
        for ($i = 0; $i < $colCount; $i++) {
            $compactHeader[$i] = $this->headerKey($header[$i] ?? '');
        }

        $idx = [];
        $used = [];
        foreach ($spec['cols'] as [$label]) {
            $idx[$label] = null;
        }

        // Privilégie une colonne non vide s'il y a un doublon d'en-tête (ex: Montant + Montant.1 vide).
        $findByHeader = function (array $candidates, bool $allowUsed = false, array $excludeCompact = []) use ($header, $compactHeader, $stats, &$used): ?int {
            $best = null;
            $bestNonEmpty = -1;

            foreach ($candidates as $cand) {
                $normCand = $this->norm($cand);
                $compCand = $this->headerKey($cand);
                foreach ($header as $i => $h) {
                    if (!$allowUsed && isset($used[$i])) {
                        continue;
                    }
                    if ($excludeCompact && in_array($compactHeader[$i], $excludeCompact, true)) {
                        continue;
                    }
                    if ($h === $normCand || ($compCand !== '' && $compactHeader[$i] === $compCand)) {
                        $n = $stats[$i]['n'] ?? 0;
                        if ($best === null || $n > $bestNonEmpty) {
                            $best = $i;
                            $bestNonEmpty = $n;
                        }
                    }
                }
                if ($best !== null && $bestNonEmpty > 0) {
                    return $best;
                }
            }
            return $best;
        };

        // --- NIVEAU 1 : Nom exact ou normalisé sans ponctuation ---
        foreach ($spec['cols'] as [$label]) {
            $found = $findByHeader([$label]);
            if ($found !== null) {
                $idx[$label] = $found;
                $used[$found] = true;
            }
        }

        $idxMontant = $key === 'expertises'
            ? null
            : $findByHeader(['montant'], false, ['montantfinal', 'montantkyntus', 'montanttisseo', 'prixpartenaire']);
        if ($idxMontant !== null) {
            $used[$idxMontant] = true;
        }

        $idxComment = $findByHeader(['commantaire kyntus', 'commentaire kyntus', 'commantaire tisseo', 'commentaire tisseo']);
        if ($idxComment !== null) {
            $used[$idxComment] = true;
        }

        $idxKyn = $findByHeader(
            ['kyn', 'code kyn', 'kyn tech', 'technicien kyn', 'code tech', 'code_tech', 'id tech', 'id_tech'],
            true
        );

        // --- NIVEAU 2 : Alias d'en-têtes fréquents ---
        $aliases = $this->columnAliases();
        foreach ($spec['cols'] as [$label]) {
            if ($idx[$label] !== null || empty($aliases[$label])) {
                continue;
            }
            $found = $findByHeader($aliases[$label]);
            if ($found !== null) {
                $idx[$label] = $found;
                $used[$found] = true;
            }
        }

        if ($key !== 'expertises' && $idxMontant === null) {
            $found = $findByHeader(
                ['montant penalite', 'penalite', 'montant brut', 'montant initial', 'montant eur', 'montant euros', 'cout', 'prix'],
                false,
                ['montantfinal', 'montantkyntus', 'montanttisseo', 'prixpartenaire']
            );
            if ($found !== null) {
                $idxMontant = $found;
                $used[$found] = true;
            }
        }

        if ($idxComment === null) {
            $found = $findByHeader(['commentaire', 'commantaire', 'observation', 'observations', 'remarque']);
            if ($found !== null) {
                $idxComment = $found;
                $used[$found] = true;
            }
        }

        if ($idxKyn === null) {
            $idxKyn = $findByHeader(['technicien', 'matricule', 'code technicien', 'id technicien'], true);
        }

        // --- NIVEAU 3 : Détection par CONTENU pour toutes les colonnes encore introuvables ---
        $this->detectMissingByContent($key, $idx, $idxMontant, $idxComment, $idxKyn, $used, $stats, $sampleRows, $autoDetected);

        $matchedCount = count(array_filter($idx, fn ($v) => $v !== null));
        if ($matchedCount === 0) {
            return null;
        }

        return [
            'idx'     => $idx,
            'montant' => $idxMontant,
            'comment' => $idxComment,
            'ref'     => $idx[$spec['ref']] ?? null,
            'kyn'     => $idxKyn,
            'resp'    => $key === 'expertises' ? ($idx['BAT_Responsabilité finale'] ?? null) : null,
        ];
    }

    private function headerKey(string $s): string
    {
        return preg_replace('/[^a-z0-9]/', '', $this->norm($s)) ?? '';
    }

    private function columnAliases(): array
    {
        return [
            'CODE_DEPARTEMENT'              => ['departement', 'dept', 'dpt', 'dep', 'code dept', 'num departement'],
            'departement'                   => ['code departement', 'dept', 'dpt', 'dep', 'code dept', 'num departement'],
            'Département'                   => ['code departement', 'dept', 'dpt', 'dep', 'code dept', 'num departement'],
            'AN_MOIS_TEXT'                  => ['mois', 'annee mois', 'periode', 'mois collection', 'annee_mois_rdv_racc'],
            'ANNEE_MOIS_RDV_RACC'           => ['an mois text', 'annee mois', 'mois', 'periode'],
            'MOIS_COLLECTION'               => ['an mois text', 'annee mois', 'mois', 'periode'],
            'IDNT_RDV_INTR_AUDT'            => ['idnt rdv', 'id rdv', 'num intervention', 'numero intervention', 'intervention number', 'id intervention'],
            'Intervention number'           => ['num intervention', 'numero intervention', 'id intervention', 'idnt rdv', 'id rdv', 'num rdv'],
            'IDNT_RDV'                      => ['id rdv', 'num rdv', 'intervention number', 'num intervention', 'numero intervention', 'id intervention'],
            'BAT_Numero intervention maint' => ['numero intervention maint', 'num intervention', 'numero intervention', 'intervention number', 'id rdv'],
            'ID_TECH'                       => ['code tech', 'kyn', 'code kyn', 'technicien', 'matricule'],
            'typeIntervention'              => ['type inter', 'type', 'activite', 'nature intervention'],
            'DATE_INTER'                    => ['date intervention', 'date rdv', 'date inter', 'date'],
            'nombreVoisinsKO'               => ['nb voisins ko', 'voisins ko', 'nb ko', 'nb voisins'],
            'codeCloture'                   => ['code de cloture', 'cloture', 'statut cloture'],
            'motifContestation'             => ['motif', 'contestation', 'raison contestation'],
            'Numéro'                        => ['num', 'ref', 'reference', 'num malfacon', 'id malfacon', 'id'],
            'Sous-catégorie'                => ['categorie', 'type malfacon', 'motif', 'type'],
            'Date de création'              => ['date creation', 'creation', 'cree le', 'date ouverture'],
            'Dernier CR'                    => ['date cr', 'date dernier cr', 'dernier compte rendu', 'date cloture'],
            'Délais'                        => ['delai', 'nb jours', 'jours', 'retard'],
            'AUTO_Numéro_de_la_SIG'         => ['numero de la sig', 'numero sig', 'num sig', 'sig', 'id sig'],
            'AUTO_Numéro_du_ticket'         => ['numero du ticket', 'numero ticket', 'num ticket', 'ticket', 'sav'],
            'BAT_Responsabilité finale'     => ['responsabilite finale', 'responsabilite', 'resp finale'],
            'nb_majeures'                   => ['majeures', 'nb majeure', 'nc majeures'],
            'nb_critiques'                  => ['critiques', 'nb critique', 'nc critiques'],
            'Nb_clients_coupes_rdv'         => ['clients coupes rdv', 'coupes rdv', 'nb coupes rdv'],
            'Nb_clients_coupes_mois'        => ['clients coupes mois', 'coupes mois', 'nb coupes mois'],
            'Nb_rdv_mois'                   => ['rdv mois', 'total rdv mois', 'nb inter mois'],
            'Taux_coupure'                  => ['taux de coupure', 'taux', 'pourcentage coupure', 'pct coupure'],
        ];
    }

    /**
     * Analyse statistique des colonnes sur l'échantillon (valeurs, patterns, nombres, dates).
     */
    private function analyzeSampleColumns(array $rows, int $colCount): array
    {
        $stats = [];

        for ($c = 0; $c < $colCount; $c++) {
            $nonEmpty = [];
            $norms = [];
            $nums = [];
            $intCount = 0;
            $decCount = 0;
            $timestamps = [];
            $epsLor = $mal = $sig = $sav = $kyn = $ym = $dept = $comment = 0;

            foreach ($rows as $row) {
                $raw = $row[$c] ?? null;
                $ts = $this->parseDateTimestamp($raw);
                $str = $this->stringify($raw);
                if ($str === '') {
                    continue;
                }

                $nonEmpty[] = $str;
                $norms[] = $this->norm($str);

                if ($ts !== null) {
                    $timestamps[] = $ts;
                }

                $num = $this->parseStrictNumber($str);
                if ($num !== null) {
                    $nums[] = $num;
                    if (abs($num - round($num)) < 1e-6) {
                        $intCount++;
                    } else {
                        $decCount++;
                    }
                }

                if (preg_match('/^(EPS|LOR)[\-_]?\d{5,}/i', $str)) {
                    $epsLor++;
                }
                if (preg_match('/^MAL\d{4,}/i', $str)) {
                    $mal++;
                }
                if (preg_match('/^SIG\d{4,}/i', $str)) {
                    $sig++;
                }
                if (preg_match('/^SAV[\-_]?[A-Z]*\d{5,}/i', $str)) {
                    $sav++;
                }
                if (preg_match('/^(KYN|TIS|TECH)[A-Z0-9\-_]{2,}$/i', $str)) {
                    $kyn++;
                }
                if (preg_match('/^20\d{2}[\-_]?M?(0[1-9]|1[0-2])$/i', $str)) {
                    $ym++;
                }
                if (preg_match('/^(0?[1-9]|[1-8]\d|9[0-5]|2[AB]|97[1-6])$/i', $str)) {
                    $dept++;
                }
                if (preg_match('/^\s*(contestable|valid[ée])/iu', $str)) {
                    $comment++;
                }
            }

            $n = count($nonEmpty);
            if ($n === 0) {
                $stats[$c] = ['n' => 0];
                continue;
            }

            $sortedNums = $nums;
            sort($sortedNums);
            $numCount = count($sortedNums);
            $median = $numCount > 0 ? $sortedNums[(int) floor(($numCount - 1) / 2)] : null;
            $nonzero = 0;
            foreach ($sortedNums as $x) {
                if (abs($x) > 1e-6) {
                    $nonzero++;
                }
            }

            $stats[$c] = [
                'n'          => $n,
                'norms'      => $norms,
                'uniq'       => count(array_unique($nonEmpty)),
                'nums'       => $nums,
                'num_ratio'  => $numCount / $n,
                'int_ratio'  => $intCount / $n,
                'dec_ratio'  => $decCount / $n,
                'min'        => $numCount > 0 ? $sortedNums[0] : null,
                'max'        => $numCount > 0 ? $sortedNums[$numCount - 1] : null,
                'median'     => $median,
                'sum'        => array_sum($nums),
                'nonzero'    => $nonzero,
                'date_ratio' => count($timestamps) / $n,
                'mean_ts'    => count($timestamps) > 0 ? array_sum($timestamps) / count($timestamps) : null,
                'eps_lor'    => $epsLor / $n,
                'mal'        => $mal / $n,
                'sig'        => $sig / $n,
                'sav'        => $sav / $n,
                'kyn'        => $kyn / $n,
                'ym'         => $ym / $n,
                'dept'       => $dept / $n,
                'comment'    => $comment / $n,
            ];
        }

        return $stats;
    }

    private function parseStrictNumber(string $str): ?float
    {
        $clean = str_replace(["\u{00A0}", ' ', '€', '%'], '', trim($str));
        $clean = str_replace(',', '.', $clean);
        if ($clean === '' || !is_numeric($clean)) {
            return null;
        }
        return (float) $clean;
    }

    private function parseDateTimestamp($raw): ?int
    {
        if ($raw instanceof \DateTimeInterface) {
            return $raw->getTimestamp();
        }
        $s = trim($this->stringify($raw));
        if ($s === '') {
            return null;
        }
        foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'd/m/Y', 'Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d'] as $fmt) {
            $dt = \DateTimeImmutable::createFromFormat('!' . $fmt, $s);
            if ($dt !== false) {
                return $dt->getTimestamp();
            }
        }
        return null;
    }

    private function keywordRatio(array $st, array $keywords): float
    {
        if (($st['n'] ?? 0) === 0) {
            return 0.0;
        }
        $hits = 0;
        foreach ($st['norms'] as $v) {
            foreach ($keywords as $kw) {
                if (str_contains($v, $kw)) {
                    $hits++;
                    break;
                }
            }
        }
        return $hits / $st['n'];
    }

    private function gridScore(array $st, array $allowedValues, array $requiredNonZero = []): float
    {
        if (($st['n'] ?? 0) === 0 || ($st['num_ratio'] ?? 0) < 0.85) {
            return 0.0;
        }
        $inGrid = 0;
        $hasRequired = empty($requiredNonZero);
        foreach ($st['nums'] as $x) {
            $r = (int) round($x);
            if (abs($x - $r) < 0.01 && in_array($r, $allowedValues, true)) {
                $inGrid++;
                if (in_array($r, $requiredNonZero, true)) {
                    $hasRequired = true;
                }
            }
        }
        if (!$hasRequired) {
            return 0.0;
        }
        return $inGrid / $st['n'];
    }

    /**
     * Associe les colonnes non trouvées par leur nom en inspectant leur contenu réel.
     */
    private function detectMissingByContent(
        string $key,
        array &$idx,
        ?int &$idxMontant,
        ?int &$idxComment,
        ?int &$idxKyn,
        array &$used,
        array $stats,
        array $sampleRows,
        array &$autoDetected
    ): void {
        $sheetLabel = self::SHEETS[$key]['label'] ?? $key;

        $pick = function (string $targetLabel, callable $scorer, float $minScore = 0.5, bool $allowUsed = false) use ($stats, &$used, &$autoDetected, $sheetLabel): ?int {
            $bestI = null;
            $bestS = $minScore;
            foreach ($stats as $i => $st) {
                if ((!$allowUsed && isset($used[$i])) || ($st['n'] ?? 0) === 0) {
                    continue;
                }
                $score = (float) $scorer($i, $st);
                if ($score > $bestS) {
                    $bestS = $score;
                    $bestI = $i;
                }
            }
            if ($bestI !== null) {
                if (!$allowUsed) {
                    $used[$bestI] = true;
                }
                $autoDetected[] = "{$sheetLabel} → {$targetLabel}";
            }
            return $bestI;
        };

        $assign = function (string $label, callable $scorer, float $minScore = 0.5) use (&$idx, $pick): void {
            if (array_key_exists($label, $idx) && $idx[$label] === null) {
                $idx[$label] = $pick($label, $scorer, $minScore);
            }
        };

        if ($key === 'audits') {
            $assign('IDNT_RDV_INTR_AUDT', fn ($i, $st) => $st['eps_lor'], 0.6);
            $assign('ANNEE_MOIS_RDV_RACC', fn ($i, $st) => $st['ym'], 0.7);
            $assign('EPI', fn ($i, $st) => $this->keywordRatio($st, ['lunettes', 'chaussures', 'gants', 'casque', 'haute visibilite', 'auditiv', 'vetement de signalisation']), 0.15);
            $assign('Echelle', fn ($i, $st) => $this->keywordRatio($st, ['echelle', 'pemp', 'escabeau', 'pir-l', 'aerostep', 'poteau', 'nacelle', 'plate-forme']), 0.15);
            $assign('EPC', fn ($i, $st) => $this->keywordRatio($st, ['absence de balisage', 'balisage', 'garde fou', 'garde-fou']), 0.01);
            $assign('Responsabilite', fn ($i, $st) => $this->keywordRatio($st, ['chambre', 'surveillance', 'ouverte']), 0.01);

            if ($idxMontant === null) {
                $idxMontant = $pick('Montant', function ($i, $st) {
                    if (($st['max'] ?? 0) < 10) {
                        return 0.0;
                    }
                    foreach ($st['nums'] as $x) {
                        if ($x > 0 && $x < 10) {
                            return 0.0;
                        }
                    }
                    return $this->gridScore($st, [0, 10, 20, 30, 50, 100, 150, 200, 300], [10, 20, 30, 50, 100, 150, 200, 300]);
                }, 0.85);
            }

            $assign('CODE_DEPARTEMENT', fn ($i, $st) => ($st['uniq'] >= 2 && ($st['median'] ?? 0) >= 15) ? $st['dept'] : 0.0, 0.8);

            if ($idx['nb_majeures'] === null || $idx['nb_critiques'] === null) {
                $cands = [];
                foreach ($stats as $i => $st) {
                    if (isset($used[$i]) || ($st['n'] ?? 0) === 0) {
                        continue;
                    }
                    if ($st['int_ratio'] >= 0.95 && ($st['min'] ?? -1) >= 0 && ($st['max'] ?? 99) <= 15) {
                        $cands[] = $i;
                    }
                }
                usort($cands, fn ($a, $b) => [$stats[$b]['max'], $stats[$b]['nonzero'], $stats[$b]['sum']]
                    <=> [$stats[$a]['max'], $stats[$a]['nonzero'], $stats[$a]['sum']]);

                if ($idx['nb_majeures'] === null && isset($cands[0])) {
                    $idx['nb_majeures'] = $cands[0];
                    $used[$cands[0]] = true;
                    $autoDetected[] = "{$sheetLabel} → nb_majeures";
                    array_shift($cands);
                }
                if ($idx['nb_critiques'] === null && isset($cands[0])) {
                    $idx['nb_critiques'] = $cands[0];
                    $used[$cands[0]] = true;
                    $autoDetected[] = "{$sheetLabel} → nb_critiques";
                }
            }
        } elseif ($key === 'check') {
            $assign('Intervention number', fn ($i, $st) => $st['eps_lor'], 0.6);
            $assign('AN_MOIS_TEXT', fn ($i, $st) => $st['ym'], 0.7);
            $assign('DATE_INTER', fn ($i, $st) => $st['date_ratio'], 0.7);
            $assign('typeIntervention', fn ($i, $st) => $this->keywordRatio($st, ['racc', 'sav', 'desaturation', 'demandes oi', 'audit', 'rec pm', 'remise en etat']), 0.5);
            $assign('codeCloture', fn ($i, $st) => $this->keywordRatio($st, ['accepte', 'algo', 'partenaire', 'contestation', 'cloture', 'bytel', 'bte', 'sav groupe']), 0.45);
            $assign('motifContestation', fn ($i, $st) => $this->keywordRatio($st, ['autre', 'client retabli', 'pm en mauvais', 'changement', 'erreur', 'bug', 'resiliation', 'aucun', 'technicien au pm']), 0.35);

            if ($idxMontant === null) {
                $idxMontant = $pick('Montant', fn ($i, $st) => $this->gridScore($st, [0, 60, 68, 70, 150, 300], [60, 68, 70, 150, 300]), 0.85);
            }

            $assign('departement', fn ($i, $st) => ($st['uniq'] >= 2 && ($st['median'] ?? 0) >= 15) ? $st['dept'] : 0.0, 0.8);
            $assign('nombreVoisinsKO', fn ($i, $st) => (($st['min'] ?? -1) >= 0 && ($st['median'] ?? 99) <= 10) ? $st['int_ratio'] : 0.0, 0.9);
        } elseif ($key === 'malfacons') {
            $assign('Numéro', fn ($i, $st) => max($st['mal'], $st['eps_lor'] * 0.9), 0.6);
            $assign('Sous-catégorie', fn ($i, $st) => $this->keywordRatio($st, ['racc ko', 'cheminement', 'regle', 'malfacon', 'soudure', 'jarretiere']), 0.4);

            if ($idx['Date de création'] === null || $idx['Dernier CR'] === null) {
                $dateCols = [];
                foreach ($stats as $i => $st) {
                    if (isset($used[$i]) || ($st['n'] ?? 0) === 0) {
                        continue;
                    }
                    if ($st['date_ratio'] >= 0.7 && $st['mean_ts'] !== null) {
                        $dateCols[] = $i;
                    }
                }
                usort($dateCols, fn ($a, $b) => $stats[$a]['mean_ts'] <=> $stats[$b]['mean_ts']);

                if ($idx['Date de création'] === null && $idx['Dernier CR'] === null && count($dateCols) >= 2) {
                    $idx['Date de création'] = $dateCols[0];
                    $used[$dateCols[0]] = true;
                    $autoDetected[] = "{$sheetLabel} → Date de création";

                    $last = $dateCols[count($dateCols) - 1];
                    $idx['Dernier CR'] = $last;
                    $used[$last] = true;
                    $autoDetected[] = "{$sheetLabel} → Dernier CR";
                } elseif ($idx['Date de création'] === null && isset($dateCols[0])) {
                    $idx['Date de création'] = $dateCols[0];
                    $used[$dateCols[0]] = true;
                    $autoDetected[] = "{$sheetLabel} → Date de création";
                } elseif ($idx['Dernier CR'] === null && !empty($dateCols)) {
                    $last = $dateCols[count($dateCols) - 1];
                    $idx['Dernier CR'] = $last;
                    $used[$last] = true;
                    $autoDetected[] = "{$sheetLabel} → Dernier CR";
                }
            }

            if ($idxMontant === null) {
                $idxMontant = $pick('Montant', fn ($i, $st) => $this->gridScore($st, [0, 300, 600], [300, 600]), 0.85);
            }

            $assign('Département', fn ($i, $st) => ($st['uniq'] >= 2 && ($st['median'] ?? 0) >= 15) ? $st['dept'] : 0.0, 0.8);
            $assign('Délais', fn ($i, $st) => (($st['min'] ?? -1) >= 0 && ($st['max'] ?? 0) >= 1 && ($st['median'] ?? 99) <= 30) ? $st['int_ratio'] : 0.0, 0.9);

            // Repli Malfaçons : si les 300 premières lignes ont toutes Montant = 0 (triées par Délais croissant)
            if ($idxMontant === null) {
                $idxMontant = $pick('Montant', fn ($i, $st) => $this->gridScore($st, [0, 300, 600]), 0.95);
            }
        } elseif ($key === 'expertises') {
            $assign('AUTO_Numéro_de_la_SIG', fn ($i, $st) => $st['sig'], 0.6);
            $assign('AUTO_Numéro_du_ticket', fn ($i, $st) => $st['sav'], 0.6);
            $assign('BAT_Numero intervention maint', fn ($i, $st) => $st['eps_lor'], 0.6);
            $assign('BAT_Responsabilité finale', function ($i, $st) {
                $hits = 0;
                foreach ($st['norms'] as $v) {
                    if (in_array($v, ['exp', 'autres', 'conforme', 'non-conforme', 'present', 'absent'], true)) {
                        return 0.0;
                    }
                    if (preg_match('/^(mt(\s*\(ou\s*oc\))?|oi|oc|client|partage|bytel)$/', $v)) {
                        $hits++;
                    }
                }
                return $hits / $st['n'];
            }, 0.5);
        } elseif ($key === 'coupures') {
            $assign('IDNT_RDV', fn ($i, $st) => $st['eps_lor'], 0.6);
            $assign('ID_TECH', fn ($i, $st) => $st['kyn'], 0.6);
            $assign('MOIS_COLLECTION', fn ($i, $st) => $st['ym'], 0.7);
            $assign('Taux_coupure', fn ($i, $st) => ($st['num_ratio'] >= 0.9) ? $st['dec_ratio'] : 0.0, 0.45);

            if ($idxMontant === null) {
                $idxMontant = $pick('Montant', fn ($i, $st) => $this->gridScore($st, [0, 60, 68, 70, 150, 300], [60, 68, 70, 150, 300]), 0.85);
            }

            // Vérification mathématique : (Nb_clients_coupes_mois / Nb_rdv_mois) * 100 ≈ Taux_coupure
            if (($idx['Nb_clients_coupes_mois'] === null || $idx['Nb_rdv_mois'] === null) && $idx['Taux_coupure'] !== null) {
                $ti = $idx['Taux_coupure'];
                $intCands = [];
                foreach ($stats as $i => $st) {
                    if (isset($used[$i]) || ($st['n'] ?? 0) === 0) {
                        continue;
                    }
                    if ($st['int_ratio'] >= 0.95 && ($st['min'] ?? -1) >= 0) {
                        $intCands[] = $i;
                    }
                }
                $aPool = $idx['Nb_clients_coupes_mois'] !== null ? [$idx['Nb_clients_coupes_mois']] : $intCands;
                $bPool = $idx['Nb_rdv_mois'] !== null ? [$idx['Nb_rdv_mois']] : $intCands;

                $bestPair = null;
                $bestFit = 0.8;
                foreach ($aPool as $a) {
                    foreach ($bPool as $b) {
                        if ($a === $b) {
                            continue;
                        }
                        $ok = 0;
                        $tot = 0;
                        foreach ($sampleRows as $r) {
                            $va = $this->parseStrictNumber($this->stringify($r[$a] ?? null));
                            $vb = $this->parseStrictNumber($this->stringify($r[$b] ?? null));
                            $vt = $this->parseStrictNumber($this->stringify($r[$ti] ?? null));
                            if ($va !== null && $vb !== null && $vb > 0 && $vt !== null) {
                                $tot++;
                                if (abs(($va / $vb) * 100 - $vt) < 0.2 || abs(($va / $vb) - $vt) < 0.01) {
                                    $ok++;
                                }
                            }
                        }
                        if ($tot >= 3 && ($ok / $tot) > $bestFit) {
                            $bestFit = $ok / $tot;
                            $bestPair = [$a, $b];
                        }
                    }
                }
                if ($bestPair !== null) {
                    if ($idx['Nb_clients_coupes_mois'] === null) {
                        $idx['Nb_clients_coupes_mois'] = $bestPair[0];
                        $used[$bestPair[0]] = true;
                        $autoDetected[] = "{$sheetLabel} → Nb_clients_coupes_mois";
                    }
                    if ($idx['Nb_rdv_mois'] === null) {
                        $idx['Nb_rdv_mois'] = $bestPair[1];
                        $used[$bestPair[1]] = true;
                        $autoDetected[] = "{$sheetLabel} → Nb_rdv_mois";
                    }
                }
            }

            $assign('Département', fn ($i, $st) => ($st['uniq'] >= 2 && ($st['median'] ?? 0) >= 15) ? $st['dept'] : 0.0, 0.8);
            $assign('Nb_clients_coupes_rdv', fn ($i, $st) => (($st['min'] ?? -1) >= 0 && ($st['median'] ?? 99) <= 10) ? $st['int_ratio'] : 0.0, 0.9);
        }

        // Colonnes transversales (Commentaire & KYN) si pas trouvées par nom
        if ($idxComment === null) {
            $idxComment = $pick('Commentaire', fn ($i, $st) => $st['comment'], 0.35);
        }
        if ($idxKyn === null) {
            $idxKyn = $pick('KYN', fn ($i, $st) => $st['kyn'], 0.6, true);
        }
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
}