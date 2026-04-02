<?php

namespace App\Modules\Guardians\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Guardians\Http\Requests\LinkStudentRequest;
use App\Modules\Guardians\Http\Requests\StoreGuardianRequest;
use App\Modules\Guardians\Http\Requests\UnlinkStudentRequest;
use App\Modules\Guardians\Http\Requests\UpdateGuardianRequest;
use App\Modules\Guardians\Models\Guardian;
use App\Modules\Guardians\Services\GuardianService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuardianController extends Controller
{
    public function __construct(private readonly GuardianService $guardians)
    {
    }

    public function index(): View
    {
        $guardians = Guardian::query()
            ->orderByDesc('id')
            ->paginate(20);

        return view('guardians::guardians.index', compact('guardians'));
    }

    public function create(): View
    {
        return view('guardians::guardians.create');
    }

    public function store(StoreGuardianRequest $request): RedirectResponse
    {
        $guardian = $this->guardians->create($request->validated());

        return redirect()->route('guardians.show', $guardian);
    }

    public function show(Guardian $guardian): View
    {
        $guardian->load('students');

        return view('guardians::guardians.show', compact('guardian'));
    }

    public function edit(Guardian $guardian): View
    {
        return view('guardians::guardians.edit', compact('guardian'));
    }

    public function update(UpdateGuardianRequest $request, Guardian $guardian): RedirectResponse
    {
        $this->guardians->update($guardian, $request->validated());

        return redirect()->route('guardians.show', $guardian);
    }

    public function linkStudent(LinkStudentRequest $request, Guardian $guardian): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->guardians->linkStudentByUid(
                $guardian,
                $data['student_uid'],
                $data['relation'] ?? null,
                (bool) ($data['is_primary'] ?? false),
            );
        } catch (ModelNotFoundException) {
            return back()->withErrors(['student_uid' => 'Student UID not found.'])->withInput();
        }

        return back();
    }

    public function unlinkStudent(UnlinkStudentRequest $request, Guardian $guardian): RedirectResponse
    {
        $this->guardians->unlinkStudent($guardian, (int) $request->validated('student_id'));

        return back();
    }
}

