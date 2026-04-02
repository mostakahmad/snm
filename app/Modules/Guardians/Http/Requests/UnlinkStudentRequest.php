<?php

namespace App\Modules\Guardians\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnlinkStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('guardians.guardian.link_student') === true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer'],
        ];
    }
}

