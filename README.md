# Pioneerpoint

Pioneerpoint in Auckland: For local business in Auckland, Pioneerpoint uses Multi Business Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Pioneerpoint](docs/screenshots/dashboard.svg)

Multi Business Manager is the local business desk Pioneerpoint runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerpoint
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0920`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerpoint and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 1020 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerpoint uses Multi Business Manager to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0920`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerpoint only.

## Books

### Multi Business Manager

Table `b0920_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Multi Business Manager record 1 · Elena Horvat Pioneerpoint · Pioneerpoint · 3120.00
- Multi Business Manager record 2 · Jonas Silva Pioneerpoint · Pioneerpoint · 3144.00
- Multi Business Manager record 3 · Ines Horvat Pioneerpoint · Pioneerpoint · 3168.00
- Multi Business Manager record 4 · Hugo Silva Pioneerpoint · Pioneerpoint · 3192.00

### Accounts · Multi Business Manager

Table `b0920_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Multi Business Manager party 1 · Greta Horvat Pioneerpoint · Pioneerpoint · 3131.00
- Multi Business Manager party 2 · Luca Silva Pioneerpoint · Pioneerpoint · 3155.00
- Multi Business Manager party 3 · Freya Horvat Pioneerpoint · Pioneerpoint · 3179.00
- Multi Business Manager party 4 · Mateo Silva Pioneerpoint · Pioneerpoint · 3203.00

### Money · Pioneerpoint

Table `b0920_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Multi Business Manager cash 1 · Clara Horvat Pioneerpoint · Pioneerpoint · 3142.00
- Multi Business Manager cash 2 · Soren Silva Pioneerpoint · Pioneerpoint · 3166.00
- Multi Business Manager cash 3 · Petra Horvat Pioneerpoint · Pioneerpoint · 3190.00
- Multi Business Manager cash 4 · Nolan Silva Pioneerpoint · Pioneerpoint · 3214.00

### Crew · Auckland

Table `b0920_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Multi Business Manager crew 1 · Elena Horvat Pioneerpoint · Pioneerpoint · 3153.00
- Multi Business Manager crew 2 · Jonas Silva Pioneerpoint · Pioneerpoint · 3177.00
- Multi Business Manager crew 3 · Ines Horvat Pioneerpoint · Pioneerpoint · 3201.00
- Multi Business Manager crew 4 · Hugo Silva Pioneerpoint · Pioneerpoint · 3225.00

### Suppliers · Multi Business Manager

Table `b0920_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Multi Business Manager supply 1 · Greta Horvat Pioneerpoint · Pioneerpoint · 3164.00
- Multi Business Manager supply 2 · Luca Silva Pioneerpoint · Pioneerpoint · 3188.00
- Multi Business Manager supply 3 · Freya Horvat Pioneerpoint · Pioneerpoint · 3212.00
- Multi Business Manager supply 4 · Mateo Silva Pioneerpoint · Pioneerpoint · 3236.00

### Diary · Pioneerpoint

Table `b0920_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Multi Business Manager diary 1 · Clara Horvat Pioneerpoint · Pioneerpoint · 3175.00
- Multi Business Manager diary 2 · Soren Silva Pioneerpoint · Pioneerpoint · 3199.00
- Multi Business Manager diary 3 · Petra Horvat Pioneerpoint · Pioneerpoint · 3223.00
- Multi Business Manager diary 4 · Nolan Silva Pioneerpoint · Pioneerpoint · 3247.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerpoint Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Pioneerpoint | manager@multi-business-manager.test | password | Money, crew, and suppliers |
| Jonas Silva Pioneerpoint | staff@multi-business-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Business Manager**. The first sample already there is “Multi Business Manager record 1 · Elena Horvat Pioneerpoint · Pioneerpoint”.
3. The lead checks **Money · Pioneerpoint** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Multi Business Manager**.
5. The day closes with a line on **Diary · Pioneerpoint**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerpoint uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerpoint**, or turn a local business note into a customer message in the language of New Zealand.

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

Pioneerpoint uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `PION-0920`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Business Manager stay readable in the local script. A post, a knowledge article, or a record title from **Multi Business Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerpoint in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

