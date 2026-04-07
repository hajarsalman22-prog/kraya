<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/Api/ReservationApiController.php
 * Description : API pour soumettre une demande de réservation
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationApiController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | POST /api/v1/reservations
    | Body : { listing_id, date, message }
    | Retour : { data: reservation }
    ──────────────────────────────────────────────────────────*/
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'date'       => 'required|date|after_or_equal:today',
            'message'    => 'required|string|max:1000',
        ]);

        $reservation = Reservation::create([
            'user_id'    => $request->user()->id,
            'listing_id' => $validated['listing_id'],
            'status'     => 'pending',
            'date'       => $validated['date'],
            'message'    => $validated['message'],
        ]);

        return response()->json([
            'message' => 'Demande de réservation envoyée.',
            'data'    => [
                'id'         => $reservation->id,
                'listing_id' => $reservation->listing_id,
                'status'     => $reservation->status,
                'date'       => $reservation->date?->format('Y-m-d'),
                'message'    => $reservation->message,
                'created_at' => $reservation->created_at?->format('Y-m-d'),
            ],
        ], 201);
    }
}
