# API

Base URL: `/api`. All endpoints below require `Authorization: Bearer <token>`
(obtained from `POST /login`), issued via Laravel Sanctum.

| Method | Path | Description |
|---|---|---|
| POST | `/login` | Exchange email/password for an API token |
| GET | `/plantings` | List the authenticated user's plantings (paginated) |
| POST | `/plantings` | Start a new planting |
| GET | `/plantings/{planting}` | Show a planting with its harvest history |
| POST | `/plantings/{planting}/end` | End a planting with an outcome (`failed`/`removed`) |
| GET | `/plantings/{planting}/harvests` | List harvests for a planting |
| POST | `/plantings/{planting}/harvests` | Record a harvest (may end the planting — see `docs/decisions.md`) |
| POST | `/plantings/{planting}/plant-problems` | Upload an image, queue a diagnosis scan |
| GET | `/plant-problems/{plantProblem}` | Poll scan status / read suggestions |
| POST | `/plant-problems/{plantProblem}/confirm` | Confirm or correct the diagnosis type |

## Response envelope

Single resources: `{ "data": { ... } }`. Collections: `{ "data": [ ... ] }`.
Validation failures return `422` with Laravel's standard
`{ "message": "...", "errors": { "field": ["..."] } }` shape. Domain rule
violations (e.g. harvesting an already-ended planting) also return `422` with
a `message`, mapped from a typed exception — see
`bootstrap/app.php` (`withExceptions`).

## Example: recording a harvest

```
POST /api/plantings/42/harvests
{
  "quantity": 6,
  "harvested_at": "2026-08-10",
  "notes": "First real harvest of the season"
}
```

`quantity` and `weight_kg` are mutually exclusive — send exactly one. See
`HarvestQuantity` in `docs/decisions.md`.

## Example: plant-problem scan lifecycle

```
POST /api/plantings/42/plant-problems   (multipart, field: image)
  → 202 { "data": { "id": 7, "status": "pending", "suggestions": [] } }

GET /api/plant-problems/7   (poll every ~1.5s from the frontend)
  → { "data": { "id": 7, "status": "diagnosed", "suggestions": [
        { "type": "pest", "label": "Aphid infestation", "confidence": 0.82 },
        { "type": "disease", "label": "Powdery mildew", "confidence": 0.41 },
        { "type": "nutrient_deficiency", "label": "Nitrogen deficiency", "confidence": 0.2 }
      ], "requires_manual_review": false } }

POST /api/plant-problems/7/confirm
{ "confirmed_type": "pest" }
  → { "data": { "id": 7, "status": "confirmed", "confirmed_type": "pest" } }
```
