<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Mail\WeeklyDigestMail;
use App\Models\AdStatDaily;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\ReportSchedule;
use App\Models\Tenant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Verifies Day 5 background automation: GDPR purge, scheduled digests, and tenant report settings.
 */
class AutomationAndReportsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure gdpr:purge-expired deletes only elapsed leads and activities while keeping active/future records.
     */
    public function test_gdpr_purge_command_deletes_only_expired_leads(): void
    {
        $tenant = Tenant::factory()->create();
        $campaign = Campaign::factory()->create(['tenant_id' => $tenant->id]);

        $expiredLead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'campaign_id' => $campaign->id,
            'status' => LeadStatus::Lost,
            'expires_at' => now()->subDay(),
        ]);
        LeadActivity::factory()->create(['lead_id' => $expiredLead->id]);

        $talentPoolLead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'campaign_id' => $campaign->id,
            'status' => LeadStatus::Lost,
            'gdpr_talent_pool_consent' => true,
            'expires_at' => now()->addMonths(6),
        ]);

        $activeLead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'campaign_id' => $campaign->id,
            'status' => LeadStatus::New,
            'expires_at' => null,
        ]);

        // Dry run must report count without deleting any rows.
        $this->artisan('gdpr:purge-expired --dry-run')->assertSuccessful();
        $this->assertDatabaseHas('leads', ['id' => $expiredLead->id]);

        // Real run purges expired lead + activity, leaving talent pool and active leads intact.
        $this->artisan('gdpr:purge-expired')->assertSuccessful();
        $this->assertDatabaseMissing('leads', ['id' => $expiredLead->id]);
        $this->assertDatabaseMissing('lead_activities', ['lead_id' => $expiredLead->id]);
        $this->assertDatabaseHas('leads', ['id' => $talentPoolLead->id]);
        $this->assertDatabaseHas('leads', ['id' => $activeLead->id]);
    }

    /**
     * Ensure reports:weekly-digest respects custom schedules, Monday 08:00 defaults, and hourly idempotency.
     */
    public function test_weekly_digest_command_respects_custom_schedules_and_idempotency(): void
    {
        Mail::fake();

        // Freeze time to Friday 16:00.
        $friday16 = CarbonImmutable::parse('2026-12-04 16:00:00');
        CarbonImmutable::setTestNow($friday16);

        $tenantCustom = Tenant::factory()->create([
            'is_active' => true,
            'notification_email' => 'owner@custom.be',
        ]);
        $campaign = Campaign::factory()->create(['tenant_id' => $tenantCustom->id]);
        AdStatDaily::factory()->create([
            'campaign_id' => $campaign->id,
            'date' => $friday16->toDateString(),
            'spend_cents' => 5_000,
        ]);
        Lead::factory()->create([
            'tenant_id' => $tenantCustom->id,
            'campaign_id' => $campaign->id,
            'status' => LeadStatus::New,
        ]);

        $schedule = new ReportSchedule;
        $schedule->tenant_id = $tenantCustom->id;
        $schedule->fill([
            'is_enabled' => true,
            'days_of_week' => ['fri'],
            'send_hour' => 16,
            'recipients' => ['owner@custom.be', 'hr@custom.be'],
            'sections' => ['kpis', 'urgent_leads'],
        ]);
        $schedule->save();

        // Tenant with default Monday 08:00 schedule must NOT receive an email on Friday 16:00.
        Tenant::factory()->create([
            'is_active' => true,
            'notification_email' => 'monday@default.be',
        ]);

        $this->artisan('reports:weekly-digest')->assertSuccessful();

        Mail::assertQueued(WeeklyDigestMail::class, 1);
        Mail::assertQueued(WeeklyDigestMail::class, function (WeeklyDigestMail $mail): bool {
            return $mail->hasTo('owner@custom.be')
                && $mail->hasTo('hr@custom.be')
                && $mail->summary['leads_count'] === 1
                && $mail->summary['unhandled_new_count'] === 1;
        });

        // Running again in the same hour must be idempotent (0 new emails queued).
        $this->artisan('reports:weekly-digest')->assertSuccessful();
        Mail::assertQueued(WeeklyDigestMail::class, 1);

        CarbonImmutable::setTestNow();
    }

    /**
     * Ensure clients can update their own report schedule with validation and strict tenant isolation.
     */
    public function test_client_can_update_own_report_schedule_without_affecting_other_tenants(): void
    {
        $tenantA = Tenant::factory()->create(['notification_email' => 'a@firma.be']);
        $userA = User::factory()->create(['tenant_id' => $tenantA->id, 'role' => UserRole::Client]);

        $tenantB = Tenant::factory()->create(['notification_email' => 'b@firma.be']);
        $scheduleB = new ReportSchedule;
        $scheduleB->tenant_id = $tenantB->id;
        $scheduleB->fill([
            'is_enabled' => true,
            'days_of_week' => ['mon'],
            'send_hour' => 8,
            'recipients' => ['b@firma.be'],
            'sections' => ['kpis'],
        ]);
        $scheduleB->save();

        $this->actingAs($userA)
            ->get(route('settings.reports.edit'))
            ->assertOk();

        // Validation failure: invalid email & empty days.
        $this->actingAs($userA)
            ->patch(route('settings.reports.update'), [
                'is_enabled' => true,
                'days_of_week' => [],
                'send_hour' => 25,
                'recipients' => ['not-an-email'],
                'sections' => ['kpis'],
            ])
            ->assertSessionHasErrors(['days_of_week', 'send_hour', 'recipients.0']);

        // Valid update saves only for Tenant A.
        $this->actingAs($userA)
            ->patch(route('settings.reports.update'), [
                'is_enabled' => true,
                'days_of_week' => ['mon', 'fri'],
                'send_hour' => 9,
                'recipients' => ['a@firma.be', 'hr@firma.be'],
                'sections' => ['kpis', 'urgent_leads'],
            ])
            ->assertRedirect(route('settings.reports.edit'));

        $this->assertDatabaseHas('report_schedules', [
            'tenant_id' => $tenantA->id,
            'send_hour' => 9,
        ]);

        // Tenant B's schedule must remain untouched.
        $this->assertSame(8, $scheduleB->fresh()->send_hour);
        $this->assertSame(['b@firma.be'], $scheduleB->fresh()->recipients);
    }
}
