<?php

namespace App\Modules\Fees\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Fees\Models\FeeBill;
use App\Modules\Fees\Models\FeePayment;
use App\Modules\Students\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuardianFeeController extends Controller
{
    public function index(Request $request): View
    {
        $guardian = $request->user()->guardianProfile;
        abort_if(! $guardian, 403);

        $students = $guardian->students()->where('students.is_active', true)->orderBy('students.name')->get();

        return view('fees::guardian.index', compact('students'));
    }

    public function student(Request $request, Student $student): View
    {
        $guardian = $request->user()->guardianProfile;
        abort_if(! $guardian, 403);
        abort_unless(
            $guardian->students()->where('students.id', $student->id)->exists(),
            403,
        );

        $bills = FeeBill::query()->where('student_id', $student->id)->orderByDesc('bill_date')->limit(50)->get();
        $payments = FeePayment::query()->where('student_id', $student->id)->orderByDesc('paid_on')->limit(50)->get();

        return view('fees::guardian.student', compact('student', 'bills', 'payments'));
    }
}
