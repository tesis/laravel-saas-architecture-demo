# Testing

## Feature vs. unit tests

- **Feature tests** (`backend/tests/Feature`) exercise a full HTTP request
  through routing, middleware, controller, and database — they answer "does
  this endpoint behave correctly for a real client," including auth and
  authorization.
- **Unit tests** (`backend/tests/Unit`) exercise a single class in isolation,
  most without touching the database at all (`PlantLifecycleServiceTest`,
  `HarvestQuantityTest`, `PlantDiagnosisTest` construct plain PHP objects).
  They're what make domain-rule edge cases fast and cheap to check
  exhaustively.

## Provider fakes

`FakePlantHealthProvider` is the default binding everywhere, including tests
— it's deterministic per image path, so `PlantHealthScanTest` can assert on
its output without mocking. For the one test that needs a *failing* provider
(`test_provider_failure_is_handled_safely`), the test rebinds
`PlantHealthProviderInterface` to an inline anonymous class that throws
`PlantHealthProviderException`, then asserts the `PlantProblem` ends up
`failed` rather than the request 500ing. This is the same pattern a real
provider's outage would exercise in production.

## Database isolation

Every feature test uses `RefreshDatabase`, and the test environment
(`phpunit.xml`) points at an in-memory SQLite database (`DB_DATABASE=:memory:`)
— tests never touch the local `database/database.sqlite` file used for manual
development. `QUEUE_CONNECTION=sync` in testing means `ScanPlantProblemJob`
runs inline within the test request, so scan results can be asserted on
immediately without faking the queue.

## Critical business-rule tests

These map directly to `PlantLifecycleService` and the diagnosis-confirmation
flow, not incidental behavior:

- `test_cannot_harvest_an_ended_planting` — the terminal-state guard.
- `test_harvest_quantity_must_be_positive` — `HarvestQuantity`'s invariant,
  checked both at the HTTP validation layer and in the value object itself.
- `test_ending_a_planting_preserves_harvest_history` — ending never deletes
  or mutates prior `Harvest` rows.
- `test_unauthorized_user_cannot_mutate_another_users_planting` /
  `..._cannot_view_...` / `test_listing_plantings_only_returns_the_authenticated_users_own`
  — `PlantingPolicy` and per-user scoping enforced on every mutating,
  single-resource, and list endpoint.
- `test_plant_health_provider_result_is_normalized_correctly` — suggestions
  are always ≤3, ranked by descending confidence, with a consistent shape
  regardless of the provider.
- `test_provider_failure_is_handled_safely` — a thrown
  `PlantHealthProviderException` becomes a `failed` status, not a 500.
- `test_low_confidence_diagnosis_is_not_silently_confirmed` — confirming
  without an explicit `confirmed_type` always fails validation, even when a
  suggestion already exists.
- `test_user_correction_overrides_the_provider_suggestion` — a human's
  correction is what gets stored as `confirmed_type`, and the original
  provider suggestion is left untouched for comparison.
