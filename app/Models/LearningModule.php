<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'description',
        'major',
        'skill',
        'points_xp_total',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'points_xp_total' => 'integer',
            'order_index' => 'integer',
        ];
    }

    public function missions(): HasMany
    {
        return $this->hasMany(LearningMission::class, 'module_id')->orderBy('order_index');
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(UserMissionProgress::class, 'module_id');
    }
}