<?php

use Illuminate\Support\Facades\Route;

// ========== ADMIN ==========
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PlatController as AdminPlatController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Admin\CommandeController as AdminCommandeController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\PaiementController as AdminPaiementController;

// ========== MANAGER ==========
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Manager\PlatController as ManagerPlatController;
use App\Http\Controllers\Manager\TableController as ManagerTableController;
use App\Http\Controllers\Manager\CommandeController as ManagerCommandeController;
use App\Http\Controllers\Manager\ReservationController as ManagerReservationController;
use App\Http\Controllers\Manager\PaiementController as ManagerPaiementController;

// ========== SERVEUR ==========
use App\Http\Controllers\Serveur\DashboardController as ServeurDashboard;
use App\Http\Controllers\Serveur\CommandeController as ServeurCommandeController;
use App\Http\Controllers\Serveur\ReservationController as ServeurReservationController;
use App\Http\Controllers\Serveur\PaiementController as ServeurPaiementController;

// ========== CUISINIER ==========
use App\Http\Controllers\Cuisinier\DashboardController as CuisinierDashboard;
use App\Http\Controllers\Cuisinier\CommandeController as CuisinierCommandeController;

// ========== LIVREUR ==========
use App\Http\Controllers\Livreur\DashboardController as LivreurDashboard;
use App\Http\Controllers\Livreur\CommandeController as LivreurCommandeController;

// ========== CLIENT ==========
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\CommandeController as ClientCommandeController;
use App\Http\Controllers\Client\ReservationController as ClientReservationController;

// -------------------------------------------------------
Route::get('/', fn() => redirect()->route('register'));

// -------------------------------------------------------
// 🔴 ADMIN
// -------------------------------------------------------
Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Users
        Route::resource('users', UserController::class);

        // Plats
        Route::resource('plats', AdminPlatController::class);

        // Tables
        Route::resource('tables', AdminTableController::class);

        // Commandes
        Route::resource('commandes', AdminCommandeController::class);
        Route::patch('commandes/{commande}/statut', [AdminCommandeController::class, 'updateStatut'])->name('commandes.updateStatut');

        // Réservations
        Route::resource('reservations', AdminReservationController::class);
        Route::patch('reservations/{reservation}/statut', [AdminReservationController::class, 'updateStatut'])->name('reservations.updateStatut');

        // Paiements
        Route::get('paiements', [AdminPaiementController::class, 'index'])->name('paiements.index');
        Route::post('paiements', [AdminPaiementController::class, 'store'])->name('paiements.store');
        Route::patch('paiements/{paiement}/rembourser', [AdminPaiementController::class, 'rembourser'])->name('paiements.rembourser');
    });

// -------------------------------------------------------
// 🟠 MANAGER
// -------------------------------------------------------
Route::middleware(['auth', 'role:Manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('dashboard');

        // Plats
        Route::resource('plats', ManagerPlatController::class);

        // Tables
        Route::resource('tables', ManagerTableController::class);

        // Commandes
        Route::resource('commandes', ManagerCommandeController::class)->except(['create', 'store']);
        Route::patch('commandes/{commande}/statut', [ManagerCommandeController::class, 'updateStatut'])->name('commandes.updateStatut');

        // Réservations
        Route::get('reservations', [ManagerReservationController::class, 'index'])->name('reservations.index');
        Route::patch('reservations/{reservation}/statut', [ManagerReservationController::class, 'updateStatut'])->name('reservations.updateStatut');
        Route::delete('reservations/{reservation}', [ManagerReservationController::class, 'destroy'])->name('reservations.destroy');

        // Paiements
        Route::get('paiements', [ManagerPaiementController::class, 'index'])->name('paiements.index');
        Route::post('paiements', [ManagerPaiementController::class, 'store'])->name('paiements.store');
        Route::patch('paiements/{paiement}/rembourser', [ManagerPaiementController::class, 'rembourser'])->name('paiements.rembourser');
    });

// -------------------------------------------------------
// 🔵 SERVEUR
// -------------------------------------------------------
Route::middleware(['auth', 'role:Serveur'])
    ->prefix('serveur')
    ->name('serveur.')
    ->group(function () {

        Route::get('/dashboard', [ServeurDashboard::class, 'index'])->name('dashboard');

        // Commandes
        Route::resource('commandes', ServeurCommandeController::class)->except(['edit', 'update', 'destroy']);
        Route::patch('commandes/{commande}/statut', [ServeurCommandeController::class, 'updateStatut'])->name('commandes.updateStatut');
        Route::delete('commandes/{commande}', [ServeurCommandeController::class, 'destroy'])->name('commandes.destroy');

        // Réservations
        Route::get('reservations', [ServeurReservationController::class, 'index'])->name('reservations.index');
        Route::patch('reservations/{reservation}/statut', [ServeurReservationController::class, 'updateStatut'])->name('reservations.updateStatut');

        // Paiements
        Route::get('paiements', [ServeurPaiementController::class, 'index'])->name('paiements.index');
        Route::post('paiements', [ServeurPaiementController::class, 'store'])->name('paiements.store');
    });

// -------------------------------------------------------
// 🟣 CUISINIER
// -------------------------------------------------------
Route::middleware(['auth', 'role:Cuisinier'])
    ->prefix('cuisinier')
    ->name('cuisinier.')
    ->group(function () {

        Route::get('/dashboard', [CuisinierDashboard::class, 'index'])->name('dashboard');

        // Commandes
        Route::get('commandes', [CuisinierCommandeController::class, 'index'])->name('commandes.index');
        Route::get('commandes/{commande}', [CuisinierCommandeController::class, 'show'])->name('commandes.show');
        Route::patch('commandes/{commande}/statut', [CuisinierCommandeController::class, 'updateStatut'])->name('commandes.updateStatut');
    });

// -------------------------------------------------------
// 🟡 LIVREUR
// -------------------------------------------------------
Route::middleware(['auth', 'role:Livreur'])
    ->prefix('livreur')
    ->name('livreur.')
    ->group(function () {

        Route::get('/dashboard', [LivreurDashboard::class, 'index'])->name('dashboard');

        // Commandes
        Route::get('commandes', [LivreurCommandeController::class, 'index'])->name('commandes.index');
        Route::get('commandes/{commande}', [LivreurCommandeController::class, 'show'])->name('commandes.show');
        Route::patch('commandes/{commande}/statut', [LivreurCommandeController::class, 'updateStatut'])->name('commandes.updateStatut');
    });

// -------------------------------------------------------
// 🟢 CLIENT
// -------------------------------------------------------
Route::middleware(['auth', 'role:Client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {

        Route::get('/dashboard', [ClientDashboard::class, 'index'])->name('dashboard');

        // Commandes
        Route::resource('commandes', ClientCommandeController::class)->only(['index', 'create', 'store', 'show']);

        // Réservations
        Route::resource('reservations', ClientReservationController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    });

require __DIR__.'/auth.php';