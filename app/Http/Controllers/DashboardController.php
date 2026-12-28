<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Mission;
use App\Models\Submission;
use App\Models\User;
use App\Models\XpHistory;

/**
 * EPIC 2: Sistem Gamifikasi - XP, Level & Badge
 * PIC: Nathasya Yuan Maharani (103032400001)
 */
class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()
            ? User::with('badges')->find(auth()->id())
            : User::with('badges')->where('role', 'mahasiswa')->orderByDesc('xp')->first();
        $allBadges = Badge::all();
        $activeMissions = Mission::where('is_active', true)->take(3)->get();
        $totalApproved = $student
            ? Submission::where('user_id', $student->id)->where('status', 'Disetujui')->count()
            : Submission::where('status', 'Disetujui')->count();
        $studentRank = User::where('role', 'mahasiswa')
            ->where('xp', '>', $student ? $student->xp : 0)
            ->count() + 1;

        $levels = config('gamification.levels');
        $level = $student?->level ?? 1;
        $xp = $student?->xp ?? 0;
        $currentMin = $levels[$level] ?? 0;
        $nextLevelXp = $levels[$level + 1] ?? null; // null = level maksimal
        $progressPercent = $nextLevelXp
            ? max(0, min(100, (int) floor(($xp - $currentMin) / ($nextLevelXp - $currentMin) * 100)))
            : 100;
        $remainingXp = $nextLevelXp ? max(0, $nextLevelXp - $xp) : 0;
        $xpHistories = XpHistory::where('user_id', $student?->id)->latest()->take(5)->get();

        return view('dashboard', compact(
            'student',
            'allBadges',
            'activeMissions',
            'totalApproved',
            'studentRank',
            'nextLevelXp',
            'progressPercent',
            'remainingXp',
            'xpHistories'
        ));
    }
}