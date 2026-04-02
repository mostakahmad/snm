<?php

namespace App\Modules\Fees\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Fees\Http\Requests\StoreFeeBillRequest;
use App\Modules\Fees\Models\FeeBill;
use App\Modules\Fees\Models\FeeCategory;
use App\Modules\Fees\Services\FeeBillService;
use App\Modules\Guardians\Models\Guardian;
use App\Modules\Students\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeeBillController extends Controller
{
    public function __construct(private readonly FeeBillService $bills)
    {
    }

    public function index(): View
    {
        $bills = FeeBill::query()
            ->with(['student', 'guardian'])
            ->orderByDesc('bill_date')
            ->orderByDesc('id')
            ->paginate(20);

        return view('fees::bills.index', compact('bills'));
    }

    public function create(): View
    {
        $students = Student::query()->where('is_active', true)->orderBy('name')->get();
        $categories = FeeCategory::query()->orderBy('sort_order')->orderBy('code')->get();
        $guardians = Guardian::query()->orderBy('name')->limit(500)->get();

        return view('fees::bills.create', compact('students', 'categories', 'guardians'));
    }

    public function store(StoreFeeBillRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['items'] = collect($data['items'])
            ->filter(fn (array $row): bool => ! empty($row['fee_category_id']))
            ->values()
            ->all();

        if ($data['items'] === []) {
            return back()->withErrors(['items' => 'Add at least one line item.'])->withInput();
        }

        $bill = $this->bills->createDraft($data);

        return redirect()->route('fees.bills.show', $bill);
    }

    public function show(FeeBill $bill): View
    {
        $bill->load(['items.category', 'student']);

        return view('fees::bills.show', compact('bill'));
    }

    public function issue(FeeBill $bill): RedirectResponse
    {
        $this->authorize('issue', $bill);
        $this->bills->issue($bill);

        return back();
    }

    public function voidBill(FeeBill $bill): RedirectResponse
    {
        $this->authorize('void', $bill);
        $this->bills->voidBill($bill);

        return back();
    }
}
