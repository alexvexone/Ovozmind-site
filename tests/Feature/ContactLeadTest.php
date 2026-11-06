<?php

namespace Tests\Feature;

use App\Models\ContactLead;
use App\Notifications\ContactLeadReceived;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class ContactLeadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->withSession(['_token' => 'test-session-token']);
        config(['marketing.leads.recipient' => null]);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Тестовый пользователь', 'company' => 'Тестовая организация',
            'email' => 'demo@example.test', 'phone' => null, 'message' => 'Тестовая заявка',
            'locale' => 'ru', 'source_page' => '/ru', 'consent' => '1', 'website' => '',
            'submission_token' => Crypt::encryptString(json_encode(['id' => (string) Str::uuid(), 'session' => hash('sha256', 'test-session-token'), 'issued_at' => now()->timestamp])),
        ], $overrides);
    }

    public function test_a_lead_is_saved_with_consent_and_notification_skipped_when_mail_is_not_configured(): void
    {
        Log::spy();
        $this->postJson('/contact-requests', $this->payload(['utm_source' => 'newsletter']))->assertCreated()->assertJsonStructure(['message']);
        $this->assertDatabaseHas('contact_leads', ['company' => 'Тестовая организация', 'utm_source' => 'newsletter', 'status' => 'new', 'notification_status' => 'skipped']);
        $lead = ContactLead::firstOrFail();
        $this->assertNotNull($lead->consent_accepted_at);
        $this->assertSame(config('marketing.legal.policy_version'), $lead->consent_policy_version);
        Log::shouldHaveReceived('warning')->once()->withArgs(fn ($message, $context) => array_keys($context) === ['lead_id']);
    }

    public function test_phone_only_and_email_only_contacts_are_accepted(): void
    {
        $this->postJson('/contact-requests', $this->payload(['email' => null, 'phone' => '+998 90 123 45 67']))->assertCreated();
        $this->postJson('/contact-requests', $this->payload())->assertCreated();
        $this->assertDatabaseCount('contact_leads', 2);
    }

    public function test_missing_contacts_and_consent_are_rejected(): void
    {
        $this->postJson('/contact-requests', $this->payload(['email' => null, 'phone' => null, 'consent' => null]))
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone', 'consent']);
        $this->assertDatabaseCount('contact_leads', 0);
    }

    public function test_invalid_contacts_honeypot_and_long_tracking_values_are_rejected(): void
    {
        $this->postJson('/contact-requests', $this->payload(['email' => 'bad', 'phone' => '-------', 'website' => 'spam', 'utm_campaign' => str_repeat('x', 101)]))
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone', 'website', 'utm_campaign']);
        $this->assertDatabaseCount('contact_leads', 0);
    }

    public function test_form_tokens_must_be_authentic_recent_and_bound_to_the_session(): void
    {
        $this->postJson('/contact-requests', $this->payload(['submission_token' => 'forged']))->assertUnprocessable()->assertJsonValidationErrors('submission_token');
        $stale = Crypt::encryptString(json_encode(['id' => (string) Str::uuid(), 'session' => hash('sha256', 'test-session-token'), 'issued_at' => now()->subHours(5)->timestamp]));
        $this->postJson('/contact-requests', $this->payload(['submission_token' => $stale]))->assertUnprocessable();
        $payload = $this->payload();
        $this->withSession(['_token' => 'different-session'])->postJson('/contact-requests', $payload)->assertUnprocessable();
    }

    public function test_retries_and_identical_submissions_do_not_create_duplicates_or_notifications(): void
    {
        Notification::fake();
        config(['marketing.leads.recipient' => 'admin@example.test', 'mail.default' => 'smtp']);
        $payload = $this->payload();
        $this->postJson('/contact-requests', $payload)->assertCreated();
        $this->postJson('/contact-requests', $payload)->assertOk();
        $this->postJson('/contact-requests', $this->payload())->assertOk();
        $this->assertDatabaseCount('contact_leads', 1);
        Notification::assertSentOnDemandTimes(ContactLeadReceived::class, 1);
    }

    public function test_notifications_use_a_real_queue_when_mail_is_configured(): void
    {
        Queue::fake();
        config(['marketing.leads.recipient' => 'admin@example.test', 'mail.default' => 'smtp', 'marketing.leads.queue_connection' => 'database']);
        $this->postJson('/contact-requests', $this->payload())->assertCreated();
        $this->assertDatabaseHas('contact_leads', ['notification_status' => 'queued']);
        Queue::assertPushed(SendQueuedNotifications::class, fn ($job) => $job->connection === 'database' && $job->queue === 'leads' && $job->notification->leadId === ContactLead::first()->id);
    }

    public function test_queue_failure_does_not_lose_an_accepted_lead(): void
    {
        config(['marketing.leads.recipient' => 'admin@example.test', 'mail.default' => 'smtp']);
        Notification::shouldReceive('route')->andThrow(new \RuntimeException('Unavailable'));
        $this->postJson('/contact-requests', $this->payload())->assertCreated();
        $this->assertDatabaseHas('contact_leads', ['notification_status' => 'failed']);
    }

    public function test_storage_failure_returns_an_error_without_logging_contact_data(): void
    {
        Log::spy();
        Schema::drop('contact_leads');
        $this->postJson('/contact-requests', $this->payload())->assertStatus(503);
        Log::shouldHaveReceived('error')->once()->with('Contact lead storage unavailable.');
    }

    public function test_request_rate_is_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/contact-requests', [])->assertUnprocessable();
        }
        $this->postJson('/contact-requests', [])->assertStatus(429)->assertHeader('Retry-After');
    }

    public function test_plain_html_submission_redirects_with_success_after_storage(): void
    {
        $this->post('/contact-requests', $this->payload())->assertRedirect('/ru#contact')->assertSessionHas('contact_success');
        $this->assertDatabaseCount('contact_leads', 1);
    }

    public function test_production_collection_requires_an_approved_privacy_policy(): void
    {
        $this->app['env'] = 'production';
        $this->postJson('/contact-requests', $this->payload(['_token' => 'test-session-token']))->assertStatus(503);
        $this->assertDatabaseCount('contact_leads', 0);
    }

    public function test_csrf_is_enforced_for_real_web_requests(): void
    {
        $this->app->bind(PreventRequestForgery::class, fn ($app) => new class($app, $app['encrypter']) extends PreventRequestForgery
        {
            protected function runningUnitTests()
            {
                return false;
            }
        });
        $this->postJson('/contact-requests', $this->payload())->assertStatus(419);
        $this->postJson('/contact-requests', $this->payload(['_token' => 'test-session-token']))->assertCreated();
    }
}
