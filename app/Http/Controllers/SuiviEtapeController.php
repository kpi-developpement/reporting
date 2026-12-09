<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Suivi des étapes d'une facture mensuelle : chez Kyntus, chez Bytel, clos.
 * Chaque changement d'étape est enregistré avec sa date (historique).
 * Alerte quand une facture reste SEUIL jours (ou plus) à la même étape sans être clôturée.
 */
class SuiviEtapeController extends Controller
{
    public const ETAPES = ['Chez Kyntus', 'Chez Bytel', 'Clos'];
    public const SEUIL = 10;
    private const TYPES = ['RACC', 'SAV', 'PRESTA', 'B2B SAV', 'B2B RACC'];
    private const MOIS = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril', 5 => 'Mai', 6 => 'Juin',
        7 => 'Juillet', 8 => 'Août', 9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];

    private function requireAdmin(): void
    {
        $u = auth()->user();
        abort_unless($u && $u->is_active && $u->role === 'admin', 403, 'Action réservée à l’administrateur.');
    }

    private static function days(string $date): int
    {
        return (int) Carbon::parse($date)->startOfDay()->diffInDays(now()->startOfDay());
    }

    /** Historique d'un mois, du plus récent au plus ancien + étape actuelle. */
    private static function monthState($rows): array
    {
        $rows = collect($rows)->sortByDesc(fn ($r) => $r->changed_at . sprintf('%012d', $r->id))->values();
        $cur = $rows->first();

        $days = $cur ? self::days($cur->changed_at) : null;

        return [
            'etape'   => $cur->etape ?? '',
            'date'    => $cur ? Carbon::parse($cur->changed_at)->format('d/m/Y') : null,
            'days'    => $days,
            'alert'   => $cur && $cur->etape !== 'Clos' && $days >= self::SEUIL,
            'history' => $rows->map(fn ($r) => [
                'id'    => (int) $r->id,
                'etape' => $r->etape,
                'date'  => Carbon::parse($r->changed_at)->format('d/m/Y'),
                'by'    => $r->user_name,
            ])->all(),
        ];
    }

    /** Données du panneau pour (société, type, année) : 12 mois. */
    public static function panel(string $societe, string $type, int $annee): array
    {
        $by = DB::table('suivi_etapes')
            ->where(compact('societe', 'type', 'annee'))
            ->get()
            ->groupBy('mois');

        $out = [];
        for ($m = 1; $m <= 12; $m++) {
            $out[$m] = self::monthState($by->get($m, []));
        }

        return $out;
    }

    /** Alertes de toute la société (tous types / toutes années) : étape non clôturée depuis trop longtemps. */
    public static function alerts(string $societe): array
    {
        $groups = DB::table('suivi_etapes')->where('societe', $societe)->get()
            ->groupBy(fn ($r) => $r->type . '|' . $r->annee . '|' . $r->mois);

        $alerts = [];
        foreach ($groups as $rows) {
            $first = $rows->first();
            $st = self::monthState($rows);
            if (!$st['alert']) {
                continue;
            }
            $alerts[] = [
                'type'  => $first->type,
                'annee' => (int) $first->annee,
                'mois'  => (int) $first->mois,
                'nom'   => self::MOIS[(int) $first->mois] ?? '',
                'etape' => $st['etape'],
                'days'  => $st['days'],
                'date'  => $st['date'],
            ];
        }

        usort($alerts, fn ($a, $b) => $b['days'] <=> $a['days']);

        return $alerts;
    }

    /** Enregistrer un changement d'étape. */
    public function store(Request $request): JsonResponse
    {
        $this->requireAdmin();

        $data = $request->validate([
            'societe' => ['required', 'in:kyntus,tesseo'],
            'type'    => ['required', Rule::in(self::TYPES)],
            'annee'   => ['required', 'integer', 'between:2000,2100'],
            'mois'    => ['required', 'integer', 'between:1,12'],
            'etape'   => ['required', Rule::in(self::ETAPES)],
            'date'    => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $key = [
            'societe' => $data['societe'],
            'type'    => $data['type'],
            'annee'   => (int) $data['annee'],
            'mois'    => (int) $data['mois'],
        ];

        $last = DB::table('suivi_etapes')->where($key)->orderByDesc('changed_at')->orderByDesc('id')->first();

        // Même étape que l'actuelle : rien à enregistrer (la date d'origine est conservée).
        if (!$last || $last->etape !== $data['etape']) {
            $when = !empty($data['date'])
                ? Carbon::parse($data['date'])->setTimeFrom(now())
                : now();

            $u = auth()->user();
            DB::table('suivi_etapes')->insert($key + [
                'etape'      => $data['etape'],
                'changed_at' => $when,
                'user_id'    => $u->id ?? null,
                'user_name'  => mb_substr((string) ($u->name ?? $u->email ?? ''), 0, 120) ?: null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $this->answer($key);
    }

    /** Supprimer une ligne d'historique (erreur de saisie). */
    public function destroy(int $id): JsonResponse
    {
        $this->requireAdmin();

        $row = DB::table('suivi_etapes')->where('id', $id)->first();
        abort_unless($row, 404);

        DB::table('suivi_etapes')->where('id', $id)->delete();

        return $this->answer([
            'societe' => $row->societe,
            'type'    => $row->type,
            'annee'   => (int) $row->annee,
            'mois'    => (int) $row->mois,
        ]);
    }

    private function answer(array $key): JsonResponse
    {
        $rows = DB::table('suivi_etapes')->where($key)->get();

        return response()->json([
            'mois'   => $key['mois'],
            'month'  => self::monthState($rows),
            'alerts' => self::alerts($key['societe']),
        ]);
    }
}
