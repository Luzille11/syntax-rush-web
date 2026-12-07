<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    use HasFactory;

    protected $table = 'game_sessions';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'game_mode',
        'level_number',
        'score_earned',
        'xo_earned',
        'accuracy_percent',
        'duration_seconds',
        'played_at',
    ];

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