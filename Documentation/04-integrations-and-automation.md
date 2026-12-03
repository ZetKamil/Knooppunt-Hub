# Module 4: Ad Integrations (Strategy Pattern) & Executive Dashboard

**Status:** `In Progress — Day 4 Core Complete (Strategy Mock + Executive Dashboard); GA4, Meta API & Cron Automation Scheduled Next`

---

## 1. Strategy Pattern for Ad Platforms

External ad platform adapters live behind `App\Contracts\AdPlatformServiceInterface` so the rest of the application remains decoupled from vendor APIs.

### Contract & Implementations
- **Interface:** [`app/Contracts/AdPlatformServiceInterface.php`](../app/Contracts/AdPlatformServiceInterface.php)
  - `fetchDailyStats(Campaign $campaign, CarbonImmutable $from, CarbonImmutable $to): array`
  - Returns `list<array{date: string, spend_cents: int, impressions: int, clicks: int, leads_count: int}>`
- **Demo / Local Strategy:** [`app/Services/MockAdPlatformService.php`](../app/Services/MockAdPlatformService.php)
  - Generates deterministic daily metrics seeded by `crc32($campaign->id . '|' . $dateString)` (stable across page reloads without mutating global PHP RNG state), including weekend volume dampening.
- **Configuration & Container Binding:**
  - `config/services.php` exposes `services.ad_stats.driver` backed by `AD_STATS_DRIVER` (`mock`, `manual`, `meta`).
  - `AppServiceProvider::register()` binds `AdPlatformServiceInterface` via a strict `match` expression:
    - `'mock'`, `'manual'` → `MockAdPlatformService`
    - `'meta'` → explicit `RuntimeException` until `MetaMarketingApiService` is implemented in Week 2 (prevents silent fallback to mock data in production)
    - `default` → `InvalidArgumentException`

---

## 2. Executive Dashboard (`GET /dashboard`)

Implemented in [`app/Http/Controllers/Client/DashboardController.php`](../app/Http/Controllers/Client/DashboardController.php) and [`resources/js/Pages/Dashboard.vue`](../resources/js/Pages/Dashboard.vue).

### Backend & Security Design
- **Authorization & Tenant Isolation:**
  - Enforces `Gate::authorize('viewAny', Lead::class)` (`LeadPolicy`).
  - `Lead`, `Campaign`, and `AgencyUpdate` inherit `TenantScope`.
  - `AdStatDaily` has no `tenant_id` column and is strictly scoped via `whereIn('campaign_id', Campaign::query()->select('id'))`.
  - Date filtering uses `whereDate('date', '>=', ...)` and `whereDate('date', '<=', ...)` for SQLite/MySQL consistency with `immutable_date` casts.
- **Period Whitelisting:** `?days=` is strictly whitelisted to `[7, 14, 30]` (default `30`).
- **Integer-Cent Financial Math:**
  - `total_spend_cents`, `cpl_cents`, `ltv_cents` (`SUM(estimated_value_cents)` for `LeadStatus::Won`), `cac_cents`, and `net_return_cents` (`ltv_cents - total_spend_cents`) are computed in integer cents and formatted via `Number::currency($cents / 100, in: 'EUR', locale: 'nl_BE')`.
- **Inertia v2 Deferred Props:**
  - `kpis` and `urgentLeads` (top 5 `LeadStatus::New` leads) render immediately.
  - `chartSeries` (continuous daily spend + CRM lead counts) and `agencyUpdates` (*Wat wij deze week voor jou deden*) are wrapped in `Inertia::defer()`.

### Frontend (`Dashboard.vue` + `useDashboardChart.js`)
- [`resources/js/composables/useDashboardChart.js`](../resources/js/composables/useDashboardChart.js): Encapsulates `Chart.js` v4 tree-shaken registration (`BarController`, `LineController`, etc.) and dual Y-axis configuration (`ySpend` in EUR bars, `yLeads` in candidate count line).
- [`resources/js/Pages/Dashboard.vue`](../resources/js/Pages/Dashboard.vue): Mobile-first layout with 7/14/30-day switcher, 4 KPI cards, `<Deferred>` pulsing `animate-pulse` skeletons, urgent leads list with `tel:` *Bel nu* button, and Agency Updates feed (plain text interpolation, no `v-html`).

---

## 3. Verification

- Feature tests in [`tests/Feature/DashboardTest.php`](../tests/Feature/DashboardTest.php) verify:
  - Container resolution and deterministic output of `MockAdPlatformService`
  - Unauthenticated redirect to `/login`
  - Exact KPI calculations (spend, CPL, CAC, LTV, net return), `?days=999` fallback to `30`, cross-tenant isolation (`AdStatDaily`, `Lead`, `AgencyUpdate`), and `Inertia::defer()` loading via `loadDeferredProps()`.

---

## 4. Background Automation, Custom Report Schedules & PII Log Redaction (Day 5)

### GDPR Retention Purge (`gdpr:purge-expired`)
- Implemented in [`app/Console/Commands/PurgeExpiredLeadsCommand.php`](../app/Console/Commands/PurgeExpiredLeadsCommand.php) and scheduled daily at `02:00` (`withoutOverlapping()`) in [`routes/console.php`](../routes/console.php).
- Uses `chunkById(100)` (never offset `chunk()` or unbounded `get()`) with `select(['id'])` and per-batch `DB::transaction()` to delete `LeadActivity` and `Lead` rows where `expires_at <= now()`.
- Supports `--dry-run` and logs only `purged_leads_count` (zero PII).

### Scheduled Executive Digests (`reports:weekly-digest`) & Tenant Preferences
- **Schema & Policy:** `report_schedules` (`unique('tenant_id')`, composite index `['is_enabled', 'send_hour']`), [`app/Models/ReportSchedule.php`](../app/Models/ReportSchedule.php) (`BelongsToTenant`), and [`app/Policies/ReportSchedulePolicy.php`](../app/Policies/ReportSchedulePolicy.php).
- **Client UI:** `GET/PATCH /settings/reports` via [`ReportScheduleController`](../app/Http/Controllers/Client/ReportScheduleController.php), [`UpdateReportScheduleRequest`](../app/Http/Requests/Client/UpdateReportScheduleRequest.php), and [`resources/js/Pages/Client/Settings/Reports.vue`](../resources/js/Pages/Client/Settings/Reports.vue) allows each tenant to customize delivery days (`mon`–`sun`), hour (`00:00`–`23:00`), up to 10 email recipients, and included sections (`kpis`, `urgent_leads`, `agency_updates`).
- **Command & Queued Mail:** [`SendWeeklyDigestCommand`](../app/Console/Commands/SendWeeklyDigestCommand.php) runs hourly (`withoutOverlapping()`), defaults unconfigured tenants to Monday `08:00`, enforces hourly idempotency via `last_sent_at`, computes 7-day metrics using single-pass conditional SQL aggregation (`SUM(CASE WHEN ...)`), and queues [`WeeklyDigestMail`](../app/Mail/WeeklyDigestMail.php) (`ShouldQueue`, `#[Tries(3)]`, `#[Backoff([60, 300])]`, `#[FailOnTimeout]`).

### Queue Failure Logging & Monolog PII Scrubbing
- [`app/Logging/MaskPiiProcessor.php`](../app/Logging/MaskPiiProcessor.php) is attached via `'tap'` to `single` and `daily` channels in [`config/logging.php`](../config/logging.php), redacting email addresses in log messages and sensitive keys (`phone`, `email`, `api_key`, `token`, `password`, `secret`, `authorization`) in context/extra arrays.
- `Queue::failing()` in [`AppServiceProvider`](../app/Providers/AppServiceProvider.php) logs opaque job metadata (`connection`, `queue`, `job`, `exception`) without dumping serialized payloads.
- Verified in [`tests/Feature/AutomationAndReportsTest.php`](../tests/Feature/AutomationAndReportsTest.php).

---

## 5. Website Analytics Strategy & Hourly Stats Sync (Week 2)

- **Contract & Adapters:** [`AnalyticsServiceInterface`](../app/Contracts/AnalyticsServiceInterface.php) with [`MockAnalyticsService`](../app/Services/MockAnalyticsService.php) and [`Ga4AnalyticsService`](../app/Services/Ga4AnalyticsService.php), bound via `ANALYTICS_DRIVER` (`config/services.php`).
- **Hourly Sync:** [`SyncExternalStatsCommand`](../app/Console/Commands/SyncExternalStatsCommand.php) (`stats:sync`, scheduled `->hourly()->withoutOverlapping()`) dispatches unique [`SyncTenantStatsJob`](../app/Jobs/SyncTenantStatsJob.php) (`ShouldBeUnique`, `#[Tries(3)]`, `#[FailOnTimeout]`) per active tenant to upsert `AdStatDaily` and `AnalyticsStatDaily`.
- Verified in [`tests/Feature/AnalyticsAndStatsSyncTest.php`](../tests/Feature/AnalyticsAndStatsSyncTest.php).

