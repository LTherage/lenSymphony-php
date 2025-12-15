<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckArrangeur
{
    /**
     * Vérifier que l'utilisateur est arrangeur ou administrateur
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!in_array($user->role, ['arrangeur', 'administrateur'])) {
            abort(403, 'Vous devez être arrangeur ou administrateur pour accéder à cette ressource.');
        }

        return $next($request);
    }
}

