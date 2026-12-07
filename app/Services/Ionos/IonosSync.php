<?php

namespace App\Services\Ionos;

use App\Models\ExportBatch;
use App\Services\Utilisateur\ChartDataBuilder;
use App\Services\Utilisateur\DashboardService;
use App\Services\Utilisateur\Societes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Symfony\Component\Process\PhpExecutableFinder;
use Throwable;

/**
 * Envoie vers l'espace utilisateur hébergé chez IONOS (PHP natif, table unique
 * `reporting_data`) toutes les données qu'il affiche, déjà calculées :
 *   compte  : comptes de connexion (mot de passe déjà hashé bcrypt)
 *   import  : un import (société, type, date) → compteurs, « mis à jour le »
 *   mois    : total net / brut par société / type / mois (mêmes calculs que le dashboard)
 *   qualite : dernier import de chaque type (total, matériel, CQ, MT facturé)
 *   suivi   : MT validé VF du suivi mensuel
 * IONOS remplace sa table par cet envoi (copie exacte). Les lignes détaillées (export_rows)
 * et les fichiers ne partent jamais.
 *
 * Requête signée : X-Sync-Signature = HMAC-SHA256("{timestamp}.{corps}", secret).
 */
class IonosSync
{
    /** Types du suivi mensuel qui ont un « MT validé VF » (PRESTA n'en a pas). */
    private const SUIVI_TYPES = ['RACC', 'SAV', 'B2B RACC', 'B2B SAV'];

    private const SUIVI_B2B = ['B2B RACC', 'B2B SAV'];

    private static bool $scheduled = false;

    public static function enabled(): bool
    {
        return filled(config('services.ionos.url')) && filled(config('services.ionos.secret'));
    }

    /**
     * Programme UN envoi à la fin de la requête en cours. L'envoi tourne dans un processus
     * séparé (php artisan ionos:sync en arrière-plan) : l'administrateur n'attend jamais, même
     * si IONOS est lent ou injoignable. Plusieurs changements dans la même requête = un seul envoi.
     */
    public static function afterResponse(): void
    {
        if (self::$scheduled || ! self::enabled()) {
            return;
        }
        self::$scheduled = true;

        app()->terminating(function () {
            self::$scheduled = false;
            try {
                self::spawn() || app(self::class)->push();
            } catch (Throwable $e) {
                // Déjà journalisé ; le prochain envoi (ou la tâche planifiée) rattrapera.
            }
        });
    }

    /** Lance « php artisan ionos:sync » en arrière-plan (Linux / Docker). */
    private static function spawn(): bool
    {
        if (PHP_OS_FAMILY === 'Windows' || ! function_exists('exec') || app()->runningUnitTests()) {
            return false;
        }

        $php = (new PhpExecutableFinder())->find(false) ?: 'php';
        $command = sprintf(
            'nohup %s %s ionos:sync > /dev/null 2>&1 &',
            escapeshellarg($php),
            escapeshellarg(base_path('artisan'))
        );
        exec($command, $output, $code);

        return $code === 0;
    }

    /** Données envoyées : {"rows": [...]} — une ligne par donnée affichée. */
    public function payload(): array
    {
        return ['rows' => array_merge($this->comptes(), $this->exports(), $this->suivi())];
    }

    private function comptes(): array
    {
        return DB::table('users')->orderBy('id')->get()
            ->map(fn ($u) => [
                'kind' => 'compte',
                'email' => strtolower(trim((string) $u->email)),
                'nom' => $u->name,
                'mot_de_passe' => $u->password,
                'role' => $u->role,
                'actif' => (bool) $u->is_active,
                'acces_kyntus' => (bool) $u->can_kyntus,
                'acces_tesseo' => (bool) $u->can_tesseo,
            ])->all();
    }

    /** Imports, totaux mensuels et contrôle qualité, calculés comme le dashboard utilisateur. */
    private function exports(): array
    {
        $rows = [];
        foreach (array_keys(Societes::ALL) as $societe) {
            $batches = ExportBatch::query()
                ->where('societe', $societe)
                ->orderByDesc('created_at')
                ->get(['id', 'societe', 'type', 'original_filename', 'total', 'total_brut',
                    'materiel', 'cq', 'mt_facture', 'period_totals', 'created_at']);
            if ($batches->isEmpty()) {
                continue;
            }

            foreach ($batches as $b) {
                $rows[] = ['kind' => 'import', 'societe' => $societe, 'type' => $b->type,
                    'date_import' => $b->created_at?->format('Y-m-d H:i:s')];
            }

            foreach (app(ChartDataBuilder::class)->build($batches, DashboardService::TYPES) as $year => $byType) {
                foreach ($byType as $type => $series) {
                    for ($m = 0; $m < 12; $m++) {
                        $rows[] = ['kind' => 'mois', 'societe' => $societe, 'type' => $type, 'annee' => (int) $year,
                            'mois' => $m + 1, 'net' => (float) $series['total'][$m], 'brut' => (float) $series['brut'][$m]];
                    }
                }
            }

            foreach ($batches->unique('type') as $b) {
                if (in_array($b->type, DashboardService::TYPES, true)) {
                    $rows[] = ['kind' => 'qualite', 'societe' => $societe, 'type' => $b->type,
                        'net' => (float) $b->total, 'materiel' => $b->materiel !== null ? (float) $b->materiel : null,
                        'cq' => $b->cq !== null ? (float) $b->cq : null,
                        'mt_facture' => $b->mt_facture !== null ? (float) $b->mt_facture : null,
                        'date_import' => $b->created_at?->format('Y-m-d H:i:s')];
                }
            }
        }

        return $rows;
    }

    private function suivi(): array
    {
        return array_map(function ($r) {
            unset($r['id']);

            return ['kind' => 'suivi'] + $r;
        }, $this->suiviValidations());
    }

    /**
     * Suivi mensuel → une ligne par société / type / mois avec les montants déjà convertis en
     * nombres et le « MT validé VF » calculé comme dans la page Suivi :
     *   RACC / SAV         : Montant facturé + DELTA VF
     *   B2B RACC / B2B SAV : DELTA LIE + DELTA WSF
     * Les champs du suivi sont du texte libre (« 1 003 545,80 », « Clos »…) : un texte non
     * numérique compte pour vide.
     */
    public function suiviValidations(): array
    {
        if (! Schema::hasTable('suivi_mensuels')) {
            return [];
        }

        return DB::table('suivi_mensuels')->orderBy('id')->get()
            ->map(function ($r) {
                $type = strtoupper(trim((string) $r->type));
                if (! in_array($type, self::SUIVI_TYPES, true)) {
                    return null;
                }
                $societe = strtolower(trim((string) $r->societe)) === 'kyntus' ? 'kyntus' : 'tesseo';
                $isB2b = in_array($type, self::SUIVI_B2B, true);

                $att = self::number($r->mt_attachement ?? null);
                $mf = self::number($r->montant_facture ?? null);
                $dv = self::number($r->delta_vf ?? null);
                $lie = self::number($r->delta_lie ?? null);
                $wsf = self::number($r->delta_wsf ?? null);
                [$a, $b] = $isB2b ? [$lie, $wsf] : [$mf, $dv];
                [$rawA, $rawB] = $isB2b
                    ? [$r->delta_lie ?? null, $r->delta_wsf ?? null]
                    : [$r->montant_facture ?? null, $r->delta_vf ?? null];

                $filledA = trim((string) $rawA) !== '';
                $filledB = trim((string) $rawB) !== '';

                return [
                    'id' => (int) $r->id,
                    'societe' => $societe,
                    'type' => $type,
                    'annee' => (int) $r->annee,
                    'mois' => (int) $r->mois,
                    'mt_attachement' => $att,
                    'montant_facture' => $mf,
                    'delta_vf' => $dv,
                    'delta_lie' => $lie,
                    'delta_wsf' => $wsf,
                    'mt_valide_vf' => ($a === null && $b === null) ? null : round(($a ?? 0) + ($b ?? 0), 2),
                    'etat' => ($filledA && $filledB) ? 'Clos' : (($filledA || $filledB) ? 'En cours' : null),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /** « 1 003 545,80 € » → 1003545.8 ; texte libre ou vide → null. */
    private static function number(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }
        $clean = str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf", '€'], '', (string) $value);
        $clean = str_replace(',', '.', $clean);

        return ($clean !== '' && is_numeric($clean)) ? round((float) $clean, 2) : null;
    }

    /**
     * Envoie tout. Renvoie la réponse d'IONOS (nombre de lignes reçues).
     *
     * @throws RuntimeException si la synchronisation n'est pas configurée ou si IONOS refuse.
     */
    public function push(): array
    {
        if (! self::enabled()) {
            throw new RuntimeException('Synchronisation IONOS non configurée (IONOS_SYNC_URL / IONOS_SYNC_SECRET).');
        }

        $body = json_encode($this->payload(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        $timestamp = (string) time();
        $signature = hash_hmac('sha256', $timestamp.'.'.$body, (string) config('services.ionos.secret'));
        $url = rtrim((string) config('services.ionos.url'), '/').'/sync.php';

        try {
            $response = Http::connectTimeout(10)
                ->timeout(config('services.ionos.timeout', 30))
                ->retry(3, 3000, throw: false)
                ->acceptJson()
                ->withHeaders(['X-Sync-Timestamp' => $timestamp, 'X-Sync-Signature' => $signature])
                ->withBody($body, 'application/json')
                ->post($url);
        } catch (Throwable $e) {
            Log::error('Synchronisation IONOS impossible : '.$e->getMessage());
            throw new RuntimeException('IONOS injoignable : '.$e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            $message = "IONOS a refusé la synchronisation (HTTP {$response->status()}) : ".mb_substr($response->body(), 0, 300);
            Log::error($message);
            throw new RuntimeException($message);
        }

        Log::info('Synchronisation IONOS réussie', $response->json() ?? []);

        return $response->json() ?? [];
    }
}
