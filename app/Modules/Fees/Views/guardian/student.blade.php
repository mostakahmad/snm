<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $student->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div>
                <h3 class="font-semibold mb-2">Recent bills</h3>
                <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead><tr class="text-left text-gray-600"><th class="py-2">Bill</th><th class="py-2">Date</th><th class="py-2">Status</th><th class="py-2 text-right">Due</th></tr></thead>
                        <tbody class="divide-y">
                            @foreach($bills as $bill)
                                <tr>
                                    <td class="py-2 font-mono">{{ $bill->bill_no }}</td>
                                    <td class="py-2">{{ $bill->bill_date?->format('Y-m-d') }}</td>
                                    <td class="py-2">{{ $bill->status }}</td>
                                    <td class="py-2 text-right">{{ number_format((float) $bill->due_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>
                <h3 class="font-semibold mb-2">Payment history</h3>
                <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead><tr class="text-left text-gray-600"><th class="py-2">Receipt</th><th class="py-2">Date</th><th class="py-2 text-right">Amount</th></tr></thead>
                        <tbody class="divide-y">
                            @foreach($payments as $p)
                                <tr>
                                    <td class="py-2 font-mono">{{ $p->receipt_no }}</td>
                                    <td class="py-2">{{ $p->paid_on?->format('Y-m-d') }}</td>
                                    <td class="py-2 text-right">{{ number_format((float) $p->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
