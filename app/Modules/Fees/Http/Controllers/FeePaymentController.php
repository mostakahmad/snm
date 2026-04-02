<?php

namespace App\Modules\Fees\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Models\CashAccount;
use App\Modules\Fees\Http\Requests\StoreFeePaymentRequest;
use App\Modules\Fees\Models\FeeBill;
use App\Modules\Fees\Models\FeePayment;
use App\Modules\Fees\Services\FeePaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeePaymentController extends Controller
{
    public function __construct(private readonly FeePaymentService $payments)
    {
    }

    public function create(Request $request): RedirectResponse|View
    {
        if (! $request->filled('bill_id')) {
            return redirect()
                ->route('fees.bills.index')
                ->with('warning', 'Open a bill and use “Collect payment” to record a fee receipt.');
        }

        $bill = FeeBill::query()
            ->with(['items.category', 'student'])
            ->findOrFail((int) $request->get('bill_id'));

        abort_unless(in_array($bill->status, ['issued', 'partially_paid'], true), 403);

        $cashAccounts = CashAccount::query()->where('is_active', true)->orderBy('code')->get();
        $bankAccounts = BankAccount::query()->where('is_active', true)->orderBy('bank_name')->get();

        return view('fees::payments.create', compact('cashAccounts', 'bankAccounts', 'bill'));
    }

    public function store(StoreFeePaymentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['allocations'] = collect($data['allocations'] ?? [])
            ->filter(fn (array $a): bool => bccomp((string) ($a['amount'] ?? 0), '0', 2) > 0)
            ->values()
            ->all();

        $payment = $this->payments->recordPayment($data);

        return redirect()->route('fees.payments.show', $payment);
    }

    public function show(FeePayment $payment): View
    {
        $payment->load(['student', 'guardian', 'cashAccount', 'bankAccount', 'voucher']);

        return view('fees::payments.show', compact('payment'));
    }

    public function reverse(Request $request, FeePayment $payment): RedirectResponse
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);
        $this->authorize('reverse', $payment);

        $this->payments->reversePayment($payment, $request->input('reason'));

        return redirect()->route('fees.payments.show', $payment);
    }
}

