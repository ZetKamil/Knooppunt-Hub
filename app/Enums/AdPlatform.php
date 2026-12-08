<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Supported advertising channels for campaigns.
 */
enum AdPlatform: string
{
    case Meta = 'meta';
    case GoogleAds = 'google_ads';
    case Manual = 'manual';

    /**
     * Get the human-readable label for the ad platform.
     */
    public function label(): string
    {
        return match ($this) {
            self::Meta => 'Meta Ads',
            self::GoogleAds => 'Google Ads',
            self::Manual => 'Handmatig',
        };
    }
}
