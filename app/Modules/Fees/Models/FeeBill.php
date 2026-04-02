<?php

namespace App\Modules\Fees\Models;

use App\Modules\Guardians\Models\Guardian;
use App\Modules\Students\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeBill extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'bill_no',
        'student_id',
        'guardian_id',
        'bill_date',
        'period_key',
        'status',
        'subtotal',
        'waiver_total',
        'fine_total',
        'net_total',
        'paid_total',
        'due_total',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'bill_date' => 'date',
            'subtotal' => 'decimal:2',
            'waiver_total' => 'decimal:2',
            'fine_total' => 'decimal:2',
            'net_total' => 'decimal:2',
            'paid_total' => 'decimal:2',
            'due_total' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FeeBillItem::class);
    }
}
