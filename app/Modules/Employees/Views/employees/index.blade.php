<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Employees</h2>
            @can('employees.employee.create')
                <a href="{{ route('employees.create') }}" class="text-sm text-indigo-700 hover:text-indigo-900">New Employee</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">UID</th>
                                    <th class="py-2">Name</th>
                                    <th class="py-2">Type</th>
                                    <th class="py-2">Status</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($employees as $employee)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $employee->employee_uid }}</td>
                                        <td class="py-2">{{ $employee->name }}</td>
                                        <td class="py-2">{{ $employee->type }}</td>
                                        <td class="py-2">
                                            @if($employee->is_active)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-green-100 text-green-700">Active</span>
                                            @else
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-right">
                                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('employees.show', $employee) }}">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $employees->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

