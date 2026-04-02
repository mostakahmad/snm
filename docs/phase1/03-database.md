# Phase 1 Database Design (MySQL)

## 1. Conventions

- **Primary keys**: `id` as `bigint unsigned` auto-increment.
- **Foreign keys**: `<entity>_id` with FK constraints and indexes.
- **Soft deletes**: enabled for finance-critical tables; posted records are never hard-deleted.
- **Monetary values**: `decimal(14,2)` (upgradeable later); avoid floats.
- **Dates**: `date` for business date; `datetime` for timestamps.
- **Statuses**: `string` or small enum-like string values; avoid DB enums to keep migrations flexible.
- **Multi-entity future**: `madrasa_id` and `branch_id` columns exist where needed; Phase 1 may default to one.

## 2. Core tables

### 2.1 `madrasas`
- `id`, `name`, `code`, `status`, timestamps

### 2.2 `branches` (future-ready)
- `id`, `madrasa_id`, `name`, `code`, `status`, timestamps

### 2.3 `academic_sessions` (future-ready)
- `id`, `madrasa_id`, `name`, `starts_on`, `ends_on`, `is_current`

### 2.4 `settings`
- `id`, `madrasa_id`, `branch_id` nullable, `key`, `value` (json/text), timestamps
- Unique: (`madrasa_id`, `branch_id`, `key`)

## 3. Identity tables

### 3.1 `students`
- `id`, `madrasa_id`, `branch_id` nullable
- `student_uid` (human-readable unique), `name`, `dob` nullable, `gender` nullable
- `academic_session_id` nullable (reference only)
- `is_active` boolean
- flags: `is_boarding` boolean, `uses_transport` boolean
- `created_by`, `updated_by` (user ids) nullable for audit-friendly attribution
- timestamps, soft deletes
- Indexes: `student_uid` unique, (`madrasa_id`,`is_active`)

### 3.2 `guardians`
- `id`, `madrasa_id`, `branch_id` nullable
- `guardian_uid` unique
- `name`, `phone` unique per madrasa (recommended), `email` nullable
- `address` nullable
- `user_id` nullable (login linkage)
- timestamps, soft deletes

### 3.3 `guardian_student` (pivot)
- `guardian_id`, `student_id`
- `relation` (father/mother/other), `is_primary` boolean default false
- Unique: (`guardian_id`,`student_id`)

### 3.4 `employees`
- `id`, `madrasa_id`, `branch_id` nullable
- `employee_uid` unique
- `name`, `phone` nullable, `email` nullable, `address` nullable
- `type` (teacher/imam/muazzin/admin/staff/worker/other)
- `joined_on`, `is_active`
- `user_id` nullable (portal-ready)
- timestamps, soft deletes

### 3.5 `employee_salary_structures`
- `id`, `employee_id` unique
- money fields: `base_salary`, `housing_allowance` nullable, etc. (normalized later)
- timestamps

## 4. Accounting tables (backbone)

### 4.1 `account_groups`
- `id`, `name`, `code`, `type` (asset/liability/equity/income/expense), `parent_id` nullable

### 4.2 `accounts`
- `id`, `account_group_id`, `name`, `code` unique, `is_active`
- optional dimensions: `requires_fund` boolean default false (policy aid)

### 4.3 `vouchers`
- `id`, `madrasa_id`, `branch_id` nullable
- `voucher_no` unique
- `voucher_type` (receipt/payment/journal/contra)
- `voucher_date` (business date)
- `narration` nullable
- `source_module` (fees/donations/expenses/payroll/cashbank/manual)
- polymorphic reference: `source_type`, `source_id` (postable)
- `status` (draft/posted/reversed/void)
- `posted_by`, `posted_at`
- timestamps, soft deletes

### 4.4 `journal_entries`
- `id`, `voucher_id` unique
- `entry_date` (business date)
- `status` (posted/reversed)
- timestamps

### 4.5 `journal_entry_lines`
- `id`, `journal_entry_id`
- `account_id`
- `debit` decimal(14,2) default 0
- `credit` decimal(14,2) default 0
- `narration` nullable
- Dimensions (nullable): `fund_id`, `student_id`, `guardian_id`, `employee_id`, `cash_account_id`, `bank_account_id`
- Indexes: (`account_id`,`journal_entry_id`), (`student_id`), (`fund_id`), (`entry_date` via join)

### 4.6 `financial_periods` (locking-ready)
- `id`, `name`, `starts_on`, `ends_on`, `is_locked`, `locked_at`, `locked_by`

## 5. Cash & bank

### 5.1 `cash_accounts`
- `id`, `madrasa_id`, `name`, `code` unique, `opening_balance`, `is_active`
- Link to accounting `account_id` (cash ledger account)

### 5.2 `bank_accounts`
- `id`, `madrasa_id`, `bank_name`, `account_name`, `account_no`, `branch_name` nullable
- `opening_balance`, `is_active`
- Link to accounting `account_id` (bank ledger account)

### 5.3 `account_transfers`
- `id`, `transfer_no` unique, `transfer_date`
- from: `from_cash_account_id` nullable, `from_bank_account_id` nullable
- to: `to_cash_account_id` nullable, `to_bank_account_id` nullable
- `amount`, `method` (cash/bank/mobile), `reference_no` nullable
- `status` (posted/reversed)
- Posting via vouchers (contra)

## 6. Fees

### 6.1 `fee_categories`
- `id`, `name`, `code` unique, `is_recurring` boolean
- `default_amount` nullable
- Link to accounting `income_account_id` (COA)

### 6.2 `fee_structures` (template-ready)
- `id`, `name`, `academic_session_id` nullable
- fields for recurrence (monthly/one_time), effective dates

### 6.3 `student_fee_assignments`
- `id`, `student_id`, `fee_category_id`
- `amount`, `starts_on` nullable, `ends_on` nullable, `is_active`
- future dimensions: class/program placeholders (nullable ids)

### 6.4 `fee_bills`
- `id`, `bill_no` unique
- `student_id`, `guardian_id` nullable (primary)
- `bill_date`, `period_key` (e.g., `2026-04`) nullable
- `status` (draft/issued/partially_paid/paid/void/reversed)
- totals: `subtotal`, `waiver_total`, `fine_total`, `net_total`, `paid_total`, `due_total`
- timestamps, soft deletes

### 6.5 `fee_bill_items`
- `id`, `fee_bill_id`, `fee_category_id`
- `description` nullable
- money: `amount`, `waiver_amount` default 0, `fine_amount` default 0
- derived: `net_amount`

### 6.6 `fee_payments`
- `id`, `receipt_no` unique
- `student_id`, `guardian_id` nullable
- `paid_on`
- `payment_method` (cash/bank/mobile/other)
- references: `cash_account_id` nullable, `bank_account_id` nullable, `reference_no` nullable
- `amount`
- `status` (posted/reversed)
- posting reference via voucher
- timestamps, soft deletes

### 6.7 `fee_payment_allocations`
- `id`, `fee_payment_id`, `fee_bill_item_id`
- `amount_allocated`
- Unique: (`fee_payment_id`,`fee_bill_item_id`)

### 6.8 `fee_waivers`, `fee_fines`, `fee_refunds`
- normalized events for auditability (Phase 1 may implement via bill item fields + events tables)

## 7. Donors, donations, funds

### 7.1 `donors`
- `id`, `donor_uid` unique
- `name`, `phone` nullable, `email` nullable, `address` nullable

### 7.2 `donation_categories`
- `id`, `name`, `code` unique
- default fund suggestion optional
- link to accounting income account

### 7.3 `funds`
- `id`, `name`, `code` unique
- `is_restricted` boolean
- `opening_balance`
- link to accounting equity/liability-like account optional (implementation decision)

### 7.4 `donations`
- `id`, `receipt_no` unique
- `donor_id` nullable (anonymous allowed)
- `donation_category_id`
- `fund_id` nullable (mapping)
- `donated_on`
- `amount`
- `payment_method`, `cash_account_id` nullable, `bank_account_id` nullable, `reference_no` nullable
- `status` (posted/reversed)
- notes/attachment-ready

### 7.5 `fund_transactions`
- `id`, `fund_id`
- `txn_date`, `txn_type` (in/out/adjust)
- `amount`
- `source_module`, `source_type`, `source_id` (polymorphic)
- `status` (posted/reversed)

## 8. Expenses

### 8.1 `vendors`
- `id`, `name`, `phone` nullable, `address` nullable

### 8.2 `expense_categories`
- `id`, `name`, `code` unique
- link to accounting expense account

### 8.3 `expenses`
- `id`, `voucher_no` unique (or uses `vouchers`)
- `expense_category_id`, `vendor_id` nullable
- `expense_date`
- `amount`
- `fund_id` nullable
- `payment_status` (unpaid/paid)
- `payment_method`, `cash_account_id` nullable, `bank_account_id` nullable, `reference_no` nullable
- `approval_status` (draft/submitted/approved/rejected) (Phase 1 may auto-approve if role allows)
- `status` (posted/reversed/void)
- remarks nullable
- timestamps, soft deletes

### 8.4 `expense_attachments`
- `id`, `expense_id`, `path`, `original_name`, `mime`, `size`

## 9. Payroll

### 9.1 `payroll_runs`
- `id`, `period_key` (e.g., `2026-04`), `run_date`, `status` (draft/posted)
- Unique: `period_key`

### 9.2 `payroll_items`
- `id`, `payroll_run_id`, `employee_id`
- `gross`, `deductions`, `net`
- breakdown JSON optional (future normalization)
- Unique: (`payroll_run_id`,`employee_id`)

### 9.3 `salary_payments`
- `id`, `payment_no` unique
- `payroll_item_id`
- `paid_on`, `amount`
- payment method + cash/bank refs
- `status` (posted/reversed)

### 9.4 `salary_advances`, `salary_adjustments`
- finance-only fields for offsets and corrections

## 10. Audit

- `activity_logs` (Spatie activitylog optional; otherwise custom)
- `audit_logs` (custom immutable finance audit events)
- `attachments` (generic polymorphic for future modules)
- `approval_logs` (future-ready)

