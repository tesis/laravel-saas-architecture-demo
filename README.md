# Laravel SaaS Architecture Demo

Copyright © 2026 Tereza Simčič. All rights reserved.

This repository is a simplified technical showcase, inspired by patterns and
lessons from production SaaS development — including work on applications
such as Terali. It demonstrates Laravel API architecture, domain modelling,
DTOs, background jobs, provider abstractions, automated testing and Vue 3
integration.

**This is not a direct extract of Terali's production code, and it is not
open source.** It's a from-scratch, independently runnable implementation of
a small, realistic domain slice — planting lifecycle, harvest recording, and
plant-problem identification through an external-provider abstraction —
written to demonstrate how I structure a Laravel + Vue SaaS feature, not to
reproduce any specific product. It intentionally excludes proprietary product
logic, real provider configuration, and any production data.

No license is granted to use, copy, modify, or distribute this code. It is
shared publicly for evaluation/portfolio purposes only.

## What this demonstrates

- Thin controllers, business logic in Actions/Services
- Form Requests → DTOs → Actions → Domain Services → Eloquent Models → API Resources
- Enums and Value Objects where they remove real duplication or enforce a real invariant
- Policy-based authorization
- A queued job calling a third-party provider through an interface, with a
  deterministic fake for local/demo use and normalized, provider-agnostic output
- Meaningful feature and unit tests (not decorative coverage)
- A small Vue 3 + TypeScript frontend slice: composables, a typed API client, components
- CI running the backend and frontend test suites

See `docs/architecture.md` for the request-flow diagram and
`docs/decisions.md` for the reasoning behind specific choices.

## Stack

- **Backend**: PHP 8.3, Laravel, Sanctum (API tokens), SQLite (demo default)
- **Frontend**: Vue 3 (Composition API, `<script setup>`), TypeScript, Vite, Vitest
- **CI**: GitHub Actions — PHPUnit + Vue type-check/build/test

## Feature walkthrough

1. A gardener starts a planting (`POST /api/plantings`).
2. They record one or more harvests (`POST /api/plantings/{id}/harvests`) —
   a single-harvest crop (e.g. carrots) automatically ends the planting on
   its one harvest; a continuous crop (e.g. tomatoes) stays active for more.
3. They can end a planting explicitly for a non-harvest reason
   (`POST /api/plantings/{id}/end`, outcome `failed` or `removed`) — harvest
   history is preserved either way.
4. If a plant looks unhealthy, they upload a photo
   (`POST /api/plantings/{id}/plant-problems`). This queues an async scan
   through `PlantHealthProviderInterface` (a deterministic fake provider by
   default — no external API key needed to run this repo). The frontend
   polls for the result and shows the top-3 suggestions ranked by
   confidence.
5. The gardener confirms or corrects the diagnosis
   (`POST /api/plant-problems/{id}/confirm`) — confirming always requires an
   explicit choice; a low-confidence result is flagged for manual review and
   never auto-accepted.

Full endpoint list in `docs/api.md`.

<p align="center">
  <img src="docs/screenshots/planting-harvest.jpg" alt="Recording a harvest for an active planting" width="49%">
  <img src="docs/screenshots/plant-diagnosis.jpg" alt="Top-3 ranked plant-problem suggestions awaiting confirmation" width="49%">
</p>

## Setup

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The seeded demo user is `demo@example.com` / `password` (fake data only — see
`database/seeders/DemoSeeder.php`). Get a token:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"demo@example.com","password":"password"}'
```

To actually see queued jobs run asynchronously rather than inline, set
`QUEUE_CONNECTION=database` in `.env` and run `php artisan queue:work` — by
default this repo uses `sync` so it works with zero extra setup.

### Frontend

```bash
cd frontend
npm install
cp .env.example .env   # VITE_API_BASE_URL, defaults to http://localhost:8000/api
npm run dev
```

Paste the token from the login call above into `localStorage.api_token` in
the browser devtools to authenticate the demo UI against the API.

## Tests

```bash
# Backend
cd backend && php artisan test

# Frontend
cd frontend && npm run type-check && npm run test:unit -- --run && npm run build
```

See `docs/testing.md` for what each test actually verifies.

## Key architectural decisions

See `docs/decisions.md` for the reasoning behind DTOs vs. arrays, thin
controllers, Actions vs. Services, the provider-interface boundary, response
normalization, and why raw provider output and user-confirmed results are
never merged into one field.

## What's deliberately not here

This demo excludes, by design, anything specific to a real production
product: the real plant-compatibility/companion-planting engine, crop-rotation
algorithms, the full plant library/taxonomy, community/messaging features,
production export pipelines, and internal admin tooling. The plant catalog
here is a handful of fake demo entries (`database/seeders/DemoSeeder.php`),
not a real dataset.
