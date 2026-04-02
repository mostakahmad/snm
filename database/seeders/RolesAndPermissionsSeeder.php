<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin',
            'owner',
            'accountant',
            'cashier',
            'guardian',
            'employee',
        ];

        foreach ($roles as $roleName) {
            Role::query()->firstOrCreate(['name' => $roleName]);
        }

        $permissions = [
            // Access / settings
            'access.user.view',
            'access.user.create',
            'access.user.update',
            'access.role.view',
            'access.role.create',
            'access.role.update',
            'core.settings.view',
            'core.settings.update',

            // Identity
            'students.student.view',
            'students.student.create',
            'students.student.update',
            'students.student.activate',
            'guardians.guardian.view',
            'guardians.guardian.create',
            'guardians.guardian.update',
            'guardians.guardian.link_student',
            'employees.employee.view',
            'employees.employee.create',
            'employees.employee.update',

            // Accounting
            'accounting.coa.view',
            'accounting.coa.manage',
            'accounting.voucher.view',
            'accounting.voucher.post',
            'accounting.voucher.reverse',
            'accounting.report.ledger',
            'accounting.report.trial_balance',
            'accounting.report.income_statement',
            'accounting.period.lock',
            'accounting.period.unlock',

            // Cash/Bank
            'cashbank.cash_account.manage',
            'cashbank.bank_account.manage',
            'cashbank.transfer.create',
            'cashbank.transfer.reverse',
            'cashbank.report.cashbook',
            'cashbank.report.bankbook',

            // Fees
            'fees.category.manage',
            'fees.assignment.manage',
            'fees.bill.view',
            'fees.bill.create',
            'fees.bill.issue',
            'fees.bill.void',
            'fees.payment.create',
            'fees.payment.view',
            'fees.payment.reverse',
            'fees.receipt.print',
            'fees.report.due',
            'fees.report.daily_collection',

            // Donations / Funds
            'donations.donor.manage',
            'donations.donation.create',
            'donations.donation.view',
            'donations.donation.reverse',
            'donations.receipt.print',
            'funds.fund.manage',
            'funds.report.view',
            'funds.override.restricted_spend',

            // Expenses
            'expenses.category.manage',
            'expenses.expense.create',
            'expenses.expense.view',
            'expenses.expense.pay',
            'expenses.expense.reverse',
            'expenses.expense.approve',
            'expenses.report.view',

            // Payroll
            'payroll.salary_structure.manage',
            'payroll.run.create',
            'payroll.run.view',
            'payroll.run.post',
            'payroll.payment.create',
            'payroll.payment.view',
            'payroll.payment.reverse',
            'payroll.report.view',

            // Reports / dashboards
            'reports.owner.view',
            'reports.accountant.view',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate(['name' => $permissionName]);
        }

        // Grant all to super_admin
        $superAdmin = Role::query()->where('name', 'super_admin')->firstOrFail();
        $superAdmin->syncPermissions(Permission::all());

        // Defaults (can be adjusted later)
        Role::query()->where('name', 'owner')->firstOrFail()->syncPermissions([
            'reports.owner.view',
            'accounting.report.ledger',
            'accounting.report.trial_balance',
            'accounting.report.income_statement',
            'cashbank.report.cashbook',
            'cashbank.report.bankbook',
            'fees.report.due',
            'fees.report.daily_collection',
            'funds.report.view',
            'expenses.report.view',
            'payroll.report.view',
        ]);

        Role::query()->where('name', 'accountant')->firstOrFail()->syncPermissions([
            // Identity view
            'students.student.view',
            'guardians.guardian.view',
            'employees.employee.view',

            // Accounting
            'accounting.coa.view',
            'accounting.coa.manage',
            'accounting.voucher.view',
            'accounting.voucher.post',
            'accounting.voucher.reverse',
            'accounting.report.ledger',
            'accounting.report.trial_balance',
            'accounting.report.income_statement',

            // Cash / Bank
            'cashbank.cash_account.manage',
            'cashbank.bank_account.manage',
            'cashbank.transfer.create',
            'cashbank.report.cashbook',
            'cashbank.report.bankbook',

            // Fees
            'fees.category.manage',
            'fees.assignment.manage',
            'fees.bill.view',
            'fees.bill.create',
            'fees.bill.issue',
            'fees.bill.void',
            'fees.payment.create',
            'fees.payment.view',
            'fees.payment.reverse',
            'fees.receipt.print',
            'fees.report.due',
            'fees.report.daily_collection',

            // Donations/Funds/Expenses/Payroll (operational)
            'donations.donor.manage',
            'donations.donation.create',
            'donations.donation.view',
            'donations.donation.reverse',
            'donations.receipt.print',
            'funds.fund.manage',
            'funds.report.view',
            'expenses.category.manage',
            'expenses.expense.create',
            'expenses.expense.view',
            'expenses.expense.pay',
            'expenses.expense.reverse',
            'expenses.report.view',
            'payroll.salary_structure.manage',
            'payroll.run.create',
            'payroll.run.view',
            'payroll.run.post',
            'payroll.payment.create',
            'payroll.payment.view',
            'payroll.payment.reverse',
            'payroll.report.view',

            'reports.accountant.view',
        ]);

        Role::query()->where('name', 'cashier')->firstOrFail()->syncPermissions([
            'fees.bill.view',
            'fees.payment.create',
            'fees.payment.view',
            'fees.receipt.print',
            'fees.report.daily_collection',
        ]);
    }
}

