<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Income Statement (Surplus/Deficit)</h2>
            <div class="text-sm text-gray-500">Accounting</div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form class="grid grid-cols-1 md:grid-cols-5 gap-3" method="GET" action="{{ route('accounting.reports.income_statement') }}">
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
                            <a href="{{ route('accounting.reports.income_statement') }}" class="text-sm text-gray-600 hover:text-gray-900">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="font-semibold">Income</div>
                        <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-600">
                                        <th class="py-2">Code</th>
                                        <th class="py-2">Account</th>
                                        <th class="py-2 text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @forelse($incomeRows as $row)
                                        <tr>
                                            <td class="py-2 font-mono">{{ $row->account_code }}</td>
                                            <td class="py-2">{{ $row->account_name }}</td>
                                            <td class="py-2 text-right">{{ number_format((float) $row->net, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td class="py-2 text-gray-500" colspan="3">No income entries.</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="border-t">
                                    <tr>
                                        <th class="py-2 text-right" colspan="2">Total Income</th>
                                        <th class="py-2 text-right">{{ number_format((float) $totalIncome, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="font-semibold">Expenses</div>
                        <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-gray-600">
                                        <th class="py-2">Code</th>
                                        <th class="py-2">Account</th>
                                        <th class="py-2 text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @forelse($expenseRows as $row)
                                        <tr>
                                            <td class="py-2 font-mono">{{ $row->account_code }}</td>
                                            <td class="py-2">{{ $row->account_name }}</td>
                                            <td class="py-2 text-right">{{ number_format((float) $row->net, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td class="py-2 text-gray-500" colspan="3">No expense entries.</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="border-t">
                                    <tr>
                                        <th class="py-2 text-right" colspan="2">Total Expenses</th>
                                        <th class="py-2 text-right">{{ number_format((float) $totalExpense, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex items-center justify-between">
                    <div class="font-semibold">Result</div>
                    <div class="text-lg">
                        @if($surplus >= 0)
                            <span class="text-green-700 font-semibold">Surplus</span>
                        @else
                            <span class="text-red-700 font-semibold">Deficit</span>
                        @endif
                        <span class="font-mono ms-2">{{ number_format((float) $surplus, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

