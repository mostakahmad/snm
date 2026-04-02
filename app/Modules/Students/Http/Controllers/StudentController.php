<?php

namespace App\Modules\Students\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Students\Http\Requests\StoreStudentRequest;
use App\Modules\Students\Http\Requests\UpdateStudentRequest;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly StudentService $students)
    {
    }

    public function index(): View
    {
        $students = Student::query()
            ->orderByDesc('id')
            ->paginate(20);

        return view('students::students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students::students.create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = $this->students->create($request->validated());

        return redirect()->route('students.show', $student);
    }

    public function show(Student $student): View
    {
        $student->load('guardians');

        return view('students::students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('students::students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->students->update($student, $request->validated());

        return redirect()->route('students.show', $student);
    }

    public function activate(Student $student): RedirectResponse
    {
        $this->students->setActive($student, true);

        return back();
    }

    public function deactivate(Student $student): RedirectResponse
    {
        $this->students->setActive($student, false);

        return back();
    }
}

