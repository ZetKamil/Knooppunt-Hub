<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Campaign;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LeadApiIngestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_rejects_missing_or_invalid_api_key(): void
    {
        $this->postJson('/api/v1/leads', [])->assertStatus(401);

        $this->withHeader('X-API-Key', 'kh_live_invalid_key_12345')
            ->postJson('/api/v1/leads', [])
            ->assertStatus(401);
    }

    public function test_api_rejects_inactive_tenant(): void
    {
        $rawKey = 'kh_live_'.Str::random(32);

        Tenant::factory()->create([
            'api_key_prefix' => substr($rawKey, 0, 12),
            'api_key_hash' => hash('sha256', $rawKey),
            'is_active' => false,
        ]);

        $this->withHeader('X-API-Key', $rawKey)
            ->postJson('/api/v1/leads', [
                'full_name' => 'Jan Janssens',
                'phone' => '+32470112233',
                'gdpr_consent' => true,
            ])
            ->assertStatus(403);
    }

    public function test_api_rejects_missing_gdpr_consent_and_foreign_campaign(): void
    {
        $rawKey = 'kh_live_'.Str::random(32);

        Tenant::factory()->create([
            'api_key_prefix' => substr($rawKey, 0, 12),
            'api_key_hash' => hash('sha256', $rawKey),
            'is_active' => true,
        ]);

        $tenantB = Tenant::factory()->create();
        $foreignCampaign = Campaign::factory()->create(['tenant_id' => $tenantB->id]);

        $this->withHeader('X-API-Key', $rawKey)
            ->postJson('/api/v1/leads', [
                'full_name' => 'Jan Janssens',
                'phone' => '+32470112233',
                'campaign_id' => $foreignCampaign->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['gdpr_consent', 'campaign_id']);
    }

    public function test_api_creates_lead_with_valid_key_and_gdpr_consent(): void
    {
        $rawKey = 'kh_live_'.Str::random(32);

        $tenant = Tenant::factory()->create([
            'api_key_prefix' => substr($rawKey, 0, 12),
            'api_key_hash' => hash('sha256', $rawKey),
            'is_active' => true,
        ]);

        $campaign = Campaign::factory()->create(['tenant_id' => $tenant->id]);

        $response = $this->withHeader('X-API-Key', $rawKey)
            ->postJson('/api/v1/leads', [
                'full_name' => 'Jan Janssens',
                'phone' => '+32470112233',
                'email' => 'jan@example.be',
                'campaign_id' => $campaign->id,
                'gdpr_consent' => true,
                'gdpr_talent_pool_consent' => true,
                'whatsapp_opt_in' => false,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.full_name', 'Jan Janssens')
            ->assertJsonPath('data.source', 'api_website');

        $this->assertDatabaseHas('leads', [
            'tenant_id' => $tenant->id,
            'campaign_id' => $campaign->id,
            'full_name' => 'Jan Janssens',
            'gdpr_talent_pool_consent' => true,
        ]);

        $this->assertDatabaseHas('lead_activities', [
            'content' => 'Nieuwe lead ontvangen via api_website.',
        ]);
    }
}
