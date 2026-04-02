<?php

namespace App\Modules\Accounting\Policies;

use App\Models\User;
use App\Modules\Accounting\Models\Voucher;

class VoucherPolicy
{
    public function view(User $user, Voucher $voucher): bool
    {
        return $user->can('accounting.voucher.view');
    }

    public function reverse(User $user, Voucher $voucher): bool
    {
        return $user->can('accounting.voucher.reverse') && $voucher->status === 'posted';
    }
}

