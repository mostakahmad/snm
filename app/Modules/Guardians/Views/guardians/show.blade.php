<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $guardian->name }}</h2>
                <div class="text-sm text-gray-500 font-mono">{{ $guardian->guardian_uid }}</div>
            </div>
            @can('guardians.guardian.update')
                <a href="{{ route('guardians.edit', $guardian) }}" class="text-sm text-indigo-700 hover:text-indigo-900">Edit</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Phone</div>
                        <div class="mt-1">{{ $guardian->phone ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Email</div>
                        <div class="mt-1">{{ $guardian->email ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">User Link</div>
                        <div class="mt-1">{{ $guardian->user_id ? "User #{$guardian->user_id}" : '—' }}</div>
                    </div>
                    <div class="md:col-span-3">
                        <div class="text-sm text-gray-500">Address</div>
                        <div class="mt-1 whitespace-pre-line">{{ $guardian->address ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <div class="font-semibold">Linked Students</div>
                        @can('guardians.guardian.link_student')
                            <div class="text-sm text-gray-500">Link by Student UID</div>
                        @endcan
                    </div>

                    @can('guardians.guardian.link_student')
                        <form class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-3" method="POST" action="{{ route('guardians.link_student', $guardian) }}">
                            @csrf
                            <div class="md:col-span-2">
                                <x-text-input name="student_uid" type="text" class="block w-full" placeholder="e.g., STD-2604-AB12CD34" :value="old('student_uid')" />
                                <x-input-error class="mt-2" :messages="$errors->get('student_uid')" />
                            </div>
                            <div>
                                <x-text-input name="relation" type="text" class="block w-full" placeholder="father/mother/other" :value="old('relation')" />
                                <x-input-error class="mt-2" :messages="$errors->get('relation')" />
                            </div>
                            <div class="flex items-center gap-3">
                                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                    <input type="checkbox" name="is_primary" value="1" class="rounded border-gray-300">
                                    Primary
                                </label>
                                <x-primary-button type="submit">Link</x-primary-button>
                            </div>
                        </form>
                    @endcan

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Student UID</th>
                                    <th class="py-2">Student Name</th>
                                    <th class="py-2">Relation</th>
                                    <th class="py-2">Primary</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($guardian->students as $student)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $student->student_uid }}</td>
                                        <td class="py-2">{{ $student->name }}</td>
                                        <td class="py-2">{{ $student->pivot->relation ?? '—' }}</td>
                                        <td class="py-2">
                                            @if($student->pivot->is_primary)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-indigo-100 text-indigo-700">Yes</span>
                                            @else
                                                <span class="text-gray-500">No</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-right">
                                            @can('guardians.guardian.link_student')
                                                <form method="POST" action="{{ route('guardians.unlink_student', $guardian) }}">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800">Unlink</button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-2 text-gray-500" colspan="5">No students linked yet.</td>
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

