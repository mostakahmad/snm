<?php

namespace App\Modules\Students\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('students.student.create') === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:16'],
            'is_active' => ['nullable', 'boolean'],
            'is_boarding' => ['nullable', 'boolean'],
            'uses_transport' => ['nullable', 'boolean'],
        ];
    }
}

