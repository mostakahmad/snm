<?php

namespace App\Modules\Accounting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Http\Requests\StoreAccountGroupRequest;
use App\Modules\Accounting\Http\Requests\StoreAccountRequest;
use App\Modules\Accounting\Models\Account;
use App\Modules\Accounting\Models\AccountGroup;
use App\Modules\Accounting\Services\ChartOfAccountsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChartOfAccountsController extends Controller
{
    public function __construct(private readonly ChartOfAccountsService $coa)
    {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Account::class);

        $this->coa->seedDefaultCoaIfEmpty();

        $groups = AccountGroup::query()
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $accounts = Account::query()
            ->with('group')
            ->orderBy('code')
            ->paginate(30);

        return view('accounting::accounts.index', compact('groups', 'accounts'));
    }

    public function storeGroup(StoreAccountGroupRequest $request): RedirectResponse
    {
        $this->coa->createGroup($request->validated());

        return back();
    }

    public function storeAccount(StoreAccountRequest $request): RedirectResponse
    {
        $this->coa->createAccount($request->validated());

        return back();
    }
}

