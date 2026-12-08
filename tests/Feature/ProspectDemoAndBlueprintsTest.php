<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Prospect;
use App\Models\User;
use Database\Seeders\NicheBlueprintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Verifies Phase 1 Sales Engine: NicheBlueprints, instant /demo/{pitch_token} generation, and sandbox simulation.
 */
class ProspectDemoAndBlueprintsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure Super Admin can generate a personalized demo link and public access respects noindex and data privacy.
     */
    public function test_admin_can_generate_pitch_demo_and_public_view_hides_private_crm_data(): void
    {
        $this->seed(NicheBlueprintSeeder::class);

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $prospect = Prospect::factory()->create([
            'company_name' => 'Dakwerken De Vos',
            'industry' => 'Dakwerker',
            'city' => 'Roeselare',
            'phone' => '+32470112233',
            'email' => 'secret@devos.be',
            'notes' => 'CONFIDENTIAL INTERNAL NOTE',
            'ai_audit_summary' => 'INTERNAL AUDIT ONLY',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.prospects.pitch', $prospect->id))
            ->assertRedirect()
            ->assertSessionHas('generated_pitch');

        $prospect->refresh();
        $this->assertNotNull($prospect->pitch_token);
        $this->assertNotNull($prospect->niche_blueprint_id);

        $response = $this->get(route('demo.show', $prospect->pitch_token));
        $response->assertOk();
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $response->assertDontSee('CONFIDENTIAL INTERNAL NOTE');
        $response->assertDontSee('secret@devos.be');
        $response->assertDontSee('INTERNAL AUDIT ONLY');

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Public/ProspectDemo')
            ->where('demo.company_name', 'Dakwerken De Vos')
            ->where('demo.city', 'Roeselare')
        );
    }

    /**
     * Ensure sandbox simulation flashes demo alert without writing rows to the GDPR leads table.
     */
    public function test_demo_simulation_does_not_persist_to_leads_table(): void
    {
        $this->seed(NicheBlueprintSeeder::class);

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $prospect = Prospect::factory()->create(['industry' => 'Transport']);

        $this->actingAs($admin)->post(route('admin.prospects.pitch', $prospect->id));
        $prospect->refresh();

        $this->post(route('demo.simulate', $prospect->pitch_token), [
            'full_name' => 'Test Zaakvoerder',
            'phone' => '+32470998877',
        ])
            ->assertRedirect(route('demo.show', $prospect->pitch_token))
            ->assertSessionHas('demo_simulated.full_name', 'Test Zaakvoerder');

        $this->assertDatabaseCount('leads', 0);
    }

    /**
     * Ensure expired pitch tokens return 404 Not Found.
     */
    public function test_expired_demo_returns_404(): void
    {
        $prospect = Prospect::factory()->create([
            'pitch_token' => 'expired-token-123',
            'pitch_config' => ['company_name' => 'Test'],
            'pitch_expires_at' => now()->subDay(),
        ]);

        $this->get(route('demo.show', $prospect->pitch_token))->assertNotFound();
    }
}
