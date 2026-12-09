<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\SuiviController;
use App\Http\Controllers\SuiviEtapeController;
use App\Http\Controllers\Utilisateur\AccueilController;
use App\Http\Controllers\SuiviSearchController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth', 'access'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('exports.choix'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Accueil : nouvelle interface pour les utilisateurs, ancienne vue pour l'admin.
    Route::get('/exports/choix', AccueilController::class)->name('exports.choix');

    // Les utilisateurs voient uniquement le dashboard (6 cartes + courbe).
    Route::get('/exports', [ExportController::class, 'index'])->name('exports.index');

    // Administration des comptes : ADMIN uniquement.
    Route::middleware(['access:admin', 'ionos.sync'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/utilisateurs', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/utilisateurs/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/utilisateurs/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
        Route::patch('/utilisateurs/{user}/password', [AdminUserController::class, 'resetPassword'])->name('users.password');
    });

    // Actions sensibles et archives : ADMIN uniquement.
    // 'ionos.sync' : chaque modification (import, CQ / MT facturé) est envoyée vers IONOS.
    Route::middleware(['access:admin', 'ionos.sync'])->group(function () {
        // Suivi mensuel (RACC / SAV / PRESTA / B2B) : ADMIN uniquement.
        Route::get('/suivi', [SuiviController::class, 'index'])->name('suivi.index');
        Route::post('/suivi', [SuiviController::class, 'save'])->name('suivi.save');

        // Page dédiée Synthèse MT validé VF & Évolution mensuelle.
        Route::get('/suivi/synthese', function (Request $request) {
            return view('suivi-synthese', [
                'societe' => $request->query('societe', 'kyntus'),
                'annee'   => (int) $request->query('annee', date('Y')),
                'type'    => $request->query('type', 'RACC'),
            ]);
        })->name('suivi.synthese');

        // Recherche globale (montants, FAE, DELTA VF, factures, commandes, textes) dans le suivi mensuel.
        Route::get('/suivi-recherche', [SuiviController::class, 'search'])->name('suivi.search');
        // Suivi des étapes (chez Kyntus / chez Bytel / clos) avec historique et alerte.
        Route::post('/suivi-etape', [SuiviEtapeController::class, 'store'])->name('suivi.etape.store');
        Route::delete('/suivi-etape/{id}', [SuiviEtapeController::class, 'destroy'])->whereNumber('id')->name('suivi.etape.destroy');
        Route::post('/exports', [ExportController::class, 'store'])->name('exports.store');
        Route::post('/exports/{batch}/calcul', [ExportController::class, 'saveCalc'])->whereNumber('batch')->name('exports.calc');
        Route::get('/exports/{batch}', [ExportController::class, 'show'])->whereNumber('batch')->name('exports.show');
        Route::get('/exports/{batch}/original', [ExportController::class, 'downloadOriginal'])->whereNumber('batch')->name('exports.original');

        // Doublons de références de factures : détection + acceptation (ne plus signaler) / annulation.
        Route::get('/suivi-doublons', [SuiviSearchController::class, 'doublons'])->name('suivi.doublons');
        Route::post('/suivi-doublons/accepter', [SuiviSearchController::class, 'accepterDoublon'])->name('suivi.doublons.accept');
        Route::delete('/suivi-doublons/accepter', [SuiviSearchController::class, 'annulerDoublon'])->name('suivi.doublons.revoke');
    });
});