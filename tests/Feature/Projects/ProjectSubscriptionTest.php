<?php

namespace Tests\Feature\Projects;

use App\Enums\ProjectVisibility;
use App\Jobs\SendProjectUpdateNotificationJob;
use App\Mail\ProjectUpdateMail;
use App\Mail\SubscriptionConfirmationMail;
use App\Models\Project;
use App\Models\ProjectSubscriber;
use App\Models\User;
use App\Services\ProjectSubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Seguir un proyecto con doble confirmación: solo quien pulsa el enlace del correo recibe avisos.
 */
class ProjectSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->project = $this->makeProject(ProjectVisibility::Public);
    }

    public function test_subscribing_sends_confirmation_and_stays_unconfirmed(): void
    {
        $this->subscribe('Ana@Example.com ')->assertStatus(202)->assertJson(['pending_confirmation' => true]);

        Mail::assertQueued(SubscriptionConfirmationMail::class, fn ($m) => $m->hasTo('ana@example.com'));
        $this->assertNull(ProjectSubscriber::sole()->confirmed_at);
    }

    public function test_confirmation_link_confirms_and_redirects_to_project(): void
    {
        $this->subscribe('ana@example.com');
        $token = ProjectSubscriber::sole()->unsubscribe_token;

        $this->get("/api/subscriptions/confirm/{$token}")
            ->assertRedirect(url("/projects/{$this->project->slug}?subscribed=1"));

        $this->assertNotNull(ProjectSubscriber::sole()->confirmed_at);
    }

    public function test_unknown_confirmation_token_redirects_with_error(): void
    {
        $this->get('/api/subscriptions/confirm/no-existe')->assertRedirect(url('/?subscription_error=not_found'));
    }

    public function test_confirmation_is_not_resent_within_cooldown(): void
    {
        $this->subscribe('ana@example.com');
        $this->subscribe('ana@example.com')->assertStatus(202);

        Mail::assertQueued(SubscriptionConfirmationMail::class, 1);
    }

    public function test_confirmation_is_resent_after_cooldown(): void
    {
        $this->subscribe('ana@example.com');
        $this->travel(ProjectSubscriptionService::CONFIRMATION_RESEND_MINUTES + 1)->minutes();
        $this->subscribe('ana@example.com');

        Mail::assertQueued(SubscriptionConfirmationMail::class, 2);
    }

    public function test_already_confirmed_gets_same_answer_and_no_mail(): void
    {
        $this->makeSubscriber('ana@example.com', confirmed: true);

        $this->subscribe('ana@example.com')->assertStatus(202)->assertJson(['pending_confirmation' => true]);

        Mail::assertNothingQueued();
    }

    public function test_cannot_subscribe_to_private_project(): void
    {
        $private = $this->makeProject(ProjectVisibility::Private);

        $this->postJson("/api/projects/{$private->slug}/subscribe", ['email' => 'ana@example.com'])->assertNotFound();

        Mail::assertNothingQueued();
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->subscribe('no-es-un-correo')->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_update_notifications_go_only_to_confirmed_subscribers(): void
    {
        $this->makeSubscriber('confirmado@example.com', confirmed: true);
        $this->makeSubscriber('pendiente@example.com', confirmed: false);

        (new SendProjectUpdateNotificationJob($this->project->id))->handle(app(ProjectSubscriptionService::class));

        Mail::assertSent(ProjectUpdateMail::class, 1);
        Mail::assertSent(ProjectUpdateMail::class, fn ($m) => $m->hasTo('confirmado@example.com'));
    }

    public function test_no_notifications_once_project_is_private(): void
    {
        $this->makeSubscriber('confirmado@example.com', confirmed: true);
        $this->project->update(['visibility' => ProjectVisibility::Private->value]);

        (new SendProjectUpdateNotificationJob($this->project->id))->handle(app(ProjectSubscriptionService::class));

        Mail::assertNothingSent();
    }

    public function test_unsubscribe_link_removes_subscription(): void
    {
        $subscriber = $this->makeSubscriber('ana@example.com', confirmed: true);

        $this->get("/api/unsubscribe/{$subscriber->unsubscribe_token}")
            ->assertRedirect(url("/projects/{$this->project->slug}?unsubscribed=1"));

        $this->assertModelMissing($subscriber);
    }

    public function test_expired_unconfirmed_subscriptions_are_pruned(): void
    {
        $old = $this->makeSubscriber('viejo@example.com', confirmed: false);
        $confirmed = $this->makeSubscriber('confirmado@example.com', confirmed: true);
        $this->travel(ProjectSubscriber::UNCONFIRMED_TTL_DAYS + 1)->days();

        $this->artisan('model:prune', ['--model' => ProjectSubscriber::class])->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($confirmed);
    }

    public function test_subscribe_is_rate_limited_per_ip(): void
    {
        foreach (range(1, 5) as $i) {
            $this->subscribe("persona{$i}@example.com")->assertStatus(202);
        }

        $this->subscribe('otra@example.com')
            ->assertTooManyRequests()
            ->assertJson(['message' => 'Demasiados intentos. Espera un momento y vuelve a probarlo.']);
    }

    private function subscribe(string $email): \Illuminate\Testing\TestResponse
    {
        return $this->postJson("/api/projects/{$this->project->slug}/subscribe", ['email' => $email]);
    }

    private function makeProject(ProjectVisibility $visibility): Project
    {
        return Project::create([
            'user_id' => User::factory()->create()->id,
            'slug' => 'proyecto-'.uniqid(),
            'name' => 'Proyecto',
            'visibility' => $visibility->value,
        ]);
    }

    private function makeSubscriber(string $email, bool $confirmed): ProjectSubscriber
    {
        return ProjectSubscriber::create([
            'project_id' => $this->project->id,
            'email' => $email,
            'unsubscribe_token' => (string) \Illuminate\Support\Str::uuid(),
            'confirmed_at' => $confirmed ? now() : null,
        ]);
    }
}
