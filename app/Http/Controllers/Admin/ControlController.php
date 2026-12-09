<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyChallenge;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ControlController extends Controller
{
    private function pickDailyChallengesForDate(array $allRows, string $dateStr, array $excludeIds = []): array
    {
        if (empty($allRows)) {
            return [];
        }

        $seed = (int) str_replace('-', '', $dateStr);
        $pool = $allRows;
        usort($pool, function ($a, $b) use ($seed) {
            $ha = crc32($seed . '_' . ($a->id ?? 0));
            $hb = crc32($seed . '_' . ($b->id ?? 0));
            return $ha <=> $hb;
        });

        $freshPool = array_values(array_filter($pool, fn ($r) => !in_array((string) $r->id, $excludeIds, true)));
        $orderedPool = array_merge($freshPool, $pool);

        $selected = [];
        $usedIds = [];
        $usedCategories = [];

        foreach ($orderedPool as $row) {
            $idStr = (string) $row->id;
            if (in_array($idStr, $usedIds, true)) {
                continue;
            }

            $title = strtolower($row->title ?? $row->judul ?? $row->name ?? '');
            $category = 'general_' . $idStr;
            if (str_contains($title, 'xp') || str_contains($title, 'poin')) {
                $category = 'xp';
            } elseif (str_contains($title, 'menit')) {
                $category = 'time';
            } elseif (str_contains($title, 'esai') || str_contains($title, 'tulis')) {
                $category = 'essay';
            } elseif (str_contains($title, 'baca')) {
                $category = 'reading';
            } elseif (str_contains($title, 'spok') || str_contains($title, 'level') || str_contains($title, 'permainan')) {
                $category = 'play';
            }

            if (in_array($category, $usedCategories, true)) {
                continue;
            }

            $selected[] = $row;
            $usedIds[] = $idStr;
            $usedCategories[] = $category;

            if (count($selected) >= 3) {
                break;
            }
        }

        if (count($selected) < 3) {
            foreach ($orderedPool as $row) {
                $idStr = (string) $row->id;
                if (!in_array($idStr, $usedIds, true)) {
                    $selected[] = $row;
                    $usedIds[] = $idStr;
                }
                if (count($selected) >= 3) {
                    break;
                }
            }
        }

        return $selected;
    }

    public function index()
    {
        // 1. Data Leaderboard dari tabel users (role Siswa / player yang aktif, urut xp_point tertinggi)
        $leaderboard = User::whereIn('role', ['Siswa', 'player'])
            ->whereIn('account_status', ['active', 'Aktif'])
            ->orderByDesc('xp_point')
            ->orderBy('nama_lengkap')
            ->paginate(12);

        // 2. Gunakan zona waktu WIB (Asia/Jakarta) dan rumus shuffle yang sama persis dengan aplikasi Flutter
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        $orderedRows = DB::table('daily_challenges')->orderBy('id')->get()->all();
        $yesterdayRows = $this->pickDailyChallengesForDate($orderedRows, $yesterday, []);
        $yesterdayIds = array_map(fn ($r) => (string) $r->id, $yesterdayRows);

        $todaySelectedRows = $this->pickDailyChallengesForDate($orderedRows, $today, $yesterdayIds);
        $todaySelectedIds = array_map(fn ($r) => (int) $r->id, $todaySelectedRows);

        // Sinkronkan kolom is_active di database agar sakelar hijau di Control Panel menyamai aplikasi
        if (!empty($todaySelectedIds) && Schema::hasColumn('daily_challenges', 'is_active')) {
            DB::table('daily_challenges')->whereNotIn('id', $todaySelectedIds)->update(['is_active' => 0]);
            DB::table('daily_challenges')->whereIn('id', $todaySelectedIds)->update(['is_active' => 1]);
        }

        // Hitung progres bermain siswa hari ini (WIB) agar bar progres di Control Panel juga sinkron
        $todayEarnedXp = 0;
        $todaySpokCount = 0;
        $todayReadingCount = 0;
        $todayEssayCount = 0;
        $todayTotalLevels = 0;
        $todayWinStreak = 0;

        if (Schema::hasTable('game_sessions')) {
            $sessionQuery = DB::table('game_sessions');
            foreach (['played_at', 'created_at', 'updated_at'] as $dateCol) {
                if (Schema::hasColumn('game_sessions', $dateCol)) {
                    $sessionQuery->whereDate($dateCol, $today);
                    break;
                }
            }

            $lvlCol = '';
            foreach (['level', 'level_number', 'level_id'] as $c) {
                if (Schema::hasColumn('game_sessions', $c)) {
                    $lvlCol = $c;
                    break;
                }
            }

            foreach ($sessionQuery->orderBy('id')->get() as $sess) {
                $won = Schema::hasColumn('game_sessions', 'is_completed')
                    ? ((int) ($sess->is_completed ?? 0) === 1)
                    : ((int) ($sess->score ?? 0) > 0);

                if ($won) {
                    $todayTotalLevels++;
                    $todayWinStreak++;
                    $lvl = $lvlCol !== '' ? (int) ($sess->$lvlCol ?? 1) : 1;
                    $mod = $lvl % 3;
                    if ($mod === 1) {
                        $todaySpokCount++;
                        $todayEarnedXp += 25;
                    } elseif ($mod === 2) {
                        $todayReadingCount++;
                        $todayEarnedXp += 75;
                    } else {
                        $todayEssayCount++;
                        $todayEarnedXp += 100;
                    }
                } else {
                    $todayWinStreak = 0;
                }
            }
        }

        $allChallenges = DailyChallenge::with(['userProgress' => function ($query) use ($today) {
            $query->where('progress_date', $today);
        }])->orderBy('id')->get();

        $challenges = $allChallenges->map(function ($challenge) use (
            $todaySelectedIds,
            $todayEarnedXp,
            $todaySpokCount,
            $todayReadingCount,
            $todayEssayCount,
            $todayTotalLevels,
            $todayWinStreak
        ) {
            $isSelected = in_array((int) $challenge->id, $todaySelectedIds, true);
            $challenge->is_active = $isSelected;
            $challenge->is_today_selected = $isSelected;

            $target = max((int) $challenge->target_value, 1);
            $dbProgress = (int) ($challenge->userProgress->max('current_value') ?? 0);
            $isClaimed = $challenge->userProgress->where('is_completed', 1)->isNotEmpty();

            $liveProgress = 0;
            $lower = strtolower((string) $challenge->title);
            if ($isClaimed) {
                $liveProgress = $target;
            } elseif (str_contains($lower, 'poin') || str_contains($lower, 'xp')) {
                $liveProgress = $todayEarnedXp;
            } elseif (str_contains($lower, 'tanpa kalah')) {
                $liveProgress = $todayWinStreak;
            } elseif (str_contains($lower, 'spok') || str_contains($lower, 'susun kalimat')) {
                $liveProgress = $todaySpokCount;
            } elseif (str_contains($lower, 'baca')) {
                $liveProgress = $todayReadingCount;
            } elseif (str_contains($lower, 'esai') || str_contains($lower, 'tulis')) {
                $liveProgress = $todayEssayCount;
            } elseif (
                str_contains($lower, 'level') ||
                str_contains($lower, 'permainan') ||
                str_contains($lower, 'main') ||
                str_contains($lower, 'tantangan') ||
                str_contains($lower, 'selesaikan')
            ) {
                $liveProgress = $todayTotalLevels;
            }

            $current = min(max($dbProgress, $liveProgress), $target);
            $percentage = min(100, round(($current / $target) * 100));

            $challenge->display_current = $current;
            $challenge->display_percent = $percentage;

            return $challenge;
        });

        return view('admin.control', compact('leaderboard', 'challenges'));
    }

    /**
     * Tentukan tier chest otomatis berdasarkan jumlah reward_amount
     */
    private function resolveChestTier(int $rewardAmount): string
    {
        if ($rewardAmount >= 100) {
            return 'gold';
        }

        if ($rewardAmount >= 50) {
            return 'silver';
        }

        return 'perak';
    }

    public function storeChallenge(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'icon_type'     => 'required|in:clock,spok,reading,essay,streak',
            'target_value'  => 'required|integer|min:1',
            'reward_type'   => 'required|string|max:50',
            'reward_amount' => 'required|integer|min:1',
        ]);

        DailyChallenge::create([
            'title'         => $validated['title'],
            'icon_type'     => $validated['icon_type'],
            'target_value'  => $validated['target_value'],
            'reward_type'   => $validated['reward_type'],
            'reward_amount' => $validated['reward_amount'],
            'chest_tier'    => $this->resolveChestTier((int) $validated['reward_amount']),
            'is_active'     => $request->has('is_active'),
            'created_at'    => now(),
        ]);

        return redirect()->route('admin.control')->with('success', 'Daily Quest baru berhasil ditambahkan (Chest diatur otomatis).');
    }

    public function updateChallenge(Request $request, DailyChallenge $dailyChallenge)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'icon_type'     => 'required|in:clock,spok,reading,essay,streak',
            'target_value'  => 'required|integer|min:1',
            'reward_type'   => 'required|string|max:50',
            'reward_amount' => 'required|integer|min:1',
        ]);

        $dailyChallenge->update([
            'title'         => $validated['title'],
            'icon_type'     => $validated['icon_type'],
            'target_value'  => $validated['target_value'],
            'reward_type'   => $validated['reward_type'],
            'reward_amount' => $validated['reward_amount'],
            'chest_tier'    => $this->resolveChestTier((int) $validated['reward_amount']),
            'is_active'     => $request->has('is_active'),
        ]);

        return redirect()->route('admin.control')->with('success', 'Daily Quest berhasil diperbarui.');
    }

    public function destroyChallenge(DailyChallenge $dailyChallenge)
    {
        $dailyChallenge->delete();

        return redirect()->route('admin.control')->with('success', 'Daily Quest berhasil dihapus.');
    }
}