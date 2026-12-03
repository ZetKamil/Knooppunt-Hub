<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Leads\CreateLeadAction;
use App\DTOs\CreateLeadData;
use App\Models\Lead;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\Backoff;
use Illuminate\Queue\Attributes\FailOnTimeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Fetches Meta Lead Ads form details via Graph API and ingests the lead idempotently.
 */
#[Tries(3)]
#[Backoff([30, 120])]
#[FailOnTimeout]
class ProcessMetaLeadWebhookJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $pageId,
        public readonly string $leadgenId,
        public readonly ?string $formId = null,
    ) {}

    public function handle(CreateLeadAction $createLead): void
    {
        // Idempotency guard: Meta may deliver the same leadgen webhook more than once.
        if (Lead::query()->where('external_lead_id', $this->leadgenId)->exists()) {
            return;
        }

        $tenant = Tenant::query()
            ->where('fb_page_id', $this->pageId)
            ->where('is_active', true)
            ->first();

        if ($tenant === null) {
            Log::warning('Meta webhook ignored: no active tenant matched fb_page_id.', [
                'fb_page_id' => $this->pageId,
            ]);

            return;
        }

        $accessToken = config('services.meta.access_token');
        if (! is_string($accessToken) || $accessToken === '') {
            Log::warning('Meta webhook skipped: META_SYSTEM_USER_TOKEN is not configured.', [
                'tenant_id' => $tenant->id,
            ]);

            return;
        }

        $version = config('services.meta.graph_version', 'v21.0');
        $response = Http::withToken($accessToken)
            ->timeout(10)
            ->get("https://graph.facebook.com/{$version}/{$this->leadgenId}", [
                'fields' => 'id,created_time,field_data',
            ]);

        if ($response->failed()) {
            $response->throw();
        }

        $fieldMap = $this->extractFieldMap($response->json('field_data', []));

        $fullName = $fieldMap['full_name']
            ?? trim(($fieldMap['first_name'] ?? '').' '.($fieldMap['last_name'] ?? ''))
            ?: 'Meta Lead';

        $dto = new CreateLeadData(
            source: 'meta_lead_ads',
            fullName: $fullName,
            phone: $fieldMap['phone_number'] ?? $fieldMap['phone'] ?? '',
            email: $fieldMap['email'] ?? null,
            externalLeadId: $this->leadgenId,
            extraData: array_filter([
                'form_id' => $this->formId,
                'meta_fields' => $fieldMap,
            ]),
        );

        $createLead->execute($tenant, $dto);
    }

    /**
     * Flatten Meta Graph API field_data list into a key => value map.
     *
     * @param  array<int, array{name?: string, values?: array<int, string>}>  $fieldData
     * @return array<string, string>
     */
    private function extractFieldMap(array $fieldData): array
    {
        $map = [];

        foreach ($fieldData as $field) {
            $name = $field['name'] ?? null;
            $value = $field['values'][0] ?? null;

            if (is_string($name) && $name !== '' && is_string($value) && $value !== '') {
                $map[strtolower($name)] = $value;
            }
        }

        return $map;
    }
}
