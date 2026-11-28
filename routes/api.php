<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectDiscussionController;
use App\Http\Controllers\Api\ProjectSubscriptionController;
use App\Http\Controllers\Api\ProjectViewController;
use App\Http\Controllers\Api\PublicUserController;
use App\Http\Controllers\MeController;
use Illuminate\Http\Request;

Route::get('/health', [HealthController::class, 'index']);

/** Perfil público: proyectos públicos de un usuario por username */
Route::get('/public/users/{username}/projects', [PublicUserController::class, 'projects']);

/** Visitas: registro de vista única por sesión */
Route::post('/projects/{slug}/view', [ProjectViewController::class, 'record'])->middleware('throttle:project-views');

/** Suscripciones: seguir y dejar de seguir un proyecto */
Route::post('/projects/{slug}/subscribe', [ProjectSubscriptionController::class, 'subscribe'])->middleware('throttle:subscribe');
Route::middleware('throttle:email-links')->group(function () {
    Route::get('/subscriptions/confirm/{token}', [ProjectSubscriptionController::class, 'confirm']);
    Route::get('/unsubscribe/{token}', [ProjectSubscriptionController::class, 'unsubscribe']);
});

/** Servir archivos de storage (ruta bajo /api para que no la capture el SPA ni el symlink) */
Route::get('/storage/{path}', function (string $path) {
    $path = str_replace(['..', '\\'], ['', '/'], $path);
    if (! Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('api.storage.serve');

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/me', [MeController::class, 'update']);
    Route::put('/me/password', [MeController::class, 'changePassword']);
    Route::delete('/me', [MeController::class, 'destroy']);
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

        /** Debate de las preguntas abiertas */
        Route::post('{slug}/questions/{question}/replies', [ProjectDiscussionController::class, 'reply'])
            ->whereNumber('question')->middleware('throttle:replies');
        Route::delete('{slug}/questions/{question}/replies/{reply}', [ProjectDiscussionController::class, 'deleteReply'])
            ->whereNumber(['question', 'reply']);
        Route::post('{slug}/questions/{question}/resolve', [ProjectDiscussionController::class, 'resolve'])->whereNumber('question');
        Route::delete('{slug}/questions/{question}/resolve', [ProjectDiscussionController::class, 'reopen'])->whereNumber('question');

        Route::middleware('throttle:uploads')->group(function () {
            Route::post('{slug}/image', [ProjectController::class, 'uploadImage'])->name('api.projects.image.upload');
            Route::delete('{slug}/image', [ProjectController::class, 'deleteImage'])->name('api.projects.image.delete');
            Route::post('{slug}/demos/upload', [ProjectController::class, 'uploadDemoFile'])->name('api.projects.demos.upload');
        });
    });
});
