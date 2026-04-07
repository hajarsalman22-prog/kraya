<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/DashboardController.php
 * Description : Tableau de bord utilisateur (mes annonces + mes réservations)
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*──────────────────────────────────────────────────────────
    | GET /dashboard  — Tableau de bord
    ──────────────────────────────────────────────────────────*/
    public function index(Request $request): View
    {
        $user = auth()->user();
        $tab  = $request->get('tab', 'listings');

        // Mes annonces (si propriétaire ou admin)
        $myListings = $user->listings()->latest()->get();

        // Mes réservations (si étudiant)
        $myReservations = $user->reservations()
                               ->with('listing')
                               ->latest()
                               ->get();

        return view('dashboard.index', compact('tab', 'myListings', 'myReservations'));
    }
}
