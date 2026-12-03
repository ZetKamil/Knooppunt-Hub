<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\AuditProspectJob;
use App\Models\Prospect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Verifies Google Places ToS 3.2.3 discovery, SSRF defenses, and OWASP LLM01 prompt delimiters.
 */
class ProspectDiscoveryAndAuditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure prospects:discover stores only google_place_id and search metadata without duplicates.
     */
    public function test_prospects_discover_stores_place_ids_and_skips_duplicates(): void
    {
        Config::set('services.google_places.api_key', 'fake-places-key');

        Http::fake([
            'places.googleapis.com/*' => Http::response([
                'places' => [
                    ['id' => 'ChIJ_ABC_123'],
                ],
            ], 200),
        ]);

        $this->artisan('prospects:discover --limit=1')->assertSuccessful();

        $this->assertDatabaseCount('prospects', 1);
        $this->assertDatabaseHas('prospects', [
            'google_place_id' => 'ChIJ_ABC_123',
            'source' => 'google_places',
        ]);

        // Second run with the same place ID must not create a duplicate.
        $this->artisan('prospects:discover --limit=1')->assertSuccessful();
        $this->assertDatabaseCount('prospects', 1);
    }

    /**
     * Ensure AuditProspectJob blocks private, loopback, and cloud metadata IPs (SSRF protection).
     */
    public function test_audit_job_blocks_ssrf_private_and_metadata_ips(): void
    {
        Http::fake();

        $job = new AuditProspectJob(1);

        $this->assertNull($job->resolveSafeTarget('http://127.0.0.1/admin'));
        $this->assertNull($job->resolveSafeTarget('http://169.254.169.254/latest/meta-data/'));
        $this->assertNull($job->resolveSafeTarget('http://192.168.1.1/router'));
        $this->assertNull($job->resolveSafeTarget('file:///etc/passwd'));

        $prospect = Prospect::factory()->create([
            'website_url' => 'http://169.254.169.254/latest/meta-data/',
        ]);

        (new AuditProspectJob($prospect->id))->handle();

        Http::assertNothingSent();
        $this->assertNull($prospect->fresh()->ai_audit_summary);
    }

    /**
     * Ensure AuditProspectJob wraps untrusted HTML in XML delimiters and saves Gemini audit summary.
     */
    public function test_audit_job_isolates_untrusted_content_and_saves_summary(): void
    {
        Config::set('services.gemini.api_key', 'fake-gemini-key');

        Http::fake([
            '93.184.216.34*' => Http::response('<html><script>alert(1)</script><body><h1>Dakwerken De Vos</h1><p>Wij zoeken dakwerkers.</p></body></html>', 200),
            'example.com/*' => Http::response('<html><script>alert(1)</script><body><h1>Dakwerken De Vos</h1><p>Wij zoeken dakwerkers.</p></body></html>', 200),
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Dakwerken De Vos zoekt ervaren dakwerkers in Roeselare.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $prospect = Prospect::factory()->create([
            'website_url' => 'https://93.184.216.34',
        ]);

        (new AuditProspectJob($prospect->id))->handle();

        $this->assertSame(
            'Dakwerken De Vos zoekt ervaren dakwerkers in Roeselare.',
            $prospect->fresh()->ai_audit_summary,
        );

        Http::assertSent(function ($request): bool {
            if (! str_contains($request->url(), 'generativelanguage.googleapis.com')) {
                return false;
            }

            $promptText = $request->data()['contents'][0]['parts'][0]['text'] ?? '';

            return str_contains($promptText, '<untrusted_website_content>')
                && str_contains($promptText, '</untrusted_website_content>')
                && ! str_contains($promptText, '<script>');
        });
    }
}
