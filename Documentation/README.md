# Knooppunt Hub — Technical Documentation

This folder contains architecture notes, database schemas, API contracts, and Architecture Decision Records (ADRs) for **Knooppunt Hub**. Each document is written and updated as its corresponding module is implemented and verified by tests.

## Documentation Index

| Document | Scope | Status |
|---|---|---|
| [`01-architecture-and-multitenancy.md`](01-architecture-and-multitenancy.md) | Database ERD, Enums, `BelongsToTenant` scoping (incl. non-session CLI/API contexts), and Policies | `Completed (Module 1)` |
| [`02-api-and-webhooks.md`](02-api-and-webhooks.md) | `POST /api/v1/leads` (`X-API-Key` auth, rate limiting, validation) and Meta `leadgen` webhook (`/api/webhooks/meta`) | `Completed (Module 2)` |
| [`03-funnel-crm-and-gdpr.md`](03-funnel-crm-and-gdpr.md) | `/w/{tenant:slug}` lead funnels, instant SMS/email alerts, `temporarySignedRoute` triage links, Mini-CRM, and GBA/AVG retention | `Completed (Module 3)` |
| [`04-integrations-and-automation.md`](04-integrations-and-automation.md) | Strategy pattern (`AdPlatformServiceInterface` / `MetaMarketingApiService` / `Ga4AnalyticsService`), Executive Dashboard (`Inertia::defer()`), `gdpr:purge-expired`, `reports:weekly-digest`, `stats:sync`, and PII log scrubbing | `Completed (Modules 4 & Week 2)` |
| [`05-admin-and-prospects.md`](05-admin-and-prospects.md) | Super Admin tenant onboarding, API key rotation, manual `ad_stats_daily`, `Prospects` CRM, CSV sanitization, `prospects:discover`, and `AuditProspectJob` (SSRF + OWASP LLM01) | `Completed (Module 5 & Week 2)` |
| [`06-public-landing-and-contact.md`](06-public-landing-and-contact.md) | Editorial Industrial homepage (`Welcome.vue`, `landingCopy.js`), `InterimCalculator` math (`€ 750` setup + `€ 950/mnd`), CSRF `POST /contact` (`AgencyContactController`), and `/privacy` & `/data-deletion` | `Completed (Public Showcase)` |

## Quick Repository Map

- **Backend Entrypoints:** `routes/web.php`, `routes/api.php`, `routes/console.php`, `bootstrap/app.php`, `config/knooppunt.php`
- **Frontend Entrypoint:** `resources/js/app.js`, `resources/js/Data/landingCopy.js`, `resources/js/Pages/`, `resources/js/Layouts/`, `resources/js/Components/`
- **Tests:** `tests/Feature/`, `tests/Unit/` (`php artisan test --compact`)
