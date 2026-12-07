<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * Galerie du système de design — jamais exposée en production.
 * Sert à valider visuellement la palette et la typographie avant de construire
 * les écrans métier.
 */
if (app()->environment('local')) {
    Route::view('/dev/theme', 'dev.theme')->name('dev.theme');
}
