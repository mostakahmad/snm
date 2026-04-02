<?php

namespace App\Modules\Fees\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeBillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('fees.bill.create') === true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer'],
            'guardian_id' => ['nullable', 'integer'],
            'bill_date' => ['required', 'date'],
            'period_key' => ['nullable', 'string', 'max:16'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.fee_category_id' => ['required', 'integer'],
            'items.*.amount' => ['required', 'numeric', 'min:0'],
            'items.*.waiver_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.fine_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
