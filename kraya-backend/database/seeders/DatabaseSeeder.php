<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : database/seeders/DatabaseSeeder.php
 * Description : Peuplement de la base avec les données de démo
 *               (utilisateurs, annonces, réservations)
 *
 * Exécution : php artisan db:seed
 */

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*──────────────────────────────────────────────────────────
        | 1. Utilisateurs de démo
        ──────────────────────────────────────────────────────────*/
        $admin = User::create([
            'name'     => 'Admin KRAYA',
            'email'    => 'admin@kraya.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'status'   => 'active',
        ]);

        $student = User::create([
            'name'     => 'Mohamed Salman',
            'email'    => 'student@kraya.ma',
            'password' => Hash::make('password'),
            'role'     => 'student',
            'status'   => 'active',
        ]);

        $owner = User::create([
            'name'     => 'Hajar Benali',
            'email'    => 'owner@kraya.ma',
            'password' => Hash::make('password'),
            'role'     => 'owner',
            'status'   => 'active',
        ]);

        User::create([
            'name'     => 'Yassine El Amrani',
            'email'    => 'yassine@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'student',
            'status'   => 'active',
        ]);

        User::create([
            'name'     => 'Nadia Chraibi',
            'email'    => 'nadia@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'student',
            'status'   => 'banned',
        ]);

        /*──────────────────────────────────────────────────────────
        | 2. Annonces de logement
        ──────────────────────────────────────────────────────────*/
        $listing1 = Listing::create([
            'title'     => 'Studio moderne centre-ville',
            'city'      => 'Casablanca',
            'price'     => 15000,
            'type'      => 'studio',
            'available' => true,
            'owner_id'  => $owner->id,
            'rating'    => 4.8,
            'desc'      => 'Beau studio entièrement meublé au cœur de Casablanca. Proche de toutes commodités et transports. Idéal pour étudiant sérieux.',
            'amenities' => ['WiFi','Meublé','Eau chaude','Sécurité 24h'],
            'color'     => '#0EA5E9',
        ]);

        $listing2 = Listing::create([
            'title'     => 'Chambre lumineuse en colocation',
            'city'      => 'Rabat',
            'price'     => 9000,
            'type'      => 'room',
            'available' => true,
            'owner_id'  => $owner->id,
            'rating'    => 4.5,
            'desc'      => 'Chambre dans un appartement partagé avec 2 autres étudiantes. Ambiance conviviale et quartier calme, proche faculté.',
            'amenities' => ['WiFi','Cuisine équipée','Laverie','Balcon'],
            'color'     => '#10B981',
        ]);

        $listing3 = Listing::create([
            'title'     => 'Appartement T2 résidence étudiante',
            'city'      => 'Fès',
            'price'     => 22000,
            'type'      => 'apartment',
            'available' => true,
            'owner_id'  => $owner->id,
            'rating'    => 4.2,
            'desc'      => 'Grand appartement T2 dans résidence sécurisée. Toutes charges incluses. À 5 min à pied de l\'université.',
            'amenities' => ['WiFi','Parking','Piscine','Salle de sport'],
            'color'     => '#8B5CF6',
        ]);

        Listing::create([
            'title'     => 'Studio cosy proche université',
            'city'      => 'Marrakech',
            'price'     => 11000,
            'type'      => 'studio',
            'available' => false,
            'owner_id'  => $owner->id,
            'rating'    => 4.7,
            'desc'      => 'Studio chaleureux entièrement rénové. 5 minutes à pied de l\'université. Quartier étudiant animé.',
            'amenities' => ['WiFi','Meublé','Eau chaude'],
            'color'     => '#F59E0B',
        ]);

        Listing::create([
            'title'     => 'Colocation mixte 3 chambres',
            'city'      => 'Agadir',
            'price'     => 8000,
            'type'      => 'coloc',
            'available' => true,
            'owner_id'  => $owner->id,
            'rating'    => 4.3,
            'desc'      => 'Grande maison partagée avec jardin. 3 chambres disponibles. Ambiance estudiantine et conviviale.',
            'amenities' => ['WiFi','Jardin','BBQ','Parking'],
            'color'     => '#EF4444',
        ]);

        Listing::create([
            'title'     => 'Appartement vue mer',
            'city'      => 'Tanger',
            'price'     => 18000,
            'type'      => 'apartment',
            'available' => true,
            'owner_id'  => $owner->id,
            'rating'    => 4.9,
            'desc'      => 'Magnifique appartement avec vue imprenable sur la mer. Entièrement équipé. Idéal pour 2 étudiants.',
            'amenities' => ['WiFi','Vue mer','Meublé','Climatisation'],
            'color'     => '#06B6D4',
        ]);

        /*──────────────────────────────────────────────────────────
        | 3. Réservations de démo
        ──────────────────────────────────────────────────────────*/
        Reservation::create([
            'user_id'    => $student->id,
            'listing_id' => $listing1->id,
            'status'     => 'pending',
            'date'       => '2026-04-01',
            'message'    => 'Je suis intéressé par ce studio, disponible dès le 1er avril.',
        ]);

        Reservation::create([
            'user_id'    => $student->id,
            'listing_id' => $listing3->id,
            'status'     => 'approved',
            'date'       => '2026-03-15',
            'message'    => 'Bonjour, je souhaite réserver pour le semestre prochain.',
        ]);

        Reservation::create([
            'user_id'    => $student->id,
            'listing_id' => $listing2->id,
            'status'     => 'rejected',
            'date'       => '2026-03-20',
            'message'    => 'Intéressé par la chambre disponible.',
        ]);
    }
}
