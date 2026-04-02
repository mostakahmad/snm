<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Trial Balance</h2>
            <div class="text-sm text-gray-500">Accounting</div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form class="grid grid-cols-1 md:grid-cols-5 gap-3" method="GET" action="{{ route('accounting.reports.trial_balance') }}">
                        <div>
                            <label class="text-sm text-gray-600">From</label>
                            <x-text-input name="from" type="date" class="mt-1 block w-full" :value="request('from', $from)" />
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">To</label>
                            <x-text-input name="to" type="date" class="mt-1 block w-full" :value="request('to', $to)" />
                        </div>
                        <div class="flex items-end gap-3 md:col-span-3">
                            <x-primary-button type="submit">Filter</x-primary-button>
                            <a href="{{ route('accounting.reports.trial_balance') }}" class="text-sm text-gray-600 hover:text-gray-900">Reset</a>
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
                                    <th class="py-2">Type</th>
                                    <th class="py-2">Code</th>
                                    <th class="py-2">Account</th>
                                    <th class="py-2">Debit</th>
                                    <th class="py-2">Credit</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($rows as $row)
                                    <tr>
                                        <td class="py-2">{{ ucfirst($row->group_type) }}</td>
                                        <td class="py-2 font-mono">{{ $row->account_code }}</td>
                                        <td class="py-2">{{ $row->account_name }}</td>
                                        <td class="py-2">{{ number_format((float) $row->debit_total, 2) }}</td>
                                        <td class="py-2">{{ number_format((float) $row->credit_total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-t">
                                <tr>
                                    <th class="py-2 text-right" colspan="3">Totals</th>
                                    <th class="py-2">{{ number_format((float) $totalDebit, 2) }}</th>
                                    <th class="py-2">{{ number_format((float) $totalCredit, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-3 text-sm text-gray-600">
                        Balanced:
                        @if(number_format((float) $totalDebit, 2) === number_format((float) $totalCredit, 2))
                            <span class="font-semibold text-green-700">Yes</span>
                        @else
                            <span class="font-semibold text-red-700">No</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

