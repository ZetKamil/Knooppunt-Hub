# Knooppunt Hub

**Multi-Tenant Performance Marketing, Recruitment Operations & Client Portal (SaaS + Agency)** built with **Laravel 13**, **Inertia.js v2**, **Vue 3**, and **Tailwind CSS**.

> **Project Status:** `Active Development — Core SaaS, Sales Engine & Public Agency Site Complete`  
> Multi-tenancy, `POST /api/v1/leads`, Meta Lead Ads Webhook, instant SMS/Email triage alerts, `/w/{tenant:slug}`, Mini-CRM, Strategy ad & GA4 integrations (`Meta` + `Google Ads`), Executive Dashboard (`Inertia::defer()` + `Chart.js`), GDPR purge, customizable `ReportSchedule` digests, Monolog PII redaction, Super Admin Tenant Onboarding, `Prospects` Sales CRM, `/demo/{pitch_token}` Interim ROI Sales Engine, Multi-Market `NicheBlueprints` (`BE`/`UK`/`NL`), 1-Click `Fulfillment Cockpit`, isolated `Contractor` role, Day-1 CSV Reactivation (DBR), and the Editorial Industrial public landing site (`/`, `/contact`, `/privacy`, `/data-deletion`) are implemented and verified (`79` PHPUnit tests passing, `456` assertions). Module docs are maintained in [`Documentation/`](Documentation/README.md).

---

## Overview

**Knooppunt Hub** is built for SMEs (*KMO*)—primarily in construction, trades, and transport/logistics (*Bouw, Techniek & Transport*)—combining multi-channel recruitment marketing (**Meta Ads** & **Google Ads**) with a mobile-first client portal and lead operations hub:

- **Public Agency Showcase & CSRF Intake (`/` & `POST /contact`):** Editorial Industrial landing page backed by [`landingCopy.js`](resources/js/Data/landingCopy.js), featuring an interactive candidate funnel preview, 4-step portal walkthrough, Interim cost savings calculator (`€ 750` setup + `€ 950/mnd` + client mediabudget), rate-limited `POST /contact` CSRF form saving directly to `prospects` + queued `AgencyContactInquiryMail`, and `/privacy` & `/data-deletion` compliance pages driven by `config/knooppunt.php`.
- **Multi-Tenant Client Portal:** Isolated workspaces per client (`tenant`), giving business owners live visibility into ad spend across Meta and Google, Cost Per Lead (CPL), website traffic/conversions (GA4), ROI tracking, and agency activity logs.
- **Lead Ingestion & Conversion Funnels:** Built-in mobile-first `/w/{tenant:slug}` funnels (no-CV 3-question candidate flows and fast callback forms), a rate-limited REST API (`POST /api/v1/leads` with `X-API-Key`) for external client websites, and Meta Lead Ads (`leads_retrieval`) webhook support.
- **Direct Alerts & Mini-CRM:** Queued instant alerts (SMS/Telegram + Email) with direct `tel:` click-to-call actions, passwordless signed personal links (`URL::temporarySignedRoute`) for fast mobile lead triage, status tracking, estimated deal value (ROI), and 1-click Email/WhatsApp/SMS quick replies.
- **GDPR / AVG Retention Engine:** Automated data-expiry policies separating standard post-rejection deletion (30 days) from explicit opt-in retention (*wervingsreserve* / lead reserve).
- **Integrations & Background Automation:** Strategy-pattern adapters for Meta Marketing API, Google Analytics 4, and Mock demo providers, paired with scheduled Artisan commands and weekly Monday executive digests.
- **Agency Super Admin, Fulfillment & Prospecting CRM:** Client onboarding, API key management, manual/automated campaign stats sync, 1-click `NicheBlueprint` fulfillment setup, isolated `Contractor` tasks, CSV DBR reactivation, `/demo/{pitch_token}` live pitch sandbox, and internal B2B prospecting CRM with discovery and AI website-audit tooling.

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP `^8.3` (`8.4+` / `8.6` compatible), Laravel `13` (`^13.17`), Laravel Sanctum (`^4.0`), Laravel Breeze (`^2.4`) |
| **Frontend** | Vue `3` (`^3.4`), Inertia.js (`^2.0`), Tailwind CSS, Chart.js + `vue-chartjs`, `@lucide/vue` |
| **Build Tooling** | Vite `8`, Tightenco Ziggy (`^2.0`) |
| **Database** | MySQL (local WAMP / production) & SQLite `:memory:` (automated PHPUnit runs) |
| **Testing & Style** | PHPUnit `12`, Laravel Pint |

---

## Project Structure

```text
app/
├── Actions/          # Single-responsibility domain & onboarding actions
├── Contracts/        # Swappable service interfaces (Ads, GA4)
├── DTOs/             # Strict readonly Data Transfer Objects
├── Enums/            # Backed Enums (AdPlatform, ProspectStatus, LeadStatus, UserRole, ...)
├── Http/             # Controllers (Admin, Client, Contractor, Public, Api), Middleware, FormRequests
├── Jobs/             # Queued background jobs (alerts, discovery, audits, stats sync)
├── Mail/             # Mailables (AgencyContactInquiryMail, NewLeadAlertMail, WeeklyDigestMail, DbrReactivationMail)
├── Models/           # Eloquent models & strict casts
└── Services/         # External API & integration services
bootstrap/
└── app.php           # Web, API, and Inertia middleware configuration
config/
└── knooppunt.php     # Brand, KBO/BTW & legal contact identity for landing & GDPR pages
database/
├── factories/        # Model factories for testing & seeding
├── migrations/       # Database schema migrations
└── seeders/          # Database & niche blueprint seeders
Documentation/        # Module-by-module architecture & decision docs
resources/
├── css/              # Tailwind CSS entrypoints & Editorial Industrial tokens
├── views/            # app.blade.php & Blade mail templates
└── js/
    ├── Components/   # Reusable Vue 3 UI & Landing components
    ├── Data/         # Centralized public landing copy (landingCopy.js)
    ├── Layouts/      # Authenticated & Guest Inertia layouts
    └── Pages/        # Inertia Vue pages (Admin, Client, Contractor, Public, Welcome)
routes/
├── api.php           # Stateless API routes (/api/*)
├── auth.php          # Authentication routes
├── console.php       # Artisan commands & scheduler
└── web.php           # Inertia web routes (/, /contact, /privacy, /data-deletion, /w/*, /demo/*)
tests/                # PHPUnit Feature & Unit test suites
```

---

## Documentation

Detailed technical documentation is maintained in [`Documentation/README.md`](Documentation/README.md) and updated after every completed module:

- Architecture & Multi-Tenancy (`BelongsToTenant`, Policies, ERD)
- REST API & Webhooks (`X-API-Key`, Meta `leadgen` HMAC verification)
- Mobile Funnels, Instant Triage Alerts, Mini-CRM & Belgian GDPR/AVG Compliance
- External Integrations (Strategy Pattern) & Scheduled Jobs
- Admin Onboarding, Prospects CRM, Sales Demo & Fulfillment Cockpit
- Public Agency Landing Site, Contact Intake (`POST /contact`) & Meta Compliance Pages

---

## Local Setup

```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment (update KNOOPPUNT_* and DB_* variables)
cp .env.example .env
php artisan key:generate

# 3. Run migrations & seeders (MySQL in .env or SQLite for quick local run)
php artisan migrate --seed

# 4. Build frontend assets (or run `npm run dev` for HMR)
npm run build

# 5. Start local server
php artisan serve
```

### Running Tests & Code Style

```bash
# Run PHPUnit suite (uses SQLite :memory: via phpunit.xml)
php artisan test --compact

# Fix / verify PHP code formatting
vendor/bin/pint --dirty --format agent
```

---

## License

This project is private/proprietary unless otherwise stated. Built on top of the [Laravel](https://laravel.com) framework (MIT).
