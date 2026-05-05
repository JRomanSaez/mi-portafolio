<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_subscribe_to_a_public_project(): void
    {
        $project = $this->createPublicProject();

        $response = $this->postJson("/api/projects/{$project->slug}/subscribe", [
            'email' => 'TEST@EXAMPLE.COM',
        ]);

        $response->assertOk()
            ->assertJson(['subscribed' => true]);

        $this->assertDatabaseHas('project_subscribers', [
            'project_id' => $project->id,
            'email' => 'test@example.com',
        ]);
    }

    public function test_subscribing_twice_keeps_the_subscription_idempotent(): void
    {
        $project = $this->createPublicProject();

        $this->postJson("/api/projects/{$project->slug}/subscribe", [
            'email' => 'test@example.com',
        ])->assertOk();

        $this->postJson("/api/projects/{$project->slug}/subscribe", [
            'email' => 'TEST@example.com',
        ])->assertOk();

        $this->assertSame(1, ProjectSubscriber::query()->where('project_id', $project->id)->count());
        $this->assertDatabaseHas('project_subscribers', [
            'project_id' => $project->id,
            'email' => 'test@example.com',
        ]);
    }

    public function test_a_token_can_unsubscribe_and_redirect_back_to_the_project(): void
    {
        $project = $this->createPublicProject();

        $this->postJson("/api/projects/{$project->slug}/subscribe", [
            'email' => 'test@example.com',
        ])->assertOk();

        $subscriber = ProjectSubscriber::query()->firstOrFail();

        $response = $this->get("/api/unsubscribe/{$subscriber->unsubscribe_token}");

        $response->assertRedirect(url("/projects/{$project->slug}?unsubscribed=1"));
        $this->assertDatabaseMissing('project_subscribers', [
            'unsubscribe_token' => $subscriber->unsubscribe_token,
        ]);
    }

    private function createPublicProject(): Project
    {
        $user = User::factory()->create();

        return Project::query()->create([
            'user_id' => $user->id,
            'slug' => 'my-public-project',
            'name' => 'My Public Project',
            'visibility' => 'public',
        ]);
    }
}
