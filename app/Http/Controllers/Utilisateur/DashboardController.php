<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Services\Utilisateur\DashboardService;
use App\Services\Utilisateur\UserAccess;
use Illuminate\Http\Request;

/**
 * Dashboard d'une société pour un utilisateur non-admin (lecture seule).
 * Appelé par ExportController@index une fois la société validée.
 */
class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $service)
    {
    }

    public function show(Request $request, string $societe)
    {
        return view('utilisateur.pages.dashboard', [
            'access' => UserAccess::fromUser($request->user()),
            ...$this->service->build($societe),
        ]);
    }
}
