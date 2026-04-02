<?php

namespace App\Modules\Employees\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Employees\Http\Requests\StoreEmployeeRequest;
use App\Modules\Employees\Http\Requests\UpdateEmployeeRequest;
use App\Modules\Employees\Models\Employee;
use App\Modules\Employees\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(private readonly EmployeeService $employees)
    {
    }

    public function index(): View
    {
        $employees = Employee::query()
            ->with('salaryStructure')
            ->orderByDesc('id')
            ->paginate(20);

        return view('employees::employees.index', compact('employees'));
    }

    public function create(): View
    {
        return view('employees::employees.create');
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $employee = $this->employees->create($request->validated());

        return redirect()->route('employees.show', $employee);
    }

    public function show(Employee $employee): View
    {
        $employee->load('salaryStructure');

        return view('employees::employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $employee->load('salaryStructure');

        return view('employees::employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->employees->update($employee, $request->validated());

        return redirect()->route('employees.show', $employee);
    }
}

