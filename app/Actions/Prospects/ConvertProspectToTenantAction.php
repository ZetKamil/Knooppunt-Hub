<?php

declare(strict_types=1);

namespace App\Actions\Prospects;

use App\Actions\Fulfillment\ApplyBlueprintToTenantAction;
use App\Actions\Tenants\CreateTenantWithOwnerAction;
use App\DTOs\CreateTenantData;
use App\Enums\ProspectStatus;
use App\Models\NicheBlueprint;
use App\Models\Prospect;
use App\Models\Tenant;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Atomically converts a sales Prospect into an onboarded client Tenant and owner User.
 */
class ConvertProspectToTenantAction
{
    public function __construct(
        private readonly CreateTenantWithOwnerAction $createTenantWithOwner,
        private readonly ApplyBlueprintToTenantAction $applyBlueprint,
    ) {}

    /**
     * Convert the given prospect to a tenant and mark the prospect as Converted.
     *
     * @return array{tenant: Tenant, owner: User, plain_api_key: string, temporary_password: string}
     */
    public function execute(Prospect $prospect, ?string $ownerEmail = null, ?NicheBlueprint $blueprint = null): array
    {
        if ($prospect->status === ProspectStatus::Converted) {
            throw new DomainException('Prospect is already converted to a tenant.');
        }

        $resolvedEmail = $ownerEmail ?? $prospect->email;

        if (! is_string($resolvedEmail) || $resolvedEmail === '') {
            throw new DomainException('An owner email is required to convert this prospect.');
        }

        $baseSlug = Str::slug($prospect->company_name) ?: "klant-{$prospect->id}";
        $slug = Tenant::query()->where('slug', $baseSlug)->exists()
            ? "{$baseSlug}-{$prospect->id}"
            : $baseSlug;

        $dto = new CreateTenantData(
            name: $prospect->company_name,
            slug: $slug,
            ownerName: $prospect->owner_name ?: $prospect->company_name,
            ownerEmail: $resolvedEmail,
            notificationEmail: $resolvedEmail,
            notificationPhone: $prospect->phone,
        );

        $resolvedBlueprint = $blueprint
            ?? $prospect->nicheBlueprint
            ?? NicheBlueprint::query()->where('is_active', true)->first();

        return DB::transaction(function () use ($prospect, $dto, $resolvedBlueprint): array {
            $result = $this->createTenantWithOwner->execute($dto);

            if ($resolvedBlueprint !== null) {
                $this->applyBlueprint->execute($result['tenant'], $resolvedBlueprint, [
                    'company_name' => $prospect->company_name,
                    'city' => $prospect->city ?: 'West-Vlaanderen',
                ]);
            }

            $prospect->converted_tenant_id = $result['tenant']->id;
            $prospect->status = ProspectStatus::Converted;
            $prospect->save();

            return $result;
        });
    }
}
