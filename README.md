# Clearhall

In Auckland, Clearhall runs Moving Company as the daily book of the desk, from the first quote to the paid invoice.

![Dashboard of Clearhall](docs/screenshots/dashboard.svg)

Moving Company is the local business desk Clearhall runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Clearhall
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0874`
- Three roles: owner, lead, and floor
- Sample rows that name Clearhall and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 974 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Clearhall uses Moving Company to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0874`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Clearhall only.

## Books

### Moving Company

Table `b0874_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Desk note** (`desk_note`, text)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Moving Company record 1 · Elena Moreau Clearhall · Clearhall · 2246.00
- Moving Company record 2 · Jonas Costa Clearhall · Clearhall · 2270.00
- Moving Company record 3 · Ines Moreau Clearhall · Clearhall · 2294.00
- Moving Company record 4 · Hugo Costa Clearhall · Clearhall · 2318.00

### Accounts · Moving Company

Table `b0874_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)

Sample rows already loaded:

- Moving Company party 1 · Greta Moreau Clearhall · Clearhall · 2257.00
- Moving Company party 2 · Luca Costa Clearhall · Clearhall · 2281.00
- Moving Company party 3 · Freya Moreau Clearhall · Clearhall · 2305.00
- Moving Company party 4 · Mateo Costa Clearhall · Clearhall · 2329.00

### Money · Clearhall

Table `b0874_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Moving Company cash 1 · Clara Moreau Clearhall · Clearhall · 2268.00
- Moving Company cash 2 · Soren Costa Clearhall · Clearhall · 2292.00
- Moving Company cash 3 · Petra Moreau Clearhall · Clearhall · 2316.00
- Moving Company cash 4 · Nolan Costa Clearhall · Clearhall · 2340.00

### Crew · Auckland

Table `b0874_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Moving Company crew 1 · Elena Moreau Clearhall · Clearhall · 2279.00
- Moving Company crew 2 · Jonas Costa Clearhall · Clearhall · 2303.00
- Moving Company crew 3 · Ines Moreau Clearhall · Clearhall · 2327.00
- Moving Company crew 4 · Hugo Costa Clearhall · Clearhall · 2351.00

### Suppliers · Moving Company

Table `b0874_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Moving Company supply 1 · Greta Moreau Clearhall · Clearhall · 2290.00
- Moving Company supply 2 · Luca Costa Clearhall · Clearhall · 2314.00
- Moving Company supply 3 · Freya Moreau Clearhall · Clearhall · 2338.00
- Moving Company supply 4 · Mateo Costa Clearhall · Clearhall · 2362.00

### Diary · Clearhall

Table `b0874_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Moving Company diary 1 · Clara Moreau Clearhall · Clearhall · 2301.00
- Moving Company diary 2 · Soren Costa Clearhall · Clearhall · 2325.00
- Moving Company diary 3 · Petra Moreau Clearhall · Clearhall · 2349.00
- Moving Company diary 4 · Nolan Costa Clearhall · Clearhall · 2373.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Clearhall Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Clearhall | manager@moving-company-ops.test | password | Money, crew, and suppliers |
| Jonas Costa Clearhall | staff@moving-company-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Moving Company**. The first sample already there is “Moving Company record 1 · Elena Moreau Clearhall · Clearhall”.
3. The lead checks **Money · Clearhall** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Moving Company**.
5. The day closes with a line on **Diary · Clearhall**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Clearhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Clearhall uses it for the desk assistant: draft a reply, summarize **Diary · Clearhall**, or turn a local business note into a customer message in the language of New Zealand.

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

Clearhall uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `CLEA-0874`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Moving Company stay readable in the local script. A post, a knowledge article, or a record title from **Moving Company** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Clearhall in Auckland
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

