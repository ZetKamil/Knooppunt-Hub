# 06 — Public Agency Showcase, CSRF Contact Intake & Legal Pages

**Status:** `Completed & Verified` (`ExampleTest.php`, `AgencyContactTest.php`)

---

## 1. Purpose & Design System

The public homepage (`GET /`, route `home`) serves as Knooppunt Hub's Vlaams B2B agency showcase for *Bouw, Techniek & Transport* SMEs and satisfies **Meta Business Verification** / **App Review (`leads_retrieval`)** requirements.

- **Visual System:** Editorial Industrial palette defined in `resources/css/app.css` (`--bg-canvas: #F3F1EC`, `--bg-surface: #EAE7E0`, `--bg-stage: #111214`, `--ink-primary: #111214`, `--ink-muted: #4A4945`, `--accent-signal: #D9481E`), `Instrument Sans` body/display, `Newsreader` italic accents, and `JetBrains Mono` strictly for numeric KPIs, currency amounts, and step codes.
- **Centralized Copy:** All homepage copy lives in `resources/js/Data/landingCopy.js` as plain JS constants rendered directly in Vue templates (zero `v-html`).
- **Channel Positioning:** Multi-channel (`Meta Ads` & `Google Ads`) with transparent client-controlled monthly mediabudget (`€ 400 – € 600 / maand`).
- **Interactive Modules:**
  - `HeroSection.vue`: Track switcher (`Bouw & Techniek` / `Transport C/CE`) + interactive qualification checkbox simulation.
  - `LivePipelineShowcase.vue`: Responsive 4-step walkthrough (`Vragen`, `Sms`, `Portaal`, `Rapport`) with desktop vertical step list (`lg:block`) and mobile horizontal step bar + Prev/Next controls (`lg:hidden`).
  - `InterimCalculator.vue` & `PricingSection.vue`: Synchronized commercial model (`€ 750` one-time setup + `€ 950 / maand` + `€ 500 / maand` reference mediabudget over 2 campaign months per vacancy).

---

## 2. CSRF Contact Form (`POST /contact`)

Replaces unreliable `mailto:` desktop client triggers with a direct Inertia `useForm()` CSRF submission in `ContactSection.vue`:

| Component | Path | Responsibility |
|---|---|---|
| **Route** | `routes/web.php` | `POST /contact` (`contact.store`), protected by `throttle:5,1` |
| **FormRequest** | `app/Http/Requests/Public/StoreAgencyContactRequest.php` | Validates `owner_name`, `company_name`, `phone`, optional `email`/`city`, optional `notes` (`Je vraag of aanvraag`, max 2000 chars), and `website_hp` honeypot |
| **Controller** | `app/Http/Controllers/Public/AgencyContactController.php` | Discards honeypot hits silently; creates `Prospect` (`source => 'website_contact'`, `status => ProspectStatus::Interested`) inside `DB::transaction()`; queues mail after commit; adds opaque `prospect_id` to `Context` |
| **Mailable & View** | `app/Mail/AgencyContactInquiryMail.php` + `resources/views/emails/agency-contact-inquiry.blade.php` | Queued notification sent to `config('knooppunt.contact_email')` |

---

## 3. Legal Compliance & Configuration

- **`config/knooppunt.php` & `.env.example`:** Stores `brand_name`, `legal_name`, `legal_form`, `street_address`, `kbo_number`, `vat_number`, `rpr_city`, `city`, `contact_email`, `privacy_email`, and `contact_phone`.
- **Inertia Props Privacy:** `routes/web.php` passes `canLogin` and `agency` to `Welcome` (`founder_name` is excluded).
- **`/privacy` & `/data-deletion` (`Privacy.vue`, `DataDeletion.vue`):** Clearly separate GDPR/AVG roles (*Verwerkingsverantwoordelijke* vs. *Verwerker* with DPA), cover `Meta Lead Ads (leads_retrieval)`, `Google Ads`, and mobile no-CV forms, document essential session/CSRF cookies, and specify automated 30-day rejection deletion / 72-hour erasure requests.
