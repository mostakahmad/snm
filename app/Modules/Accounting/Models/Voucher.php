<?php

namespace App\Modules\Accounting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'madrasa_id',
        'branch_id',
        'voucher_no',
        'voucher_type',
        'voucher_date',
        'narration',
        'source_module',
        'source_type',
        'source_id',
        'status',
        'posted_by',
        'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'voucher_date' => 'date',
            'posted_at' => 'datetime',
        ];
    }

    public function journalEntry(): HasOne
    {
        return $this->hasOne(JournalEntry::class);
    }
}

