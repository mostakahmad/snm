<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Chart of Accounts</h2>
            <div class="text-sm text-gray-500">Accounting</div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @can('accounting.coa.manage')
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="font-semibold">New Account Group</div>
                            <form class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-3" method="POST" action="{{ route('accounting.account_groups.store') }}">
                                @csrf
                                <div class="md:col-span-2">
                                    <x-text-input name="name" type="text" class="block w-full" placeholder="e.g., Assets" :value="old('name')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                </div>
                                <div>
                                    <x-text-input name="code" type="text" class="block w-full" placeholder="e.g., AST" :value="old('code')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('code')" />
                                </div>
                                <div>
                                    <select name="type" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach(['asset','liability','equity','income','expense'] as $t)
                                            <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('type')" />
                                </div>
                                <div class="md:col-span-4">
                                    <x-primary-button type="submit">Create Group</x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="font-semibold">New Account</div>
                            <form class="mt-3 grid grid-cols-1 md:grid-cols-6 gap-3" method="POST" action="{{ route('accounting.accounts.store') }}">
                                @csrf
                                <div class="md:col-span-2">
                                    <select name="account_group_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}">{{ $group->code }} — {{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('account_group_id')" />
                                </div>
                                <div class="md:col-span-2">
                                    <x-text-input name="name" type="text" class="block w-full" placeholder="e.g., Cash in Hand" :value="old('name')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                </div>
                                <div class="md:col-span-1">
                                    <x-text-input name="code" type="text" class="block w-full" placeholder="e.g., CASH" :value="old('code')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('code')" />
                                </div>
                                <div class="md:col-span-1 flex items-center gap-3">
                                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" checked>
                                        Active
                                    </label>
                                </div>
                                <div class="md:col-span-2 flex items-center gap-3">
                                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                        <input type="checkbox" name="requires_fund" value="1" class="rounded border-gray-300">
                                        Requires Fund
                                    </label>
                                </div>
                                <div class="md:col-span-4">
                                    <x-primary-button type="submit">Create Account</x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Code</th>
                                    <th class="py-2">Name</th>
                                    <th class="py-2">Group</th>
                                    <th class="py-2">Type</th>
                                    <th class="py-2">Flags</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($accounts as $account)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $account->code }}</td>
                                        <td class="py-2">{{ $account->name }}</td>
                                        <td class="py-2">{{ $account->group?->name }}</td>
                                        <td class="py-2">{{ $account->group?->type }}</td>
                                        <td class="py-2">
                                            @if(! $account->is_active)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">Inactive</span>
                                            @endif
                                            @if($account->requires_fund)
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-amber-100 text-amber-800">Fund</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $accounts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

