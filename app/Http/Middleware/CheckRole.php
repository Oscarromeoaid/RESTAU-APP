<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->role) {
            abort(403, 'Accès refusé.');
        }

        if (!in_array($user->role->nom, $roles)) {
            abort(403, 'Vous n\'avez pas les permissions nécessaires.');
        }

        return $next($request);
    }
}