<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningMission extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'description',
        'content_markdown',
        'quiz_data',
        'points_xp',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'quiz_data' => 'array',
            'points_xp' => 'integer',
            'order_index' => 'integer',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'module_id');
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(UserMissionProgress::class, 'mission_id');
    }
}