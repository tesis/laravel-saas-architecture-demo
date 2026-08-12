# Architecture

This repository demonstrates a single, cohesive domain slice — planting lifecycle,
harvest recording, and plant-problem identification — built the way I structure
production Laravel + Vue SaaS features.

## Request flow (synchronous writes)

Every mutating request follows the same layering, so the "where does this logic
live" question always has the same answer:

```
Controller → FormRequest → DTO → Action → Domain Service → Model → Resource
```

- **Controller** — resolves the model via route binding, calls `$this->authorize()`,
  hands the validated request to an Action, wraps the result in a Resource.
  It contains no business rules.
- **FormRequest** — validates shape and simple constraints (types, required-ness,
  cross-field presence). It never decides *domain* rules like "can this planting
  be harvested" — that's the Service's job.
- **DTO** (`app/DTO`) — converts a validated `FormRequest` into a plain, typed
  object. Actions and Services depend on the DTO, never on `Illuminate\Http\Request`
  — they stay testable without HTTP.
- **Action** (`app/Actions`) — a single-purpose `execute()` orchestrating one
  use case: load/create records, call the Service for domain rules, persist.
  Actions are the only place that combines "does the domain rule allow this"
  with "make the database change."
- **Domain Service** (`app/Services`) — the actual business rules (e.g.
  `PlantLifecycleService::shouldEndAfterHarvest()`), kept free of HTTP and,
  where possible, free of its own queries — see `docs/decisions.md`.
- **Model** — Eloquent model plus relationships and small query scopes/helpers
  that describe *state* (`isActive()`), not *rules*.
- **Resource** — the only place that decides the public JSON shape.

Example: `POST /api/plantings/{planting}/harvests`

```
HarvestController::store()
  → StoreHarvestRequest (validates quantity/weight_kg/harvested_at)
  → HarvestData::fromRequest() (DTO, builds a HarvestQuantity value object)
  → RecordHarvestAction::execute()
      → PlantLifecycleService::assertCanRecordHarvest() (422 if planting has ended)
      → Harvest::create()
      → PlantLifecycleService::shouldEndAfterHarvest() → PlantLifecycleService::end()
  → PlantingResource (planting + harvests, current state)
```

## Async provider calls and queue usage

Plant-problem identification is the one flow that talks to something slow and
unreliable (in this demo, `FakePlantHealthProvider`; in a real deployment, a
computer-vision API). It's kept off the request/response cycle:

```
PlantProblemController::store()
  → uploads image, creates PlantProblem (status: pending)
  → ScanPlantProblemJob::dispatch() (queued)
  → responds 202 immediately with the pending resource

ScanPlantProblemJob::handle()
  → PlantHealthService::scan()
      → PlantHealthProviderInterface::analyze()
      → on success: PlantProblem updated to "diagnosed" with normalized suggestions
      → on PlantHealthProviderException: PlantProblem updated to "failed" — never
        an unhandled exception, since a bad third-party response is an expected
        outcome, not a bug

Frontend polls GET /api/plant-problems/{id} (usePlantHealth.ts)
  until status is no longer "pending"
```

In this repo `QUEUE_CONNECTION` defaults to `sync` for a zero-config local run —
the job still executes as a distinct, independently-testable unit, it just runs
inline. Switching to `database` or `redis` in `.env` is enough to make it
genuinely asynchronous without touching any application code.

## Provider abstraction

`PlantHealthProviderInterface` is the seam between this app and any third-party
computer-vision API. `FakePlantHealthProvider` (deterministic, no network) is
the only binding wired up by default (`AppServiceProvider::register()`).
`ExampleExternalPlantHealthProvider` shows how a real adapter would look —
normalizing whatever shape the API returns into the same `PlantDiagnosisResult`/
`PlantDiagnosis` value objects — but it is not bound, ships with no real
endpoint, and reads its URL/key from `config('services.plant_health')`, which
are unset in this repo. See `docs/decisions.md` for why.
