<?php

namespace App\Providers;

use App\Repositories\Eloquent\EloquentProjectSubscriberRepository;
use App\Repositories\ProjectSubscriberRepositoryInterface;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProjectSubscriberRepositoryInterface::class,
            EloquentProjectSubscriberRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            // La SPA vive en el mismo dominio que la API: el enlace sale siempre de APP_URL.
            $base = rtrim((string) config('app.url'), '/');
            return $base."/password-reset/$token?email=".urlencode($notifiable->getEmailForPasswordReset());
        });

        $this->configureRateLimits();
    }

    /**
     * Límites de peticiones de las rutas abiertas o costosas, contra abuso y fuerza bruta.
     * Se aplican por IP (y por email o usuario donde tiene sentido) y responden 429 con un texto legible.
     */
    private function configureRateLimits(): void
    {
        $tooMany = fn () => response()->json(
            ['message' => 'Demasiados intentos. Espera un momento y vuelve a probarlo.'],
            429
        );

        // Entrar, registrarse y recuperar contraseña (el login además limita por email en LoginRequest).
        RateLimiter::for('auth', fn (Request $r) => Limit::perMinute(10)->by($r->ip())->response($tooMany));

        // Seguir un proyecto: frena el envío masivo de correos de confirmación a buzones ajenos.
        RateLimiter::for('subscribe', fn (Request $r) => [
            Limit::perMinute(5)->by('ip:'.$r->ip())->response($tooMany),
            Limit::perHour(10)->by('email:'.strtolower(trim((string) $r->input('email'))))->response($tooMany),
        ]);

        // Enlaces de confirmar y darse de baja: tokens imposibles de adivinar, pero sin barrido.
        RateLimiter::for('email-links', fn (Request $r) => Limit::perMinute(20)->by($r->ip())->response($tooMany));

        RateLimiter::for('project-views', fn (Request $r) => Limit::perMinute(60)->by($r->ip())->response($tooMany));

        // Debate: frena el spam de respuestas por usuario.
        RateLimiter::for('replies', fn (Request $r) => [
            Limit::perMinute(5)->by('replies:'.$r->user()?->id)->response($tooMany),
            Limit::perDay(50)->by('replies-day:'.$r->user()?->id)->response($tooMany),
        ]);

        RateLimiter::for('uploads', fn (Request $r) => Limit::perMinute(30)
            ->by((string) ($r->user()?->id ?? $r->ip()))->response($tooMany));
    }
}
