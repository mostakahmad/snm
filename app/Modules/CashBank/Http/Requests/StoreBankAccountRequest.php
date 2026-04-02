<?php

namespace App\Modules\CashBank\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBankAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('cashbank.bank_account.manage') === true;
    }

    public function rules(): array
    {
        return [
            'bank_name' => ['required', 'string', 'max:255'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_no' => ['required', 'string', 'max:64'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_id' => ['required', 'integer'],
            'opening_balance' => ['nullable', 'numeric'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}

