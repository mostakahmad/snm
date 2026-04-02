<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bill {{ $bill->bill_no }}</h2>
                <p class="text-sm text-gray-500">{{ $bill->student?->name }} — {{ $bill->status }}</p>
            </div>
            <div class="flex gap-3">
                @can('issue', $bill)
                    <form method="POST" action="{{ route('fees.bills.issue', $bill) }}">@csrf<x-primary-button type="submit">Issue</x-primary-button></form>
                @endcan
                @can('void', $bill)
                    <form method="POST" action="{{ route('fees.bills.void', $bill) }}" onsubmit="return confirm('Void this bill?');">@csrf<x-secondary-button type="submit">Void</x-secondary-button></form>
                @endcan
                @can('fees.payment.create')
                    @if(in_array($bill->status, ['issued','partially_paid'], true))
                        <a href="{{ route('fees.payments.create', ['bill_id' => $bill->id]) }}" class="text-sm text-indigo-700 self-center">Collect payment</a>
                    @endif
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div><span class="text-gray-500">Net</span><div class="font-semibold">{{ number_format((float) $bill->net_total, 2) }}</div></div>
                <div><span class="text-gray-500">Paid</span><div>{{ number_format((float) $bill->paid_total, 2) }}</div></div>
                <div><span class="text-gray-500">Due</span><div class="font-semibold">{{ number_format((float) $bill->due_total, 2) }}</div></div>
                <div><span class="text-gray-500">Date</span><div>{{ $bill->bill_date?->format('Y-m-d') }}</div></div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-600">
                            <th class="py-2">Category</th>
                            <th class="py-2 text-right">Amount</th>
                            <th class="py-2 text-right">Waiver</th>
                            <th class="py-2 text-right">Fine</th>
                            <th class="py-2 text-right">Net</th>
                            <th class="py-2 text-right">Paid</th>
                            <th class="py-2 text-right">Due</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($bill->items as $item)
                            <tr>
                                <td class="py-2">{{ $item->category?->name }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $item->amount, 2) }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $item->waiver_amount, 2) }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $item->fine_amount, 2) }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $item->net_amount, 2) }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $item->paid_amount, 2) }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $item->dueRemaining(), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
