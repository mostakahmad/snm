<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Students</h2>
            @can('students.student.create')
                <a href="{{ route('students.create') }}" class="text-sm text-indigo-700 hover:text-indigo-900">New Student</a>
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
                                    <th class="py-2">Status</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($students as $student)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $student->student_uid }}</td>
                                        <td class="py-2">{{ $student->name }}</td>
                                        <td class="py-2">
                                            @if($student->is_active)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-green-100 text-green-700">Active</span>
                                            @else
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-right">
                                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('students.show', $student) }}">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

