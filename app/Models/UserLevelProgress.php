<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('user_level_progress')]
#[Fillable([
    'user_id',
    'level_number',
    'star_earned',
    'highest_score',
    'is_unlocked',
    'completed_at',
])]
class UserLevelProgress extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'level_number' => 'integer',
            'star_earned' => 'integer',
            'highest_score' => 'integer',
            'is_unlocked' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}