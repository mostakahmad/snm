<?php

namespace App\Modules\Fees\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounting\Models\Account;
use App\Modules\Fees\Http\Requests\StoreFeeCategoryRequest;
use App\Modules\Fees\Models\FeeCategory;
use App\Modules\Fees\Services\FeeCategoryDefaultsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeeCategoryController extends Controller
{
    public function index(FeeCategoryDefaultsService $defaults): View
    {
        $defaults->ensureDefaults();

        $categories = FeeCategory::query()->with('incomeAccount')->orderBy('sort_order')->orderBy('code')->paginate(30);
        $accounts = Account::query()->where('is_active', true)->orderBy('code')->get();

        return view('fees::categories.index', compact('categories', 'accounts'));
    }

    public function store(StoreFeeCategoryRequest $request): RedirectResponse
    {
        FeeCategory::query()->create([
            'code' => strtoupper($request->validated('code')),
            'name' => $request->validated('name'),
            'is_recurring' => (bool) ($request->validated('is_recurring') ?? false),
            'default_amount' => $request->validated('default_amount'),
            'income_account_id' => $request->validated('income_account_id'),
            'sort_order' => $request->validated('sort_order') ?? 0,
        ]);

        return back();
    }
}
