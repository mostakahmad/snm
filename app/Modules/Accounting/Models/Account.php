<?php

namespace App\Modules\Accounting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    protected $fillable = [
        'account_group_id',
        'name',
        'code',
        'is_active',
        'requires_fund',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'requires_fund' => 'boolean',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(AccountGroup::class, 'account_group_id');
    }
}

