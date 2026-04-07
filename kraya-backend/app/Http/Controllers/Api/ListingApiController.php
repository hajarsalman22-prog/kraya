<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/Api/ListingApiController.php
 * Description : API CRUD des annonces — réponses JSON paginées
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListingApiController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | GET /api/v1/listings
    | Paramètres query : city, max_price, type, per_page
    | Retour : { data: [...], meta: { total, current_page, ... } }
    ──────────────────────────────────────────────────────────*/
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->get('per_page', 12), 50);

        $listings = Listing::query()
            ->byCity($request->city)
            ->byMaxPrice($request->max_price ? (int) $request->max_price : null)
            ->byType($request->type)
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'data' => $listings->map(fn($l) => $this->formatListing($l)),
            'meta' => [
                'total'        => $listings->total(),
                'per_page'     => $listings->perPage(),
                'current_page' => $listings->currentPage(),
                'last_page'    => $listings->lastPage(),
            ],
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | GET /api/v1/listings/{id}
    | Retour : { data: listing }
    ──────────────────────────────────────────────────────────*/
    public function show(Listing $listing): JsonResponse
    {
        return response()->json([
            'data' => $this->formatListing($listing, full: true),
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | POST /api/v1/listings
    | Body : { title, city, price, type, desc, amenities, color }
    | Retour : { data: listing }
    ──────────────────────────────────────────────────────────*/
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'city'      => 'required|string|max:100',
            'price'     => 'required|integer|min:500|max:200000',
            'type'      => 'required|in:studio,room,apartment,coloc',
            'desc'      => 'required|string|max:2000',
            'amenities' => 'nullable|string|max:500',
            'color'     => 'nullable|string|max:20',
        ]);

        $amenities = array_values(array_filter(
            array_map('trim', explode(',', $validated['amenities'] ?? ''))
        ));

        $listing = Listing::create([
            'title'     => $validated['title'],
            'city'      => $validated['city'],
            'price'     => $validated['price'],
            'type'      => $validated['type'],
            'desc'      => $validated['desc'],
            'amenities' => $amenities,
            'color'     => $validated['color'] ?? '#0EA5E9',
            'available' => true,
            'rating'    => 4.5,
            'owner_id'  => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Annonce publiée avec succès.',
            'data'    => $this->formatListing($listing),
        ], 201);
    }

    /*──────────────────────────────────────────────────────────
    | PUT /api/v1/listings/{id}
    | Retour : { data: listing }
    ──────────────────────────────────────────────────────────*/
    public function update(Request $request, Listing $listing): JsonResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $listing->owner_id !== $user->id) {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        $validated = $request->validate([
            'title'     => 'sometimes|string|max:255',
            'city'      => 'sometimes|string|max:100',
            'price'     => 'sometimes|integer|min:500|max:200000',
            'type'      => 'sometimes|in:studio,room,apartment,coloc',
            'desc'      => 'sometimes|string|max:2000',
            'amenities' => 'nullable|string|max:500',
            'color'     => 'nullable|string|max:20',
            'available' => 'sometimes|boolean',
        ]);

        if (isset($validated['amenities'])) {
            $validated['amenities'] = array_values(array_filter(
                array_map('trim', explode(',', $validated['amenities']))
            ));
        }

        $listing->update($validated);

        return response()->json([
            'message' => 'Annonce mise à jour.',
            'data'    => $this->formatListing($listing->fresh()),
        ]);
    }

    /*──────────────────────────────────────────────────────────
    | DELETE /api/v1/listings/{id}
    | Retour : { message }
    ──────────────────────────────────────────────────────────*/
    public function destroy(Request $request, Listing $listing): JsonResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $listing->owner_id !== $user->id) {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        $listing->delete();

        return response()->json(['message' => 'Annonce supprimée.']);
    }

    /*──────────────────────────────────────────────────────────
    | Formateur interne
    ──────────────────────────────────────────────────────────*/
    private function formatListing(Listing $l, bool $full = false): array
    {
        $base = [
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
            'owner_id'  => $l->owner_id,
        ];

        if ($full) {
            $base['desc']       = $l->desc;
            $base['created_at'] = $l->created_at?->format('Y-m-d');
        }

        return $base;
    }
}
