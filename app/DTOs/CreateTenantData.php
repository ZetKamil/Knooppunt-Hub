<?php

declare(strict_types=1);

namespace App\DTOs;

/**
 * Immutable data transfer object for onboarding a new client tenant and its owner user.
 */
final readonly class CreateTenantData
{
    /**
     * @param  array<string, mixed>|null  $werkenbijConfig
     */
    public function __construct(
        public string $name,
        public string $slug,
        public string $ownerName,
        public string $ownerEmail,
        public ?string $notificationEmail = null,
        public ?string $notificationPhone = null,
        public ?string $telegramChatId = null,
        public ?string $metaAdAccountId = null,
        public ?string $fbPageId = null,
        public ?string $ga4PropertyId = null,
        public ?array $werkenbijConfig = null,
        public bool $isActive = true,
    ) {}
}
