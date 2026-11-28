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
}
