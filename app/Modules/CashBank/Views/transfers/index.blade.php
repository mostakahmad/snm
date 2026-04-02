<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transfers</h2>
            <a href="{{ route('cashbank.transfers.create') }}" class="text-sm text-indigo-700 hover:text-indigo-900">New Transfer</a>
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
                                    <th class="py-2">Date</th>
                                    <th class="py-2">Transfer No</th>
                                    <th class="py-2">From</th>
                                    <th class="py-2">To</th>
                                    <th class="py-2">Amount</th>
                                    <th class="py-2">Voucher</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($transfers as $t)
                                    <tr>
                                        <td class="py-2">{{ $t->transfer_date?->format('Y-m-d') }}</td>
                                        <td class="py-2 font-mono">{{ $t->transfer_no }}</td>
                                        <td class="py-2">
                                            {{ $t->fromCashAccount?->name ?? $t->fromBankAccount?->bank_name ?? '—' }}
                                        </td>
                                        <td class="py-2">
                                            {{ $t->toCashAccount?->name ?? $t->toBankAccount?->bank_name ?? '—' }}
                                        </td>
                                        <td class="py-2">{{ number_format((float) $t->amount, 2) }}</td>
                                        <td class="py-2 font-mono text-xs">
                                            @if($t->voucher_id)
                                                <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('accounting.vouchers.show', $t->voucher_id) }}">
                                                    {{ $t->voucher?->voucher_no ?? 'View' }}
                                                </a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $transfers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

