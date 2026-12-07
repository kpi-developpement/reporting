<?php

namespace App\Console\Commands;

use App\Services\Ionos\IonosSync;
use Illuminate\Console\Command;
use Throwable;

/**
 * Envoi manuel (ou planifié) de toutes les données vers IONOS.
 *   php artisan ionos:sync
 */
class IonosSyncCommand extends Command
{
    protected $signature = 'ionos:sync';

    protected $description = 'Envoie les données de l’espace utilisateur (comptes, totaux, suivi) vers IONOS';

    public function handle(IonosSync $sync): int
    {
        if (! IonosSync::enabled()) {
            $this->warn('Synchronisation désactivée : renseigner IONOS_SYNC_URL et IONOS_SYNC_SECRET dans .env.');

            return self::SUCCESS;
        }

        try {
            $result = $sync->push();
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'IONOS à jour : %d compte(s), %d import(s), %d mois d’exports, %d mois de suivi.',
            $result['compte'] ?? 0,
            $result['import'] ?? 0,
            $result['mois'] ?? 0,
            $result['suivi'] ?? 0,
        ));

        return self::SUCCESS;
    }
}
