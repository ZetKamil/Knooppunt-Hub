<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates agency Super Admin input when onboarding a new client tenant and owner account.
 */
class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('tenants', 'slug')],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')],
            'notification_email' => ['nullable', 'email:rfc', 'max:255'],
            'notification_phone' => ['nullable', 'string', 'max:30'],
            'telegram_chat_id' => ['nullable', 'string', 'max:64'],
            'meta_ad_account_id' => ['nullable', 'string', 'max:64'],
            'fb_page_id' => ['nullable', 'string', 'max:64'],
            'ga4_property_id' => ['nullable', 'string', 'max:64'],
            'werkenbij_config' => ['nullable', 'array'],
            'werkenbij_config.job_title' => ['nullable', 'string', 'max:120'],
            'werkenbij_config.primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'werkenbij_config.questions' => ['nullable', 'array', 'max:3'],
            'werkenbij_config.questions.*' => ['required', 'string', 'max:200'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
