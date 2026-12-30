<?php

use App\Http\Controllers\AdminValidationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\TeamController;
use App\Http\Middleware\EnsureAdmin;
use App\Models\Mission;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $hasTables = Schema::hasTable('users') && Schema::hasTable('missions') && Schema::hasTable('submissions') && Schema::hasTable('teams');
    $students = $hasTables ? User::where('role', 'mahasiswa')->orderByDesc('xp')->get() : collect();
    $studentCount = $students->count();
    $totalXp = $students->sum('xp');
    $approvedCount = $hasTables ? Submission::where('status', 'Disetujui')->count() : 0;
    $missionCount = $hasTables ? Mission::where('is_active', true)->count() : 0;
    $teamCount = $hasTables ? Team::count() : 0;
    $featuredMissions = $hasTables ? Mission::where('is_active', true)->orderByDesc('xp_reward')->take(3)->get() : collect();
    $topStudents = $students->take(3);

    return view('landing', compact(
        'studentCount',
        'totalXp',
        'approvedCount',
        'missionCount',
        'teamCount',
        'featuredMissions',
        'topStudents'
    ));
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/missions', [MissionController::class, 'index'])->name('missions.index');
    Route::get('/missions/{mission}/register', [MissionController::class, 'register'])->name('missions.register');
    Route::post('/missions/{mission}/register', [MissionController::class, 'storeRegistration'])->name('missions.register.store');
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::post('/teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.members.store');
    Route::post('/teams/{team}/respond', [TeamController::class, 'respondInvite'])->name('teams.respond');
    Route::post('/teams/messages', [TeamController::class, 'storeMessage'])->name('teams.messages.store');
    Route::post('/teams/messages/{message}/like', [TeamController::class, 'likeMessage'])->name('teams.messages.like');
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::post('/portfolio/profile', [PortfolioController::class, 'updateProfile'])->name('portfolio.profile.update');
    Route::post('/portfolio/stories', [PortfolioController::class, 'storeStory'])->name('portfolio.stories.store');
    Route::delete('/portfolio/stories/{story}', [PortfolioController::class, 'destroyStory'])->name('portfolio.stories.destroy');
    Route::post('/portfolio/experiences', [PortfolioController::class, 'storeExperience'])->name('portfolio.experiences.store');
    Route::delete('/portfolio/experiences/{experience}', [PortfolioController::class, 'destroyExperience'])->name('portfolio.experiences.destroy');
    Route::post('/notifications/read', function () {
        \App\Models\UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back();
    })->name('notifications.read');
});

Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/admin/submissions', [AdminValidationController::class, 'index'])->name('admin.submissions');
    Route::post('/admin/submissions/{submission}/status', [AdminValidationController::class, 'updateStatus'])->name('admin.submissions.status');

    // Epic 2 (Nathasya): kelola badge
    Route::get('/admin/badges', [\App\Http\Controllers\BadgeController::class, 'index'])->name('admin.badges.index');
    Route::post('/admin/badges', [\App\Http\Controllers\BadgeController::class, 'store'])->name('admin.badges.store');
    Route::put('/admin/badges/{badge}', [\App\Http\Controllers\BadgeController::class, 'update'])->name('admin.badges.update');
});
