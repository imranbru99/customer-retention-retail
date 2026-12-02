# Pioneerworks

Istanbul is where Pioneerworks put Customer Retention Retail. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Pioneerworks](docs/screenshots/dashboard.svg)

Customer Retention Retail is the retail desk Pioneerworks runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerworks
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0070`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerworks and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 170 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerworks uses Customer Retention Retail to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0070`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerworks only.

## Books

### Customer Retention Retail

Table `b0070_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Customer Retention Retail record 1 · Omar Saleh · Pioneerworks · 1370.00
- Customer Retention Retail record 2 · Layla Mansour · Pioneerworks · 1394.00
- Customer Retention Retail record 3 · Hassan Saleh · Pioneerworks · 1418.00
- Customer Retention Retail record 4 · Yara Mansour · Pioneerworks · 1442.00

### Accounts · Customer Retention Retail

Table `b0070_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Channel** (`channel_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Customer Retention Retail party 1 · Karim Saleh · Pioneerworks · 1381.00
- Customer Retention Retail party 2 · Hiba Mansour · Pioneerworks · 1405.00
- Customer Retention Retail party 3 · Samir Saleh · Pioneerworks · 1429.00
- Customer Retention Retail party 4 · Dina Mansour · Pioneerworks · 1453.00

### Money · Pioneerworks

Table `b0070_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Customer Retention Retail cash 1 · Rashid Saleh · Pioneerworks · 1392.00
- Customer Retention Retail cash 2 · Salma Mansour · Pioneerworks · 1416.00
- Customer Retention Retail cash 3 · Farid Saleh · Pioneerworks · 1440.00
- Customer Retention Retail cash 4 · Amira Mansour · Pioneerworks · 1464.00

### Crew · Istanbul

Table `b0070_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Customer Retention Retail crew 1 · Omar Saleh Pioneerworks · Pioneerworks · 1403.00
- Customer Retention Retail crew 2 · Layla Mansour Pioneerworks · Pioneerworks · 1427.00
- Customer Retention Retail crew 3 · Hassan Saleh Pioneerworks · Pioneerworks · 1451.00
- Customer Retention Retail crew 4 · Yara Mansour Pioneerworks · Pioneerworks · 1475.00

### Suppliers · Customer Retention Retail

Table `b0070_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Customer Retention Retail supply 1 · Karim Saleh Pioneerworks · Pioneerworks · 1414.00
- Customer Retention Retail supply 2 · Hiba Mansour Pioneerworks · Pioneerworks · 1438.00
- Customer Retention Retail supply 3 · Samir Saleh Pioneerworks · Pioneerworks · 1462.00
- Customer Retention Retail supply 4 · Dina Mansour Pioneerworks · Pioneerworks · 1486.00

### Diary · Pioneerworks

Table `b0070_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Customer Retention Retail diary 1 · Rashid Saleh Pioneerworks · Pioneerworks · 1425.00
- Customer Retention Retail diary 2 · Salma Mansour Pioneerworks · Pioneerworks · 1449.00
- Customer Retention Retail diary 3 · Farid Saleh Pioneerworks · Pioneerworks · 1473.00
- Customer Retention Retail diary 4 · Amira Mansour Pioneerworks · Pioneerworks · 1497.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerworks Owner | admin@example.com | password | Every book, settings, and users |
| Omar Saleh Pioneerworks | manager@customer-retention-retail.test | password | Money, crew, and suppliers |
| Layla Mansour Pioneerworks | staff@customer-retention-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Retention Retail**. The first sample already there is “Customer Retention Retail record 1 · Omar Saleh · Pioneerworks”.
3. The lead checks **Money · Pioneerworks** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Customer Retention Retail**.
5. The day closes with a line on **Diary · Pioneerworks**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerworks uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerworks**, or turn a retail note into a customer message in the language of Turkey.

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

Pioneerworks uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `PION-0070`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Retention Retail stay readable in the local script. A post, a knowledge article, or a record title from **Customer Retention Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerworks in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

