<?php

declare(strict_types=1);

namespace App\Enums;

enum FulfillmentTaskType: string
{
    case CollectAssets = 'collect_assets';
    case DesignCreatives = 'design_creatives';
    case SetupAds = 'setup_ads';
    case QaSpeedToLead = 'qa_speed_to_lead';
    case PublishUpdate = 'publish_update';

    public function label(): string
    {
        return match ($this) {
            self::CollectAssets => 'Foto’s & BM-toegang verzamelen',
            self::DesignCreatives => 'Advertentiebeelden ontwerpen',
            self::SetupAds => 'Meta/Google campagne opzetten',
            self::QaSpeedToLead => 'Speed-to-Lead 3s test uitvoeren',
            self::PublishUpdate => 'Eerste dagboek-update publiceren',
        };
    }
}
