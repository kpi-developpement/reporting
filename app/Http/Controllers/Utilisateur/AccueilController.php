<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Services\Utilisateur\AccueilService;
use App\Services\Utilisateur\UserAccess;
use Illuminate\Http\Request;

/**
 * Page d'accueil (choix de la société).
 * L'admin garde son ancienne vue ; les utilisateurs ont la nouvelle interface.
 */
class AccueilController extends Controller
{
    public function __invoke(Request $request, AccueilService $service)
    {
        $access = UserAccess::fromUser($request->user());

        if ($access->isAdmin) {
            return view('exports-choix');
        }

        return view('utilisateur.pages.accueil', [
            'access' => $access,
            ...$service->build($access),
        ]);
    }
}
