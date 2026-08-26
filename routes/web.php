<?php

use App\Http\Controllers\AvisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DisponibiliteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PrestataireController;
use App\Http\Controllers\PrestataireProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/profils', [PrestataireController::class, 'index'])
    ->name('prestataires.index');

Route::get('/profils/{prestataire}', [PrestataireController::class, 'show'])
    ->name('prestataires.show');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/profils/{prestataire}/demandes', [DemandeController::class, 'store'])
        ->name('demandes.store');

    Route::patch('/demandes/{demande}', [DemandeController::class, 'update'])
        ->name('demandes.update');

    Route::post('/profils/{prestataire}/avis', [AvisController::class, 'store'])
        ->name('avis.store');

    Route::patch('/mon-profil/disponibilite', [DisponibiliteController::class, 'update'])
        ->name('disponibilite.update');

    Route::patch('/mon-profil/prestataire', [PrestataireProfileController::class, 'update'])
        ->name('prestataire.profile.update');
});

require __DIR__.'/auth.php';
