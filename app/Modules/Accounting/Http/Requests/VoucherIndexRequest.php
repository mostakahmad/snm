<?php

namespace App\Modules\Accounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accounting.voucher.view') === true;
    }

    public function rules(): array
    {
        return [
            'voucher_type' => ['nullable', 'string', 'max:16'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:64'],
            'status' => ['nullable', 'string', 'max:16'],
        ];
    }
}

