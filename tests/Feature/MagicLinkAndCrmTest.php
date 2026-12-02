<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Verifies passwordless Magic Link security, Belgian AVG/GDPR retention rules, and CRM isolation.
 */
class MagicLinkAndCrmTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure email link prefetchers hitting the signed GET URL cannot mutate lead state.
     */
    public function test_magic_link_get_does_not_mutate_lead_state(): void
    {
        $tenant = Tenant::factory()->create(['is_active' => true]);
        $lead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => LeadStatus::New,
        ]);

        $signedUrl = URL::temporarySignedRoute('leads.magic-link', now()->addDays(7), ['lead' => $lead->id]);

        $this->get($signedUrl)->assertStatus(200);

        $this->assertSame(LeadStatus::New, $lead->fresh()->status);
        $this->assertDatabaseCount('lead_activities', 0);
    }

    /**
     * Verify signed PATCH applies 30-day rejection retention vs 6-month talent-pool retention.
     */
    public function test_magic_link_patch_applies_belgian_gdpr_retention_rules(): void
    {
        $tenant = Tenant::factory()->create(['is_active' => true]);

        $standardLead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => LeadStatus::New,
            'gdpr_talent_pool_consent' => false,
        ]);

        $poolLead = Lead::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => LeadStatus::New,
            'gdpr_talent_pool_consent' => true,
        ]);

        // Reject standard lead -> expires in 30 days.
        $urlA = URL::temporarySignedRoute('leads.magic-link.update', now()->addDays(7), ['lead' => $standardLead->id]);
        $this->patch($urlA, ['status' => LeadStatus::Lost->value])->assertRedirect();

        $standardLead->refresh();
        $this->assertNotNull($standardLead->rejected_at);
        $this->assertTrue($standardLead->expires_at->isBetween(now()->addDays(29), now()->addDays(31)));

        // Reject talent-pool lead -> keeps 6-month retention.
        $urlB = URL::temporarySignedRoute('leads.magic-link.update', now()->addDays(7), ['lead' => $poolLead->id]);
        $this->patch($urlB, ['status' => LeadStatus::Lost->value])->assertRedirect();

        $poolLead->refresh();
        $this->assertTrue($poolLead->expires_at->isAfter(now()->addMonths(5)));
    }

    /**
     * Ensure tampered Magic Link signatures and inactive tenants receive 403 Forbidden.
     */
    public function test_tampered_magic_link_or_inactive_tenant_returns_403(): void
    {
        $activeTenant = Tenant::factory()->create(['is_active' => true]);
        $leadA = Lead::factory()->create(['tenant_id' => $activeTenant->id]);

        $signedUrl = URL::temporarySignedRoute('leads.magic-link', now()->addDays(7), ['lead' => $leadA->id]);
        $this->get($signedUrl.'tampered')->assertStatus(403);

        $inactiveTenant = Tenant::factory()->create(['is_active' => false]);
        $leadB = Lead::factory()->create(['tenant_id' => $inactiveTenant->id]);
        $inactiveUrl = URL::temporarySignedRoute('leads.magic-link', now()->addDays(7), ['lead' => $leadB->id]);

        $this->get($inactiveUrl)->assertStatus(403);
    }

    /**
     * Ensure authenticated CRM users cannot view foreign leads and quick replies advance status.
     */
    public function test_crm_isolates_tenants_and_logs_quick_reply(): void
    {
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        $userA = User::factory()->make();
        $userA->tenant_id = $tenantA->id;
        $userA->role = UserRole::Client;
        $userA->save();

        $leadA = Lead::factory()->create(['tenant_id' => $tenantA->id, 'status' => LeadStatus::New]);
        $leadB = Lead::factory()->create(['tenant_id' => $tenantB->id, 'status' => LeadStatus::New]);

        $this->actingAs($userA);

        // TenantScope hides foreign leadB (404 on route model binding).
        $this->get(route('leads.show', $leadB))->assertStatus(404);

        // Quick reply logs outreach and advances New -> Contacted.
        $this->post(route('leads.quick-reply', $leadA), [
            'channel' => 'whatsapp',
            'label' => 'Ik bel na 17:00',
        ])->assertRedirect();

        $this->assertSame(LeadStatus::Contacted, $leadA->fresh()->status);
        $this->assertDatabaseHas('lead_activities', [
            'lead_id' => $leadA->id,
            'content' => 'Quick reply (whatsapp): Ik bel na 17:00',
        ]);
    }
}
