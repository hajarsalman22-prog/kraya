<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : database/migrations/2026_01_01_000003_create_reservations_table.php
 * Description : Migration de la table des demandes de réservation
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('listing_id')
                  ->constrained('listings')
                  ->cascadeOnDelete();

            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->date('date');
            $table->text('message');

            $table->timestamps();

            // Index pour les filtres admin
            $table->index('status');
            $table->index(['user_id', 'listing_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
