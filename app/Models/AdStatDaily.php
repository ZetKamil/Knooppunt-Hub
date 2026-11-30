<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AdStatDailyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['campaign_id', 'date', 'spend_cents', 'impressions', 'clicks', 'leads'])]
class AdStatDaily extends Model
{
    /** @use HasFactory<AdStatDailyFactory> */
    use HasFactory;

    protected $table = 'ad_stats_daily';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'immutable_date',
            'spend_cents' => 'integer',
            'impressions' => 'integer',
            'clicks' => 'integer',
            'leads' => 'integer',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
