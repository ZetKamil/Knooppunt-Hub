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

## 2. Meta Lead Ads Webhook (`/api/v1/webhooks/meta-leadgen`)

*Status: Scheduled for Week 2 (`Meta App Review`).*
- `GET`: Hub verification challenge (`hub.mode`, `hub.verify_token`).
- `POST`: `X-Hub-Signature-256` HMAC-SHA256 verification against raw `$request->getContent()` + `leadgen_id` replay deduplication.
