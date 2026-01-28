<?php

use Illuminate\Support\Facades\Route;

/**
 * Panel: solo si hay sesión (guard web)
 */
Route::middleware('auth')->group(function () {
    Route::view('/panel/{any?}', 'welcome')->where('any', '.*');
});

/**
 * SPA pública (todo lo demás, incluido /login)
 */
Route::view('/{any}', 'welcome')->where('any', '.*');
