<?php

namespace Tests\Feature\Projects;

use App\Enums\ProjectVisibility;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * La ficha pública trae lo que pinta la SPA con el formato que espera.
 */
class ProjectShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_milestone_dates_are_plain_days_without_timezone_shift(): void
    {
        config(['app.timezone' => 'Europe/Madrid']);
        $project = Project::create([
            'user_id' => User::factory()->create()->id,
            'slug' => 'con-hitos',
            'name' => 'Con hitos',
            'visibility' => ProjectVisibility::Public->value,
        ]);
        $project->milestones()->create(['title' => 'MVP', 'status' => 'done', 'target_date' => '2026-10-16']);

        $this->getJson('/api/projects/con-hitos')
            ->assertOk()
            ->assertJsonPath('milestones.0.target_date', '2026-10-16');
    }

    public function test_open_questions_are_included(): void
    {
        $project = Project::create([
            'user_id' => User::factory()->create()->id,
            'slug' => 'con-preguntas',
            'name' => 'Con preguntas',
            'visibility' => ProjectVisibility::Public->value,
        ]);
        $project->openQuestions()->create(['question' => '¿Brave o pausar?', 'status' => 'open']);

        $this->getJson('/api/projects/con-preguntas')
            ->assertOk()
            ->assertJsonPath('open_questions.0.question', '¿Brave o pausar?');
    }

    public function test_draft_demos_are_only_sent_to_the_owner(): void
    {
        $owner = User::factory()->create();
        $project = Project::create(['user_id' => $owner->id, 'slug' => 'con-demos', 'name' => 'Con demos', 'visibility' => ProjectVisibility::Public->value]);
        $project->demos()->create(['title' => 'Publicada', 'type' => 'url', 'status' => 'published']);
        $project->demos()->create(['title' => 'Borrador', 'type' => 'url', 'status' => 'draft']);

        $this->getJson('/api/projects/con-demos')->assertJsonCount(1, 'demos')->assertJsonPath('demos.0.title', 'Publicada');
        $this->actingAs($owner)->getJson('/api/projects/con-demos')->assertJsonCount(2, 'demos');
    }
}
