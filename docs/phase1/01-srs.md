# Phase 1 SRS (Software Requirements Specification)

## 1. Purpose

Deliver Phase 1 of a Madrasa Management System focused on **Finance + Core Identity**, usable for real operations and designed for incremental expansion into future modules without breaking the core.

## 2. Scope

### 2.1 Functional scope

- **Core Identity**
  - Students (basic profile, unique student id, active/inactive, guardian link, finance flags)
  - Guardians (profile + login link, one-to-many students, contact info)
  - Employees (basic profile, employee id, type, joining date, status, salary profile link)
- **Access control & panels**
  - Role-based dashboards and menus (Super Admin, Owner/Principal, Accountant, Cashier, Guardian, Employee)
  - Permission-based authorization on each action
- **Accounting backbone**
  - Chart of accounts + account groups
  - Vouchers: receipt/payment/journal/contra
  - Journal entries and lines
  - Posting engine used by all finance modules
  - Reports: ledger, voucher register, trial balance, income statement (surplus/deficit), cashbook/bankbook
- **Fees**
  - Fee categories, recurring vs one-time, student assignments
  - Billing: bills + bill items
  - Collection: payments, allocation, partial/advance, due carry-forward
  - Waiver/discount, fine, refunds/reversal
  - Student ledger + guardian views + receipt printing/PDF-ready
- **Donations & funds**
  - Donor profiles (including anonymous option)
  - Donation categories + donation receipts
  - Funds: restricted/unrestricted, opening balance, transactions
  - Donation-to-fund mapping; expense-to-fund mapping; fund-wise reports
  - Restricted spending enforcement with override-ready structure
- **Expenses**
  - Expense categories, vendors/payees, expense entry, paid/unpaid, attachments
  - Voucher generation and accounting posting
  - Reversal/correction preserving history; approval-ready statuses
- **Payroll (finance side)**
  - Salary structures, payroll periods/runs, payroll items
  - Salary payments, adjustments/advances, duplicate prevention per period
  - Accounting posting and salary history
- **Income (non-fee, non-donation)**
  - Category-based entries, receipts, posting, reporting
- **Cash/Bank**
  - Cash/bank accounts, opening balances
  - Deposits/withdrawals/transfers, transaction references
  - Cashbook/bankbook and reconciliation-ready fields
- **Audit & control**
  - Activity logs, audit logs for finance operations
  - Soft delete for finance records; no hard delete for posted entries
  - Numbering: human-readable unique receipt/voucher numbers
  - Financial period locking-ready structure

### 2.2 Non-functional scope

- Multi-user concurrency safe financial posting (transactions + row locking where appropriate)
- Consistent timezones and date handling
- Strict validation via Form Requests
- Minimal but meaningful automated tests for posting correctness and due calculations

## 3. User classes & permissions (high-level)

- **Super Admin**: full system configuration, roles/permissions, master data.
- **Owner/Principal**: view dashboards + reports; limited posting.
- **Accountant**: manage finance configuration, post/approve, run reports.
- **Cashier**: fee collection & receipts; daily collections; limited reversals.
- **Guardian**: view own students, dues, bills, receipts, payment history.
- **Employee**: view own profile + salary history.

## 4. General constraints

- Laravel latest stable used in this repo (`laravel/framework ^13`)
- MySQL as primary DB (migrations must remain MySQL-friendly)
- Central posting engine; controllers must not create journal lines directly
- All finance writes must be wrapped in DB transactions

## 5. Assumptions & decisions (Phase 1)

- Single madrasa instance (multi-branch structure exists but can be enabled later).
- Online payment gateway not implemented; payments are recorded and gateway integration points are provided.
- Reporting is server-rendered (Blade) with print/PDF-ready output; export scaffolding prepared.

