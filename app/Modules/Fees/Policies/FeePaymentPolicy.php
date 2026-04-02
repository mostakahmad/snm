<?php

namespace App\Modules\Fees\Policies;

use App\Models\User;
use App\Modules\Fees\Models\FeePayment;

class FeePaymentPolicy
{
    public function reverse(User $user, FeePayment $payment): bool
    {
        return $user->can('fees.payment.reverse') && $payment->status === 'posted';
    }
}
