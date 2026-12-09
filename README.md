# Knooppunt Hub

**Multi-Tenant Performance Marketing, Lead Generation & Recruitment Operations Platform (SaaS + Agency Client Portal)** built with **Laravel 13**, **Inertia.js v2**, **Vue 3**, and **Tailwind CSS**.

> **Project Status:** `Active Development — Full Sales & Fulfillment Engine (Phases 0–3) Complete`  
> Multi-tenancy, `POST /api/v1/leads`, Meta Lead Ads Webhook, Speed-to-Lead, `/w/{tenant:slug}`, Mini-CRM, Strategy ad & GA4 integrations, Executive Dashboard (`Inertia::defer()` + `Chart.js`), GDPR purge, customizable `ReportSchedule` digests, Monolog PII redaction, Super Admin Tenant Onboarding, `Prospects` Sales CRM, `/demo/{pitch_token}` Interim ROI Sales Engine, Multi-Market `NicheBlueprints` (`BE`/`UK`/`NL`), 1-Click `Fulfillment Cockpit`, isolated `Contractor` role, and Day-1 CSV Reactivation (DBR) are implemented and verified (`73` PHPUnit tests passing). Module docs are maintained in [`Documentation/`](Documentation/README.md).

---

## Overview

**Knooppunt Hub** is built for SMEs (*KMO*)—with a primary focus on construction, trades, and transport/logistics—as well as agencies delivering full-stack growth services (performance ads, lead generation, recruitment marketing, websites, and rebranding). It replaces opaque monthly PDFs with a unified, mobile-first client portal and lead operations hub:

- **Multi-Tenant Client Portal:** Isolated workspaces per client (`tenant`), giving business owners live visibility into ad spend, Cost Per Lead (CPL), website traffic/conversions (GA4), ROI tracking, and agency activity logs across **client acquisition**, **product promotion**, and **recruitment** campaigns.
- **Lead Ingestion & Conversion Funnels:** Built-in mobile-first `/w/{tenant:slug}` funnels (such as Zero-CV candidate flows and fast quote/callback forms), a rate-limited REST API (`POST /api/v1/leads` with `X-API-Key`) for external client websites, and Meta Lead Ads webhook support.
- **Speed-to-Lead Notifications & Mini-CRM:** Queued instant alerts (SMS/Telegram + Email) with direct `tel:` click-to-call actions, passwordless signed magic links (`URL::temporarySignedRoute`) for fast mobile lead triage, status tracking, estimated deal value (ROI), and 1-click Email/WhatsApp/SMS quick replies.
- **GDPR / AVG Retention Engine:** Automated data-expiry policies separating standard post-rejection deletion (30 days) from explicit opt-in retention (*wervingsreserve* / lead reserve).
- **Integrations & Background Automation:** Strategy-pattern adapters for Meta Marketing API, Google Analytics 4, and Mock demo providers, paired with scheduled Artisan commands and weekly executive digests.
- **Agency Super Admin & Prospecting CRM:** Client onboarding, API key management, manual/automated campaign stats sync, and an internal B2B prospecting CRM with discovery and AI website-audit tooling.

*(Note: Features listed above describe the target architecture documented in [`Documentation/`](Documentation/README.md); each module is marked with its implementation status as development progresses).*

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP `8.4`, Laravel `13` (`^13.17`), Laravel Sanctum (`^4.0`), Laravel Breeze (`^2.4`) |
| **Frontend** | Vue `3` (`^3.4`), Inertia.js (`^2.0`), Tailwind CSS, Chart.js + `vue-chartjs`, `@lucide/vue` |
| **Build Tooling** | Vite `8`, Tightenco Ziggy (`^2.7`) |
| **Database** | SQLite (local rapid dev) / MySQL (target production) |
| **Testing & Style** | PHPUnit `12`, Laravel Pint |

---

## Project Structure

```text
app/
├── Http/             # Controllers, Middleware (HandleInertiaRequests), FormRequests
├── Models/           # Eloquent models
└── Providers/        # Service providers
bootstrap/
└── app.php           # Web, API, and Inertia middleware configuration
database/
├── factories/        # Model factories for testing & seeding
├── migrations/       # Database schema migrations
└── seeders/          # Database seeders
Documentation/        # Module-by-module architecture & decision docs
resources/
├── css/              # Tailwind CSS entrypoints
└── js/
    ├── Components/   # Reusable Vue 3 UI components
    ├── Layouts/      # Authenticated & Guest Inertia layouts
    └── Pages/        # Inertia Vue pages
routes/
├── api.php           # Stateless API routes (/api/*)
├── auth.php          # Breeze authentication routes
├── console.php       # Artisan commands & scheduler
└── web.php           # Inertia web routes
tests/                # PHPUnit Feature & Unit test suites
```

---

## Documentation

Detailed technical documentation is maintained in [`Documentation/README.md`](Documentation/README.md) and updated after every completed module:

- Architecture & Multi-Tenancy (`BelongsToTenant`, Policies, ERD)
- REST API & Webhooks (`X-API-Key`, Meta `leadgen` HMAC verification)
- Lead & Zero-CV Funnels, Speed-to-Lead, Mini-CRM & Belgian GDPR/AVG Compliance
- External Integrations (Strategy Pattern) & Scheduled Jobs

---

## Local Setup

```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. For quick local development with SQLite (or configure MySQL in .env)
# In .env set DB_CONNECTION=sqlite and create database/database.sqlite
php artisan migrate

# 4. Build frontend assets (or run `npm run dev` for HMR)
npm run build

# 5. Start local server
php artisan serve
```

### Running Tests & Code Style

```bash
# Run PHPUnit suite
php artisan test

# Check / fix PHP code formatting
vendor/bin/pint --dirty
```

---

## License

This project is private/proprietary unless otherwise stated. Built on top of the [Laravel](https://laravel.com) framework (MIT).
