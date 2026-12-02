# Knooppunt Hub — Technical Documentation

This folder contains architecture notes, database schemas, API contracts, and Architecture Decision Records (ADRs) for **Knooppunt Hub**. Each document is written and updated as its corresponding module is implemented and verified by tests.

## Documentation Index

| Document | Scope | Status |
|---|---|---|
| [`01-architecture-and-multitenancy.md`](01-architecture-and-multitenancy.md) | Database ERD, Enums, `BelongsToTenant` scoping (incl. non-session CLI/API contexts), and Policies | `Completed (Module 1)` |
| [`02-api-and-webhooks.md`](02-api-and-webhooks.md) | `POST /api/v1/leads` (`X-API-Key` auth, rate limiting, validation) and Meta `leadgen` webhook | `In Progress (API v1 Complete; Meta Webhook Week 2)` |
| [`03-funnel-crm-and-gdpr.md`](03-funnel-crm-and-gdpr.md) | `/w/{tenant:slug}` lead & Zero-CV funnels, Speed-to-Lead alerts, `temporarySignedRoute` magic links, Mini-CRM, and GBA/AVG retention | `In Progress (Funnel & Alerts Complete)` |
| [`04-integrations-and-automation.md`](04-integrations-and-automation.md) | Strategy pattern (Mock / Meta Ads / GA4), Artisan scheduler, queues, and `prospects:discover` | `Planned (Module 4)` |

## Quick Repository Map

- **Backend Entrypoints:** `routes/web.php`, `routes/api.php`, `routes/console.php`, `bootstrap/app.php`
- **Frontend Entrypoint:** `resources/js/app.js`, `resources/js/Pages/`, `resources/js/Layouts/`, `resources/js/Components/`
- **Tests:** `tests/Feature/`, `tests/Unit/` (`php artisan test`)
