<?php

namespace App\Modules\Accounting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accounting.coa.manage') === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:32'],
            'type' => ['required', 'string', 'max:16'],
            'parent_id' => ['nullable', 'integer'],
        ];
    }
}

