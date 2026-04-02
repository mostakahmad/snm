# Phase 1 Role & Permission Matrix

## 1. Roles

- **super_admin**
- **owner**
- **accountant**
- **cashier**
- **guardian**
- **employee**

## 2. Permission naming convention

- Format: `<module>.<resource>.<action>`
- Examples:
  - `students.student.view`
  - `fees.bill.issue`
  - `accounting.voucher.reverse`

## 3. Core permissions (Phase 1)

### Access / Settings

- `access.user.view`, `access.user.create`, `access.user.update`
- `access.role.view`, `access.role.create`, `access.role.update`
- `core.settings.view`, `core.settings.update`

### Students / Guardians / Employees

- `students.student.view`, `students.student.create`, `students.student.update`, `students.student.activate`
- `guardians.guardian.view`, `guardians.guardian.create`, `guardians.guardian.update`, `guardians.guardian.link_student`
- `employees.employee.view`, `employees.employee.create`, `employees.employee.update`

### Accounting

- `accounting.coa.view`, `accounting.coa.manage`
- `accounting.voucher.view`, `accounting.voucher.post`, `accounting.voucher.reverse`
- `accounting.report.ledger`, `accounting.report.trial_balance`, `accounting.report.income_statement`
- `accounting.period.lock`, `accounting.period.unlock` (future-ready)

### Cash/Bank

- `cashbank.cash_account.manage`, `cashbank.bank_account.manage`
- `cashbank.transfer.create`, `cashbank.transfer.reverse`
- `cashbank.report.cashbook`, `cashbank.report.bankbook`

### Fees

- `fees.category.manage`
- `fees.assignment.manage`
- `fees.bill.view`, `fees.bill.create`, `fees.bill.issue`, `fees.bill.void`
- `fees.payment.create`, `fees.payment.view`, `fees.payment.reverse`
- `fees.receipt.print`
- `fees.report.due`, `fees.report.daily_collection`

### Donations / Funds

- `donations.donor.manage`
- `donations.donation.create`, `donations.donation.view`, `donations.donation.reverse`, `donations.receipt.print`
- `funds.fund.manage`, `funds.report.view`
- `funds.override.restricted_spend` (approval-ready)

### Expenses

- `expenses.category.manage`
- `expenses.expense.create`, `expenses.expense.view`, `expenses.expense.pay`, `expenses.expense.reverse`
- `expenses.expense.approve` (future-ready)
- `expenses.report.view`

### Payroll

- `payroll.salary_structure.manage`
- `payroll.run.create`, `payroll.run.view`, `payroll.run.post`
- `payroll.payment.create`, `payroll.payment.view`, `payroll.payment.reverse`
- `payroll.report.view`

### Reports / Dashboards

- `reports.owner.view`
- `reports.accountant.view`

## 4. Role assignment (defaults)

### super_admin
- All permissions.

### owner
- View dashboards and reports:
  - `reports.owner.view`
  - `accounting.report.*`
  - `fees.report.*`
  - `donations.*.view`
  - `funds.report.view`
  - `expenses.report.view`
  - `payroll.report.view`
- Typically no posting/reversals.

### accountant
- Full finance ops except access control:
  - fees: manage categories/assignments/bills/payments/reversals (as allowed)
  - accounting: COA + vouchers + reports
  - donations/funds/expenses/payroll + reports

### cashier
- fees collection workflows:
  - `fees.bill.view`, `fees.payment.create`, `fees.payment.view`, `fees.receipt.print`
  - limited reversal by permission (`fees.payment.reverse`) optional
  - daily collection report

### guardian
- Guardian portal only (scoped by policy):
  - view linked students, bills, dues, receipts
  - no finance mutation permissions

### employee
- employee portal only:
  - view own salary history (later expand)

