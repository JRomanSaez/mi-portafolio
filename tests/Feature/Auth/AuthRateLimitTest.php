<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Las rutas de acceso cortan la fuerza bruta por IP con un 429 legible.
 */
class AuthRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_is_rate_limited(): void
    {
        foreach (range(1, 10) as $i) {
            $this->postJson('/forgot-password', ['email' => "nadie{$i}@example.com"])->assertStatus(422);
        }

        $this->postJson('/forgot-password', ['email' => 'otro@example.com'])->assertTooManyRequests();
    }
}
