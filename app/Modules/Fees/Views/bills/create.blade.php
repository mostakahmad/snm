<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Fee Bill</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('fees.bills.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm text-gray-600">Student</label>
                    <select name="student_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->student_uid }} — {{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Guardian (optional)</label>
                    <select name="guardian_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">—</option>
                        @foreach($guardians as $g)
                            <option value="{{ $g->id }}">{{ $g->guardian_uid }} — {{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-600">Bill date</label>
                        <x-text-input type="date" name="bill_date" class="block w-full mt-1" :value="old('bill_date', now()->format('Y-m-d'))" required />
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Period (e.g. 2026-04)</label>
                        <x-text-input name="period_key" class="block w-full mt-1" placeholder="2026-04" :value="old('period_key')" />
                    </div>
                </div>

                <div class="font-semibold text-sm text-gray-700">Line items</div>
                @for($i = 0; $i < 5; $i++)
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-2 border-b pb-2">
                        <select name="items[{{ $i }}][fee_category_id]" class="rounded-md border-gray-300 text-sm">
                            <option value="">—</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->name }}</option>
                            @endforeach
                        </select>
                        <x-text-input name="items[{{ $i }}][amount]" type="number" step="0.01" placeholder="Amount" class="text-sm" />
                        <x-text-input name="items[{{ $i }}][waiver_amount]" type="number" step="0.01" placeholder="Waiver" class="text-sm" />
                        <x-text-input name="items[{{ $i }}][fine_amount]" type="number" step="0.01" placeholder="Fine" class="text-sm" />
                        <x-text-input name="items[{{ $i }}][description]" placeholder="Note" class="text-sm" />
                    </div>
                @endfor

                <x-primary-button type="submit">Save draft</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
