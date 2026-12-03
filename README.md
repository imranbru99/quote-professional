# Fablegate

Fablegate in Addis Ababa: For professional services in Addis Ababa, Fablegate uses Quote Professional instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Fablegate](docs/screenshots/dashboard.svg)

Quote Professional is the professional services desk Fablegate runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fablegate
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FABL-0632`
- Three roles: owner, lead, and floor
- Sample rows that name Fablegate and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 732 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fablegate uses Quote Professional to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FABL-0632`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fablegate only.

## Books

### Quote Professional

Table `b0632_record`.

- **Quote number** (`quote_no`, string)
- **Prospect** (`prospect_name`, string)
- **Margin percent** (`margin_pct`, int)
- **Fee** (`fee_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Quote Professional record 1 · Amara Mensah Fablegate · Fablegate · 2448.00
- Quote Professional record 2 · Chika Nkrumah Fablegate · Fablegate · 2472.00
- Quote Professional record 3 · Kwame Mensah Fablegate · Fablegate · 2496.00
- Quote Professional record 4 · Amina Nkrumah Fablegate · Fablegate · 2520.00

### Accounts · Quote Professional

Table `b0632_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Quote Professional party 1 · Jelani Mensah Fablegate · Fablegate · 2459.00
- Quote Professional party 2 · Zuri Nkrumah Fablegate · Fablegate · 2483.00
- Quote Professional party 3 · Kofi Mensah Fablegate · Fablegate · 2507.00
- Quote Professional party 4 · Ayo Nkrumah Fablegate · Fablegate · 2531.00

### Money · Fablegate

Table `b0632_cash`.

- **Money record** (`money_title`, string)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Quote Professional cash 1 · Imani Mensah Fablegate · Fablegate · 2470.00
- Quote Professional cash 2 · Thabo Nkrumah Fablegate · Fablegate · 2494.00
- Quote Professional cash 3 · Nia Mensah Fablegate · Fablegate · 2518.00
- Quote Professional cash 4 · Sefu Nkrumah Fablegate · Fablegate · 2542.00

### Crew · Addis Ababa

Table `b0632_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Quote Professional crew 1 · Amara Mensah Fablegate · Fablegate · 2481.00
- Quote Professional crew 2 · Chika Nkrumah Fablegate · Fablegate · 2505.00
- Quote Professional crew 3 · Kwame Mensah Fablegate · Fablegate · 2529.00
- Quote Professional crew 4 · Amina Nkrumah Fablegate · Fablegate · 2553.00

### Suppliers · Quote Professional

Table `b0632_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Quote Professional supply 1 · Jelani Mensah Fablegate · Fablegate · 2492.00
- Quote Professional supply 2 · Zuri Nkrumah Fablegate · Fablegate · 2516.00
- Quote Professional supply 3 · Kofi Mensah Fablegate · Fablegate · 2540.00
- Quote Professional supply 4 · Ayo Nkrumah Fablegate · Fablegate · 2564.00

### Diary · Fablegate

Table `b0632_diary`.

- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Quote Professional diary 1 · Imani Mensah Fablegate · Fablegate · 2503.00
- Quote Professional diary 2 · Thabo Nkrumah Fablegate · Fablegate · 2527.00
- Quote Professional diary 3 · Nia Mensah Fablegate · Fablegate · 2551.00
- Quote Professional diary 4 · Sefu Nkrumah Fablegate · Fablegate · 2575.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fablegate Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Fablegate | manager@quote-professional.test | password | Money, crew, and suppliers |
| Chika Nkrumah Fablegate | staff@quote-professional.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quote Professional**. The first sample already there is “Quote Professional record 1 · Amara Mensah Fablegate · Fablegate”.
3. The lead checks **Money · Fablegate** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Quote Professional**.
5. The day closes with a line on **Diary · Fablegate**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fablegate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fablegate uses it for the desk assistant: draft a reply, summarize **Diary · Fablegate**, or turn a professional services note into a customer message in the language of Ethiopia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Fablegate uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `FABL-0632`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quote Professional stay readable in the local script. A post, a knowledge article, or a record title from **Quote Professional** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fablegate in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

