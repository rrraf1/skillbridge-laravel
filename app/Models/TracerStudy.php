<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TracerStudy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
        'full_name',
        'major',
        'graduation_year',
        'employment_status',
        'company_name',
        'role',
        'monthly_salary',
        'feedback_for_school',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'monthly_salary' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(SchoolProfile::class, 'school_id');
    }
}