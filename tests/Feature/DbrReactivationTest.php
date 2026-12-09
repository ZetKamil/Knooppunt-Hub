<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\DbrReactivationMail;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Verifies Day-1 Database Reactivation (DBR) CSV import, GDPR legal-basis guard, and formula sanitization.
 */
class DbrReactivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dbr_import_requires_gdpr_confirmation_and_queues_clean_emails(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'tenant_id' => null]);
        $tenant = Tenant::factory()->create([
            'name' => 'Midlands Haulage',
            'market_code' => 'UK',
            'werkenbij_config' => ['job_title' => 'HGV Class 1 Driver'],
        ]);

        $csv = "full_name,email\n\"=CMD Jan\",jan@example.com\nInvalid Row,not-an-email\nLiam Smith,liam@haulage.co.uk\n";
        $file = UploadedFile::fake()->createWithContent('old-candidates.csv', $csv);

        // Missing GDPR legal basis confirmation must fail validation.
        $this->actingAs($admin)->post(route('admin.tenants.dbr-import', $tenant->id), [
            'file' => $file,
            'gdpr_legal_basis_confirmed' => false,
        ])->assertSessionHasErrors('gdpr_legal_basis_confirmed');

        Mail::assertNothingQueued();

        // Valid upload queues only valid emails, sanitizes formula chars, and keeps leads table clean.
        $file2 = UploadedFile::fake()->createWithContent('old-candidates.csv', $csv);
        $this->actingAs($admin)->post(route('admin.tenants.dbr-import', $tenant->id), [
            'file' => $file2,
            'gdpr_legal_basis_confirmed' => true,
        ])->assertRedirect(route('admin.tenants.show', $tenant->id));

        Mail::assertQueued(DbrReactivationMail::class, 2);
        Mail::assertQueued(DbrReactivationMail::class, function (DbrReactivationMail $mail): bool {
            return $mail->hasTo('jan@example.com')
                && ! str_starts_with($mail->candidateName, '=')
                && $mail->marketCode === 'UK';
        });
        $this->assertDatabaseCount('leads', 0);
    }
}
