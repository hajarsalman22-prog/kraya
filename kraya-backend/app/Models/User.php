<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Models/User.php
 * Description : Modèle Eloquent pour les utilisateurs (student | owner | admin)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /*──────────────────────────────────────────────────────────
    | Champs autorisés à l'assignation de masse
    ──────────────────────────────────────────────────────────*/
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',    // student | owner | admin
        'status',  // active | banned
    ];

    /*──────────────────────────────────────────────────────────
    | Champs cachés (jamais sérialisés)
    ──────────────────────────────────────────────────────────*/
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*──────────────────────────────────────────────────────────
    | Casts automatiques
    ──────────────────────────────────────────────────────────*/
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    /*──────────────────────────────────────────────────────────
    | Relations
    ──────────────────────────────────────────────────────────*/

    /**
     * Annonces publiées par cet utilisateur (si rôle owner/admin).
     */
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class, 'owner_id');
    }

    /**
     * Réservations soumises par cet utilisateur.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /*──────────────────────────────────────────────────────────
    | Méthodes utilitaires
    ──────────────────────────────────────────────────────────*/

    /** Vérifie si l'utilisateur est administrateur. */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Vérifie si l'utilisateur est propriétaire. */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /** Vérifie si l'utilisateur est banni. */
    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    /** Première lettre du nom (pour l'avatar). */
    public function avatarLetter(): string
    {
        return strtoupper(mb_substr($this->name, 0, 1));
    }

    /** Prénom uniquement (première partie du nom complet). */
    public function firstName(): string
    {
        return explode(' ', $this->name)[0];
    }
}
