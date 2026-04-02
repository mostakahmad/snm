# Phase 1 Route Map (Web)

## 1. Global / Auth

- `GET /` → public landing (or redirect to login)
- `GET /login`, `POST /login`, `POST /logout`
- `GET /password/forgot`, `POST /password/email`, `GET /password/reset/{token}`, `POST /password/reset`

## 2. Panel entrypoints

All panels require auth except Guardian portal pages that require guardian auth.

- `GET /app` → role-aware redirect (owner/accountant/cashier dashboards)
- `GET /owner` → Owner dashboard
- `GET /accounting` → Accounting dashboard (Accountant)
- `GET /cashier` → Cashier dashboard
- `GET /guardian` → Guardian dashboard
- `GET /employee` → Employee dashboard

## 3. Core Identity

### Students (staff)

- `GET /students`
- `GET /students/create`
- `POST /students`
- `GET /students/{student}`
- `GET /students/{student}/edit`
- `PUT /students/{student}`
- `POST /students/{student}/deactivate`
- `POST /students/{student}/activate`

### Guardians (staff)

- `GET /guardians`
- `GET /guardians/create`
- `POST /guardians`
- `GET /guardians/{guardian}`
- `GET /guardians/{guardian}/edit`
- `PUT /guardians/{guardian}`
- `POST /guardians/{guardian}/link-student`
- `POST /guardians/{guardian}/unlink-student`

### Employees (staff)

- `GET /employees`
- `GET /employees/create`
- `POST /employees`
- `GET /employees/{employee}`
- `GET /employees/{employee}/edit`
- `PUT /employees/{employee}`

## 4. Accounting

- `GET /accounting/accounts` (COA)
- `GET /accounting/vouchers`
- `GET /accounting/vouchers/{voucher}`
- `GET /accounting/ledger` (filters)
- `GET /accounting/trial-balance`
- `GET /accounting/income-statement`
- `GET /accounting/voucher-register`

## 5. Cash & Bank

- `GET /cashbank/cash-accounts`
- `GET /cashbank/bank-accounts`
- `GET /cashbank/transfers`
- `GET /cashbank/transfers/create`
- `POST /cashbank/transfers`
- `GET /cashbank/reports/cashbook`
- `GET /cashbank/reports/bankbook`

## 6. Fees

- `GET /fees/categories`
- `GET /fees/assignments` (student fee assignments)
- `GET /fees/bills`
- `GET /fees/bills/create`
- `POST /fees/bills`
- `GET /fees/bills/{bill}`
- `POST /fees/bills/{bill}/issue`
- `POST /fees/bills/{bill}/void`
- `GET /fees/payments/create` (cashier)
- `POST /fees/payments` (creates receipt + allocations)
- `GET /fees/payments/{payment}`
- `GET /fees/payments/{payment}/receipt` (print/PDF)
- `POST /fees/payments/{payment}/reverse`

## 7. Guardian portal (fees)

- `GET /guardian/students`
- `GET /guardian/students/{student}/dues`
- `GET /guardian/students/{student}/bills`
- `GET /guardian/payments`
- `GET /guardian/payments/{payment}/receipt`

## 8. Donations & Funds

- `GET /donors`
- `GET /donations`
- `GET /donations/create`
- `POST /donations`
- `GET /donations/{donation}`
- `GET /donations/{donation}/receipt`
- `POST /donations/{donation}/reverse`

- `GET /funds`
- `GET /funds/{fund}` (balance + history)
- `GET /funds/{fund}/report`

## 9. Expenses

- `GET /expenses/categories`
- `GET /expenses`
- `GET /expenses/create`
- `POST /expenses`
- `GET /expenses/{expense}`
- `GET /expenses/{expense}/voucher`
- `POST /expenses/{expense}/pay`
- `POST /expenses/{expense}/reverse`

## 10. Payroll

- `GET /payroll/salary-structures`
- `GET /payroll/runs`
- `GET /payroll/runs/create`
- `POST /payroll/runs`
- `GET /payroll/runs/{run}`
- `POST /payroll/runs/{run}/post`
- `GET /payroll/payments/create`
- `POST /payroll/payments`
- `GET /payroll/payments/{payment}`
- `GET /payroll/payments/{payment}/payslip` (print-ready)

## 11. Reports

- `GET /reports/owner/dashboard`
- `GET /reports/fees/due`
- `GET /reports/fees/daily-collection`
- `GET /reports/donations/summary`
- `GET /reports/expenses`
- `GET /reports/payroll`
- `GET /reports/funds/balances`

## 12. Settings (Super Admin)

- `GET /settings`
- `PUT /settings`
- `GET /settings/roles`
- `POST /settings/roles`
- `GET /settings/users`
- `POST /settings/users/{user}/roles`

