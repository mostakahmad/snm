<?php

namespace App\Modules\Students\Models;

use App\Modules\Fees\Models\FeeBill;
use App\Modules\Guardians\Models\Guardian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'madrasa_id',
        'branch_id',
        'academic_session_id',
        'student_uid',
        'name',
        'dob',
        'gender',
        'is_active',
        'is_boarding',
        'uses_transport',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'is_active' => 'boolean',
            'is_boarding' => 'boolean',
            'uses_transport' => 'boolean',
        ];
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'guardian_student')
            ->withPivot(['relation', 'is_primary'])
            ->withTimestamps();
    }

    public function feeBills(): HasMany
    {
        return $this->hasMany(FeeBill::class);
    }
}

