<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Owner / Principal Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">This Month</div>
                    <div class="text-2xl font-semibold text-gray-900">Income vs Expense</div>
                    <div class="mt-2 text-gray-600">Reporting cards will be populated once Accounting + Fees/Expenses are enabled.</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Funds</div>
                    <div class="text-2xl font-semibold text-gray-900">Fund Balances</div>
                    <div class="mt-2 text-gray-600">Restricted fund visibility and summaries will appear here.</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Fees</div>
                    <div class="text-2xl font-semibold text-gray-900">Due Trend</div>
                    <div class="mt-2 text-gray-600">Due and collection trends will appear here.</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

