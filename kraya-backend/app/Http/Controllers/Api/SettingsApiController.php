<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/Api/SettingsApiController.php
 * Description : API Paramètres utilisateur (mot de passe, thème, couleur, logo, son)
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsApiController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | PATCH /api/v1/settings/password
    | Body : { current_password, password, password_confirmation }
    ──────────────────────────────────────────────────────────*/
    public function updatePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Mot de passe mis à jour.']);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/settings/color
    | Body : { color: '#0EA5E9' }
    ──────────────────────────────────────────────────────────*/
    public function updateColor(Request $request): JsonResponse
    {
        $request->validate(['color' => 'required|string|max:20']);
        // Stocké en session ou dans un champ JSON user preferences
        session(['primary_color' => $request->color]);
        return response()->json(['color' => $request->color]);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/settings/theme
    | Body : { theme: 'light' | 'dark' | 'auto' }
    ──────────────────────────────────────────────────────────*/
    public function updateTheme(Request $request): JsonResponse
    {
        $request->validate(['theme' => 'required|in:light,dark,auto']);
        session(['theme' => $request->theme]);
        return response()->json(['theme' => $request->theme]);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/settings/language
    | Body : { lang: 'fr' | 'en' | 'ar' }
    ──────────────────────────────────────────────────────────*/
    public function updateLanguage(Request $request): JsonResponse
    {
        $request->validate(['lang' => 'required|in:fr,en,ar']);
        session(['lang' => $request->lang]);
        app()->setLocale($request->lang);
        return response()->json(['lang' => $request->lang]);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/settings/sound
    | Body : { sound: 'default' | 'chime' | 'bell' | 'pop' | 'none' }
    ──────────────────────────────────────────────────────────*/
    public function updateSound(Request $request): JsonResponse
    {
        $request->validate(['sound' => 'required|in:default,chime,bell,pop,none']);
        session(['notif_sound' => $request->sound]);
        return response()->json(['sound' => $request->sound]);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/settings/logo
    | Body : multipart/form-data { logo: file }
    ──────────────────────────────────────────────────────────*/
    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate(['logo' => 'required|image|mimes:jpeg,png,gif,webp|max:2048']);
        $path = $request->file('logo')->store('logos', 'public');
        $url  = asset('storage/' . $path);
        session(['logo' => $url]);
        return response()->json(['logo_url' => $url]);
    }

    /*──────────────────────────────────────────────────────────
    | DELETE /api/v1/settings/logo
    ──────────────────────────────────────────────────────────*/
    public function removeLogo(): JsonResponse
    {
        session()->forget('logo');
        return response()->json(['message' => 'Logo supprimé.']);
    }
}
