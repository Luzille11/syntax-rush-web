<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('daily_challenges')]
#[Fillable([
    'title',
    'icon_type',
    'target_value',
    'reward_type',
    'reward_amount',
    'chest_tier',
    'is_active',
    'created_at',
])]
class DailyChallenge extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function userProgress()
    {
        return $this->hasMany(UserDailyProgress::class, 'challenge_id');
    }
}