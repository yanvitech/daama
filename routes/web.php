<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Owner\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/tableau-de-bord', DashboardController::class)->name('dashboard');
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');
});

/*
 * Galerie du système de design — jamais exposée en production.
 * Sert à valider visuellement la palette et la typographie avant de construire
 * les écrans métier.
 */
if (app()->environment('local')) {
    Route::view('/dev/theme', 'dev.theme')->name('dev.theme');
}
