<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\FulfillmentTask;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Redacted task resource for external Contractors—exposes briefs and copy, never financials or lead PII.
 *
 * @mixin FulfillmentTask
 */
class ContractorTaskResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'task_type' => $this->task_type->value,
            'task_type_label' => $this->task_type->label(),
            'title' => $this->title,
            'instructions' => $this->instructions,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'deliverable_url' => $this->deliverable_url,
            'contractor_notes' => $this->contractor_notes,
            'tenant_name' => $this->tenant?->name,
            'tenant_city' => $this->tenant?->custom_values['city'] ?? null,
            'meta_ad_copy' => $this->campaignPack?->meta_ad_copy,
            'google_ad_copy' => $this->campaignPack?->google_ad_copy,
            'creative_brief' => $this->campaignPack?->creative_brief,
            'assets' => $this->tenant?->assets->map(fn ($asset): array => [
                'id' => $asset->id,
                'type' => $asset->type,
                'label' => $asset->label,
                'external_url' => $asset->external_url,
            ])->values()->all() ?? [],
        ];
    }
}
