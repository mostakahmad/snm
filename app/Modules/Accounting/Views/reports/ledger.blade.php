<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ledger</h2>
                <div class="text-sm text-gray-500">
                    {{ $account->code }} — {{ $account->name }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form class="grid grid-cols-1 md:grid-cols-5 gap-3" method="GET" action="{{ route('accounting.reports.ledger') }}">
                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-600">Account</label>
                            <select name="account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="{{ $account->id }}">{{ $account->code }} — {{ $account->name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">From</label>
                            <x-text-input name="from" type="date" class="mt-1 block w-full" :value="request('from', $from)" />
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">To</label>
                            <x-text-input name="to" type="date" class="mt-1 block w-full" :value="request('to', $to)" />
                        </div>
                        <div class="flex items-end gap-3">
                            <x-primary-button type="submit">Filter</x-primary-button>
                            <a href="{{ route('accounting.reports.ledger', ['account_id' => $account->id]) }}" class="text-sm text-gray-600 hover:text-gray-900">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-sm text-gray-600">
                        Opening balance before period:
                        <span class="font-semibold">{{ number_format($openingBalance, 2) }}</span>
                    </div>

                    <div class="mt-3 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Date</th>
                                    <th class="py-2">Voucher</th>
                                    <th class="py-2">Narration</th>
                                    <th class="py-2">Debit</th>
                                    <th class="py-2">Credit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($lines as $line)
                                    <tr>
                                        <td class="py-2">{{ \Illuminate\Support\Carbon::parse($line->entry_date)->format('Y-m-d') }}</td>
                                        <td class="py-2 font-mono">
                                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('accounting.vouchers.show', ['voucher' => $line->voucher_id]) }}">
                                                {{ $line->voucher_no }}
                                            </a>
                                        </td>
                                        <td class="py-2 text-gray-700">{{ $line->voucher_narration ?? $line->narration ?? '—' }}</td>
                                        <td class="py-2">{{ number_format((float) $line->debit, 2) }}</td>
                                        <td class="py-2">{{ number_format((float) $line->credit, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-2 text-gray-500" colspan="5">No entries.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $lines->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

