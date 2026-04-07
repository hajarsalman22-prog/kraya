<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/Api/AuthApiController.php
 * Description : API d'authentification via Laravel Sanctum
 *               Réponses JSON — consommé par le frontend React/Vue
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | POST /api/v1/auth/login
    | Body : { email, password }
    | Retour : { user, token }
    ──────────────────────────────────────────────────────────*/
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Utilisateur introuvable ou mot de passe incorrect
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants sont incorrects.'],
            ]);
        }

        // Utilisateur banni
        if ($user->isBanned()) {
            return response()->json([
                'message' => 'Ce compte a été suspendu.',
            ], 403);
        }

        // Révoque les anciens tokens et en crée un nouveau
        $user->tokens()->delete();
        $token = $user->createToken('kraya-token')->plainTextToken;

        return response()->json([
            'user'  => $this->formatUser($user),
            'token' => $token,
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/auth/register
    | Body : { name, email, password, password_confirmation, role }
    | Retour : { user, token }
    ──────────────────────────────────────────────────────────*/
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
            'role'                  => 'required|in:student,owner',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => 'active',
        ]);

        $token = $user->createToken('kraya-token')->plainTextToken;

        return response()->json([
            'user'  => $this->formatUser($user),
            'token' => $token,
        ], 201);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/auth/logout
    | Header : Authorization: Bearer {token}
    ──────────────────────────────────────────────────────────*/
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté avec succès.']);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/auth/me
    | Retour : { user }
    ──────────────────────────────────────────────────────────*/
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $this->formatUser($request->user()),
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/auth/demo/{role}
    | Connexion rapide avec un compte de démo
    | Retour : { user, token }
    ──────────────────────────────────────────────────────────*/
    public function demoLogin(string $role): JsonResponse
    {
        if (! in_array($role, ['student', 'owner', 'admin'])) {
            return response()->json(['message' => 'Rôle invalide.'], 422);
        }

        $user = User::where('role', $role)
                    ->where('status', 'active')
                    ->first();

        if (! $user) {
            return response()->json(['message' => 'Compte démo introuvable.'], 404);
        }

        $user->tokens()->delete();
        $token = $user->createToken('kraya-demo-token')->plainTextToken;

        return response()->json([
            'user'  => $this->formatUser($user),
            'token' => $token,
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | Formate un utilisateur pour la réponse JSON
    ──────────────────────────────────────────────────────────*/
    private function formatUser(User $user): array
    {
        return [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'role'       => $user->role,
            'status'     => $user->status,
            'avatar'     => $user->avatarLetter(),
            'first_name' => $user->firstName(),
            'created_at' => $user->created_at?->format('Y-m-d'),
        ];
    }
}
