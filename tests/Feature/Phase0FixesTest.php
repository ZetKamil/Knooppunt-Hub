<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Jobs\AuditProspectJob;
use App\Models\Prospect;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Verifies Phase 0 bugfixes: preserving werkenbij_config on partial updates and dispatching AI audits from Admin CRM.
 */
class Phase0FixesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure updating tenant settings without werkenbij_config preserves the existing funnel configuration.
     */
    public function test_tenant_update_preserves_werkenbij_config_when_omitted(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $existingConfig = [
            'job_title' => 'Ervaren Dakwerker',
            'primary_color' => '#1E40AF',
            'questions' => ['Hoeveel jaar ervaring?'],
        ];

        $tenant = Tenant::factory()->create([
            'name' => 'Dakwerken De Vos',
            'slug' => 'dakwerken-de-vos',
            'werkenbij_config' => $existingConfig,
        ]);

        $this->actingAs($admin)->patch(route('admin.tenants.update', $tenant->id), [
            'name' => 'Dakwerken De Vos NV',
            'slug' => 'dakwerken-de-vos',
            'is_active' => true,
        ])->assertRedirect(route('admin.tenants.show', $tenant->id));

        $this->assertSame($existingConfig, $tenant->fresh()->werkenbij_config);
    }

    /**
     * Ensure Super Admin can queue AuditProspectJob from the Prospects CRM when website_url is present.
     */
    public function test_admin_can_dispatch_ai_audit_for_prospect(): void
    {
        Queue::fake();

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $prospect = Prospect::factory()->create([
            'website_url' => 'https://example.com',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.prospects.audit', $prospect->id))
            ->assertRedirect();

        Queue::assertPushed(AuditProspectJob::class, fn (AuditProspectJob $job): bool => $job->prospectId === $prospect->id);
    }
}
