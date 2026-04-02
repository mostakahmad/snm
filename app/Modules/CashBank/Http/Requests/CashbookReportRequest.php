<?php

namespace App\Modules\CashBank\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashbookReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('cashbank.report.cashbook') === true;
    }

    public function rules(): array
    {
        return [
            'cash_account_id' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ];
    }
}
