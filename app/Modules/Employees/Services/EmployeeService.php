<?php

namespace App\Modules\Employees\Services;

use App\Modules\Employees\Models\Employee;
use App\Support\Uid\UidGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    public function create(array $data): Employee
    {
        return DB::transaction(function () use ($data): Employee {
            $data['employee_uid'] ??= UidGenerator::make('EMP');
            $data['created_by'] ??= Auth::id();
            $data['updated_by'] ??= Auth::id();

            $employee = Employee::query()->create($data);

            $employee->salaryStructure()->create([
                'base_salary' => (string) ($data['base_salary'] ?? 0),
                'allowances_total' => (string) ($data['allowances_total'] ?? 0),
                'deductions_total' => (string) ($data['deductions_total'] ?? 0),
            ]);

            return $employee;
        });
    }

    public function update(Employee $employee, array $data): Employee
    {
        return DB::transaction(function () use ($employee, $data): Employee {
            $data['updated_by'] ??= Auth::id();

            $employee->fill($data);
            $employee->save();

            $employee->salaryStructure()->updateOrCreate(
                ['employee_id' => $employee->id],
                [
                    'base_salary' => (string) ($data['base_salary'] ?? $employee->salaryStructure?->base_salary ?? 0),
                    'allowances_total' => (string) ($data['allowances_total'] ?? $employee->salaryStructure?->allowances_total ?? 0),
                    'deductions_total' => (string) ($data['deductions_total'] ?? $employee->salaryStructure?->deductions_total ?? 0),
                ],
            );

            return $employee;
        });
    }
}

