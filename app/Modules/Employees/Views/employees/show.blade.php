<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $employee->name }}</h2>
                <div class="text-sm text-gray-500 font-mono">{{ $employee->employee_uid }}</div>
            </div>
            @can('employees.employee.update')
                <a href="{{ route('employees.edit', $employee) }}" class="text-sm text-indigo-700 hover:text-indigo-900">Edit</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Type</div>
                        <div class="mt-1">{{ $employee->type }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Joining Date</div>
                        <div class="mt-1">{{ $employee->joined_on?->format('Y-m-d') ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Status</div>
                        <div class="mt-1">
                            @if($employee->is_active)
                                <span class="inline-flex px-2 py-1 rounded text-xs bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Inactive</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Phone</div>
                        <div class="mt-1">{{ $employee->phone ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Email</div>
                        <div class="mt-1">{{ $employee->email ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">User Link</div>
                        <div class="mt-1">{{ $employee->user_id ? "User #{$employee->user_id}" : '—' }}</div>
                    </div>
                    <div class="md:col-span-3">
                        <div class="text-sm text-gray-500">Address</div>
                        <div class="mt-1 whitespace-pre-line">{{ $employee->address ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-semibold">Salary Structure (basic)</div>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <div class="text-sm text-gray-500">Base Salary</div>
                            <div class="mt-1">{{ $employee->salaryStructure?->base_salary ?? '0.00' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Allowances Total</div>
                            <div class="mt-1">{{ $employee->salaryStructure?->allowances_total ?? '0.00' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Deductions Total</div>
                            <div class="mt-1">{{ $employee->salaryStructure?->deductions_total ?? '0.00' }}</div>
                        </div>
                    </div>
                    <div class="mt-3 text-sm text-gray-500">
                        Detailed earning/deduction components will be introduced in the Payroll module while keeping this table as the stable link point.
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

