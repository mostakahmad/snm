<?php

namespace App\Modules\Fees\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreFeePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('fees.payment.create') === true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer'],
            'guardian_id' => ['nullable', 'integer'],
            'paid_on' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:16'],
            'cash_account_id' => ['nullable', 'integer', 'exists:cash_accounts,id', 'prohibits:bank_account_id'],
            'bank_account_id' => ['nullable', 'integer', 'exists:bank_accounts,id', 'prohibits:cash_account_id'],
            'reference_no' => ['nullable', 'string', 'max:64'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'narration' => ['nullable', 'string', 'max:500'],
            'allocations' => ['nullable', 'array'],
            'allocations.*.fee_bill_item_id' => ['required_with:allocations', 'integer'],
            'allocations.*.amount' => ['required_with:allocations', 'numeric', 'min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if (! $this->filled('cash_account_id') && ! $this->filled('bank_account_id')) {
                $v->errors()->add('cash_account_id', 'Select a cash account or a bank account.');
            }
        });
    }
}
