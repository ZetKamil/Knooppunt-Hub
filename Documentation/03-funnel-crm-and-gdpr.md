# 03 — Public Funnel, Mini-CRM, Magic Links & GDPR/AVG

This document covers the Zero-CV public funnel (`/w/{tenant:slug}`), Speed-to-Lead alerts, passwordless Magic Link triage, client Mini-CRM, and Belgian GBA/AVG retention rules.

---

## 1. Public Zero-CV Funnel (`/w/{tenant:slug}`)

- **Routes:** `GET /w/{tenant:slug}` (`werkenbij.show`) and `POST /w/{tenant:slug}` (`werkenbij.store`, rate-limited with `throttle:15,1`).
- **Controller (`App\Http\Controllers\Public\WerkenbijController`):**
  - Verifies `$tenant->is_active` (`404` when inactive).
  - Exposes only public branding/config (`name`, `slug`, `logo_path`, `werkenbij_config`) to `resources/js/Pages/Public/Werkenbij.vue` — zero secrets or internal columns.
  - Validates via `StoreWerkenbijLeadRequest` (requires `full_name`, `phone`, `extra_data.*`, and `gdpr_consent` = `accepted`; optional `gdpr_talent_pool_consent` and `whatsapp_opt_in`).
  - Delegates persistence to `CreateLeadAction` with `CreateLeadData(source: 'werkenbij', ...)` inside `DB::transaction()`, dispatching `SendLeadAlertJob` via `->afterCommit()`.
- **Inertia Shared Props (`HandleInertiaRequests`):** Wrapped in lazy closures (`fn () => ...`) with explicit user fields (never exposing `password` or `api_key_hash`).

---

## 2. Speed-to-Lead Alerts & Magic Link

- **`SendLeadAlertJob`:** Queued (`#[Tries(3)]`, `#[Backoff([10, 60, 300])]`, `#[FailOnTimeout]`), accepts scalar `int $leadId`, generates a 7-day `URL::temporarySignedRoute('leads.magic-link', ...)` link, and delivers via Telegram Bot API and `NewLeadAlertMail`.
- **Full Magic-Link Triage Card (`MagicLeadController` + `Magic/LeadTriage.vue`):**
  - `GET /magic/leads/{lead}` (`signed`, `throttle:60,1`, active tenant check) is strictly read-only to prevent email link prefetchers from mutating state.
  - `PATCH /magic/leads/{lead}` and `POST /magic/leads/{lead}/notes` use signed URLs and `UpdateLeadStatusAction` to transition statuses and log notes.

---

## 3. Client Mini-CRM, Quick Replies & Belgian GBA/AVG Retention

- **`UpdateLeadStatusAction`:** Wraps status/ROI updates in `DB::transaction()`, logs `LeadActivityType::StatusChanged`, and enforces Belgian AVG/GBA retention (`rejected_at = now()`, `expires_at = now()->addDays(30)` by default, or `now()->addMonths(6)` when `gdpr_talent_pool_consent = true`).
- **`Client\LeadController` (`GET /leads`, `GET /leads/{lead}`, `PATCH /leads/{lead}`, `POST /leads/{lead}/notes`, `POST /leads/{lead}/quick-reply`):**
  - Enforces `Gate::authorize()`, whitelisted `orderBy` columns, pruned `select()`, and `TenantScope`.
  - `config/quick_replies.php` provides 4 Dutch 1-tap outreach templates (WhatsApp `wa.me` when `whatsapp_opt_in = true`, SMS, or clipboard copy) that log outreach and advance `New` → `Contacted`.
- **Verification:** Covered by `tests/Feature/MagicLinkAndCrmTest.php` (43 total tests, 105 assertions passing).
