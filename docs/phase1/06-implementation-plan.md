# Phase 1 Implementation Plan (Dependency-aware)

**Status:** Step 3 (Accounting backbone + cash/bank core, including cashbook/bankbook reports) is implemented in code. Next: Step 4 — Fees module posting receipts through `PostingService`.

## Principles (non-negotiable)

- **One posting engine**: only Accounting posts journal entries; other modules call it.
- **No destructive deletes** for posted finance records: use reversal/void flows.
- **Transactions everywhere** for finance writes; IDs + numbers generated safely.
- **Policy + permission checks** on every action; guardian views are scope-limited.

## Step 0 — Project baseline (quick verification)

- Confirm Laravel version, packages, env, DB connectivity.
- Establish module folder conventions and route registration.
- Add shared support utilities: Money casting, NumberSeries generator interface.

## Step 1 — Auth + roles/permissions + dashboard shell

- Add Blade auth scaffolding (Laravel UI or equivalent stable Blade auth).
- Install/configure Spatie permissions:
  - `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`
- Create `Access` module:
  - role-aware redirect `/app`
  - menu registry and panel layouts
  - seed roles + permissions
- Create base dashboards per role with correct menu visibility.

## Step 2 — Core Identity: Students, Guardians, Employees

- Students:
  - unique `student_uid` generator
  - basic CRUD + activate/deactivate
- Guardians:
  - CRUD + link/unlink students
  - optional guardian login linkage (user assignment)
- Employees:
  - CRUD + salary structure linkage (skeleton)
- Policies:
  - staff permissions for CRUD
  - guardian scope checks for student views in guardian portal

## Step 3 — Accounting backbone + cash/bank core

- Accounting:
  - COA, vouchers, journal entries + lines
  - Posting service: validate balanced entries, create voucher + entry + lines atomically
  - Reversal service: create inverse voucher and mark source as reversed
  - NumberSeries for `voucher_no`
- Cash/Bank:
  - cash accounts + bank accounts linked to ledger accounts
  - transfers posted as contra vouchers
  - cashbook/bankbook reports from journal lines dimensions

## Step 4 — Fees end-to-end

- Master data:
  - fee categories (with linked income accounts)
- Assignment:
  - student fee assignments (monthly vs one-time readiness)
- Billing:
  - generate bills + items (manual in Phase 1; auto generation can be added)
  - bill status transitions (draft→issued→paid)
- Collections:
  - create fee payment + allocations (partial, multi-item allocation)
  - receipt number series
  - posting logic:
    - Debit: cash/bank
    - Credit: fee income (per category)
    - Optional: credit to advance liability account if overpaid
  - reversals create reverse voucher and mark payment reversed
- Guardian portal:
  - due by student, bills listing, payment history, receipt download
- Reports:
  - daily collections, student due report, student ledger

## Step 5 — Donations + Funds

- Donors + donation categories + donations
- Funds:
  - restricted/unrestricted, opening balances
  - fund transactions log
  - rules:
    - restricted fund spending requires fund match or override permission
- Posting:
  - Debit cash/bank, Credit donation income, optional Fund balance dimension
- Receipts + statements

## Step 6 — Expenses

- Expense categories + vendor/payee
- Expense entry and payment (paid/unpaid)
- Attachment support (storage)
- Posting:
  - Debit expense account, Credit cash/bank
  - fund_id dimension on lines when expense is linked to a fund
- Restricted fund enforcement when fund is restricted
- Voucher output + reversals

## Step 7 — Payroll (finance)

- Employee salary structures
- Payroll run per period (unique), payroll items per employee
- Salary payments:
  - prevent duplicates per payroll item unless reversed
  - posting:
    - Debit salary expense, Credit cash/bank
  - salary history views + payslip print-ready

## Step 8 — Reporting + audit + polish

- Role dashboards:
  - owner: monthly summary, fund balances, dues trend
  - accountant: operational KPIs
  - cashier: daily collection
- Reports module: filterable tables + print templates; export hooks
- Audit module:
  - finance audit events for posted/reversed/void actions
  - user activity history
- Tests:
  - balanced posting enforced
  - fee payment allocation + due correctness
  - restricted fund spending blocked without override
  - duplicate payroll prevention

