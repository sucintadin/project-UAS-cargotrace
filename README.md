# CargoTrace — Space Visibility Global Shipment Tracking Platform

CargoTrace is an engineering-focused **Global Shipment Visibility & Tracking Platform** built with **Laravel, Blade, Tailwind CSS, Leaflet.js, Chart.js, and Laravel Sanctum**. Designed for Web Programming 2 (UAS Final Project), it solves fragmented shipment monitoring, delayed exception detection, and lack of centralized operational visibility.

---

## Key Features

- **Cosmic Command Center (`Radar Rute Orbit`)**: Real-time database KPIs (`Sea`, `Road`, `Total`, `In Transit`, `Delivered`, `Delayed`, `Open Exceptions`) paired with an interactive **3D Cosmic Globe** and toggleable **HD Satellite Map**.
- **Global Fleet Tracking (`Pelacakan Satelit HD`)**: Interactive **Leaflet.js** multi-layer radar (Google Satellite Hybrid, Google Streets, Esri Aerial, OpenStreetMap) with clickable vessel/convoy focus-and-zoom cards.
- **Shipment Lifecycle & Validation**: Enforces strict state machine transitions (`CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED` / `CANCELLED`) inside `ShipmentService` and `TrackingService` so terminal statuses cannot be illegally reverted.
- **Historical Tracking Timeline**: Appends immutable `tracking_events` chronologically and validates timestamp ordering without overwriting prior history.
- **Deterministic ETA & Delay Rules (`EtaService`)**: Compares `expected_arrival_at` vs `estimated_arrival_at` / `actual_arrival_at` against a configurable group SLA threshold (default `12h`), classifying severity into `LOW` (0–6h), `MEDIUM` (>6–24h), and `HIGH` (>24h) with human-readable audit reasons.
- **Exception Management (`Peringatan Anomali`)**: Tracks `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, and `DOCUMENTATION_ISSUE` across `OPEN -> INVESTIGATING -> RESOLVED`.
- **Performance Analytics (`Laporan Kinerja`)**: Date-window filtered KPIs and Chart.js visualizations (Carrier On-Time Performance & Incident Category Distribution).
- **External API Intelligence**:
  - **Open-Meteo Weather API**: Live maritime port weather (`Kondisi Maritim`) with timeout & fallback cache handling.
  - **OpenStreetMap Nominatim API**: Automated coordinate lookup (`Pelabuhan & Hub`) via Laravel HTTP Client.
  - **Frankfurter FX API**: Freight currency conversion (`Valuta & Devisa`) with offline fallback rates.
- **Role-Based Access Control (RBAC)**: Server-side Policies & Role Middleware across `ADMIN`, `OPERATOR`, and `CUSTOMER`, plus `audit_logs` and in-app `notifications`.
- **Public Tracking Portal (`/portal`)**: Unauthenticated shipment lookup exposing safe route, status, and timeline details without leaking customer PII.

---

## Architecture Overview

```mermaid
flowchart LR
    Browser["Browser / API Client"] --> Routes["Web & API Routes + Sanctum + Role Middleware"]
    Routes --> Controllers["Thin Controllers + FormRequests + Policies"]
    Controllers --> Services["Service Layer: ShipmentService, TrackingService, EtaService, ExceptionService, ExternalIntelligenceService"]
    Services --> Models["Eloquent ORM (MySQL 8+ / SQLite)"]
    Services --> External["External APIs (Open-Meteo, Nominatim, Frankfurter)"]
```

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ shipments : "owns (customer_id)"
    carriers ||--o{ shipments : "transports"
    locations ||--o{ shipments : "origin / destination"
    shipments ||--o{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "records"
    shipments ||--o{ shipment_exceptions : "experiences"
    tracking_events ||--o| shipment_exceptions : "links"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "performs"
```

### Data Dictionary Summary

| Table | Purpose | Key Constraints & Indexes |
|---|---|---|
| `users` | Accounts with `role` (`admin`, `operator`, `customer`) | `email` unique, `role` indexed |
| `carriers` | Logistics partners (`FastShip`, `CargoPro`, `Logistics Partners`) | `code` unique, `transport_mode` indexed |
| `locations` | Monitored seaports & inland hubs with lat/lng | `code` unique, `(country, city)` indexed |
| `shipments` | Core consignments, ETA, delay metrics, soft deletes | `shipment_number` unique, FKs to `users`, `carriers`, `locations` |
| `shipment_items` | Line-item cargo manifest details (`sku`, `hs_code`, weight/volume) | FK `shipment_id` cascade delete |
| `tracking_events` | Immutable chronological travel checkpoints | `(shipment_id, occurred_at)` indexed |
| `shipment_exceptions` | Operational incidents & resolution timestamps | `(shipment_id, status)` indexed |
| `notifications` | In-app alerts for customers and staff | `(user_id, read_at)` indexed |
| `audit_logs` | Immutable security & state-change trail | `(entity_type, entity_id)` indexed |
| `system_settings` | Configurable SLA parameters (`delay_threshold_hours`) | `key` unique |

---

## Local Setup & Installation

### Prerequisites
- PHP `8.3+` (tested on PHP `8.5`)
- Composer `2.x`
- Node.js `18+` & npm
- MySQL `8.0+` (or SQLite for rapid local evaluation)

### Step-by-Step Setup

```bash
# 1. Install PHP & frontend dependencies
composer install
npm install
npm run build

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Configure MySQL 8+ (or SQLite) in .env, then run migrations & seeders
php artisan migrate --seed

# 4. Start the local server
php artisan serve
```

---

## Demo Accounts (Seeded Dataset: 122 Shipments)

All seeded accounts share the password: **`password123`**

| Role | Name | Email | Capabilities |
|---|---|---|---|
| **Admin** | Sarah Johnson | `admin@cargotrace.io` | Full access: users, carriers, hubs, SLA threshold config, audit logs, shipments |
| **Operator** | Marcus Vance | `operator@cargotrace.io` | Create/update shipments, append tracking events, manage exceptions |
| **Customer** | Elena Rostova | `customer@cargotrace.io` | View own shipments, route maps, ETA explanation, timeline & notifications |

---

## REST API & Postman Collection

Import [`docs/CargoTrace.postman_collection.json`](docs/CargoTrace.postman_collection.json) into Postman.

Core endpoints:
- `POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/user`
- `GET/POST /api/shipments`, `GET/PUT/PATCH/DELETE /api/shipments/{id}`
- `GET/POST /api/shipments/{id}/tracking`
- `GET/POST /api/shipments/{id}/exceptions`, `GET /api/exceptions`, `PATCH /api/exceptions/{id}`
- `GET/POST/PUT/DELETE /api/carriers`, `GET/POST/PUT/DELETE /api/locations`
- `GET /api/intelligence/geocode?q=...`, `GET /api/intelligence/weather`, `GET /api/public/track/{shipmentNumber}`

---

## Running Automated Tests

```bash
php artisan test
```

Tests verify authentication (`200/201/401`), customer authorization boundaries (`403`), shipment CRUD validation (`422`), strict lifecycle state transitions, chronological tracking validation, deterministic `EtaService` delay rules, exception resolution workflows, external API error handling via `Http::fake()`, and cosmic UI route rendering.

---

## Attribution & Known Limitations

- **Mapping & Tiles**: Powered by [Leaflet.js](https://leafletjs.com/), [OpenStreetMap](https://www.openstreetmap.org/copyright), Esri World Imagery, and Google Map tiles.
- **Charts**: Powered by [Chart.js](https://www.chartjs.org/).
- **External Feeds**: Weather via Open-Meteo, geocoding via OpenStreetMap Nominatim, FX via Frankfurter.
- **Known Limitations**: Simulated telemetry coordinates interpolate along great-circle/route paths rather than reading physical AIS/GPS hardware transponders; external API calls degrade gracefully to deterministic cached telemetry when offline.
