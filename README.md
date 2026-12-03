# Elmhall

Tool Rental is the operating desk Elmhall uses in Toronto for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Elmhall](docs/screenshots/dashboard.svg)

Tool Rental is the local business desk Elmhall runs in Toronto, Canada. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CAD. Tax is seeded as HST at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmhall
- Admin at `/admin` with a dashboard that counts every book in CAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMH-0881`
- Three roles: owner, lead, and floor
- Sample rows that name Elmhall and are not the rows of another app
- Chat on the public site
- Canada profile: CAD, HST 13%, timezone America/Toronto, locale en_CA, address 981 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmhall uses Tool Rental to keep the day's work in Toronto: the main record, the people who pay, the money in CAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, HST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMH-0881`

This copy is seeded for Canada (CAD, HST 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmhall only.

## Books

### Tool Rental

Table `b0881_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Desk note** (`desk_note`, text)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Tool Rental record 1 · Mateo Silva Elmhall · Elmhall · 2379.00
- Tool Rental record 2 · Sofia Pereira Elmhall · Elmhall · 2403.00
- Tool Rental record 3 · Camila Silva Elmhall · Elmhall · 2427.00
- Tool Rental record 4 · Andre Pereira Elmhall · Elmhall · 2451.00

### Accounts · Tool Rental

Table `b0881_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Priority** (`priority_band`, select)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Tool Rental party 1 · Lucia Silva Elmhall · Elmhall · 2390.00
- Tool Rental party 2 · Diego Pereira Elmhall · Elmhall · 2414.00
- Tool Rental party 3 · Valentina Silva Elmhall · Elmhall · 2438.00
- Tool Rental party 4 · Noah Pereira Elmhall · Elmhall · 2462.00

### Money · Elmhall

Table `b0881_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Tool Rental cash 1 · Isabella Silva Elmhall · Elmhall · 2401.00
- Tool Rental cash 2 · Leo Pereira Elmhall · Elmhall · 2425.00
- Tool Rental cash 3 · Maya Silva Elmhall · Elmhall · 2449.00
- Tool Rental cash 4 · Owen Pereira Elmhall · Elmhall · 2473.00

### Crew · Toronto

Table `b0881_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Tool Rental crew 1 · Mateo Silva Elmhall · Elmhall · 2412.00
- Tool Rental crew 2 · Sofia Pereira Elmhall · Elmhall · 2436.00
- Tool Rental crew 3 · Camila Silva Elmhall · Elmhall · 2460.00
- Tool Rental crew 4 · Andre Pereira Elmhall · Elmhall · 2484.00

### Suppliers · Tool Rental

Table `b0881_supply`.

- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Tool Rental supply 1 · Lucia Silva Elmhall · Elmhall · 2423.00
- Tool Rental supply 2 · Diego Pereira Elmhall · Elmhall · 2447.00
- Tool Rental supply 3 · Valentina Silva Elmhall · Elmhall · 2471.00
- Tool Rental supply 4 · Noah Pereira Elmhall · Elmhall · 2495.00

### Diary · Elmhall

Table `b0881_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Tool Rental diary 1 · Isabella Silva Elmhall · Elmhall · 2434.00
- Tool Rental diary 2 · Leo Pereira Elmhall · Elmhall · 2458.00
- Tool Rental diary 3 · Maya Silva Elmhall · Elmhall · 2482.00
- Tool Rental diary 4 · Owen Pereira Elmhall · Elmhall · 2506.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmhall Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Elmhall | manager@tool-rental-ops.test | password | Money, crew, and suppliers |
| Sofia Pereira Elmhall | staff@tool-rental-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tool Rental**. The first sample already there is “Tool Rental record 1 · Mateo Silva Elmhall · Elmhall”.
3. The lead checks **Money · Elmhall** and marks what was paid.
4. Crew changes go on **Crew · Toronto**. Supplier changes go on **Suppliers · Tool Rental**.
5. The day closes with a line on **Diary · Elmhall**.
6. Settings is where the owner changes the logo, the Canada tax, or the CAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmhall uses it for the desk assistant: draft a reply, summarize **Diary · Elmhall**, or turn a local business note into a customer message in the language of Canada.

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

Elmhall uses it when a CAD document has to print in the script Toronto actually uses. An invoice prefix `ELMH-0881`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tool Rental stay readable in the local script. A post, a knowledge article, or a record title from **Tool Rental** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmhall in Toronto
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in CAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Canada and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

