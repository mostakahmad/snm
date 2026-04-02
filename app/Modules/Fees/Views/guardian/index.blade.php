<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My students — fees</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg divide-y">
                @foreach($students as $student)
                    <a href="{{ route('guardian.fees.student', $student) }}" class="block p-4 hover:bg-gray-50">
                        <div class="font-medium">{{ $student->name }}</div>
                        <div class="text-sm text-gray-500 font-mono">{{ $student->student_uid }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
