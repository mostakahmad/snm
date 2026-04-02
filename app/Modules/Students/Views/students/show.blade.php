<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $student->name }}</h2>
                <div class="text-sm text-gray-500 font-mono">{{ $student->student_uid }}</div>
            </div>
            <div class="flex items-center gap-3">
                @can('students.student.update')
                    <a href="{{ route('students.edit', $student) }}" class="text-sm text-indigo-700 hover:text-indigo-900">Edit</a>
                @endcan

                @can('students.student.activate')
                    @if($student->is_active)
                        <form method="POST" action="{{ route('students.deactivate', $student) }}">
                            @csrf
                            <x-secondary-button type="submit">Deactivate</x-secondary-button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('students.activate', $student) }}">
                            @csrf
                            <x-primary-button type="submit">Activate</x-primary-button>
                        </form>
                    @endif
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Status</div>
                        @if($student->is_active)
                            <div class="mt-1 inline-flex px-2 py-1 rounded text-xs bg-green-100 text-green-700">Active</div>
                        @else
                            <div class="mt-1 inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Inactive</div>
                        @endif
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">DOB</div>
                        <div class="mt-1">{{ $student->dob?->format('Y-m-d') ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Gender</div>
                        <div class="mt-1">{{ $student->gender ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-semibold">Guardians</div>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Name</th>
                                    <th class="py-2">Phone</th>
                                    <th class="py-2">Relation</th>
                                    <th class="py-2">Primary</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($student->guardians as $guardian)
                                    <tr>
                                        <td class="py-2">{{ $guardian->name }}</td>
                                        <td class="py-2">{{ $guardian->phone ?? '—' }}</td>
                                        <td class="py-2">{{ $guardian->pivot->relation ?? '—' }}</td>
                                        <td class="py-2">
                                            @if($guardian->pivot->is_primary)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-indigo-100 text-indigo-700">Yes</span>
                                            @else
                                                <span class="text-gray-500">No</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-2 text-gray-500" colspan="4">No guardians linked yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

