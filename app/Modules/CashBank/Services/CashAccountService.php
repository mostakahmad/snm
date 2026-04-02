<?php

namespace App\Modules\CashBank\Services;

use App\Modules\CashBank\Models\CashAccount;

class CashAccountService
{
    public function create(array $data): CashAccount
    {
        return CashAccount::query()->create([
            'name' => $data['name'],
            'code' => $data['code'],
            'account_id' => $data['account_id'],
            'opening_balance' => (string) ($data['opening_balance'] ?? 0),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }
}

