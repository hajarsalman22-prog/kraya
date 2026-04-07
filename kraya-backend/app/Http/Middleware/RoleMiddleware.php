<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Middleware/RoleMiddleware.php
 * Description : Middleware de vérification de rôle utilisateur
 *               Usage : ->middleware('role:admin')
 *                    ou ->middleware('role:owner,admin')
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Traite la requête entrante.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string   ...$roles  — Un ou plusieurs rôles autorisés
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // L'utilisateur doit être connecté
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Vérifie si le rôle de l'utilisateur est dans la liste autorisée
        if (! in_array($user->role, $roles)) {
            abort(403, 'Accès refusé : vous n\'avez pas les droits nécessaires.');
        }

        // Vérifie si l'utilisateur n'est pas banni
        if ($user->isBanned()) {
            auth()->logout();
            return redirect()->route('login')
                             ->withErrors(['email' => 'Votre compte a été suspendu.']);
        }

        return $next($request);
    }
}
