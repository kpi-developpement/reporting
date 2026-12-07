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

    protected $description = 'Envoie les totaux des exports et les comptes vers l’espace utilisateur IONOS';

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
            'IONOS à jour : %d export(s), %d compte(s), %d mois de suivi.',
            $result['export_batches'] ?? 0,
            $result['users'] ?? 0,
            $result['suivi_validations'] ?? 0,
        ));

        return self::SUCCESS;
    }
}
