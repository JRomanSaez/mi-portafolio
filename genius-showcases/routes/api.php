<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\HealthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| API pública de la plataforma
*/

Route::get('/health', [HealthController::class, 'index']);

Route::prefix('projects')->group(function () {
    // GET /api/projects
    Route::get('/', [ProjectController::class, 'index'])->name('api.projects.index');

    // POST /api/projects
    Route::post('/', [ProjectController::class, 'store'])->name('api.projects.store');

    // GET comprueba disponibilidad de slug
    Route::get('/slug-availability/{slug}', [ProjectController::class, 'slugExists'])
        ->name('api.projects.slug-availability');

    // GET /api/projects/{slug}
    Route::get('{slug}', [ProjectController::class, 'show'])->name('api.projects.show');

    // PUT /api/projects/{slug}
    Route::put('{slug}', [ProjectController::class, 'update'])->name('api.projects.update');

    // DELETE /api/projects/{slug}
    Route::delete('{slug}', [ProjectController::class, 'destroy'])->name('api.projects.destroy');

    // POST /api/projects/{slug}/image
    Route::post('{slug}/image', [ProjectController::class, 'uploadImage'])
        ->name('api.projects.image.upload');

    // DELETE /api/projects/{slug}/image
    Route::delete('{slug}/image', [ProjectController::class, 'deleteImage'])
        ->name('api.projects.image.delete');
});
