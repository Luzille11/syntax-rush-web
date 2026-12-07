<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('user_daily_progress')]
#[Fillable([
    'user_id',
    'challenge_id',
    'current_value',
    'is_claimed',
    'progress_date',
])]
class UserDailyProgress extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'current_value' => 'integer',
            'is_claimed' => 'boolean',
            'progress_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function challenge()
    {
        return $this->belongsTo(DailyChallenge::class, 'challenge_id');
    }
}