<?php

namespace App\Modules\Accounting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountGroup extends Model
{
    protected $fillable = [
        'name',
        'code',
        'type',
        'parent_id',
    ];

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }
}

