<?php

use App\Models\DailyChallenge;
use App\Models\User;
use Illuminate\Support\Facades\Schedule;

// 1. Rotasi otomatis Daily Challenges setiap hari pukul 00:00 + sinkronisasi otomatis tier chest
Schedule::call(function () {
    DailyChallenge::query()->update(['is_active' => false]);

    $selectedIds = DailyChallenge::inRandomOrder()
        ->limit(3)
        ->pluck('id');

    if ($selectedIds->isNotEmpty()) {
        DailyChallenge::whereIn('id', $selectedIds)->update(['is_active' => true]);
    }

    DailyChallenge::all()->each(function ($quest) {
        $tier = $quest->reward_amount >= 100
            ? 'gold'
            : ($quest->reward_amount >= 50 ? 'silver' : 'perak');

        if ($quest->chest_tier !== $tier) {
            $quest->update(['chest_tier' => $tier]);
        }
    });
})->dailyAt('00:00')->name('rotate-daily-challenges');

// 2. Auto-reset XP bulanan Leaderboard setiap tanggal 1 pukul 00:05
Schedule::call(function () {
    User::where('role', 'player')->update(['xp_point' => 0]);
})->monthlyOn(1, '00:05')->name('reset-monthly-leaderboard');