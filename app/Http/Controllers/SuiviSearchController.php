<?php

namespace App\Http\Controllers;

use App\Models\SuiviMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuiviSearchController extends Controller
{
    private const TYPES = ['RACC', 'SAV', 'PRESTA', 'B2B SAV', 'B2B RACC'];
    private const B2B_TYPES = ['B2B SAV', 'B2B RACC'];
    private const SOCIETES = ['kyntus', 'tesseo'];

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

    private function requireUser(): void
    {
        $u = auth()->user();

        abort_unless(
            $u && $u->is_active && in_array($u->role, ['admin', 'viewer', 'user'], true),
            403,
            'Accès non autorisé.'
        );
    }

    private function requireAdmin(): void
    {
        $u = auth()->user();

        abort_unless($u && $u->is_active && $u->role === 'admin', 403, 'Action réservée à l’administrateur.');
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

    /**
     * Doublons acceptés pour une société : code => liste des emplacements acceptés
     * (null = ancienne acceptation sans emplacements : le code est accepté quoi qu'il arrive).
     *
     * @return array<string, array<int,string>|null>
     */
    private function acceptedMap(string $societe): array
    {
        if (!Schema::hasTable('suivi_doublons_valides')) {
            return [];
        }

        $hasCol = Schema::hasColumn('suivi_doublons_valides', 'emplacements');
        $out = [];

        foreach (DB::table('suivi_doublons_valides')->where('societe', $societe)->get() as $row) {
            $keys = null;
            if ($hasCol && $row->emplacements !== null && $row->emplacements !== '') {
                $dec = json_decode($row->emplacements, true);
                $keys = is_array($dec) ? array_values($dec) : null;
            }
            $out[strtoupper((string) $row->code)] = $keys;
        }

        return $out;
    }

    /** Ce code est-il accepté pour TOUS ces emplacements ? (un nouvel emplacement => non) */
    private function coveredBy(array $accepted, string $code, array $locKeys): bool
    {
        $code = strtoupper($code);

        if (!array_key_exists($code, $accepted)) {
            return false;
        }

        $ok = $accepted[$code];
        if ($ok === null) {
            return true; // ancienne acceptation (avant la gestion des emplacements)
        }

        foreach ($locKeys as $k) {
            if (!in_array($k, $ok, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Détecte les références de factures en double sur les 4 derniers chiffres
     * (toutes années et tous onglets autorisés pour la société).
     * Un doublon accepté n'est plus signalé, sauf si un NOUVEL emplacement apparaît avec le même code.
     */
    public function doublons(Request $request)
    {
        $this->requireUser();

        $societe = $this->checkSociete((string) $request->query('societe', 'kyntus'));
        $allowedTypes = $this->typesFor($societe);
        $accepted = $this->acceptedMap($societe);

        $moisNoms = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
        ];

        $refKey = static function ($v): ?string {
            $clean = trim((string) $v);
            if ($clean === '') {
                return null;
            }
            $digits = preg_replace('/\D+/', '', $clean);
            if (strlen($digits) >= 4) {
                return substr($digits, -4);
            }
            $alphaNum = strtoupper(preg_replace('/[^A-Za-z0-9]+/', '', $clean));

            return strlen($alphaNum) >= 2 ? $alphaNum : null;
        };

        $rows = SuiviMensuel::whereIn(DB::raw('LOWER(TRIM(societe))'), $this->societeDbValues($societe))
            ->whereIn(DB::raw('UPPER(TRIM(type))'), $allowedTypes)
            ->orderByDesc('annee')
            ->orderBy('mois')
            ->get();

        $index = [];
        $rawRefsByKey = [];

        foreach ($rows as $r) {
            $type = strtoupper(trim((string) $r->type));
            $annee = (int) $r->annee;
            $mois = (int) $r->mois;
            $isB2b = in_array($type, self::B2B_TYPES, true);

            $refFields = $isB2b
                ? [
                    'ref_facture_delta'     => 'Réf. facture DELTA LIE',
                    'ref_facture_delta_wsf' => 'Réf. facture DELTA WSF',
                ]
                : [
                    'ref_facture_90'    => 'Réf. facture 90 %',
                    'ref_facture_delta' => 'Réf. facture delta',
                ];

            foreach ($refFields as $col => $label) {
                $rawVal = trim((string) ($r->{$col} ?? ''));
                if ($rawVal === '') {
                    continue;
                }

                $key = $refKey($rawVal);
                if ($key === null) {
                    continue;
                }

                $rawRefsByKey[$key][] = $rawVal;

                $index[$key][] = [
                    'type'    => $type,
                    'annee'   => $annee,
                    'mois'    => $mois,
                    'moisNom' => $moisNoms[$mois] ?? (string) $mois,
                    'col'     => $col,
                    'label'   => $label,
                    'raw'     => $rawVal,
                    'url'     => route('suivi.index', [
                        'societe' => $societe,
                        'annee'   => $annee,
                        'type'    => $type,
                        'hl'      => $mois,
                        'hq'      => $rawVal,
                        'hc'      => $col,
                    ]),
                ];
            }
        }

        $duplicates = [];
        foreach ($index as $key => $locations) {
            if (count($locations) < 2) {
                continue;
            }

            $locKeys = array_map(
                fn ($l) => $l['type'] . '|' . $l['annee'] . '|' . $l['mois'] . '|' . $l['col'],
                $locations
            );

            // (string) : une clé comme "1234" devient un entier côté PHP
            if ($this->coveredBy($accepted, (string) $key, $locKeys)) {
                continue;
            }

            $uniqueRefs = array_values(array_unique($rawRefsByKey[$key] ?? []));
            $duplicates[] = [
                'code'      => (string) $key,
                'ref'       => '*' . $key . ' (' . implode(' / ', $uniqueRefs) . ')',
                'locations' => $locations,
            ];
        }

        return response()->json([
            'ok'         => true,
            'count'      => count($duplicates),
            'index'      => $index,
            'accepted'   => (object) $accepted,
            'duplicates' => $duplicates,
        ]);
    }

    /**
     * Accepter un doublon (admin) : on mémorise les emplacements actuels.
     * Si un nouvel emplacement avec le même code apparaît, l'alerte revient.
     */
    public function accepterDoublon(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'societe' => ['required', 'string', 'max:20'],
            'code'    => ['required', 'string', 'max:20'],
            'keys'    => ['nullable', 'array', 'max:500'],
            'keys.*'  => ['string', 'max:100'],
        ]);

        $societe = $this->checkSociete($data['societe']);
        $code = strtoupper(trim($data['code']));
        $keys = array_values(array_unique($data['keys'] ?? []));
        $u = auth()->user();

        $values = [
            'user_id'    => $u->id ?? null,
            'user_name'  => mb_substr((string) ($u->name ?? $u->email ?? ''), 0, 120) ?: null,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('suivi_doublons_valides', 'emplacements')) {
            $values['emplacements'] = json_encode($keys);
        }

        $where = ['societe' => $societe, 'code' => $code];

        if (DB::table('suivi_doublons_valides')->where($where)->exists()) {
            DB::table('suivi_doublons_valides')->where($where)->update($values);
        } else {
            DB::table('suivi_doublons_valides')->insert($where + $values + ['created_at' => now()]);
        }

        return response()->json(['ok' => true, 'accepted' => (object) $this->acceptedMap($societe)]);
    }

    /**
     * Annuler l'acceptation d'un doublon : l'alerte revient (admin uniquement).
     */
    public function annulerDoublon(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'societe' => ['required', 'string', 'max:20'],
            'code'    => ['required', 'string', 'max:20'],
        ]);

        $societe = $this->checkSociete($data['societe']);

        DB::table('suivi_doublons_valides')
            ->where('societe', $societe)
            ->where('code', strtoupper(trim($data['code'])))
            ->delete();

        return response()->json(['ok' => true, 'accepted' => (object) $this->acceptedMap($societe)]);
    }

    /**
     * Recherche globale sur toutes les années.
     */
    public function search(Request $request)
    {
        return app(SuiviController::class)->search($request);
    }
}