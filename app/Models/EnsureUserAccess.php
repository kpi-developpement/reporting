<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserAccess
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login');
        }

        if (!in_array($user->role, ['admin', 'viewer'], true)) {
            abort(403, 'Compte non autorisé.');
        }

        if ($roles && !in_array($user->role, $roles, true)) {
            abort(403, 'Accès réservé.');
        }

        return $next($request);
    }
}
