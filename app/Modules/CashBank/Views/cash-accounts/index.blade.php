<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cash Accounts</h2>
            <div class="text-sm text-gray-500">Cash & Bank</div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-semibold">New Cash Account</div>
                    <form class="mt-3 grid grid-cols-1 md:grid-cols-6 gap-3" method="POST" action="{{ route('cashbank.cash_accounts.store') }}">
                        @csrf
                        <div class="md:col-span-2">
                            <x-text-input name="name" type="text" class="block w-full" placeholder="e.g., Main Cash" :value="old('name')" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>
                        <div>
                            <x-text-input name="code" type="text" class="block w-full" placeholder="e.g., CASH_MAIN" :value="old('code')" />
                            <x-input-error class="mt-2" :messages="$errors->get('code')" />
                        </div>
                        <div class="md:col-span-2">
                            <select name="account_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($accounts as $a)
                                    <option value="{{ $a->id }}">{{ $a->code }} — {{ $a->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('account_id')" />
                        </div>
                        <div>
                            <x-text-input name="opening_balance" type="number" step="0.01" class="block w-full" placeholder="Opening" :value="old('opening_balance')" />
                        </div>
                        <div class="md:col-span-6">
                            <x-primary-button type="submit">Create</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Code</th>
                                    <th class="py-2">Name</th>
                                    <th class="py-2">Ledger Account</th>
                                    <th class="py-2">Opening</th>
                                    <th class="py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($cashAccounts as $c)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $c->code }}</td>
                                        <td class="py-2">{{ $c->name }}</td>
                                        <td class="py-2 font-mono text-xs text-gray-600">{{ $c->account?->code }} — {{ $c->account?->name }}</td>
                                        <td class="py-2">{{ number_format((float) $c->opening_balance, 2) }}</td>
                                        <td class="py-2">
                                            @if($c->is_active)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-green-100 text-green-700">Active</span>
                                            @else
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $cashAccounts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

