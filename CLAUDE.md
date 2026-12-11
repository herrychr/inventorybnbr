# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project state & hard constraints
Selalu ikuti PRD.md dan SPEC.md serta tunggu approval sebelum pindah fase.

`PRD.md` and `SPEC.md` are authoritative. Fase 4 is implemented and the **Final Sign-Off was
recorded by the Project Owner in `PRD.md` on 2026-12-11**. All four PRD phases are closed.

- **Phase gate:** Do not begin new product scope (Phase 5, payments, external integrations, etc.)
  without a new explicit instruction from the Project Owner.
- Stack is **Laravel 13.x / PHP 8.3 / MySQL 8.0+**, Blade, Tailwind CSS v3, Alpine.js 3, Vite 5.
  PHP must have `ext-zip` enabled for the `.xlsx` report export (`maatwebsite/excel` ^4.0).
- Local app database is MySQL (`DB_CONNECTION=mysql`, database `inventory_bnbr`). Tests run on
  SQLite `:memory:` via `phpunit.xml`; never point tests at the local MySQL database.
- `SESSION_DRIVER` and `CACHE_STORE` remain `file`. Do not switch sessions to `database` unless
  the sessions table is intentionally managed.
- The frontend is intentionally pinned to Vite 5 + Tailwind 3 even though the Laravel 13 skeleton
  defaults to Vite 8 + Tailwind 4. Do not migrate the frontend pipeline as part of unrelated work.
- UI copy, labels, and validation text are in **Bahasa Indonesia**. Keep new UI text consistent.
- Master data, item CRUD, lifecycle tracking (transactions/transfers/assignments/service), scan
  logging, real QR/barcode encoders, DomPDF label PDFs, the `html5-qrcode` camera scanner,
  straight-line depreciation, low-stock alerts, and report exports (Excel/PDF) are real and
  persistent. There is no Phase 5 scope; the project awaits final sign-off.

## Commands

### Setup (PowerShell on Windows)

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
npm run build
```

Create the MySQL database, set the `DB_*` values in `.env`, then:

```powershell
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

`@vite` requires `public/build/manifest.json`; run `npm run build` if it is missing. For hot
reload, run `npm run dev` in a second terminal alongside `php artisan serve`.

For a clean local demo database:

```powershell
php artisan migrate:fresh --seed
```

### Verify

```powershell
php artisan test
php artisan test --filter=PrototypePagesTest
php artisan test --filter=LifecycleTrackingTest
php artisan test --filter=LabelPrintTest
php vendor/bin/pint
php vendor/bin/pint --test
php artisan route:list --except-vendor
php artisan about --only=environment
php artisan optimize:clear
```

Use `php -l <file>` for a quick PHP syntax check. After changing config/routes/env, run
`php artisan optimize:clear`; after `php artisan view:cache`, run `php artisan view:clear`
before editing views.

## Architecture

### Request flow

`routes/web.php` → controllers in `app/Http/Controllers/` → Blade views.

- `AuthController` handles session login/logout (`GET/POST /login`, `POST /logout`).
- `DashboardController`, `ItemController`, `LabelController`, `MaintenanceController`,
  `TransactionController`, and `ScanController` serve the persistent pages from database data.
- `LocationController`, `RoomController`, `CategoryController`, and `UserController` provide the
  master-data CRUD pages. `ItemController` provides item CRUD.
- `TransactionController` records item transfers (`POST /items/{item}/transfer`) and consumable
  stock movements (`POST /transactions`: IN/OUT/ADJUSTMENT) through
  `App\Services\InventoryTransactionService`. `AssignmentController` records assign/return
  lifecycle events. `MaintenanceController` stores staff reports and lets admin update status.
- `LabelController::print` renders real QR/Code128 PNGs through `App\Support\LabelCode` and returns
  a DomPDF PDF (thermal 50×30mm or A4 3×8 grid).
- `ReportController` (`/reports`, `/reports/{assets|mutations|depreciation}`) builds datasets
  through `App\Support\ReportData` and downloads them via `App\Exports\ReportExport` (`.xlsx`,
  `maatwebsite/excel`) or `resources/views/reports/pdf.blade.php` (DomPDF A4 landscape).
- All CRUD input is validated through `app/Http/Requests/*Request.php` with Indonesian messages.
- `ItemController::scan` writes a `ScanLog` row before redirecting to the item detail page.
- `App\Services\ItemCodeGenerator` generates immutable `{CATEGORY_CODE}-{YEAR}-{SEQUENCE}` codes
  inside `DB::transaction` + `lockForUpdate()`. `item_code_sequences` stores the counter per
  category/year. Call it inside the item-creation transaction (see `ItemController::store`).
- `App\Services\DepreciationService` is the single source of truth for straight-line math
  (monthly, accumulated, book value, elapsed/remaining months, percent). `InventoryData`,
  the dashboard, item detail, and the depreciation report all call it. Never re-implement the
  formula in controllers or Blade.
- Import item lookups by `item_code` use case-insensitive comparison; keep `/items/create` and
  `/items/scan/{item_code}` registered **before** `/items/{item_code}`.

### Database / models

- `app/Models/` contains `Location`, `Room`, `Category`, `User`, `Item` (SoftDeletes),
  `InventoryTransaction`, `AssetAssignment`, `AssetMaintenance`, `ItemCodeSequence`, and `ScanLog`.
- Migrations mirror the PRD schema: `users` carries `department` + `role` enum; `items` carries
  the depreciation columns and soft deletes. Foreign keys follow the PRD
  (`cascadeOnDelete` / `nullOnDelete`).
- `scan_logs` and `item_code_sequences` are support tables, not PRD business tables.
  `scan_logs` stores item/user/time/IP/user-agent for each QR scan.
- Seeders in `database/seeders/` replicate the original Fase 1 dataset. `DatabaseSeeder` calls them
  in dependency order. Seeded demo password is `demo12345`.
- Lifecycle writes stay transactional: `InventoryTransactionService` uses `DB::transaction` +
  `lockForUpdate()` for transfers and stock movements.

### Data layer & views

- `app/Support/InventoryData.php` is the read-model adapter. It queries Eloquent with eager loading
  and returns the **same plain array shapes** the Fase 1 Blade views consume (`category_code`,
  `room_name`, `book_value`, `is_low_stock`, `scan_url`, etc.). Keep those shapes stable to avoid
  touching the UI. It delegates depreciation to `DepreciationService` and exposes
  `lowStockItems()` / `lowStockCount()` / `mutationReport()` for the Fase 4 alerts and reports.
- `app/Support/ReportData.php` is the report read-model. Each dataset exposes `key`, `title`,
  `filename`, `period_label`, `filter_summary`, `columns` (`label/key/format/align/width`),
  `rows`, `totals_row`, `summary`, and `export_rows`; both the HTML table and the exporters
  consume that one shape. Add a new report by adding a builder + route, not a new Blade/export
  class. `app/Exports/ReportExport.php` is the only worksheet exporter.
- `ItemController::index` paginates in the database through `InventoryData::paginateItems()`.
  `TransactionController::index` uses `InventoryData::paginateTransactions()`; the scan page uses
  `InventoryData::recentScans()`.
- `app/Support/MockData.php` no longer exists. Do not reintroduce dummy data in controllers.
- `app/Support/LabelCode.php` is the only QR/barcode encoder. It emits PNG data URIs via
  `bacon/bacon-qr-code` and `picqer/php-barcode-generator`; UI components and the label PDF reuse
  it. Do not add client-side fake QR/barcode renderers.
- `app/Support/helpers.php` is loaded through Composer `autoload.files`. Reuse `rupiah()`,
  `angka()`, `tanggal_id()`, `waktu_id()`, `condition_label()`, `maintenance_status_label()`,
  `transaction_type_label()`, `item_type_label()`, and `depreciation_percent()`.
- Book value math now comes from `DepreciationService`; views only format the returned numbers.
  `depreciation_percent()` in `app/Support/helpers.php` remains a display helper for Fase 1
  array shapes.

### Auth & RBAC

- `RoleMiddleware` (`role:admin`, `role:admin,staff`, …) is registered in `bootstrap/app.php`.
  Routes enforce: master data, item create/edit/delete, transfers, assignments/returns, stock
  transactions, maintenance updates, labels + label PDF → `admin`; maintenance reporting →
  `admin,staff`; scan page → `admin,staff`; reports and their Excel/PDF exports →
  `admin,finance`; read-only pages (including transaction history) → all authenticated roles.
- `layouts/app.blade.php` injects `window.__authUser`; the Alpine `demo` store in
  `resources/js/app.js` initializes its role/permission matrix from that server value. The store is
  UI-only; the server middleware is the security boundary. Do not add a client-side role switcher.
  The `reports` permission is granted to `admin` and `finance` only; the topbar bell and sidebar
  badge surface the low-stock count and link to `/items?type=consumable&low_stock=1`.

### Frontend / Alpine

`resources/js/app.js` defines everything Alpine-related inside `alpine:init`:

- Store `demo`: authenticated role + permission matrix used by `x-show="$store.demo.can('...')"`.
- Store `toast`: global notifications, used by inline Alpine calls and server flash messages
  (`status` / `error`).
- Components: `itemForm`, `scanPage`, `labelPicker`.

`scanPage` uses `html5-qrcode` to decode camera QR payloads, resolves the `/items/scan/{code}`
path, and navigates through the server so the scan is logged. `labelPicker` submits a real POST
form to `/labels/print` (item ids, code type, paper size, name/room toggles).

**Important data-passing gotcha:** do not put `@js(...)` inside an HTML attribute. Laravel's `@js`
emits `JSON.parse('...')` with single quotes and breaks `x-data`/`@click` attributes. Use a JSON
script tag immediately before the component:

```blade
<script type="application/json" id="my-data">@json($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
<div x-data="myComponent(JSON.parse(document.getElementById('my-data').textContent))">
```

QR and barcode visuals are real PNG data URIs generated server-side by `App\Support\LabelCode`
(Bacon QR + Picqer Code128). Blade components `x-qr-mark` / `x-barcode-mark` and the label PDF
reuse that helper.

### Views & styling

- Layouts: `layouts/app.blade.php` (desktop sidebar, mobile drawer + bottom nav with central Scan
  CTA) and `layouts/guest.blade.php` (login).
- Shared anonymous components live in `resources/views/components/`; page-specific views follow
  `items/`, `master/`, `labels/` (including `labels/pdf.blade.php`), `scan/`, `maintenances/`, and
  `transactions/`. `items/_form.blade.php` is shared by create/edit. Fase 4 pages live in
  `reports/`: `index.blade.php` (summary hub), `show.blade.php` (one generic filtered table for all
  three reports), and `pdf.blade.php` (DomPDF, A4 landscape).
- Master-data modals use real forms: create modal + one edit modal per row (unique modal names) +
  per-row delete forms. `<x-modal>` accepts `:auto-open` so a failed update reopens the right modal.
- Tailwind custom colors `navy` and `brand` plus the Plus Jakarta Sans font are declared in
  `tailwind.config.js`; reusable classes (`btn`, `card`, `badge`, `input`, `table-th`,
  `sticker-thermal`, `a4-grid`, print styles) are in `resources/css/app.css`.
- Responsive conventions: desktop table + batch checkbox (`data-item-checkbox`) vs mobile card list;
  touch targets at least 44px; modal/drawer close via Escape and Alpine event dispatch.
- Label printing renders server-side DomPDF output (Thermal 50×30 & A4 grid).

### Tests

`tests/Feature/` covers auth, role access, master-data CRUD, item CRUD + code generation,
lifecycle tracking (transfers, stock, assignments, service, scan logs), label PDF generation,
report pages + Excel/PDF exports + low-stock alerts, and all pages.
`tests/Unit/DepreciationServiceTest.php` covers the straight-line formula and edge cases.
Tests use `RefreshDatabase` + `DatabaseSeeder` on SQLite `:memory:`. When adding a page,
route, policy, or CRUD action, add coverage there. Feature tests inherit the local `.env`, so
`APP_KEY` must be set and `ext-zip` must be enabled for the xlsx tests.

## Current phase boundaries

Implemented (Fase 4): `DepreciationService` as the single straight-line calculator, low-stock
alerts (dashboard banner, topbar bell, navigation badge, `low_stock` item filter), and the
`ReportController` reports (assets, room mutations, depreciation) with filtered `.xlsx` and PDF
exports. Fase 3 features remain: atomic transfers + stock transactions, assignments/returns,
maintenance reporting/updates, server-side scan logging, transaction history, real QR/Code128
encoders, DomPDF label PDFs, and the `html5-qrcode` camera scanner.

Final Sign-Off `[x]` was recorded in `PRD.md` on 2026-12-11. All four phases are complete; do not
start new scope without a new explicit instruction from the Project Owner.
