<?php

namespace App\Providers;

use App\Repositories\Eloquent\EloquentProjectSubscriberRepository;
use App\Repositories\ProjectSubscriberRepositoryInterface;
use App\Services\Payments\FakePaymentGateway;
use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Auth\Notifications\ResetPassword;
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

        $this->app->bind(
            PaymentGatewayInterface::class,
            FakePaymentGateway::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            $base = rtrim(config('app.frontend_url') ?? config('app.url') ?? 'http://localhost', '/');
            return $base."/password-reset/$token?email=".urlencode($notifiable->getEmailForPasswordReset());
        });
    }
}
