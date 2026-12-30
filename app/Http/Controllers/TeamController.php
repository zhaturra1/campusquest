<?php

namespace App\Http\Controllers;

use App\Models\CommunityMessage;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * EPIC 5: Team Quest / Fitur Kolaborasi
 * PIC: Anggita Cahyati Hidayat (103032400041)
 */
class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::with(['leader', 'members'])->orderByDesc('total_xp')->get();
        $students = User::where('role', 'mahasiswa')->orderBy('name')->get();

        $selectedTeamId = (int) $request->query('team_id', 0);
        $primaryTeam = $selectedTeamId > 0
            ? ($teams->firstWhere('id', $selectedTeamId) ?? $teams->first())
            : $teams->first();

        $memberIds = $primaryTeam ? $primaryTeam->members->pluck('id')->all() : [];
        $availableStudents = $students->reject(fn ($s) => in_array($s->id, $memberIds, true))->values();

        $currentPic = $request->user();
        $declinedIds = $request->session()->get('declined_team_ids', []);
        $pendingInvites = $currentPic
            ? $teams->filter(fn ($t) => ! $t->members->contains('id', $currentPic->id) && ! in_array($t->id, $declinedIds, true))->values()
            : collect();

        $communityMessages = CommunityMessage::with(['user', 'replies.user'])
            ->whereNull('parent_id')
            ->latest()
            ->take(40)
            ->get();

        return view('teams.index', compact(
            'teams',
            'primaryTeam',
            'students',
            'availableStudents',
            'pendingInvites',
            'currentPic',
            'communityMessages'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'quest_target' => 'required|string|max:140',
        ]);

        $leader = $request->user();
        abort_unless($leader, 403);

        $team = DB::transaction(function () use ($validated, $leader) {
            $created = Team::create([
                'name' => trim($validated['name']),
                'quest_target' => trim($validated['quest_target']),
                'leader_id' => $leader->id,
                'total_xp' => (int) ($leader->xp ?? 0),
                'progress_percent' => 10,
            ]);

            $created->members()->syncWithoutDetaching([
                $leader->id => ['role_in_team' => 'Ketua Tim'],
            ]);

            return $created;
        });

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

        $actor = $request->user();
        abort_unless($actor, 403);

        $isAuthorized = (int) $team->leader_id === (int) $actor->id
            || $team->members()->where('users.id', $actor->id)->exists();
        abort_unless($isAuthorized, 403);

        $student = null;
        if (! empty($validated['user_id'])) {
            $student = User::where('role', 'mahasiswa')->find($validated['user_id']);
        } elseif (! empty($validated['username'])) {
            $handle = strtolower(ltrim(trim($validated['username']), '@'));
            $student = User::where('role', 'mahasiswa')
                ->where(function ($q) use ($handle) {
                    $q->whereRaw('LOWER(email) LIKE ?', [$handle . '@%'])
                        ->orWhereRaw('LOWER(name) = ?', [$handle]);
                })
                ->first();
        }

        if (! $student) {
            return redirect()->route('teams.index', ['team_id' => $team->id])
                ->withErrors(['username' => 'Username tidak ditemukan. Pilih dari daftar @username mahasiswa yang tersedia.']);
        }

        DB::transaction(function () use ($team, $student, $validated) {
            $team->members()->syncWithoutDetaching([
                $student->id => ['role_in_team' => $validated['role_in_team']],
            ]);

            $totalXp = (int) $team->members()->sum('users.xp');
            $team->update(['total_xp' => $totalXp]);
        });

        $handle = explode('@', (string) $student->email)[0];

        return redirect()->route('teams.index', ['team_id' => $team->id])
            ->with('success', "@{$handle} berhasil ditambahkan ke {$team->name} sebagai {$validated['role_in_team']}.");
    }

    public function respondInvite(Request $request, Team $team)
    {
        $validated = $request->validate([
            'action' => 'required|in:accept,decline',
        ]);

        $currentPic = $request->user();
        abort_unless($currentPic, 403);

        if ($validated['action'] === 'accept') {
            DB::transaction(function () use ($team, $currentPic) {
                $team->members()->syncWithoutDetaching([
                    $currentPic->id => ['role_in_team' => 'Anggota Kolaborasi'],
                ]);

                $totalXp = (int) $team->members()->sum('users.xp');
                $team->update(['total_xp' => $totalXp]);
            });

            $declined = $request->session()->get('declined_team_ids', []);
            $request->session()->put(
                'declined_team_ids',
                array_values(array_diff($declined, [$team->id]))
            );

            return redirect()->route('teams.index', ['team_id' => $team->id])
                ->with('success', "Undangan {$team->name} diterima.");
        }

        $declined = $request->session()->get('declined_team_ids', []);
        $request->session()->put(
            'declined_team_ids',
            array_values(array_unique(array_merge($declined, [$team->id])))
        );

        return redirect()->route('teams.index')
            ->with('success', "Undangan {$team->name} ditolak.");
    }

    public function storeMessage(Request $request)
    {
        $validated = $request->validate([
            'tag' => 'nullable|in:Proyek & Lomba,Olahraga,E-Sport,Organisasi,Siap Gabung',
            'body' => 'required|string|max:600',
            'parent_id' => 'nullable|exists:community_messages,id',
        ]);

        $author = $request->user();
        abort_unless($author, 403);

        $parent = ! empty($validated['parent_id'])
            ? CommunityMessage::find($validated['parent_id'])
            : null;

        CommunityMessage::create([
            'user_id' => $author->id,
            'parent_id' => $parent?->id,
            'tag' => $parent?->tag ?? ($validated['tag'] ?? 'Proyek & Lomba'),
            'body' => trim($validated['body']),
        ]);

        return redirect()->route('teams.index', ['tab' => 'komunitas'])
            ->with('success', $parent ? 'Balasan berhasil dikirim.' : 'Pesan komunitas berhasil dikirim.');
    }

    public function likeMessage(CommunityMessage $message)
    {
        $message->increment('likes_count');

        return redirect()->route('teams.index', ['tab' => 'komunitas']);
    }
}
