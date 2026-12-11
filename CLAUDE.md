# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project state & hard constraints
Selalu ikuti PRD.md dan SPEC.md serta tunggu approval sebelum pindah fase.

`PRD.md` and `SPEC.md` are authoritative. Fase 4 and **Fase 5 (Master Karyawan & Akses
GA-only) are signed off**; the Fase 5 Final Sign-Off was recorded in `PRD.md` on 2026-12-12.
All PRD phases are complete.

- **Phase gate:** Do not begin new product scope (payments, external integrations, etc.) without a
  new explicit instruction from the Project Owner.
- Stack is **Laravel 13.x / PHP 8.3 / MySQL 8.0+**, Blade, Tailwind CSS v3, Alpine.js 3, Vite 5.
  PHP must have `ext-zip` enabled for `.xlsx` report export and employee import
  (`maatwebsite/excel` ^4.0).
- Local app database is MySQL (`DB_CONNECTION=mysql`, database `inventory_bnbr`). Tests run on
  SQLite `:memory:` via `phpunit.xml`; never point tests at the local MySQL database.
- `SESSION_DRIVER` and `CACHE_STORE` remain `file`. Do not switch sessions to `database` unless
  the sessions table is intentionally managed.
- The frontend is intentionally pinned to Vite 5 + Tailwind 3 even though the Laravel 13 skeleton
  defaults to Vite 8 + Tailwind 4. Do not migrate the frontend pipeline as part of unrelated work.
- UI copy, labels, and validation text are in **Bahasa Indonesia**. Keep new UI text consistent.
- Master data, employee directory + Excel/CSV import, item CRUD, lifecycle tracking
  (transactions/transfers/assignments/service), scan logging, real QR/barcode encoders, DomPDF
  label PDFs, the `html5-qrcode` camera scanner, straight-line depreciation, low-stock alerts,
  and report exports (Excel/PDF) are real and persistent. Only Admin GA/IT has a login account;
  employees live in `employees` and never log in. Fase 5 is signed off.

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

- `AuthController` handles session login/logout (`GET/POST /login`, `POST /logout`) and rejects
  inactive accounts (`users.is_active = false`) after successful credential checks.
- `DashboardController`, `ItemController`, `LabelController`, `MaintenanceController`,
  `TransactionController`, and `ScanController` serve the persistent pages from database data.
- `LocationController`, `RoomController`, `CategoryController`, `EmployeeController`, and
  `UserController` provide the master-data CRUD pages. `EmployeeController` handles
  `.xlsx`/`.xls`/`.csv` employee import through `App\Services\EmployeeImportService` and template
  download; `UserController` manages Admin login accounts only.
- `TransactionController` records item transfers (`POST /items/{item}/transfer`) and consumable
  stock movements (`POST /transactions`: IN/OUT/ADJUSTMENT) through
  `App\Services\InventoryTransactionService`. `AssignmentController` records assign/return
  lifecycle events against `employees`. `MaintenanceController` stores service reports and lets
  admin update status.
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
- `App\Services\EmployeeImportService` reads employee files with PhpSpreadsheet directly
  (`IOFactory`, read-only then style fallback), detects the heading row/aliases within the first
  10 rows, upserts by lowercase email, and returns created/updated/failed counts. The controller
  logs unrecoverable read errors via `Log::error`; do not reintroduce `Excel::import` for this
  simple two-column file because it failed on valid Excel-saved workbooks.
- `App\Services\DepreciationService` is the single source of truth for straight-line math
  (monthly, accumulated, book value, elapsed/remaining months, percent). `InventoryData`,
  the dashboard, item detail, and the depreciation report all call it. Never re-implement the
  formula in controllers or Blade.
- Import item lookups by `item_code` use case-insensitive comparison; keep `/items/create` and
  `/items/scan/{item_code}` registered **before** `/items/{item_code}`.

### Database / models

- `app/Models/` contains `Location`, `Room`, `Category`, `User`, `Employee`, `Item` (SoftDeletes),
  `InventoryTransaction`, `AssetAssignment`, `AssetMaintenance`, `ItemCodeSequence`, and `ScanLog`.
- Migrations mirror the PRD schema: `users` carries `department`, `role`, and `is_active`; `employees`
  carries `name` + unique `email` and has no password/role; `items` carries the depreciation
  columns and soft deletes. `asset_assignments.employee_id` references `employees` with
  `restrictOnDelete`; foreign keys otherwise follow the PRD (`cascadeOnDelete` / `nullOnDelete`).
- The Fase 5 migration backfills `employees` from existing `users` and rebuilds
  `asset_assignments` around `employee_id` while preserving rows. Finance/Staff login rows are
  retained with `is_active = false` for audit (`reported_by`, transaction `user_id`).
- `scan_logs` and `item_code_sequences` are support tables, not PRD business tables.
  `scan_logs` stores item/user/time/IP/user-agent for each QR scan.
- Seeders in `database/seeders/` replicate the original Fase 1 dataset. `DatabaseSeeder` calls them
  in dependency order (`UserSeeder` → `EmployeeSeeder` → `ItemSeeder` → assignments). Seeded demo
  password is `demo12345`; only the two Admin accounts are active.
- Lifecycle writes stay transactional: `InventoryTransactionService` uses `DB::transaction` +
  `lockForUpdate()` for transfers and stock movements.

### Data layer & views

- `app/Support/InventoryData.php` is the read-model adapter. It queries Eloquent with eager loading
  and returns the **same plain array shapes** the Fase 1 Blade views consume (`category_code`,
  `room_name`, `book_value`, `is_low_stock`, `scan_url`, etc.). Keep those shapes stable to avoid
  touching the UI. It delegates depreciation to `DepreciationService` and exposes
  `lowStockItems()` / `lowStockCount()` / `mutationReport()` for the alert and report read models.
  It also exposes `employees()`, `employeesWithCounts()`, and `activeUsers()`; assignments return
  `employee_name`/`employee_email` (not `user_name`/`department`).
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

- `RoleMiddleware` (`role:admin`, …) is registered in `bootstrap/app.php`. All operational routes
  (master data, employees, item writes, transfers, assignments/returns, stock transactions,
  maintenance reporting/updates, labels + label PDF, scan, reports + exports) require `admin`.
  Read-only pages (dashboard, item list/detail, transaction history, maintenance history) are
  available to any authenticated account, but only active Admin accounts can log in.
- `User::isActive()` is enforced by `AuthController` after `Auth::attempt`; inactive accounts are
  logged out and receive the message "Akun ini tidak aktif. Hubungi Admin GA/IT." Karyawan are
  stored in `employees` and have no credentials or role.
- Alpine `demo` store only defines the `admin` role; it is UI-only and the server middleware remains
  the security boundary. The topbar bell and sidebar badge still surface the low-stock count and
  link to `/items?type=consumable&low_stock=1`.

### Frontend / Alpine

`resources/js/app.js` defines everything Alpine-related inside `alpine:init`:

- Store `demo`: authenticated Admin role + permission matrix used by
  `x-show="$store.demo.can('...')"`. Only the `admin` role exists in the matrix.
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
  three reports), and `pdf.blade.php` (DomPDF, A4 landscape). Fase 5 adds
  `master/employees.blade.php` (employee directory, import/template, per-row modals) and changes
  `master/users.blade.php` to Admin login accounts only.
- Master-data modals use real forms: create modal + one edit modal per row (unique modal names) +
  per-row delete forms. `<x-modal>` accepts `:auto-open` so a failed update reopens the right modal.
- Tailwind custom colors `navy` and `brand` plus the Plus Jakarta Sans font are declared in
  `tailwind.config.js`; reusable classes (`btn`, `card`, `badge`, `input`, `table-th`,
  `sticker-thermal`, `a4-grid`, print styles) are in `resources/css/app.css`.
- Responsive conventions: desktop table + batch checkbox (`data-item-checkbox`) vs mobile card list;
  touch targets at least 44px; modal/drawer close via Escape and Alpine event dispatch.
- Label printing renders server-side DomPDF output (Thermal 50×30 & A4 grid).

### Tests

`tests/Feature/` covers auth (including inactive-account rejection), role access, master-data
CRUD, employee CRUD + `.xlsx`/`.xls`/`.csv` import + assignment data migration, item CRUD +
code generation, lifecycle tracking (transfers, stock, assignments, service, scan logs), label PDF
generation, report pages + Excel/PDF exports + low-stock alerts, and all pages. `tests/Unit/DepreciationServiceTest.php` covers the straight-line
formula and edge cases.
Tests use `RefreshDatabase` + `DatabaseSeeder` on SQLite `:memory:`. When adding a page,
route, policy, or CRUD action, add coverage there. Feature tests inherit the local `.env`, so
`APP_KEY` must be set and `ext-zip` must be enabled for the xlsx tests.

## Current phase boundaries

Implemented (Fase 5): the separate `employees` directory (name + email, no login), employee CRUD +
`.xlsx`/`.xls`/`.csv` import (PhpSpreadsheet direct, header detection, email upsert) with
downloadable template, assignments pointing to `employee_id`, and Admin-only access (Finance/Staff
accounts retained but `is_active = false`).
Fase 4 remains: `DepreciationService`, low-stock alerts, and the filtered report exports.
Fase 3 remains: atomic transfers + stock transactions, assignments/returns, service tracking,
scan logging, transaction history, real QR/Code128 encoders, DomPDF label PDFs, and the
`html5-qrcode` camera scanner.

Final Sign-Off for Fase 5 was recorded in `PRD.md` on 2026-12-12 (`[x]`). All phases are
complete; do not start new scope without a new explicit instruction from the Project Owner.
