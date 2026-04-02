<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Voucher {{ $voucher->voucher_no }}</h2>
                <div class="text-sm text-gray-500">
                    {{ ucfirst($voucher->voucher_type) }} • {{ $voucher->voucher_date?->format('Y-m-d') }}
                </div>
            </div>
            <div class="flex items-center gap-3">
                @can('accounting.voucher.reverse')
                    @if($voucher->status === 'posted')
                        <form method="POST" action="{{ route('accounting.vouchers.reverse', $voucher) }}" class="flex items-center gap-2">
                            @csrf
                            <x-text-input name="reason" type="text" class="block w-64" placeholder="Reversal reason (optional)" />
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">Reverse</button>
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
                        <div class="mt-1">{{ ucfirst($voucher->status) }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Source</div>
                        <div class="mt-1">{{ $voucher->source_module ?? 'manual' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Posted</div>
                        <div class="mt-1">{{ $voucher->posted_at?->format('Y-m-d H:i') ?? '—' }}</div>
                    </div>
                    <div class="md:col-span-3">
                        <div class="text-sm text-gray-500">Narration</div>
                        <div class="mt-1 whitespace-pre-line">{{ $voucher->narration ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-semibold">Journal Lines</div>
                    <div class="mt-3 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-600">
                                    <th class="py-2">Account</th>
                                    <th class="py-2">Debit</th>
                                    <th class="py-2">Credit</th>
                                    <th class="py-2">Narration</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @php($debitTotal = 0)
                                @php($creditTotal = 0)
                                @foreach(($voucher->journalEntry?->lines ?? collect()) as $line)
                                    @php($debitTotal += (float) $line->debit)
                                    @php($creditTotal += (float) $line->credit)
                                    <tr>
                                        <td class="py-2">
                                            <div class="font-mono text-xs text-gray-500">{{ $line->account?->code }}</div>
                                            <div>{{ $line->account?->name }}</div>
                                        </td>
                                        <td class="py-2">{{ number_format((float) $line->debit, 2) }}</td>
                                        <td class="py-2">{{ number_format((float) $line->credit, 2) }}</td>
                                        <td class="py-2 text-gray-700">{{ $line->narration ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-t">
                                <tr>
                                    <th class="py-2 text-right">Totals</th>
                                    <th class="py-2">{{ number_format($debitTotal, 2) }}</th>
                                    <th class="py-2">{{ number_format($creditTotal, 2) }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

