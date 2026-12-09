<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ProspectStatus;
use App\Mail\AgencyContactInquiryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AgencyContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_inquiry_persists_prospect_with_notes_and_queues_mail(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'owner_name' => 'Marc De Vos',
            'company_name' => 'Dakwerken De Vos BV',
            'phone' => '+32 472 11 22 33',
            'email' => 'marc@devos-dak.be',
            'city' => 'Roeselare',
            'notes' => 'Wij zoeken 2 ervaren dakwerkers voor hellende daken in regio Roeselare.',
            'website_hp' => '',
        ]);

        $response
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('prospects', [
            'source' => 'website_contact',
            'company_name' => 'Dakwerken De Vos BV',
            'owner_name' => 'Marc De Vos',
            'phone' => '+32 472 11 22 33',
            'email' => 'marc@devos-dak.be',
            'city' => 'Roeselare',
            'notes' => 'Wij zoeken 2 ervaren dakwerkers voor hellende daken in regio Roeselare.',
            'status' => ProspectStatus::Interested->value,
        ]);

        Mail::assertQueued(AgencyContactInquiryMail::class, function (AgencyContactInquiryMail $mail): bool {
            return $mail->hasTo((string) config('knooppunt.contact_email'))
                && $mail->prospect->company_name === 'Dakwerken De Vos BV';
        });
    }

    public function test_public_contact_validation_rejects_missing_required_fields(): void
    {
        Mail::fake();

        $response = $this->from(route('home'))->post(route('contact.store'), [
            'owner_name' => '',
            'company_name' => '',
            'phone' => '',
            'email' => 'invalid-email',
        ]);

        $response
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors(['owner_name', 'company_name', 'phone', 'email']);

        $this->assertDatabaseCount('prospects', 0);
        Mail::assertNothingQueued();
    }

    public function test_honeypot_submission_silently_discards_spam(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'owner_name' => 'Bot Spammer',
            'company_name' => 'Spam Corp',
            'phone' => '+32470000000',
            'notes' => 'Buy cheap SEO links now',
            'website_hp' => 'https://spam.example',
        ]);

        $response
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('success');

        $this->assertDatabaseCount('prospects', 0);
        Mail::assertNothingQueued();
    }

    public function test_public_contact_endpoint_is_rate_limited(): void
    {
        Mail::fake();

        $payload = [
            'owner_name' => 'Jan Janssens',
            'company_name' => 'Transport Janssens',
            'phone' => '+32 470 55 44 33',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), $payload)->assertRedirect();
        }

        $this->post(route('contact.store'), $payload)->assertStatus(429);
    }
}
