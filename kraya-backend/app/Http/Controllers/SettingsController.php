<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/SettingsController.php
 * Description : Gestion des paramètres utilisateur
 *               (mot de passe, langue, thème, couleur, logo, son, données)
 */

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /** Préréglages de couleur disponibles (identiques au JS d'origine). */
    private const COLOR_PRESETS = [
        ['name' => 'Sky Blue', 'value' => '#0EA5E9'],
        ['name' => 'Ocean',    'value' => '#0284C7'],
        ['name' => 'Teal',     'value' => '#0D9488'],
        ['name' => 'Emerald',  'value' => '#059669'],
        ['name' => 'Violet',   'value' => '#7C3AED'],
        ['name' => 'Rose',     'value' => '#E11D48'],
        ['name' => 'Amber',    'value' => '#D97706'],
        ['name' => 'Indigo',   'value' => '#4F46E5'],
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /*──────────────────────────────────────────────────────────
    | GET /settings  — Page paramètres
    ──────────────────────────────────────────────────────────*/
    public function index(Request $request): View
    {
        $tab         = $request->get('tab', 'security');
        $colorPresets = self::COLOR_PRESETS;

        return view('settings.index', compact('tab', 'colorPresets'));
    }

    /*──────────────────────────────────────────────────────────
    | PATCH /settings/password  — Changer le mot de passe
    ──────────────────────────────────────────────────────────*/
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('settings.index', ['tab' => 'security'])
                         ->with('success', __('toast.passUpdated'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /settings/language  — Changer la langue
    ──────────────────────────────────────────────────────────*/
    public function updateLanguage(Request $request): RedirectResponse
    {
        $request->validate(['lang' => 'required|in:fr,en,ar']);
        session(['lang' => $request->lang]);
        app()->setLocale($request->lang);

        return back()->with('success', __('toast.saved'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /settings/theme  — Changer le thème (light/dark/auto)
    ──────────────────────────────────────────────────────────*/
    public function updateTheme(Request $request): RedirectResponse
    {
        $request->validate(['theme' => 'required|in:light,dark,auto']);
        session(['theme' => $request->theme]);

        return back()->with('success', __('toast.saved'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /settings/color  — Changer la couleur principale
    ──────────────────────────────────────────────────────────*/
    public function updateColor(Request $request): RedirectResponse
    {
        $request->validate(['color' => 'required|string|max:20']);
        session(['primary_color' => $request->color]);

        return back()->with('success', __('toast.saved'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /settings/logo  — Télécharger un logo personnalisé
    ──────────────────────────────────────────────────────────*/
    public function uploadLogo(Request $request): RedirectResponse
    {
        $request->validate(['logo' => 'required|image|mimes:jpeg,png,gif,webp|max:2048']);

        $path = $request->file('logo')->store('logos', 'public');
        session(['logo' => asset('storage/' . $path)]);

        return back()->with('success', __('toast.saved'));
    }

    /*──────────────────────────────────────────────────────────
    | DELETE /settings/logo  — Supprimer le logo personnalisé
    ──────────────────────────────────────────────────────────*/
    public function removeLogo(): RedirectResponse
    {
        session()->forget('logo');

        return back()->with('success', __('toast.deleted'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /settings/sound  — Changer la sonnerie de notification
    ──────────────────────────────────────────────────────────*/
    public function updateSound(Request $request): RedirectResponse
    {
        $request->validate(['sound' => 'required|in:default,chime,bell,pop,none']);
        session(['notif_sound' => $request->sound]);

        return back()->with('success', __('toast.saved'));
    }

    /*──────────────────────────────────────────────────────────
    | POST /settings/data/recover  — Récupérer les données de démo
    ──────────────────────────────────────────────────────────*/
    public function recoverData(): RedirectResponse
    {
        // En production : restaurer depuis une sauvegarde ou seed
        return back()->with('success', __('settings.data.recover'));
    }
}
