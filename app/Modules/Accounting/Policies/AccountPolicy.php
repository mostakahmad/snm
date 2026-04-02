<?php

namespace App\Modules\Accounting\Policies;

use App\Models\User;
use App\Modules\Accounting\Models\Account;

class AccountPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('accounting.coa.view') || $user->can('accounting.coa.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('accounting.coa.manage');
    }
}

