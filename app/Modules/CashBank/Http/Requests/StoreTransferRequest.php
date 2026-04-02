<?php

namespace App\Modules\CashBank\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('cashbank.transfer.create') === true;
    }

    public function rules(): array
    {
        return [
            'transfer_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],

            'from_cash_account_id' => ['nullable', 'integer'],
            'from_bank_account_id' => ['nullable', 'integer'],
            'to_cash_account_id' => ['nullable', 'integer'],
            'to_bank_account_id' => ['nullable', 'integer'],

            'reference_no' => ['nullable', 'string', 'max:64'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

