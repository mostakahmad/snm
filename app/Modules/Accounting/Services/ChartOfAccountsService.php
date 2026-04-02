<?php

namespace App\Modules\Accounting\Services;

use App\Modules\Accounting\Models\Account;
use App\Modules\Accounting\Models\AccountGroup;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class ChartOfAccountsService
{
    public function createGroup(array $data): AccountGroup
    {
        return AccountGroup::query()->create($data);
    }

    public function createAccount(array $data): Account
    {
        return Account::query()->create([
            'account_group_id' => $data['account_group_id'],
            'name' => $data['name'],
            'code' => $data['code'],
            'is_active' => (bool) ($data['is_active'] ?? true),
            'requires_fund' => (bool) ($data['requires_fund'] ?? false),
        ]);
    }

    public function seedDefaultCoaIfEmpty(): void
    {
        DB::transaction(function (): void {
            if (AccountGroup::query()->exists() || Account::query()->exists()) {
                return;
            }

            $assets = AccountGroup::query()->create(['name' => 'Assets', 'code' => 'AST', 'type' => 'asset']);
            $liab = AccountGroup::query()->create(['name' => 'Liabilities', 'code' => 'LIA', 'type' => 'liability']);
            $income = AccountGroup::query()->create(['name' => 'Income', 'code' => 'INC', 'type' => 'income']);
            $expense = AccountGroup::query()->create(['name' => 'Expenses', 'code' => 'EXP', 'type' => 'expense']);

            Account::query()->create(['account_group_id' => $assets->id, 'name' => 'Cash in Hand', 'code' => 'CASH', 'is_active' => true]);
            Account::query()->create(['account_group_id' => $assets->id, 'name' => 'Bank', 'code' => 'BANK', 'is_active' => true]);

            Account::query()->create(['account_group_id' => $income->id, 'name' => 'Fee Income', 'code' => 'FEE_INC', 'is_active' => true]);
            Account::query()->create(['account_group_id' => $income->id, 'name' => 'Donation Income', 'code' => 'DON_INC', 'is_active' => true]);

            Account::query()->create(['account_group_id' => $expense->id, 'name' => 'General Expense', 'code' => 'GEN_EXP', 'is_active' => true]);
            Account::query()->create(['account_group_id' => $expense->id, 'name' => 'Salary Expense', 'code' => 'SAL_EXP', 'is_active' => true]);

            // Liability placeholder for advances (fees/payroll)
            Account::query()->create(['account_group_id' => $liab->id, 'name' => 'Advance Received', 'code' => 'ADV_REC', 'is_active' => true]);
        });
    }

    public function requireAccountById(int $id): Account
    {
        $account = Account::query()->find($id);
        if (! $account) {
            throw (new ModelNotFoundException())->setModel(Account::class);
        }

        return $account;
    }
}

