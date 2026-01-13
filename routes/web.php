<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('demandes', DemandeController::class);
    Route::patch('/demandes/{demande}/statut', [DemandeController::class, 'updateStatut'])->name('demandes.update-statut');
    Route::patch('/demandes/{demande}/assign', [DemandeController::class, 'assignEnseignant'])->name('demandes.assign-enseignant');
    Route::patch('/demandes/{demande}/transmettre', [DemandeController::class, 'transmettreScolarite'])->name('demandes.transmettre-scolarite');
    Route::patch('/demandes/{demande}/corriger-note', [DemandeController::class, 'corrigerNote'])->name('demandes.corriger-note');
});
