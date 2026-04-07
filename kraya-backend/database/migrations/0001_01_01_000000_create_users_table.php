<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : database/migrations/2026_01_01_000001_create_users_table.php
 * Description : Migration de la table des utilisateurs
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role',   ['student', 'owner', 'admin'])->default('student');
            $table->enum('status', ['active', 'banned'])->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
