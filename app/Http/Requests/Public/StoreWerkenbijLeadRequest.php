<?php

declare(strict_types=1);

namespace App\Http\Requests\Public;

use App\DTOs\CreateLeadData;
use Illuminate\Foundation\Http\FormRequest;

class StoreWerkenbijLeadRequest extends FormRequest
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
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'extra_data' => ['required', 'array'],
            'extra_data.*' => ['required', 'string', 'max:500'],
            'gdpr_consent' => ['required', 'accepted'],
            'gdpr_talent_pool_consent' => ['sometimes', 'boolean'],
            'whatsapp_opt_in' => ['sometimes', 'boolean'],
        ];
    }

    public function toDto(int $estimatedValueCents = 0): CreateLeadData
    {
        $validated = $this->validated();

        return new CreateLeadData(
            source: 'werkenbij',
            fullName: $validated['full_name'],
            phone: $validated['phone'],
            email: $validated['email'] ?? null,
            estimatedValueCents: $estimatedValueCents,
            extraData: $validated['extra_data'],
            gdprTalentPoolConsent: (bool) ($validated['gdpr_talent_pool_consent'] ?? false),
            whatsappOptIn: (bool) ($validated['whatsapp_opt_in'] ?? false),
        );
    }
}
