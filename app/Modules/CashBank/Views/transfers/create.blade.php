<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Transfer</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('cashbank.transfers.store') }}" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="transfer_date" value="Transfer Date" />
                                <x-text-input id="transfer_date" name="transfer_date" type="date" class="mt-1 block w-full" :value="old('transfer_date', now()->format('Y-m-d'))" required />
                                <x-input-error class="mt-2" :messages="$errors->get('transfer_date')" />
                            </div>
                            <div>
                                <x-input-label for="amount" value="Amount" />
                                <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" :value="old('amount')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="font-semibold text-sm text-gray-700">From (choose one)</div>
                                <div class="mt-2 space-y-2">
                                    <div>
                                        <label class="text-sm text-gray-600">From Cash</label>
                                        <select name="from_cash_account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">—</option>
                                            @foreach($cashAccounts as $c)
                                                <option value="{{ $c->id }}" @selected(old('from_cash_account_id')==$c->id)>{{ $c->code }} — {{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">From Bank</label>
                                        <select name="from_bank_account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">—</option>
                                            @foreach($bankAccounts as $b)
                                                <option value="{{ $b->id }}" @selected(old('from_bank_account_id')==$b->id)>{{ $b->bank_name }} — {{ $b->account_no }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="font-semibold text-sm text-gray-700">To (choose one)</div>
                                <div class="mt-2 space-y-2">
                                    <div>
                                        <label class="text-sm text-gray-600">To Cash</label>
                                        <select name="to_cash_account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">—</option>
                                            @foreach($cashAccounts as $c)
                                                <option value="{{ $c->id }}" @selected(old('to_cash_account_id')==$c->id)>{{ $c->code }} — {{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">To Bank</label>
                                        <select name="to_bank_account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">—</option>
                                            @foreach($bankAccounts as $b)
                                                <option value="{{ $b->id }}" @selected(old('to_bank_account_id')==$b->id)>{{ $b->bank_name }} — {{ $b->account_no }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="reference_no" value="Reference No (optional)" />
                                <x-text-input id="reference_no" name="reference_no" type="text" class="mt-1 block w-full" :value="old('reference_no')" />
                            </div>
                            <div>
                                <x-input-label for="remarks" value="Remarks (optional)" />
                                <x-text-input id="remarks" name="remarks" type="text" class="mt-1 block w-full" :value="old('remarks')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>Create Transfer</x-primary-button>
                            <a href="{{ route('cashbank.transfers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

