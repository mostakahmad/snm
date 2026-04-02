# Phase 1 Requirement Analysis Summary (Finance + Core Identity)

## Goals (what Phase 1 must achieve)

- **Operational finance**: The madrasa can run day-to-day finance using fees, donations, incomes, expenses, payroll, cash/bank, and accounting vouchers.
- **Core identity**: Students, guardians, and employees exist with stable identifiers and linkages required for finance.
- **Auditability & control**: No destructive actions on posted finance; reversals preserve history; every posting is traceable (who/when/why).
- **Role-aware UX**: Separate role panels (Owner/Principal, Accountant, Cashier, Guardian, Employee) with permission-based menus and actions.
- **Extensibility**: Modules can be added later (admission/attendance/exams/etc.) without refactoring the core accounting + identity layers.

## Stakeholders & outcomes

- **Owner / Principal**
  - View high-level dashboard: income vs expense, dues, fund balances, donation summaries, cash/bank balances.
  - Review restricted fund usage and trend reports.
- **Accountant**
  - Configure COA, fee categories, funds, expense categories, payroll.
  - Run billing, collection posting, vouchers, reports, monthly closing-ready workflows.
- **Cashier**
  - Collect fees and issue receipts quickly.
  - Daily collection view + printable receipts.
- **Guardian**
  - See linked students, billed fees, dues, payment history, download receipts.
  - Online payment integration-ready (manual/offline visibility now).
- **Employee / Teacher**
  - View profile basics and salary payment history (payslip-ready later).

## Non-functional requirements

- **Correctness first**: All financial mutations are wrapped in DB transactions and posted via a central posting engine.
- **Audit trail**: Every create/update/delete/approve/reverse on finance-critical entities is logged.
- **Security**: Policy + permission checks for every action; separate guardrails for guardians (only own-linked students).
- **Performance**: Proper indexing on foreign keys, dates, statuses; ledger lines designed for reporting queries.
- **Maintainability**: Thin controllers, Form Requests, Service layer, module route grouping, stable naming conventions.

## Phase 1 boundaries (explicitly in-scope)

- **Identity**: students, guardians, employees (basic), user logins and role assignments.
- **Finance**: fees, donations + funds, incomes, expenses, payroll finance, cash/bank, accounting ledger/vouchers, reports, dashboards.
- **Controls**: soft deletes + reversal flows for posted records, numbering (receipt/voucher), approval-ready statuses, activity logs.

## Explicitly out-of-scope (but must be “ready for later”)

- Admission workflow, attendance, exams/results, routine, hostel/library/inventory/procurement/transport, full HR, SMS, websites, mobile apps, multi-campus, localization.

