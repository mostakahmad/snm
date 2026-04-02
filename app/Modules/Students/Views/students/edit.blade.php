<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Student</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="name" value="Student Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $student->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="dob" value="Date of Birth" />
                                <x-text-input id="dob" name="dob" type="date" class="mt-1 block w-full" :value="old('dob', optional($student->dob)->format('Y-m-d'))" />
                                <x-input-error class="mt-2" :messages="$errors->get('dob')" />
                            </div>
                            <div>
                                <x-input-label for="gender" value="Gender" />
                                <x-text-input id="gender" name="gender" type="text" class="mt-1 block w-full" :value="old('gender', $student->gender)" />
                                <x-input-error class="mt-2" :messages="$errors->get('gender')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked(old('is_active', $student->is_active))>
                                <span class="text-sm text-gray-700">Active</span>
                            </label>
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="is_boarding" value="1" class="rounded border-gray-300" @checked(old('is_boarding', $student->is_boarding))>
                                <span class="text-sm text-gray-700">Boarding</span>
                            </label>
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="uses_transport" value="1" class="rounded border-gray-300" @checked(old('uses_transport', $student->uses_transport))>
                                <span class="text-sm text-gray-700">Uses Transport</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>Update</x-primary-button>
                            <a href="{{ route('students.show', $student) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

