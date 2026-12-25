<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Mission;
use App\Models\Submission;
use App\Models\User;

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

        return view('dashboard', compact(
            'student',
            'allBadges',
            'activeMissions',
            'totalApproved',
            'studentRank'
        ));
    }
}
