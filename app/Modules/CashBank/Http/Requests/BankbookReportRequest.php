<?php

namespace App\Modules\CashBank\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankbookReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('cashbank.report.bankbook') === true;
    }

    public function rules(): array
    {
        return [
            'bank_account_id' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ];
    }
}
