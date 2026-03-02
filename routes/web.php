<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PieceController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard général
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// --- TOUTES LES ROUTES SÉCURISÉES ---
Route::middleware('auth')->group(function () {
    
    // 1. PROFIL (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. GESTION DES PIÈCES (CRUD complet)
    Route::resource('pieces', PieceController::class);

    // 3. GESTION DES UTILISATEURS (Réservé au Supérieur)
    Route::middleware('role:superieur')->group(function () {
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    });

    // 4. GESTION DES DEMANDES (Ordre corrigé pour éviter l'erreur SQL)
    Route::prefix('demandes')->name('demandes.')->group(function () {
        
        // Liste globale (tous rôles)
        Route::get('/', [DemandeController::class, 'index'])->name('index');

        // Création (Demandeur uniquement) - DOIT ÊTRE AVANT {demande}
        Route::middleware('role:demandeur')->group(function () {
            Route::get('/create', [DemandeController::class, 'create'])->name('create');
            Route::post('/', [DemandeController::class, 'store'])->name('store');
        });

        // Consultation individuelle (Wildcard à la fin)
        Route::get('/{demande}', [DemandeController::class, 'show'])->name('show');

        // Actions de validation (Supérieur)
        Route::patch('/{id}/valider', [DemandeController::class, 'valider'])
            ->name('valider')
            ->middleware('role:superieur');

        // Actions de livraison (Magasinier)
        Route::patch('/{id}/livrer', [DemandeController::class, 'livrer'])
            ->name('livrer')
            ->middleware('role:magasinier');
    });
});

require __DIR__.'/auth.php';