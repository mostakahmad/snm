<?php

namespace App\Modules\Fees\Services;

use App\Modules\Accounting\Models\Account;
use App\Modules\Accounting\Services\ChartOfAccountsService;
use App\Modules\Fees\Models\FeeCategory;

class FeeCategoryDefaultsService
{
    public function __construct(private readonly ChartOfAccountsService $coa)
    {
    }

    public function ensureDefaults(): void
    {
        $this->coa->seedDefaultCoaIfEmpty();

        $feeInc = Account::query()->where('code', 'FEE_INC')->first();
        if (! $feeInc) {
            return;
        }

        $rows = [
            ['code' => 'ADM', 'name' => 'Admission Fee', 'is_recurring' => false, 'sort' => 10],
            ['code' => 'MON', 'name' => 'Monthly Tuition', 'is_recurring' => true, 'sort' => 20],
            ['code' => 'EXM', 'name' => 'Exam Fee', 'is_recurring' => false, 'sort' => 30],
            ['code' => 'HST', 'name' => 'Hostel Fee', 'is_recurring' => true, 'sort' => 40],
            ['code' => 'TRN', 'name' => 'Transport Fee', 'is_recurring' => true, 'sort' => 50],
            ['code' => 'MSC', 'name' => 'Miscellaneous', 'is_recurring' => false, 'sort' => 90],
        ];

        foreach ($rows as $row) {
            FeeCategory::query()->firstOrCreate(
                ['code' => $row['code']],
                [
                    'name' => $row['name'],
                    'is_recurring' => $row['is_recurring'],
                    'income_account_id' => $feeInc->id,
                    'sort_order' => $row['sort'],
                ],
            );
        }
    }
}
