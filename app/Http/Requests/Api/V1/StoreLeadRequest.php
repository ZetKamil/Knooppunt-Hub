<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\DTOs\CreateLeadData;
use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Tenant $tenant */
        $tenant = $this->attributes->get('tenant');

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'campaign_id' => [
                'nullable',
                'integer',
                Rule::exists('campaigns', 'id')->where('tenant_id', $tenant->id),
            ],
            'gdpr_consent' => ['required', 'accepted'],
            'gdpr_talent_pool_consent' => ['sometimes', 'boolean'],
            'whatsapp_opt_in' => ['sometimes', 'boolean'],
            'extra_data' => ['sometimes', 'array'],
        ];
    }

    public function toDto(): CreateLeadData
    {
        $validated = $this->validated();

        return new CreateLeadData(
            source: 'api_website',
            fullName: $validated['full_name'],
            phone: $validated['phone'],
            email: $validated['email'] ?? null,
            campaignId: isset($validated['campaign_id']) ? (int) $validated['campaign_id'] : null,
            extraData: $validated['extra_data'] ?? [],
            gdprTalentPoolConsent: (bool) ($validated['gdpr_talent_pool_consent'] ?? false),
            whatsappOptIn: (bool) ($validated['whatsapp_opt_in'] ?? false),
        );
    }
}
