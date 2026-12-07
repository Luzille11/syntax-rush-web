<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Table('users')]
#[Fillable([
    'nisn_nip',
    'username',
    'nama_lengkap',
    'email',
    'password',
    'oauth_provider',
    'oauth_id',
    'role',
    'kelas',
    'avatar_url',
    'title_badge',
    'account_status',
    'xp_point',
    'streak_days',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'xp_point' => 'integer',
            'streak_days' => 'integer',
        ];
    }

    public function isAdminPanelUser(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'guru']);
    }

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class, 'user_id');
    }

    public function dailyProgress()
    {
        return $this->hasMany(UserDailyProgress::class, 'user_id');
    }

    public function levelProgress()
    {
        return $this->hasMany(UserLevelProgress::class, 'user_id');
    }
}