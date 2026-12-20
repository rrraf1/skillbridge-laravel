<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
        'major',
        'province',
        'city',
        'skills',
        'bio',
        'employment_status',
        'xp',
        'level',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'xp' => 'integer',
            'level' => 'integer',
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