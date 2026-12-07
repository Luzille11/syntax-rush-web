<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $nowWib = Carbon::now('Asia/Jakarta');

        // 1. Kartu Statistik Utama (hitung baik role 'Siswa' maupun 'player')
        $totalPlayers = User::whereIn('role', ['Siswa', 'player'])->count();
        $totalQuestions = Schema::hasTable('questions') ? Question::count() : 0;

        $sessionCount = Schema::hasTable('game_sessions') ? DB::table('game_sessions')->count() : 0;
        $progressCount = Schema::hasTable('user_level_progress')
            ? DB::table('user_level_progress')->count()
            : 0;
        $totalSessions = max($sessionCount, $progressCount);

        $sessionDateCols = [];
        if (Schema::hasTable('game_sessions')) {
            foreach (['played_at', 'created_at', 'updated_at'] as $col) {
                if (Schema::hasColumn('game_sessions', $col)) {
                    $sessionDateCols[] = $col;
                }
            }
        }

        $progressDateCols = [];
        if (Schema::hasTable('user_level_progress')) {
            foreach (['updated_at', 'completed_at', 'created_at'] as $col) {
                if (Schema::hasColumn('user_level_progress', $col)) {
                    $progressDateCols[] = $col;
                }
            }
        }

        // 2. Data Grafik Aktivitas Pemain (7 Hari Terakhir dalam WIB)
        $activityLabels = [];
        $activityCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = $nowWib->copy()->subDays($i);
            $dateStr = $day->toDateString();
            $startOfDay = $day->copy()->startOfDay()->format('Y-m-d H:i:s');
            $endOfDay = $day->copy()->endOfDay()->format('Y-m-d H:i:s');

            $activityLabels[] = $day->locale('id')->translatedFormat('D');

            $dailySession = 0;
            if (Schema::hasTable('game_sessions') && !empty($sessionDateCols)) {
                $dailySession = DB::table('game_sessions')->where(function ($q) use ($sessionDateCols, $startOfDay, $endOfDay, $dateStr) {
                    foreach ($sessionDateCols as $dc) {
                        $q->orWhereBetween($dc, [$startOfDay, $endOfDay])
                          ->orWhereDate($dc, $dateStr);
                    }
                })->count();
            }

            $dailyProgress = 0;
            if (Schema::hasTable('user_level_progress') && !empty($progressDateCols)) {
                $dailyProgress = DB::table('user_level_progress')->where(function ($q) use ($progressDateCols, $startOfDay, $endOfDay, $dateStr) {
                    foreach ($progressDateCols as $dc) {
                        $q->orWhereBetween($dc, [$startOfDay, $endOfDay])
                          ->orWhereDate($dc, $dateStr);
                    }
                })->count();
            }

            $activityCounts[] = max($dailySession, $dailyProgress);
        }

        // 3. Data Grafik Distribusi Materi Soal (aman terhadap perbedaan nama kolom)
        $typeColumns = [];
        if (Schema::hasTable('questions')) {
            foreach (['question_type', 'type', 'category', 'mode'] as $col) {
                if (Schema::hasColumn('questions', $col)) {
                    $typeColumns[] = $col;
                }
            }
        }

        if (!empty($typeColumns)) {
            $coalesceExpr = 'LOWER(TRIM(COALESCE(' . implode(', ', $typeColumns) . ", '')))";
            $spokCount = Question::whereRaw("$coalesceExpr IN ('spok', 'susun_kalimat', 'susun kalimat')")->count();
            $readingCount = Question::whereRaw("$coalesceExpr IN ('reading', 'membaca', 'baca', 'kuis')")->count();
            $essayCount = Question::whereRaw("$coalesceExpr IN ('essay', 'esai', 'writing', 'menulis', 'tulis')")->count();
        } else {
            $spokCount = Schema::hasTable('spok_questions') ? DB::table('spok_questions')->count() : 0;
            $readingCount = Schema::hasTable('reading_questions') ? DB::table('reading_questions')->count() : 0;
            $essayCount = Schema::hasTable('essay_questions') ? DB::table('essay_questions')->count() : 0;
        }

        return view('admin.dashboard', compact(
            'totalPlayers',
            'totalQuestions',
            'totalSessions',
            'activityLabels',
            'activityCounts',
            'spokCount',
            'readingCount',
            'essayCount'
        ));
    }
}