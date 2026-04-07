<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/ReservationController.php
 * Description : Gestion des demandes de réservation (création uniquement côté étudiant)
 */

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*──────────────────────────────────────────────────────────
    | POST /reservations  — Soumettre une demande de réservation
    ──────────────────────────────────────────────────────────*/
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'date'       => 'required|date|after_or_equal:today',
            'message'    => 'required|string|max:1000',
        ]);

        Reservation::create([
            'user_id'    => auth()->id(),
            'listing_id' => $validated['listing_id'],
            'status'     => 'pending',
            'date'       => $validated['date'],
            'message'    => $validated['message'],
        ]);

        return redirect()
            ->route('listings.show', $validated['listing_id'])
            ->with('reservation_sent', true);
    }
}
