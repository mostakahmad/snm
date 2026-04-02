<?php

namespace App\Modules\Fees\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('fees.category.manage') === true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:255'],
            'is_recurring' => ['nullable', 'boolean'],
            'default_amount' => ['nullable', 'numeric', 'min:0'],
            'income_account_id' => ['required', 'integer'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
