<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Http\Requests\ReverseVoucherRequest;
use App\Modules\Accounting\Http\Requests\VoucherIndexRequest;
use App\Modules\Accounting\Models\Voucher;
use App\Modules\Accounting\Services\ReversalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function index(VoucherIndexRequest $request): View
    {
        $q = $request->validated();

        $vouchers = Voucher::query()
            ->when($q['voucher_type'] ?? null, fn ($qq, $type) => $qq->where('voucher_type', $type))
            ->when($q['status'] ?? null, fn ($qq, $status) => $qq->where('status', $status))
            ->when($q['from'] ?? null, fn ($qq, $from) => $qq->whereDate('voucher_date', '>=', $from))
            ->when($q['to'] ?? null, fn ($qq, $to) => $qq->whereDate('voucher_date', '<=', $to))
            ->when($q['q'] ?? null, function ($qq, $search) {
                $qq->where('voucher_no', 'like', "%{$search}%");
            })
            ->orderByDesc('voucher_date')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('accounting::vouchers.index', compact('vouchers'));
    }

    public function show(Voucher $voucher): View
    {
        $this->authorize('view', $voucher);

        $voucher->load('journalEntry.lines.account');

        return view('accounting::vouchers.show', compact('voucher'));
    }

    public function reverse(ReverseVoucherRequest $request, Voucher $voucher, ReversalService $reversal): RedirectResponse
    {
        $this->authorize('reverse', $voucher);

        $reversal->reverse($voucher, $request->validated('reason'));

        return redirect()->route('accounting.vouchers.show', $voucher);
    }
}

