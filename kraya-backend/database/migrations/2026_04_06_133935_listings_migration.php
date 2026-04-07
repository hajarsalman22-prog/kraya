<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : database/migrations/2026_01_01_000002_create_listings_table.php
 * Description : Migration de la table des annonces de logement
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('city');
            $table->unsignedInteger('price');               // MAD/mois
            $table->enum('type', ['studio','room','apartment','coloc']);
            $table->text('desc');
            $table->json('amenities')->nullable();          // ["WiFi","Meublé",...]
            $table->string('color', 20)->default('#0EA5E9');// couleur hex de la carte
            $table->boolean('available')->default(true);
            $table->decimal('rating', 3, 1)->default(4.5); // 0.0 – 5.0

            $table->foreignId('owner_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();

            // Index utiles pour les filtres de recherche
            $table->index('city');
            $table->index('type');
            $table->index('price');
            $table->index('available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
