<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bankbook</h2>
            <div class="text-sm text-gray-500">Journal lines where <code class="text-xs">bank_account_id</code> is set</div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form class="grid grid-cols-1 md:grid-cols-6 gap-3" method="GET" action="{{ route('cashbank.reports.bankbook') }}">
                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-600">Bank account</label>
                            <select name="bank_account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @forelse($bankAccounts as $b)
                                    <option value="{{ $b->id }}" @selected((string)$bankAccountId === (string)$b->id)>{{ $b->bank_name }} — {{ $b->account_no }}</option>
                                @empty
                                    <option value="">No bank accounts</option>
                                @endforelse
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
                        <div class="flex items-end gap-3 md:col-span-2">
                            <x-primary-button type="submit">Filter</x-primary-button>
                            <a href="{{ route('cashbank.reports.bankbook') }}" class="text-sm text-gray-600 hover:text-gray-900">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            @if($bankAccount)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 text-sm">
                        <span class="text-gray-600">Ledger link:</span>
                        <span class="font-mono text-xs">{{ $bankAccount->account?->code }} — {{ $bankAccount->account?->name }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-sm text-gray-600 mb-2">
                        Opening balance (before period / filters):
                        <span class="font-semibold">{{ number_format($openingBalance, 2) }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Date</th>
                                    <th class="py-2">Voucher</th>
                                    <th class="py-2">Narration</th>
                                    <th class="py-2 text-right">Debit</th>
                                    <th class="py-2 text-right">Credit</th>
                                    <th class="py-2 text-right">Balance</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($lines as $line)
                                    <tr>
                                        <td class="py-2 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($line->entry_date)->format('Y-m-d') }}</td>
                                        <td class="py-2 font-mono text-xs">
                                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('accounting.vouchers.show', $line->voucher_id) }}">{{ $line->voucher_no }}</a>
                                        </td>
                                        <td class="py-2 text-gray-700">{{ \Illuminate\Support\Str::limit($line->voucher_narration ?? $line->narration ?? '', 56) }}</td>
                                        <td class="py-2 text-right">{{ number_format((float) $line->debit, 2) }}</td>
                                        <td class="py-2 text-right">{{ number_format((float) $line->credit, 2) }}</td>
                                        <td class="py-2 text-right font-mono">{{ number_format((float) ($line->running_balance ?? 0), 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-4 text-gray-500" colspan="6">No movements. Create a bank account and post transfers or receipts with bank dimensions.</td>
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
