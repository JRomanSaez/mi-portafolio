<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProjectQuotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_fourth_project_is_blocked_by_the_default_quota(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'lastname' => 'Example',
            'username' => 'test-user',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNoContent();

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        Sanctum::actingAs($user);

        for ($i = 1; $i <= 3; $i++) {
            $this->postJson('/api/projects', [
                'name' => "Project {$i}",
                'slug' => "project-{$i}",
                'status' => 'planned',
                'visibility' => 'public',
            ])->assertCreated();
        }

        $response = $this->postJson('/api/projects', [
            'name' => 'Project 4',
            'slug' => 'project-4',
            'status' => 'planned',
            'visibility' => 'public',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['projects']);
        $this->assertDatabaseCount('projects', 3);
    }
}
