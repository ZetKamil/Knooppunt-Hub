# 02 — REST API & Webhooks

This document describes the external lead ingestion endpoints for **Knooppunt Hub**.

---

## 1. `POST /api/v1/leads` (External Client Websites)

Accepts leads from external client websites using `X-API-Key` authentication.

### Security & Middleware
1. **`AuthenticateTenantApiKey` (`api.tenant`):**
   - Extracts `X-API-Key` header, looks up the tenant by indexed `api_key_prefix` (12 chars), and verifies the full key via constant-time `hash_equals($tenant->api_key_hash, hash('sha256', $rawKey))`.
   - Returns `401` on missing/invalid key, `403` when `is_active === false`.
   - Attaches `$tenant` to request attributes and logs opaque `tenant_id` via `Context::add()` (no PII).
2. **Rate Limiting:** `throttle:30,1` (30 requests/minute).
3. **Validation (`StoreLeadRequest`):**
   - Requires `full_name`, `phone`, and `gdpr_consent` (`accepted`).
   - Scopes optional `campaign_id` via `Rule::exists('campaigns', 'id')->where('tenant_id', $tenant->id)` to prevent cross-tenant IDOR.
   - Maps validated input into `CreateLeadData` (`final readonly`) DTO and delegates to `CreateLeadAction` inside `DB::transaction()`.
4. **Response (`LeadResource`):** Returns `201 Created` with explicit JSON fields.

### Verification
Covered by `tests/Feature/Api/LeadApiIngestionTest.php` (`401`, `403`, `422` GDPR/IDOR, `201`).

---

## 2. Meta Lead Ads Webhook (`/api/webhooks/meta`)

*Status: `Completed (Module 2 — Week 2)`*
- **Controller:** [`app/Http/Controllers/Api/MetaWebhookController.php`](../app/Http/Controllers/Api/MetaWebhookController.php)
- **Job:** [`app/Jobs/ProcessMetaLeadWebhookJob.php`](../app/Jobs/ProcessMetaLeadWebhookJob.php) (`ShouldQueue`, `#[Tries(3)]`, `#[Backoff([30, 120])]`, `#[FailOnTimeout]`)
- `GET /api/webhooks/meta`: Verifies `hub.mode=subscribe` and `hub.verify_token` using `hash_equals()`, returning `hub.challenge` as `text/plain`.
- `POST /api/webhooks/meta`: Verifies `X-Hub-Signature-256` HMAC-SHA256 against raw `$request->getContent()` using `hash_equals()`, dispatches `ProcessMetaLeadWebhookJob` (`throttle:120,1`), fetches `field_data` from Meta Graph API, and deduplicates by `external_lead_id` (`leadgen_id`).
- Verified in [`tests/Feature/Api/MetaWebhookTest.php`](../tests/Feature/Api/MetaWebhookTest.php).
