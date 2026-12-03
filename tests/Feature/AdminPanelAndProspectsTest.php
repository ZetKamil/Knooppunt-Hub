<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CampaignStatus;
use App\Enums\CampaignType;
use App\Enums\ProspectStatus;
use App\Enums\UserRole;
use App\Models\Campaign;
use App\Models\Prospect;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Verifies Super Admin tenant onboarding, API key rotation, manual ad stats, Prospects CRM, and CSV security.
 */
class AdminPanelAndProspectsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure regular client users receive 403 Forbidden on Super Admin routes.
     */
    public function test_non_super_admin_cannot_access_admin_routes(): void
    {
        $tenant = Tenant::factory()->create();
        $client = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Client,
        ]);

        $this->actingAs($client)->get(route('admin.tenants.index'))->assertForbidden();
        $this->actingAs($client)->get(route('admin.prospects.index'))->assertForbidden();
    }

    /**
     * Verify Super Admin can onboard a tenant with owner user and rotate its hashed API key.
     */
    public function test_super_admin_can_create_tenant_with_owner_and_rotate_api_key(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);

        $response = $this->actingAs($admin)->post(route('admin.tenants.store'), [
            'name' => 'Dakwerken Peeters',
            'slug' => 'dakwerken-peeters',
            'owner_name' => 'Karel Peeters',
            'owner_email' => 'karel@dakwerkenpeeters.be',
            'notification_phone' => '+32470112233',
        ]);

        $tenant = Tenant::where('slug', 'dakwerken-peeters')->firstOrFail();
        $response->assertRedirect(route('admin.tenants.show', $tenant->id));
        $response->assertSessionHas('generated_secrets');

        $plainKey = session('generated_secrets.api_key');
        $this->assertNotEmpty($plainKey);
        $this->assertSame(substr($plainKey, 0, 12), $tenant->api_key_prefix);
        $this->assertSame(hash('sha256', $plainKey), $tenant->api_key_hash);

        $this->assertDatabaseHas('users', [
            'email' => 'karel@dakwerkenpeeters.be',
            'tenant_id' => $tenant->id,
            'role' => UserRole::Client->value,
        ]);

        // Rotate API key and verify the hash changes.
        $this->actingAs($admin)->post(route('admin.tenants.rotate-api-key', $tenant->id))
            ->assertRedirect(route('admin.tenants.show', $tenant->id));

        $newKey = session('generated_secrets.api_key');
        $this->assertNotSame($plainKey, $newKey);
        $this->assertSame(hash('sha256', $newKey), $tenant->fresh()->api_key_hash);
    }

    /**
     * Ensure manual ad stats convert EUR to integer cents and scopeBindings prevents cross-tenant campaign access.
     */
    public function test_super_admin_manual_stats_converts_eur_to_cents_and_enforces_scope_bindings(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        $campaignA = Campaign::factory()->create([
            'tenant_id' => $tenantA->id,
            'type' => CampaignType::Recruitment,
            'status' => CampaignStatus::Active,
        ]);
        $campaignB = Campaign::factory()->create(['tenant_id' => $tenantB->id]);

        $this->actingAs($admin)->post(
            route('admin.tenants.campaigns.stats.store', ['tenant' => $tenantA->id, 'campaign' => $campaignA->id]),
            [
                'date' => '2026-12-03',
                'spend_eur' => '35.50',
                'impressions' => 1200,
                'clicks' => 30,
                'leads' => 3,
            ],
        )->assertRedirect(route('admin.tenants.show', $tenantA->id));

        $this->assertDatabaseHas('ad_stats_daily', [
            'campaign_id' => $campaignA->id,
            'spend_cents' => 3550,
            'leads' => 3,
        ]);

        // Mismatched tenant + campaign must return 404 via scopeBindings().
        $this->actingAs($admin)->post(
            route('admin.tenants.campaigns.stats.store', ['tenant' => $tenantA->id, 'campaign' => $campaignB->id]),
            [
                'date' => '2026-12-03',
                'spend_eur' => '10.00',
                'impressions' => 100,
                'clicks' => 1,
                'leads' => 0,
            ],
        )->assertNotFound();
    }

    /**
     * Verify prospect-to-tenant conversion and CSV formula-injection sanitization.
     */
    public function test_prospect_conversion_and_csv_formula_sanitization(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);

        // Test CSV import neutralizes leading formula characters.
        $csvContent = "company_name,industry,city,owner_name,phone,email\n\"=CMD|'calc'!A0 Bouw\",Bouw,Roeselare,Jan,+32470998877,jan@bouw.be\n";
        $file = UploadedFile::fake()->createWithContent('prospects.csv', $csvContent);

        $this->actingAs($admin)->post(route('admin.prospects.import'), ['file' => $file])
            ->assertRedirect(route('admin.prospects.index'));

        $prospect = Prospect::firstOrFail();
        $this->assertStringStartsNotWith('=', $prospect->company_name);

        // Test CSV export prefixes dangerous cells with a single quote.
        $prospect->update(['notes' => '=HYPERLINK("http://evil.test")']);
        $exportResponse = $this->actingAs($admin)->get(route('admin.prospects.export'));
        $exportResponse->assertOk();
        $this->assertStringContainsString("'=HYPERLINK", $exportResponse->streamedContent());

        // Convert prospect to Tenant + Owner.
        $this->actingAs($admin)->post(route('admin.prospects.convert', $prospect->id))
            ->assertRedirect();

        $this->assertSame(ProspectStatus::Converted, $prospect->fresh()->status);
        $this->assertDatabaseHas('users', ['email' => 'jan@bouw.be', 'role' => UserRole::Client->value]);
    }
}
