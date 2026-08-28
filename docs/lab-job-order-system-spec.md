# Lab Job Order System — Technical Specification

## 1. Overview

Customers submit a job order through a public web form, listing their contact
info and the tests they want performed, before bringing physical samples to
the lab. Staff (testers and administrators) then review the submission,
receive the physical samples, run the tests, and release results.

Two staff roles:
- **Tester** — receives samples, runs tests, records results, hands
  samples back to customers.
- **Administrator** — everything a tester can do, plus: accepts/rejects
  incoming job orders, releases results to customers, and manages the test
  catalog and staff accounts.

---

## 2. Database Schema

### `job_orders`
One row per customer submission.

| Column | Type | Notes |
|---|---|---|
| `id` | bigint, PK | |
| `name` | string | |
| `email` | string | |
| `contact_number` | string | |
| `affiliation` | string | nullable |
| `address` | string | nullable |
| `status` | string/enum | `submitted`, `accepted`, `rejected`, `retrieved` |
| `reason` | string, nullable | populated when `status = rejected` |
| `submitted_at` | timestamp | |
| `retrieved_at` | timestamp, nullable | set when samples are picked up |

### `job_order_items`
One row per test parameter requested — tied to one physical sample via
`lab_reference_number`.

| Column | Type | Notes |
|---|---|---|
| `id` | bigint, PK | |
| `job_order_id` | bigint, FK → job_orders | |
| `test_parameter_id` | bigint, FK → test_parameters | |
| `tested_by` | bigint, FK → users, nullable | set when tester starts the test |
| `lab_reference_number` | string, nullable | assigned at receive; multiple items can share one if same physical sample |
| `sample_description` | string | |
| `price` | decimal, nullable | **not** set at submission — see §5 |
| `status` | string/enum | `pending`, `received`, `rejected`, `ongoing`, `test_done`, `released` |
| `reason` | string, nullable | optional even when `status = rejected` |
| `result` | text, nullable | |
| `received_at` | timestamp, nullable | |
| `released_at` | timestamp, nullable | |

### `test_parameters`
Test catalog, administrator-managed.

| Column | Type | Notes |
|---|---|---|
| `id` | bigint, PK | |
| `name` | string | |
| `description` | text, nullable | |
| `price` | decimal | current/live price shown on the public form |

### `users`
Staff accounts only — no customer accounts.

| Column | Type | Notes |
|---|---|---|
| `id` | bigint, PK | |
| `name` | string | |
| `email` | string, unique | |
| `password` | string, hashed | |
| `role` | string/enum | `tester`, `administrator` |

### Relationships
```mermaid
erDiagram
  JOB_ORDERS ||--o{ JOB_ORDER_ITEMS : contains
  TEST_PARAMETERS ||--o{ JOB_ORDER_ITEMS : defines
  USERS ||--o{ JOB_ORDER_ITEMS : tests
```

---

## 3. Status Lifecycle

| Table | Status | Who sets it | Trigger |
|---|---|---|---|
| job_orders | `submitted` | system | customer submits via public portal |
| job_orders | `accepted` / `rejected` | administrator | reviews the whole submission; `reason` required on reject |
| job_orders | `retrieved` | tester or administrator | customer physically picks up all samples — no precondition on item statuses |
| job_order_items | `pending` | system | created automatically at submission, one per test parameter |
| job_order_items | `received` / `rejected` | tester or administrator | inspects each physical sample at drop-off; `lab_reference_number` and `price` set on receive; `reason` optional on reject |
| job_order_items | `ongoing` | tester or administrator | starts the test |
| job_order_items | `test_done` | tester or administrator | finishes the test, records `result`, sets `tested_by` |
| job_order_items | `released` | administrator only | reviews the result, sends it to the customer manually (outside the system), confirms release |

A rejected job order is a terminal state — no items are ever created/processed
further for it, since rejection happens before any physical drop-off.

---

## 4. Roles & Permissions

| Action | Tester | Administrator |
|---|---|---|
| View job orders / items | ✅ | ✅ |
| Receive / reject a sample item | ✅ | ✅ |
| Start / complete a test | ✅ | ✅ |
| Mark job order retrieved | ✅ | ✅ |
| Accept / reject a job order | ❌ | ✅ |
| Release a test result | ❌ | ✅ |
| Manage test parameters (CRUD) | ❌ | ✅ |
| Manage staff users (CRUD) | ❌ | ✅ |

---

## 5. Business Rules

- **Price is locked in at receive, not at submission.** The public form shows
  the *current* catalog price as an estimate only. `job_order_items.price` is
  `null` until the `/receive` action, at which point it's copied from
  `test_parameters.price` at that moment. This protects against price drift
  between submission and physical drop-off.
- **`lab_reference_number` is assigned at receive**, not at submission — it
  identifies the physical sample once labeled. Multiple `job_order_items` can
  share the same reference number if they're testing the same physical
  sample against different parameters.
- **No hard block on retrieval.** Marking a job order `retrieved` does not
  require every item to be `released` first — staff may need to hand back
  partially-processed samples in practice, and there is no `disposed` path
  for unretrieved samples.
- **Status transitions should be validated server-side** (e.g. reject
  `/start` if the item isn't currently `received`) so the frontend can't put
  a record into an invalid state by calling actions out of order.
- **Never trust client-submitted prices or statuses** — `price` is always
  derived server-side from `test_parameters` at receive time; status changes
  only happen through the dedicated action endpoints, never a generic update.

---

## 6. API Routes

### Public (no auth)

| Method & Path | Description |
|---|---|
| `POST /api/job-orders` | Customer submits their info + nested `job_order_items` (each with `test_parameter_id`, `sample_description`). Creates `job_orders.status = submitted`. |
| `GET /api/test-parameters` | Read-only test catalog with current pricing, for the submission form. |

### Staff (`auth:sanctum` required)

| Method & Path | Access | Description |
|---|---|---|
| `GET /api/staff/job-orders` | Tester, Administrator | List/filter job orders by status. |
| `GET /api/staff/job-orders/{id}` | Tester, Administrator | One job order with all its items. |
| `PATCH /api/staff/job-orders/{id}/accept` | Administrator | `status → accepted`. |
| `PATCH /api/staff/job-orders/{id}/reject` | Administrator | Requires `reason`. `status → rejected`. |
| `PATCH /api/staff/job-orders/{id}/retrieve` | Tester, Administrator | `status → retrieved`, sets `retrieved_at`. No item-status precondition. |
| `GET /api/staff/job-order-items` | Tester, Administrator | Work queue, filterable by status. |
| `PATCH /api/staff/job-order-items/{id}/receive` | Tester, Administrator | Sets `lab_reference_number` and `price` (from current catalog). `status → received`. |
| `PATCH /api/staff/job-order-items/{id}/reject` | Tester, Administrator | `reason` optional. `status → rejected`. |
| `PATCH /api/staff/job-order-items/{id}/start` | Tester, Administrator | `status → ongoing`. |
| `PATCH /api/staff/job-order-items/{id}/complete` | Tester, Administrator | Records `result`, sets `tested_by`. `status → test_done`. |
| `PATCH /api/staff/job-order-items/{id}/release` | Administrator only | `status → released`, sets `released_at`. |
| `GET/POST/PUT/DELETE /api/staff/test-parameters` | Administrator only | Manage test catalog. |
| `GET/POST/PUT/DELETE /api/staff/users` | Administrator only | Manage staff accounts and roles. |

---

## 7. Suggested Build Order

1. Migrations: `users` (add `role`), `test_parameters`, `job_orders`, `job_order_items`.
2. Models with relationships and status-transition guards (a trait or enum-backed cast).
3. Laravel Sanctum for staff auth.
4. Policies/Gates for administrator-only actions.
5. Public submission endpoint + Form Request validation.
6. Staff endpoints, grouped by controller (`JobOrderController`, `JobOrderItemController`, `TestParameterController`, `UserController`).
7. Seeders for test parameters and an initial administrator account.
