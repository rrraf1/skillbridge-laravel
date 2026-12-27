<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMissionProgress extends Model
{
    use HasFactory;

    protected $table = 'user_mission_progress';

    protected $fillable = [
        'user_id',
        'module_id',
        'mission_id',
        'progress_type',
        'status',
        'xp_earned',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'xp_earned' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'module_id');
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(LearningMission::class, 'mission_id');
    }
}