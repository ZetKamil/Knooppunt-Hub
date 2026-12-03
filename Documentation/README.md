# Knooppunt Hub — Technical Documentation

This folder contains architecture notes, database schemas, API contracts, and Architecture Decision Records (ADRs) for **Knooppunt Hub**. Each document is written and updated as its corresponding module is implemented and verified by tests.

## Documentation Index

| Document | Scope | Status |
|---|---|---|
| [`01-architecture-and-multitenancy.md`](01-architecture-and-multitenancy.md) | Database ERD, Enums, `BelongsToTenant` scoping (incl. non-session CLI/API contexts), and Policies | `Completed (Module 1)` |
| [`02-api-and-webhooks.md`](02-api-and-webhooks.md) | `POST /api/v1/leads` (`X-API-Key` auth, rate limiting, validation) and Meta `leadgen` webhook | `In Progress (API v1 Complete; Meta Webhook Week 2)` |
| [`03-funnel-crm-and-gdpr.md`](03-funnel-crm-and-gdpr.md) | `/w/{tenant:slug}` lead & Zero-CV funnels, Speed-to-Lead alerts, `temporarySignedRoute` magic links, Mini-CRM, and GBA/AVG retention | `Completed (Module 3)` |
| [`04-integrations-and-automation.md`](04-integrations-and-automation.md) | Strategy pattern (`AdPlatformServiceInterface` / Mock / Meta Ads / GA4), Executive Dashboard (`Inertia::defer()`), `gdpr:purge-expired`, `reports:weekly-digest`, custom `ReportSchedule`, and PII log scrubbing | `In Progress (Days 4–5 Core Complete; Week 2 APIs Next)` |
| [`05-admin-and-prospects.md`](05-admin-and-prospects.md) | Super Admin tenant onboarding, API key rotation, manual `ad_stats_daily`, `Prospects` CRM, CSV sanitization, and `ConvertProspectToTenantAction` | `In Progress (Day 6 Core Complete; Week 2 AI & Places Next)` |

## Quick Repository Map

- **Backend Entrypoints:** `routes/web.php`, `routes/api.php`, `routes/console.php`, `bootstrap/app.php`
- **Frontend Entrypoint:** `resources/js/app.js`, `resources/js/Pages/`, `resources/js/Layouts/`, `resources/js/Components/`
- **Tests:** `tests/Feature/`, `tests/Unit/` (`php artisan test`)
