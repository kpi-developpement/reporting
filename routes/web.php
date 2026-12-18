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
use App\Http\Controllers\PttController;
use App\Http\Controllers\PenaliteController;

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

    // Consultation, synthèse, recherche et téléchargement des fichiers PTT.
    Route::get('/ptt', [PttController::class, 'index'])->name('ptt.index');
    Route::get('/ptt/synthese', [PttController::class, 'synthese'])->name('ptt.synthese');
    Route::get('/ptt/synthese/sum', [PttController::class, 'syntheseSum'])->name('ptt.synthese.sum');
    Route::get('/ptt/synthese/values', [PttController::class, 'syntheseValues'])->name('ptt.synthese.values');
    Route::get('/ptt/synthese/search', [PttController::class, 'syntheseSearch'])->name('ptt.synthese.search');
    Route::get('/ptt/synthese/export', [PttController::class, 'syntheseExport'])->name('ptt.synthese.export');
    Route::get('/ptt/{id}/values', [PttController::class, 'values'])->whereNumber('id')->name('ptt.values');
    Route::get('/ptt/{id}/download', [PttController::class, 'download'])->whereNumber('id')->name('ptt.download');
    Route::get('/ptt/{id}/sum', [PttController::class, 'sumColumns'])->whereNumber('id')->name('ptt.sum');
    Route::get('/ptt/{id}/sum-columns', [PttController::class, 'sumColumns'])->whereNumber('id')->name('ptt.sumColumns');

    // Pénalités mensuelles : consultation et export CSV.
    Route::get('/penalites', [PenaliteController::class, 'index'])->name('penalites.index');
    Route::get('/penalites/suivi-annuel', [PenaliteController::class, 'annual'])->name('penalites.annual');
    Route::get('/penalites/{batch}/values', [PenaliteController::class, 'values'])->whereNumber('batch')->name('penalites.values');
    Route::get('/penalites/{batch}/export/{sheet}', [PenaliteController::class, 'export'])
        ->whereNumber('batch')->where('sheet', 'all|audits|check|malfacons|expertises|coupures')->name('penalites.export');

    // Administration des comptes : ADMIN uniquement.
    Route::middleware(['access:admin', 'ionos.sync'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/utilisateurs', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/utilisateurs/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/utilisateurs/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
        Route::patch('/utilisateurs/{user}/password', [AdminUserController::class, 'resetPassword'])->name('users.password');
    });

    // Gestion des exports (import, calculs CQ/MT facturé, Bonus, consultation et téléchargement) :
    // Sans 'ionos.sync' pour éviter le blocage et le timeout sur les gros fichiers RACC.
    Route::middleware(['access:admin'])->group(function () {
        Route::post('/penalites/suivi-annuel', [PenaliteController::class, 'saveAnnual'])->name('penalites.annual.save');
        Route::post('/exports', [ExportController::class, 'store'])->name('exports.store');
        Route::post('/exports/{batch}/calcul', [ExportController::class, 'saveCalc'])->whereNumber('batch')->name('exports.calc');
        Route::post('/exports/{batch}/bonus', [ExportController::class, 'saveBonus'])->whereNumber('batch')->name('exports.bonus');
        Route::get('/exports/{batch}', [ExportController::class, 'show'])->whereNumber('batch')->name('exports.show');
        Route::get('/exports/{batch}/original', [ExportController::class, 'downloadOriginal'])->whereNumber('batch')->name('exports.original');
    });

    // Actions sensibles et archives : ADMIN uniquement.
    // 'ionos.sync' : synchronisation des modifications vers IONOS.
    Route::middleware(['access:admin', 'ionos.sync'])->group(function () {
        // Import et suppression PTT : ADMIN uniquement.
        Route::post('/ptt/import', [PttController::class, 'store'])->name('ptt.store');
        Route::post('/ptt/{id}/montant', [PttController::class, 'setMontant'])->whereNumber('id')->name('ptt.setMontant');
        Route::post('/ptt/{id}/set-montant', [PttController::class, 'setMontant'])->whereNumber('id')->name('ptt.montant');
        Route::delete('/ptt/{id}', [PttController::class, 'destroy'])->whereNumber('id')->name('ptt.destroy');

        // Pénalités : import du fichier mensuel, commentaires KYNTUS, suppression (ADMIN).
        Route::post('/penalites/import', [PenaliteController::class, 'store'])->name('penalites.store');
        Route::post('/penalites/rows/{row}', [PenaliteController::class, 'comment'])->whereNumber('row')->name('penalites.comment');
        Route::delete('/penalites/{batch}', [PenaliteController::class, 'destroy'])->whereNumber('batch')->name('penalites.destroy');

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

        // Doublons de références de factures : détection + acceptation (ne plus signaler) / annulation.
        Route::get('/suivi-doublons', [SuiviSearchController::class, 'doublons'])->name('suivi.doublons');
        Route::post('/suivi-doublons/accepter', [SuiviSearchController::class, 'accepterDoublon'])->name('suivi.doublons.accept');
        Route::delete('/suivi-doublons/accepter', [SuiviSearchController::class, 'annulerDoublon'])->name('suivi.doublons.revoke');
    });
});
require __DIR__ . '/penalites_api.php';