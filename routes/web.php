<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminValidationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PortfolioController;
use App\Models\Mission;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;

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

Route::get('/login', function () {
    $hasTables = Schema::hasTable('users') && Schema::hasTable('submissions');
    $studentCount = $hasTables ? User::where('role', 'mahasiswa')->count() : 0;
    $totalXp = $hasTables ? User::where('role', 'mahasiswa')->sum('xp') : 0;
    $approvedCount = $hasTables ? Submission::where('status', 'Disetujui')->count() : 0;
    return view('auth.login', compact('studentCount', 'totalXp', 'approvedCount'));
})->name('login');

Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
Route::get('/admin/submissions', [AdminValidationController::class, 'index'])->name('admin.submissions');
Route::post('/admin/submissions/{submission}/status', [AdminValidationController::class, 'updateStatus'])->name('admin.submissions.status');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/missions', [MissionController::class, 'index'])->name('missions.index');
Route::get('/missions/{mission}/register', [MissionController::class, 'register'])->name('missions.register');
Route::post('/missions/{mission}/register', [MissionController::class, 'storeRegistration'])->name('missions.register.store');
Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
Route::post('/teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.members.store');
Route::post('/teams/{team}/respond', [TeamController::class, 'respondInvite'])->name('teams.respond');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
