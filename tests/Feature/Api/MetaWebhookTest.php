<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Jobs\ProcessMetaLeadWebhookJob;
use App\Jobs\SendLeadAlertJob;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Verifies Meta Lead Ads webhook handshake, HMAC signature validation, queueing, and deduplication.
 */
class MetaWebhookTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure GET verification returns hub.challenge on valid token and 403 on mismatch.
     */
    public function test_meta_webhook_get_verification(): void
    {
        Config::set('services.meta.webhook_verify_token', 'my-verify-token');

        $this->get('/api/webhooks/meta?hub.mode=subscribe&hub.verify_token=my-verify-token&hub.challenge=987654')
            ->assertOk()
            ->assertSeeText('987654');

        $this->get('/api/webhooks/meta?hub.mode=subscribe&hub.verify_token=wrong-token&hub.challenge=987654')
            ->assertForbidden();
    }

    /**
     * Ensure POST rejects invalid HMAC signatures and queues valid leadgen payloads.
     */
    public function test_meta_webhook_post_validates_hmac_and_queues_job(): void
    {
        Queue::fake();
        Config::set('services.meta.app_secret', 'super-secret-app-key');

        $payload = json_encode([
            'object' => 'page',
            'entry' => [
                [
                    'id' => 'page_111',
                    'changes' => [
                        [
                            'field' => 'leadgen',
                            'value' => [
                                'page_id' => 'page_111',
                                'leadgen_id' => 'lg_999',
                                'form_id' => 'form_222',
                            ],
                        ],
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        // Invalid signature must be rejected with 403.
        $this->call('POST', '/api/webhooks/meta', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => 'sha256=invalid',
        ], $payload)->assertForbidden();

        Queue::assertNothingPushed();

        // Valid HMAC signature over raw body must queue ProcessMetaLeadWebhookJob.
        $validSignature = 'sha256='.hash_hmac('sha256', $payload, 'super-secret-app-key');

        $this->call('POST', '/api/webhooks/meta', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $validSignature,
        ], $payload)->assertOk();

        Queue::assertPushed(ProcessMetaLeadWebhookJob::class, function (ProcessMetaLeadWebhookJob $job): bool {
            return $job->pageId === 'page_111'
                && $job->leadgenId === 'lg_999'
                && $job->formId === 'form_222';
        });
    }

    /**
     * Ensure ProcessMetaLeadWebhookJob fetches Graph API fields and deduplicates repeated leadgen_id.
     */
    public function test_process_meta_lead_job_ingests_and_deduplicates(): void
    {
        Queue::fake([SendLeadAlertJob::class]);
        Config::set('services.meta.access_token', 'fake-system-token');

        $tenant = Tenant::factory()->create([
            'fb_page_id' => 'page_111',
            'is_active' => true,
        ]);

        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'id' => 'lg_999',
                'field_data' => [
                    ['name' => 'full_name', 'values' => ['Bram Vermeulen']],
                    ['name' => 'phone_number', 'values' => ['+32470556677']],
                    ['name' => 'email', 'values' => ['bram@example.be']],
                ],
            ], 200),
        ]);

        ProcessMetaLeadWebhookJob::dispatchSync('page_111', 'lg_999', 'form_222');

        $this->assertDatabaseHas('leads', [
            'tenant_id' => $tenant->id,
            'external_lead_id' => 'lg_999',
            'full_name' => 'Bram Vermeulen',
            'source' => 'meta_lead_ads',
        ]);

        // Second delivery with same leadgen_id must not create a duplicate or call Graph API again.
        ProcessMetaLeadWebhookJob::dispatchSync('page_111', 'lg_999', 'form_222');

        $this->assertDatabaseCount('leads', 1);
        Http::assertSentCount(1);
    }
}
