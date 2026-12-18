
<?php

use App\Http\Controllers\PenaliteApiController;
use Illuminate\Support\Facades\Route;

// API Pénalités - lecture seule
Route::prefix('api/penalites')
    ->middleware('throttle:120,1')
    ->group(function () {

        // Tous les mois, toutes les entreprises, toutes les interventions
        Route::get('/interventions', [
            PenaliteApiController::class,
            'allInterventions'
        ]);

    });
