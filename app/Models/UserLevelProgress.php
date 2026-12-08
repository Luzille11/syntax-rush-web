<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLevelProgress extends Model
{
    use HasFactory;

    protected $table = 'user_level_progress';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'level_number',
        'star_earned',
        'highest_score',
        'is_unlocked',
        'completed_at',
    ];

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