<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Collect fee — {{ $bill->bill_no }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('fees.payments.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <input type="hidden" name="student_id" value="{{ $bill->student_id }}">
                <input type="hidden" name="guardian_id" value="{{ $bill->guardian_id }}">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-600">Paid on</label>
                        <x-text-input type="date" name="paid_on" class="block w-full mt-1" :value="old('paid_on', now()->format('Y-m-d'))" required />
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Total amount received</label>
                        <x-text-input type="number" step="0.01" name="amount" class="block w-full mt-1" required />
                    </div>
                </div>

                <div>
                    <label class="text-sm text-gray-600">Payment method</label>
                    <select name="payment_method" class="mt-1 block w-full rounded-md border-gray-300" required>
                        <option value="cash">Cash</option>
                        <option value="bank">Bank</option>
                        <option value="mobile">Mobile banking</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-600">Cash account</label>
                        <select name="cash_account_id" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">—</option>
                            @foreach($cashAccounts as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Bank account</label>
                        <select name="bank_account_id" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">—</option>
                            @foreach($bankAccounts as $b)
                                <option value="{{ $b->id }}">{{ $b->bank_name }} — {{ $b->account_no }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <x-text-input name="reference_no" placeholder="Reference / transaction ID" class="block w-full" />

                <div class="font-semibold text-sm">Allocate to bill lines (remainder posts as advance to ADV_REC)</div>
                @foreach($bill->items as $idx => $item)
                    @php($due = $item->dueRemaining())
                    @if(bccomp($due, '0', 2) > 0)
                        <div class="flex gap-2 items-center">
                            <span class="text-sm flex-1">{{ $item->category?->name }} — due {{ number_format((float) $due, 2) }}</span>
                            <input type="hidden" name="allocations[{{ $idx }}][fee_bill_item_id]" value="{{ $item->id }}">
                            <x-text-input type="number" step="0.01" name="allocations[{{ $idx }}][amount]" class="w-32" placeholder="0" max="{{ $due }}" value="" />
                        </div>
                    @endif
                @endforeach

                <x-text-input name="narration" placeholder="Narration (optional)" class="block w-full" />

                <x-primary-button type="submit">Post receipt</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
