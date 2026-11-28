<?php

namespace Tests\Feature\Projects;

use App\Enums\ProjectVisibility;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Solo el dueño puede editar, borrar o subir ficheros a su proyecto, y un proyecto privado
 * no se deja ver (ni se delata) a nadie más.
 */
class ProjectAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $stranger;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        Storage::fake('public');
        $this->owner = User::factory()->create();
        $this->stranger = User::factory()->create();
    }

    public function test_owner_can_update_own_project(): void
    {
        $project = $this->project();

        $this->actingAs($this->owner)
            ->putJson("/api/projects/{$project->slug}", $this->payload($project, ['name' => 'Nuevo']))
            ->assertOk();

        $this->assertSame('Nuevo', $project->fresh()->name);
    }

    public function test_stranger_cannot_update_project(): void
    {
        $project = $this->project();

        $this->actingAs($this->stranger)
            ->putJson("/api/projects/{$project->slug}", $this->payload($project, ['name' => 'Hackeado']))
            ->assertForbidden();

        $this->assertSame('Original', $project->fresh()->name);
    }

    public function test_body_slug_cannot_target_another_project(): void
    {
        $mine = $this->project(['user_id' => $this->stranger->id, 'slug' => 'mio']);
        $victim = $this->project(['slug' => 'ajeno']);

        $this->actingAs($this->stranger)
            ->putJson("/api/projects/{$mine->slug}", ['id' => $victim->id, 'slug' => $victim->slug, 'name' => 'Hackeado'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('slug');

        $this->assertSame('Original', $victim->fresh()->name);
    }

    public function test_stranger_cannot_delete_project(): void
    {
        $project = $this->project();

        $this->actingAs($this->stranger)->deleteJson("/api/projects/{$project->slug}")->assertForbidden();

        $this->assertModelExists($project);
    }

    public function test_owner_can_delete_own_project(): void
    {
        $project = $this->project();

        $this->actingAs($this->owner)->deleteJson("/api/projects/{$project->slug}")->assertOk();

        $this->assertModelMissing($project);
    }

    public function test_stranger_cannot_upload_or_remove_files(): void
    {
        $project = $this->project();
        $this->actingAs($this->stranger);

        $this->postJson("/api/projects/{$project->slug}/image", ['image' => UploadedFile::fake()->image('a.png')])
            ->assertForbidden();
        $this->deleteJson("/api/projects/{$project->slug}/image")->assertForbidden();
        $this->postJson("/api/projects/{$project->slug}/demos/upload", ['file' => UploadedFile::fake()->image('b.png')])
            ->assertForbidden();

        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_guest_cannot_modify_projects(): void
    {
        $project = $this->project();

        $this->putJson("/api/projects/{$project->slug}", $this->payload($project))->assertUnauthorized();
        $this->deleteJson("/api/projects/{$project->slug}")->assertUnauthorized();
    }

    public function test_private_project_is_hidden_from_others(): void
    {
        $project = $this->project(['visibility' => ProjectVisibility::Private->value]);

        $this->getJson("/api/projects/{$project->slug}")->assertNotFound();
        $this->actingAs($this->stranger)->getJson("/api/projects/{$project->slug}")->assertNotFound();
    }

    public function test_private_project_is_visible_to_owner(): void
    {
        $project = $this->project(['visibility' => ProjectVisibility::Private->value]);

        $this->actingAs($this->owner)->getJson("/api/projects/{$project->slug}")->assertOk();
    }

    public function test_public_project_is_visible_to_guests(): void
    {
        $project = $this->project();

        $this->getJson("/api/projects/{$project->slug}")->assertOk();
    }

    /** @param array<string,mixed> $overrides */
    private function project(array $overrides = []): Project
    {
        return Project::create($overrides + [
            'user_id' => $this->owner->id,
            'slug' => 'proyecto-'.uniqid(),
            'name' => 'Original',
            'visibility' => ProjectVisibility::Public->value,
        ]);
    }

    /**
     * @param  array<string,mixed>  $overrides
     * @return array<string,mixed>
     */
    private function payload(Project $project, array $overrides = []): array
    {
        return $overrides + ['id' => $project->id, 'slug' => $project->slug, 'name' => $project->name];
    }
}
