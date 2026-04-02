<?php

namespace App\Modules\Students\Services;

use App\Modules\Students\Models\Student;
use App\Support\Uid\UidGenerator;
use Illuminate\Support\Facades\Auth;

class StudentService
{
    public function create(array $data): Student
    {
        $data['student_uid'] ??= UidGenerator::make('STD');
        $data['created_by'] ??= Auth::id();
        $data['updated_by'] ??= Auth::id();

        return Student::query()->create($data);
    }

    public function update(Student $student, array $data): Student
    {
        $data['updated_by'] ??= Auth::id();

        $student->fill($data);
        $student->save();

        return $student;
    }

    public function setActive(Student $student, bool $isActive): Student
    {
        $student->is_active = $isActive;
        $student->updated_by = Auth::id();
        $student->save();

        return $student;
    }
}

