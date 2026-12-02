<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Policies\ReportSchedulePolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

/**
 * Stores per-tenant automated executive report schedule, recipients, and included sections.
 */
#[Fillable([
    'is_enabled',
    'days_of_week',
    'send_hour',
    'recipients',
    'sections',
])]
#[UsePolicy(ReportSchedulePolicy::class)]
class ReportSchedule extends Model
{
    use BelongsToTenant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'days_of_week' => 'array',
            'send_hour' => 'integer',
            'recipients' => 'array',
            'sections' => 'array',
            'last_sent_at' => 'immutable_datetime',
        ];
    }
}
