<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Models/Reservation.php
 * Description : Modèle Eloquent pour les demandes de réservation
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    /*──────────────────────────────────────────────────────────
    | Champs autorisés à l'assignation de masse
    ──────────────────────────────────────────────────────────*/
    protected $fillable = [
        'user_id',
        'listing_id',
        'status',   // pending | approved | rejected
        'date',     // date souhaitée d'entrée
        'message',  // message du candidat au propriétaire
    ];

    /*──────────────────────────────────────────────────────────
    | Casts automatiques
    ──────────────────────────────────────────────────────────*/
    protected $casts = [
        'date' => 'date',
    ];

    /*──────────────────────────────────────────────────────────
    | Relations
    ──────────────────────────────────────────────────────────*/

    /**
     * Étudiant ayant soumis la réservation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Annonce concernée par la réservation.
     */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    /*──────────────────────────────────────────────────────────
    | Méthodes utilitaires
    ──────────────────────────────────────────────────────────*/

    /** Vérifie si la réservation est encore en attente. */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /** Vérifie si la réservation a été approuvée. */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /** Retourne la classe badge correspondant au statut. */
    public function badgeClass(): string
    {
        return match($this->status) {
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            default    => 'badge-warning',
        };
    }
}
