<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdministrateur
{
    /**
     * Vérifier que l'utilisateur est administrateur
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'administrateur') {
            abort(403, 'Vous devez être administrateur pour accéder à cette ressource.');
        }

        return $next($request);
    }
}
