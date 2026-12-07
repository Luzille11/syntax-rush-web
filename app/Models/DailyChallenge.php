<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyChallenge extends Model
{
    use HasFactory;

    protected $table = 'daily_challenges';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'icon_type',
        'target_value',
        'reward_type',
        'reward_amount',
        'chest_tier',
        'is_active',
        'created_at',
    ];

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