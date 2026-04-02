<?php

namespace App\Modules\Accounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReverseVoucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accounting.voucher.reverse') === true;
    }

    public function rules(): array
    {
        return [
            'reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}

