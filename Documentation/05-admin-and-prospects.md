# Module 5: Super Admin Panel & Sales CRM (`Prospects`)

**Status:** `In Progress — Day 6 Sales Core Complete (Admin Tenants, Manual Stats & Prospects CRM); Week 2 Google Places & AI Audit Next`

---

## 1. Super Admin Tenant Onboarding & Operations (`/admin/tenants`)

All routes under `/admin/*` are guarded by `['auth', 'verified', 'superadmin']` (`EnsureSuperAdmin` middleware).

### Atomic Onboarding (`CreateTenantWithOwnerAction`)
- [`app/DTOs/CreateTenantData.php`](../app/DTOs/CreateTenantData.php) + [`app/Actions/Tenants/CreateTenantWithOwnerAction.php`](../app/Actions/Tenants/CreateTenantWithOwnerAction.php):
  - Wraps `Tenant` + owner `User` (`UserRole::Client`, verified, 16-char temporary password) creation inside `DB::transaction()`.
  - Generates a prefixed API key (`kp_live_...`), stores a 12-char `api_key_prefix` + SHA-256 `api_key_hash`, and flashes `generated_secrets` once via [`HandleInertiaRequests`](../app/Http/Middleware/HandleInertiaRequests.php).
- [`app/Http/Controllers/Admin/TenantController.php`](../app/Http/Controllers/Admin/TenantController.php) + [`StoreTenantRequest`](../app/Http/Requests/Admin/StoreTenantRequest.php) / [`UpdateTenantRequest`](../app/Http/Requests/Admin/UpdateTenantRequest.php):
  - Lists tenants with `active_campaigns_count` and `monthly_leads_count` via `withCount()`.
  - Supports API key rotation (`POST /admin/tenants/{tenant}/rotate-api-key`) and active toggle (`PATCH /admin/tenants/{tenant}/toggle-active`).

### Campaigns, Manual Stats & Agency Updates (`TenantOperationsController`)
- [`app/Http/Controllers/Admin/TenantOperationsController.php`](../app/Http/Controllers/Admin/TenantOperationsController.php):
  - `storeCampaign()`: Creates tenant-scoped campaigns (`CampaignType`, `CampaignStatus`).
  - `storeAdStat()`: Uses `->scopeBindings()` on `/tenants/{tenant}/campaigns/{campaign}/stats`, converts EUR input to integer `spend_cents`, and upserts via `AdStatDaily::updateOrCreate()`.
  - `storeAgencyUpdate()`: Publishes Dutch *Wat wij deze week voor jou deden* entries.
  - `syncStats()`: Triggers manual sync via `AdPlatformServiceInterface`.
- UI: [`resources/js/Pages/Admin/Tenants/Index.vue`](../resources/js/Pages/Admin/Tenants/Index.vue) & [`Show.vue`](../resources/js/Pages/Admin/Tenants/Show.vue) (includes the mandatory Meta *Special Ad Category: Employment* checklist and `POST /api/v1/leads` integration snippet).

---

## 2. Private Sales CRM (`/admin/prospects`)

- [`app/Http/Controllers/Admin/ProspectController.php`](../app/Http/Controllers/Admin/ProspectController.php) + [`resources/js/Pages/Admin/Prospects/Index.vue`](../resources/js/Pages/Admin/Prospects/Index.vue):
  - Filters by `search`, `city`, `industry`, `status`, and `follow_up=due`.
  - Inline quick-edit for `status`, `next_follow_up_at`, `notes`, and `tel:` click-to-call.
  - **CSV Formula Injection Defense:** `importCsv()` strips leading `=`, `+`, `-`, `@`, `\t`, `\r` characters; `exportCsv()` streams via `chunkById(200)` and prefixes dangerous cells with `'`.
- [`app/Actions/Prospects/ConvertProspectToTenantAction.php`](../app/Actions/Prospects/ConvertProspectToTenantAction.php):
  - Converts a `Prospect` into a `Tenant` + owner `User` in `DB::transaction()` (reusing `CreateTenantWithOwnerAction`) and marks `status = ProspectStatus::Converted`.
- Verified in [`tests/Feature/AdminPanelAndProspectsTest.php`](../tests/Feature/AdminPanelAndProspectsTest.php).

---

## 3. Google Places Discovery & AI Website Audit (Week 2)

- **ToS 3.2.3 Discovery (`prospects:discover`):** [`DiscoverProspectsCommand`](../app/Console/Commands/DiscoverProspectsCommand.php) (scheduled daily at `07:00`) queries Google Places API (New) with `X-Goog-FieldMask: places.id`, storing only `google_place_id` and internal search metadata (`industry`, `city`).
- **SSRF & OWASP LLM01 Hardened Audit:** [`AuditProspectJob`](../app/Jobs/AuditProspectJob.php) validates URL scheme (`http`/`https`), blocks private/loopback/link-local IPs (`FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE`), pins resolved IPs via `CURLOPT_RESOLVE`, disables redirects (`withoutRedirecting()`), strips scripts/styles/tags, wraps untrusted text in `<untrusted_website_content>` delimiters, and injects monthly seasonal context from [`config/seasonality.php`](../config/seasonality.php) for Gemini Flash.
- Verified in [`tests/Feature/ProspectDiscoveryAndAuditTest.php`](../tests/Feature/ProspectDiscoveryAndAuditTest.php).
