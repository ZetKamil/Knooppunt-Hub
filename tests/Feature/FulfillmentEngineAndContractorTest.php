<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Fulfillment\ApplyBlueprintToTenantAction;
use App\Enums\FulfillmentTaskStatus;
use App\Enums\UserRole;
use App\Models\FulfillmentTask;
use App\Models\NicheBlueprint;
use App\Models\Prospect;
use App\Models\Tenant;
use App\Models\User;
use App\Services\EmploymentComplianceLinter;
use Database\Seeders\NicheBlueprintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Verifies Phase 2 Fulfillment Engine: Blueprints, Multi-Market Compliance Linter, and Contractor Isolation.
 */
class FulfillmentEngineAndContractorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure EmploymentComplianceLinter enforces market-specific radius and forbidden terms for BE and UK.
     */
    public function test_compliance_linter_enforces_be_and_uk_market_rules(): void
    {
        $linter = new EmploymentComplianceLinter;

        $beWarnings = $linter->lint(
            ['primary_texts' => ['Wij zoeken een jonge en dynamische dakwerker.']],
            ['headlines' => ['Super lange kop die veel meer dan dertig tekens bevat']],
            10,
            'BE',
        );

        $this->assertCount(4, $beWarnings); // radius <15, 'jong' (no match for 'jonge'? wait 'jonge' IS in list), 'dynamisch'?, headline > 30
        $this->assertNotEmpty($beWarnings);

        $ukWarnings = $linter->lint(
            ['primary_texts' => ['Looking for a young energetic Class 1 driver.']],
            ['headlines' => ['HGV Class 1 Driver']],
            20, // UK min is 25 km
            'UK',
        );

        $this->assertCount(3, $ukWarnings); // radius < 25km, 'young', 'energetic'
    }

    /**
     * Ensure converting a Prospect applies its Blueprint, sets werkenbij_config, campaign, pack, and 5 tasks.
     */
    public function test_converting_prospect_clones_blueprint_pack_and_fulfillment_tasks(): void
    {
        $this->seed(NicheBlueprintSeeder::class);

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $ukBlueprint = NicheBlueprint::where('slug', 'hgv-driver-uk')->firstOrFail();

        $prospect = Prospect::factory()->create([
            'company_name' => 'Midlands Haulage Ltd',
            'city' => 'Birmingham',
            'email' => 'ops@midlandshaulage.co.uk',
            'niche_blueprint_id' => $ukBlueprint->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.prospects.convert', $prospect->id))
            ->assertRedirect();

        $tenant = Tenant::where('name', 'Midlands Haulage Ltd')->firstOrFail();

        $this->assertSame('UK', $tenant->market_code);
        $this->assertSame($ukBlueprint->id, $tenant->niche_blueprint_id);
        $this->assertNotEmpty($tenant->werkenbij_config['benefits'] ?? []);
        $this->assertDatabaseHas('campaigns', [
            'tenant_id' => $tenant->id,
            'special_ad_category' => 'EMPLOYMENT',
            'target_radius_km' => 30,
        ]);
        $this->assertDatabaseCount('tenant_campaign_packs', 1);
        $this->assertSame(5, FulfillmentTask::query()->forTenant($tenant)->count());
    }

    /**
     * Ensure Contractor only sees assigned tasks, gets 403 on client/admin routes, and receives no financial fields.
     */
    public function test_contractor_is_strictly_isolated_from_financials_leads_and_other_tasks(): void
    {
        $this->seed(NicheBlueprintSeeder::class);

        $contractor = User::factory()->create([
            'role' => UserRole::Contractor,
            'tenant_id' => null,
            'contractor_specialty' => 'designer',
        ]);
        $otherContractor = User::factory()->create([
            'role' => UserRole::Contractor,
            'tenant_id' => null,
        ]);

        $tenant = Tenant::factory()->create(['name' => 'Dakwerken Peeters']);
        $blueprint = NicheBlueprint::where('slug', 'dakwerker')->firstOrFail();
        app(ApplyBlueprintToTenantAction::class)->execute($tenant, $blueprint, ['city' => 'Roeselare']);

        $assignedTask = FulfillmentTask::query()->forTenant($tenant)->where('sort_order', 2)->firstOrFail();
        $assignedTask->assigned_to_user_id = $contractor->id;
        $assignedTask->save();

        $otherTask = FulfillmentTask::query()->forTenant($tenant)->where('sort_order', 3)->firstOrFail();
        $otherTask->assigned_to_user_id = $otherContractor->id;
        $otherTask->save();

        // Contractor cannot access client dashboard, leads, report settings, or admin routes.
        $this->actingAs($contractor)->get(route('dashboard'))->assertForbidden();
        $this->actingAs($contractor)->get(route('leads.index'))->assertForbidden();
        $this->actingAs($contractor)->get(route('settings.reports.edit'))->assertForbidden();
        $this->actingAs($contractor)->get(route('admin.tenants.index'))->assertForbidden();

        // Contractor sees ONLY their assigned task and zero financial/API keys.
        $response = $this->actingAs($contractor)->get(route('contractor.tasks.index'));
        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Contractor/Tasks/Index')
            ->has('tasks', 1)
            ->where('tasks.0.id', $assignedTask->id)
            ->missing('tasks.0.api_key_hash')
            ->missing('tasks.0.spend_cents')
        );

        // Contractor cannot update another contractor's task.
        $this->actingAs($contractor)->patch(route('contractor.tasks.update', $otherTask->id), [
            'status' => FulfillmentTaskStatus::Done->value,
        ])->assertForbidden();

        // Contractor CAN update their own assigned task with a deliverable URL.
        $this->actingAs($contractor)->patch(route('contractor.tasks.update', $assignedTask->id), [
            'status' => FulfillmentTaskStatus::InReview->value,
            'deliverable_url' => 'https://drive.google.com/file/d/123',
        ])->assertRedirect(route('contractor.tasks.index'));

        $this->assertSame(FulfillmentTaskStatus::InReview, $assignedTask->fresh()->status);
    }
}
