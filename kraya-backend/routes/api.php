<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : routes/api.php
 * Description : Routes de l'API REST (JSON) — consommées par le frontend React/Vue
 *
 * Base URL : /api/v1/...
 * Auth     : Laravel Sanctum (token Bearer)
 */

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ListingApiController;
use App\Http\Controllers\Api\ReservationApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\SettingsApiController;
use Illuminate\Support\Facades\Route;

/*──────────────────────────────────────────────────────────────────
| Groupe versionné /api/v1
──────────────────────────────────────────────────────────────────*/
Route::prefix('v1')->group(function () {

    /*── Auth (public) ─────────────────────────────────────────────*/
    Route::prefix('auth')->group(function () {
        Route::post('/login',    [AuthApiController::class, 'login']);
        Route::post('/register', [AuthApiController::class, 'register']);
        Route::get('/demo/{role}', [AuthApiController::class, 'demoLogin']);
    });

    /*── Annonces (lecture publique) ───────────────────────────────*/
    Route::get('/listings',          [ListingApiController::class, 'index']);
    Route::get('/listings/{listing}', [ListingApiController::class, 'show']);

    /*── Routes protégées par Sanctum ──────────────────────────────*/
    Route::middleware('auth:sanctum')->group(function () {

        /*── Auth (déconnexion) ────────────────────────────────────*/
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);
        Route::get('/auth/me',      [AuthApiController::class, 'me']);

        /*── Annonces (écriture : owner / admin) ──────────────────*/
        Route::middleware('role:owner,admin')->group(function () {
            Route::post('/listings',               [ListingApiController::class, 'store']);
            Route::put('/listings/{listing}',      [ListingApiController::class, 'update']);
            Route::delete('/listings/{listing}',   [ListingApiController::class, 'destroy']);
        });

        /*── Réservations ─────────────────────────────────────────*/
        Route::post('/reservations', [ReservationApiController::class, 'store']);

        /*── Tableau de bord ──────────────────────────────────────*/
        Route::get('/dashboard/listings',     [DashboardApiController::class, 'listings']);
        Route::get('/dashboard/reservations', [DashboardApiController::class, 'reservations']);

        /*── Paramètres ───────────────────────────────────────────*/
        Route::patch('/settings/password', [SettingsApiController::class, 'updatePassword']);
        Route::post('/settings/color',     [SettingsApiController::class, 'updateColor']);
        Route::post('/settings/theme',     [SettingsApiController::class, 'updateTheme']);
        Route::post('/settings/language',  [SettingsApiController::class, 'updateLanguage']);
        Route::post('/settings/sound',     [SettingsApiController::class, 'updateSound']);
        Route::post('/settings/logo',      [SettingsApiController::class, 'uploadLogo']);
        Route::delete('/settings/logo',    [SettingsApiController::class, 'removeLogo']);

        /*── Administration (admin seulement) ─────────────────────*/
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('/stats',                              [AdminApiController::class, 'stats']);
            Route::get('/users',                              [AdminApiController::class, 'users']);
            Route::get('/listings',                           [AdminApiController::class, 'listings']);
            Route::get('/reservations',                       [AdminApiController::class, 'reservations']);
            Route::patch('/users/{user}/toggle-ban',          [AdminApiController::class, 'toggleBan']);
            Route::delete('/listings/{listing}',              [AdminApiController::class, 'destroyListing']);
            Route::patch('/reservations/{reservation}/status',[AdminApiController::class, 'updateReservation']);
        });
    });
});
