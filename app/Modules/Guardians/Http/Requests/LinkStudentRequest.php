<?php

namespace App\Modules\Guardians\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LinkStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('guardians.guardian.link_student') === true;
    }

    public function rules(): array
    {
        return [
            'student_uid' => ['required', 'string', 'max:32'],
            'relation' => ['nullable', 'string', 'max:32'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }
}

