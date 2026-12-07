<?php

namespace App\Http\Controllers;

use App\Models\ExportBatch;
use App\Models\SuiviMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuiviController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA', 'B2B SAV', 'B2B RACC'];
    private const B2B_TYPES = ['B2B SAV', 'B2B RACC'];
    private const SOCIETES = ['kyntus', 'tesseo'];
    private const OUINON = ['OUI', 'NON', 'ND', 'EN ATTENTE'];

    private const MOIS_NOMS = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];

    private function typesFor(string $societe): array
    {
        return $societe === 'tesseo'
            ? array_values(array_diff(self::TYPES, ['B2B SAV']))
            : self::TYPES;
    }

    private function societeDbValues(string $societe): array
    {
        return $societe === 'tesseo'
            ? ['tesseo', 'tisseo']
            : ['kyntus'];
    }

    private function requireUser()
    {
        $u = auth()->user();

        abort_unless(
            $u && $u->is_active && in_array($u->role, ['admin', 'viewer', 'user'], true),
            403,
            'Accès non autorisé.'
        );

        return $u;
    }

    private function defaultSociete($u): string
    {
        if ((($u->role ?? '') === 'admin') or ($u->can_kyntus ?? false)) {
            return 'kyntus';
        }

        if ($u->can_tesseo ?? false) {
            return 'tesseo';
        }

        abort(403, 'Aucune société autorisée pour votre compte.');
    }

    private function checkSociete(string $societe): string
    {
        $societe = strtolower(trim($societe));
        if ($societe === 'tisseo') {
            $societe = 'tesseo';
        }

        abort_unless(
            in_array($societe, self::SOCIETES, true),
            404,
            'Société invalide.'
        );

        $u = auth()->user();

        if ($u && $u->role !== 'admin') {
            $ok = $societe === 'kyntus'
                ? (bool) $u->can_kyntus
                : (bool) $u->can_tesseo;

            abort_unless($ok, 403, 'Vous n’avez pas accès à cette société.');
        }

        return $societe;
    }

    private function cleanNumericString($value): string
    {
        return str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf", '€'], '', trim((string) $value));
    }

    private function isNumericValue($value): bool
    {
        if (($value === null) or (trim((string) $value) === '')) {
            return false;
        }

        $normalized = str_replace(',', '.', $this->cleanNumericString($value));

        return is_numeric($normalized);
    }

    private function toFloat($value): float
    {
        if (!$this->isNumericValue($value)) {
            return 0.0;
        }

        return (float) str_replace(',', '.', $this->cleanNumericString($value));
    }

    private function normalizeCellInput($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return null;
        }

        if ($this->isNumericValue($trimmed)) {
            return (string) round($this->toFloat($trimmed), 2);
        }

        return $trimmed;
    }

    private function isRowClos(?SuiviMensuel $row): bool
    {
        if (!$row) {
            return false;
        }

        $mf = $row->montant_facture;
        $dv = $row->delta_vf;

        return ($mf !== null && $dv !== null)
            or (strcasecmp(trim((string) $mf), 'clos') === 0)
            or (strcasecmp(trim((string) $dv), 'clos') === 0);
    }

    /**
     * Calcule le Delta exact depuis ExportBatch :
     * Delta = ((total - materiel) * (cq / 100) + materiel) - mt_facture
     */
    private function computeDeltaValue(float $total, float $materiel, $cq, $mtFacture, string $type): float
    {
        $hasCq = ($type !== 'PRESTA') && ($cq !== null) && ($cq !== '');
        $mtApresCq = $hasCq
            ? ((($total - $materiel) * ((float) $cq / 100.0)) + $materiel)
            : $total;

        return round($mtApresCq - (float) $mtFacture, 2);
    }

    /**
     * Récupère par mois le Delta enregistré dans la carte "Contrôle qualité & Delta".
     */
    private function computeFaeFromExports(string $societe, string $type, int $annee): array
    {
        $fae = array_fill_keys(range(1, 12), null);
        $found = [];

        if (!in_array($type, ['RACC', 'SAV', 'PRESTA'], true)) {
            return $fae;
        }

        $batches = ExportBatch::query()
            ->whereIn(DB::raw('LOWER(TRIM(societe))'), $this->societeDbValues($societe))
            ->whereRaw('UPPER(TRIM(type)) = ?', [$type])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get([
                'id',
                'type',
                'total',
                'materiel',
                'cq',
                'mt_facture',
                'period_totals',
                'created_at',
            ]);

        $moisFr = [
            'janvier' => 1, 'janv' => 1, 'jan' => 1,
            'fevrier' => 2, 'février' => 2, 'fevr' => 2, 'févr' => 2, 'fev' => 2, 'fév' => 2,
            'mars' => 3, 'mar' => 3,
            'avril' => 4, 'avr' => 4,
            'mai' => 5,
            'juin' => 6,
            'juillet' => 7, 'juil' => 7,
            'aout' => 8, 'août' => 8,
            'septembre' => 9, 'sept' => 9, 'sep' => 9,
            'octobre' => 10, 'oct' => 10,
            'novembre' => 11, 'nov' => 11,
            'decembre' => 12, 'décembre' => 12, 'dec' => 12, 'déc' => 12,
        ];

        foreach ($batches as $batch) {
            $batchYear = $batch->created_at ? (int) $batch->created_at->format('Y') : (int) date('Y');
            $batchMonth = $batch->created_at ? (int) $batch->created_at->format('n') : (int) date('n');

            $pt = is_array($batch->period_totals)
                ? $batch->period_totals
                : json_decode((string) $batch->period_totals, true);

            if (is_array($pt) && !empty($pt)) {
                foreach ($pt as $k => $v) {
                    if (!is_array($v)) {
                        continue;
                    }

                    $kStr = trim((string) $k);
                    if (preg_match('/^Y-(20\d{2})$/', $kStr)) {
                        continue;
                    }

                    $mtFac = $v['mt_facture'] ?? null;
                    if (($mtFac === null) or ($mtFac === '')) {
                        continue;
                    }

                    $yr = $batchYear;
                    $mo = null;

                    if (preg_match('/(20\d{2})[-_\/\s]*M?[-_]?(\d{1,2})\b/i', $kStr, $m)) {
                        $yr = (int) $m[1];
                        $mo = (int) $m[2];
                    } elseif (preg_match('/\b(\d{1,2})[-_\/\s]+(20\d{2})\b/', $kStr, $m)) {
                        $mo = (int) $m[1];
                        $yr = (int) $m[2];
                    } elseif (preg_match('/M[-_\s]?(\d{1,2})\b/i', $kStr, $m)) {
                        $mo = (int) $m[1];
                    } else {
                        $low = mb_strtolower($kStr);
                        if (preg_match('/(20\d{2})/', $low, $ym)) {
                            $yr = (int) $ym[1];
                        }
                        foreach ($moisFr as $nom => $numM) {
                            if (mb_strpos($low, $nom) !== false) {
                                $mo = $numM;
                                break;
                            }
                        }
                    }

                    if ($yr === $annee && $mo !== null && $mo >= 1 && $mo <= 12 && !isset($found[$mo])) {
                        $fae[$mo] = $this->computeDeltaValue(
                            (float) ($v['total'] ?? 0),
                            (float) ($v['materiel'] ?? 0),
                            $v['cq'] ?? null,
                            $mtFac,
                            $type
                        );
                        $found[$mo] = true;
                    }
                }
            } else {
                $mtFac = $batch->mt_facture;
                if (($mtFac !== null) && ($mtFac !== '') && ($batchYear === $annee) && !isset($found[$batchMonth])) {
                    $fae[$batchMonth] = $this->computeDeltaValue(
                        (float) ($batch->total ?? 0),
                        (float) ($batch->materiel ?? 0),
                        $batch->cq,
                        $mtFac,
                        $type
                    );
                    $found[$batchMonth] = true;
                }
            }
        }

        return $fae;
    }

    /**
     * Condition 1 : conserve le Delta dans FAE tant que la ligne est "En cours".
     * Condition 2 : passe FAE à 0.0 dès que Montant facturé ET DELTA VF sont remplis (État = Clos).
     */
    private function computeFaeByMonth(string $societe, string $type, int $annee, ?Collection $rowsByMonth): array
    {
        $faeByMonth = $this->computeFaeFromExports($societe, $type, $annee);

        foreach (range(1, 12) as $m) {
            /** @var SuiviMensuel|null $r */
            $r = $rowsByMonth ? $rowsByMonth->get($m) : null;

            if ($this->isRowClos($r)) {
                $faeByMonth[$m] = 0.0;
            }
        }

        return $faeByMonth;
    }

    /**
     * Affichage principal du suivi mensuel.
     */
    public function index(Request $request)
    {
        $u = $this->requireUser();

        $requestedSoc = (string) $request->query('societe', '');
        $societe = $requestedSoc !== ''
            ? $this->checkSociete($requestedSoc)
            : $this->defaultSociete($u);

        $types = $this->typesFor($societe);
        $b2bTypes = array_values(array_intersect($types, self::B2B_TYPES));

        $activeType = strtoupper(trim((string) $request->query('type', $types[0] ?? 'RACC')));
        if (!in_array($activeType, $types, true)) {
            $activeType = $types[0] ?? 'RACC';
        }

        $isB2b = in_array($activeType, $b2bTypes, true);

        $currentYear = (int) date('Y');
        $dbYears = SuiviMensuel::whereIn(DB::raw('LOWER(TRIM(societe))'), $this->societeDbValues($societe))
            ->distinct()
            ->pluck('annee')
            ->map(fn ($y) => (int) $y)
            ->all();

        $years = array_values(array_unique(array_merge(
            range($currentYear - 2, $currentYear + 2),
            $dbYears
        )));
        sort($years);

        $annee = (int) $request->query('annee', $currentYear);
        if (($annee < 2000) or ($annee > 2100)) {
            $annee = $currentYear;
        }
        if (!in_array($annee, $years, true)) {
            $years[] = $annee;
            sort($years);
        }

        $saved = SuiviMensuel::whereIn(DB::raw('LOWER(TRIM(societe))'), $this->societeDbValues($societe))
            ->where('annee', $annee)
            ->whereIn(DB::raw('UPPER(TRIM(type))'), $types)
            ->get()
            ->groupBy(fn ($item) => strtoupper(trim((string) $item->type)))
            ->map(fn (Collection $items) => $items->keyBy('mois'));

        $faeByMonth = $isB2b
            ? []
            : $this->computeFaeByMonth($societe, $activeType, $annee, $saved->get($activeType));

        $canEdit = (($u->role ?? '') === 'admin');

        return view('suivi', [
            'societe'    => $societe,
            'annee'      => $annee,
            'years'      => $years,
            'types'      => $types,
            'b2bTypes'   => $b2bTypes,
            'activeType' => $activeType,
            'isB2b'      => $isB2b,
            'saved'      => $saved,
            'faeByMonth' => $faeByMonth,
            'canEdit'    => $canEdit,
            'ouinon'     => self::OUINON,
        ]);
    }

    /**
     * Enregistrement des 12 mois pour une société, un type et une année.
     */
    public function save(Request $request)
    {
        $u = $this->requireUser();
        abort_unless(($u->role ?? '') === 'admin', 403, 'Seul l’administrateur peut modifier le suivi.');

        $societe = $this->checkSociete((string) $request->input('societe', ''));
        $allowedTypes = $this->typesFor($societe);

        $validated = $request->validate([
            'type'  => ['required', 'string'],
            'annee' => ['required', 'integer', 'min:2000', 'max:2100'],
            'rows'  => ['nullable', 'array'],
        ]);

        $type = strtoupper(trim((string) $validated['type']));
        abort_unless(in_array($type, $allowedTypes, true), 422, 'Type de suivi invalide.');

        $annee = (int) $validated['annee'];
        $rows = $validated['rows'] ?? [];
        $isB2b = in_array($type, self::B2B_TYPES, true);
        $hasFaeColumn = Schema::hasColumn('suivi_mensuels', 'fae');
        $exportFae = (!$isB2b && $hasFaeColumn)
            ? $this->computeFaeFromExports($societe, $type, $annee)
            : [];

        $cleanText = static function ($v): ?string {
            if ($v === null) {
                return null;
            }
            $s = trim((string) $v);

            return $s === '' ? null : $s;
        };

        DB::transaction(function () use ($societe, $type, $annee, $rows, $isB2b, $hasFaeColumn, $exportFae, $cleanText) {
            foreach (range(1, 12) as $mois) {
                $r = is_array($rows[$mois] ?? null) ? $rows[$mois] : [];

                $payload = [
                    'mt_attachement'  => $this->normalizeCellInput($r['mt_attachement'] ?? null),
                    'montant_facture' => $this->normalizeCellInput($r['montant_facture'] ?? null),
                ];

                if ($isB2b) {
                    $payload['delta_lie']             = $this->normalizeCellInput($r['delta_lie'] ?? null);
                    $payload['delta_wsf']             = $this->normalizeCellInput($r['delta_wsf'] ?? null);
                    $payload['mt_delta_facture']      = $cleanText($r['mt_delta_facture'] ?? null);
                    $payload['ref_facture_delta']     = $cleanText($r['ref_facture_delta'] ?? null);
                    $payload['mt_delta_wsf_facture']  = $cleanText($r['mt_delta_wsf_facture'] ?? null);
                    $payload['ref_facture_delta_wsf'] = $cleanText($r['ref_facture_delta_wsf'] ?? null);
                    $payload['numero_commande']       = $cleanText($r['numero_commande'] ?? null);
                    $payload['numero_commande_wsf']   = $cleanText($r['numero_commande_wsf'] ?? null);

                    $payload['delta_vf']       = null;
                    $payload['cq']             = null;
                    $payload['pct_validation'] = null;
                    $payload['mt90_compta']    = null;
                    $payload['ref_facture_90'] = null;

                    if ($hasFaeColumn) {
                        $payload['fae'] = null;
                    }
                } else {
                    $payload['delta_vf']          = $this->normalizeCellInput($r['delta_vf'] ?? null);
                    $payload['cq']                = $cleanText($r['cq'] ?? null);
                    $payload['pct_validation']    = $cleanText($r['pct_validation'] ?? null);
                    $payload['mt90_compta']       = $cleanText($r['mt90_compta'] ?? null);
                    $payload['ref_facture_90']    = $cleanText($r['ref_facture_90'] ?? null);
                    $payload['mt_delta_facture']  = $cleanText($r['mt_delta_facture'] ?? null);
                    $payload['ref_facture_delta'] = $cleanText($r['ref_facture_delta'] ?? null);
                    $payload['numero_commande']   = $cleanText($r['numero_commande'] ?? null);

                    $payload['delta_lie']             = null;
                    $payload['delta_wsf']             = null;
                    $payload['mt_delta_wsf_facture']  = null;
                    $payload['ref_facture_delta_wsf'] = null;
                    $payload['numero_commande_wsf']   = null;

                    if ($hasFaeColumn) {
                        $isClos = ($payload['montant_facture'] !== null && $payload['delta_vf'] !== null)
                            or (strcasecmp((string) $payload['montant_facture'], 'clos') === 0)
                            or (strcasecmp((string) $payload['delta_vf'], 'clos') === 0);

                        $payload['fae'] = $isClos ? 0.0 : ($exportFae[$mois] ?? null);
                    }
                }

                SuiviMensuel::updateOrCreate(
                    [
                        'societe' => $societe,
                        'type'    => $type,
                        'annee'   => $annee,
                        'mois'    => $mois,
                    ],
                    $payload
                );
            }
        });

        return redirect()
            ->route('suivi.index', [
                'societe' => $societe,
                'annee'   => $annee,
                'type'    => $type,
            ])
            ->with('success', "Suivi {$type} {$annee} enregistré avec succès.");
    }

    /**
     * Recherche globale sur toutes les années et tous les onglets d'une société.
     */
    public function search(Request $request)
    {
        $this->requireUser();

        $societe = $this->checkSociete((string) $request->query('societe', 'kyntus'));
        $allowedTypes = $this->typesFor($societe);
        $q = trim((string) $request->query('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json([
                'ok'      => false,
                'message' => 'Tapez au moins 2 caractères.',
                'count'   => 0,
                'results' => [],
            ]);
        }

        $qLower = mb_strtolower($q);
        $norm = static fn (string $s): string => str_replace(
            [' ', "\xc2\xa0", "\xe2\x80\xaf", '€', '.'],
            ['', '', '', '', ','],
            mb_strtolower($s)
        );
        $qNorm = $norm($q);

        $matchesQuery = static function (string $haystack) use ($qLower, $qNorm, $norm): bool {
            if ($haystack === '') {
                return false;
            }
            if (mb_strpos(mb_strtolower($haystack), $qLower) !== false) {
                return true;
            }
            if (mb_strlen($qNorm) >= 2 && mb_strpos($norm($haystack), $qNorm) !== false) {
                return true;
            }

            return false;
        };

        $formatMoney = fn ($v): string => $this->isNumericValue($v)
            ? number_format($this->toFloat($v), 2, ',', ' ')
            : (string) $v;

        $rows = SuiviMensuel::whereIn(DB::raw('LOWER(TRIM(societe))'), $this->societeDbValues($societe))
            ->whereIn(DB::raw('UPPER(TRIM(type))'), $allowedTypes)
            ->orderByDesc('annee')
            ->orderBy('type')
            ->orderBy('mois')
            ->get();

        $faeCache = [];
        $results = [];

        foreach ($rows as $r) {
            $type = strtoupper(trim((string) $r->type));
            $annee = (int) $r->annee;
            $mois = (int) $r->mois;
            $isB2b = in_array($type, self::B2B_TYPES, true);

            $candidates = $isB2b
                ? [
                    ['col' => 'mt_attachement',        'label' => 'MT Attachement',          'val' => $formatMoney($r->mt_attachement)],
                    ['col' => 'montant_facture',       'label' => 'Montant facturé',         'val' => $formatMoney($r->montant_facture)],
                    ['col' => 'delta_lie',             'label' => 'DELTA LIE',               'val' => $formatMoney($r->delta_lie)],
                    ['col' => 'delta_wsf',             'label' => 'DELTA WSF',               'val' => $formatMoney($r->delta_wsf)],
                    ['col' => 'mt_delta_facture',      'label' => 'MT DELTA facturé LIE ?',  'val' => (string) ($r->mt_delta_facture ?? '')],
                    ['col' => 'ref_facture_delta',     'label' => 'Réf. facture DELTA LIE',  'val' => (string) ($r->ref_facture_delta ?? '')],
                    ['col' => 'mt_delta_wsf_facture',  'label' => 'MT DELTA facturé WSF ?',  'val' => (string) ($r->mt_delta_wsf_facture ?? '')],
                    ['col' => 'ref_facture_delta_wsf', 'label' => 'Réf. facture DELTA WSF',  'val' => (string) ($r->ref_facture_delta_wsf ?? '')],
                    ['col' => 'numero_commande',       'label' => 'N° commande LIE',         'val' => (string) ($r->numero_commande ?? '')],
                    ['col' => 'numero_commande_wsf',   'label' => 'N° commande WSF',         'val' => (string) ($r->numero_commande_wsf ?? '')],
                ]
                : [
                    ['col' => 'mt_attachement',    'label' => 'MT Attachement',    'val' => $formatMoney($r->mt_attachement)],
                    ['col' => 'montant_facture',   'label' => 'Montant facturé',   'val' => $formatMoney($r->montant_facture)],
                    ['col' => 'delta_vf',          'label' => 'DELTA VF',          'val' => $formatMoney($r->delta_vf)],
                    ['col' => 'cq',                'label' => 'CQ',                'val' => (string) ($r->cq ?? '')],
                    ['col' => 'pct_validation',    'label' => '% validation',      'val' => (string) ($r->pct_validation ?? '')],
                    ['col' => 'mt90_compta',       'label' => 'MT 90 % compta',    'val' => (string) ($r->mt90_compta ?? '')],
                    ['col' => 'ref_facture_90',    'label' => 'Réf. facture 90 %', 'val' => (string) ($r->ref_facture_90 ?? '')],
                    ['col' => 'mt_delta_facture',  'label' => 'MT delta facturé',  'val' => (string) ($r->mt_delta_facture ?? '')],
                    ['col' => 'ref_facture_delta', 'label' => 'Réf. facture delta','val' => (string) ($r->ref_facture_delta ?? '')],
                    ['col' => 'numero_commande',   'label' => 'N° commande',       'val' => (string) ($r->numero_commande ?? '')],
                ];

            if ($isB2b && ($this->isNumericValue($r->delta_lie) or $this->isNumericValue($r->delta_wsf))) {
                $mv = round($this->toFloat($r->delta_lie) + $this->toFloat($r->delta_wsf), 2);
                $candidates[] = ['col' => '', 'label' => 'MT validé VF', 'val' => number_format($mv, 2, ',', ' ')];
            } elseif (!$isB2b && ($this->isNumericValue($r->montant_facture) or $this->isNumericValue($r->delta_vf))) {
                $mv = round($this->toFloat($r->montant_facture) + $this->toFloat($r->delta_vf), 2);
                $candidates[] = ['col' => '', 'label' => 'MT validé VF', 'val' => number_format($mv, 2, ',', ' ')];
            }

            if (!$isB2b) {
                $cacheKey = "{$societe}|{$type}|{$annee}";
                if (!isset($faeCache[$cacheKey])) {
                    $faeCache[$cacheKey] = $this->computeFaeFromExports($societe, $type, $annee);
                }
                $faeVal = $this->isRowClos($r) ? 0.0 : ($faeCache[$cacheKey][$mois] ?? null);
                if ($faeVal !== null) {
                    $candidates[] = ['col' => '', 'label' => 'FAE', 'val' => number_format($faeVal, 2, ',', ' ')];
                }
            }

            $matched = [];
            $firstCol = '';

            foreach ($candidates as $c) {
                if ($matchesQuery($c['val'])) {
                    $matched[] = [
                        'label' => $c['label'],
                        'value' => $c['val'],
                    ];
                    if ($firstCol === '' && $c['col'] !== '') {
                        $firstCol = $c['col'];
                    }
                }
            }

            if ($matched !== []) {
                $results[] = [
                    'type'    => $type,
                    'annee'   => $annee,
                    'mois'    => $mois,
                    'moisNom' => self::MOIS_NOMS[$mois] ?? (string) $mois,
                    'url'     => route('suivi.index', [
                        'societe' => $societe,
                        'annee'   => $annee,
                        'type'    => $type,
                        'hl'      => $mois,
                        'hq'      => $q,
                        'hc'      => $firstCol,
                    ]),
                    'matches' => $matched,
                ];

                if (count($results) >= 100) {
                    break;
                }
            }
        }

        return response()->json([
            'ok'      => true,
            'count'   => count($results),
            'results' => $results,
        ]);
    }
}