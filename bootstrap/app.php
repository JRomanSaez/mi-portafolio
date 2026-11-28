<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('queue:work --stop-when-empty')
            ->everyMinute()
            ->withoutOverlapping();
        // Borra las suscripciones sin confirmar caducadas (ProjectSubscriber::prunable).
        $schedule->command('model:prune')->daily();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        // La app solo escucha en 127.0.0.1 y le llega todo por el túnel de Cloudflare: se confía en su
        // X-Forwarded-* para generar las URL con https y no con http.
        $middleware->trustProxies(at: '*');

        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // Solo se llega a la app por loopback (túnel de Cloudflare / nginx): fiarse de su X-Forwarded-*
        // da https, el host público y la IP real del visitante (enlaces firmados, cookies seguras, throttle).
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);

        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
