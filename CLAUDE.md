# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project state & hard constraints
Selalu ikuti PRD.md dan SPEC.md serta tunggu approval sebelum pindah fase.

`PRD.md` and `SPEC.md` are authoritative. Fase 1 has been approved; the project is currently in
**Fase 2 (Database & Core CRUD)**.

- **Phase gate:** Do not implement Fase 3 features (transaction/transfer/assignment/service CRUD,
  real QR/barcode encoders, DomPDF, `html5-qrcode`, scan logging) or Fase 4 features
  (`DepreciationService`, stock alerts, Excel/PDF reports) until the Project Owner explicitly
  approves Fase 2 in `PRD.md`.
- Stack is **Laravel 13.x / PHP 8.3 / MySQL 8.0+**, Blade, Tailwind CSS v3, Alpine.js 3, Vite 5.
- Local app database is MySQL (`DB_CONNECTION=mysql`, database `inventory_bnbr`). Tests run on
  SQLite `:memory:` via `phpunit.xml`; never point tests at the local MySQL database.
- `SESSION_DRIVER` and `CACHE_STORE` remain `file`. Do not switch sessions to `database` unless
  the sessions table is intentionally managed.
- The frontend is intentionally pinned to Vite 5 + Tailwind 3 even though the Laravel 13 skeleton
  defaults to Vite 8 + Tailwind 4. Do not migrate the frontend pipeline as part of unrelated work.
- UI copy, labels, and validation text are in **Bahasa Indonesia**. Keep new UI text consistent.
- Master data and item CRUD are real and persistent. Transfer, assignment, service input, label
  PDF, and QR decoding remain prototype-only (Fase 3).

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
- `DashboardController`, `ItemController`, `LabelController`, `MaintenanceController`, and
  `ScanController` serve the existing Fase 1 pages from database data.
- `LocationController`, `RoomController`, `CategoryController`, and `UserController` provide the
  master-data CRUD pages. `ItemController` provides item CRUD.
- All CRUD input is validated through `app/Http/Requests/*Request.php` with Indonesian messages.
- `App\Services\ItemCodeGenerator` generates immutable `{CATEGORY_CODE}-{YEAR}-{SEQUENCE}` codes
  inside `DB::transaction` + `lockForUpdate()`. `item_code_sequences` stores the counter per
  category/year. Call it inside the item-creation transaction (see `ItemController::store`).
- Import item lookups by `item_code` use case-insensitive comparison; keep `/items/create` and
  `/items/scan/{item_code}` registered **before** `/items/{item_code}`.

### Database / models

- `app/Models/` contains `Location`, `Room`, `Category`, `User`, `Item` (SoftDeletes),
  `InventoryTransaction`, `AssetAssignment`, `AssetMaintenance`, and `ItemCodeSequence`.
- Migrations mirror the PRD schema: `users` carries `department` + `role` enum; `items` carries
  the depreciation columns and soft deletes. Foreign keys follow the PRD
  (`cascadeOnDelete` / `nullOnDelete`).
- Seeders in `database/seeders/` replicate the original Fase 1 dataset. `DatabaseSeeder` calls them
  in dependency order. Seeded demo password is `demo12345`.
- `ItemCodeSequence` is generator support, not a PRD business table.

### Data layer & views

- `app/Support/InventoryData.php` is the read-model adapter. It queries Eloquent with eager loading
  and returns the **same plain array shapes** the Fase 1 Blade views consume (`category_code`,
  `room_name`, `book_value`, `is_low_stock`, `scan_url`, etc.). Keep those shapes stable to avoid
  touching the UI.
- `ItemController::index` paginates in the database through `InventoryData::paginateItems()`.
- `app/Support/MockData.php` no longer exists. Do not reintroduce dummy data in controllers.
- `app/Support/helpers.php` is loaded through Composer `autoload.files`. Reuse `rupiah()`,
  `angka()`, `tanggal_id()`, `waktu_id()`, `condition_label()`, `maintenance_status_label()`,
  `transaction_type_label()`, `item_type_label()`, and `depreciation_percent()`.
- Book value math in `InventoryData` is display-only. The official `DepreciationService` is Fase 4.

### Auth & RBAC

- `RoleMiddleware` (`role:admin`, `role:admin,staff`, …) is registered in `bootstrap/app.php`.
  Routes enforce: master data, item create/edit/delete, labels → `admin`; scan page → `admin,staff`;
  read-only pages → all authenticated roles.
- `layouts/app.blade.php` injects `window.__authUser`; the Alpine `demo` store in
  `resources/js/app.js` initializes its role/permission matrix from that server value. The store is
  UI-only; the server middleware is the security boundary. Do not add a client-side role switcher.

### Frontend / Alpine

`resources/js/app.js` defines everything Alpine-related inside `alpine:init`:

- Store `demo`: authenticated role + permission matrix used by `x-show="$store.demo.can('...')"`.
- Store `toast`: global notifications, used by `window.notifyPrototype()` / `window.prototypeSubmit()`
  and by server flash messages (`status` / `error`).
- Components: `itemForm`, `scanPage`, `labelPicker`.

**Important data-passing gotcha:** do not put `@js(...)` inside an HTML attribute. Laravel's `@js`
emits `JSON.parse('...')` with single quotes and breaks `x-data`/`@click` attributes. Use a JSON
script tag immediately before the component:

```blade
<script type="application/json" id="my-data">@json($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
<div x-data="myComponent(JSON.parse(document.getElementById('my-data').textContent))">
```

QR and barcode visuals are deterministic placeholders, not real encoders: Blade components
`x-qr-mark` / `x-barcode-mark` and JS helpers `qrSvg()` / `barcodeSvg()`. Real QR/PDF is Fase 3.

### Views & styling

- Layouts: `layouts/app.blade.php` (desktop sidebar, mobile drawer + bottom nav with central Scan
  CTA) and `layouts/guest.blade.php` (login).
- Shared anonymous components live in `resources/views/components/`; page-specific views follow
  `items/`, `master/`, `labels/`, `scan/`, `maintenances/`. `items/_form.blade.php` is shared by
  create/edit.
- Master-data modals use real forms: create modal + one edit modal per row (unique modal names) +
  per-row delete forms. `<x-modal>` accepts `:auto-open` so a failed update reopens the right modal.
- Tailwind custom colors `navy` and `brand` plus the Plus Jakarta Sans font are declared in
  `tailwind.config.js`; reusable classes (`btn`, `card`, `badge`, `input`, `table-th`,
  `sticker-thermal`, `a4-grid`, print styles) are in `resources/css/app.css`.
- Responsive conventions: desktop table + batch checkbox (`data-item-checkbox`) vs mobile card list;
  touch targets at least 44px; modal/drawer close via Escape and Alpine event dispatch.
- Label printing is browser preview only until Fase 3.

### Tests

`tests/Feature/` covers auth, role access, master-data CRUD, item CRUD + code generation, and all
pages. Tests use `RefreshDatabase` + `DatabaseSeeder` on SQLite `:memory:`. When adding a page,
route, policy, or CRUD action, add coverage there. Feature tests inherit the local `.env`, so
`APP_KEY` must be set.

## Current phase boundaries

Implemented (Fase 2): MySQL migrations, Eloquent models, seeders, session auth, role middleware,
master-data CRUD, item CRUD, `ItemCodeGenerator`, database-backed dashboard/list/detail/label/scan reads.

Still deferred: transactions/transfers/assignments/service CRUD, scan logging, real QR/barcode,
DomPDF, Excel export, `html5-qrcode`, and `DepreciationService`. Do not present these as implemented.

Stop after Fase 2 work and wait for explicit owner approval before Fase 3.
