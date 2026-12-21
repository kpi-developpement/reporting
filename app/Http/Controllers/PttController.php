<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use RuntimeException;
use Throwable;

class PttController extends Controller
{
    private const MONTHS_FR = [
        '01' => 'Janvier',
        '02' => 'Février',
        '03' => 'Mars',
        '04' => 'Avril',
        '05' => 'Mai',
        '06' => 'Juin',
        '07' => 'Juillet',
        '08' => 'Août',
        '09' => 'Septembre',
        '10' => 'Octobre',
        '11' => 'Novembre',
        '12' => 'Décembre',
    ];

    /**
     * Référentiel unifié des colonnes PTT (regroupe toutes les variantes des fichiers Excel).
     */
    public const COLUMN_ALIASES = [
        'code_intervention' => [
            'label' => 'Code Intervention',
            'essential' => true,
            'aliases' => ['CODE_INTER', 'u_intervention', 'Intervention', 'idIntervention', 'ID RDV', 'Id RDV'],
        ],
        'code_technicien' => [
            'label' => 'Code Technicien',
            'essential' => false,
            'aliases' => ['CODE_TECH', 'KYN', 'User ID', 'ID TECNOW'],
        ],
        'nom_technicien' => [
            'label' => 'Technicien',
            'essential' => false,
            'aliases' => ['TECH', 'Technicien', 'NOM/PRENOM TECHNICIEN', 'Tec act'],
        ],
        'partenaire' => [
            'label' => 'Partenaire / SST',
            'essential' => false,
            'aliases' => ['PARTENAIRE', 'Partenaire', 'Sous traitant', 'Partenaire M04/2026', 'ENTREPRISE', 'TEST tecnow'],
        ],
        'code_partenaire' => [
            'label' => 'Code Partenaire',
            'essential' => false,
            'aliases' => ['CODE_PARTENAIRE'],
        ],
        'ref_partenaire' => [
            'label' => 'Réf. Partenaire',
            'essential' => false,
            'aliases' => ['REF_PARTENAIRE'],
        ],
        'ville' => [
            'label' => 'Ville',
            'essential' => false,
            'aliases' => ['VILLE'],
        ],
        'code_postal' => [
            'label' => 'Code Postal',
            'essential' => false,
            'aliases' => ['CODE_POSTAL'],
        ],
        'departement' => [
            'label' => 'Département',
            'essential' => false,
            'aliases' => ['DEPARTEMENT', 'DPT'],
        ],
        'modele_intervention' => [
            'label' => 'Modèle Intervention',
            'essential' => false,
            'aliases' => ['MODELE_INTER', 'modele inter', 'u_intervention.u_prestation'],
        ],
        'typologie' => [
            'label' => 'Typologie',
            'essential' => false,
            'aliases' => ['Typologie', 'TYPOLOGIE', 'typeIntervention'],
        ],
        'categorie_logement' => [
            'label' => 'Catégorie Logement',
            'essential' => false,
            'aliases' => ['CATEG_RACC_LOGMNT_REAL_TIC'],
        ],
        'pto_installee' => [
            'label' => 'PTO Installée',
            'essential' => false,
            'aliases' => ['PTO_INSTALLED'],
        ],
        'date_rdv' => [
            'label' => 'Date RDV',
            'essential' => false,
            'aliases' => ['DATE_RDV', 'Date', 'DATE DE DEMARRAGE'],
        ],
        'periode' => [
            'label' => 'Période',
            'essential' => false,
            'aliases' => ['Periode', 'periode', 'Periode Gringotts'],
        ],
        'etat' => [
            'label' => 'État / Statut',
            'essential' => false,
            'aliases' => ['ETAT', 'etat', 'Statut', 'statut', 'Statut Du RDV ACT', 'Statut Du RDV prec'],
        ],
        'montant_sst' => [
            'label' => 'Montant SST (€)',
            'essential' => false,
            'aliases' => ['Mt SST'],
        ],
        'forfait_inst_sst' => [
            'label' => 'Forfait INST SST',
            'essential' => false,
            'aliases' => ['Forfait INST SST'],
        ],
        'prix_inst_sst' => [
            'label' => 'Prix INST SST (€)',
            'essential' => false,
            'aliases' => ['Prix Forfait SST'],
        ],
        'materiel_sst' => [
            'label' => 'Matériel SST (€)',
            'essential' => false,
            'aliases' => ['MAT', 'Materiel prix'],
        ],
        'forfait_mes_sst' => [
            'label' => 'Forfait MES SST',
            'essential' => false,
            'aliases' => ['MES STT'],
        ],
        'prix_mes_sst' => [
            'label' => 'Prix MES SST (€)',
            'essential' => false,
            'aliases' => ['Prix Forfait MES SST'],
        ],
        'forfait_logistique_sst' => [
            'label' => 'Forfait Logistique SST',
            'essential' => false,
            'aliases' => ['Forfait Logistique SST'],
        ],
        'prix_logistique_sst' => [
            'label' => 'Prix Logistique SST (€)',
            'essential' => false,
            'aliases' => ['Prix Forfait Logistique SST'],
        ],
        'montant_kyntus' => [
            'label' => 'Montant Kyntus (€)',
            'essential' => false,
            'aliases' => ['Mt Kyntus'],
        ],
        'montant_total' => [
            'label' => 'Total Général (€)',
            'essential' => false,
            'aliases' => ['TOTAL', 'TOTAL V0', 'TOTAL V1', 'TOTAL V0 (07/07/23)', 'TOTAL_BRUT', 'NET ACTUEL', 'NET ACTUEL 07/07/2026', 'MT TECNOW'],
        ],
        'forfait_inst_kyntus' => [
            'label' => 'Forfait INST Kyntus',
            'essential' => false,
            'aliases' => ['Forfait INST Kyntus'],
        ],
        'prix_inst_kyntus' => [
            'label' => 'Prix INST Kyntus (€)',
            'essential' => false,
            'aliases' => ['Prix forfait INST Kyntus', 'INSTALLATION', 'INST'],
        ],
        'forfait_support_kyntus' => [
            'label' => 'Forfait Support Kyntus',
            'essential' => false,
            'aliases' => ['Forfait INST Support Kyntus'],
        ],
        'prix_support_kyntus' => [
            'label' => 'Prix Support Kyntus (€)',
            'essential' => false,
            'aliases' => ['Prix Forfait INST support Kyntus', 'SUPPORT'],
        ],
        'forfait_intst_kyntus' => [
            'label' => 'Forfait INTST Kyntus',
            'essential' => false,
            'aliases' => ['Forfait INTST- Kyntus'],
        ],
        'prix_intst_kyntus' => [
            'label' => 'Prix INTST Kyntus (€)',
            'essential' => false,
            'aliases' => ['Prix Forfait INTST Kyntus'],
        ],
        'materiel_kyntus' => [
            'label' => 'Matériel Kyntus (€)',
            'essential' => false,
            'aliases' => ['Materiel prix2', 'MATERIEL'],
        ],
        'forfait_mes_kyntus' => [
            'label' => 'Forfait MES Kyntus',
            'essential' => false,
            'aliases' => ['MES22 Kyntus'],
        ],
        'prix_mes_kyntus' => [
            'label' => 'Prix MES Kyntus (€)',
            'essential' => false,
            'aliases' => ['Prix Forfait MES Kyntus', 'MES'],
        ],
        'logistique' => [
            'label' => 'Logistique (€)',
            'essential' => false,
            'aliases' => ['LOGISTIQUE'],
        ],
        'goulotte' => [
            'label' => 'Goulotte (€)',
            'essential' => false,
            'aliases' => ['GOULOTTE'],
        ],
        'deplacement' => [
            'label' => 'Déplacement (€)',
            'essential' => false,
            'aliases' => ['DEPLACEMENT'],
        ],
        'jarretiere_qty' => [
            'label' => 'Jarretière (Qté)',
            'essential' => false,
            'aliases' => ['JARRETIERE_UNI'],
        ],
        'jarretiere_prix' => [
            'label' => 'Prix Jarretière (€)',
            'essential' => false,
            'aliases' => ['PRIX_HT_JARRETIERE2'],
        ],
        'ecart_montant' => [
            'label' => 'Écart Tecnow / Gringotts',
            'essential' => false,
            'aliases' => ['DIFF', 'DIFF entre TECNOW et gringotts'],
        ],
        'conformite_tvc' => [
            'label' => 'Conformité TVC',
            'essential' => false,
            'aliases' => ['Conformité TVC'],
        ],
        'statut_tvc' => [
            'label' => 'Statut TVC',
            'essential' => false,
            'aliases' => ['OK / NOK', 'TVC'],
        ],
        'duree' => [
            'label' => 'Durée',
            'essential' => false,
            'aliases' => ['Durée'],
        ],
        'metrage' => [
            'label' => 'Métrage',
            'essential' => false,
            'aliases' => ['Metrage'],
        ],
        'commentaire_requalification' => [
            'label' => 'Commentaire / Requalification',
            'essential' => false,
            'aliases' => ['Commentaire requalification', 'Cause requalification', 'Commentaire', 'commentaire', 'Commentaire KYNTUS', 'Intitulé du Code de cloture'],
        ],
    ];

    /**
     * Page principale PTT (période, fichiers du mois, KPI, filtres multi-colonnes, pagination).
     */
    public function index(Request $request): View
    {
        $monthsSummary = DB::table('ptt_batches')
            ->selectRaw('mois, COUNT(*) as files_count, COALESCE(SUM(total_montant), 0) as month_total')
            ->groupBy('mois')
            ->orderByDesc('mois')
            ->get();

        $defaultMois = $monthsSummary->first()->mois ?? date('Y-m');
        $selectedMois = (string) $request->query('mois', $defaultMois);
        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMois)) {
            $selectedMois = $defaultMois;
        }

        $selectedMoisLabel = $this->formatMoisLabel($selectedMois);
        $selectedYear = (int) substr($selectedMois, 0, 4);

        $batches = DB::table('ptt_batches')
            ->where('mois', $selectedMois)
            ->orderByDesc('id')
            ->get();

        $requestedBatchId = (int) $request->query('batch', 0);
        $activeBatch = $requestedBatchId > 0
            ? $batches->firstWhere('id', $requestedBatchId)
            : $batches->first();

        if (!$activeBatch && $batches->isNotEmpty()) {
            $activeBatch = $batches->first();
        }

        $unifiedYearCols = $this->collectUnifiedYearColumns($selectedYear);
        $yearHeaders = array_column($unifiedYearCols, 'label');

        $q = trim((string) $request->query('q', ''));
        $col = trim((string) $request->query('col', ''));
        $exact = $request->boolean('exact');
        $flt = is_array($request->query('flt')) ? $request->query('flt') : [];
        $sel = is_array($request->query('sel')) ? $request->query('sel') : [];
        $sort = trim((string) $request->query('sort', ''));
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $monthTotalMontant = (float) $batches->sum('total_montant');
        $headers = [];
        $cleanFlt = [];
        $cleanSel = [];
        $filteredTotal = 0.0;
        $perPage = 5000;
        $rows = new LengthAwarePaginator([], 0, $perPage, 1, [
            'path' => $request->url(),
            'query' => $request->except('page'),
        ]);

        if ($activeBatch) {
            $headers = $this->decodeHeaders($activeBatch->headers ?? '[]');
            if (empty($headers)) {
                $firstRow = DB::table('ptt_rows')
                    ->where($this->batchFk(), $activeBatch->id)
                    ->orderBy('row_number')
                    ->first();
                if ($firstRow) {
                    $decoded = json_decode((string) $firstRow->data, true);
                    if (is_array($decoded)) {
                        $headers = array_keys($decoded);
                    }
                }
            }

            if ($col !== '' && !in_array($col, $headers, true)) {
                $col = '';
            }
            if ($sort !== '' && !in_array($sort, $headers, true)) {
                $sort = '';
            }

            $cleanFlt = $this->cleanFltParams($flt, $headers);
            $cleanSel = $this->cleanSelParams($sel, $headers);
            $hasFilters = ($q !== '' || !empty($cleanFlt) || !empty($cleanSel));
            $montantCol = (string) ($activeBatch->montant_column ?? '');
            $sortByMontant = ($sort !== '' && $sort === $montantCol);
            $needsPhpSort = ($sort !== '' && !$sortByMontant);

            $fk = $this->batchFk();

            if (!$hasFilters && !$needsPhpSort) {
                $baseQuery = DB::table('ptt_rows')->where($fk, $activeBatch->id);
                $filteredTotal = $activeBatch->total_montant !== null
                    ? (float) $activeBatch->total_montant
                    : (float) (clone $baseQuery)->sum('montant');

                if ($sortByMontant) {
                    $baseQuery->orderBy('montant', $dir);
                }

                $paginator = $baseQuery
                    ->select(['id', 'row_number', 'montant', 'data'])
                    ->orderBy('row_number')
                    ->paginate($perPage)
                    ->withQueryString();

                $paginator->getCollection()->transform(function ($r) {
                    $r->parsed = json_decode((string) $r->data, true) ?: [];
                    return $r;
                });

                $rows = $paginator;
            } elseif (
                !$needsPhpSort
                && ($fast = $this->sqlFilteredPage(
                    $fk, $activeBatch, $q, $col, $exact, $cleanFlt, $cleanSel, $sortByMontant, $dir, $perPage
                )) !== null
            ) {
                // Recherche / filtres exécutés par MySQL : plus de lecture de toutes les lignes en PHP.
                [$rows, $filteredTotal] = $fast;
            } else {
                // Filtrage / tri compatibles MySQL & MariaDB sans JSON_EXTRACT / JSON_UNQUOTE
                @set_time_limit(180);
                DB::connection()->disableQueryLog();

                $scanQuery = DB::table('ptt_rows')->where($fk, $activeBatch->id);
                if ($hasFilters) {
                    $this->applyPreFilterLikes($scanQuery, $q, $cleanFlt, $cleanSel);
                }

                $matched = [];
                $filteredTotal = 0.0;

                $scanQuery
                    ->select(['id', 'row_number', 'montant', 'data'])
                    ->orderBy('id')
                    ->chunkById(1000, function ($chunk) use (
                        &$matched,
                        &$filteredTotal,
                        $hasFilters,
                        $headers,
                        $q,
                        $col,
                        $exact,
                        $cleanFlt,
                        $cleanSel,
                        $needsPhpSort,
                        $sortByMontant,
                        $sort
                    ) {
                        foreach ($chunk as $row) {
                            $parsed = json_decode((string) $row->data, true);
                            if (!is_array($parsed)) {
                                $parsed = [];
                            }

                            if ($hasFilters && !$this->rowMatchesFilters($parsed, $headers, $q, $col, $exact, $cleanFlt, $cleanSel)) {
                                continue;
                            }

                            $filteredTotal += (float) ($row->montant ?? 0);

                            if ($needsPhpSort) {
                                $matched[(int) $row->id] = mb_strtolower($this->valueToString($parsed[$sort] ?? ''));
                            } elseif ($sortByMontant) {
                                $matched[(int) $row->id] = (float) ($row->montant ?? 0);
                            } else {
                                $matched[(int) $row->id] = (int) $row->row_number;
                            }
                        }
                    }, 'id', 'id');

                if ($needsPhpSort) {
                    $dir === 'desc' ? arsort($matched, SORT_STRING) : asort($matched, SORT_STRING);
                } elseif ($sortByMontant) {
                    $dir === 'desc' ? arsort($matched, SORT_NUMERIC) : asort($matched, SORT_NUMERIC);
                } else {
                    asort($matched, SORT_NUMERIC);
                }

                $totalCount = count($matched);
                $lastPage = max(1, (int) ceil($totalCount / $perPage));
                $page = max(1, min((int) $request->query('page', 1), $lastPage));
                $pageIds = array_slice(array_keys($matched), ($page - 1) * $perPage, $perPage);

                $pageItems = collect();
                if (!empty($pageIds)) {
                    $fetched = DB::table('ptt_rows')
                        ->whereIn('id', $pageIds)
                        ->select(['id', 'row_number', 'montant', 'data'])
                        ->get()
                        ->keyBy('id');

                    foreach ($pageIds as $pid) {
                        if (isset($fetched[$pid])) {
                            $r = $fetched[$pid];
                            $r->parsed = json_decode((string) $r->data, true) ?: [];
                            $pageItems->push($r);
                        }
                    }
                }

                $rows = new LengthAwarePaginator($pageItems, $totalCount, $perPage, $page, [
                    'path' => $request->url(),
                    'query' => $request->except('page'),
                ]);
            }
        }

        return view('ptt.index', [
            'selectedMois' => $selectedMois,
            'selectedMoisLabel' => $selectedMoisLabel,
            'monthsSummary' => $monthsSummary,
            'batches' => $batches,
            'activeBatch' => $activeBatch,
            'headers' => $headers,
            'yearHeaders' => $yearHeaders,
            'unifiedYearCols' => $unifiedYearCols,
            'monthTotalMontant' => $monthTotalMontant,
            'filteredTotal' => $filteredTotal,
            'rows' => $rows,
            'q' => $q,
            'col' => $col,
            'exact' => $exact,
            'flt' => $cleanFlt,
            'sel' => $cleanSel,
            'sort' => $sort,
            'dir' => $dir,
            'canEdit' => $this->canEdit($request),
        ]);
    }

    /**
     * Recherche et filtres de colonnes exécutés en SQL (rapide). Retourne null quand ce n'est pas
     * applicable ou si le serveur SQL refuse les fonctions JSON : l'appelant retombe alors sur
     * le balayage PHP (plus lent mais compatible partout).
     *
     * @return array{0: LengthAwarePaginator, 1: float}|null
     */
    private function sqlFilteredPage(
        string $fk,
        $batch,
        string $q,
        string $col,
        bool $exact,
        array $flt,
        array $sel,
        bool $sortByMontant,
        string $dir,
        int $perPage
    ): ?array {
        $needsJson = ($q !== '' && $col !== '') || !empty($flt) || !empty($sel);
        if ($needsJson && Cache::get('ptt.sqljson.disabled')) {
            return null;
        }

        $cell = "TRIM(COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(`data`, ?)) AS CHAR), ''))";
        $query = DB::table('ptt_rows')->where($fk, $batch->id);

        if ($q !== '') {
            if ($col === '') {
                // Toutes les colonnes : colonne search_text (ou LIKE sur le JSON pour les anciens lots).
                $this->applyUnifiedSearch($query, $q, [], $exact);
            } elseif ($exact) {
                $query->whereRaw("{$cell} = ?", [$this->colPath($col), $q]);
            } else {
                $query->whereRaw("{$cell} LIKE ?", [$this->colPath($col), '%' . $this->escapeLike($q) . '%']);
            }
        }

        foreach ($flt as $c => $val) {
            $query->whereRaw("{$cell} LIKE ?", [$this->colPath((string) $c), '%' . $this->escapeLike((string) $val) . '%']);
        }

        foreach ($sel as $c => $vals) {
            $hasEmpty = in_array('__EMPTY__', $vals, true);
            $plain = [];
            foreach ($vals as $v) {
                if ($v !== '__EMPTY__') {
                    $plain[] = trim((string) $v);
                }
            }
            $path = $this->colPath((string) $c);
            $query->where(function ($w) use ($cell, $path, $plain, $hasEmpty) {
                if ($plain) {
                    $w->orWhereRaw(
                        "{$cell} IN (" . implode(',', array_fill(0, count($plain), '?')) . ')',
                        array_merge([$path], $plain)
                    );
                }
                if ($hasEmpty) {
                    $w->orWhereRaw("{$cell} = ''", [$path]);
                }
                if (!$plain && !$hasEmpty) {
                    $w->whereRaw('1 = 0');
                }
            });
        }

        try {
            $total = (float) (clone $query)->sum('montant');
            if ($sortByMontant) {
                $query->orderBy('montant', $dir);
            }
            $paginator = $query
                ->select(['id', 'row_number', 'montant', 'data'])
                ->orderBy('row_number')
                ->paginate($perPage)
                ->withQueryString();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($needsJson && stripos($e->getMessage(), 'json') !== false) {
                Cache::put('ptt.sqljson.disabled', 1, now()->addDay());
            }
            return null;
        }

        $paginator->getCollection()->transform(function ($r) {
            $r->parsed = json_decode((string) $r->data, true) ?: [];
            return $r;
        });

        return [$paginator, $total];
    }

    /**
     * Import d'un nouveau fichier PTT (CSV, TXT, XLSX, XLS).
     */
    public function store(Request $request): RedirectResponse
    {
        // 500 MB côté Laravel. PHP / Nginx / Apache doivent aussi autoriser cette taille.
        $request->validate([
            'mois' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'file' => ['required', 'file', 'max:512000'],
            'montant_col' => ['nullable', 'string', 'max:191'],
        ]);

        @set_time_limit(0);
        @ini_set('max_execution_time', '0');

        $mois = (string) $request->input('mois');
        /** @var UploadedFile $file */
        $file = $request->file('file');
        $requestedMontantCol = trim((string) $request->input('montant_col', ''));
        $storedPath = null;

        try {
            $storedPath = $file->store('ptt/' . $mois, 'local');
            if (!$storedPath) {
                throw new RuntimeException('Impossible de sauvegarder le fichier importé.');
            }

            $absolutePath = Storage::disk('local')->path($storedPath);
            [$headers, $records] = $this->openImportStream($absolutePath, strtolower($file->getClientOriginalExtension()));

            if (empty($headers)) {
                throw new RuntimeException('Aucune ligne d’en-tête valide (au moins deux cellules non vides) n’a été trouvée.');
            }

            $montantCol = $this->resolveMontantColumn($headers, $requestedMontantCol);
            $withRowsCount = Schema::hasColumn('ptt_batches', 'rows_count');
            $withRowCount = !$withRowsCount && Schema::hasColumn('ptt_batches', 'row_count');

            $result = DB::transaction(function () use (
                $mois,
                $file,
                $storedPath,
                $headers,
                $records,
                $montantCol,
                $withRowsCount,
                $withRowCount
            ) {
                $now = now();
                $batchPayload = [
                    'mois' => $mois,
                    'original_filename' => $file->getClientOriginalName(),
                    'montant_column' => $montantCol,
                    'total_montant' => 0,
                    'headers' => json_encode($headers, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (Schema::hasColumn('ptt_batches', 'stored_path')) {
                    $batchPayload['stored_path'] = $storedPath;
                } elseif (Schema::hasColumn('ptt_batches', 'file_path')) {
                    $batchPayload['file_path'] = $storedPath;
                } elseif (Schema::hasColumn('ptt_batches', 'path')) {
                    $batchPayload['path'] = $storedPath;
                }
                if (Schema::hasColumn('ptt_batches', 'disk')) {
                    $batchPayload['disk'] = 'local';
                }
                if ($withRowsCount) {
                    $batchPayload['rows_count'] = 0;
                } elseif ($withRowCount) {
                    $batchPayload['row_count'] = 0;
                }

                $batchId = DB::table('ptt_batches')->insertGetId($batchPayload);
                $fk = $this->batchFk();
                $totalMontant = 0.0;
                $rowCount = 0;
                $chunk = [];
                $chunkSize = 200;
                $withSearch = $this->hasSearchText();

                foreach ($records as $assoc) {
                    if (!is_array($assoc) || empty($assoc)) {
                        continue;
                    }

                    $rowCount++;
                    $amount = $montantCol !== null ? $this->parseAmount($assoc[$montantCol] ?? 0) : 0.0;
                    $totalMontant += $amount;

                    $json = json_encode(
                        $assoc,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
                    );
                    if ($json === false) {
                        throw new RuntimeException('Une ligne du fichier contient des données impossibles à encoder.');
                    }

                    $rowPayload = [
                        $fk => $batchId,
                        'row_number' => $rowCount,
                        'montant' => $amount,
                        'data' => $json,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    if ($withSearch) {
                        $rowPayload['search_text'] = $this->buildSearchText($assoc);
                    }

                    $chunk[] = $rowPayload;
                    if (count($chunk) >= $chunkSize) {
                        DB::table('ptt_rows')->insert($chunk);
                        $chunk = [];
                    }
                }

                if (!empty($chunk)) {
                    DB::table('ptt_rows')->insert($chunk);
                }

                if ($rowCount === 0) {
                    throw new RuntimeException('Le fichier ne contient aucune ligne de données après son en-tête.');
                }

                $batchUpdate = [
                    'total_montant' => round($totalMontant, 2),
                    'updated_at' => now(),
                ];
                if ($withRowsCount) {
                    $batchUpdate['rows_count'] = $rowCount;
                } elseif ($withRowCount) {
                    $batchUpdate['row_count'] = $rowCount;
                }

                DB::table('ptt_batches')->where('id', $batchId)->update($batchUpdate);

                return ['id' => $batchId, 'count' => $rowCount];
            }, 1);

            // Le préchauffage des filtres peut parcourir toutes les valeurs distinctes.
            // On le réserve aux petits lots ; les grands lots seront mis en cache à la demande.
            if ($result['count'] <= 20000) {
                $this->warmBatchValues((int) $result['id']);
            }

            return redirect()
                ->route('ptt.index', ['mois' => $mois, 'batch' => $result['id']])
                ->with('success', 'Fichier "' . $file->getClientOriginalName() . '" importé (' . number_format($result['count'], 0, ',', ' ') . ' lignes).');
        } catch (Throwable $e) {
            if ($storedPath && Storage::disk('local')->exists($storedPath)) {
                Storage::disk('local')->delete($storedPath);
            }

            report($e);

            return back()->withErrors([
                'file' => 'Import PTT impossible. Vérifiez le format du fichier et les limites serveur (upload_max_filesize, post_max_size, temps PHP et limites du serveur web). Consultez storage/logs/laravel.log pour le détail technique.',
            ]);
        }
    }

    /**
     * Calcul dynamique de la somme d'une ou plusieurs colonnes sur le fichier actif (avec filtres).
     */
    public function sum(Request $request, int $batch): JsonResponse
    {
        $batchRow = DB::table('ptt_batches')->where('id', $batch)->first();
        if (!$batchRow) {
            return response()->json(['by_col' => []], 404);
        }

        $headers = $this->decodeHeaders($batchRow->headers ?? '[]');
        $requestedCols = $request->query('cols', []);
        if (!is_array($requestedCols)) {
            $requestedCols = [];
        }

        $validCols = array_values(array_unique(array_filter(
            $requestedCols,
            fn ($c) => is_string($c) && in_array($c, $headers, true)
        )));

        if (empty($validCols)) {
            return response()->json(['by_col' => []]);
        }

        $q = trim((string) $request->query('q', ''));
        $col = trim((string) $request->query('col', ''));
        $exact = $request->boolean('exact');
        $flt = is_array($request->query('flt')) ? $request->query('flt') : [];
        $sel = is_array($request->query('sel')) ? $request->query('sel') : [];

        if ($col !== '' && !in_array($col, $headers, true)) {
            $col = '';
        }

        $cleanFlt = $this->cleanFltParams($flt, $headers);
        $cleanSel = $this->cleanSelParams($sel, $headers);
        $hasFilters = ($q !== '' || !empty($cleanFlt) || !empty($cleanSel));

        // Même calcul déjà fait (mêmes filtres, mêmes colonnes, lot inchangé) : réponse instantanée.
        $sumCacheKey = 'ptt.sum.v1.' . $batchRow->id . '.' . md5(
            (string) ($batchRow->updated_at ?? '') . '|' . json_encode([$q, $col, $exact, $cleanFlt, $cleanSel, $validCols])
        );
        $sumCached = Cache::get($sumCacheKey);
        if (is_array($sumCached)) {
            return response()->json(['by_col' => $sumCached]);
        }

        @set_time_limit(180);
        DB::connection()->disableQueryLog();

        $query = DB::table('ptt_rows')->where($this->batchFk(), $batchRow->id);
        if ($hasFilters) {
            $this->applyPreFilterLikes($query, $q, $cleanFlt, $cleanSel);
        }

        $byCol = array_fill_keys($validCols, 0.0);

        $query->select(['id', 'data'])
            ->orderBy('id')
            ->chunkById(1000, function ($rows) use (&$byCol, $validCols, $hasFilters, $headers, $q, $col, $exact, $cleanFlt, $cleanSel) {
                foreach ($rows as $row) {
                    $parsed = json_decode((string) $row->data, true);
                    if (!is_array($parsed)) {
                        continue;
                    }
                    if ($hasFilters && !$this->rowMatchesFilters($parsed, $headers, $q, $col, $exact, $cleanFlt, $cleanSel)) {
                        continue;
                    }
                    foreach ($validCols as $c) {
                        if (isset($parsed[$c]) && $parsed[$c] !== '') {
                            $byCol[$c] += $this->parseAmount($parsed[$c]);
                        }
                    }
                }
            }, 'id', 'id');

        foreach ($byCol as $c => $val) {
            $byCol[$c] = round($val, 2);
        }

        Cache::put($sumCacheKey, $byCol, now()->addHours(6));

        return response()->json(['by_col' => $byCol]);
    }

    public function sumColumns(Request $request, int $batch): JsonResponse
    {
        return $this->sum($request, $batch);
    }

    /**
     * Valeurs distinctes d'une colonne pour le filtre d'en-tête.
     *
     * Version compatible avec les serveurs où JSON_EXTRACT / JSON_UNQUOTE
     * provoquent une erreur SQL. Les valeurs sont lues depuis le JSON en PHP,
     * par blocs, sans charger tout le lot en mémoire.
     */
    public function values(Request $request, int $batch): JsonResponse
    {
        try {
            $batchRow = DB::table('ptt_batches')
                ->where('id', $batch)
                ->first();

            if (!$batchRow) {
                return response()->json(['values' => []], 404);
            }

            $headers = $this->decodeHeaders($batchRow->headers ?? '[]');

            // Si les en-têtes ne sont pas enregistrés dans le lot,
            // les retrouver à partir de la première ligne disponible.
            if (empty($headers)) {
                $firstRow = DB::table('ptt_rows')
                    ->where($this->batchFk(), $batchRow->id)
                    ->orderBy('row_number')
                    ->first(['data']);

                $decoded = $firstRow
                    ? json_decode((string) $firstRow->data, true)
                    : null;

                if (is_array($decoded)) {
                    $headers = array_keys($decoded);
                }
            }

            $reqCol = trim((string) $request->query('col', ''));
            $col = '';

            // Comparaison insensible à la casse pour accepter les variantes d'en-tête.
            foreach ($headers as $header) {
                $header = (string) $header;
                if (strcasecmp(trim($header), $reqCol) === 0) {
                    $col = $header;
                    break;
                }
            }

            if ($col === '') {
                return response()->json([
                    'values' => [],
                    'error' => 'Colonne introuvable',
                ]);
            }

            // Valeurs déjà calculées pour ce lot et cette colonne : réponse instantanée.
            $valuesCacheKey = 'ptt.values.v1.' . $batchRow->id . '.' . md5((string) ($batchRow->updated_at ?? '') . '|' . $col);
            $valuesCached = Cache::get($valuesCacheKey);
            if (is_array($valuesCached)) {
                return response()->json(['values' => $valuesCached]);
            }

            @set_time_limit(120);
            DB::connection()->disableQueryLog();

            // Même structure de réponse qu'avant : v, n et tot.
            $aggregates = [];

            DB::table('ptt_rows')
                ->where($this->batchFk(), $batchRow->id)
                ->select(['id', 'data', 'montant'])
                ->orderBy('id')
                ->chunkById(1000, function ($rows) use (&$aggregates, $col) {
                    foreach ($rows as $row) {
                        $data = json_decode((string) $row->data, true);

                        if (!is_array($data)) {
                            continue;
                        }

                        $value = $data[$col] ?? '';

                        if (is_array($value) || is_object($value)) {
                            $value = json_encode(
                                $value,
                                JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                            );
                        }

                        $value = trim((string) ($value ?? ''));

                        if (!isset($aggregates[$value])) {
                            $aggregates[$value] = [
                                'v' => $value,
                                'n' => 0,
                                'tot' => 0.0,
                            ];
                        }

                        $aggregates[$value]['n']++;
                        $aggregates[$value]['tot'] += (float) ($row->montant ?? 0);
                    }
                }, 'id', 'id');

            // Garder le même tri et la même limite que l'ancienne requête SQL.
            $items = array_values($aggregates);
            usort($items, static function ($a, $b) {
                return $b['n'] <=> $a['n'];
            });

            $items = array_slice($items, 0, 500);

            foreach ($items as &$item) {
                $item['tot'] = round((float) $item['tot'], 2);
            }
            unset($item);

            Cache::put($valuesCacheKey, $items, now()->addDays(30));

            return response()->json(['values' => $items]);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'values' => [],
                'error' => 'Erreur pendant le chargement des valeurs du filtre.',
            ], 500);
        }
    }

    /**
     * Changement de la colonne montant principale d'un fichier.
     */
    public function setMontant(Request $request, int $batch): RedirectResponse
    {
        $batchRow = DB::table('ptt_batches')->where('id', $batch)->first();
        if (!$batchRow) {
            return back()->withErrors(['montant_col' => 'Fichier introuvable.']);
        }

        $headers = $this->decodeHeaders($batchRow->headers ?? '[]');
        $montantCol = trim((string) $request->input('montant_col', ''));

        if ($montantCol === '' || !in_array($montantCol, $headers, true)) {
            return back()->withErrors(['montant_col' => 'Colonne montant invalide.']);
        }

        $totalMontant = 0.0;

        DB::table('ptt_rows')
            ->where($this->batchFk(), $batchRow->id)
            ->select(['id', 'data'])
            ->orderBy('id')
            ->chunkById(1000, function ($rows) use ($montantCol, &$totalMontant) {
                foreach ($rows as $row) {
                    $parsed = json_decode((string) $row->data, true) ?: [];
                    $amount = $this->parseAmount($parsed[$montantCol] ?? 0);
                    $totalMontant += $amount;

                    DB::table('ptt_rows')
                        ->where('id', $row->id)
                        ->update(['montant' => $amount]);
                }
            });

        DB::table('ptt_batches')
            ->where('id', $batchRow->id)
            ->update([
                'montant_column' => $montantCol,
                'total_montant' => round($totalMontant, 2),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Colonne montant mise à jour : ' . $montantCol . '.');
    }

    public function montant(Request $request, int $batch): RedirectResponse
    {
        return $this->setMontant($request, $batch);
    }

    /**
     * Téléchargement du fichier PTT d'origine.
     */
    public function download(int $batch)
    {
        $batchRow = DB::table('ptt_batches')->where('id', $batch)->first();
        if (!$batchRow) {
            abort(404);
        }

        $path = $batchRow->stored_path ?? $batchRow->file_path ?? $batchRow->path ?? null;
        $disk = $batchRow->disk ?? 'local';

        if (!$path || !Storage::disk($disk)->exists($path)) {
            return back()->withErrors(['file' => 'Le fichier source n\'est plus disponible sur le serveur.']);
        }

        return Storage::disk($disk)->download($path, $batchRow->original_filename);
    }

    /**
     * Suppression d'un fichier PTT et de ses lignes.
     */
    public function destroy(int $batch): RedirectResponse
    {
        $batchRow = DB::table('ptt_batches')->where('id', $batch)->first();
        if (!$batchRow) {
            return back()->withErrors(['file' => 'Fichier introuvable.']);
        }

        $mois = (string) $batchRow->mois;
        $path = $batchRow->stored_path ?? $batchRow->file_path ?? $batchRow->path ?? null;
        $disk = $batchRow->disk ?? 'local';

        DB::transaction(function () use ($batchRow) {
            DB::table('ptt_rows')->where($this->batchFk(), $batchRow->id)->delete();
            DB::table('ptt_batches')->where('id', $batchRow->id)->delete();
        });

        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }

        return redirect()
            ->route('ptt.index', ['mois' => $mois])
            ->with('success', 'Fichier "' . $batchRow->original_filename . '" supprimé.');
    }

    /**
     * Vue Synthèse annuelle PTT.
     */
    public function synthese(Request $request): View
    {
        $year = (int) $request->query('year', date('Y'));
        if ($year < 2000 || $year > 2100) {
            $year = (int) date('Y');
        }

        $allMois = DB::table('ptt_batches')->distinct()->pluck('mois');
        $yearsSet = [$year => true, (int) date('Y') => true];
        foreach ($allMois as $mStr) {
            $yVal = (int) substr((string) $mStr, 0, 4);
            if ($yVal > 2000) {
                $yearsSet[$yVal] = true;
            }
        }
        $availableYears = array_keys($yearsSet);
        rsort($availableYears);

        $batches = DB::table('ptt_batches')
            ->where('mois', 'like', $year . '-%')
            ->orderBy('mois')
            ->orderBy('id')
            ->get();

        $fk = $this->batchFk();
        $rowsCountByBatch = $batches->isNotEmpty()
            ? DB::table('ptt_rows')
                ->whereIn($fk, $batches->pluck('id')->all())
                ->selectRaw("{$fk} as bid, COUNT(*) as cnt")
                ->groupBy($fk)
                ->pluck('cnt', 'bid')
            : collect();

        $monthsData = [];
        $byMonthObj = [];

        foreach (self::MONTHS_FR as $mm => $label) {
            $ym = $year . '-' . $mm;
            $monthBatches = $batches->where('mois', $ym)->values();
            $mRows = 0;
            foreach ($monthBatches as $mb) {
                $mRows += (int) ($rowsCountByBatch[$mb->id] ?? 0);
            }
            $mTotal = (float) $monthBatches->sum('total_montant');

            $rowArr = [
                'mois' => $ym,
                'mm' => $mm,
                'label' => $label,
                'full_label' => $label . ' ' . $year,
                'files_count' => $monthBatches->count(),
                'rows_count' => $mRows,
                'total_montant' => $mTotal,
                'total' => $mTotal,
                'batches' => $monthBatches->all(),
            ];

            $monthsData[] = $rowArr;
            $byMonthObj[] = (object) $rowArr;
        }

        $yearTotal = (float) $batches->sum('total_montant');
        $yearTotalFiles = $batches->count();
        $yearTotalRows = (int) $rowsCountByBatch->sum();
        $yearHeaders = $this->collectYearHeaders($year);
        $unifiedYearCols = $this->collectUnifiedYearColumns($year);

        return view('ptt.synthese', [
            'year' => $year,
            'years' => $availableYears,
            'availableYears' => $availableYears,
            'monthsData' => $monthsData,
            'byMonth' => $byMonthObj,
            'months' => $monthsData,
            'batches' => $batches,
            'yearTotal' => $yearTotal,
            'yearTotalMontant' => $yearTotal,
            'yearTotalFiles' => $yearTotalFiles,
            'yearTotalRows' => $yearTotalRows,
            'yearHeaders' => $yearHeaders,
            'unifiedYearCols' => $unifiedYearCols,
            'allHeaders' => $yearHeaders,
            'headers' => $yearHeaders,
            'canEdit' => $this->canEdit($request),
        ]);
    }

    /**
     * Export CSV annuel (alias de la recherche annuelle en mode export).
     */
    public function syntheseExport(Request $request): JsonResponse|StreamedResponse
    {
        $request->merge(['export' => 1]);

        return $this->syntheseSearch($request);
    }

    public function syntheseSum(Request $request): JsonResponse
    {
        return response()->json(['by_col' => (object) [], 'totals' => (object) []]);
    }

    /**
     * Valeurs distinctes d'une colonne unifiée sur les mois choisis (avec détection par nom + contenu et cache par lot).
     */
    public function syntheseValues(Request $request): JsonResponse
    {
        try {
            @set_time_limit(180);
            DB::connection()->disableQueryLog();

            $year = (int) $request->query('year', date('Y'));
            if ($year < 2000 || $year > 2100) {
                return response()->json(['values' => [], 'error' => 'Année invalide.'], 422);
            }

            $col = trim((string) $request->query('col', ''));
            $rawMonths = $request->query('months', []);
            $allowedYm = [];

            if (is_array($rawMonths) && $request->has('months')) {
                foreach ($rawMonths as $m) {
                    $mm = str_pad(trim((string) $m), 2, '0', STR_PAD_LEFT);
                    if (isset(self::MONTHS_FR[$mm])) {
                        $allowedYm[] = $year . '-' . $mm;
                    }
                }
            } else {
                $allowedYm = array_map(
                    fn ($mm) => $year . '-' . $mm,
                    array_keys(self::MONTHS_FR)
                );
            }

            if ($col === '' || empty($allowedYm)) {
                return response()->json(['values' => []]);
            }

            $batches = DB::table('ptt_batches')
                ->whereIn('mois', $allowedYm)
                ->orderBy('mois')
                ->orderBy('id')
                ->get(['id', 'mois', 'headers', 'updated_at']);

            if ($batches->isEmpty()) {
                return response()->json(['values' => []]);
            }

            // Deuxième filtre éventuel.
            $fcol = trim((string) $request->query('fcol', ''));
            $rawFvals = $request->query('fvals', []);
            $fvals = [];

            if ($fcol !== '' && $fcol !== $col && is_array($rawFvals)) {
                foreach ($rawFvals as $fv) {
                    $fv = (string) $fv;
                    $fvals[] = $fv === '__EMPTY__' ? '' : $fv;
                }
                $fvals = array_values(array_unique($fvals));
            }

            $byMonth = $request->boolean('by_month');
            $agg = [];
            $isTypo = $this->isTypoCol($col);
            $fk = $this->batchFk();

            foreach ($batches as $batch) {
                $batchId = (int) $batch->id;
                $month = substr((string) $batch->mois, 5, 2);

                // Résolution des vrais noms de colonnes enregistrés dans le JSON du lot.
                $colAliases = $this->resolveBatchColAliases(
                    $batchId,
                    $col,
                    (string) ($batch->updated_at ?? ''),
                    $batch->headers ?? '[]'
                );

                $filterAliases = [];
                if (!empty($fvals)) {
                    $filterAliases = $this->resolveBatchColAliases(
                        $batchId,
                        $fcol,
                        (string) ($batch->updated_at ?? ''),
                        $batch->headers ?? '[]'
                    );
                }

                // Lire les lignes JSON en PHP, sans JSON_EXTRACT/JSON_UNQUOTE SQL.
                // Cette méthode évite les différences de compatibilité MySQL/MariaDB du serveur.
                DB::table('ptt_rows')
                    ->where($fk, $batchId)
                    ->select(['id', 'data', 'montant'])
                    ->orderBy('id')
                    ->chunkById(1000, function ($rows) use (
                        &$agg,
                        $colAliases,
                        $filterAliases,
                        $fvals,
                        $col,
                        $isTypo,
                        $byMonth,
                        $month
                    ) {
                        foreach ($rows as $row) {
                            $data = json_decode((string) $row->data, true);
                            if (!is_array($data)) {
                                continue;
                            }

                            // Appliquer le deuxième filtre, si présent.
                            if (!empty($fvals)) {
                                if (empty($filterAliases)) {
                                    if (!in_array('', $fvals, true)) {
                                        continue;
                                    }
                                } else {
                                    $filterValue = '';
                                    foreach ($filterAliases as $alias) {
                                        $candidate = trim((string) ($data[$alias] ?? ''));
                                        if ($candidate !== '') {
                                            $filterValue = $candidate;
                                            break;
                                        }
                                    }
                                    if (!in_array($filterValue, $fvals, true)) {
                                        continue;
                                    }
                                }
                            }

                            // Même règle COALESCE que l'ancienne expression SQL :
                            // première valeur non vide parmi les alias reconnus.
                            $rawValue = '';
                            foreach ($colAliases as $alias) {
                                $candidate = trim((string) ($data[$alias] ?? ''));
                                if ($candidate !== '') {
                                    $rawValue = $candidate;
                                    break;
                                }
                            }

                            if ($isTypo) {
                                [$valueKey, $label] = $this->typoCanon($rawValue);
                            } else {
                                $valueKey = $rawValue;
                                $label = $rawValue;
                            }

                            $key = 'k' . $valueKey;
                            if (!isset($agg[$key])) {
                                $agg[$key] = [
                                    'v' => $label,
                                    'n' => 0,
                                    'tot' => 0.0,
                                    'best' => -1,
                                    'm' => [],
                                ];
                            }

                            $amount = (float) ($row->montant ?? 0);
                            $agg[$key]['n']++;
                            $agg[$key]['tot'] += $amount;

                            if ($isTypo && $agg[$key]['best'] < 0) {
                                $agg[$key]['best'] = 1;
                                $agg[$key]['v'] = $label;
                            }

                            if ($byMonth) {
                                if (!isset($agg[$key]['m'][$month])) {
                                    $agg[$key]['m'][$month] = ['n' => 0, 'tot' => 0.0];
                                }
                                $agg[$key]['m'][$month]['n']++;
                                $agg[$key]['m'][$month]['tot'] += $amount;
                            }
                        }
                    }, 'id', 'id');
            }

            $items = array_values($agg);
            usort($items, static function ($a, $b) {
                return $b['tot'] <=> $a['tot'];
            });
            $items = array_slice($items, 0, 500);

            $values = [];
            foreach ($items as $item) {
                $value = [
                    'v' => $item['v'],
                    'n' => (int) $item['n'],
                    'tot' => round((float) $item['tot'], 2),
                ];

                if ($byMonth) {
                    $monthData = [];
                    foreach ($item['m'] as $mm => $stats) {
                        $monthData[(string) $mm] = [
                            'n' => (int) $stats['n'],
                            'tot' => round((float) $stats['tot'], 2),
                        ];
                    }
                    $value['m'] = (object) $monthData;
                }

                $values[] = $value;
            }

            return response()->json(['values' => $values]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'values' => [],
                'error' => 'Erreur pendant le chargement des valeurs du filtre. Consultez le journal Laravel.',
            ], 500);
        }
    }

    /**
     * Valeurs d'une colonne pour UN seul lot : [[valeur, nb, total], ...].
     * Utilise la résolution intelligente (nom + contenu) sur ce lot + Cache permanent.
     */
    private function batchValueRows(int $bid, string $col, string $updatedAt, $rawHeaders): array
    {
        $compute = function () use ($bid, $col, $updatedAt, $rawHeaders) {
            $aliases = $this->resolveBatchColAliases($bid, $col, $updatedAt, $rawHeaders);
            if (empty($aliases)) {
                $row = DB::table('ptt_rows')
                    ->where($this->batchFk(), $bid)
                    ->selectRaw('COUNT(*) as n, COALESCE(SUM(montant), 0) as tot')
                    ->first();
                $n = (int) ($row->n ?? 0);
                return $n > 0 ? [['', $n, (float) ($row->tot ?? 0)]] : [];
            }

            [$expr, $bind] = $this->unifiedValueExpr($aliases);
            $rows = DB::table('ptt_rows')
                ->where($this->batchFk(), $bid)
                ->selectRaw("{$expr} as v, COUNT(*) as n, COALESCE(SUM(montant), 0) as tot", $bind)
                ->groupBy('v')
                ->limit(20000)
                ->get();

            $out = [];
            foreach ($rows as $r) {
                $out[] = [(string) $r->v, (int) $r->n, (float) $r->tot];
            }

            return $out;
        };

        try {
            return Cache::rememberForever(
                'ptt.vals.v3.' . $bid . '.' . md5($updatedAt . '|' . $col),
                $compute
            );
        } catch (\Throwable $e) {
            return $compute();
        }
    }

    /**
     * Valeurs d'une colonne croisées avec un autre filtre sur UN seul lot (mis en cache par lot).
     */
    private function batchCrossValueRows(int $bid, string $col, string $fcol, array $fvals, string $updatedAt, $rawHeaders): array
    {
        $key = 'ptt.xvals.v3.' . $bid . '.' . md5($updatedAt . '|' . $col . '|' . $fcol . ':' . implode(',', $fvals));

        $compute = function () use ($bid, $col, $fcol, $fvals, $updatedAt, $rawHeaders) {
            $fAliases = $this->resolveBatchColAliases($bid, $fcol, $updatedAt, $rawHeaders);
            $fk = $this->batchFk();

            if (empty($fAliases)) {
                if (!in_array('', $fvals, true)) {
                    return [];
                }
                return $this->batchValueRows($bid, $col, $updatedAt, $rawHeaders);
            }

            $appliedFvals = $this->isTypoCol($fcol)
                ? $this->expandTypoValsForBatch($fvals, $bid, $fcol, $updatedAt, $rawHeaders)
                : $fvals;

            [$fExpr, $fBind] = $this->unifiedValueExpr($fAliases);
            $marks = implode(',', array_fill(0, count($appliedFvals), '?'));

            $aliases = $this->resolveBatchColAliases($bid, $col, $updatedAt, $rawHeaders);
            if (empty($aliases)) {
                $row = DB::table('ptt_rows')
                    ->where($fk, $bid)
                    ->whereRaw("{$fExpr} IN ({$marks})", array_merge($fBind, $appliedFvals))
                    ->selectRaw('COUNT(*) as n, COALESCE(SUM(montant), 0) as tot')
                    ->first();
                $n = (int) ($row->n ?? 0);
                return $n > 0 ? [['', $n, (float) ($row->tot ?? 0)]] : [];
            }

            [$expr, $bind] = $this->unifiedValueExpr($aliases);
            $rows = DB::table('ptt_rows')
                ->where($fk, $bid)
                ->whereRaw("{$fExpr} IN ({$marks})", array_merge($fBind, $appliedFvals))
                ->selectRaw("{$expr} as v, COUNT(*) as n, COALESCE(SUM(montant), 0) as tot", $bind)
                ->groupBy('v')
                ->limit(20000)
                ->get();

            $out = [];
            foreach ($rows as $r) {
                $out[] = [(string) $r->v, (int) $r->n, (float) $r->tot];
            }

            return $out;
        };

        try {
            return Cache::rememberForever($key, $compute);
        } catch (\Throwable $e) {
            return $compute();
        }
    }

    /**
     * Stats filtrées (count, total) pour UN lot avec 1 ou 2 filtres (mis en cache par lot).
     */
    private function batchFilteredStats($batch, string $vcol, array $selVals, string $vcol2, array $selVals2): array
    {
        $bid = (int) $batch->id;
        $updatedAt = (string) ($batch->updated_at ?? '');
        $rawHeaders = $batch->headers ?? '[]';
        $s1 = $selVals;
        sort($s1);
        $s2 = $selVals2;
        sort($s2);

        $cacheKey = 'ptt.fstats.v3.' . $bid . '.' . md5($updatedAt . '|' . $vcol . ':' . implode(',', $s1) . '|' . $vcol2 . ':' . implode(',', $s2));

        $compute = function () use ($bid, $updatedAt, $rawHeaders, $vcol, $s1, $vcol2, $s2) {
            $fk = $this->batchFk();
            $q = DB::table('ptt_rows')->where($fk, $bid);

            if (!empty($s1) && $vcol !== '') {
                $a1 = $this->resolveBatchColAliases($bid, $vcol, $updatedAt, $rawHeaders);
                if (empty($a1)) {
                    if (!in_array('', $s1, true)) {
                        return [0, 0.0];
                    }
                } else {
                    $v1 = $this->isTypoCol($vcol)
                        ? $this->expandTypoValsForBatch($s1, $bid, $vcol, $updatedAt, $rawHeaders)
                        : $s1;
                    [$e1, $b1] = $this->unifiedValueExpr($a1);
                    $m1 = implode(',', array_fill(0, count($v1), '?'));
                    $q->whereRaw("{$e1} IN ({$m1})", array_merge($b1, $v1));
                }
            }

            if (!empty($s2) && $vcol2 !== '' && $vcol2 !== $vcol) {
                $a2 = $this->resolveBatchColAliases($bid, $vcol2, $updatedAt, $rawHeaders);
                if (empty($a2)) {
                    if (!in_array('', $s2, true)) {
                        return [0, 0.0];
                    }
                } else {
                    $v2 = $this->isTypoCol($vcol2)
                        ? $this->expandTypoValsForBatch($s2, $bid, $vcol2, $updatedAt, $rawHeaders)
                        : $s2;
                    [$e2, $b2] = $this->unifiedValueExpr($a2);
                    $m2 = implode(',', array_fill(0, count($v2), '?'));
                    $q->whereRaw("{$e2} IN ({$m2})", array_merge($b2, $v2));
                }
            }

            $res = $q->selectRaw('COUNT(*) as cnt, COALESCE(SUM(montant), 0) as tot')->first();
            return [(int) ($res->cnt ?? 0), (float) ($res->tot ?? 0)];
        };

        try {
            return Cache::rememberForever($cacheKey, $compute);
        } catch (\Throwable $e) {
            return $compute();
        }
    }

    /** Pré-calcule (cache) le mapping colonnes + Typologie + Partenaire pour un lot fraîchement importé. */
    private function warmBatchValues(int $bid): void
    {
        try {
            $b = DB::table('ptt_batches')->where('id', $bid)->first(['id', 'headers', 'updated_at']);
            if (!$b) {
                return;
            }
            $this->getBatchColumnMap((int) $b->id, (string) $b->updated_at, $b->headers);
            foreach (['typologie', 'partenaire'] as $k) {
                $label = self::COLUMN_ALIASES[$k]['label'] ?? null;
                if ($label) {
                    $this->batchValueRows((int) $b->id, $label, (string) $b->updated_at, $b->headers);
                }
            }
        } catch (\Throwable $e) {
            // sans conséquence
        }
    }

    private function isTypoCol(string $col): bool
    {
        return stripos($col, 'typolog') !== false;
    }

    private function typoCanon(string $v): array
    {
        $v = trim($v);
        if ($v === '') {
            return ['', ''];
        }

        $ascii = strtolower(\Illuminate\Support\Str::ascii($v));
        preg_match_all('/[a-z0-9]+/', $ascii, $m);
        $tok = [];
        foreach ($m[0] as $t) {
            if (in_array($t, ['presta', 'prestation', 'prestations'], true)) {
                continue;
            }
            if ($t === 'bte') {
                $t = 'b2b';
            }
            $tok[$t] = true;
        }
        $tok = array_keys($tok);

        $known = ['racc', 'sav', 'rzo', 'b2b'];
        if (!empty($tok) && empty(array_diff($tok, $known))) {
            usort($tok, fn ($a, $b) => array_search($a, $known, true) <=> array_search($b, $known, true));
            $key = implode(' ', $tok);

            return [$key, strtoupper($key)];
        }

        return [implode(' ', $tok) ?: $ascii, $v];
    }

    /** Valeurs brutes d'un lot correspondant aux typologies choisies (lu depuis le cache du lot, 0 requête SQL). */
    private function expandTypoValsForBatch(array $selLabels, int $bid, string $col, string $updatedAt, $rawHeaders): array
    {
        $selKeys = array_map(fn ($l) => $this->typoCanon((string) $l)[0], $selLabels);
        $raws = [];
        foreach ($this->batchValueRows($bid, $col, $updatedAt, $rawHeaders) as $row) {
            $rv = (string) $row[0];
            if (in_array($this->typoCanon($rv)[0], $selKeys, true)) {
                $raws[] = $rv;
            }
        }

        return $raws ?: ['__aucune_valeur__'];
    }

    /** Valeurs brutes (toutes variantes) sur plusieurs lots (lu depuis les caches de lots). */
    private function expandTypoVals(array $selLabels, string $col, $batches): array
    {
        $selKeys = array_map(fn ($l) => $this->typoCanon((string) $l)[0], $selLabels);
        $raws = [];
        foreach ($batches as $b) {
            foreach ($this->batchValueRows((int) $b->id, $col, (string) ($b->updated_at ?? ''), $b->headers ?? '[]') as $row) {
                $rv = (string) $row[0];
                if (in_array($this->typoCanon($rv)[0], $selKeys, true)) {
                    $raws[$rv] = true;
                }
            }
        }

        return !empty($raws) ? array_keys($raws) : ['__aucune_valeur__'];
    }

    /**
     * Expression SQL "valeur unifiée" : première variante non vide parmi les colonnes JSON équivalentes.
     */
    private function unifiedValueExpr(array $aliases): array
    {
        $parts = [];
        $bind = [];
        foreach ($aliases as $h) {
            $parts[] = "NULLIF(TRIM(JSON_UNQUOTE(JSON_EXTRACT(data, ?))), '')";
            $bind[] = $this->colPath($h);
        }

        return ['COALESCE(' . implode(', ', $parts) . ", '')", $bind];
    }

    /**
     * Recherche & Export global sur l'année avec colonnes unifiées + 2 filtres simultanés.
     */
    public function syntheseSearch(Request $request): JsonResponse|StreamedResponse
    {
        @set_time_limit(180);
        DB::connection()->disableQueryLog();

        $year = (int) $request->query('year', date('Y'));
        $q = trim((string) $request->query('q', ''));
        $col = trim((string) $request->query('col', ''));
        $exact = $request->boolean('exact');
        $isExport = $request->boolean('export');
        $isStatsOnly = $request->boolean('stats_only');
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 100;

        $hasMonthsParam = $request->has('months');
        $rawMonths = $request->query('months', []);
        $selectedMm = [];
        if (is_array($rawMonths)) {
            foreach ($rawMonths as $m) {
                $mm = str_pad(trim((string) $m), 2, '0', STR_PAD_LEFT);
                if (isset(self::MONTHS_FR[$mm])) {
                    $selectedMm[$mm] = $year . '-' . $mm;
                }
            }
        }

        $allowedYm = $hasMonthsParam
            ? array_values($selectedMm)
            : array_map(fn ($mm) => $year . '-' . $mm, array_keys(self::MONTHS_FR));

        $parseVals = function ($raw): array {
            $out = [];
            if (is_array($raw)) {
                foreach ($raw as $v) {
                    $v = (string) $v;
                    $out[] = $v === '__EMPTY__' ? '' : $v;
                }
                $out = array_values(array_unique($out));
            }
            return $out;
        };

        $selVals = $parseVals($request->query('vals', []));
        $selVals2 = $parseVals($request->query('vals2', []));
        $vcol = trim((string) $request->query('vcol', '')) ?: $col;
        $vcol2 = trim((string) $request->query('vcol2', ''));

        $unifiedCols = $this->collectUnifiedYearColumns($year);

        $requestedExportKeys = $request->query('cols', []);
        $exportCols = $unifiedCols;
        if ($isExport && is_array($requestedExportKeys) && !empty($requestedExportKeys)) {
            $filtered = array_values(array_filter(
                $unifiedCols,
                fn ($c) => in_array($c['key'], $requestedExportKeys, true) || in_array($c['label'], $requestedExportKeys, true)
            ));
            if (!empty($filtered)) {
                $exportCols = $filtered;
            }
        }

        $emptyJson = fn () => response()->json([
            'count' => 0,
            'total_montant' => 0,
            'by_month' => [],
            'headers' => [],
            'page' => 1,
            'last_page' => 1,
            'rows' => [],
        ]);

        if (empty($allowedYm) || (!$isExport && !$isStatsOnly && $q === '' && empty($selVals) && empty($selVals2) && count($allowedYm) === 12)) {
            return $isExport
                ? $this->streamYearCsv($year, [], collect(), $exportCols, null)
                : $emptyJson();
        }

        $batches = DB::table('ptt_batches')
            ->whereIn('mois', $allowedYm)
            ->orderByDesc('mois')
            ->orderByDesc('id')
            ->get()
            ->keyBy('id');

        if ($batches->isEmpty()) {
            return $isExport
                ? $this->streamYearCsv($year, array_keys($selectedMm), collect(), $exportCols, null)
                : $emptyJson();
        }

        // Chemin ultra-rapide (cache par lot) pour les KPIs et le tableau mensuel
        if ($isStatsOnly && $q === '') {
            $totalCount = 0;
            $totalMontant = 0.0;
            $monthAgg = [];

            foreach ($batches as $b) {
                [$cnt, $tot] = $this->batchFilteredStats($b, $vcol, $selVals, $vcol2, $selVals2);
                $totalCount += $cnt;
                $totalMontant += $tot;

                $m = (string) $b->mois;
                if (!isset($monthAgg[$m])) {
                    $monthAgg[$m] = [
                        'mois' => $m,
                        'mm' => substr($m, 5, 2),
                        'label' => $this->formatMoisLabel($m),
                        'count' => 0,
                        'total' => 0.0,
                    ];
                }
                $monthAgg[$m]['count'] += $cnt;
                $monthAgg[$m]['total'] += $tot;
            }
            ksort($monthAgg);

            return response()->json([
                'count' => $totalCount,
                'total_montant' => round($totalMontant, 2),
                'by_month' => array_values($monthAgg),
            ]);
        }

        $fk = $this->batchFk();
        $baseQuery = DB::table('ptt_rows')->whereIn($fk, $batches->keys()->all());

        // Recherche texte (résout les colonnes par nom + contenu sur l'ensemble des lots)
        $targetAliases = $this->resolveYearColAliases($col, $batches);
        $this->applyUnifiedSearch($baseQuery, $q, $targetAliases, $exact);

        // Filtre 1 : appliqué par lot en utilisant le mapping intelligent (nom + contenu) de chaque lot
        if (!empty($selVals) && $vcol !== '') {
            $valsToApply = $this->isTypoCol($vcol)
                ? $this->expandTypoVals($selVals, $vcol, $batches)
                : $selVals;
            $this->applyPerBatchInFilter($baseQuery, $fk, $batches, $vcol, $valsToApply);
        }

        // Filtre 2 en simultané : appliqué par lot avec le mapping intelligent (nom + contenu)
        if ($vcol2 !== '' && $vcol2 !== $vcol && !empty($selVals2)) {
            $valsToApply2 = $this->isTypoCol($vcol2)
                ? $this->expandTypoVals($selVals2, $vcol2, $batches)
                : $selVals2;
            $this->applyPerBatchInFilter($baseQuery, $fk, $batches, $vcol2, $valsToApply2);
        }

        if ($isExport) {
            $mmList = $hasMonthsParam ? array_keys($selectedMm) : array_keys(self::MONTHS_FR);
            return $this->streamYearCsv($year, $mmList, $batches, $exportCols, $baseQuery);
        }

        // 1) Statistiques
        if ($q === '') {
            $totalCount = 0;
            $totalMontant = 0.0;
            $monthAgg = [];
            foreach ($batches as $b) {
                [$cnt, $tot] = $this->batchFilteredStats($b, $vcol, $selVals, $vcol2, $selVals2);
                $totalCount += $cnt;
                $totalMontant += $tot;
                $m = (string) $b->mois;
                if (!isset($monthAgg[$m])) {
                    $monthAgg[$m] = [
                        'mois' => $m,
                        'mm' => substr($m, 5, 2),
                        'label' => $this->formatMoisLabel($m),
                        'count' => 0,
                        'total' => 0.0,
                    ];
                }
                $monthAgg[$m]['count'] += $cnt;
                $monthAgg[$m]['total'] += $tot;
            }
            ksort($monthAgg);
        } else {
            $perBatchStats = (clone $baseQuery)
                ->selectRaw("{$fk} as bid, COUNT(*) as cnt, COALESCE(SUM(montant), 0) as tot")
                ->groupBy($fk)
                ->get();

            $totalCount = 0;
            $totalMontant = 0.0;
            $monthAgg = [];
            foreach ($perBatchStats as $st) {
                $totalCount += (int) $st->cnt;
                $totalMontant += (float) $st->tot;

                $b = $batches->get($st->bid);
                if (!$b) {
                    continue;
                }
                $m = (string) $b->mois;
                if (!isset($monthAgg[$m])) {
                    $monthAgg[$m] = [
                        'mois' => $m,
                        'mm' => substr($m, 5, 2),
                        'label' => $this->formatMoisLabel($m),
                        'count' => 0,
                        'total' => 0.0,
                    ];
                }
                $monthAgg[$m]['count'] += (int) $st->cnt;
                $monthAgg[$m]['total'] += (float) $st->tot;
            }
            ksort($monthAgg);
        }

        $lastPage = max(1, (int) ceil($totalCount / $perPage));
        $page = min($page, $lastPage);

        $previewCols = array_slice($unifiedCols, 0, 14);
        $displayHeaders = array_column($previewCols, 'label');
        $formattedRows = [];

        // 2) Page de résultats (triée chronologiquement du plus ancien au plus récent)
        if ($totalCount > 0) {
            $orderedIds = $batches
                ->sort(fn ($a, $b) => [(string) $a->mois, (int) $a->id] <=> [(string) $b->mois, (int) $b->id])
                ->keys()
                ->all();
            $orderCase = 'CASE ' . $fk;
            foreach ($orderedIds as $pos => $bid) {
                $orderCase .= ' WHEN ' . (int) $bid . ' THEN ' . (int) $pos;
            }
            $orderCase .= ' ELSE 999999 END';

            $items = (clone $baseQuery)
                ->select(['id', $fk . ' as bid', 'row_number', 'montant', 'data'])
                ->orderByRaw($orderCase)
                ->orderBy('row_number', 'asc')
                ->orderBy('id', 'asc')
                ->forPage($page, $perPage)
                ->get();

            foreach ($items as $item) {
                $b = $batches->get($item->bid);
                $mois = $b ? (string) $b->mois : ($year . '-01');
                $parsed = json_decode((string) $item->data, true) ?: [];
                $batchPreviewCols = $b
                    ? $this->buildBatchNormalizedCols($b, $previewCols)
                    : $previewCols;

                $formattedRows[] = [
                    'mois' => $mois,
                    'mois_label' => $this->formatMoisLabel($mois),
                    'filename' => $b ? $b->original_filename : '',
                    'montant' => (float) $item->montant,
                    'open_url' => route('ptt.index', [
                        'mois' => $mois,
                        'batch' => $item->bid,
                        'q' => $q,
                    ]),
                    'data' => $this->normalizeRowData($parsed, $batchPreviewCols),
                ];
            }
        }

        return response()->json([
            'count' => $totalCount,
            'total_montant' => round($totalMontant, 2),
            'by_month' => array_values($monthAgg),
            'headers' => $displayHeaders,
            'page' => $page,
            'last_page' => $lastPage,
            'rows' => $formattedRows,
        ]);
    }

    /**
     * Applique un filtre IN (...) en utilisant la colonne exacte (nom + contenu) de chaque lot.
     */
    private function applyPerBatchInFilter($query, string $fk, $batches, string $col, array $vals): void
    {
        $groups = [];
        $emptyBatches = [];

        foreach ($batches as $b) {
            $aliases = $this->resolveBatchColAliases((int) $b->id, $col, (string) ($b->updated_at ?? ''), $b->headers ?? '[]');
            if (empty($aliases)) {
                $emptyBatches[] = (int) $b->id;
                continue;
            }
            $sig = implode('|', $aliases);
            if (!isset($groups[$sig])) {
                $groups[$sig] = ['aliases' => $aliases, 'ids' => []];
            }
            $groups[$sig]['ids'][] = (int) $b->id;
        }

        $marks = implode(',', array_fill(0, count($vals), '?'));
        $allowEmptyBatch = in_array('', $vals, true);

        $query->where(function ($sub) use ($fk, $groups, $emptyBatches, $allowEmptyBatch, $vals, $marks) {
            if (!empty($emptyBatches) && $allowEmptyBatch) {
                $sub->orWhereIn($fk, $emptyBatches);
            }
            foreach ($groups as $g) {
                [$expr, $bind] = $this->unifiedValueExpr($g['aliases']);
                $sub->orWhere(function ($w) use ($fk, $g, $expr, $marks, $bind, $vals) {
                    $w->whereIn($fk, $g['ids'])
                      ->whereRaw("{$expr} IN ({$marks})", array_merge($bind, $vals));
                });
            }
            if (empty($groups) && (empty($emptyBatches) || !$allowEmptyBatch)) {
                $sub->whereRaw('1 = 0');
            }
        });
    }

    private function streamYearCsv(int $year, array $mmList, $batches, array $unifiedCols, $query): StreamedResponse
    {
        sort($mmList);
        $suffix = count($mmList) === 12
            ? 'ANNEE_COMPLETE'
            : (empty($mmList) ? 'AUCUN_MOIS' : implode('-', array_map(fn ($m) => 'M' . $m, $mmList)));
        $filename = 'PTT_' . $year . '_' . $suffix . '.csv';

        return response()->streamDownload(function () use ($batches, $unifiedCols, $query) {
            @set_time_limit(0);
            @ini_set('memory_limit', '512M');
            DB::connection()->disableQueryLog();
            while (ob_get_level() > 0) {
                @ob_end_flush();
            }
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $csvHead = array_merge(
                ['Mois', 'Fichier', 'Montant (€)'],
                array_column($unifiedCols, 'label')
            );
            fputcsv($out, $csvHead, ';');

            if ($query !== null && $batches->isNotEmpty()) {
                $fk = $this->batchFk();

                $ordered = $batches
                    ->sort(fn ($a, $b) => [(string) $a->mois, (int) $a->id] <=> [(string) $b->mois, (int) $b->id])
                    ->values();

                foreach ($ordered as $b) {
                    $moisLabel = $this->formatMoisLabel((string) $b->mois);
                    $fileLabel = (string) $b->original_filename;
                    $batchCols = $this->buildBatchNormalizedCols($b, $unifiedCols);

                    (clone $query)
                        ->where($fk, $b->id)
                        ->select(['id', 'montant', 'data'])
                        ->chunkById(10000, function ($rows) use ($out, $batchCols, $moisLabel, $fileLabel) {
                            foreach ($rows as $row) {
                                $parsed = json_decode((string) $row->data, true) ?: [];
                                $normalized = $this->normalizeRowData($parsed, $batchCols);

                                $line = [
                                    $moisLabel,
                                    $fileLabel,
                                    number_format((float) $row->montant, 2, ',', ''),
                                ];
                                foreach ($batchCols as $colDef) {
                                    $line[] = $normalized[$colDef['label']] ?? '';
                                }
                                fputcsv($out, $line, ';');
                            }
                            fflush($out);
                        });
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /* =========================================================================
     * DÉTECTION INTELLIGENTE DES COLONNES (NOM + CONTENU PAR LOT)
     * ========================================================================= */

    /**
     * Retourne le mapping [clé_unifiée => [colonnes_json_réelles]] pour UN lot donné,
     * en combinant les noms d'en-têtes ET l'analyse du contenu réel des lignes du lot.
     */
    private function getBatchColumnMap(int $bid, string $updatedAt, $rawHeaders): array
    {
        static $mem = [];
        $memKey = $bid . '|' . $updatedAt;
        if (isset($mem[$memKey])) {
            return $mem[$memKey];
        }

        $compute = function () use ($bid, $rawHeaders) {
            $batchHeaders = $this->decodeHeaders($rawHeaders);
            if (empty($batchHeaders)) {
                return [];
            }

            // 1) Échantillon léger du contenu réel de ce lot (1 requête rapide, 120 lignes max)
            $sampleRows = DB::table('ptt_rows')
                ->where($this->batchFk(), $bid)
                ->select(['data'])
                ->limit(120)
                ->get();

            $samplesByCol = array_fill_keys($batchHeaders, []);
            foreach ($sampleRows as $sr) {
                $decoded = json_decode((string) $sr->data, true);
                if (!is_array($decoded)) {
                    continue;
                }
                foreach ($batchHeaders as $h) {
                    if (count($samplesByCol[$h]) >= 50) {
                        continue;
                    }
                    $val = trim((string) ($decoded[$h] ?? ''));
                    if ($val !== '' && $val !== '#N/A' && $val !== '#REF!') {
                        $samplesByCol[$h][] = $val;
                    }
                }
            }

            // 2) Correspondance initiale par nom d'en-tête + motifs flexibles
            $map = [];
            foreach (self::COLUMN_ALIASES as $key => $def) {
                $matched = [];
                foreach ($def['aliases'] as $alias) {
                    $lowAlias = mb_strtolower(trim($alias));
                    foreach ($batchHeaders as $rh) {
                        $lowRh = mb_strtolower(trim((string) $rh));
                        $base = preg_replace('/_\d+$/', '', $lowRh);
                        if ($lowRh === $lowAlias || $base === $lowAlias) {
                            $matched[$rh] = true;
                        }
                    }
                }

                // Motifs flexibles pour variantes mensuelles (ex: "Partenaire M05/2026", "NET ACTUEL 05/2026")
                if (empty($matched)) {
                    foreach ($batchHeaders as $rh) {
                        $lowRh = mb_strtolower(trim((string) $rh));
                        if ($key === 'partenaire' && preg_match('/^(partenaire|sous[\s_-]*traitant|sst)(\b|[\s_\/-])/u', $lowRh) && !preg_match('/\b(code|ref|réf|mt|montant|prix|forfait)\b/u', $lowRh)) {
                            $matched[$rh] = true;
                        } elseif ($key === 'typologie' && preg_match('/\b(typolog|type[\s_-]*inter)/u', $lowRh)) {
                            $matched[$rh] = true;
                        } elseif ($key === 'montant_total' && preg_match('/^(net\s*actuel|total\s*v\d)/u', $lowRh)) {
                            $matched[$rh] = true;
                        }
                    }
                }

                if (!empty($matched)) {
                    $map[$key] = array_keys($matched);
                }
            }

            // 3) Analyse par CONTENU pour Typologie et Modèle Intervention (ex: M05 où MODELE_INTER = RACC/SAV et MODELE INTER = RACC_IMMEUBLE)
            $typoScores = [];
            $modeleScores = [];
            foreach ($batchHeaders as $rh) {
                if ($this->isExcludedFromTypoContent($rh)) {
                    continue;
                }
                $vals = $samplesByCol[$rh] ?? [];
                if (empty($vals)) {
                    continue;
                }
                $ts = $this->scoreTypologieValues($vals);
                if ($ts >= 0.45) {
                    $typoScores[$rh] = $ts;
                }
                $ms = $this->scoreModeleInterValues($vals);
                if ($ms >= 0.45) {
                    $modeleScores[$rh] = $ms;
                }
            }

            arsort($typoScores);
            arsort($modeleScores);

            // Vérifier si les colonnes trouvées par nom pour 'typologie' ont vraiment du contenu
            $hasValidNamedTypo = false;
            if (!empty($map['typologie'])) {
                foreach ($map['typologie'] as $th) {
                    if (!empty($samplesByCol[$th])) {
                        $hasValidNamedTypo = true;
                        break;
                    }
                }
            }

            if (!$hasValidNamedTypo && !empty($typoScores)) {
                $bestTypoCol = (string) array_key_first($typoScores);
                $map['typologie'] = [$bestTypoCol];

                // Retirer cette colonne de modele_intervention si elle y avait été mise par son nom (ex: MODELE_INTER dans M05)
                if (!empty($map['modele_intervention'])) {
                    $map['modele_intervention'] = array_values(array_filter(
                        $map['modele_intervention'],
                        fn ($c) => $c !== $bestTypoCol
                    ));
                }
            }

            // Si modele_intervention est vide après arbitrage, prendre la colonne dont le contenu est RACC_IMMEUBLE / PLP_PAVILLON
            if (empty($map['modele_intervention']) && !empty($modeleScores)) {
                $usedForTypo = $map['typologie'] ?? [];
                foreach ($modeleScores as $mh => $sc) {
                    if (!in_array($mh, $usedForTypo, true)) {
                        $map['modele_intervention'] = [$mh];
                        break;
                    }
                }
            }

            // 4) Détection par contenu pour Code Postal (5 chiffres) et Département si absents par nom
            if (empty($map['code_postal'])) {
                foreach ($batchHeaders as $rh) {
                    if (preg_match('/(cp|postal|code_p)/i', $rh) && $this->scoreRegexValues($samplesByCol[$rh] ?? [], '/^\d{5}$/') >= 0.7) {
                        $map['code_postal'] = [$rh];
                        break;
                    }
                }
            }

            return $map;
        };

        try {
            $mem[$memKey] = Cache::rememberForever('ptt.colmap.v3.' . $bid . '.' . md5($updatedAt), $compute);
        } catch (\Throwable $e) {
            $mem[$memKey] = $compute();
        }

        return $mem[$memKey];
    }

    private function isExcludedFromTypoContent(string $header): bool
    {
        return (bool) preg_match(
            '/(comment|motif|cause|cloture|clôture|code_inter|intervention|id|tech|partenaire|sous[\s_-]*traitant|entreprise|ville|adresse|postal|departement|dpt|date|periode|période|etat|statut|prix|montant|mt\b|total|forfait|materiel|matériel|logistique|goulotte|deplacement|jarretiere|diff|ecart|écart|tvc|duree|durée|metrage|métrage|pto)/iu',
            $header
        );
    }

    /**
     * Score [0..1] indiquant si les valeurs d'une colonne correspondent à une Typologie
     * (RACC, SAV, RACC B2B, SAV BTE, Presta RZO, Pénalité, etc.) et NON à un Modèle (RACC_IMMEUBLE, PLP_PAVILLON).
     */
    private function scoreTypologieValues(array $values): float
    {
        $total = 0;
        $hits = 0;
        $distinct = [];

        foreach ($values as $v) {
            $v = trim((string) $v);
            if ($v === '') {
                continue;
            }
            $total++;
            if (mb_strlen($v) > 28) {
                continue;
            }
            if (preg_match('/(immeuble|pavillon|souterrain|aerien|aérien|facade|façade|chambre|adduction)/iu', $v)) {
                continue;
            }
            if (preg_match('/^(racc|sav|rzo|b2b|bte|p[ée]nalit[ée]s?|presta(?:tion)?\s*(?:rzo|racc|sav|b2b|bte)?|plp|reco)(?:[\s_\-\/](?:racc|sav|rzo|b2b|bte|pro|res|rés|part|gp|entreprise|client|install|maint))?$/iu', $v)) {
                $hits++;
                $distinct[mb_strtolower($v)] = true;
            }
        }

        if ($total === 0 || count($distinct) < 1) {
            return 0.0;
        }

        return $hits / $total;
    }

    /**
     * Score [0..1] indiquant si les valeurs correspondent à un Modèle d'intervention (RACC_IMMEUBLE, PLP_PAVILLON, etc.).
     */
    private function scoreModeleInterValues(array $values): float
    {
        $total = 0;
        $hits = 0;

        foreach ($values as $v) {
            $v = trim((string) $v);
            if ($v === '') {
                continue;
            }
            $total++;
            if (preg_match('/(immeuble|pavillon|souterrain|aerien|aérien|facade|façade|chambre|adduction)/iu', $v)) {
                $hits++;
            }
        }

        return $total > 0 ? ($hits / $total) : 0.0;
    }

    private function scoreRegexValues(array $values, string $pattern): float
    {
        $total = 0;
        $hits = 0;
        foreach ($values as $v) {
            $v = trim((string) $v);
            if ($v === '') {
                continue;
            }
            $total++;
            if (preg_match($pattern, $v)) {
                $hits++;
            }
        }
        return $total > 0 ? ($hits / $total) : 0.0;
    }

    /**
     * Résout les colonnes JSON réelles correspondant à un libellé unifié (ex: 'Typologie') pour UN lot donné.
     */
    private function resolveBatchColAliases(int $bid, string $col, string $updatedAt, $rawHeaders): array
    {
        if ($col === '') {
            return [];
        }

        $map = $this->getBatchColumnMap($bid, $updatedAt, $rawHeaders);

        foreach (self::COLUMN_ALIASES as $key => $def) {
            if ($col === $def['label'] || $col === $key) {
                return $map[$key] ?? [];
            }
        }

        $batchHeaders = $this->decodeHeaders($rawHeaders);
        foreach ($batchHeaders as $rh) {
            if (strcasecmp((string) $rh, $col) === 0) {
                return [(string) $rh];
            }
        }

        return [];
    }

    /**
     * Résout toutes les colonnes JSON réelles sur un ensemble de lots (pour la recherche globale texte).
     */
    private function resolveYearColAliases(string $col, $batches): array
    {
        if ($col === '') {
            return [];
        }
        $all = [];
        foreach ($batches as $b) {
            $aliases = $this->resolveBatchColAliases((int) $b->id, $col, (string) ($b->updated_at ?? ''), $b->headers ?? '[]');
            foreach ($aliases as $a) {
                $all[$a] = true;
            }
        }
        return array_keys($all);
    }

    /**
     * Construit la définition des colonnes normalisées adaptée spécifiquement à UN lot (pour l'affichage et l'export CSV).
     */
    private function buildBatchNormalizedCols($batch, array $unifiedCols): array
    {
        $map = $this->getBatchColumnMap((int) $batch->id, (string) ($batch->updated_at ?? ''), $batch->headers ?? '[]');
        $out = [];
        foreach ($unifiedCols as $uCol) {
            $key = $uCol['key'];
            $aliases = $map[$key] ?? $uCol['aliases'];
            $out[] = [
                'key' => $key . '_b' . $batch->id,
                'label' => $uCol['label'],
                'aliases' => $aliases,
            ];
        }
        return $out;
    }

    private function collectUnifiedYearColumns(int $year): array
    {
        $batches = DB::table('ptt_batches')
            ->where('mois', 'like', $year . '-%')
            ->orderByDesc('id')
            ->get(['id', 'headers', 'updated_at']);

        if ($batches->isEmpty()) {
            return [];
        }

        $mergedByKey = [];
        foreach ($batches as $b) {
            $map = $this->getBatchColumnMap((int) $b->id, (string) ($b->updated_at ?? ''), $b->headers ?? '[]');
            foreach ($map as $key => $aliases) {
                foreach ($aliases as $al) {
                    $mergedByKey[$key][$al] = true;
                }
            }
        }

        $result = [];
        foreach (self::COLUMN_ALIASES as $key => $def) {
            if (!empty($mergedByKey[$key])) {
                $result[] = [
                    'key' => $key,
                    'label' => $def['label'],
                    'essential' => (bool) ($def['essential'] ?? false),
                    'aliases' => array_keys($mergedByKey[$key]),
                ];
            }
        }

        return $result;
    }

    private function normalizeRowData(array $parsed, array $unifiedCols): array
    {
        if (empty($parsed)) {
            return [];
        }

        static $lowCache = [];
        static $planCache = [];

        $lowerParsed = [];
        foreach ($parsed as $k => $v) {
            $val = trim((string) $v);
            if ($val === '' || $val === '#N/A' || $val === '#REF!') {
                continue;
            }
            $k = (string) $k;
            if (!isset($lowCache[$k])) {
                $low = mb_strtolower(trim($k));
                $lowCache[$k] = [$low, preg_replace('/_\d+$/', '', $low)];
            }
            [$low, $base] = $lowCache[$k];
            if (!isset($lowerParsed[$low])) {
                $lowerParsed[$low] = $val;
            }
            if (!isset($lowerParsed[$base])) {
                $lowerParsed[$base] = $val;
            }
        }

        $planKey = md5(implode('|', array_column($unifiedCols, 'key')));
        if (!isset($planCache[$planKey])) {
            $plan = [];
            foreach ($unifiedCols as $colDef) {
                $al = [];
                foreach ($colDef['aliases'] as $alias) {
                    $al[] = [$alias, mb_strtolower(trim($alias))];
                }
                $plan[] = [$colDef['label'], $al];
            }
            $planCache[$planKey] = $plan;
        }

        $out = [];
        foreach ($planCache[$planKey] as [$label, $aliases]) {
            $found = '';
            foreach ($aliases as [$alias, $lowAlias]) {
                if (isset($parsed[$alias])) {
                    $t = trim((string) $parsed[$alias]);
                    if ($t !== '' && $t !== '#N/A' && $t !== '#REF!') {
                        $found = $t;
                        break;
                    }
                }
                if (isset($lowerParsed[$lowAlias])) {
                    $found = $lowerParsed[$lowAlias];
                    break;
                }
            }
            $out[$label] = $found;
        }

        return $out;
    }

    private function applyUnifiedSearch($query, string $q, array $targetAliases, bool $exact): void
    {
        if ($q === '') {
            return;
        }

        if (!empty($targetAliases)) {
            $like = '%' . $this->escapeLike($q) . '%';
            $query->where(function ($sub) use ($targetAliases, $q, $exact, $like) {
                foreach ($targetAliases as $h) {
                    $path = $this->colPath($h);
                    if ($exact) {
                        $sub->orWhereRaw($this->textExpr() . ' = ?', [$path, $q]);
                    } else {
                        $sub->orWhereRaw($this->textExpr() . ' LIKE ?', [$path, $like]);
                    }
                }
            });

            return;
        }

        $jsonLikes = $this->jsonValueLikes($q, $exact);

        if (!$this->hasSearchText()) {
            $query->where(function ($sub) use ($jsonLikes) {
                foreach ($jsonLikes as $p) {
                    $sub->orWhere('data', 'like', $p);
                }
            });

            return;
        }

        $ql = mb_strtolower($q);
        $stLike = $exact
            ? '% | ' . $this->escapeLike($ql) . ' | %'
            : '%' . $this->escapeLike($ql) . '%';

        $query->where(function ($sub) use ($stLike, $jsonLikes) {
            $sub->where('search_text', 'like', $stLike)
                ->orWhere(function ($old) use ($jsonLikes) {
                    $old->whereNull('search_text')->where(function ($w) use ($jsonLikes) {
                        foreach ($jsonLikes as $p) {
                            $w->orWhere('data', 'like', $p);
                        }
                    });
                });
        });
    }

    private function jsonValueLikes(string $q, bool $exact): array
    {
        $esc = $this->escapeLike(trim((string) json_encode($q, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), '"'));

        if (!$exact) {
            return ['%' . $esc . '%'];
        }

        return ['%":"' . $esc . '"%', '%":' . $esc . ',%', '%":' . $esc . '}%'];
    }

    private function hasSearchText(): bool
    {
        static $has = null;
        if ($has === null) {
            $has = Schema::hasColumn('ptt_rows', 'search_text');
        }

        return $has;
    }

    private function buildSearchText(array $assoc): string
    {
        $parts = [];
        foreach ($assoc as $v) {
            $v = trim((string) $v);
            if ($v !== '') {
                $parts[] = $v;
            }
        }

        return ' | ' . mb_strtolower(implode(' | ', $parts)) . ' | ';
    }

    /* =========================================================================
     * HELPERS PRIVÉS (FILTRAGE COMPATIBLE SANS JSON_EXTRACT / JSON_UNQUOTE)
     * ========================================================================= */

    private function cleanFltParams(array $flt, array $headers): array
    {
        $out = [];
        foreach ($flt as $c => $val) {
            if (is_string($c) && is_string($val) && in_array($c, $headers, true)) {
                $val = trim($val);
                if ($val !== '') {
                    $out[$c] = $val;
                }
            }
        }
        return $out;
    }

    private function cleanSelParams(array $sel, array $headers): array
    {
        $out = [];
        foreach ($sel as $c => $vals) {
            if (is_string($c) && is_array($vals) && !empty($vals) && in_array($c, $headers, true)) {
                $cleanVals = array_values(array_unique(array_filter(
                    $vals,
                    fn ($v) => is_string($v)
                )));
                if (!empty($cleanVals)) {
                    $out[$c] = $cleanVals;
                }
            }
        }
        return $out;
    }

    private function isAsciiSafeForLike(string $value): bool
    {
        return $value !== '' && (bool) preg_match('/^[a-zA-Z0-9 \-_.:\+@]+$/', $value);
    }

    private function valueToString($value): string
    {
        if ($value === null) {
            return '';
        }
        if (is_array($value) || is_object($value)) {
            return trim((string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
        }
        return trim((string) $value);
    }

    private function applyPreFilterLikes($query, string $q, array $flt, array $sel): void
    {
        if ($this->isAsciiSafeForLike($q)) {
            $query->whereRaw('LOWER(CAST(data AS CHAR)) LIKE ?', ['%' . $this->escapeLike(mb_strtolower($q)) . '%']);
        }

        foreach ($flt as $val) {
            if ($this->isAsciiSafeForLike($val)) {
                $query->whereRaw('LOWER(CAST(data AS CHAR)) LIKE ?', ['%' . $this->escapeLike(mb_strtolower($val)) . '%']);
            }
        }

        foreach ($sel as $vals) {
            if (in_array('__EMPTY__', $vals, true) || count($vals) > 30) {
                continue;
            }
            $trimmed = [];
            $allSafe = true;
            foreach ($vals as $rv) {
                $rv = trim($rv);
                if (!$this->isAsciiSafeForLike($rv)) {
                    $allSafe = false;
                    break;
                }
                $trimmed[] = $rv;
            }
            if (!$allSafe || empty($trimmed)) {
                continue;
            }
            $query->where(function ($sub) use ($trimmed) {
                foreach ($trimmed as $rv) {
                    $sub->orWhereRaw('LOWER(CAST(data AS CHAR)) LIKE ?', ['%' . $this->escapeLike(mb_strtolower($rv)) . '%']);
                }
            });
        }
    }

    private function rowMatchesFilters(array $parsed, array $headers, string $q, string $col, bool $exact, array $flt, array $sel): bool
    {
        if ($q !== '') {
            $ql = mb_strtolower($q);
            $matchedQ = false;

            if ($col !== '') {
                $cellVal = mb_strtolower($this->valueToString($parsed[$col] ?? ''));
                $matchedQ = $exact ? ($cellVal === $ql) : (mb_strpos($cellVal, $ql) !== false);
            } else {
                $keysToCheck = !empty($headers) ? $headers : array_keys($parsed);
                foreach ($keysToCheck as $h) {
                    $cellVal = mb_strtolower($this->valueToString($parsed[$h] ?? ''));
                    if ($exact ? ($cellVal === $ql) : (mb_strpos($cellVal, $ql) !== false)) {
                        $matchedQ = true;
                        break;
                    }
                }
            }

            if (!$matchedQ) {
                return false;
            }
        }

        foreach ($flt as $c => $val) {
            $cellVal = $this->valueToString($parsed[$c] ?? '');
            if (mb_stripos($cellVal, $val) === false) {
                return false;
            }
        }

        foreach ($sel as $c => $vals) {
            $cellVal = $this->valueToString($parsed[$c] ?? '');
            $matchedSel = false;

            if ($cellVal === '' && in_array('__EMPTY__', $vals, true)) {
                $matchedSel = true;
            } else {
                $cellLow = mb_strtolower($cellVal);
                foreach ($vals as $rv) {
                    if ($rv !== '__EMPTY__' && $cellLow === mb_strtolower(trim($rv))) {
                        $matchedSel = true;
                        break;
                    }
                }
            }

            if (!$matchedSel) {
                return false;
            }
        }

        return true;
    }

    private function colPath(string $column): string
    {
        $escaped = str_replace(['\\', '"'], ['\\\\', '\\"'], $column);
        return '$."' . $escaped . '"';
    }

    private function textExpr(): string
    {
        return 'JSON_UNQUOTE(JSON_EXTRACT(data, ?))';
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }

    private function batchFk(): string
    {
        static $fk = null;
        if ($fk === null) {
            $fk = Schema::hasColumn('ptt_rows', 'ptt_batch_id') ? 'ptt_batch_id' : 'batch_id';
        }
        return $fk;
    }

    private function formatMoisLabel(string $mois): string
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $mois, $m)) {
            return $mois;
        }
        $monthName = self::MONTHS_FR[$m[2]] ?? $m[2];
        return $monthName . ' ' . $m[1];
    }

    private function decodeHeaders($raw): array
    {
        if (is_array($raw)) {
            return array_values(array_filter($raw, fn ($h) => is_string($h) && $h !== ''));
        }
        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        return array_values(array_filter($decoded, fn ($h) => is_string($h) && $h !== ''));
    }

    private function collectYearHeaders(int $year): array
    {
        $rawHeaders = DB::table('ptt_batches')
            ->where('mois', 'like', $year . '-%')
            ->orderByDesc('id')
            ->pluck('headers');

        $seen = [];
        foreach ($rawHeaders as $raw) {
            foreach ($this->decodeHeaders($raw) as $h) {
                $seen[$h] = true;
            }
        }
        return array_keys($seen);
    }

    private function canEdit(Request $request): bool
    {
        $user = $request->user();
        if (!$user) {
            return true;
        }
        if (method_exists($user, 'canEditPtt')) {
            return (bool) $user->canEditPtt();
        }
        if (isset($user->role) && in_array(strtolower((string) $user->role), ['viewer', 'lecteur'], true)) {
            return false;
        }
        return true;
    }

    private function resolveMontantColumn(array $headers, string $requested): ?string
    {
        if ($requested !== '') {
            foreach ($headers as $h) {
                if (mb_strtolower($h) === mb_strtolower($requested)) {
                    return $h;
                }
            }
        }

        $candidates = [
            'mt sst',
            'mt_sst',
            'montant',
            'montant (€)',
            'montant ht',
            'montant ttc',
            'total',
            'net',
            'prix',
            'ca',
        ];

        foreach ($candidates as $cand) {
            foreach ($headers as $h) {
                if (mb_strtolower(trim($h)) === $cand) {
                    return $h;
                }
            }
        }

        foreach ($headers as $h) {
            $low = mb_strtolower($h);
            if (str_contains($low, 'montant') || str_contains($low, 'mt ')) {
                return $h;
            }
        }

        return $headers[0] ?? null;
    }

    private function parseAmount($value): float
    {
        if (is_int($value) || is_float($value)) {
            return round((float) $value, 2);
        }

        $str = trim((string) $value);
        if ($str === '') {
            return 0.0;
        }

        $str = str_replace(["\xC2\xA0", "\xE2\x80\xAF", ' ', '€', '$'], '', $str);
        $str = preg_replace('/[^0-9,.\-]/', '', $str) ?? '';

        if ($str === '' || $str === '-' || $str === '.' || $str === ',') {
            return 0.0;
        }

        $lastComma = strrpos($str, ',');
        $lastDot = strrpos($str, '.');

        if ($lastComma !== false && $lastDot !== false) {
            if ($lastComma > $lastDot) {
                $str = str_replace('.', '', $str);
                $str = str_replace(',', '.', $str);
            } else {
                $str = str_replace(',', '', $str);
            }
        } elseif ($lastComma !== false) {
            $str = str_replace(',', '.', $str);
        }

        return is_numeric($str) ? round((float) $str, 2) : 0.0;
    }

    /**
     * Ouvre un flux de lignes sans charger tout le fichier en mémoire.
     * Retourne [en-têtes normalisés, générateur de lignes associatives].
     */
    private function openImportStream(string $path, string $ext): array
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException('Le fichier temporaire est introuvable ou illisible.');
        }

        if (in_array($ext, ['csv', 'txt'], true)) {
            return $this->openCsvStream($path);
        }

        if ($ext === 'xlsx') {
            return $this->openXlsxStream($path);
        }

        if ($ext === 'xls') {
            return $this->openLegacyXlsStream($path);
        }

        throw new RuntimeException('Format non pris en charge. Utilisez CSV, TXT, XLSX ou XLS.');
    }

    /** Lecture CSV/TXT avec fgetcsv : une seule ligne est gardée en mémoire. */
    private function openCsvStream(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Impossible d’ouvrir le fichier CSV/TXT.');
        }

        $sampleLines = [];
        for ($i = 0; $i < 8 && !feof($handle); $i++) {
            $line = fgets($handle);
            if ($line === false) {
                break;
            }
            $sampleLines[] = $line;
        }
        rewind($handle);

        $sample = implode('', $sampleLines);
        $delimiters = [';', ',', "\t", '|'];
        $delimiter = ';';
        $bestCount = -1;
        foreach ($delimiters as $candidate) {
            $count = substr_count($sample, $candidate);
            if ($count > $bestCount) {
                $bestCount = $count;
                $delimiter = $candidate;
            }
        }

        $rawHeaders = null;
        while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            $row = $this->normalizeCsvValues($row);
            if ($this->countNonEmptyCells($row) >= 2) {
                $rawHeaders = $row;
                break;
            }
        }

        if ($rawHeaders === null) {
            fclose($handle);
            return [[], (static function () { if (false) yield []; })()];
        }

        $headers = $this->normalizeImportHeaders($rawHeaders);
        $rows = (function () use ($handle, $delimiter, $headers) {
            try {
                while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
                    $row = $this->normalizeCsvValues($row);
                    $assoc = [];
                    $hasValue = false;
                    foreach ($headers as $i => $name) {
                        $value = isset($row[$i]) ? $this->stringifyImportValue($row[$i]) : '';
                        if ($value !== '') {
                            $hasValue = true;
                        }
                        $assoc[$name] = $value;
                    }
                    if ($hasValue) {
                        yield $assoc;
                    }
                }
            } finally {
                if (is_resource($handle)) {
                    fclose($handle);
                }
            }
        })();

        return [$headers, $rows];
    }

    /** Lecture XLSX via OpenSpout (streaming) avec repli sur le lecteur XML local. */
    private function openXlsxStream(string $path): array
    {
        if (class_exists(\OpenSpout\Reader\XLSX\Reader::class)) {
            $reader = new \OpenSpout\Reader\XLSX\Reader();
            $reader->open($path);
            $sheetIterator = $reader->getSheetIterator();
            $sheetIterator->rewind();
            if (!$sheetIterator->valid()) {
                $reader->close();
                return [[], (static function () { if (false) yield []; })()];
            }
            $sheet = $sheetIterator->current();
            $rowIterator = $sheet->getRowIterator();
            $rowIterator->rewind();
            $rawHeaders = null;
            while ($rowIterator->valid()) {
                $candidate = $this->rowValues($rowIterator->current());
                $rowIterator->next();
                if ($this->countNonEmptyCells($candidate) >= 2) {
                    $rawHeaders = $candidate;
                    break;
                }
            }

            if ($rawHeaders === null) {
                $reader->close();
                return [[], (static function () { if (false) yield []; })()];
            }

            $headers = $this->normalizeImportHeaders($rawHeaders);
            $rows = (function () use ($reader, $rowIterator, $headers) {
                try {
                    while ($rowIterator->valid()) {
                        $row = $this->rowValues($rowIterator->current());
                        $rowIterator->next();
                        $assoc = [];
                        $hasValue = false;
                        foreach ($headers as $i => $name) {
                            $value = isset($row[$i]) ? $this->stringifyImportValue($row[$i]) : '';
                            if ($value !== '') {
                                $hasValue = true;
                            }
                            $assoc[$name] = $value;
                        }
                        if ($hasValue) {
                            yield $assoc;
                        }
                    }
                } finally {
                    $reader->close();
                }
            })();

            return [$headers, $rows];
        }

        if (class_exists(\App\Support\XlsxStreamReader::class)) {
            [$rawHeaders, $rawRows] = \App\Support\XlsxStreamReader::open($path);
            $headers = $this->normalizeImportHeaders($rawHeaders);
            $rows = (function () use ($rawRows, $headers) {
                foreach ($rawRows as $row) {
                    $assoc = [];
                    $hasValue = false;
                    foreach ($headers as $i => $name) {
                        $value = isset($row[$i]) ? $this->stringifyImportValue($row[$i]) : '';
                        if ($value !== '') {
                            $hasValue = true;
                        }
                        $assoc[$name] = $value;
                    }
                    if ($hasValue) {
                        yield $assoc;
                    }
                }
            })();
            return [$headers, $rows];
        }

        throw new RuntimeException('OpenSpout ou App\\Support\\XlsxStreamReader est requis pour importer les fichiers XLSX volumineux.');
    }

    /** Lecture XLS historique par blocs via le ReadFilter de PhpSpreadsheet. */
    private function openLegacyXlsStream(string $path): array
    {
        if (!class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            throw new RuntimeException('PhpSpreadsheet est requis pour lire les fichiers XLS.');
        }

        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
        // Garder les formats de date comme dans l'ancien import ; le ReadFilter borne la mémoire.
        $reader->setReadDataOnly(false);
        $chunkSize = 1000;
        $filter = new class implements \PhpOffice\PhpSpreadsheet\Reader\IReadFilter {
            public int $startRow = 1;
            public int $endRow = 1;
            public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
            {
                return $row >= $this->startRow && $row <= $this->endRow;
            }
        };
        $reader->setReadFilter($filter);

        $sheetInfo = $reader->listWorksheetInfo($path);
        if (empty($sheetInfo)) {
            throw new RuntimeException('Le classeur XLS ne contient aucune feuille lisible.');
        }

        // On lit d’abord le premier bloc pour identifier la feuille active, comme l’ancien import.
        $filter->startRow = 1;
        $filter->endRow = $chunkSize;
        $book = $reader->load($path);
        $sheet = $book->getActiveSheet();
        $sheetTitle = $sheet->getTitle();
        $info = null;
        foreach ($sheetInfo as $candidate) {
            if (($candidate['worksheetName'] ?? null) === $sheetTitle) {
                $info = $candidate;
                break;
            }
        }
        if ($info === null) {
            $info = $sheetInfo[0];
        }

        $totalRows = max(1, (int) ($info['totalRows'] ?? $chunkSize));
        $totalCols = max(1, (int) ($info['totalColumns'] ?? 1));
        $highestColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);
        $headers = [];
        $headerRow = null;

        // Recherche de l'en-tête par blocs ; il peut être précédé de lignes de titre.
        for ($scanStart = 1; $scanStart <= $totalRows; $scanStart += $chunkSize) {
            $scanEnd = min($totalRows, $scanStart + $chunkSize - 1);
            if ($scanStart > 1) {
                $book->disconnectWorksheets();
                unset($book, $sheet);
                $filter->startRow = $scanStart;
                $filter->endRow = $scanEnd;
                $book = $reader->load($path);
                $sheet = $book->getActiveSheet();
            }
            $filter->startRow = $scanStart;
            $filter->endRow = $scanEnd;
            $grid = $sheet->rangeToArray('A' . $scanStart . ':' . $highestColumn . $scanEnd, null, true, true, false);
            foreach ($grid as $i => $row) {
                if ($this->countNonEmptyCells($row) >= 2) {
                    $headers = $this->normalizeImportHeaders($row);
                    $headerRow = $scanStart + $i;
                    break 2;
                }
            }
            unset($grid);
        }
        $book->disconnectWorksheets();
        unset($book, $sheet, $grid);
        gc_collect_cycles();

        if ($headerRow === null) {
            return [[], (static function () { if (false) yield []; })()];
        }

        $reader->setLoadSheetsOnly($sheetTitle);
        $rows = (function () use ($reader, $filter, $path, $chunkSize, $totalRows, $totalCols, $highestColumn, $headerRow, $headers) {
            for ($startRow = $headerRow + 1; $startRow <= $totalRows; $startRow += $chunkSize) {
                $endRow = min($totalRows, $startRow + $chunkSize - 1);
                $filter->startRow = $startRow;
                $filter->endRow = $endRow;
                $book = $reader->load($path);
                $sheet = $book->getActiveSheet();
                $grid = $sheet->rangeToArray('A' . $startRow . ':' . $highestColumn . $endRow, null, true, true, false);

                foreach ($grid as $row) {
                    $assoc = [];
                    $hasValue = false;
                    foreach ($headers as $i => $name) {
                        $value = isset($row[$i]) ? $this->stringifyImportValue($row[$i]) : '';
                        if ($value !== '') {
                            $hasValue = true;
                        }
                        $assoc[$name] = $value;
                    }
                    if ($hasValue) {
                        yield $assoc;
                    }
                }

                $book->disconnectWorksheets();
                unset($book, $sheet, $grid);
                gc_collect_cycles();
            }
        })();

        return [$headers, $rows];
    }

    /**
     * Valeurs d'une ligne OpenSpout. Pour une cellule « formule », on prend le résultat calculé
     * (jamais le texte « =... ») : même effet que « Collage spécial → Valeurs » (Ctrl+Maj+V) dans Excel.
     */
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

    private function normalizeImportHeaders(array $rawHeaders): array
    {
        $headers = [];
        $used = [];
        foreach ($rawHeaders as $index => $value) {
            $name = trim((string) $value);
            if ($name === '') {
                $name = 'COL_' . ($index + 1);
            }
            $base = $name;
            $suffix = 2;
            while (isset($used[$name])) {
                $name = $base . '_' . $suffix;
                $suffix++;
            }
            $used[$name] = true;
            $headers[] = $name;
        }
        return $headers;
    }

    private function normalizeCsvValues(array $row): array
    {
        foreach ($row as $i => $value) {
            $value = (string) ($value ?? '');
            if ($i === 0) {
                $value = preg_replace('/^\xEF\xBB\xBF/', '', $value) ?? $value;
            }
            if ($value !== '' && !mb_check_encoding($value, 'UTF-8')) {
                $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252,ISO-8859-1');
            }
            $row[$i] = $value;
        }
        return $row;
    }

    private function stringifyImportValue($value): string
    {
        if ($value === null) {
            return '';
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('d/m/Y H:i:s');
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_scalar($value) || $value instanceof \Stringable) {
            $s = trim((string) $value);
            // Erreurs de formules Excel (#N/A, #REF!, ...) : on ne garde pas le message d'erreur
            if ($s !== '' && $s[0] === '#'
                && preg_match('/^#(N\/A|REF!|VALUE!|DIV\/0!|NAME\?|NULL!|NUM!|SPILL!|CALC!|VALEUR!|NOM\?|NUL!|NOMBRE!)$/i', $s)) {
                return '';
            }
            // Texte forcé façon CSV Excel : ="000123"  ->  000123
            if ($s !== '' && $s[0] === '=' && preg_match('/^="(.*)"$/s', $s, $m)) {
                return trim(str_replace('""', '"', $m[1]));
            }

            return $s;
        }
        return '';
    }

    private function countNonEmptyCells(array $row): int
    {
        $count = 0;
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                $count++;
            }
        }
        return $count;
    }

    private function excelColToIndex(string $letters): int
    {
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $index - 1);
    }
}