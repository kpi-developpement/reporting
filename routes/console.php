<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Filet de sécurité : renvoie tout vers IONOS toutes les 15 minutes (si un envoi a échoué).
// Actif seulement si le planificateur tourne (cron « php artisan schedule:run » chaque minute).
Schedule::command('ionos:sync')->everyFifteenMinutes()->withoutOverlapping();
