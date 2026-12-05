# Apex — Order & Production Management

A Laravel monolith for **Apex Custom Furniture & Commercial Interiors Ltd**. It covers clients, orders, workshop production, materials, invoicing and payments, reports, and a client portal.

- **Stack:** Laravel 13 · PHP 8.3 · Breeze (Blade) authentication · Bootstrap 5.3 · Font Awesome 6 · spatie/laravel-permission · dompdf · Laravel Excel · Vite
- **Design system:** "Workshop Ledger" (see `resources/css/apex.css`): warm paper, ink, one workshop-green accent, hairline rules, a serif for titles and figures, and mono for document numbers. All fonts and icons are self-hosted from npm. There are no CDNs.

## Getting started

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite          # or point .env at MySQL/Postgres
php artisan migrate:fresh --seed        # roles, demo staff, clients, ~110 orders, invoices
npm run build                           # or: npm run dev
php artisan serve
```

Open http://localhost:8000. All demo accounts use the password **`password`**.

| Role | Email | Lands on |
|---|---|---|
| Administrator | `admin@apex.test` | Dashboard |
| Sales manager | `sales@apex.test` | Dashboard (own orders) |
| Designer | `designer@apex.test` | My bench |
| Craftsman | `craftsman@apex.test` | My bench (kanban) |
| Accountant | `accounts@apex.test` | Dashboard → Invoices |
| Client (Kololo Towers) | `client@apex.test` | Client portal |

The demo data is fictional and generated relative to today. Re-running the seeder reproduces it, because the seeder uses a fixed random seed.

## Roles and authorization

Authorization has three layers:

1. **Roles → permissions** (`app/Enums/Role.php`, `app/Enums/Permission.php`).
   - Permissions are capabilities such as `orders.create`, `payments.record` and `production.update-stage`.
   - `Permission::matrix()` is the single source of truth. `RolesAndPermissionsSeeder` syncs it into spatie's tables, and **People & roles → Roles** renders it read-only.
   - Code always checks *permissions*, never role names. A new role is therefore one line in the matrix.
2. **Route middleware** (`routes/web.php`).
   - `permission:` guards each area.
   - `staff` keeps client users inside `/portal`.
   - `active` signs out deactivated accounts immediately.
   - Inactive users also can't log in.
3. **Policies** for record-level rules (`app/Policies`):
   - **OrderPolicy:**
     - Sales managers see and edit only orders they own.
     - Designers and craftsmen see only orders assigned to them.
     - Clients see only their company's orders.
     - `moveStage` enforces *who may move which stage*:
       - The designer can move Design to Design approved.
       - The craftsman can move Approved → Production → Quality check → Ready, or send a job back from QC.
       - The sales owner can move Ready to Delivered.
       - The admin can move to any stage.
     - The kanban gets its allowed drop targets from the same policy.
   - **InvoicePolicy:** clients can open only their own invoices and receipts. Only roles with `payments.record` can take money.
   - **UserPolicy:** admins manage people but can't demote or deactivate themselves.
   - `Order::scopeVisibleTo()` mirrors the policy, so lists, search, exports and reports never show rows that the user couldn't open.

**Segregation of duties.**
- The administrator has every permission except `payments.record`. Accountants hold that permission, so the person who sets up the books is never the person who receives money.
- Capacity overrides on over-booked orders are allowed only with `orders.override-capacity`, and every override is logged on the order.

**Breeze changes.**
- Public registration is removed. People are invited from **People & roles**, and clients from **Clients → Invite to portal**. Both receive a set-password link.
- Self-service account deletion is removed. Accounts are deactivated by an admin instead, which keeps the audit trail.
- After login, each role is sent to its own home page.

## Features

| Area | Where |
|---|---|
| Orders: create/edit with line items, client typeahead, **live materials & capacity check** | `OrderController`, `Ajax/FeasibilityController`, `Services/CapacityPlanner`, `Services/MaterialPlanner` |
| Workshop kanban with drag-and-drop stage moves (PATCH JSON), hours logging, drawings | `WorkshopController`, `OrderActionController` |
| Schedule: 3-week bench-capacity grid and allocation | `ScheduleController` |
| Materials: stock, reservations per order, low-stock flags; reserved on booking, consumed on delivery | `MaterialController`, `MaterialPlanner` |
| Invoices & payments: deposits, part-payments, balances, receipts, PDF | `InvoiceController`, `PaymentController` |
| Reports: daily sales, production pipeline, unpaid invoices (plus payments, utilisation, monthly revenue) in **PDF, Excel and CSV** | `app/Reports/*`, `ReportController`, `Exports/ReportExport` |
| Client portal: order status, design approvals, invoice/receipt history, drawing downloads | `Portal/PortalController` |
| Search, filters, pagination on every list; instant global search (`/` to focus) | `Ajax/SearchController` |
| Live craftsman workload on the dashboard (polled every 30 s) | `Ajax/WorkloadController` |

### AJAX endpoints (session auth and CSRF, throttled at 120/min)

- `GET  /ajax/search?q=`: grouped results. These are filtered by the same policies as the pages.
- `GET  /ajax/clients?q=`: client typeahead for the order form.
- `GET  /ajax/workload`: craftsman hours this week against capacity.
- `POST /ajax/feasibility`: `{items[], due_date, order?}` → material shortfalls, bench-hour utilisation before the date, a verdict, and the earliest safe date.
- `PATCH /orders/{number}/stage`: JSON when called from the kanban. Disallowed moves return 403 and the card snaps back.

### Capacity model

- Each craftsman offers `weekly_capacity_hours / 5` per weekday.
- Each open order's remaining bench hours (estimated minus logged) are spread across its production window.
- A new order is feasible if `booked + needed ≤ 85%` of plannable hours before its due date.
- `config/apex.php` holds `planning_limit`, the VAT rate, currency and company details.

## Tests

```bash
php artisan test
```

- The Breeze auth tests are kept, adapted to invite-only accounts.
- `tests/Feature/AccessControlTest.php` covers:
  - Role landing pages.
  - Deactivated accounts.
  - Every staff page rendering.
  - Order visibility per role.
  - Stage-move rules.
  - Client isolation in the portal and on invoice PDFs.
  - Payments: partial, overpayment, and segregation of duties.
  - The AJAX endpoints, including that search doesn't leak orders.
  - Report exports in all three formats.

## Layout

```
app/Enums          Role, Permission (matrix), OrderStage, InvoiceStatus, PaymentMethod
app/Policies       OrderPolicy, InvoicePolicy, UserPolicy
app/Services       OrderService, CapacityPlanner, MaterialPlanner
app/Reports        one class per report; ReportExport turns any of them into XLSX/CSV
resources/views    layouts/, components/, one folder per area, pdf/ for documents
resources/css/apex.css   the design system
resources/js/app.js      all front-end behaviour (no framework beyond Bootstrap)
```
