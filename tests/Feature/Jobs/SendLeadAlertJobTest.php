<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Actions\Leads\CreateLeadAction;
use App\DTOs\CreateLeadData;
use App\Jobs\SendLeadAlertJob;
use App\Mail\NewLeadAlertMail;
use App\Models\Lead;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SendLeadAlertJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_lead_action_dispatches_alert_job(): void
    {
        Queue::fake();

        $tenant = Tenant::factory()->create();

        app(CreateLeadAction::class)->execute($tenant, new CreateLeadData(
            source: 'werkenbij',
            fullName: 'Piet Peeters',
            phone: '+32470998877',
        ));

        Queue::assertPushed(SendLeadAlertJob::class);
    }

    public function test_job_sends_email_and_telegram_alert_with_magic_link(): void
    {
        Mail::fake();
        Http::fake();
        config()->set('services.telegram.bot_token', 'fake-bot-token');

        $tenant = Tenant::factory()->create([
            'notification_email' => 'owner@bouwbedrijf.be',
            'telegram_chat_id' => '123456789',
            'is_active' => true,
        ]);

        $lead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'full_name' => 'Karel De Vries',
            'phone' => '+32471223344',
        ]);

        (new SendLeadAlertJob($lead->id))->handle();

        Mail::assertSent(NewLeadAlertMail::class, function (NewLeadAlertMail $mail) use ($lead): bool {
            return $mail->hasTo('owner@bouwbedrijf.be')
                && $mail->lead->is($lead)
                && str_contains($mail->magicUrl, '/magic/leads/'.$lead->id);
        });

        Http::assertSent(function ($request): bool {
            return str_contains($request->url(), 'api.telegram.org/botfake-bot-token/sendMessage')
                && $request['chat_id'] === '123456789'
                && str_contains($request['text'], 'Karel De Vries');
        });
    }

    public function test_job_skips_alerts_when_tenant_is_inactive(): void
    {
        Mail::fake();
        Http::fake();

        $tenant = Tenant::factory()->create(['is_active' => false]);
        $lead = Lead::factory()->create(['tenant_id' => $tenant->id]);

        (new SendLeadAlertJob($lead->id))->handle();

        Mail::assertNothingSent();
        Http::assertNothingSent();
    }
}
