<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\PublicUserController;



require __DIR__.'/auth.php';


/**
 * Panel: solo si hay sesión (guard web)
 */
Route::middleware('auth')->group(function () {
    Route::view('/panel/{any?}', 'welcome')->where('any', '.*');
});

Route::middleware('auth')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/public/users/{username}/projects', [PublicUserController::class, 'projects']);


/**
 * SPA pública (todo lo demás, incluido /login)
 */
Route::view('/{any}', 'welcome')->where('any', '.*');


