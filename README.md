# Copperdock

Copperdock's Wholesale Survey is the wholesale record: a customer, a job, a price, and the person who did the work.

![Dashboard of Copperdock](docs/screenshots/dashboard.svg)

Wholesale Survey is the wholesale desk Copperdock runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperdock
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0807`
- Three roles: owner, lead, and floor
- Sample rows that name Copperdock and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 907 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperdock uses Wholesale Survey to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0807`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperdock only.

## Books

### Wholesale Survey

Table `b0807_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Wholesale Survey record 1 · Omar Rahal Copperdock · Copperdock · 973.00
- Wholesale Survey record 2 · Layla Farouk Copperdock · Copperdock · 997.00
- Wholesale Survey record 3 · Hassan Rahal Copperdock · Copperdock · 1021.00
- Wholesale Survey record 4 · Yara Farouk Copperdock · Copperdock · 1045.00

### Accounts · Wholesale Survey

Table `b0807_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Wholesale Survey party 1 · Karim Rahal Copperdock · Copperdock · 984.00
- Wholesale Survey party 2 · Hiba Farouk Copperdock · Copperdock · 1008.00
- Wholesale Survey party 3 · Samir Rahal Copperdock · Copperdock · 1032.00
- Wholesale Survey party 4 · Dina Farouk Copperdock · Copperdock · 1056.00

### Money · Copperdock

Table `b0807_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Wholesale Survey cash 1 · Rashid Rahal Copperdock · Copperdock · 995.00
- Wholesale Survey cash 2 · Salma Farouk Copperdock · Copperdock · 1019.00
- Wholesale Survey cash 3 · Farid Rahal Copperdock · Copperdock · 1043.00
- Wholesale Survey cash 4 · Amira Farouk Copperdock · Copperdock · 1067.00

### Crew · Dubai

Table `b0807_crew`.

- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Wholesale Survey crew 1 · Omar Rahal Copperdock · Copperdock · 1006.00
- Wholesale Survey crew 2 · Layla Farouk Copperdock · Copperdock · 1030.00
- Wholesale Survey crew 3 · Hassan Rahal Copperdock · Copperdock · 1054.00
- Wholesale Survey crew 4 · Yara Farouk Copperdock · Copperdock · 1078.00

### Suppliers · Wholesale Survey

Table `b0807_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Wholesale Survey supply 1 · Karim Rahal Copperdock · Copperdock · 1017.00
- Wholesale Survey supply 2 · Hiba Farouk Copperdock · Copperdock · 1041.00
- Wholesale Survey supply 3 · Samir Rahal Copperdock · Copperdock · 1065.00
- Wholesale Survey supply 4 · Dina Farouk Copperdock · Copperdock · 1089.00

### Diary · Copperdock

Table `b0807_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Wholesale Survey diary 1 · Rashid Rahal Copperdock · Copperdock · 1028.00
- Wholesale Survey diary 2 · Salma Farouk Copperdock · Copperdock · 1052.00
- Wholesale Survey diary 3 · Farid Rahal Copperdock · Copperdock · 1076.00
- Wholesale Survey diary 4 · Amira Farouk Copperdock · Copperdock · 1100.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperdock Owner | admin@example.com | password | Every book, settings, and users |
| Omar Rahal Copperdock | manager@wholesale-survey.test | password | Money, crew, and suppliers |
| Layla Farouk Copperdock | staff@wholesale-survey.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Survey**. The first sample already there is “Wholesale Survey record 1 · Omar Rahal Copperdock · Copperdock”.
3. The lead checks **Money · Copperdock** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Wholesale Survey**.
5. The day closes with a line on **Diary · Copperdock**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperdock uses it for the desk assistant: draft a reply, summarize **Diary · Copperdock**, or turn a wholesale note into a customer message in the language of United Arab Emirates.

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

Copperdock uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `COPP-0807`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Survey stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Survey** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperdock in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in AED
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Arab Emirates and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

