<?php

declare(strict_types=1);

namespace App\Enums;

enum CampaignType: string
{
    case Recruitment = 'recruitment';
    case LeadGeneration = 'lead_generation';
    case Product = 'product';

    /**
     * Get the human-readable label for the campaign type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Recruitment => 'Rekrutering',
            self::LeadGeneration => 'Klantenwerving',
            self::Product => 'Productpromotie',
        };
    }
}
