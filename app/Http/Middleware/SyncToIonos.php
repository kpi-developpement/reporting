<?php

namespace App\Http\Middleware;

use App\Services\Ionos\IonosSync;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Déclencheur : après chaque action qui modifie les données (import, calcul CQ / MT facturé,
 * comptes…), envoie la mise à jour vers IONOS une fois la réponse partie.
 * Les simples consultations (GET) et les actions refusées ne déclenchent rien.
 */
class SyncToIonos
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethodSafe() && $response->getStatusCode() < 400 && ! session()->has('errors')) {
            IonosSync::afterResponse();
        }

        return $response;
    }
}
