# Kindredpoint

Austin is where Kindredpoint put Business Inventory. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Kindredpoint](docs/screenshots/dashboard.svg)

Business Inventory is the local business desk Kindredpoint runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredpoint
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0926`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredpoint and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 1026 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredpoint uses Business Inventory to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0926`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredpoint only.

## Books

### Business Inventory

Table `b0926_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **Expiry** (`expiry_on`, date)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Business Inventory record 1 · Mateo Pereira Kindredpoint · Kindredpoint · 3234.00
- Business Inventory record 2 · Sofia Silva Kindredpoint · Kindredpoint · 3258.00
- Business Inventory record 3 · Camila Pereira Kindredpoint · Kindredpoint · 3282.00
- Business Inventory record 4 · Andre Silva Kindredpoint · Kindredpoint · 3306.00

### Accounts · Business Inventory

Table `b0926_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Business Inventory party 1 · Lucia Pereira Kindredpoint · Kindredpoint · 3245.00
- Business Inventory party 2 · Diego Silva Kindredpoint · Kindredpoint · 3269.00
- Business Inventory party 3 · Valentina Pereira Kindredpoint · Kindredpoint · 3293.00
- Business Inventory party 4 · Noah Silva Kindredpoint · Kindredpoint · 3317.00

### Money · Kindredpoint

Table `b0926_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Business Inventory cash 1 · Isabella Pereira Kindredpoint · Kindredpoint · 3256.00
- Business Inventory cash 2 · Leo Silva Kindredpoint · Kindredpoint · 3280.00
- Business Inventory cash 3 · Maya Pereira Kindredpoint · Kindredpoint · 3304.00
- Business Inventory cash 4 · Owen Silva Kindredpoint · Kindredpoint · 3328.00

### Crew · Austin

Table `b0926_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Business Inventory crew 1 · Mateo Pereira Kindredpoint · Kindredpoint · 3267.00
- Business Inventory crew 2 · Sofia Silva Kindredpoint · Kindredpoint · 3291.00
- Business Inventory crew 3 · Camila Pereira Kindredpoint · Kindredpoint · 3315.00
- Business Inventory crew 4 · Andre Silva Kindredpoint · Kindredpoint · 3339.00

### Suppliers · Business Inventory

Table `b0926_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Business Inventory supply 1 · Lucia Pereira Kindredpoint · Kindredpoint · 3278.00
- Business Inventory supply 2 · Diego Silva Kindredpoint · Kindredpoint · 3302.00
- Business Inventory supply 3 · Valentina Pereira Kindredpoint · Kindredpoint · 3326.00
- Business Inventory supply 4 · Noah Silva Kindredpoint · Kindredpoint · 3350.00

### Diary · Kindredpoint

Table `b0926_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Inventory diary 1 · Isabella Pereira Kindredpoint · Kindredpoint · 3289.00
- Business Inventory diary 2 · Leo Silva Kindredpoint · Kindredpoint · 3313.00
- Business Inventory diary 3 · Maya Pereira Kindredpoint · Kindredpoint · 3337.00
- Business Inventory diary 4 · Owen Silva Kindredpoint · Kindredpoint · 3361.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredpoint Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Kindredpoint | manager@business-inventory.test | password | Money, crew, and suppliers |
| Sofia Silva Kindredpoint | staff@business-inventory.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Inventory**. The first sample already there is “Business Inventory record 1 · Mateo Pereira Kindredpoint · Kindredpoint”.
3. The lead checks **Money · Kindredpoint** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Business Inventory**.
5. The day closes with a line on **Diary · Kindredpoint**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredpoint uses it for the desk assistant: draft a reply, summarize **Diary · Kindredpoint**, or turn a local business note into a customer message in the language of United States.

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

Kindredpoint uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `KIND-0926`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Inventory stay readable in the local script. A post, a knowledge article, or a record title from **Business Inventory** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredpoint in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

