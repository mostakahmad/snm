<?php

namespace App\Modules\Guardians\Services;

use App\Modules\Guardians\Models\Guardian;
use App\Modules\Students\Models\Student;
use App\Support\Uid\UidGenerator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuardianService
{
    public function create(array $data): Guardian
    {
        $data['guardian_uid'] ??= UidGenerator::make('GDN');
        $data['created_by'] ??= Auth::id();
        $data['updated_by'] ??= Auth::id();

        return Guardian::query()->create($data);
    }

    public function update(Guardian $guardian, array $data): Guardian
    {
        $data['updated_by'] ??= Auth::id();

        $guardian->fill($data);
        $guardian->save();

        return $guardian;
    }

    public function linkStudentByUid(Guardian $guardian, string $studentUid, ?string $relation, bool $isPrimary): void
    {
        DB::transaction(function () use ($guardian, $studentUid, $relation, $isPrimary): void {
            $student = Student::query()->where('student_uid', $studentUid)->first();
            if (! $student) {
                throw (new ModelNotFoundException())->setModel(Student::class);
            }

            if ($isPrimary) {
                $guardian->students()->update(['guardian_student.is_primary' => false]);
            }

            $guardian->students()->syncWithoutDetaching([
                $student->id => [
                    'relation' => $relation,
                    'is_primary' => $isPrimary,
                ],
            ]);
        });
    }

    public function unlinkStudent(Guardian $guardian, int $studentId): void
    {
        $guardian->students()->detach($studentId);
    }
}

