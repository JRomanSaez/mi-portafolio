<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\HealthController;
use Illuminate\Http\Request;

Route::get('/health', [HealthController::class, 'index']);

/**
 * Endpoint estándar para saber quién está logueado (lo usa tu guard de Vue)
 * /api/user
 */
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('projects')->group(function () {

    /** Públicas */
    Route::get('/', [ProjectController::class, 'index'])->name('api.projects.index');
    Route::get('/slug-availability/{slug}', [ProjectController::class, 'slugExists'])->name('api.projects.slug-availability');
    Route::get('{slug}', [ProjectController::class, 'show'])->name('api.projects.show');

    /** Privadas (requiere sesión) */
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [ProjectController::class, 'store'])->name('api.projects.store');
        Route::put('{slug}', [ProjectController::class, 'update'])->name('api.projects.update');
        Route::delete('{slug}', [ProjectController::class, 'destroy'])->name('api.projects.destroy');

        Route::post('{slug}/image', [ProjectController::class, 'uploadImage'])->name('api.projects.image.upload');
        Route::delete('{slug}/image', [ProjectController::class, 'deleteImage'])->name('api.projects.image.delete');
    });
});
