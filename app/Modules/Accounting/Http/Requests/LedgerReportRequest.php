<?php

namespace App\Modules\Accounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LedgerReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accounting.report.ledger') === true;
    }

    public function rules(): array
    {
        return [
            'account_id' => ['required', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ];
    }
}

