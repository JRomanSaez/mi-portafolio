<?php

namespace Tests\Feature\Projects;

use App\Enums\ProjectVisibility;
use App\Enums\QuestionStatus;
use App\Mail\QuestionReplyMail;
use App\Models\OpenQuestion;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Debate de las preguntas abiertas: responde quien ve el proyecto; resuelve, reabre y modera el dueño.
 */
class ProjectDiscussionTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $visitor;

    private Project $project;

    private OpenQuestion $question;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->owner = User::factory()->create();
        $this->visitor = User::factory()->create();
        $this->project = $this->makeProject(ProjectVisibility::Public);
        $this->question = $this->project->openQuestions()->create(['question' => '¿Brave o pausar?']);
    }

    public function test_visitor_replies_and_owner_is_notified(): void
    {
        $this->actingAs($this->visitor)
            ->postJson($this->url('replies'), ['body' => 'Brave: es barato y fiable.'])
            ->assertCreated()
            ->assertJsonPath('replies.0.body', 'Brave: es barato y fiable.')
            ->assertJsonPath('replies.0.author.username', $this->visitor->username)
            ->assertJsonPath('replies.0.can_delete', true)
            ->assertJsonMissingPath('replies.0.author.email');

        Mail::assertQueued(QuestionReplyMail::class, fn ($m) => $m->hasTo($this->owner->email));
    }

    public function test_owner_reply_does_not_notify_himself(): void
    {
        $this->actingAs($this->owner)->postJson($this->url('replies'), ['body' => 'Lo pienso.'])->assertCreated();

        Mail::assertNothingQueued();
    }

    public function test_guest_cannot_reply(): void
    {
        $this->postJson($this->url('replies'), ['body' => 'Hola'])->assertUnauthorized();
    }

    public function test_cannot_reply_to_private_project_of_someone_else(): void
    {
        $private = $this->makeProject(ProjectVisibility::Private);
        $q = $private->openQuestions()->create(['question' => '¿Secreta?']);

        $this->actingAs($this->visitor)
            ->postJson("/api/projects/{$private->slug}/questions/{$q->id}/replies", ['body' => 'Hola'])
            ->assertNotFound();
    }

    public function test_question_must_belong_to_the_project(): void
    {
        $other = $this->makeProject(ProjectVisibility::Public);
        $foreign = $other->openQuestions()->create(['question' => '¿Ajena?']);

        $this->actingAs($this->visitor)
            ->postJson("/api/projects/{$this->project->slug}/questions/{$foreign->id}/replies", ['body' => 'Hola'])
            ->assertNotFound();
    }

    public function test_owner_resolves_with_a_reply_and_question_closes(): void
    {
        $reply = $this->question->replies()->create(['user_id' => $this->visitor->id, 'body' => 'Brave']);

        $this->actingAs($this->owner)->postJson($this->url('resolve'), ['reply_id' => $reply->id])
            ->assertOk()
            ->assertJsonPath('status', QuestionStatus::Resolved->value)
            ->assertJsonPath('resolved_reply_id', $reply->id);

        $this->actingAs($this->visitor)->postJson($this->url('replies'), ['body' => 'Tarde'])
            ->assertUnprocessable()->assertJsonPath('error', 'question_closed');
    }

    public function test_only_owner_can_resolve_or_reopen(): void
    {
        $this->actingAs($this->visitor)->postJson($this->url('resolve'))->assertForbidden();

        $this->question->update(['status' => QuestionStatus::Resolved->value]);
        $this->actingAs($this->visitor)->deleteJson($this->url('resolve'))->assertForbidden();
        $this->actingAs($this->owner)->deleteJson($this->url('resolve'))->assertOk()->assertJsonPath('status', 'open');
    }

    public function test_resolving_with_reply_of_another_question_fails(): void
    {
        $other = $this->project->openQuestions()->create(['question' => '¿Otra?']);
        $reply = $other->replies()->create(['user_id' => $this->visitor->id, 'body' => 'De otra']);

        $this->actingAs($this->owner)->postJson($this->url('resolve'), ['reply_id' => $reply->id])->assertNotFound();
        $this->assertTrue($this->question->fresh()->isOpen());
    }

    public function test_author_and_owner_can_delete_replies_but_others_cannot(): void
    {
        $mine = $this->question->replies()->create(['user_id' => $this->visitor->id, 'body' => 'Mía']);
        $third = User::factory()->create();

        $this->actingAs($third)->deleteJson($this->url("replies/{$mine->id}"))->assertForbidden();
        $this->actingAs($this->visitor)->deleteJson($this->url("replies/{$mine->id}"))->assertOk();
        $this->assertModelMissing($mine);

        $other = $this->question->replies()->create(['user_id' => $third->id, 'body' => 'Spam']);
        $this->actingAs($this->owner)->deleteJson($this->url("replies/{$other->id}"))->assertOk();
        $this->assertModelMissing($other);
    }

    public function test_replies_are_rate_limited(): void
    {
        $this->actingAs($this->visitor);
        foreach (range(1, 5) as $i) {
            $this->postJson($this->url('replies'), ['body' => "Respuesta {$i}"])->assertCreated();
        }

        $this->postJson($this->url('replies'), ['body' => 'Una más'])->assertTooManyRequests();
    }

    public function test_project_page_says_who_is_looking(): void
    {
        $this->actingAs($this->owner)->getJson("/api/projects/{$this->project->slug}")
            ->assertJsonPath('viewer.is_owner', true)
            ->assertJsonPath('open_questions.0.question', '¿Brave o pausar?');
        $this->app['auth']->forgetGuards();

        $this->getJson("/api/projects/{$this->project->slug}")
            ->assertJsonPath('viewer.is_owner', false)
            ->assertJsonPath('viewer.can_reply', false);
    }

    private function url(string $suffix): string
    {
        return "/api/projects/{$this->project->slug}/questions/{$this->question->id}/{$suffix}";
    }

    private function makeProject(ProjectVisibility $visibility): Project
    {
        return Project::create([
            'user_id' => $this->owner->id,
            'slug' => 'p-'.uniqid(),
            'name' => 'Proyecto',
            'visibility' => $visibility->value,
        ]);
    }
}
