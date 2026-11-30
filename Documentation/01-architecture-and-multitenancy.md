# 01 — Architecture, Database Schema & Multi-Tenancy

This document covers the foundational domain model, database schema, backed enums, and multi-tenant isolation strategy for **Knooppunt Hub**.

---

## 1. Domain Enums (`app/Enums/`)

All enums are `string`-backed PHP 8.4 enums with `declare(strict_types=1);` and a `label(): string` method returning Flemish/Dutch UI labels:

| Enum | Cases (`value`) | Purpose |
|---|---|---|
| `UserRole` | `super_admin`, `client` | Access control (`SuperAdmin` has `tenant_id = null`) |
| `CampaignType` | `recruitment`, `lead_generation`, `product` | Campaign funnel & offer category |
| `CampaignStatus` | `draft`, `active`, `paused`, `closed` | Campaign lifecycle state |
| `LeadStatus` | `new`, `contacted`, `qualified`, `won`, `lost` | Sales/recruitment pipeline stages |
| `LeadActivityType` | `note`, `email_sent`, `status_changed` | Audit timeline entries on a lead |
| `ProspectStatus` | `new`, `to_call`, `no_answer`, `interested`, `meeting`, `converted`, `rejected` | Internal agency CRM pipeline (Super Admin only) |

---

## 2. Database Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    TENANTS ||--o{ USERS : "has many"
    TENANTS ||--o{ CAMPAIGNS : "has many"
    TENANTS ||--o{ LEADS : "has many"
    TENANTS ||--o{ AGENCY_UPDATES : "has many"
    TENANTS ||--o{ ANALYTICS_STATS_DAILY : "has many"
    CAMPAIGNS ||--o{ AD_STATS_DAILY : "has many"
    CAMPAIGNS ||--o{ LEADS : "optional"
    LEADS ||--o{ LEAD_ACTIVITIES : "has many"
    USERS ||--o{ LEAD_ACTIVITIES : "optional"
```

### Key Architectural & Compliance Decisions (ADRs)
1. **Integer Cents for Money:** `ad_stats_daily.spend_cents`, `leads.estimated_value_cents`, and `werkenbij_config.interim_saving_cents` use `unsignedBigInteger` (cents) rather than `float`/`decimal` to prevent floating-point rounding drift.
2. **Hashed API Keys:** `tenants` stores an indexed `api_key_prefix` (16 chars) and a unique 64-char SHA-256 `api_key_hash`. Plaintext keys are never persisted.
3. **Belgian GBA/AVG Retention:** `leads` tracks `gdpr_consented_at`, separate opt-in booleans (`gdpr_talent_pool_consent`, `whatsapp_opt_in`), `rejected_at`, and `expires_at` (indexed for daily retention cleanup).
4. **Mass Assignment Hardening:** Sensitive columns (`users.tenant_id`, `users.role`, `tenants.api_key_*`, `tenants.is_active`, `leads.tenant_id`, `leads.gdpr_consented_at`, `leads.rejected_at`, `leads.expires_at`) are excluded from `#[Fillable]`.
5. **Strict Eloquent & Immutable Dates:** `AppServiceProvider::boot()` enforces `Model::shouldBeStrict(! app()->isProduction())` and `Date::use(CarbonImmutable::class)`.

---

## 3. Multi-Tenancy Isolation (`TenantScope`, `BelongsToTenant` & Policies)

1. **Global Scope (`App\Models\Scopes\TenantScope`):**
   - Checks `if (! auth()->hasUser())` first so stateless contexts (Queues, Cron, `X-API-Key` API, Meta webhooks, `/w/{slug}`, and future MCP tools) never crash on `null` user.
   - Bypasses filtering when `$user->isSuperAdmin()` is true.
   - Qualifies the column via `$model->qualifyColumn('tenant_id')` to prevent ambiguous column SQL errors on joins.
2. **Trait (`App\Models\Concerns\BelongsToTenant`):**
   - Applied to `Campaign`, `Lead`, `AgencyUpdate`, and `AnalyticsStatDaily`.
   - Boots `TenantScope` and auto-assigns `tenant_id` on `creating` only when `auth()->hasUser()` and the user is not a Super Admin.
   - Exposes `#[Scope] forTenant(Builder $query, Tenant|int $tenant)` (bypassing global scope explicitly for stateless/admin queries).
3. **Authorization & Middleware:**
   - `LeadPolicy` (`#[UsePolicy(LeadPolicy::class)]` on `Lead`) and `CampaignPolicy` (`#[UsePolicy(CampaignPolicy::class)]` on `Campaign`) enforce strict `tenant_id` ownership or `SuperAdmin` role.
   - `EnsureSuperAdmin` middleware guards `/admin/*` routes (`403 Forbidden` for non-super-admins).
   - Verified by `tests/Feature/MultiTenancyIsolationTest.php` (3 tests, 6 assertions).
