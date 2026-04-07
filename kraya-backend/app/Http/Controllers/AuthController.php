<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/AuthController.php
 * Description : Authentification (connexion, inscription, déconnexion, accès démo)
 */

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | GET /login  — Formulaire de connexion
    ──────────────────────────────────────────────────────────*/
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /*──────────────────────────────────────────────────────────
    | POST /login  — Traitement de la connexion
    ──────────────────────────────────────────────────────────*/
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Utilisateur banni
        if ($user && $user->isBanned()) {
            return back()->withErrors(['email' => 'Ce compte a été suspendu.'])->withInput();
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(
                auth()->user()->isAdmin() ? route('admin.index') : route('listings.index')
            );
        }

        return back()->withErrors(['email' => __('auth.failed')])->withInput();
    }

    /*──────────────────────────────────────────────────────────
    | GET /register  — Formulaire d'inscription
    ──────────────────────────────────────────────────────────*/
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /*──────────────────────────────────────────────────────────
    | POST /register  — Traitement de l'inscription
    ──────────────────────────────────────────────────────────*/
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
            'role'                  => 'required|in:student,owner',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('listings.index')
                         ->with('success', __('toast.saved'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /logout  — Déconnexion
    ──────────────────────────────────────────────────────────*/
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    /*──────────────────────────────────────────────────────────
    | GET /demo/{role}  — Connexion rapide avec un compte de démo
    ──────────────────────────────────────────────────────────*/
    public function demoLogin(string $role): RedirectResponse
    {
        $allowed = ['student', 'owner', 'admin'];

        if (! in_array($role, $allowed)) {
            abort(404);
        }

        $user = User::where('role', $role)
                    ->where('status', 'active')
                    ->first();

        if (! $user) {
            return redirect()->route('login')
                             ->withErrors(['email' => 'Compte démo introuvable.']);
        }

        Auth::login($user);

        return redirect()->intended(
            $user->isAdmin() ? route('admin.index') : route('listings.index')
        );
    }
}
