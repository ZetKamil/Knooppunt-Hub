<?php

declare(strict_types=1);

namespace App\Http\Requests\Client;

use App\Models\ReportSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Validates per-tenant automated report schedule preferences, recipients, and sections.
 */
class UpdateReportScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('viewAny', ReportSchedule::class) && $this->user()?->tenant_id !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'is_enabled' => ['required', 'boolean'],
            'days_of_week' => ['required', 'array', 'min:1'],
            'days_of_week.*' => ['required', 'string', Rule::in(['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'])],
            'send_hour' => ['required', 'integer', 'between:0,23'],
            'recipients' => ['required', 'array', 'min:1', 'max:10'],
            'recipients.*' => ['required', 'email:rfc', 'max:255', 'distinct'],
            'sections' => ['required', 'array', 'min:1'],
            'sections.*' => ['required', 'string', Rule::in(['kpis', 'urgent_leads', 'agency_updates'])],
        ];
    }
}
