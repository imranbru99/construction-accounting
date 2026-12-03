# Elmforge

Elmforge's Construction Accounting is the construction record: a customer, a job, a price, and the person who did the work.

![Dashboard of Elmforge](docs/screenshots/dashboard.svg)

Construction Accounting is the construction desk Elmforge runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmforge
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMF-0231`
- Three roles: owner, lead, and floor
- Sample rows that name Elmforge and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 331 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmforge uses Construction Accounting to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMF-0231`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmforge only.

## Books

### Construction Accounting

Table `b0231_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Construction Accounting record 1 · Amina Rahman Elmforge · Elmforge · 4429.00
- Construction Accounting record 2 · Yusuf Khan Elmforge · Elmforge · 4453.00
- Construction Accounting record 3 · Noor Rahman Elmforge · Elmforge · 4477.00
- Construction Accounting record 4 · Farid Khan Elmforge · Elmforge · 4501.00

### Accounts · Construction Accounting

Table `b0231_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Construction Accounting party 1 · Hana Rahman Elmforge · Elmforge · 4440.00
- Construction Accounting party 2 · Imran Khan Elmforge · Elmforge · 4464.00
- Construction Accounting party 3 · Sadia Rahman Elmforge · Elmforge · 4488.00
- Construction Accounting party 4 · Rahim Khan Elmforge · Elmforge · 4512.00

### Money · Elmforge

Table `b0231_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Construction Accounting cash 1 · Lamia Rahman Elmforge · Elmforge · 4451.00
- Construction Accounting cash 2 · Kabir Khan Elmforge · Elmforge · 4475.00
- Construction Accounting cash 3 · Nusrat Rahman Elmforge · Elmforge · 4499.00
- Construction Accounting cash 4 · Tariq Khan Elmforge · Elmforge · 4523.00

### Crew · Dhaka

Table `b0231_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Construction Accounting crew 1 · Amina Rahman Elmforge · Elmforge · 4462.00
- Construction Accounting crew 2 · Yusuf Khan Elmforge · Elmforge · 4486.00
- Construction Accounting crew 3 · Noor Rahman Elmforge · Elmforge · 4510.00
- Construction Accounting crew 4 · Farid Khan Elmforge · Elmforge · 4534.00

### Suppliers · Construction Accounting

Table `b0231_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Construction Accounting supply 1 · Hana Rahman Elmforge · Elmforge · 4473.00
- Construction Accounting supply 2 · Imran Khan Elmforge · Elmforge · 4497.00
- Construction Accounting supply 3 · Sadia Rahman Elmforge · Elmforge · 4521.00
- Construction Accounting supply 4 · Rahim Khan Elmforge · Elmforge · 4545.00

### Diary · Elmforge

Table `b0231_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Construction Accounting diary 1 · Lamia Rahman Elmforge · Elmforge · 4484.00
- Construction Accounting diary 2 · Kabir Khan Elmforge · Elmforge · 4508.00
- Construction Accounting diary 3 · Nusrat Rahman Elmforge · Elmforge · 4532.00
- Construction Accounting diary 4 · Tariq Khan Elmforge · Elmforge · 4556.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmforge Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Elmforge | manager@construction-accounting.test | password | Money, crew, and suppliers |
| Yusuf Khan Elmforge | staff@construction-accounting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Accounting**. The first sample already there is “Construction Accounting record 1 · Amina Rahman Elmforge · Elmforge”.
3. The lead checks **Money · Elmforge** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Construction Accounting**.
5. The day closes with a line on **Diary · Elmforge**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmforge uses it for the desk assistant: draft a reply, summarize **Diary · Elmforge**, or turn a construction note into a customer message in the language of Bangladesh.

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

Elmforge uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `ELMF-0231`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Accounting stay readable in the local script. A post, a knowledge article, or a record title from **Construction Accounting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmforge in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

