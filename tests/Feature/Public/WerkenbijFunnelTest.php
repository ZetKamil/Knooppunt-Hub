<?php

declare(strict_types=1);

namespace Tests\Feature\Public;

use App\Jobs\SendLeadAlertJob;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WerkenbijFunnelTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_werkenbij_page_loads_for_active_tenant(): void
    {
        $tenant = Tenant::factory()->create(['is_active' => true]);

        $this->get(route('werkenbij.show', $tenant->slug))
            ->assertStatus(200);
    }

    public function test_inactive_tenant_werkenbij_page_returns_404(): void
    {
        $tenant = Tenant::factory()->create(['is_active' => false]);

        $this->get(route('werkenbij.show', $tenant->slug))
            ->assertStatus(404);
    }

    public function test_werkenbij_submission_requires_gdpr_consent(): void
    {
        $tenant = Tenant::factory()->create(['is_active' => true]);

        $this->post(route('werkenbij.store', $tenant->slug), [
            'full_name' => 'Bram Willems',
            'phone' => '+32475112233',
            'extra_data' => ['vraag_1' => '3 jaar'],
            'gdpr_consent' => false,
        ])->assertSessionHasErrors(['gdpr_consent']);
    }

    public function test_werkenbij_submission_creates_lead_and_dispatches_alert(): void
    {
        Queue::fake();

        $tenant = Tenant::factory()->create(['is_active' => true]);

        $this->post(route('werkenbij.store', $tenant->slug), [
            'full_name' => 'Bram Willems',
            'phone' => '+32475112233',
            'email' => 'bram@example.be',
            'extra_data' => ['vraag_1' => '3 jaar', 'vraag_2' => 'Rijbewijs C', 'vraag_3' => 'Direct'],
            'gdpr_consent' => true,
            'gdpr_talent_pool_consent' => true,
            'whatsapp_opt_in' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'tenant_id' => $tenant->id,
            'source' => 'werkenbij',
            'full_name' => 'Bram Willems',
            'gdpr_talent_pool_consent' => true,
            'whatsapp_opt_in' => true,
        ]);

        Queue::assertPushed(SendLeadAlertJob::class);
    }
}
