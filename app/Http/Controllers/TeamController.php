<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * EPIC 5: Team Quest / Fitur Kolaborasi
 * PIC: Anggita Cahyati Hidayat (103032400041)
 */
class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::with(['leader', 'members'])->orderByDesc('total_xp')->get();
        $students = User::where('role', 'mahasiswa')->get();

        $primaryTeam = $teams->first();
        $memberIds = $primaryTeam ? $primaryTeam->members->pluck('id')->all() : [];
        $availableStudents = $students->reject(fn ($s) => in_array($s->id, $memberIds, true))->values();

        $currentPic = $students->firstWhere('nim', '103032400041') ?? $students->first();
        $declinedIds = $request->session()->get('declined_team_ids', []);
        $pendingInvites = $currentPic
            ? $teams->filter(fn ($t) => ! $t->members->contains('id', $currentPic->id) && ! in_array($t->id, $declinedIds, true))->values()
            : collect();

        return view('teams.index', compact('teams', 'students', 'availableStudents', 'pendingInvites', 'currentPic'));
    }

    public function addMember(Request $request, Team $team)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_in_team' => 'required|string|max:60',
        ]);

        $team->members()->syncWithoutDetaching([
            $validated['user_id'] => ['role_in_team' => $validated['role_in_team']],
        ]);
        $team->update(['total_xp' => $team->members()->sum('xp')]);

        $addedStudent = User::find($validated['user_id']);

        return redirect()->route('teams.index')
            ->with('success', ($addedStudent->name ?? 'Mahasiswa') . " berhasil ditambahkan ke {$team->name} sebagai {$validated['role_in_team']}.");
    }

    public function respondInvite(Request $request, Team $team)
    {
        $validated = $request->validate([
            'action' => 'required|in:accept,decline',
        ]);

        $currentPic = User::where('nim', '103032400041')->first()
            ?? User::where('role', 'mahasiswa')->first();

        if ($validated['action'] === 'accept' && $currentPic) {
            $team->members()->syncWithoutDetaching([
                $currentPic->id => ['role_in_team' => 'Anggota Kolaborasi'],
            ]);
            $team->update(['total_xp' => $team->members()->sum('xp')]);

            return redirect()->route('teams.index')
                ->with('success', "Undangan kolaborasi {$team->name} diterima dan keanggotaan telah disimpan.");
        }

        $declined = $request->session()->get('declined_team_ids', []);
        $request->session()->put('declined_team_ids', array_values(array_unique(array_merge($declined, [$team->id]))));

        return redirect()->route('teams.index')
            ->with('success', "Undangan kolaborasi {$team->name} telah ditolak.");
    }
}
