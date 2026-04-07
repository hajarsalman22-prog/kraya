<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/Api/DashboardApiController.php
 * Description : API Tableau de bord — retourne les données propres à l'utilisateur connecté
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | GET /api/v1/dashboard/listings
    | Retour : { data: [listings de l'utilisateur connecté] }
    ──────────────────────────────────────────────────────────*/
    public function listings(Request $request): JsonResponse
    {
        $listings = $request->user()
            ->listings()
            ->latest()
            ->get()
            ->map(fn($l) => [
                'id'        => $l->id,
                'title'     => $l->title,
                'city'      => $l->city,
                'price'     => $l->price,
                'type'      => $l->type,
                'type_icon' => $l->typeIcon(),
                'available' => $l->available,
                'rating'    => $l->rating,
                'color'     => $l->color,
                'amenities' => $l->amenities ?? [],
                'created_at'=> $l->created_at?->format('Y-m-d'),
            ]);

        return response()->json(['data' => $listings]);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/dashboard/reservations
    | Retour : { data: [réservations de l'utilisateur connecté] }
    ──────────────────────────────────────────────────────────*/
    public function reservations(Request $request): JsonResponse
    {
        $reservations = $request->user()
            ->reservations()
            ->with('listing:id,title,city,color,type')
            ->latest()
            ->get()
            ->map(fn($r) => [
                'id'      => $r->id,
                'status'  => $r->status,
                'date'    => $r->date?->format('Y-m-d'),
                'message' => $r->message,
                'listing' => $r->listing ? [
                    'id'    => $r->listing->id,
                    'title' => $r->listing->title,
                    'city'  => $r->listing->city,
                    'color' => $r->listing->color,
                    'type'  => $r->listing->type,
                ] : null,
            ]);

        return response()->json(['data' => $reservations]);
    }
}
