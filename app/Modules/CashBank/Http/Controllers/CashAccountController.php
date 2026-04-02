<?php

namespace App\Modules\CashBank\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Models\Account;
use App\Modules\CashBank\Http\Requests\StoreCashAccountRequest;
use App\Modules\CashBank\Models\CashAccount;
use App\Modules\CashBank\Services\CashAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CashAccountController extends Controller
{
    public function index(): View
    {
        $cashAccounts = CashAccount::query()->with('account')->orderBy('code')->paginate(30);
        $accounts = Account::query()->orderBy('code')->get();

        return view('cashbank::cash-accounts.index', compact('cashAccounts', 'accounts'));
    }

    public function store(StoreCashAccountRequest $request, CashAccountService $service): RedirectResponse
    {
        $service->create($request->validated());

        return back();
    }
}

