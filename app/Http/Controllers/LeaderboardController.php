<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;

/**
 * EPIC 3: Leaderboard & Peringkat
 * PIC: Nur Syadira (103032400123)
 */
class LeaderboardController extends Controller
{
    public function index()
    {
        $allBadges = Badge::orderBy('min_xp')->get();

        $players = User::where('role', 'mahasiswa')
            ->with('badges')
            ->orderByDesc('xp')
            ->get()
            ->map(function (User $player) use ($allBadges) {
                if ($player->badges->isEmpty()) {
                    $player->setRelation('badges', $allBadges->filter(fn ($b) => $player->xp >= $b->min_xp)->values());
                }

                return $player;
            });

        $faculties = $players->groupBy('faculty')->map(function ($group, $faculty) {
            return [
                'name' => $faculty,
                'total_xp' => $group->sum('xp'),
                'student_count' => $group->count(),
            ];
        })->sortByDesc('total_xp')->values();

        $teams = Team::withCount('members')
            ->orderByDesc('total_xp')
            ->get();

        $recentWins = Submission::where('status', 'Disetujui')
            ->with(['user', 'mission'])
            ->latest('validated_at')
            ->latest()
            ->take(4)
            ->get();

        // Active demo student matches header profile (Nathasya), fallback to top player
        $myIndex = $players->search(fn ($p) => $p->nim === '103032400001');
        if ($myIndex === false && $players->isNotEmpty()) {
            $myIndex = 0;
        }

        $myPlayer = $myIndex !== false ? $players->get($myIndex) : null;
        $myRank = $myIndex !== false ? $myIndex + 1 : null;
        $abovePlayer = ($myIndex !== false && $myIndex > 0) ? $players->get($myIndex - 1) : null;
        $xpToNext = ($myPlayer && $abovePlayer) ? max(1, $abovePlayer->xp - $myPlayer->xp + 1) : 0;

        return view('leaderboard', compact(
            'players',
            'faculties',
            'teams',
            'recentWins',
            'myPlayer',
            'myRank',
            'abovePlayer',
            'xpToNext'
        ));
    }
}
