<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Guardians</h2>
            @can('guardians.guardian.create')
                <a href="{{ route('guardians.create') }}" class="text-sm text-indigo-700 hover:text-indigo-900">New Guardian</a>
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
                                    <th class="py-2">Phone</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($guardians as $guardian)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $guardian->guardian_uid }}</td>
                                        <td class="py-2">{{ $guardian->name }}</td>
                                        <td class="py-2">{{ $guardian->phone ?? '—' }}</td>
                                        <td class="py-2 text-right">
                                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('guardians.show', $guardian) }}">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $guardians->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

