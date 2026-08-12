# Architectural decisions

Short, ADR-style notes on choices in this codebase that weren't the only
reasonable option.

## Why DTOs instead of unstructured arrays

Actions and Services need the *shape* a request produced, not the request
itself. A `PlantingData`/`HarvestData` object gives that shape a name, makes
it typed (an IDE and static analysis catch a renamed field immediately), and
lets Actions be unit-tested without constructing an HTTP request. The
alternative — passing `$request->validated()` arrays around — works until a
Service starts guessing at key names that a controller three files away
happens to send.

## Why thin controllers

A controller answers three questions: which model, is this request allowed,
what shape goes back. Everything else — "what happens when a harvest is
recorded" — is a domain question, and domain questions belong in a Service or
Action so they can be reused (a console command, a queued job, or a future
GraphQL layer could trigger the same Action) and tested without spinning up
HTTP.

## When Actions vs. Services are used

- **Action** — a single use case triggered from the outside (a controller, a
  job, a command). One `execute()` method. It's allowed to persist data and
  to call one or more Services.
- **Domain Service** — a reusable piece of business logic or a rule that more
  than one Action needs (`PlantLifecycleService` is used by both
  `RecordHarvestAction` and `EndPlantingAction`). Kept as free as practical of
  its own database queries — it's handed the models it needs to reason about,
  which is what makes `PlantLifecycleServiceTest` a plain, fast PHPUnit test
  with no database at all.

## Why external APIs sit behind provider interfaces

`PlantHealthProviderInterface` exists so that swapping the actual computer-
vision vendor — or running entirely offline in this public demo — never
touches `PlantHealthService`, `ScanPlantProblemJob`, or any controller. The
interface's only contract is "take an image path, return a
`PlantDiagnosisResult`, or throw `PlantHealthProviderException`." Binding
`FakePlantHealthProvider` by default is also what makes this repository
runnable by a stranger with zero external accounts or API keys.

## Why provider responses are normalized

A real provider's JSON has its own vocabulary — category codes, confidence
scales, field names — that has nothing to do with this app's domain. Every
provider implementation is responsible for translating its own response into
`PlantDiagnosis` (this app's type + label + confidence) before returning. That
normalization is what lets `PlantHealthService`, the confirm flow, and the
frontend all work against one shape regardless of which provider is
configured — see `ExampleExternalPlantHealthProvider::mapProviderCategory()`
for where a real vendor's taxonomy would be translated.

## Why user-confirmed AI results are stored separately from raw provider output

`PlantProblem.provider_suggestions` (what the provider said) and
`PlantProblem.confirmed_type` (what a human confirmed or corrected) are two
columns, never merged into one. Two consequences fall out of that:

- A low-confidence guess can never silently become "the answer" — confirming
  always requires an explicit `confirmed_type` from the client (see
  `ConfirmPlantDiagnosisAction` and `ConfirmPlantDiagnosisRequest`), and the
  UI is expected to force a manual choice when
  `PlantProblem::requiresManualReview()` is true.
- If a user corrects the AI, that correction is visible *as* a correction —
  the original suggestion and the confirmed value both stay on the record,
  which is what makes the confirmation trustworthy to the user in the first
  place: nothing is silently rewritten.

## Why domain history records are immutable where appropriate

A `Harvest` row is never updated after creation — only created. Once a harvest
is logged, correcting a mistake means adding a note or a new record, not
rewriting history. This matters because harvest totals and history are shown
to the user as "what actually happened," and a silently-editable past
undermines that. `GardenPlanting` itself *is* mutable (status, outcome) because
it represents current/ongoing state, not a completed event — the distinction
is between "a fact about something that happened" (immutable) and "the current
state of an ongoing thing" (mutable).
