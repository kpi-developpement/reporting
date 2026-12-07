<?php

namespace App\Http\Controllers;

use App\Models\SuiviMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
     * Détecte les références de factures en double sur les 4 derniers chiffres
     * (toutes années et tous onglets autorisés pour la société).
     */
    public function doublons(Request $request)
    {
        $this->requireUser();

        $societe = $this->checkSociete((string) $request->query('societe', 'kyntus'));
        $allowedTypes = $this->typesFor($societe);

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
            if (count($locations) > 1) {
                $uniqueRefs = array_values(array_unique($rawRefsByKey[$key] ?? []));
                $duplicates[] = [
                    'code'      => $key,
                    'ref'       => '*' . $key . ' (' . implode(' / ', $uniqueRefs) . ')',
                    'locations' => $locations,
                ];
            }
        }

        return response()->json([
            'ok'         => true,
            'count'      => count($duplicates),
            'index'      => $index,
            'duplicates' => $duplicates,
        ]);
    }

    /**
     * Recherche globale sur toutes les années.
     */
    public function search(Request $request)
    {
        return app(SuiviController::class)->search($request);
    }
}