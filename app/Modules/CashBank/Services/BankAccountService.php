<?php

namespace App\Modules\CashBank\Services;

use App\Modules\CashBank\Models\BankAccount;

class BankAccountService
{
    public function create(array $data): BankAccount
    {
        return BankAccount::query()->create([
            'bank_name' => $data['bank_name'],
            'account_name' => $data['account_name'],
            'account_no' => $data['account_no'],
            'branch_name' => $data['branch_name'] ?? null,
            'account_id' => $data['account_id'],
            'opening_balance' => (string) ($data['opening_balance'] ?? 0),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }
}

