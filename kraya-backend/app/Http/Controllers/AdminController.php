<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Http/Controllers/AdminController.php
 * Description : Panneau d'administration (stats, ban/unban, suppression, approbation)
 */

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /*──────────────────────────────────────────────────────────
    | GET /admin  — Panneau principal (onglets)
    ──────────────────────────────────────────────────────────*/
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'stats');

        $stats = [
            'users'        => User::count(),
            'listings'     => Listing::count(),
            'reservations' => Reservation::count(),
            'pending'      => Reservation::where('status', 'pending')->count(),
        ];

        $users        = User::latest()->get();
        $listings     = Listing::with('owner')->latest()->get();
        $reservations = Reservation::with(['user', 'listing'])->latest()->get();

        return view('admin.index', compact('tab', 'stats', 'users', 'listings', 'reservations'));
    }

    /*──────────────────────────────────────────────────────────
    | PATCH /admin/users/{user}/toggle-ban  — Bannir / Débannir
    ──────────────────────────────────────────────────────────*/
    public function toggleBan(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Impossible de bannir un administrateur.');
        }

        $user->update([
            'status' => $user->isBanned() ? 'active' : 'banned',
        ]);

        return back()->with('success', __('toast.updated'));
    }

    /*──────────────────────────────────────────────────────────
    | DELETE /admin/listings/{listing}  — Supprimer une annonce
    ──────────────────────────────────────────────────────────*/
    public function destroyListing(Listing $listing): RedirectResponse
    {
        $listing->delete();

        return back()->with('success', __('toast.deleted'));
    }

    /*──────────────────────────────────────────────────────────
    | PATCH /admin/reservations/{reservation}  — Approuver/Rejeter
    ──────────────────────────────────────────────────────────*/
    public function updateReservation(Request $request, Reservation $reservation): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $reservation->update(['status' => $request->status]);

        return back()->with('success', __('toast.updated'));
    }
}
