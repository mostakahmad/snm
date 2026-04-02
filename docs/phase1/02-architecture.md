# Phase 1 System Architecture (Modular Monolith)

## 1. Architectural style

- **Modular monolith** inside one Laravel app.
- Each module owns its **routes, controllers, requests, services, policies, views, tests, migrations**.
- Cross-module interaction happens through:
  - **Service contracts** (interfaces) where a module is depended upon.
  - **Domain events** for side effects (e.g., posting created, receipt issued, reversed).
  - **Central Accounting Posting Engine** (Accounting module) that all finance modules call.

## 2. Proposed module boundaries (Phase 1 + foundations)

- **Core**
  - Tenancy-like containers (madrasa/branch future-ready)
  - Academic session table for future admission/billing context
  - Settings (key-value per madrasa/branch)
  - Shared primitives: numbering, money, date ranges, audit helpers
- **Access**
  - Authentication
  - Roles/permissions (Spatie)
  - Panel routing + menu registry
- **Students**
  - Student profile, student id numbering, status
  - Student → Guardian linkage
- **Guardians**
  - Guardian profile + guardian user link
  - Guardian portal
- **Employees**
  - Employee profile, employee types, salary linkage
- **Accounting**
  - Chart of accounts, vouchers, journal entries + lines
  - Posting engine + reversal engine
  - Financial periods/locks-ready
  - Ledger reports (ledger, trial balance, income statement)
- **CashBank**
  - Cash accounts, bank accounts, transfers, cashbook/bankbook
  - Posting through Accounting
- **Fees**
  - Fee categories, fee structures, student assignments
  - Billing (bills + items)
  - Collections (payments + allocations), waivers/fines/refunds
  - Student fee ledger and guardian visibility
  - Posting through Accounting
- **Donations**
  - Donors, donations, donation receipts
  - Donation categories/campaign-ready
  - Posting through Accounting
- **Funds**
  - Funds (restricted/unrestricted), fund transactions
  - Restriction enforcement (spending rules)
  - Fund-wise reporting
- **Expenses**
  - Expense categories, payees/vendors, expense entry/attachments
  - Approval-ready workflow statuses
  - Posting through Accounting + fund mapping
- **Payroll**
  - Salary structures, payroll runs/items, salary payments/advances/adjustments
  - Duplicate prevention per employee + period
  - Posting through Accounting
- **Reports**
  - Owner and accountant report screens
  - Export/PDF-ready layouts
- **Audit**
  - Activity logs and audit logs
  - “No hard delete” enforcement on posted records

## 3. Code organization (recommended)

Laravel default structure stays, with modules under:

- `app/Modules/<Module>/`
  - `Models/`
  - `Http/Controllers/`
  - `Http/Requests/`
  - `Policies/`
  - `Services/`
  - `Routes/web.php`
  - `Routes/api.php` (optional later)
  - `Views/` (Blade)
  - `Tests/`

Shared framework-level utilities remain in:

- `app/Support/` (money helpers, enums, number generator contracts)
- `app/Providers/` (module route registration, policies, menu registry)

## 4. Central accounting posting design

### 4.1 Concepts

- **Voucher**: Human-facing document (Receipt/Payment/Journal/Contra) with number, date, description, source module, and “postable” reference.
- **Journal Entry**: Accounting entry linked to a voucher; immutable once posted; reversals create new entries.
- **Journal Entry Lines**: Debits/credits with account_id, amount, narration, and optional dimensions:
  - fund_id (for fund-wise tracking)
  - student_id / guardian_id / employee_id (sub-ledger dimensions)
  - cash_account_id / bank_account_id (for cash/bank books)

### 4.2 Rules

- Every financial event (fee collection, donation, expense payment, salary payment, cash transfer) calls `PostingService` in Accounting.
- Posting occurs inside a DB transaction.
- Reversal uses a dedicated `ReversalService` to create an inverse voucher/entry, not delete the original.
- Voucher/receipt numbering uses a dedicated `NumberSeries` strategy (prefix + date + sequence).

## 5. Security & authorization

- **Spatie permissions** define capabilities.
- Policies enforce:
  - guardian scope (only linked students)
  - finance actions restricted by permission
  - reversal/void requires higher permission
- Controllers call `authorize()` and use Form Requests.

## 6. Audit trail

- Use activity logs for UI-level action history.
- Use audit logs for immutable finance-critical events:
  - posted, reversed, voided, approved, locked period changes

## 7. UI architecture

- Blade-based panels with a shared layout.
- Menu registry computed per role/permission.
- Print-friendly templates for receipts/vouchers; PDF generation optional in Phase 1 (DOMPDF already installed).

