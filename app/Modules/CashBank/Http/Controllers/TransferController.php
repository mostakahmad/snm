<?php

namespace App\Modules\CashBank\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\CashBank\Http\Requests\StoreTransferRequest;
use App\Modules\CashBank\Models\AccountTransfer;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Models\CashAccount;
use App\Modules\CashBank\Services\TransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function index(): View
    {
        $transfers = AccountTransfer::query()
            ->with(['fromCashAccount', 'fromBankAccount', 'toCashAccount', 'toBankAccount', 'voucher'])
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->paginate(30);

        return view('cashbank::transfers.index', compact('transfers'));
    }

    public function create(): View
    {
        $cashAccounts = CashAccount::query()->where('is_active', true)->orderBy('code')->get();
        $bankAccounts = BankAccount::query()->where('is_active', true)->orderBy('bank_name')->get();

        return view('cashbank::transfers.create', compact('cashAccounts', 'bankAccounts'));
    }

    public function store(StoreTransferRequest $request, TransferService $service): RedirectResponse
    {
        $service->createAndPost($request->validated());

        return redirect()->route('cashbank.transfers.index');
    }
}

