<?php

declare(strict_types=1);

namespace App\Actions\Tenants;

use App\DTOs\CreateTenantData;
use App\Enums\UserRole;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Atomically provisions a new client tenant, its hashed API key, and its owner user account.
 */
class CreateTenantWithOwnerAction
{
    /**
     * Create the tenant and owner user inside a single database transaction.
     *
     * @return array{tenant: Tenant, owner: User, plain_api_key: string, temporary_password: string}
     */
    public function execute(CreateTenantData $data): array
    {
        $keyPair = $this->generateApiKeyPair();
        $temporaryPassword = Str::password(16);

        return DB::transaction(function () use ($data, $keyPair, $temporaryPassword): array {
            $tenant = new Tenant;
            $tenant->fill([
                'name' => $data->name,
                'slug' => $data->slug,
                'notification_email' => $data->notificationEmail ?? $data->ownerEmail,
                'notification_phone' => $data->notificationPhone,
                'telegram_chat_id' => $data->telegramChatId,
                'meta_ad_account_id' => $data->metaAdAccountId,
                'fb_page_id' => $data->fbPageId,
                'ga4_property_id' => $data->ga4PropertyId,
                'werkenbij_config' => $data->werkenbijConfig,
            ]);

            // Assign security-sensitive attributes explicitly because they are excluded from #[Fillable].
            $tenant->api_key_prefix = $keyPair['prefix'];
            $tenant->api_key_hash = $keyPair['hash'];
            $tenant->is_active = $data->isActive;
            $tenant->save();

            $owner = new User;
            $owner->fill([
                'name' => $data->ownerName,
                'email' => $data->ownerEmail,
                'password' => Hash::make($temporaryPassword),
            ]);
            $owner->tenant_id = $tenant->id;
            $owner->role = UserRole::Client;
            $owner->email_verified_at = now();
            $owner->save();

            return [
                'tenant' => $tenant,
                'owner' => $owner,
                'plain_api_key' => $keyPair['plain'],
                'temporary_password' => $temporaryPassword,
            ];
        });
    }

    /**
     * Generate a prefixed random API key along with its 12-char lookup prefix and SHA-256 hash.
     *
     * @return array{plain: string, prefix: string, hash: string}
     */
    public function generateApiKeyPair(): array
    {
        $plain = 'kp_live_'.Str::random(40);

        return [
            'plain' => $plain,
            // Must match the 12-character prefix slice used in AuthenticateTenantApiKey.
            'prefix' => substr($plain, 0, 12),
            'hash' => hash('sha256', $plain),
        ];
    }
}
