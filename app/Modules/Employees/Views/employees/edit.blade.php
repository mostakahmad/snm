<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Employee</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="name" value="Employee Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $employee->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="type" value="Type" />
                                <x-text-input id="type" name="type" type="text" class="mt-1 block w-full" :value="old('type', $employee->type)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('type')" />
                            </div>
                            <div>
                                <x-input-label for="joined_on" value="Joining Date" />
                                <x-text-input id="joined_on" name="joined_on" type="date" class="mt-1 block w-full" :value="old('joined_on', optional($employee->joined_on)->format('Y-m-d'))" />
                                <x-input-error class="mt-2" :messages="$errors->get('joined_on')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="phone" value="Phone" />
                                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $employee->phone)" />
                                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                            </div>
                            <div>
                                <x-input-label for="email" value="Email (optional)" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $employee->email)" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="address" value="Address" />
                            <textarea id="address" name="address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="3">{{ old('address', $employee->address) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="base_salary" value="Base Salary" />
                                <x-text-input id="base_salary" name="base_salary" type="number" step="0.01" class="mt-1 block w-full" :value="old('base_salary', $employee->salaryStructure?->base_salary)" />
                                <x-input-error class="mt-2" :messages="$errors->get('base_salary')" />
                            </div>
                            <div>
                                <x-input-label for="allowances_total" value="Allowances Total" />
                                <x-text-input id="allowances_total" name="allowances_total" type="number" step="0.01" class="mt-1 block w-full" :value="old('allowances_total', $employee->salaryStructure?->allowances_total)" />
                                <x-input-error class="mt-2" :messages="$errors->get('allowances_total')" />
                            </div>
                            <div>
                                <x-input-label for="deductions_total" value="Deductions Total" />
                                <x-text-input id="deductions_total" name="deductions_total" type="number" step="0.01" class="mt-1 block w-full" :value="old('deductions_total', $employee->salaryStructure?->deductions_total)" />
                                <x-input-error class="mt-2" :messages="$errors->get('deductions_total')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $employee->is_active))>
                                <span class="text-sm text-gray-700">Active</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>Update</x-primary-button>
                            <a href="{{ route('employees.show', $employee) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

