<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('game_sessions')]
#[Fillable([
    'user_id',
    'game_mode',
    'level_number',
    'score_earned',
    'xo_earned',
    'accuracy_percent',
    'duration_seconds',
    'played_at',
])]
class GameSession extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'level_number' => 'integer',
            'score_earned' => 'integer',
            'xo_earned' => 'integer',
            'accuracy_percent' => 'float',
            'duration_seconds' => 'integer',
            'played_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}