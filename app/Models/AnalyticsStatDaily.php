<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AnalyticsStatDailyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['date', 'users', 'sessions', 'pageviews', 'conversions'])]
class AnalyticsStatDaily extends Model
{
    /** @use HasFactory<AnalyticsStatDailyFactory> */
    use HasFactory;

    protected $table = 'analytics_stats_daily';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'immutable_date',
            'users' => 'integer',
            'sessions' => 'integer',
            'pageviews' => 'integer',
            'conversions' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
