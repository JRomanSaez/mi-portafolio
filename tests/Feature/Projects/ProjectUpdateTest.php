<?php

namespace Tests\Feature\Projects;

use App\Enums\ProjectVisibility;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Guardar desde el editor: sincroniza las listas del proyecto sin tocar nunca las de otro.
 */
class ProjectUpdateTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        $this->owner = User::factory()->create();
        $this->project = $this->makeProject($this->owner, 'mio');
    }

    public function test_syncs_milestones_features_and_questions(): void
    {
        $kept = $this->project->milestones()->create(['title' => 'Viejo', 'status' => 'planned']);
        $this->project->milestones()->create(['title' => 'Se borra', 'status' => 'planned']);

        $this->save([
            'milestones' => [['id' => $kept->id, 'title' => 'Renombrado', 'status' => 'done', 'target_date' => '']],
            'features' => [['title' => 'Buscar', 'status' => 'core', 'modules' => 'api, web', 'is_featured' => 1]],
            'open_questions' => [['question' => '¿Brave o pausar?', 'context' => 'Vetan la IP']],
        ])->assertOk();

        $this->assertSame(['Renombrado'], $this->project->milestones()->pluck('title')->all());
        $this->assertNull($kept->fresh()->target_date);
        $feature = $this->project->features()->sole();
        $this->assertSame(['api', 'web'], $feature->modules);
        $this->assertTrue($feature->is_featured);
        $this->assertSame('open', $this->project->openQuestions()->sole()->status);
    }

    public function test_ids_from_another_project_are_never_touched(): void
    {
        $other = $this->makeProject(User::factory()->create(), 'ajeno');
        $foreignMilestone = $other->milestones()->create(['title' => 'Ajeno', 'status' => 'planned']);
        $foreignFeature = $other->features()->create(['title' => 'Ajena', 'status' => 'core']);
        $foreignQuestion = $other->openQuestions()->create(['question' => '¿Ajena?']);

        $this->save([
            'milestones' => [['id' => $foreignMilestone->id, 'title' => 'Robado', 'status' => 'done']],
            'features' => [['id' => $foreignFeature->id, 'title' => 'Robada', 'status' => 'core']],
            'open_questions' => [['id' => $foreignQuestion->id, 'question' => '¿Robada?']],
        ])->assertOk();

        $this->assertSame('Ajeno', $foreignMilestone->fresh()->title);
        $this->assertSame($other->id, $foreignMilestone->fresh()->project_id);
        $this->assertSame('Ajena', $foreignFeature->fresh()->title);
        $this->assertSame('¿Ajena?', $foreignQuestion->fresh()->question);
        // Lo enviado se guarda como nuevo en el proyecto propio.
        $this->assertSame(['Robado'], $this->project->milestones()->pluck('title')->all());
    }

    public function test_editing_a_question_keeps_its_resolved_status(): void
    {
        $question = $this->project->openQuestions()->create(['question' => '¿Antes?', 'status' => 'closed']);

        $this->save(['open_questions' => [['id' => $question->id, 'question' => '¿Después?', 'status' => 'open']]])->assertOk();

        $this->assertSame('closed', $question->fresh()->status);
        $this->assertSame('¿Después?', $question->fresh()->question);
    }

    public function test_demo_can_point_only_to_a_feature_of_the_same_project(): void
    {
        $mine = $this->project->features()->create(['title' => 'Mía', 'status' => 'core']);
        $foreign = $this->makeProject(User::factory()->create(), 'otro')->features()->create(['title' => 'Ajena', 'status' => 'core']);

        $this->save(['demos' => [
            ['title' => 'Con la mía', 'type' => 'url', 'url' => 'https://ejemplo.test', 'feature_id' => $mine->id],
            ['title' => 'Con la ajena', 'type' => 'url', 'url' => 'https://ejemplo.test', 'feature_id' => $foreign->id],
        ]])->assertOk();

        $this->assertSame(
            ['Con la mía' => $mine->id, 'Con la ajena' => null],
            $this->project->demos()->orderBy('id')->pluck('feature_id', 'title')->all()
        );
    }

    public function test_a_new_feature_and_its_demo_can_be_saved_together(): void
    {
        $feature = $this->project->features()->create(['title' => 'Antes', 'status' => 'core']);

        $this->save([
            'features' => [['id' => $feature->id, 'title' => 'Después', 'status' => 'core']],
            'demos' => [['title' => 'Demo', 'type' => 'url', 'url' => 'https://ejemplo.test', 'feature_id' => $feature->id]],
        ])->assertOk();

        $this->assertSame($feature->id, $this->project->demos()->sole()->feature_id);
    }

    /** @param array<string, mixed> $lists */
    private function save(array $lists): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($this->owner)->putJson("/api/projects/{$this->project->slug}",
            ['id' => $this->project->id, 'slug' => $this->project->slug, 'name' => $this->project->name] + $lists);
    }

    private function makeProject(User $user, string $slug): Project
    {
        return Project::create(['user_id' => $user->id, 'slug' => $slug, 'name' => ucfirst($slug), 'visibility' => ProjectVisibility::Public->value]);
    }
}
