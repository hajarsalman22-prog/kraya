<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : app/Models/Listing.php
 * Description : Modèle Eloquent pour les annonces de logement
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Listing extends Model
{
    /*──────────────────────────────────────────────────────────
    | Champs autorisés à l'assignation de masse
    ──────────────────────────────────────────────────────────*/
    protected $fillable = [
        'title',
        'city',
        'price',
        'type',       // studio | room | apartment | coloc
        'desc',
        'amenities',  // stocké en JSON (ex: ["WiFi","Meublé","Parking"])
        'color',      // couleur hex de la carte (#0EA5E9)
        'available',  // boolean
        'rating',     // float 0-5
        'owner_id',
    ];

    /*──────────────────────────────────────────────────────────
    | Casts automatiques
    ──────────────────────────────────────────────────────────*/
    protected $casts = [
        'amenities' => 'array',
        'available' => 'boolean',
        'rating'    => 'float',
        'price'     => 'integer',
    ];

    /*──────────────────────────────────────────────────────────
    | Relations
    ──────────────────────────────────────────────────────────*/

    /**
     * Propriétaire de l'annonce (User de rôle 'owner' ou 'admin').
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Réservations associées à cette annonce.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /*──────────────────────────────────────────────────────────
    | Accesseurs / Mutateurs
    ──────────────────────────────────────────────────────────*/

    /**
     * Retourne les équipements sous forme de Collection Laravel.
     * Utilisé dans les vues pour : $listing->amenities_array->take(3)
     */
    public function getAmenitiesArrayAttribute(): Collection
    {
        return collect($this->amenities ?? []);
    }

    /**
     * Accepte une chaîne CSV ("WiFi, Meublé") et la convertit en tableau
     * avant de la sauvegarder en JSON.
     */
    public function setAmenitiesStringAttribute(string $value): void
    {
        $this->attributes['amenities'] = json_encode(
            array_values(array_filter(array_map('trim', explode(',', $value))))
        );
    }

    /*──────────────────────────────────────────────────────────
    | Méthodes utilitaires
    ──────────────────────────────────────────────────────────*/

    /**
     * Retourne l'emoji correspondant au type de logement.
     */
    public function typeIcon(): string
    {
        return match($this->type) {
            'studio'    => '🏠',
            'room'      => '🛏️',
            'apartment' => '🏢',
            'coloc'     => '👥',
            default     => '🏠',
        };
    }

    /*──────────────────────────────────────────────────────────
    | Scopes de requête
    ──────────────────────────────────────────────────────────*/

    /**
     * Filtre par ville (recherche partielle, insensible à la casse).
     */
    public function scopeByCity($query, ?string $city)
    {
        if ($city) {
            $query->where(function ($q) use ($city) {
                $q->where('city', 'LIKE', "%{$city}%")
                  ->orWhere('title', 'LIKE', "%{$city}%");
            });
        }
        return $query;
    }

    /**
     * Filtre par prix maximum.
     */
    public function scopeByMaxPrice($query, ?int $maxPrice)
    {
        if ($maxPrice) {
            $query->where('price', '<=', $maxPrice);
        }
        return $query;
    }

    /**
     * Filtre par type (all = tous les types).
     */
    public function scopeByType($query, ?string $type)
    {
        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }
        return $query;
    }
}
