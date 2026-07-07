# Parking Lot Management API

Laravel 10 API for multi-tenant parking lot management. Each parking lot is provisioned with a fixed default layout and supports parking, unparking, and availability queries.

## Setup

From the repository root:

```bash
docker-compose up -d
docker-compose exec my-app composer install -o
docker-compose exec my-app php artisan migrate
docker-compose exec my-app php artisan db:seed   # optional: seeds "Downtown Garage"
```

API base URL: `http://localhost:8081/api`

Run tests:

```bash
docker-compose exec my-app php artisan test
```

Tests use SQLite in-memory (`phpunit.xml`) for isolation.

## Architecture

```
HTTP (Controllers, Requests, Resources)
    ↓
Application (Actions, Queries, Services)
    ↓
Domain (Enums, DTOs, Exceptions)
    ↓
Persistence (Eloquent Models, Migrations)
```

| Layer | Responsibility |
|-------|----------------|
| Controllers | HTTP delegation, status codes |
| Form Requests | Input validation |
| Actions / Queries | Business logic, transactions |
| Services | Reusable algorithms (consecutive spot finder) |
| Resources | Stable JSON response shapes |

### Multitenancy

Each `parking_lots` row is a tenant. All spots and sessions are scoped by `parking_lot_id`.

- Provision lots via `POST /api/parking-lots`
- Tenant-scoped routes use `{parkingLot}` route model binding
- Optional `X-Parking-Lot-Id` header supported by `ResolveParkingLot` middleware for clients that prefer header-based scoping

## API Endpoints

| Method | Path | Description |
|--------|------|-------------|
| `POST` | `/api/parking-lots` | Provision a lot with default layout |
| `GET` | `/api/parking-lots` | List all lots |
| `GET` | `/api/parking-lots/{id}` | Lot details and capacity |
| `POST` | `/api/parking-lots/{id}/park` | Park a vehicle |
| `POST` | `/api/parking-lots/{id}/unpark` | Unpark by licence plate |
| `GET` | `/api/parking-lots/{id}/availability` | Current lot availability |

### Park a vehicle

```bash
curl -X POST http://localhost:8081/api/parking-lots/1/park \
  -H "Content-Type: application/json" \
  -d '{"licence_plate": "ABC-1234", "type": "van"}'
```

Response `201`:

```json
{
  "data": {
    "session_id": 1,
    "licence_plate": "ABC-1234",
    "vehicle_type": "van",
    "spots": ["C1", "C2", "C3"],
    "section": "CarRowA",
    "parked_at": "2026-07-06T22:00:00+00:00"
  }
}
```

### Unpark a vehicle

```bash
curl -X POST http://localhost:8081/api/parking-lots/1/unpark \
  -H "Content-Type: application/json" \
  -d '{"licence_plate": "ABC-1234"}'
```

### Availability

```bash
curl http://localhost:8081/api/parking-lots/1/availability
```

Returns capacity, available spots by spot type, available slots by vehicle type (including van window count), and occupied counts.

### Error responses

```json
{
  "message": "No consecutive car spots available for van.",
  "error_code": "NO_AVAILABLE_SPOT"
}
```

| Error code | HTTP | When |
|------------|------|------|
| `NO_AVAILABLE_SPOT` | 409 | No eligible spot(s) |
| `VEHICLE_ALREADY_PARKED` | 409 | Plate already has active session |
| `VEHICLE_NOT_PARKED` | 404 | Unpark with no active session |

## Parking rules

| Vehicle | Motorcycle spot | Car spot |
|---------|-----------------|----------|
| Motorcycle | 1 spot (preferred) | 1 spot (fallback) |
| Car | not allowed | 1 spot |
| Van | not allowed | 3 consecutive spots in same section |

## Default lot layout

Each provisioned lot is seeded with:

| Section | Spots | Purpose |
|---------|-------|---------|
| `MotorcycleBay` | M1, M2 | Motorcycle-only spots |
| `CarRowA` | C1–C10 (positions 1–10) | Cars and vans (consecutive) |
| `CarRowB` | C11, C13, C15, C17, C19 (positions 1,3,5,7,9) | Fragmented row for van rejection tests |

Total: 2 motorcycle + 15 car = 17 spots.

## Assumptions

- **No authentication** — the camera system calls the API directly; Sanctum is present but unused.
- **Licence plate uniqueness** — a plate may only have one active session per lot (enforced by partial unique index on PostgreSQL/SQLite).
- **British spelling** — API uses `licence_plate` as provided by the challenge brief.
- **Fixed layout** — all provisioned lots share the same template; dynamic configuration is out of scope.
- **Unpark returns 404** — if no active session exists for the plate (not idempotent).
- **Consecutiveness** — defined by integer `position` within a section, not physical distance.

## Tradeoffs

- **Actions over full DDD** — single-purpose action classes keep logic testable without ceremony.
- **Eloquent over repositories** — sufficient for this scope; relationships express occupancy cleanly.
- **Pivot table occupancy** — spots link to sessions via `parking_session_spots`; availability is derived from active sessions.
- **Integer positions over PostGIS** — consecutive spot logic uses ordered positions within sections; PostGIS is available in the Docker image but not needed here.
- **Van availability as window count** — reports how many valid 3-spot windows exist, not a list of each window.

## Gaps / future work

- Authentication and per-tenant API keys
- Dynamic lot configuration (admin UI or config upload)
- Event sourcing / audit log for park/unpark
- Optimistic or pessimistic locking under high concurrency (basic `lockForUpdate` is in place)
- Rate limiting (middleware stub exists but is disabled)
- Idempotent unpark option

## Testing

PHPUnit feature tests cover all five challenge scenarios:

1. Motorcycle falls back to car spot when motorcycle bays are full
2. Car rejected when only motorcycle spots remain
3. Van claims three consecutive car spots atomically
4. Van rejected when car spots are fragmented
5. Van unpark frees all three spots

Unit tests cover `ConsecutiveSpotFinder` algorithm logic.
