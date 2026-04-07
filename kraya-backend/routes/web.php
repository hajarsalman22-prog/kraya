<?php
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : routes/web.php
 * Description : Déclaration de toutes les routes HTTP de l'application
 */

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;


/*──────────────────────────────────────────────────────────
| Page d'accueil (Landing)
──────────────────────────────────────────────────────────*/
Route::get('/', fn() => view('landing.index'))->name('landing');

/*──────────────────────────────────────────────────────────
| Authentification
──────────────────────────────────────────────────────────*/
Route::middleware('guest')->group(function () {

    // Connexion
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Inscription
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Accès démo rapide (student | owner | admin)
    Route::get('/demo/{role}', [AuthController::class, 'demoLogin'])->name('demo.login');
});

// Déconnexion (utilisateur connecté)
Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth')
     ->name('logout');

/*──────────────────────────────────────────────────────────
| Annonces (CRUD)
| index + show = public
| create / store / edit / update / destroy = auth + role
──────────────────────────────────────────────────────────*/
Route::resource('listings', ListingController::class);

/*──────────────────────────────────────────────────────────
| Réservations
──────────────────────────────────────────────────────────*/
Route::middleware('auth')->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])
         ->name('reservations.store');
});

/*──────────────────────────────────────────────────────────
| Tableau de bord utilisateur
──────────────────────────────────────────────────────────*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');
});

/*──────────────────────────────────────────────────────────
| Paramètres
──────────────────────────────────────────────────────────*/
Route::middleware('auth')->prefix('settings')->name('settings.')->group(function () {

    Route::get('/',        [SettingsController::class, 'index'])->name('index');

    // Sécurité
    Route::patch('/password', [SettingsController::class, 'updatePassword'])->name('password');

    // Apparence
    Route::post('/language', [SettingsController::class, 'updateLanguage'])->name('language');
    Route::post('/theme',    [SettingsController::class, 'updateTheme'])->name('theme');
    Route::post('/color',    [SettingsController::class, 'updateColor'])->name('color');
    Route::post('/logo',     [SettingsController::class, 'uploadLogo'])->name('logo');
    Route::delete('/logo',   [SettingsController::class, 'removeLogo'])->name('logo.remove');

    // Notifications
    Route::post('/sound', [SettingsController::class, 'updateSound'])->name('sound');

    // Données
    Route::post('/data/recover', [SettingsController::class, 'recoverData'])->name('data.recover');
});

/*──────────────────────────────────────────────────────────
| Administration (rôle admin uniquement)
──────────────────────────────────────────────────────────*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');

    // Gestion utilisateurs
    Route::patch('/users/{user}/toggle-ban', [AdminController::class, 'toggleBan'])
         ->name('users.toggle-ban');

    // Gestion annonces
    Route::delete('/listings/{listing}', [AdminController::class, 'destroyListing'])
         ->name('listings.destroy');

    // Gestion réservations
    Route::patch('/reservations/{reservation}', [AdminController::class, 'updateReservation'])
         ->name('reservations.update');
});

