<?php

namespace App\Modules\Fees\Models;

use App\Modules\Accounting\Models\Account;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeCategory extends Model
{
    protected $fillable = [
        'code',
        'name',
        'is_recurring',
        'default_amount',
        'income_account_id',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_recurring' => 'boolean',
            'default_amount' => 'decimal:2',
        ];
    }

    public function incomeAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'income_account_id');
    }
}
