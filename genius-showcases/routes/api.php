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
    Route::get('/', [ProjectController::class, 'index']);              // Listado
    Route::get('/{slug}', [ProjectController::class, 'show']);         // Detalle completo
});
