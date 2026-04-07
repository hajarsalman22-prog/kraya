<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/Api/AdminApiController.php
 * Description : API Administration — stats, gestion users/listings/reservations
 *               Accès réservé au rôle admin
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminApiController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | GET /api/v1/admin/stats
    | Retour : { users, listings, reservations, pending }
    ──────────────────────────────────────────────────────────*/
    public function stats(): JsonResponse
    {
        return response()->json([
            'users'        => User::count(),
            'listings'     => Listing::count(),
            'reservations' => Reservation::count(),
            'pending'      => Reservation::where('status', 'pending')->count(),
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/admin/users
    | Retour : { data: [users] }
    ──────────────────────────────────────────────────────────*/
    public function users(): JsonResponse
    {
        $users = User::latest()->get()->map(fn($u) => [
            'id'         => $u->id,
            'name'       => $u->name,
            'email'      => $u->email,
            'role'       => $u->role,
            'status'     => $u->status,
            'avatar'     => $u->avatarLetter(),
            'created_at' => $u->created_at?->format('Y-m-d'),
        ]);

        return response()->json(['data' => $users]);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/admin/listings
    | Retour : { data: [listings] }
    ──────────────────────────────────────────────────────────*/
    public function listings(): JsonResponse
    {
        $listings = Listing::with('owner:id,name')->latest()->get()->map(fn($l) => [
            'id'        => $l->id,
            'title'     => $l->title,
            'city'      => $l->city,
            'price'     => $l->price,
            'type'      => $l->type,
            'type_icon' => $l->typeIcon(),
            'available' => $l->available,
            'color'     => $l->color,
            'owner'     => $l->owner ? ['id' => $l->owner->id, 'name' => $l->owner->name] : null,
        ]);

        return response()->json(['data' => $listings]);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/admin/reservations
    | Retour : { data: [reservations] }
    ──────────────────────────────────────────────────────────*/
    public function reservations(): JsonResponse
    {
        $reservations = Reservation::with(['user:id,name', 'listing:id,title'])->latest()->get()->map(fn($r) => [
            'id'      => $r->id,
            'status'  => $r->status,
            'date'    => $r->date?->format('Y-m-d'),
            'message' => $r->message,
            'user'    => $r->user    ? ['id' => $r->user->id,    'name' => $r->user->name]    : null,
            'listing' => $r->listing ? ['id' => $r->listing->id, 'title' => $r->listing->title] : null,
        ]);

        return response()->json(['data' => $reservations]);
    }

    /*──────────────────────────────────────────────────────────
    | PATCH /api/v1/admin/users/{user}/toggle-ban
    | Retour : { message, user }
    ──────────────────────────────────────────────────────────*/
    public function toggleBan(User $user): JsonResponse
    {
        if ($user->isAdmin()) {
            return response()->json(['message' => 'Impossible de bannir un administrateur.'], 403);
        }

        $user->update(['status' => $user->isBanned() ? 'active' : 'banned']);

        return response()->json([
            'message' => 'Statut mis à jour.',
            'status'  => $user->fresh()->status,
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | DELETE /api/v1/admin/listings/{listing}
    | Retour : { message }
    ──────────────────────────────────────────────────────────*/
    public function destroyListing(Listing $listing): JsonResponse
    {
        $listing->delete();
        return response()->json(['message' => 'Annonce supprimée.']);
    }

    /*──────────────────────────────────────────────────────────
    | PATCH /api/v1/admin/reservations/{reservation}/status
    | Body : { status: 'approved' | 'rejected' }
    | Retour : { message, status }
    ──────────────────────────────────────────────────────────*/
    public function updateReservation(Request $request, Reservation $reservation): JsonResponse
    {
        $request->validate(['status' => 'required|in:approved,rejected']);
        $reservation->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Réservation mise à jour.',
            'status'  => $reservation->fresh()->status,
        ]);
    }
}
