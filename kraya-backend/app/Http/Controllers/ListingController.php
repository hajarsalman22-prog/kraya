<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/ListingController.php
 * Description : CRUD complet des annonces de logement
 */

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    /*──────────────────────────────────────────────────────────
    | Middleware : seuls les utilisateurs connectés peuvent
    | créer / modifier / supprimer des annonces.
    | index et show sont publics.
    ──────────────────────────────────────────────────────────*/
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
        $this->middleware('role:owner,admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /*──────────────────────────────────────────────────────────
    | GET /listings  — Liste paginée avec filtres
    ──────────────────────────────────────────────────────────*/
    public function index(Request $request): View
    {
        $listings = Listing::query()
            ->byCity($request->city)
            ->byMaxPrice($request->max_price ? (int) $request->max_price : null)
            ->byType($request->type)
            ->latest()
            ->paginate(12);

        return view('listings.index', compact('listings'));
    }

    /*──────────────────────────────────────────────────────────
    | GET /listings/create  — Formulaire de création
    ──────────────────────────────────────────────────────────*/
    public function create(): View
    {
        return view('listings.create');
    }

    /*──────────────────────────────────────────────────────────
    | POST /listings  — Enregistrement d'une nouvelle annonce
    ──────────────────────────────────────────────────────────*/
    public function store(Request $request): RedirectResponse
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

        // Convertit la chaîne CSV en tableau JSON
        $amenities = array_values(array_filter(
            array_map('trim', explode(',', $validated['amenities'] ?? ''))
        ));

        Listing::create([
            'title'     => $validated['title'],
            'city'      => $validated['city'],
            'price'     => $validated['price'],
            'type'      => $validated['type'],
            'desc'      => $validated['desc'],
            'amenities' => $amenities,
            'color'     => $validated['color'] ?? '#0EA5E9',
            'available' => true,
            'rating'    => 4.5,
            'owner_id'  => auth()->id(),
        ]);

        return redirect()->route('dashboard')
                         ->with('success', __('toast.added'));
    }

    /*──────────────────────────────────────────────────────────
    | GET /listings/{listing}  — Détail d'une annonce
    ──────────────────────────────────────────────────────────*/
    public function show(Listing $listing): View
    {
        return view('listings.show', compact('listing'));
    }

    /*──────────────────────────────────────────────────────────
    | GET /listings/{listing}/edit  — Formulaire d'édition
    ──────────────────────────────────────────────────────────*/
    public function edit(Listing $listing): View
    {
        // Un propriétaire ne peut modifier que ses propres annonces
        if (! auth()->user()->isAdmin() && $listing->owner_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        return view('listings.edit', compact('listing'));
    }

    /*──────────────────────────────────────────────────────────
    | PUT /listings/{listing}  — Mise à jour d'une annonce
    ──────────────────────────────────────────────────────────*/
    public function update(Request $request, Listing $listing): RedirectResponse
    {
        if (! auth()->user()->isAdmin() && $listing->owner_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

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

        $listing->update([
            'title'     => $validated['title'],
            'city'      => $validated['city'],
            'price'     => $validated['price'],
            'type'      => $validated['type'],
            'desc'      => $validated['desc'],
            'amenities' => $amenities,
            'color'     => $validated['color'] ?? $listing->color,
        ]);

        return redirect()->route('dashboard')
                         ->with('success', __('toast.updated'));
    }

    /*──────────────────────────────────────────────────────────
    | DELETE /listings/{listing}  — Suppression d'une annonce
    ──────────────────────────────────────────────────────────*/
    public function destroy(Listing $listing): RedirectResponse
    {
        if (! auth()->user()->isAdmin() && $listing->owner_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $listing->delete();

        return redirect()->route('dashboard')
                         ->with('success', __('toast.deleted'));
    }
}
