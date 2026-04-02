<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Fee Categories</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('fees.categories.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3">
                    @csrf
                    <x-text-input name="code" placeholder="Code" class="block w-full" :value="old('code')" required />
                    <x-text-input name="name" placeholder="Name" class="block w-full" :value="old('name')" required />
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_recurring" value="1"> Recurring</label>
                    <x-text-input name="default_amount" type="number" step="0.01" placeholder="Default amt" class="block w-full" />
                    <select name="income_account_id" class="rounded-md border-gray-300 shadow-sm w-full">
                        @foreach($accounts as $a)
                            <option value="{{ $a->id }}">{{ $a->code }} — {{ $a->name }}</option>
                        @endforeach
                    </select>
                    <x-primary-button type="submit">Add</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-600">
                            <th class="py-2">Code</th>
                            <th class="py-2">Name</th>
                            <th class="py-2">Income account</th>
                            <th class="py-2">Recurring</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($categories as $c)
                            <tr>
                                <td class="py-2 font-mono">{{ $c->code }}</td>
                                <td class="py-2">{{ $c->name }}</td>
                                <td class="py-2 text-xs">{{ $c->incomeAccount?->code }}</td>
                                <td class="py-2">{{ $c->is_recurring ? 'Yes' : 'No' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $categories->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
