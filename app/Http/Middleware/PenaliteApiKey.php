
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PenaliteApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        // API sans authentification
        return $next($request);
    }
}
