<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Vérifier si l'utilisateur a le rôle requis
        if ($user->role !== $role) {
            abort(403, 'Accès non autorisé. Vous devez être ' . $role . ' pour accéder à cette page.');
        }

        return $next($request);
    }
}