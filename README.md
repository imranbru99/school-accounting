# Northroom

Northroom's School Accounting is the education record: a customer, a job, a price, and the person who did the work.

![Dashboard of Northroom](docs/screenshots/dashboard.svg)

School Accounting is the education desk Northroom runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northroom
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0351`
- Three roles: owner, lead, and floor
- Sample rows that name Northroom and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 451 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northroom uses School Accounting to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0351`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northroom only.

## Books

### School Accounting

Table `b0351_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Fee balance** (`fee_balance`, decimal)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- School Accounting record 1 · Amara Okeke Northroom · Northroom · 1909.00
- School Accounting record 2 · Chika Mwangi Northroom · Northroom · 1933.00
- School Accounting record 3 · Kwame Okeke Northroom · Northroom · 1957.00
- School Accounting record 4 · Amina Mwangi Northroom · Northroom · 1981.00

### Accounts · School Accounting

Table `b0351_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)

Sample rows already loaded:

- School Accounting party 1 · Jelani Okeke Northroom · Northroom · 1920.00
- School Accounting party 2 · Zuri Mwangi Northroom · Northroom · 1944.00
- School Accounting party 3 · Kofi Okeke Northroom · Northroom · 1968.00
- School Accounting party 4 · Ayo Mwangi Northroom · Northroom · 1992.00

### Money · Northroom

Table `b0351_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)

Sample rows already loaded:

- School Accounting cash 1 · Imani Okeke Northroom · Northroom · 1931.00
- School Accounting cash 2 · Thabo Mwangi Northroom · Northroom · 1955.00
- School Accounting cash 3 · Nia Okeke Northroom · Northroom · 1979.00
- School Accounting cash 4 · Sefu Mwangi Northroom · Northroom · 2003.00

### Crew · Casablanca

Table `b0351_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- School Accounting crew 1 · Amara Okeke Northroom · Northroom · 1942.00
- School Accounting crew 2 · Chika Mwangi Northroom · Northroom · 1966.00
- School Accounting crew 3 · Kwame Okeke Northroom · Northroom · 1990.00
- School Accounting crew 4 · Amina Mwangi Northroom · Northroom · 2014.00

### Suppliers · School Accounting

Table `b0351_supply`.

- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- School Accounting supply 1 · Jelani Okeke Northroom · Northroom · 1953.00
- School Accounting supply 2 · Zuri Mwangi Northroom · Northroom · 1977.00
- School Accounting supply 3 · Kofi Okeke Northroom · Northroom · 2001.00
- School Accounting supply 4 · Ayo Mwangi Northroom · Northroom · 2025.00

### Diary · Northroom

Table `b0351_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- School Accounting diary 1 · Imani Okeke Northroom · Northroom · 1964.00
- School Accounting diary 2 · Thabo Mwangi Northroom · Northroom · 1988.00
- School Accounting diary 3 · Nia Okeke Northroom · Northroom · 2012.00
- School Accounting diary 4 · Sefu Mwangi Northroom · Northroom · 2036.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northroom Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Northroom | manager@school-accounting.test | password | Money, crew, and suppliers |
| Chika Mwangi Northroom | staff@school-accounting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **School Accounting**. The first sample already there is “School Accounting record 1 · Amara Okeke Northroom · Northroom”.
3. The lead checks **Money · Northroom** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · School Accounting**.
5. The day closes with a line on **Diary · Northroom**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northroom uses it for the desk assistant: draft a reply, summarize **Diary · Northroom**, or turn a education note into a customer message in the language of Morocco.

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

Northroom uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `NORT-0351`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for School Accounting stay readable in the local script. A post, a knowledge article, or a record title from **School Accounting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northroom in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

