<?php

namespace App\Modules\CashBank\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Models\Account;
use App\Modules\CashBank\Http\Requests\StoreBankAccountRequest;
use App\Modules\CashBank\Models\BankAccount;
use App\Modules\CashBank\Services\BankAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function index(): View
    {
        $bankAccounts = BankAccount::query()->with('account')->orderBy('bank_name')->paginate(30);
        $accounts = Account::query()->orderBy('code')->get();

        return view('cashbank::bank-accounts.index', compact('bankAccounts', 'accounts'));
    }

    public function store(StoreBankAccountRequest $request, BankAccountService $service): RedirectResponse
    {
        $service->create($request->validated());

        return back();
    }
}

