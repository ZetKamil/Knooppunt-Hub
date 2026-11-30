<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class MultiTenancyIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_only_sees_leads_belonging_to_their_tenant(): void
    {
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        $userA = User::factory()->make();
        $userA->tenant_id = $tenantA->id;
        $userA->role = UserRole::Client;
        $userA->save();

        Lead::factory()->create(['tenant_id' => $tenantA->id]);
        Lead::factory()->create(['tenant_id' => $tenantB->id]);

        $this->actingAs($userA);

        $visibleLeads = Lead::all();

        $this->assertCount(1, $visibleLeads);
        $this->assertSame($tenantA->id, $visibleLeads->first()->tenant_id);
    }

    public function test_stateless_for_tenant_scope_works_without_authenticated_user(): void
    {
        // 1. ARRANGE: tworzymy 2 firmy i po 1 leadzie dla każdej (nikt nie jest zalogowany!)
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        Lead::factory()->create(['tenant_id' => $tenantA->id]);
        Lead::factory()->create(['tenant_id' => $tenantB->id]);

        // 2. ACT: pobieramy leady jawnie dla Tenanta B (tak jak zrobi to kolejka/Cron)
        $tenantBLeads = Lead::forTenant($tenantB)->get();

        // 3. ASSERT: ma wrócić dokładnie 1 lead i musi należeć do Tenanta B
        $this->assertCount(1, $tenantBLeads);
        $this->assertSame($tenantB->id, $tenantBLeads->first()->tenant_id);
    }

    public function test_policy_blocks_cross_tenant_view_but_allows_super_admin(): void
    {
        // 1. ARRANGE: Klient A (firma A), Super Admin (bez firmy) i Lead z firmy B
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        $userA = User::factory()->make();
        $userA->tenant_id = $tenantA->id;
        $userA->role = UserRole::Client;
        $userA->save();

        $superAdmin = User::factory()->make();
        $superAdmin->tenant_id = null;
        $superAdmin->role = UserRole::SuperAdmin;
        $superAdmin->save();

        $leadB = Lead::factory()->create(['tenant_id' => $tenantB->id]);

        // 2. ACT & 3. ASSERT: pytamy Policy (Gate) o zgodę na 'view'
        $this->assertFalse(Gate::forUser($userA)->allows('view', $leadB));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('view', $leadB));
    }
}
