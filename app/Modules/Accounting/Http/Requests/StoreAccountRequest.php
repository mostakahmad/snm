<?php

namespace App\Modules\Accounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accounting.coa.manage') === true;
    }

    public function rules(): array
    {
        return [
            'account_group_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:32'],
            'is_active' => ['nullable', 'boolean'],
            'requires_fund' => ['nullable', 'boolean'],
        ];
    }
}

