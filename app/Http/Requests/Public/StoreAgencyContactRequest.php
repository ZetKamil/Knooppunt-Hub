<?php

declare(strict_types=1);

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class StoreAgencyContactRequest extends FormRequest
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
            'owner_name' => ['required', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
            // Hidden anti-bot honeypot field; legitimate browsers leave this empty.
            'website_hp' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'owner_name.required' => 'Vul uw naam in zodat we weten naar wie we mogen vragen.',
            'company_name.required' => 'Vul de naam van uw bedrijf in.',
            'phone.required' => 'Vul een telefoonnummer of gsm-nummer in.',
            'email.email' => 'Dit lijkt geen geldig e-mailadres.',
            'notes.max' => 'Uw bericht mag maximaal 2000 tekens bevatten.',
        ];
    }
}
