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

        $selectedTeamId = (int) $request->query('team_id', 0);
        $primaryTeam = $selectedTeamId > 0
            ? ($teams->firstWhere('id', $selectedTeamId) ?? $teams->first())
            : $teams->first();

        $memberIds = $primaryTeam ? $primaryTeam->members->pluck('id')->all() : [];
        $availableStudents = $students->reject(fn ($s) => in_array($s->id, $memberIds, true))->values();

        $currentPic = $students->firstWhere('nim', '103032400041') ?? $students->first();
        $declinedIds = $request->session()->get('declined_team_ids', []);
        $pendingInvites = $currentPic
            ? $teams->filter(fn ($t) => ! $t->members->contains('id', $currentPic->id) && ! in_array($t->id, $declinedIds, true))->values()
            : collect();

        return view('teams.index', compact('teams', 'primaryTeam', 'students', 'availableStudents', 'pendingInvites', 'currentPic'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'quest_target' => 'required|string|max:140',
        ]);

        $leader = User::where('nim', '103032400041')->first()
            ?? User::where('role', 'mahasiswa')->first();

        $team = Team::create([
            'name' => trim($validated['name']),
            'quest_target' => trim($validated['quest_target']),
            'leader_id' => $leader ? $leader->id : 1,
            'total_xp' => $leader ? $leader->xp : 0,
            'progress_percent' => 10,
        ]);

        if ($leader) {
            $team->members()->syncWithoutDetaching([
                $leader->id => ['role_in_team' => 'Ketua Tim'],
            ]);
        }

        return redirect()->route('teams.index', ['team_id' => $team->id])
            ->with('success', "Tim {$team->name} berhasil dibuat.");
    }

    public function addMember(Request $request, Team $team)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'username' => 'nullable|string|max:60',
            'role_in_team' => 'required|string|max:60',
        ]);

        $student = null;
        if (! empty($validated['user_id'])) {
            $student = User::find($validated['user_id']);
        } elseif (! empty($validated['username'])) {
            $handle = strtolower(ltrim(trim($validated['username']), '@'));
            $student = User::where('role', 'mahasiswa')->get()->first(function (User $u) use ($handle) {
                $emailHandle = strtolower(explode('@', (string) $u->email)[0]);

                return $emailHandle === $handle || strtolower($u->name) === $handle;
            });
        }

        if (! $student) {
            return redirect()->route('teams.index', ['team_id' => $team->id])
                ->withErrors(['username' => 'Username tidak ditemukan. Pilih dari daftar @username mahasiswa yang tersedia.']);
        }

        $team->members()->syncWithoutDetaching([
            $student->id => ['role_in_team' => $validated['role_in_team']],
        ]);
        $team->update(['total_xp' => $team->members()->sum('xp')]);

        $handle = explode('@', (string) $student->email)[0];

        return redirect()->route('teams.index', ['team_id' => $team->id])
            ->with('success', "@{$handle} berhasil ditambahkan ke {$team->name} sebagai {$validated['role_in_team']}.");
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
                ->with('success', "Undangan {$team->name} diterima.");
        }

        $declined = $request->session()->get('declined_team_ids', []);
        $request->session()->put('declined_team_ids', array_values(array_unique(array_merge($declined, [$team->id]))));

        return redirect()->route('teams.index')
            ->with('success', "Undangan {$team->name} ditolak.");
    }
}
