<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Prospect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->has('canLogin')
                ->has('agency', fn (Assert $agency) => $agency
                    ->hasAll([
                        'brand_name',
                        'legal_name',
                        'legal_form',
                        'street_address',
                        'kbo_number',
                        'vat_number',
                        'rpr_city',
                        'city',
                        'contact_email',
                        'privacy_email',
                        'contact_phone',
                    ])
                    ->missing('founder_name')
                )
                ->missing('laravelVersion')
                ->missing('phpVersion')
                ->missing('canRegister')
            );
    }

    public function test_public_legal_pages_are_accessible(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Privacy')
                ->has('agency')
            );

        $this->get(route('data-deletion'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/DataDeletion')
                ->has('agency')
            );
    }

    public function test_public_prospect_demo_returns_200(): void
    {
        $prospect = Prospect::factory()->create([
            'company_name' => 'Bouwbedrijf De Vos',
            'pitch_token' => 'demo-devos-2026',
            'pitch_expires_at' => now()->addDays(7),
            'pitch_config' => [
                'company_name' => 'Bouwbedrijf De Vos',
                'city' => 'Roeselare',
                'hourly_wage_cents' => 1950,
                'interim_coeff_bps' => 205,
            ],
        ]);

        $this->get(route('demo.show', $prospect->pitch_token))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/ProspectDemo')
                ->where('pitchToken', 'demo-devos-2026')
                ->where('demo.company_name', 'Bouwbedrijf De Vos')
            );
    }
}
