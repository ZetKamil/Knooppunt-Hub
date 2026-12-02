<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class CreateLeadData
{
    /**
     * @param  array<string, mixed>  $extraData
     */
    public function __construct(
        public string $source,
        public string $fullName,
        public string $phone,
        public ?string $email = null,
        public ?int $campaignId = null,
        public ?string $externalLeadId = null,
        public int $estimatedValueCents = 0,
        public array $extraData = [],
        public bool $gdprTalentPoolConsent = false,
        public bool $whatsappOptIn = false,
    ) {}
}
