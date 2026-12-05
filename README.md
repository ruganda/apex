# Apex — Commercial Order & Production Management System

A Laravel application built for **Apex Custom Furniture & Commercial Interiors Ltd** to replace manual notebooks, paper receipts, WhatsApp messages and scattered spreadsheets with one centralised system for client orders, workshop production, materials, invoicing/payments, management reporting and a client self-service portal.

- **Stack:** Laravel 13 · PHP 8.3+ · Breeze (Blade) authentication · Bootstrap 5.3 · Font Awesome 6 · `spatie/laravel-permission` · dompdf · Laravel Excel (`maatwebsite/excel`) · Vite
- **Database:** MySQL (also runs on SQLite/Postgres — anything Laravel supports)
- **Design system:** "Workshop Ledger" (see `resources/css/apex.css`) — warm paper, ink, one workshop-green accent, hairline rules, a serif for titles/figures and mono for document numbers. All fonts and icons are self-hosted; there are no CDNs.

---

## Table of contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Environment setup](#environment-setup)
- [Database setup & seeding](#database-setup--seeding)
- [Running the project](#running-the-project)
- [Demo accounts](#demo-accounts)
- [Features](#features)
- [Roles and authorization](#roles-and-authorization)
- [Screenshots](#screenshots)
- [Running tests](#running-tests)
- [Project structure](#project-structure)

---

## Requirements

| Tool | Version |
|---|---|
| PHP | 8.3 or newer (CLI, with the usual extensions: `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`) |
| Composer | 2.x |
| Node.js + npm | Node 18+ |
| A database server | MySQL 8+ (recommended), or SQLite/Postgres |

> If you don't already have PHP/Composer, the quickest path on macOS is `/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"` (Windows/Linux equivalents exist at [php.new](https://php.new)).

## Installation

```bash
git clone <repository-url> apex
cd apex

composer install
npm install
```

## Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and set your database connection. For **MySQL**:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apex
DB_USERNAME=root
DB_PASSWORD=
```

Create the database itself (MySQL won't create it for you):

```bash
mysql -u root -e "CREATE DATABASE apex CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

To use **SQLite** instead (zero setup, good for quick local trials):

```env
DB_CONNECTION=sqlite
```

```bash
touch database/database.sqlite
```

Other `.env` values worth checking:

```env
APP_URL=http://localhost:8000
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
MAIL_MAILER=log          # invite/reset emails are written to storage/logs/laravel.log locally
```

## Database setup & seeding

Run migrations and the seeder together — this builds every table (clients, products, materials, orders, invoices, payments, roles/permissions, etc.) and then populates realistic demo data:

```bash
php artisan migrate:fresh --seed
```

This creates:

- **Roles & permissions** — the full permission matrix for all six roles (synced via `spatie/laravel-permission`).
- **13 staff/client user accounts**, one or more per role, listed below.
- **16 client companies**, **~18 materials**, a product catalogue, and roughly **110+ orders** spanning every production stage, with line items, design revisions, invoices and payments.

The seeder uses a fixed random seed, so re-running `migrate:fresh --seed` reproduces the same demo dataset every time (dates are generated relative to "today").

If you only want to re-run migrations without touching data:

```bash
php artisan migrate        # apply new migrations only
php artisan migrate:status # see what's applied
```

## Running the project

Build front-end assets, then start the app:

```bash
npm run build      # production build, or: npm run dev (hot reload while developing)
php artisan serve
```

Visit **http://localhost:8000**.

## Demo accounts

Every seeded account uses the password **`password`**.

| Role | Email | Lands on |
|---|---|---|
| Administrator | `admin@apex.test` | Dashboard |
| Sales manager | `sales@apex.test` | Dashboard (own orders) |
| Designer | `designer@apex.test` | My bench |
| Craftsman | `craftsman@apex.test` | My bench (kanban) |
| Accountant | `accounts@apex.test` | Dashboard → Invoices |
| Client (Kololo Towers Ltd) | `client@apex.test` | Client portal |

Public self-registration is disabled by design (see [Roles and authorization](#roles-and-authorization)) — staff are invited from **People & roles**, and clients from **Clients → Invite to portal**.

## Features

Mapped directly to the brief for Apex Custom Furniture & Commercial Interiors Ltd:

| Requirement from the brief | How it's implemented |
|---|---|
| Admin manages client records | **Clients** directory — create, edit, soft-delete/restore, invite a client to the portal |
| Admin configures product lines/categories | **Product lines** — categories and a product catalogue with bench-hour and material-cost data |
| Admin manages employee profiles (sales managers, designers, craftsmen, accountants) | **People & roles** — invite staff, assign a role, set weekly bench-hour capacity, activate/deactivate |
| Admin allocates production schedules | **Schedule** — a weekly/bi-weekly/4-week bench-load grid per craftsman, with unallocated-job assignment |
| Sales managers create/update/track orders, without exceeding workshop capacity | **Orders** — full CRUD with client typeahead and line items, plus a **live feasibility check** (materials + bench-hour capacity) before the order is saved |
| Designers & craftsmen log in, see only their assigned orders, update production stages | **My bench** — a kanban board (Design & revisions → Design approved → In production → Quality check → Ready for delivery → Delivered) restricted to each user's own jobs, with role-gated stage transitions |
| Designers upload drawings; clients see revision history & approve/request changes | **Drawings** tab on each order; clients approve or request changes from the portal, which is logged against the order |
| Accountants generate invoices and record payments (deposits & balances) | **Invoices & payments** — deposit percentage, part-payments, balances, PDF invoices and payment receipts |
| Management needs a central view of orders, workloads, invoices and revenue trends | **Dashboard** (bookings, open orders, outstanding balances, workshop load, revenue chart, pipeline) and **Reports** (daily sales, production pipeline, unpaid invoices, payments received, craftsman utilisation, monthly revenue — exportable as PDF, Excel and CSV) |
| Clients log into a portal to see order status, invoice history, receipts and drawings | **Client portal** — order timeline, invoice/receipt history, drawing downloads, design approvals, all scoped to the client's own company |

Additional functionality beyond the brief:

- **Materials & inventory** — stock on hand, quantity reserved against open orders, reorder-level flags, manual stock adjustments.
- **Global search** (press `/`) and per-user activity scoping everywhere permissions apply.
- **Live craftsman workload** on the dashboard, polled automatically.
- Segregation of duties: the role that books an order is never, by default, the role that can record a payment against it.

## Roles and authorization

Authorization is enforced in three layers:

1. **Roles → permissions** (`app/Enums/Role.php`, `app/Enums/Permission.php`) — code always checks a *permission* (e.g. `orders.create`, `payments.record`, `production.update-stage`), never a role name directly. `Permission::matrix()` is the single source of truth, synced into `spatie/laravel-permission`'s tables by `RolesAndPermissionsSeeder`, and rendered read-only at **People & roles → Role permissions**.
2. **Route middleware** (`routes/web.php`) — `permission:` guards every area; `staff` keeps client accounts inside `/portal`; `active` immediately signs out a deactivated account.
3. **Policies** (`app/Policies`) for record-level rules:
   - **OrderPolicy** — sales managers see/edit only orders they booked; designers and craftsmen see only orders assigned to them; clients see only their own company's orders; stage moves are restricted to the role responsible for that transition.
   - **InvoicePolicy** — clients can open only their own invoices/receipts; only `payments.record` holders can take money.
   - **UserPolicy** — admins manage people but cannot demote or deactivate themselves.

The six roles: **Administrator, Sales manager, Designer, Craftsman, Accountant, Client.**

## Screenshots

### Public landing page
![Landing page](docs/screenshots/01-landing.png)

### Sign in
![Sign in](docs/screenshots/02-login.png)

### Admin dashboard
Revenue trends, open orders, outstanding balances, workshop load and the production pipeline at a glance.
![Dashboard](docs/screenshots/03-dashboard.png)

### Orders
Create, filter and track client orders by stage, agent and due date.
![Orders index](docs/screenshots/04-orders-index.png)

### Order detail
Full order timeline, items & specification, drawings, materials, bench hours and payment balance.
![Order detail](docs/screenshots/05-order-detail.png)

### Workshop — "My bench" kanban
Designers and craftsmen see only their assigned jobs and move them through production stages.
![Workshop kanban](docs/screenshots/06-workshop-kanban.png)

### Production schedule
Bench-hour allocation per craftsman, with unallocated jobs needing assignment.
![Schedule](docs/screenshots/07-schedule.png)

### Materials & inventory
Stock on hand, reserved quantities, and reorder-level warnings.
![Materials](docs/screenshots/08-materials.png)

### Invoices & payments
Outstanding balances, ageing buckets, and per-invoice payment recording.
![Invoices](docs/screenshots/09-invoices.png)

### Reports
Daily sales, production pipeline, unpaid invoices and more — previewed, then exported as PDF, Excel or CSV.
![Reports](docs/screenshots/10-reports.png)

### People & roles
The full permission matrix, per role, rendered read-only for transparency.
![People & roles](docs/screenshots/11-people-roles.png)

### Clients directory
![Clients](docs/screenshots/12-clients.png)

### Client portal
Clients see their order status, timeline, invoice/receipt history and design drawings.
![Client portal](docs/screenshots/13-portal-home.png)

## Running tests

```bash
php artisan test
```

The suite covers, among other things:

- Role landing pages and deactivated-account sign-out.
- Order visibility per role (sales owner / assigned staff / client / admin).
- Stage-move authorization rules.
- Client isolation in the portal and on invoice PDFs.
- Payments: partial payment, overpayment handling, segregation of duties.
- AJAX endpoints (search, feasibility check, workload), confirming they never leak unauthorized orders.
- Report exports in all three formats (PDF, Excel, CSV).

> The Excel export streams a workbook in memory; if you hit a `memory_limit` error running the full suite locally, run with a higher limit, e.g. `php -d memory_limit=512M artisan test`.

## Project structure

```
app/Enums          Role, Permission (the permission matrix), OrderStage, InvoiceStatus, PaymentMethod
app/Policies        OrderPolicy, InvoicePolicy, UserPolicy
app/Services        OrderService, CapacityPlanner, MaterialPlanner
app/Reports         One class per report; turned into PDF/XLSX/CSV by ReportController
resources/views     layouts/, components/, one folder per module, pdf/ for generated documents
resources/css/apex.css   The design system
resources/js/app.js      All front-end behaviour (Bootstrap only, no JS framework)
database/seeders        RolesAndPermissionsSeeder, DatabaseSeeder (demo data)
docs/screenshots         Screenshots used in this README
```
