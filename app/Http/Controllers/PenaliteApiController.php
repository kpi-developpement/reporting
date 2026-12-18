<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * API JSON (lecture seule) des pénalités, pour intégration dans une autre application.
 * Authentification : middleware PenaliteApiKey.
 */
class PenaliteApiController extends Controller
{
    private function company(string $entreprise): string
    {
        $c = strtolower($entreprise);
        abort_unless(in_array($c, ['kyntus', 'tisseo'], true), 404, 'Entreprise inconnue (kyntus|tisseo).');
        return $c;
    }

    private function batch(string $company, string $mois)
    {
        abort_unless(preg_match('/^\d{4}-\d{2}$/', $mois) === 1, 404, 'Mois invalide (format AAAA-MM).');
        $b = DB::table('penalite_batches')->where('entreprise', $company)->where('mois', $mois)->first();
        abort_if(!$b, 404, 'Aucun import pour ce mois.');
        return $b;
    }

    /** GET /api/penalites/{entreprise}/months : mois disponibles avec total net. */
    public function months(string $entreprise): JsonResponse
    {
        $company = $this->company($entreprise);
        $out = [];
        foreach (DB::table('penalite_batches')->where('entreprise', $company)->orderByDesc('mois')->get() as $b) {
            $t = $this->totals((int) $b->id);
            $out[] = [
                'mois' => $b->mois,
                'fichier' => $b->original_filename,
                'total_net' => $t['net'],
                'total_brut' => $t['brut'],
                'importe_le' => $b->updated_at,
            ];
        }

        return response()->json(['entreprise' => $company, 'mois' => $out]);
    }

    /** GET /api/penalites/{entreprise}/{mois}/summary : totaux par feuille. */
    public function summary(string $entreprise, string $mois): JsonResponse
    {
        $company = $this->company($entreprise);
        $b = $this->batch($company, $mois);
        $t = $this->totals((int) $b->id);

        $sheets = [];
        foreach (PenaliteController::SHEETS as $key => $spec) {
            $sheets[] = ['cle' => $key, 'libelle' => $spec['label']] + $t['sheets'][$key];
        }

        return response()->json([
            'entreprise' => $company,
            'mois' => $b->mois,
            'fichier' => $b->original_filename,
            'total_net' => $t['net'],        // après contestation (Contestable => 0)
            'total_brut' => $t['brut'],
            'feuilles' => $sheets,
        ]);
    }

    /**
     * GET /api/penalites/{entreprise}/{mois}/{sheet}
     * Paramètres : page, per_page (≤ 5000), q (recherche), statut (valide|contestable|none), ref (ID RDV exact),
     *              updated_since (date ISO : seulement les lignes modifiées depuis).
     */
    public function rows(Request $request, string $entreprise, string $mois, string $sheet): JsonResponse
    {
        $company = $this->company($entreprise);
        $b = $this->batch($company, $mois);
        abort_unless(isset(PenaliteController::SHEETS[$sheet]), 404, 'Feuille inconnue (audits|check|malfacons|expertises|coupures).');
        $spec = PenaliteController::SHEETS[$sheet];

        $query = DB::table('penalite_rows')->where('batch_id', $b->id)->where('sheet', $sheet);

        if (($ref = trim((string) $request->query('ref', ''))) !== '') {
            $query->where('ref', $ref);
        }
        if (($q = trim((string) $request->query('q', ''))) !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
            $query->whereRaw("(CAST(data AS CHAR) LIKE ? OR COALESCE(commentaire, '') LIKE ?)", [$like, $like]);
        }
        $st = (string) $request->query('statut', '');
        if ($st === 'none') {
            $query->whereNull('statut');
        } elseif (in_array($st, ['valide', 'contestable'], true)) {
            $query->where('statut', $st);
        }
        if (($since = (string) $request->query('updated_since', '')) !== '') {
            try {
                $query->where('updated_at', '>=', \Illuminate\Support\Carbon::parse($since));
            } catch (\Throwable $e) {
                abort(422, 'updated_since invalide.');
            }
        }

        $perPage = max(1, min(5000, (int) $request->query('per_page', 1000)));
        $page = $query->orderBy('row_number')->paginate($perPage);

        $hasExport = Schema::hasColumn('penalite_rows', 'commentaire_export');
        $items = $page->getCollection()->map(function ($r) use ($spec, $hasExport) {
            $d = json_decode((string) $r->data, true) ?: [];
            $row = [
                'id' => (int) $r->id,
                'id_rdv' => $r->ref,
                'kyn' => $r->kyn ?? null,
                'donnees' => $d,
                'montant' => (float) $r->montant,
                'statut' => $r->statut,                       // valide | contestable | null
                'commentaire' => $r->commentaire,             // Commentaire KYNTUS
                'montant_final' => $r->montant_final === null ? null : (float) $r->montant_final,
                'modifie_le' => $r->updated_at,
            ];
            if (!empty($spec['export_col']) && $hasExport) {
                $row['commentaire_export'] = $r->commentaire_export;
            }
            return $row;
        })->values();

        return response()->json([
            'entreprise' => $company,
            'mois' => $b->mois,
            'feuille' => ['cle' => $sheet, 'libelle' => $spec['label'], 'colonnes' => array_column($spec['cols'], 0)],
            'meta' => [
                'page' => $page->currentPage(),
                'par_page' => $page->perPage(),
                'total' => $page->total(),
                'pages' => $page->lastPage(),
            ],
            'lignes' => $items,
        ]);
    }

    /**
     * GET /api/penalites/{entreprise}/{mois}/interventions
     * Vue à plat des 5 feuilles : id_intervention + kyn + montant (net après contestation : Contestable => 0).
     * Paramètres : sheet (audits|check|malfacons|expertises|coupures), kyn, ref (id intervention exact),
     *              avec_montant=1 (montant > 0 seulement), updated_since, page, per_page (≤ 10000).
     */
    public function interventions(Request $request, string $entreprise, string $mois): JsonResponse
    {
        $company = $this->company($entreprise);
        $b = $this->batch($company, $mois);

        $query = DB::table('penalite_rows')->where('batch_id', $b->id)
            ->selectRaw("sheet, ref, kyn, CASE WHEN statut = 'contestable' THEN 0 ELSE montant END AS montant_net");

        $sheet = (string) $request->query('sheet', '');
        if ($sheet !== '') {
            abort_unless(isset(PenaliteController::SHEETS[$sheet]), 422, 'Feuille inconnue.');
            $query->where('sheet', $sheet);
        }
        if (($kyn = trim((string) $request->query('kyn', ''))) !== '') {
            $query->where('kyn', $kyn);
        }
        if (($ref = trim((string) $request->query('ref', ''))) !== '') {
            $query->where('ref', $ref);
        }
        if ($request->boolean('avec_montant')) {
            $query->whereRaw("(CASE WHEN statut = 'contestable' THEN 0 ELSE montant END) > 0");
        }
        if (($since = (string) $request->query('updated_since', '')) !== '') {
            try {
                $query->where('updated_at', '>=', \Illuminate\Support\Carbon::parse($since));
            } catch (\Throwable $e) {
                abort(422, 'updated_since invalide.');
            }
        }

        $perPage = max(1, min(10000, (int) $request->query('per_page', 5000)));
        $page = $query->orderBy('id')->paginate($perPage);

        return response()->json([
            'entreprise' => $company,
            'mois' => $b->mois,
            'meta' => [
                'page' => $page->currentPage(),
                'par_page' => $page->perPage(),
                'total' => $page->total(),
                'pages' => $page->lastPage(),
            ],
            'lignes' => $page->getCollection()->map(fn ($r) => [
                'feuille' => $r->sheet,
                'id_intervention' => $r->ref,
                'kyn' => $r->kyn,
                'montant' => round((float) $r->montant_net, 2),
            ])->values(),
        ]);
    }

    /**
     * GET /api/penalites/{entreprise}/interventions
     * TOUS les mois importés en un seul appel : mois + feuille + id_intervention + kyn + montant (net).
     * Paramètres (tous optionnels) : mois (AAAA-MM), de (AAAA-MM), a (AAAA-MM), sheet, kyn, ref,
     *              avec_montant=1, updated_since, page, per_page (≤ 10000, défaut 5000).
     */
    public function allInterventions(Request $request, ?string $entreprise = null): JsonResponse
    {
        // Sans entreprise dans l'URL : kyntus + tisseo ensemble (filtre possible : ?entreprise=kyntus).
        $entreprise = $entreprise ?? trim((string) $request->query('entreprise', ''));
        $company = $entreprise !== '' ? $this->company($entreprise) : null;

        $query = DB::table('penalite_rows as r')
            ->join('penalite_batches as b', 'b.id', '=', 'r.batch_id')
            ->selectRaw("b.entreprise AS entreprise, b.mois AS mois, r.sheet, r.ref, r.kyn, CASE WHEN r.statut = 'contestable' THEN 0 ELSE r.montant END AS montant_net");
        if ($company !== null) {
            $query->where('b.entreprise', $company);
        }

        foreach (['mois' => '=', 'de' => '>=', 'a' => '<='] as $param => $op) {
            $v = trim((string) $request->query($param, ''));
            if ($v !== '') {
                abort_unless(preg_match('/^\d{4}-\d{2}$/', $v) === 1, 422, "$param invalide (format AAAA-MM).");
                $query->where('b.mois', $op, $v);
            }
        }
        $sheet = (string) $request->query('sheet', '');
        if ($sheet !== '') {
            abort_unless(isset(PenaliteController::SHEETS[$sheet]), 422, 'Feuille inconnue.');
            $query->where('r.sheet', $sheet);
        }
        if (($kyn = trim((string) $request->query('kyn', ''))) !== '') {
            $query->where('r.kyn', $kyn);
        }
        if (($ref = trim((string) $request->query('ref', ''))) !== '') {
            $query->where('r.ref', $ref);
        }
        if ($request->boolean('avec_montant')) {
            $query->whereRaw("(CASE WHEN r.statut = 'contestable' THEN 0 ELSE r.montant END) > 0");
        }
        if (($since = (string) $request->query('updated_since', '')) !== '') {
            try {
                $query->where('r.updated_at', '>=', \Illuminate\Support\Carbon::parse($since));
            } catch (\Throwable $e) {
                abort(422, 'updated_since invalide.');
            }
        }

        $perPage = max(1, min(10000, (int) $request->query('per_page', 5000)));
        $page = $query->orderBy('b.entreprise')->orderBy('b.mois')->orderBy('r.id')->paginate($perPage);

        return response()->json([
            'entreprise' => $company ?? 'toutes',
            'meta' => [
                'page' => $page->currentPage(),
                'par_page' => $page->perPage(),
                'total' => $page->total(),
                'pages' => $page->lastPage(),
            ],
            'lignes' => $page->getCollection()->map(fn ($r) => [
                'entreprise' => $r->entreprise,
                'mois' => $r->mois,
                'feuille' => $r->sheet,
                'id_intervention' => $r->ref,
                'kyn' => $r->kyn,
                'montant' => round((float) $r->montant_net, 2),
            ])->values(),
        ]);
    }

    /** GET /api/penalites/{entreprise}/annual/{annee} : suivi annuel saisi à la main (mois x fichier). */
    public function annual(string $entreprise, int $annee): JsonResponse
    {
        $company = $this->company($entreprise);
        abort_unless(Schema::hasTable('penalite_annual_entries'), 404, 'Suivi annuel indisponible.');

        $entries = DB::table('penalite_annual_entries')->where('entreprise', $company)->where('annee', $annee)
            ->orderBy('mois')->get();

        $total = 0.0;
        $byStatus = ['en_traitement' => 0.0, 'validee' => 0.0];
        $lines = [];
        foreach ($entries as $e) {
            $amount = (float) ($e->montant ?? 0);
            $total += $amount;
            if (isset($byStatus[$e->statut])) {
                $byStatus[$e->statut] += $amount;
            }
            $lines[] = [
                'mois' => (int) $e->mois,
                'fichier' => $e->fichier,
                'montant' => $e->montant === null ? null : (float) $e->montant,
                'statut' => $e->statut,
                'commentaire' => $e->commentaire ?? null,
            ];
        }

        return response()->json([
            'entreprise' => $company,
            'annee' => $annee,
            'total' => round($total, 2),
            'total_en_traitement' => round($byStatus['en_traitement'], 2),
            'total_validee' => round($byStatus['validee'], 2),
            'lignes' => $lines,
        ]);
    }

    /** Totaux d'un mois : net = après contestation. */
    private function totals(int $batchId): array
    {
        $t = ['net' => 0.0, 'brut' => 0.0, 'sheets' => []];
        foreach (PenaliteController::SHEETS as $k => $_) {
            $t['sheets'][$k] = ['lignes' => 0, 'brut' => 0.0, 'net' => 0.0, 'valide' => 0, 'contestable' => 0];
        }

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
                'lignes' => (int) $r->n,
                'brut' => round((float) $r->brut, 2),
                'net' => round((float) $r->net, 2),
                'valide' => (int) $r->nb_val,
                'contestable' => (int) $r->nb_cont,
            ];
            $t['brut'] += (float) $r->brut;
            $t['net'] += (float) $r->net;
        }
        $t['brut'] = round($t['brut'], 2);
        $t['net'] = round($t['net'], 2);

        return $t;
    }
}