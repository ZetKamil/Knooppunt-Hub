<?php

declare(strict_types=1);

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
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
                        'founder_name',
                        'contact_email',
                        'privacy_email',
                        'contact_phone',
                    ])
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
}
