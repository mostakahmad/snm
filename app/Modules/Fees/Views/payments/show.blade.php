<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Receipt {{ $payment->receipt_no }}</h2>
                <p class="text-sm text-gray-500">{{ $payment->student?->name }} — {{ $payment->status }}</p>
            </div>
            @can('reverse', $payment)
                @if($payment->status === 'posted')
                    <form method="POST" action="{{ route('fees.payments.reverse', $payment) }}" class="flex gap-2">
                        @csrf
                        <x-text-input name="reason" placeholder="Reason" class="text-sm" />
                        <x-secondary-button type="submit" onclick="return confirm('Reverse this receipt?');">Reverse</x-secondary-button>
                    </form>
                @endif
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm space-y-2">
                <div class="flex justify-between"><span class="text-gray-500">Amount</span><span class="font-mono font-semibold">{{ number_format((float) $payment->amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Advance</span><span>{{ number_format((float) $payment->advance_amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Method</span><span>{{ $payment->payment_method }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Voucher</span>
                    @if($payment->voucher_id)
                        <a class="text-indigo-700" href="{{ route('accounting.vouchers.show', $payment->voucher_id) }}">{{ $payment->voucher?->voucher_no }}</a>
                    @else
                        —
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
