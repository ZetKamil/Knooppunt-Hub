<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Tenants\CreateTenantWithOwnerAction;
use App\DTOs\CreateTenantData;
use App\Enums\CampaignStatus;
use App\Enums\FulfillmentTaskStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Http\Requests\Admin\UpdateTenantRequest;
use App\Models\NicheBlueprint;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Super Admin controller for onboarding, configuring, and managing agency client tenants.
 */
class TenantController extends Controller
{
    /**
     * List all client tenants with active campaign and current-month lead counts.
     */
    public function index(): Response
    {
        $monthStart = now()->startOfMonth();

        $tenants = Tenant::query()
            ->select(['id', 'name', 'slug', 'api_key_prefix', 'notification_email', 'is_active', 'created_at'])
            ->withCount([
                'campaigns as active_campaigns_count' => fn ($q) => $q->where('status', CampaignStatus::Active),
                'leads as monthly_leads_count' => fn ($q) => $q->where('created_at', '>=', $monthStart),
            ])
            ->latest()
            ->paginate(20);

        return Inertia::render('Admin/Tenants/Index', [
            'tenants' => $tenants,
        ]);
    }

    /**
     * Create a new tenant and owner user, flashing one-time API key and temporary password.
     */
    public function store(StoreTenantRequest $request, CreateTenantWithOwnerAction $action): RedirectResponse
    {
        $validated = $request->validated();

        $dto = new CreateTenantData(
            name: $validated['name'],
            slug: $validated['slug'],
            ownerName: $validated['owner_name'],
            ownerEmail: $validated['owner_email'],
            notificationEmail: $validated['notification_email'] ?? null,
            notificationPhone: $validated['notification_phone'] ?? null,
            telegramChatId: $validated['telegram_chat_id'] ?? null,
            metaAdAccountId: $validated['meta_ad_account_id'] ?? null,
            fbPageId: $validated['fb_page_id'] ?? null,
            ga4PropertyId: $validated['ga4_property_id'] ?? null,
            werkenbijConfig: $validated['werkenbij_config'] ?? null,
            isActive: (bool) ($validated['is_active'] ?? true),
        );

        $result = $action->execute($dto);

        return redirect()
            ->route('admin.tenants.show', $result['tenant']->id)
            ->with('success', 'Klient utworzony pomyślnie.')
            ->with('generated_secrets', [
                'api_key' => $result['plain_api_key'],
                'temporary_password' => $result['temporary_password'],
            ]);
    }

    /**
     * Display tenant configuration, campaigns, agency updates, and API integration instructions.
     */
    public function show(Tenant $tenant): Response
    {
        $campaigns = $tenant->campaigns()
            ->select(['id', 'tenant_id', 'meta_campaign_id', 'name', 'platform', 'type', 'status', 'created_at'])
            ->latest()
            ->get();

        $agencyUpdates = $tenant->agencyUpdates()
            ->select(['id', 'tenant_id', 'user_id', 'title', 'description', 'published_at'])
            ->with(['user:id,name'])
            ->latest('published_at')
            ->limit(10)
            ->get();

        $blueprints = NicheBlueprint::query()
            ->select(['id', 'slug', 'market_code', 'name'])
            ->where('is_active', true)
            ->orderBy('market_code')
            ->orderBy('name')
            ->get();

        $campaignPacks = $tenant->campaignPacks()
            ->select(['id', 'tenant_id', 'campaign_id', 'niche_blueprint_id', 'status', 'meta_ad_copy', 'google_ad_copy', 'creative_brief', 'compliance_warnings'])
            ->latest()
            ->get();

        $tasks = $tenant->fulfillmentTasks()
            ->select(['id', 'tenant_id', 'assigned_to_user_id', 'task_type', 'title', 'instructions', 'status', 'sort_order', 'deliverable_url'])
            ->with(['assignee:id,name'])
            ->orderBy('sort_order')
            ->get();

        $assets = $tenant->assets()
            ->select(['id', 'tenant_id', 'type', 'label', 'external_url'])
            ->latest()
            ->get();

        $contractors = User::query()
            ->select(['id', 'name', 'role', 'contractor_specialty'])
            ->whereIn('role', [UserRole::SuperAdmin, UserRole::Contractor])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('Admin/Tenants/Show', [
            'tenant' => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'slug' => $tenant->slug,
                'market_code' => $tenant->market_code ?? 'BE',
                'niche_blueprint_id' => $tenant->niche_blueprint_id,
                'custom_values' => $tenant->custom_values,
                'api_key_prefix' => $tenant->api_key_prefix,
                'notification_email' => $tenant->notification_email,
                'notification_phone' => $tenant->notification_phone,
                'telegram_chat_id' => $tenant->telegram_chat_id,
                'meta_ad_account_id' => $tenant->meta_ad_account_id,
                'fb_page_id' => $tenant->fb_page_id,
                'ga4_property_id' => $tenant->ga4_property_id,
                'werkenbij_config' => $tenant->werkenbij_config,
                'is_active' => $tenant->is_active,
            ],
            'campaigns' => $campaigns,
            'agencyUpdates' => $agencyUpdates,
            'blueprints' => $blueprints,
            'campaignPacks' => $campaignPacks,
            'tasks' => $tasks,
            'assets' => $assets,
            'contractors' => $contractors,
            'taskStatuses' => collect(FulfillmentTaskStatus::cases())->map(fn (FulfillmentTaskStatus $s): array => [
                'value' => $s->value,
                'label' => $s->label(),
            ])->all(),
            'werkenbijUrl' => route('werkenbij.show', $tenant->slug),
            'apiEndpoint' => url('/api/v1/leads'),
        ]);
    }

    /**
     * Update an existing client tenant's settings.
     */
    public function update(UpdateTenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validated();

        $tenant->fill([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'notification_email' => $validated['notification_email'] ?? null,
            'notification_phone' => $validated['notification_phone'] ?? null,
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
            'meta_ad_account_id' => $validated['meta_ad_account_id'] ?? null,
            'fb_page_id' => $validated['fb_page_id'] ?? null,
            'ga4_property_id' => $validated['ga4_property_id'] ?? null,
        ]);

        // Preserve existing werkenbij_config unless the form explicitly submitted an updated payload.
        if (array_key_exists('werkenbij_config', $validated)) {
            $tenant->werkenbij_config = $validated['werkenbij_config'];
        }

        if (array_key_exists('is_active', $validated)) {
            $tenant->is_active = (bool) $validated['is_active'];
        }

        $tenant->save();

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Dane klienta zostały zaktualizowane.');
    }

    /**
     * Rotate the tenant's X-API-Key and flash the new plain key once.
     */
    public function rotateApiKey(Tenant $tenant, CreateTenantWithOwnerAction $action): RedirectResponse
    {
        $keyPair = $action->generateApiKeyPair();

        $tenant->api_key_prefix = $keyPair['prefix'];
        $tenant->api_key_hash = $keyPair['hash'];
        $tenant->save();

        return redirect()
            ->route('admin.tenants.show', $tenant->id)
            ->with('success', 'Wygenerowano nowy klucz API.')
            ->with('generated_secrets', [
                'api_key' => $keyPair['plain'],
            ]);
    }

    /**
     * Toggle active/inactive status for a client tenant.
     */
    public function toggleActive(Tenant $tenant): RedirectResponse
    {
        $tenant->is_active = ! $tenant->is_active;
        $tenant->save();

        return redirect()
            ->back()
            ->with('success', $tenant->is_active ? 'Konto klienta aktywowane.' : 'Konto klienta dezaktywowane.');
    }
}
