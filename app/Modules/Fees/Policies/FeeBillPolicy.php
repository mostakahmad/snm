<?php

namespace App\Modules\Fees\Policies;

use App\Models\User;
use App\Modules\Fees\Models\FeeBill;

class FeeBillPolicy
{
    public function issue(User $user, FeeBill $bill): bool
    {
        return $user->can('fees.bill.issue') && $bill->status === 'draft';
    }

    public function void(User $user, FeeBill $bill): bool
    {
        return $user->can('fees.bill.void')
            && in_array($bill->status, ['draft', 'issued'], true)
            && bccomp((string) $bill->paid_total, '0', 2) === 0;
    }
}
