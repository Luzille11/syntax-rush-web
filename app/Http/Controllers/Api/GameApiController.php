<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class GameApiController extends Controller
{
    private function nowWib(): Carbon
    {
        return Carbon::now('Asia/Jakarta');
    }

    private function detectColumn(string $table, array $candidates, string $fallback = ''): string
    {
        if (!Schema::hasTable($table)) {
            return $fallback;
        }
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return $fallback;
    }

    /**
     * Helper insert aman untuk TiDB Cloud apabila tabel tidak memiliki AUTO_INCREMENT pada kolom id.
     */
    private function insertSafe(string $table, array $data): int
    {
        try {
            if (Schema::hasColumn($table, 'id') && !isset($data['id'])) {
                $maxId = (int) DB::table($table)->max('id');
                $data['id'] = $maxId + 1;
            }
            DB::table($table)->insert($data);
            return (int) ($data['id'] ?? 0);
        } catch (\Throwable $e) {
            unset($data['id']);
            return (int) DB::table($table)->insertGetId($data);
        }
    }

    private function ensureUserColumns(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }
        try {
            Schema::table('users', function ($table) {
                if (!Schema::hasColumn('users', 'xp_point')) {
                    $table->integer('xp_point')->default(0);
                }
                if (!Schema::hasColumn('users', 'streak_days')) {
                    $table->integer('streak_days')->default(0);
                }
                if (!Schema::hasColumn('users', 'last_streak_date')) {
                    $table->date('last_streak_date')->nullable();
                }
                if (!Schema::hasColumn('users', 'account_status')) {
                    $table->string('account_status', 30)->default('Aktif');
                }
            });
        } catch (\Throwable $e) {
            Log::warning('ensureUserColumns warning: ' . $e->getMessage());
        }
    }

    private function getUserXpValue($user): int
    {
        if (!$user) {
            return 0;
        }
        foreach (['xp_point', 'xp', 'total_xp', 'poin', 'points'] as $col) {
            if (isset($user->$col)) {
                return (int) $user->$col;
            }
        }
        return 0;
    }

    private function updateUserXpAndStreak(int $userId, array $data): void
    {
        $this->ensureUserColumns();
        $update = [];
        if (array_key_exists('xp', $data)) {
            foreach (['xp_point', 'xp', 'total_xp', 'poin'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $update[$col] = (int) $data['xp'];
                }
            }
        }
        if (array_key_exists('streak_days', $data) && Schema::hasColumn('users', 'streak_days')) {
            $update['streak_days'] = (int) $data['streak_days'];
        }
        if (array_key_exists('last_streak_date', $data) && Schema::hasColumn('users', 'last_streak_date')) {
            $update['last_streak_date'] = $data['last_streak_date'];
        }
        if (Schema::hasColumn('users', 'account_status')) {
            $update['account_status'] = 'Aktif';
        }
        if (Schema::hasColumn('users', 'updated_at')) {
            $update['updated_at'] = $this->nowWib();
        }
        if (!empty($update)) {
            DB::table('users')->where('id', $userId)->update($update);
        }
    }

    public function register(Request $request)
    {
        $this->ensureUserColumns();
        $request->validate([
            'name'     => 'required|string|max:100',
            'contact'  => 'required|string|max:100',
            'password' => 'required|string|min:4',
        ]);

        $contact = trim($request->contact);
        $isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL);

        $exists = DB::table('users')
            ->where('nama_lengkap', trim($request->name))
            ->orWhere($isEmail ? 'email' : 'no_telepon', $contact)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Nama atau Nomor HP/Email sudah terdaftar!',
            ], 422);
        }

        $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $request->name)) . rand(10, 99);
        $now = $this->nowWib();

        $insertData = [
            'nama_lengkap'   => trim($request->name),
            'username'       => $username,
            'email'          => $isEmail ? $contact : $username . '@syntaxrush.id',
            'no_telepon'     => $isEmail ? '-' : $contact,
            'password'       => Hash::make($request->password),
            'role'           => 'Siswa',
            'kelas'          => '4 SD',
            'xp_point'       => 0,
            'streak_days'    => 0,
            'account_status' => 'Aktif',
            'created_at'     => $now,
            'updated_at'     => $now,
        ];

        $userId = $this->insertSafe('users', $insertData);

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi berhasil!',
            'user'    => [
                'id'          => $userId,
                'name'        => trim($request->name),
                'username'    => $username,
                'kelas'       => '4 SD',
                'xp_point'    => 0,
                'streak_days' => 0,
            ],
        ]);
    }

    public function login(Request $request)
    {
        $this->ensureUserColumns();
        $loginInput = trim($request->input('login') ?? $request->input('email') ?? '');
        $password   = (string) $request->input('password', '');

        $user = DB::table('users')
            ->where(function ($q) use ($loginInput) {
                $q->where('nama_lengkap', $loginInput)
                  ->orWhere('username', $loginInput)
                  ->orWhere('no_telepon', $loginInput)
                  ->orWhere('email', $loginInput);
            })
            ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Nama/Nomor HP atau Kata Sandi salah!',
            ], 401);
        }

        DB::table('users')->where('id', $user->id)->update([
            'account_status' => 'Aktif',
            'updated_at'     => $this->nowWib(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil!',
            'user'    => [
                'id'          => $user->id,
                'name'        => $user->nama_lengkap,
                'username'    => $user->username ?? '',
                'kelas'       => $user->kelas ?? '4 SD',
                'xp_point'    => $this->getUserXpValue($user),
                'streak_days' => (int) ($user->streak_days ?? 0),
            ],
        ]);
    }

    private function extractOptionsFromRow($row, bool $allowDynamicScan = false): array
    {
        $options = [];
        if (!empty($row->options)) {
            $decoded = $row->options;
            $attempts = 0;
            while (is_string($decoded) && $attempts < 3) {
                $tmp = json_decode($decoded, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $decoded = $tmp;
                } else {
                    break;
                }
                $attempts++;
            }

            if (is_array($decoded)) {
                if (!array_is_list($decoded)) {
                    foreach ($decoded as $lbl => $txt) {
                        if (is_array($txt)) {
                            $optTxt = trim((string) ($txt['text'] ?? ''));
                            if ($optTxt !== '') {
                                $options[] = [
                                    'label' => strtoupper(trim((string) ($txt['label'] ?? $lbl))),
                                    'text'  => $optTxt,
                                ];
                            }
                        } else {
                            $optTxt = trim((string) $txt);
                            if ($optTxt !== '') {
                                $options[] = [
                                    'label' => strtoupper(trim((string) $lbl)),
                                    'text'  => $optTxt,
                                ];
                            }
                        }
                    }
                } else {
                    $options = $decoded;
                }
            }
        }

        if (empty($options)) {
            $optCols = [
                'A' => ['option_a', 'pilihan_a', 'opsi_a', 'jawaban_a', 'choice_a', 'opt_a', 'answer_a', 'a'],
                'B' => ['option_b', 'pilihan_b', 'opsi_b', 'jawaban_b', 'choice_b', 'opt_b', 'answer_b', 'b'],
                'C' => ['option_c', 'pilihan_c', 'opsi_c', 'jawaban_c', 'choice_c', 'opt_c', 'answer_c', 'c'],
                'D' => ['option_d', 'pilihan_d', 'opsi_d', 'jawaban_d', 'choice_d', 'opt_d', 'answer_d', 'd'],
            ];
            foreach ($optCols as $lbl => $cols) {
                foreach ($cols as $c) {
                    if (isset($row->$c) && trim((string) $row->$c) !== '') {
                        $options[] = ['label' => $lbl, 'text' => trim((string) $row->$c)];
                        break;
                    }
                }
            }
        }

        if (empty($options) && $allowDynamicScan) {
            $ignoredCols = [
                'id', 'level', 'level_number', 'level_id', 'category', 'question_type', 'type',
                'difficulty', 'reading_passage', 'passage', 'teks_bacaan', 'bacaan',
                'question_text', 'pertanyaan', 'instruksi', 'soal', 'options',
                'correct_answer', 'jawaban_benar', 'created_at', 'updated_at', 'deleted_at',
            ];
            $labels = ['A', 'B', 'C', 'D'];
            $idx = 0;
            foreach ((array) $row as $colName => $colVal) {
                if (in_array($colName, $ignoredCols, true)) {
                    continue;
                }
                $valStr = trim((string) $colVal);
                if ($valStr !== '' && !is_numeric($valStr) && $idx < 4) {
                    $options[] = ['label' => $labels[$idx], 'text' => $valStr];
                    $idx++;
                }
            }
        }

        return $options;
    }

    private function extractKeywordsFromRow($row, bool $allowDynamicScan = false): array
    {
        $kwCols = [
            'keywords', 'kata_kunci', 'rubrik', 'rubric', 'rubrik_kata_kunci',
            'expected_keywords', 'target_words', 'clue_words', 'clues', 'hint_words', 'hints',
        ];
        $rawKw = '';
        foreach ($kwCols as $kc) {
            if (isset($row->$kc) && trim((string) $row->$kc) !== '') {
                $rawKw = $row->$kc;
                break;
            }
        }

        if ($rawKw === '' && $allowDynamicScan) {
            $ignoredEssayCols = [
                'id', 'level', 'level_number', 'level_id', 'category', 'topik', 'topic',
                'question_type', 'type', 'difficulty', 'reading_passage', 'passage',
                'teks_bacaan', 'bacaan', 'situasi', 'situation', 'question_text',
                'pertanyaan', 'instruksi', 'instruksi_menulis', 'soal', 'options',
                'correct_answer', 'jawaban_benar', 'created_at', 'updated_at', 'deleted_at',
            ];
            foreach ((array) $row as $colName => $colVal) {
                if (in_array($colName, $ignoredEssayCols, true)) {
                    continue;
                }
                $valStr = trim((string) $colVal);
                if ($valStr !== '' && !is_numeric($valStr) && str_contains($valStr, ',')) {
                    $rawKw = $valStr;
                    break;
                }
            }
        }

        if (empty($rawKw)) {
            return [];
        }

        $decodedKw = $rawKw;
        $attempts = 0;
        while (is_string($decodedKw) && $attempts < 3) {
            $tmp = json_decode($decodedKw, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $decodedKw = $tmp;
            } else {
                break;
            }
            $attempts++;
        }

        if (is_array($decodedKw)) {
            return array_values(array_filter(array_map(fn ($v) => trim((string) $v), $decodedKw)));
        }
        return array_values(array_filter(array_map('trim', explode(',', (string) $rawKw))));
    }

    public function getQuickRushQuestion()
    {
        $pools = [
            [
                'mode'      => 'spok',
                'xp'        => 13,
                'level'     => 1,
                'tables'    => ['spok_questions', 'soal_spok', 'questions', 'question_banks'],
                'typeHints' => ['spok', 'susun', 'kalimat'],
            ],
            [
                'mode'      => 'reading',
                'xp'        => 38,
                'level'     => 2,
                'tables'    => ['reading_questions', 'membaca_questions', 'soal_membaca', 'questions', 'question_banks'],
                'typeHints' => ['read', 'baca', 'kuis', 'pilihan'],
            ],
            [
                'mode'      => 'essay',
                'xp'        => 50,
                'level'     => 3,
                'tables'    => ['essay_questions', 'esai_questions', 'writing_questions', 'soal_esai', 'questions', 'question_banks'],
                'typeHints' => ['essay', 'esai', 'tulis', 'writing'],
            ],
        ];

        shuffle($pools);

        foreach ($pools as $pool) {
            foreach ($pool['tables'] as $tableName) {
                if (!Schema::hasTable($tableName)) {
                    continue;
                }

                $isSharedTable = in_array($tableName, ['questions', 'question_banks'], true);
                $query = DB::table($tableName);

                if ($isSharedTable) {
                    $typeCol = $this->detectColumn($tableName, ['question_type', 'type', 'category', 'mode'], '');
                    $lvlCol  = $this->detectColumn($tableName, ['level', 'level_number', 'level_id'], '');

                    $query->where(function ($q) use ($typeCol, $lvlCol, $pool) {
                        if ($typeCol !== '') {
                            foreach ($pool['typeHints'] as $hint) {
                                $q->orWhereRaw("LOWER(CAST($typeCol AS CHAR)) LIKE ?", ['%' . $hint . '%']);
                            }
                        }
                        if ($lvlCol !== '') {
                            $modTarget = $pool['mode'] === 'spok' ? 1 : ($pool['mode'] === 'reading' ? 2 : 0);
                            $q->orWhereRaw("CAST($lvlCol AS UNSIGNED) % 3 = ? AND CAST($lvlCol AS UNSIGNED) > 0", [$modTarget]);
                        }
                    });
                }

                $candidates = $query->inRandomOrder()->limit(15)->get();

                foreach ($candidates as $row) {
                    $subjek     = trim((string) ($row->subjek ?? $row->subject ?? $row->s ?? ''));
                    $predikat   = trim((string) ($row->predikat ?? $row->predicate ?? $row->p ?? ''));
                    $objek      = trim((string) ($row->objek ?? $row->object ?? $row->o ?? ''));
                    $keterangan = trim((string) ($row->keterangan ?? $row->adverb ?? $row->k ?? ''));

                    $words = [];
                    $answerKey = [];
                    if ($subjek !== '') { $words[] = $subjek; $answerKey['S'] = $subjek; }
                    if ($predikat !== '') { $words[] = $predikat; $answerKey['P'] = $predikat; }
                    if ($objek !== '') { $words[] = $objek; $answerKey['O'] = $objek; }
                    if ($keterangan !== '') { $words[] = $keterangan; $answerKey['K'] = $keterangan; }

                    $options = $this->extractOptionsFromRow($row, !$isSharedTable && $pool['mode'] === 'reading');
                    $keywords = $this->extractKeywordsFromRow($row, !$isSharedTable && $pool['mode'] === 'essay');

                    if ($pool['mode'] === 'spok' && count($words) < 2) {
                        continue;
                    }
                    if ($pool['mode'] === 'reading' && count($options) < 2) {
                        continue;
                    }
                    if ($pool['mode'] === 'essay' && (count($words) >= 2 || count($options) >= 2)) {
                        continue;
                    }

                    if (!empty($words)) {
                        shuffle($words);
                    }

                    $passageText = trim((string) ($row->reading_passage ?? $row->passage ?? $row->teks_bacaan ?? $row->bacaan ?? $row->situasi ?? $row->situation ?? ''));
                    $instructionText = trim((string) ($row->question_text ?? $row->pertanyaan ?? $row->instruksi ?? $row->instruksi_menulis ?? $row->soal ?? ''));

                    $finalQuestionText = $instructionText;
                    if ($pool['mode'] === 'essay' && $passageText !== '' && $instructionText !== '' && $passageText !== $instructionText) {
                        $finalQuestionText = $instructionText . "\n\nSituasi: \"" . $passageText . "\"";
                    } elseif ($finalQuestionText === '') {
                        $finalQuestionText = $passageText !== '' ? $passageText : 'Selesaikan soal cepat berikut!';
                    }

                    $formattedQuestion = [
                        'id'              => $row->id,
                        'level'           => (int) ($row->level ?? $pool['level']),
                        'type'            => $pool['mode'],
                        'difficulty'      => $row->difficulty ?? 'Cepat',
                        'shuffled_words'  => $words,
                        'answer_key'      => $answerKey,
                        'reading_passage' => $passageText,
                        'question_text'   => $finalQuestionText,
                        'options'         => $options,
                        'correct_answer'  => $row->correct_answer ?? $row->jawaban_benar ?? 'A',
                        'keywords'        => $keywords,
                    ];

                    return response()->json([
                        'status'    => 'success',
                        'mode'      => $pool['mode'],
                        'xp_reward' => $pool['xp'],
                        'questions' => [$formattedQuestion],
                        'question'  => $formattedQuestion,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'error', 'message' => 'Belum ada soal di database'], 404);
    }

    public function getQuestionsByLevel($level)
    {
        $lvlInt = (int) $level;
        $lvlStr = 'Level ' . $lvlInt;
        $lvlStrNoSpace = 'Level' . $lvlInt;
        $mod = $lvlInt % 3;

        if ($mod === 1) {
            $candidateTables = ['spok_questions', 'soal_spok', 'questions', 'question_banks'];
        } elseif ($mod === 2) {
            $candidateTables = ['reading_questions', 'membaca_questions', 'soal_membaca', 'questions', 'question_banks'];
        } else {
            $candidateTables = ['essay_questions', 'esai_questions', 'writing_questions', 'soal_esai', 'questions', 'question_banks'];
        }

        $rows = collect();
        $sourceTable = null;

        foreach ($candidateTables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $levelCol = $this->detectColumn($tableName, ['level', 'level_number', 'level_id'], 'level');

            $found = DB::table($tableName)
                ->where(function ($q) use ($levelCol, $lvlInt, $lvlStr, $lvlStrNoSpace) {
                    $q->where($levelCol, $lvlInt)
                      ->orWhere($levelCol, (string) $lvlInt)
                      ->orWhere($levelCol, $lvlStr)
                      ->orWhere($levelCol, $lvlStrNoSpace)
                      ->orWhereRaw("LOWER(TRIM(CAST($levelCol AS CHAR))) = ?", [strtolower($lvlStr)]);
                })
                ->orderBy('id')
                ->get();

            if ($found->isNotEmpty()) {
                $rows = $found;
                $sourceTable = $tableName;
                break;
            }
        }

        $formatted = [];
        foreach ($rows as $r) {
            $subjek     = $r->subjek ?? $r->subject ?? $r->s ?? null;
            $predikat   = $r->predikat ?? $r->predicate ?? $r->p ?? null;
            $objek      = $r->objek ?? $r->object ?? $r->o ?? null;
            $keterangan = $r->keterangan ?? $r->adverb ?? $r->k ?? null;

            $words = [];
            $answerKey = [];
            if ($subjek) {
                $words[] = $subjek;
                $answerKey['S'] = $subjek;
            }
            if ($predikat) {
                $words[] = $predikat;
                $answerKey['P'] = $predikat;
            }
            if ($objek) {
                $words[] = $objek;
                $answerKey['O'] = $objek;
            }
            if ($keterangan) {
                $words[] = $keterangan;
                $answerKey['K'] = $keterangan;
            }
            if (!empty($words)) {
                shuffle($words);
            }

            $options = $this->extractOptionsFromRow($r, $mod === 2);
            $keywords = $this->extractKeywordsFromRow($r, $mod === 0);

            $passageText = trim((string) ($r->reading_passage ?? $r->passage ?? $r->teks_bacaan ?? $r->bacaan ?? $r->situasi ?? $r->situation ?? ''));
            $instructionText = trim((string) ($r->question_text ?? $r->pertanyaan ?? $r->instruksi ?? $r->instruksi_menulis ?? $r->soal ?? ''));

            $finalQuestionText = $instructionText;
            if ($mod === 0 && $passageText !== '' && $instructionText !== '' && $passageText !== $instructionText) {
                $finalQuestionText = $instructionText . "\n\nSituasi: \"" . $passageText . "\"";
            } elseif ($finalQuestionText === '') {
                $finalQuestionText = $passageText;
            }

            $formatted[] = [
                'id'              => $r->id,
                'level'           => $lvlInt,
                'type'            => $r->question_type ?? $r->type ?? $r->category ?? '',
                'difficulty'      => $r->difficulty ?? 'Mudah',
                'shuffled_words'  => $words,
                'answer_key'      => $answerKey,
                'reading_passage' => $passageText,
                'question_text'   => $finalQuestionText,
                'options'         => $options,
                'correct_answer'  => $r->correct_answer ?? $r->jawaban_benar ?? 'A',
                'keywords'        => $keywords,
            ];
        }

        return response()->json([
            'status'          => 'success',
            'source_table'    => $sourceTable,
            'level_requested' => $lvlInt,
            'count'           => count($formatted),
            'questions'       => $formatted,
        ]);
    }

    private function ensureLevelProgressTable()
    {
        if (!Schema::hasTable('user_level_progress')) {
            Schema::create('user_level_progress', function ($table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->integer('level_number');
                $table->integer('stars')->default(0);
                $table->integer('best_score')->default(0);
                $table->integer('play_count')->default(1);
                $table->boolean('is_completed')->default(true);
                $table->timestamps();
            });
            return;
        }

        try {
            if (!Schema::hasColumn('user_level_progress', 'is_completed')) {
                Schema::table('user_level_progress', function ($table) {
                    $table->boolean('is_completed')->default(true);
                });
            }
            if (!Schema::hasColumn('user_level_progress', 'best_score')) {
                Schema::table('user_level_progress', function ($table) {
                    $table->integer('best_score')->default(0);
                });
            }
            if (!Schema::hasColumn('user_level_progress', 'play_count')) {
                Schema::table('user_level_progress', function ($table) {
                    $table->integer('play_count')->default(1);
                });
            }
        } catch (\Throwable $e) {
            Log::warning('ensureLevelProgressTable warning: ' . $e->getMessage());
        }
    }

    private function ensureDailyProgressTable()
    {
        if (!Schema::hasTable('user_daily_progress')) {
            Schema::create('user_daily_progress', function ($table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('challenge_id');
                $table->date('progress_date');
                $table->integer('current_value')->default(0);
                $table->boolean('is_completed')->default(false);
                $table->timestamps();
            });
            return;
        }

        try {
            if (!Schema::hasColumn('user_daily_progress', 'progress_date')) {
                Schema::table('user_daily_progress', function ($table) {
                    $table->date('progress_date')->nullable();
                });
            }
            if (!Schema::hasColumn('user_daily_progress', 'current_value')) {
                Schema::table('user_daily_progress', function ($table) {
                    $table->integer('current_value')->default(0);
                });
            }
            if (!Schema::hasColumn('user_daily_progress', 'is_completed')) {
                Schema::table('user_daily_progress', function ($table) {
                    $table->boolean('is_completed')->default(false);
                });
            }
        } catch (\Throwable $e) {
            Log::warning('ensureDailyProgressTable warning: ' . $e->getMessage());
        }
    }

    public function getUserLevelProgress($userId)
    {
        $this->ensureLevelProgressTable();

        $levelCol = $this->detectColumn('user_level_progress', ['level_number', 'level', 'level_id'], 'level_number');
        $rows = DB::table('user_level_progress')
            ->where('user_id', $userId)
            ->orderBy($levelCol)
            ->get();

        $maxCompleted = 0;
        $normalizedLevels = [];
        $seenLevels = [];

        foreach ($rows as $row) {
            $lvlNum = (int) ($row->$levelCol ?? $row->level_number ?? $row->level ?? $row->level_id ?? 0);
            if ($lvlNum <= 0) {
                continue;
            }
            $done = ($row->is_completed ?? 1) == 1;
            if ($done && $lvlNum > $maxCompleted) {
                $maxCompleted = $lvlNum;
            }
            $seenLevels[$lvlNum] = true;
            $normalizedLevels[] = [
                'level_number' => $lvlNum,
                'level'        => $lvlNum,
                'stars'        => (int) ($row->stars ?? 0),
                'best_score'   => (int) ($row->best_score ?? 0),
                'play_count'   => (int) ($row->play_count ?? 1),
                'is_completed' => $done ? 1 : 0,
            ];
        }

        $sessLevelCol = $this->detectColumn('game_sessions', ['level', 'level_number', 'level_id'], '');
        if ($sessLevelCol !== '') {
            $sessQuery = DB::table('game_sessions')->where('user_id', $userId);
            if (Schema::hasColumn('game_sessions', 'is_completed')) {
                $sessQuery->where('is_completed', 1);
            } elseif (Schema::hasColumn('game_sessions', 'score')) {
                $sessQuery->where('score', '>', 0);
            }
            foreach ($sessQuery->get() as $s) {
                $lvlNum = (int) ($s->$sessLevelCol ?? 0);
                if ($lvlNum > 0) {
                    if ($lvlNum > $maxCompleted) {
                        $maxCompleted = $lvlNum;
                    }
                    if (!isset($seenLevels[$lvlNum])) {
                        $seenLevels[$lvlNum] = true;
                        $normalizedLevels[] = [
                            'level_number' => $lvlNum,
                            'level'        => $lvlNum,
                            'stars'        => (int) ($s->stars ?? 1),
                            'best_score'   => (int) ($s->score ?? 100),
                            'play_count'   => 1,
                            'is_completed' => 1,
                        ];
                    }
                }
            }
        }

        $unlockedLevel = min(12, $maxCompleted + 1);
        $lastPlayedLevel = $unlockedLevel;
        if (Schema::hasColumn('user_level_progress', 'updated_at')) {
            $latestRow = DB::table('user_level_progress')
                ->where('user_id', $userId)
                ->orderByDesc('updated_at')
                ->first();
            if ($latestRow && isset($latestRow->$levelCol)) {
                $lastPlayedLevel = (int) $latestRow->$levelCol;
            }
        }

        return response()->json([
            'status'            => 'success',
            'unlocked_level'    => $unlockedLevel,
            'last_played_level' => $lastPlayedLevel,
            'levels'            => $normalizedLevels,
        ]);
    }

    public function submitLevelResult(Request $request, $level = null)
    {
        $userId    = (int) ($request->input('user_id') ?? $request->route('userId') ?? 0);
        $lvl       = (int) ($level ?? $request->input('level') ?? $request->input('level_number') ?? 1);
        $score     = (int) $request->input('score', 0);
        $stars     = (int) $request->input('stars', 0);
        $timeTaken = (int) ($request->input('time_taken_seconds') ?? $request->input('time_taken', 0));
        $baseXp    = (int) $request->input('xp_earned', 25);
        $isSuccess = filter_var($request->input('is_success', false), FILTER_VALIDATE_BOOLEAN);

        if ($isSuccess && $stars <= 0) {
            $stars = $score >= 90 ? 3 : ($score >= 70 ? 2 : 1);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 404);
        }

        $this->ensureLevelProgressTable();
        $levelCol = $this->detectColumn('user_level_progress', ['level_number', 'level', 'level_id'], 'level_number');
        $now = $this->nowWib();

        $existing = DB::table('user_level_progress')
            ->where('user_id', $userId)
            ->where($levelCol, $lvl)
            ->first();

        $previousCompletions = 0;
        if ($existing && ($existing->is_completed ?? 1) == 1) {
            $previousCompletions = max(1, (int) ($existing->play_count ?? 1));
        }

        $actualXpEarned = 0;
        if ($isSuccess) {
            if ($previousCompletions === 0) {
                $actualXpEarned = $baseXp;
            } elseif ($previousCompletions === 1) {
                $actualXpEarned = (int) floor($baseXp * 0.5);
            } elseif ($previousCompletions === 2) {
                $actualXpEarned = (int) floor($baseXp * 0.2);
            } else {
                $actualXpEarned = 0;
            }
        }

        if (Schema::hasTable('game_sessions')) {
            try {
                $mod = $lvl % 3;
                $modeName = $mod === 1 ? 'spok' : ($mod === 2 ? 'reading' : 'essay');

                $sessionData = [];
                $columns = Schema::getColumnListing('game_sessions');

                foreach ($columns as $col) {
                    if ($col === 'id') {
                        continue;
                    }
                    switch ($col) {
                        case 'user_id':
                            $sessionData[$col] = $userId;
                            break;
                        case 'level':
                        case 'level_number':
                        case 'level_id':
                            $sessionData[$col] = $lvl;
                            break;
                        case 'game_mode':
                        case 'mode':
                        case 'question_type':
                        case 'type':
                        case 'category':
                            $sessionData[$col] = $modeName;
                            break;
                        case 'score':
                        case 'total_score':
                            $sessionData[$col] = $score;
                            break;
                        case 'stars':
                            $sessionData[$col] = $stars;
                            break;
                        case 'xp_earned':
                        case 'xp':
                            $sessionData[$col] = $actualXpEarned;
                            break;
                        case 'time_taken':
                        case 'time_taken_seconds':
                        case 'duration':
                            $sessionData[$col] = $timeTaken;
                            break;
                        case 'is_completed':
                        case 'is_win':
                        case 'is_success':
                            $sessionData[$col] = $isSuccess ? 1 : 0;
                            break;
                        case 'status':
                            $sessionData[$col] = $isSuccess ? 'completed' : 'failed';
                            break;
                        case 'played_at':
                        case 'completed_at':
                        case 'created_at':
                        case 'updated_at':
                            $sessionData[$col] = $now;
                            break;
                    }
                }

                if (!empty($sessionData)) {
                    $this->insertSafe('game_sessions', $sessionData);
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal insert game_sessions: ' . $e->getMessage());
            }
        }

        $newXp = $this->getUserXpValue($user);
        $currentStreak = (int) ($user->streak_days ?? 0);

        if ($isSuccess) {
            $newXp += $actualXpEarned;

            $this->updateUserXpAndStreak($userId, [
                'xp' => $newXp,
            ]);

            $hasUpdatedAt = Schema::hasColumn('user_level_progress', 'updated_at');
            $hasCreatedAt = Schema::hasColumn('user_level_progress', 'created_at');

            if ($existing) {
                $upd = [
                    'stars'        => max((int) ($existing->stars ?? 0), $stars),
                    'best_score'   => max((int) ($existing->best_score ?? 0), $score),
                    'play_count'   => $previousCompletions + 1,
                    'is_completed' => 1,
                ];
                if ($hasUpdatedAt) {
                    $upd['updated_at'] = $now;
                }
                DB::table('user_level_progress')->where('id', $existing->id)->update($upd);
            } else {
                $ins = [
                    'user_id'      => $userId,
                    $levelCol      => $lvl,
                    'stars'        => $stars,
                    'best_score'   => $score,
                    'play_count'   => 1,
                    'is_completed' => 1,
                ];
                if ($hasCreatedAt) {
                    $ins['created_at'] = $now;
                }
                if ($hasUpdatedAt) {
                    $ins['updated_at'] = $now;
                }
                $this->insertSafe('user_level_progress', $ins);
            }

            $this->ensureDailyProgressTable();
            $todayStr = $now->toDateString();

            $challengeTable = null;
            foreach (['daily_challenges', 'daily_quests', 'quests', 'challenges'] as $cand) {
                if (Schema::hasTable($cand)) {
                    $challengeTable = $cand;
                    break;
                }
            }

            if ($challengeTable) {
                $allChallenges = DB::table($challengeTable)->get();
                foreach ($allChallenges as $ch) {
                    $chTitle = strtolower($ch->title ?? $ch->judul ?? $ch->name ?? '');
                    $inc = 0;

                    if (str_contains($chTitle, 'poin') || str_contains($chTitle, 'xp')) {
                        $inc = max($actualXpEarned, $baseXp);
                    } elseif (str_contains($chTitle, 'spok') || str_contains($chTitle, 'susun kalimat')) {
                        $inc = ($lvl % 3 === 1) ? 1 : 0;
                    } elseif (str_contains($chTitle, 'baca') || str_contains($chTitle, 'reading')) {
                        $inc = ($lvl % 3 === 2) ? 1 : 0;
                    } elseif (str_contains($chTitle, 'esai') || str_contains($chTitle, 'tulis') || str_contains($chTitle, 'writing')) {
                        $inc = ($lvl % 3 === 0) ? 1 : 0;
                    } elseif (
                        str_contains($chTitle, 'level') ||
                        str_contains($chTitle, 'permainan') ||
                        str_contains($chTitle, 'main') ||
                        str_contains($chTitle, 'tantangan') ||
                        str_contains($chTitle, 'selesaikan') ||
                        str_contains($chTitle, 'tanpa kalah')
                    ) {
                        $inc = 1;
                    }

                    if ($inc > 0) {
                        $progRow = DB::table('user_daily_progress')
                            ->where('user_id', $userId)
                            ->where('challenge_id', $ch->id)
                            ->where('progress_date', $todayStr)
                            ->first();

                        if ($progRow) {
                            $prevVal = (int) ($progRow->current_value ?? 0);
                            $newVal = ($prevVal >= 999 && (int) ($progRow->is_completed ?? 0) === 0)
                                ? $inc
                                : ($prevVal + $inc);
                            DB::table('user_daily_progress')
                                ->where('id', $progRow->id)
                                ->update([
                                    'current_value' => $newVal,
                                    'updated_at'    => $now,
                                ]);
                        } else {
                            $this->insertSafe('user_daily_progress', [
                                'user_id'       => $userId,
                                'challenge_id'  => $ch->id,
                                'progress_date' => $todayStr,
                                'current_value' => $inc,
                                'is_completed'  => 0,
                                'created_at'    => $now,
                                'updated_at'    => $now,
                            ]);
                        }
                    }
                }
            }
        }

        $maxCompleted = (int) DB::table('user_level_progress')
            ->where('user_id', $userId)
            ->where('is_completed', 1)
            ->max($levelCol);

        $unlockedLevel = min(12, max($maxCompleted + 1, $isSuccess ? $lvl + 1 : $lvl));

        return response()->json([
            'status'         => 'success',
            'xp_earned'      => $actualXpEarned,
            'xp_point'       => $newXp,
            'total_xp'       => $newXp,
            'streak_days'    => $currentStreak,
            'unlocked_level' => $unlockedLevel,
            'is_replay'      => ($previousCompletions > 0),
            'stars_saved'    => $stars,
        ]);
    }

    public function getLeaderboard()
    {
        $xpCol = $this->detectColumn('users', ['xp_point', 'xp', 'total_xp', 'poin'], 'xp_point');
        $students = DB::table('users')
            ->whereIn('role', ['Siswa', 'player'])
            ->orderByDesc($xpCol)
            ->orderBy('id')
            ->get();

        $list = [];
        foreach ($students as $idx => $st) {
            $list[] = [
                'id'    => $st->id,
                'rank'  => (string) ($idx + 1),
                'name'  => $st->nama_lengkap,
                'kelas' => $st->kelas ?? '4 SD',
                'score' => (string) $this->getUserXpValue($st),
            ];
        }

        return response()->json([
            'status'      => 'success',
            'leaderboard' => $list,
        ]);
    }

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

    public function getDailyChallenges($userId)
    {
        $table = null;
        foreach (['daily_challenges', 'daily_quests', 'quests', 'challenges'] as $candidate) {
            if (Schema::hasTable($candidate)) {
                $table = $candidate;
                break;
            }
        }

        if (!$table) {
            return response()->json([
                'status'      => 'success',
                'claimed_ids' => [],
                'streak_days' => 0,
                'challenges'  => [],
            ]);
        }

        $this->ensureUserColumns();
        $this->ensureDailyProgressTable();
        $this->ensureLevelProgressTable();

        $now = $this->nowWib();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();
        $startOfToday = $now->copy()->startOfDay()->format('Y-m-d H:i:s');
        $endOfToday = $now->copy()->endOfDay()->format('Y-m-d H:i:s');

        $user = DB::table('users')->where('id', $userId)->first();
        $currentStreak = (int) ($user->streak_days ?? 0);
        $lastStreakDate = $user->last_streak_date ?? null;

        if ($user && $lastStreakDate !== null && $lastStreakDate !== $today && $lastStreakDate !== $yesterday && $currentStreak > 0) {
            $currentStreak = 0;
            $this->updateUserXpAndStreak($userId, ['streak_days' => 0]);
        }

        $claimedQuery = DB::table('user_daily_progress')->where('user_id', $userId);
        if (Schema::hasColumn('user_daily_progress', 'progress_date')) {
            $claimedQuery->where('progress_date', $today);
        }
        if (Schema::hasColumn('user_daily_progress', 'is_completed')) {
            $claimedQuery->where('is_completed', 1);
        } elseif (Schema::hasColumn('user_daily_progress', 'status')) {
            $claimedQuery->whereIn('status', [1, '1', 'completed', 'claimed', true]);
        }

        $claimedRows = $claimedQuery
            ->pluck('challenge_id')
            ->map(fn ($id) => (string) $id)
            ->toArray();

        // Sinkronisasi streak jika 3/3 misi sudah diklaim hari ini namun streak belum tercatat
        if (count($claimedRows) >= 3 && $lastStreakDate !== $today) {
            $currentStreak += 1;
            $lastStreakDate = $today;
            $this->updateUserXpAndStreak($userId, [
                'streak_days'      => $currentStreak,
                'last_streak_date' => $today,
            ]);
        }

        $todayEarnedXp = 0;
        $todaySpokCount = 0;
        $todayReadingCount = 0;
        $todayEssayCount = 0;
        $todayTotalLevels = 0;
        $todayWinStreak = 0;

        if (Schema::hasTable('game_sessions')) {
            $sessionQuery = DB::table('game_sessions')->where('user_id', $userId);
            $dateCols = array_values(array_filter(
                ['played_at', 'created_at', 'updated_at'],
                fn ($c) => Schema::hasColumn('game_sessions', $c)
            ));
            if (!empty($dateCols)) {
                $sessionQuery->where(function ($q) use ($dateCols, $startOfToday, $endOfToday) {
                    foreach ($dateCols as $dc) {
                        $q->orWhereBetween($dc, [$startOfToday, $endOfToday]);
                    }
                });
            }

            $allTodaySessions = $sessionQuery->orderBy('id')->get();
            $sessLvlCol = $this->detectColumn('game_sessions', ['level', 'level_number', 'level_id'], '');

            foreach ($allTodaySessions as $sess) {
                $won = Schema::hasColumn('game_sessions', 'is_completed')
                    ? ((int) ($sess->is_completed ?? 0) === 1)
                    : ((int) ($sess->score ?? 0) > 0);

                if ($won) {
                    $todayTotalLevels++;
                    $todayWinStreak++;
                    $lvl = $sessLvlCol !== '' ? (int) ($sess->$sessLvlCol ?? 1) : 1;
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

        if (Schema::hasTable('user_level_progress')) {
            $lvlQuery = DB::table('user_level_progress')
                ->where('user_id', $userId)
                ->where('is_completed', 1);

            $ulpDateCols = array_values(array_filter(
                ['updated_at', 'created_at'],
                fn ($c) => Schema::hasColumn('user_level_progress', $c)
            ));
            if (!empty($ulpDateCols)) {
                $lvlQuery->where(function ($q) use ($ulpDateCols, $startOfToday, $endOfToday) {
                    foreach ($ulpDateCols as $dc) {
                        $q->orWhereBetween($dc, [$startOfToday, $endOfToday]);
                    }
                });
            }

            $todayLevelsRows = $lvlQuery->get();
            $levelCol = $this->detectColumn('user_level_progress', ['level_number', 'level', 'level_id'], 'level_number');

            $spokProg = 0;
            $readProg = 0;
            $essayProg = 0;
            $xpProg = 0;
            $totalPlaysToday = 0;
            foreach ($todayLevelsRows as $lr) {
                $lvl = (int) ($lr->$levelCol ?? 1);
                $plays = max(1, (int) ($lr->play_count ?? 1));
                $totalPlaysToday += $plays;
                $mod = $lvl % 3;
                if ($mod === 1) {
                    $spokProg += $plays;
                    $xpProg += 25 * $plays;
                } elseif ($mod === 2) {
                    $readProg += $plays;
                    $xpProg += 75 * $plays;
                } else {
                    $essayProg += $plays;
                    $xpProg += 100 * $plays;
                }
            }

            $todaySpokCount = max($todaySpokCount, $spokProg);
            $todayReadingCount = max($todayReadingCount, $readProg);
            $todayEssayCount = max($todayEssayCount, $essayProg);
            $todayTotalLevels = max($todayTotalLevels, $totalPlaysToday);
            $todayWinStreak = max($todayWinStreak, $todayTotalLevels);
            $todayEarnedXp = max($todayEarnedXp, $xpProg);
        }

        if (!empty($claimedRows)) {
            $rewardCol = $this->detectColumn($table, ['reward_amount', 'reward_xp', 'xp'], '');
            if ($rewardCol !== '') {
                $todayEarnedXp += (int) DB::table($table)->whereIn('id', $claimedRows)->sum($rewardCol);
            }
        }

        $activeCol = $this->detectColumn($table, ['is_active', 'active', 'status', 'is_published'], '');
        $rows = [];
        if ($activeCol !== '') {
            $activeRows = DB::table($table)
                ->where($activeCol, 1)
                ->orderBy('id')
                ->limit(3)
                ->get()
                ->all();
            if (!empty($activeRows)) {
                $rows = $activeRows;
            }
        }

        if (empty($rows)) {
            $allRows = DB::table($table)->orderBy('id')->get()->all();
            $yesterdayRows = $this->pickDailyChallengesForDate($allRows, $yesterday, []);
            $yesterdayIds = array_map(fn ($r) => (string) $r->id, $yesterdayRows);
            $rows = $this->pickDailyChallengesForDate($allRows, $today, $yesterdayIds);
        }

        $challenges = [];
        foreach ($rows as $row) {
            $idStr = (string) $row->id;
            $isClaimed = in_array($idStr, $claimedRows, true);

            $title = $row->title ?? $row->judul ?? $row->name ?? $row->description ?? 'Misi Harian';
            $target = max((int) ($row->target_value ?? $row->target ?? $row->goal ?? 1), 1);
            $rewardAmount = (int) ($row->reward_amount ?? $row->reward_xp ?? $row->xp ?? 25);

            if ($rewardAmount >= 100) {
                $tier = 'gold';
            } elseif ($rewardAmount >= 50) {
                $tier = 'silver';
            } else {
                $tier = 'bronze';
            }

            $current = 0;
            $lower = strtolower($title);
            if ($isClaimed) {
                $current = $target;
            } elseif (str_contains($lower, 'poin') || str_contains($lower, 'xp')) {
                $current = min($todayEarnedXp, $target);
            } elseif (str_contains($lower, 'tanpa kalah')) {
                $current = min($todayWinStreak, $target);
            } elseif (str_contains($lower, 'spok') || str_contains($lower, 'susun kalimat')) {
                $current = min($todaySpokCount, $target);
            } elseif (str_contains($lower, 'baca') || str_contains($lower, 'reading')) {
                $current = min($todayReadingCount, $target);
            } elseif (str_contains($lower, 'esai') || str_contains($lower, 'tulis') || str_contains($lower, 'writing')) {
                $current = min($todayEssayCount, $target);
            } elseif (
                str_contains($lower, 'level') ||
                str_contains($lower, 'permainan') ||
                str_contains($lower, 'main') ||
                str_contains($lower, 'tantangan') ||
                str_contains($lower, 'selesaikan')
            ) {
                $current = min($todayTotalLevels, $target);
            }

            $savedProg = DB::table('user_daily_progress')
                ->where('user_id', $userId)
                ->where('challenge_id', $row->id)
                ->where('progress_date', $today)
                ->first();
            $savedValue = $savedProg ? (int) ($savedProg->current_value ?? 0) : 0;

            if ($isClaimed) {
                $current = $target;
            } else {
                $current = min(max($current, $savedValue), $target);
            }

            $challenges[] = [
                'id'            => $row->id,
                'title'         => $title,
                'icon_type'     => $row->icon_type ?? 'spok',
                'current'       => $current,
                'target'        => $target,
                'is_claimed'    => $isClaimed,
                'reward_amount' => $rewardAmount,
                'chest_tier'    => $tier,
                'reward'        => '+' . $rewardAmount . ' XP',
            ];
        }

        return response()->json([
            'status'          => 'success',
            'date'            => $today,
            'streak_days'     => $currentStreak,
            'streak_active'   => ($lastStreakDate === $today),
            'claimed_ids'     => $claimedRows,
            'challenges'      => $challenges,
        ]);
    }

    public function claimDailyChallenge(Request $request, $userId)
    {
        $challengeId  = (int) $request->input('challenge_id');
        $rewardXp     = (int) $request->input('reward_xp', 25);

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 404);
        }

        $this->ensureUserColumns();
        $this->ensureDailyProgressTable();
        $now = $this->nowWib();
        $today = $now->toDateString();

        $existingRow = DB::table('user_daily_progress')
            ->where('user_id', $userId)
            ->where('challenge_id', $challengeId)
            ->where('progress_date', $today)
            ->first();

        if ($existingRow && (int) ($existingRow->is_completed ?? 0) === 1) {
            return response()->json([
                'status'           => 'success',
                'already_claimed'  => true,
                'xp_point'         => $this->getUserXpValue($user),
                'streak_days'      => (int) ($user->streak_days ?? 0),
                'streak_increased' => false,
                'bonus_3_days'     => false,
            ]);
        }

        if ($existingRow) {
            DB::table('user_daily_progress')
                ->where('id', $existingRow->id)
                ->update([
                    'current_value' => 999,
                    'is_completed'  => 1,
                    'updated_at'    => $now,
                ]);
        } else {
            $this->insertSafe('user_daily_progress', [
                'user_id'       => $userId,
                'challenge_id'  => $challengeId,
                'progress_date' => $today,
                'current_value' => 999,
                'is_completed'  => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        $totalClaimedToday = (int) DB::table('user_daily_progress')
            ->where('user_id', $userId)
            ->where('progress_date', $today)
            ->where('is_completed', 1)
            ->count();

        $yesterday = $now->copy()->subDay()->toDateString();
        $lastStreakDate = $user->last_streak_date ?? null;

        $currentStreak = (int) ($user->streak_days ?? 0);
        $newXp = $this->getUserXpValue($user) + $rewardXp;
        $streakIncreased = false;
        $bonus3Days = false;

        if ($lastStreakDate !== null && $lastStreakDate !== $today && $lastStreakDate !== $yesterday) {
            $currentStreak = 0;
        }

        if ($totalClaimedToday >= 3 && $lastStreakDate !== $today) {
            $currentStreak += 1;
            $lastStreakDate = $today;
            $streakIncreased = true;

            if ($currentStreak > 0 && $currentStreak % 3 === 0) {
                $newXp += 100;
                $bonus3Days = true;
            }
        }

        $this->updateUserXpAndStreak($userId, [
            'xp'               => $newXp,
            'streak_days'      => $currentStreak,
            'last_streak_date' => $lastStreakDate,
        ]);

        return response()->json([
            'status'           => 'success',
            'xp_point'         => $newXp,
            'streak_days'      => $currentStreak,
            'streak_increased' => $streakIncreased,
            'bonus_3_days'     => $bonus3Days,
        ]);
    }

    public function serveStorageFile($path)
    {
        $clean = ltrim(str_replace(['..', '\\'], ['', '/'], (string) $path), '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        $candidates = [
            storage_path('app/public/' . $clean),
            public_path('storage/' . $clean),
            public_path($clean),
        ];

        foreach ($candidates as $fullPath) {
            if (file_exists($fullPath) && is_file($fullPath)) {
                return response()->file($fullPath, [
                    'Access-Control-Allow-Origin' => '*',
                ]);
            }
        }

        return response()->json(['message' => 'File not found', 'checked' => $clean], 404);
    }

    public function getLearningModules()
    {
        $table = Schema::hasTable('learning_modules')
            ? 'learning_modules'
            : (Schema::hasTable('moduls') ? 'moduls' : null);

        if (!$table) {
            return response()->json(['status' => 'success', 'modules' => []]);
        }

        $query = DB::table($table)->orderByDesc('id');

        if (Schema::hasColumn($table, 'is_published')) {
            $query->where('is_published', 1);
        } elseif (Schema::hasColumn($table, 'is_shared')) {
            $query->where('is_shared', 1);
        } elseif (Schema::hasColumn($table, 'is_active')) {
            $query->where('is_active', 1);
        }

        $host = request()->getSchemeAndHttpHost();

        $toFullStorageUrl = function (?string $rawPath) use ($host): string {
            $path = trim((string) $rawPath);
            if ($path === '') {
                return '';
            }
            if (
                str_starts_with($path, 'http://') ||
                str_starts_with($path, 'https://') ||
                str_starts_with($path, 'data:image')
            ) {
                return $path;
            }
            $clean = ltrim(str_replace('\\', '/', $path), '/');
            if (str_starts_with($clean, 'public/')) {
                $clean = substr($clean, 7);
            }
            if (str_starts_with($clean, 'storage/')) {
                $clean = substr($clean, 8);
            }
            return $host . '/api/storage-file/' . $clean;
        };

        $modules = $query->get()->map(function ($m) use ($toFullStorageUrl) {
            $rawCover = $m->cover_image ?? $m->cover_url ?? $m->cover_path ?? $m->cover ?? $m->image ?? $m->thumbnail ?? '';
            $rawFile  = $m->file_path ?? $m->file_url ?? $m->document_path ?? $m->pdf_url ?? $m->file ?? '';

            $coverUrl = $toFullStorageUrl($rawCover);
            $fileUrl  = $toFullStorageUrl($rawFile);

            return [
                'id'          => $m->id,
                'title'       => $m->title ?? $m->judul ?? 'Materi LKPD',
                'subtitle'    => $m->subtitle ?? $m->grade_level ?? $m->kelas ?? 'Kelas 4 SD',
                'difficulty'  => $m->difficulty ?? 'Mudah',
                'description' => $m->description ?? $m->content ?? $m->deskripsi ?? '',
                'content'     => $m->description ?? $m->content ?? $m->deskripsi ?? '',
                'cover_image' => $coverUrl,
                'cover_url'   => $coverUrl,
                'file_path'   => $fileUrl,
                'file_url'    => $fileUrl,
            ];
        })->values();

        return response()->json([
            'status'  => 'success',
            'modules' => $modules,
        ]);
    }

    public function joinClass(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|integer',
            'class_code' => 'required|string|max:30',
        ]);

        $code = strtoupper(trim($request->input('class_code')));
        $userId = (int) $request->input('user_id');

        $classTable = null;
        foreach (['classrooms', 'classes', 'school_classes', 'class_rooms', 'kelas'] as $candidate) {
            if (Schema::hasTable($candidate)) {
                $classTable = $candidate;
                break;
            }
        }

        if (!$classTable) {
            return response()->json(['status' => 'error', 'message' => 'Tabel kelas belum tersedia'], 404);
        }

        $codeCol = $this->detectColumn($classTable, ['class_code', 'code', 'kode_kelas'], 'class_code');
        $nameCol = $this->detectColumn($classTable, ['class_name', 'name', 'nama_kelas'], 'class_name');

        $classRow = DB::table($classTable)
            ->whereRaw("UPPER(TRIM(CAST($codeCol AS CHAR))) = ?", [$code])
            ->first();

        if (!$classRow) {
            return response()->json(['status' => 'error', 'message' => 'Kode kelas tidak ditemukan!'], 404);
        }

        $className = (string) ($classRow->$nameCol ?? $code);
        $now = $this->nowWib();

        $userUpdate = ['updated_at' => $now];
        if (Schema::hasColumn('users', 'class_code')) {
            $userUpdate['class_code'] = $code;
        }
        if (Schema::hasColumn('users', 'kelas')) {
            $userUpdate['kelas'] = $className;
        }
        DB::table('users')->where('id', $userId)->update($userUpdate);

        if (Schema::hasTable('class_students')) {
            $existsStudent = DB::table('class_students')
                ->where('class_id', $classRow->id)
                ->where('user_id', $userId)
                ->first();
            if ($existsStudent) {
                DB::table('class_students')->where('id', $existsStudent->id)->update(['updated_at' => $now]);
            } else {
                $this->insertSafe('class_students', [
                    'class_id'   => $classRow->id,
                    'user_id'    => $userId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        return response()->json([
            'status'     => 'success',
            'message'    => 'Berhasil bergabung ke kelas ' . $className,
            'class_id'   => $classRow->id,
            'class_code' => $code,
            'class_name' => $className,
        ]);
    }

    public function getUserProfile($userId)
    {
        $this->ensureUserColumns();
        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 404);
        }

        $now = $this->nowWib();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();
        $lastStreakDate = $user->last_streak_date ?? null;
        $currentStreak = (int) ($user->streak_days ?? 0);

        if ($lastStreakDate !== null && $lastStreakDate !== $today && $lastStreakDate !== $yesterday && $currentStreak > 0) {
            $currentStreak = 0;
            $this->updateUserXpAndStreak($userId, ['streak_days' => 0]);
        }

        $nisnVal = '-';
        foreach (['nisn_nip', 'nisn', 'nomor_induk'] as $col) {
            if (isset($user->$col) && trim((string) $user->$col) !== '') {
                $nisnVal = (string) $user->$col;
                break;
            }
        }

        $birthVal = '-';
        foreach (['tanggal_lahir', 'birth_date', 'tgl_lahir'] as $col) {
            if (isset($user->$col) && trim((string) $user->$col) !== '') {
                $birthVal = (string) $user->$col;
                break;
            }
        }

        return response()->json([
            'status'  => 'success',
            'profile' => [
                'id'           => $user->id,
                'name'         => $user->nama_lengkap,
                'username'     => $user->username ?? '',
                'nisn'         => $nisnVal,
                'birth_date'   => $birthVal,
                'phone'        => $user->no_telepon ?? '-',
                'grade_class'  => $user->kelas ?? '4 SD',
                'class_code'   => Schema::hasColumn('users', 'class_code') ? ($user->class_code ?? '') : '',
                'xp_point'     => $this->getUserXpValue($user),
                'streak_days'  => $currentStreak,
                'avatar_photo' => Schema::hasColumn('users', 'avatar_photo') ? ($user->avatar_photo ?? '') : '',
            ],
        ]);
    }

    public function updateUserProfile(Request $request, $userId)
    {
        try {
            if (!Schema::hasColumn('users', 'nisn_nip')) {
                Schema::table('users', function ($table) {
                    $table->string('nisn_nip', 50)->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'tanggal_lahir')) {
                Schema::table('users', function ($table) {
                    $table->string('tanggal_lahir', 50)->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'avatar_photo')) {
                Schema::table('users', function ($table) {
                    $table->longText('avatar_photo')->nullable();
                });
            }
        } catch (\Throwable $e) {
            Log::warning('updateUserProfile schema warning: ' . $e->getMessage());
        }

        $updateData = [];
        if (Schema::hasColumn('users', 'updated_at')) {
            $updateData['updated_at'] = $this->nowWib();
        }

        if ($request->filled('name') && Schema::hasColumn('users', 'nama_lengkap')) {
            $updateData['nama_lengkap'] = trim((string) $request->input('name'));
        }

        $cleanUsername = '';
        if ($request->has('username') && Schema::hasColumn('users', 'username')) {
            $rawUser = trim((string) $request->input('username'));
            if ($rawUser !== '' && $rawUser !== '-') {
                $cleanUsername = preg_replace('/[^a-zA-Z0-9._-]/', '', $rawUser);
                if ($cleanUsername !== '') {
                    $updateData['username'] = $cleanUsername;
                }
            }
        }

        if ($request->has('nisn')) {
            $nisnCol = $this->detectColumn('users', ['nisn_nip', 'nisn', 'nomor_induk'], 'nisn_nip');
            $updateData[$nisnCol] = trim((string) $request->input('nisn', '-'));
        }
        if ($request->has('birth_date')) {
            $birthCol = $this->detectColumn('users', ['tanggal_lahir', 'birth_date', 'tgl_lahir'], 'tanggal_lahir');
            $rawBirth = trim((string) $request->input('birth_date', ''));
            $updateData[$birthCol] = ($rawBirth === '' || $rawBirth === '-') ? null : $rawBirth;
        }
        if ($request->has('phone') && Schema::hasColumn('users', 'no_telepon')) {
            $updateData['no_telepon'] = trim((string) $request->input('phone', '-'));
        }
        if ($request->has('grade_class') && Schema::hasColumn('users', 'kelas')) {
            $rawClass = trim((string) $request->input('grade_class', ''));
            if ($rawClass !== '' && !str_starts_with(strtoupper($rawClass), 'SR-')) {
                $updateData['kelas'] = $rawClass;
            }
        }
        if ($request->has('avatar_photo')) {
            $updateData['avatar_photo'] = $request->input('avatar_photo');
        }

        if (!empty($updateData)) {
            DB::table('users')->where('id', $userId)->update($updateData);
        }

        $updatedUser = DB::table('users')->where('id', $userId)->first();

        return response()->json([
            'status'   => 'success',
            'message'  => 'Profil berhasil diperbarui!',
            'username' => $updatedUser->username ?? $cleanUsername,
        ]);
    }

    public function getNotifications($userId)
    {
        return response()->json([
            'status'        => 'success',
            'notifications' => [
                [
                    'title'     => 'Misi Baru:',
                    'body'      => 'Misi harian telah dibuka. Selesaikan dan dapatkan hadiahnya!',
                    'time'      => 'Hari ini',
                    'is_unread' => true,
                ],
                [
                    'title'     => 'Selamat Datang di Syntax Rush:',
                    'body'      => 'Susun kalimat SPOK, baca cerita, dan raih peringkat teratas di Leaderboard!',
                    'time'      => 'Sistem',
                    'is_unread' => false,
                ],
            ],
        ]);
    }
}