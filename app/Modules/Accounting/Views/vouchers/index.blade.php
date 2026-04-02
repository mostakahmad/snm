<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Voucher Register</h2>
            <div class="text-sm text-gray-500">Accounting</div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form class="grid grid-cols-1 md:grid-cols-6 gap-3" method="GET" action="{{ route('accounting.vouchers.index') }}">
                        <div class="md:col-span-2">
                            <x-text-input name="q" type="text" class="block w-full" placeholder="Search voucher no..." :value="request('q')" />
                        </div>
                        <div>
                            <select name="voucher_type" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All types</option>
                                @foreach(['receipt','payment','journal','contra'] as $t)
                                    <option value="{{ $t }}" @selected(request('voucher_type')===$t)>{{ ucfirst($t) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All status</option>
                                @foreach(['posted','reversed','void','draft'] as $s)
                                    <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-text-input name="from" type="date" class="block w-full" :value="request('from')" />
                        </div>
                        <div>
                            <x-text-input name="to" type="date" class="block w-full" :value="request('to')" />
                        </div>
                        <div class="md:col-span-6 flex items-center gap-3">
                            <x-primary-button type="submit">Filter</x-primary-button>
                            <a href="{{ route('accounting.vouchers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Reset</a>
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
                                    <th class="py-2">Date</th>
                                    <th class="py-2">Voucher No</th>
                                    <th class="py-2">Type</th>
                                    <th class="py-2">Status</th>
                                    <th class="py-2">Narration</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($vouchers as $voucher)
                                    <tr>
                                        <td class="py-2">{{ $voucher->voucher_date?->format('Y-m-d') }}</td>
                                        <td class="py-2 font-mono">{{ $voucher->voucher_no }}</td>
                                        <td class="py-2">{{ ucfirst($voucher->voucher_type) }}</td>
                                        <td class="py-2">
                                            @if($voucher->status === 'posted')
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-green-100 text-green-700">Posted</span>
                                            @elseif($voucher->status === 'reversed')
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-amber-100 text-amber-800">Reversed</span>
                                            @else
                                                <span class="inline-flex px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">{{ ucfirst($voucher->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-gray-700">{{ \Illuminate\Support\Str::limit($voucher->narration ?? '', 60) }}</td>
                                        <td class="py-2 text-right">
                                            <a class="text-indigo-700 hover:text-indigo-900" href="{{ route('accounting.vouchers.show', $voucher) }}">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $vouchers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

