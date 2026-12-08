<?php

use App\Http\Controllers\Admin\ClassManagementController;
use App\Http\Controllers\Admin\ControlController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LearningCmsController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Api\GameApiController;
use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;


Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::file($filePath);
})->where('path', '.*');

Route::get('/media/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::file($filePath);
})->where('path', '.*')->name('media.serve');

// Halaman Landing Page Publik
Route::view('/', 'public/landing')->name('home');

// Autentikasi (Hanya untuk tamu / belum login — otomatis dialihkan jika menekan Back setelah login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (Hanya untuk pengguna yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin Syntax Rush (Wajib Login & Role Pengelola: Superadmin, Admin, atau Guru)
Route::middleware(['auth', 'role:Superadmin,Admin,Guru'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Submenu Question Bank: Susun SPOK
    Route::get('/question-bank/spok', [QuestionController::class, 'indexSpok'])->name('questions.spok');
    Route::post('/question-bank/spok', [QuestionController::class, 'storeSpok'])->name('questions.spok.store');
    Route::put('/question-bank/spok/{question}', [QuestionController::class, 'updateSpok'])->name('questions.spok.update');

    // Submenu Question Bank: Membaca & Kuis
    Route::get('/question-bank/membaca', [QuestionController::class, 'indexReading'])->name('questions.reading');
    Route::post('/question-bank/membaca', [QuestionController::class, 'storeReading'])->name('questions.reading.store');
    Route::put('/question-bank/membaca/{question}', [QuestionController::class, 'updateReading'])->name('questions.reading.update');

    // Submenu Question Bank: Menulis Esai
    Route::get('/question-bank/esai', [QuestionController::class, 'indexEssay'])->name('questions.essay');
    Route::post('/question-bank/esai', [QuestionController::class, 'storeEssay'])->name('questions.essay.store');
    Route::put('/question-bank/esai/{question}', [QuestionController::class, 'updateEssay'])->name('questions.essay.update');

    // Hapus Soal (Semua Tipe)
    Route::delete('/question-bank/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    
    // Control (Leaderboard & Daily Challenges)
    Route::get('/control', [ControlController::class, 'index'])->name('control');
    Route::post('/control/challenges', [ControlController::class, 'storeChallenge'])
        ->middleware('role:Superadmin,Admin')
        ->name('control.challenges.store');
    Route::put('/control/challenges/{dailyChallenge}', [ControlController::class, 'updateChallenge'])->name('control.challenges.update');
    Route::delete('/control/challenges/{dailyChallenge}', [ControlController::class, 'destroyChallenge'])->name('control.challenges.destroy');
    
    // Learning CMS
    Route::get('/learning-cms', [LearningCmsController::class, 'index'])->name('cms');
    Route::post('/learning-cms', [LearningCmsController::class, 'store'])->name('cms.store');
    Route::put('/learning-cms/{learningModule}', [LearningCmsController::class, 'update'])->name('cms.update');
    Route::patch('/learning-cms/{learningModule}/toggle-publish', [LearningCmsController::class, 'togglePublish'])->name('cms.toggle');
    Route::delete('/learning-cms/{learningModule}', [LearningCmsController::class, 'destroy'])->name('cms.destroy');

    // Class Management (Guru G4 & G5)
    Route::get('/class-management', [ClassManagementController::class, 'index'])->name('classes.index');
    Route::post('/class-management/generate', [ClassManagementController::class, 'generateCode'])->name('classes.generate');
    Route::delete('/class-management/{id}', [ClassManagementController::class, 'destroy'])->name('classes.destroy');

    // Settings (Profile, Password, General, Notifications)
    Route::get('/settings', [SystemSettingController::class, 'index'])->name('settings');
    Route::post('/settings/profile', [SystemSettingController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password', [SystemSettingController::class, 'updatePassword'])->name('settings.password');

    // Submenu User Management: Players / Siswa
    Route::get('/user-management/players', [UserManagementController::class, 'indexPlayers'])->name('users.players');
    Route::put('/user-management/players/{user}', [UserManagementController::class, 'updatePlayer'])->name('users.players.update');
    Route::patch('/user-management/players/{user}/toggle-status', [UserManagementController::class, 'togglePlayerStatus'])->name('users.players.toggle');

    // Submenu User Management: Admin / Pengelola (Hanya Superadmin & Admin — Guru Diblokir)
    Route::middleware('role:Superadmin,Admin')->group(function () {
        Route::get('/user-management/admins', [UserManagementController::class, 'indexAdmins'])->name('users.admins');
        Route::put('/user-management/admins/{user}', [UserManagementController::class, 'updateAdmin'])->name('users.admins.update');
        Route::patch('/user-management/admins/{user}/approve', [UserManagementController::class, 'approveAdmin'])->name('users.admins.approve');

        // Hanya Superadmin yang bisa menambahkan pengelola baru lewat tabel
        Route::post('/user-management/admins', [UserManagementController::class, 'storeAdmin'])
            ->middleware('role:Superadmin')
            ->name('users.admins.store');
    });

    // Hapus Akun (Pemain maupun Admin)
    Route::delete('/user-management/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
});

// =========================================================================
// REST API UNTUK APLIKASI MOBILE & WEB FLUTTER SYNTAX RUSH
// =========================================================================
Route::options('/api/{any}', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With');
})->where('any', '.*');

Route::prefix('api')
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->middleware([\App\Http\Middleware\CorsMiddleware::class])
    ->group(function () {
        // Autentikasi Mobile
        Route::post('/login', [GameApiController::class, 'login']);
        Route::post('/register', [GameApiController::class, 'register']);

        // Progres Level & Soal
        Route::get('/users/{userId}/levels', [GameApiController::class, 'getUserLevelProgress']);
        Route::get('/levels/{level}/questions', [GameApiController::class, 'getQuestionsByLevel']);
        Route::post('/levels/{level}/submit', [GameApiController::class, 'submitLevelResult']);
        Route::post('/users/{userId}/daily-challenges/claim', [GameApiController::class, 'claimDailyChallenge']);

        // Leaderboard, Misi Harian & Materi LKPD
        Route::get('/leaderboard', [GameApiController::class, 'getLeaderboard']);
        Route::get('/users/{userId}/daily-challenges', [GameApiController::class, 'getDailyChallenges']);
        Route::get('/learning-modules', [GameApiController::class, 'getLearningModules']);

        // Profil & Notifikasi Siswa
        Route::get('/users/{userId}/profile', [GameApiController::class, 'getUserProfile']);
        Route::post('/users/{userId}/profile', [GameApiController::class, 'updateUserProfile']);
        Route::get('/users/{userId}/notifications', [GameApiController::class, 'getNotifications']);

        // Quick Rush & Gabung Kelas
        Route::get('/quick-rush/question', [GameApiController::class, 'getQuickRushQuestion']);
        Route::post('/classes/join', [GameApiController::class, 'joinClass']);
    });