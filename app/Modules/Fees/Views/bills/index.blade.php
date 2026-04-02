<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Fee Bills</h2>
            @can('fees.bill.create')
                <a href="{{ route('fees.bills.create') }}" class="text-sm text-indigo-700">New bill</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('warning'))
                <div class="mb-4 text-sm text-amber-800 bg-amber-50 p-3 rounded">{{ session('warning') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-600">
                            <th class="py-2">Bill No</th>
                            <th class="py-2">Date</th>
                            <th class="py-2">Student</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Due</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($bills as $bill)
                            <tr>
                                <td class="py-2 font-mono">{{ $bill->bill_no }}</td>
                                <td class="py-2">{{ $bill->bill_date?->format('Y-m-d') }}</td>
                                <td class="py-2">{{ $bill->student?->name }}</td>
                                <td class="py-2">{{ $bill->status }}</td>
                                <td class="py-2 text-right">{{ number_format((float) $bill->due_total, 2) }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('fees.bills.show', $bill) }}" class="text-indigo-700">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $bills->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
