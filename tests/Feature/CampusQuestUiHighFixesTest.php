<?php

namespace Tests\Feature;

use App\Models\Mission;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampusQuestUiHighFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_ui_pages_render_without_blocking_tailwind_cdn_and_persist_controls(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        // Public pages accessible without auth
        foreach (['/', '/login', '/register'] as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $res->assertDontSee('cdn.tailwindcss.com');
            $res->assertSee('css/tailwind.css');
        }

        // Landing page must not expose student NIMs or public ranking PII
        $this->get('/')
            ->assertDontSee('103032400001')
            ->assertDontSee('103032400035')
            ->assertDontSee('klasemen-mahasiswa');

        // Internal pages redirect guests to /login
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/submissions')->assertRedirect('/login');

        // Login as Mahasiswa (Anggita)
        $student = User::where('nim', '103032400041')->firstOrFail();
        $this->post('/login', [
            'identifier' => $student->nim,
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        foreach (['/dashboard', '/missions', '/submissions', '/leaderboard', '/teams', '/portfolio'] as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $res->assertDontSee('cdn.tailwindcss.com');
            $res->assertDontSee('jquery-3.7.1.min.js');
            $res->assertSee('css/tailwind.css');
        }

        // Student cannot access Admin portal (FR-12)
        $this->get('/admin/submissions')->assertForbidden();
        $this->get('/dashboard')->assertDontSee('admin/submissions');

        $mission = Mission::orderByDesc('xp_reward')->firstOrFail();

        // Register for mission -> persists to mission_registrations DB table
        $this->get("/missions/{$mission->id}/register")->assertOk()->assertSee('Formulir Pendaftaran Peserta');
        $this->post("/missions/{$mission->id}/register", [
            'participant_name' => $student->name,
            'participant_nim' => $student->nim,
            'participant_email' => $student->email,
        ])->assertRedirect("/missions/{$mission->id}/register");

        $this->assertDatabaseHas('mission_registrations', [
            'user_id' => $student->id,
            'mission_id' => $mission->id,
        ]);

        $this->get("/submissions?mission_id={$mission->id}")
            ->assertOk()
            ->assertSee($mission->title)
            ->assertSee('Sudah Diikuti');

        // Real file upload submission (PDF)
        $fakePdf = UploadedFile::fake()->create('sk_panitia.pdf', 120, 'application/pdf');
        $this->post('/submissions', [
            'mission_id' => $mission->id,
            'participation_role' => 'Panitia Pelaksana',
            'activity_date' => '2026-12-20',
            'proof_file' => $fakePdf,
            'notes' => 'Divisi acara kampus.',
        ])->assertRedirect('/submissions');

        $createdSub = Submission::where('user_id', $student->id)
            ->where('mission_id', $mission->id)
            ->firstOrFail();

        $this->assertSame('Panitia Pelaksana', $createdSub->participation_role);
        $this->assertStringStartsWith('proofs/', $createdSub->proof_file);
        Storage::disk('public')->assertExists($createdSub->proof_file);

        // Duplicate submission for the same mission while Menunggu must be rejected (FR-27)
        $this->post('/submissions', [
            'mission_id' => $mission->id,
            'proof_file_name' => 'duplikat.pdf',
        ])->assertSessionHasErrors('mission_id');

        // Teams: add member, respond invite, create new team, invite by @username
        $primaryTeam = Team::where('name', 'Kelompok 5 WebPro')->firstOrFail();
        $candidate = User::where('nim', '103032400123')->firstOrFail();

        $this->post("/teams/{$primaryTeam->id}/members", [
            'user_id' => $candidate->id,
            'role_in_team' => 'Desainer UI/UX',
        ])->assertRedirect("/teams?team_id={$primaryTeam->id}");

        $this->assertDatabaseHas('team_members', [
            'team_id' => $primaryTeam->id,
            'user_id' => $candidate->id,
            'role_in_team' => 'Desainer UI/UX',
        ]);

        $otherTeam = Team::where('name', 'Tel-U Cyber Squad')->firstOrFail();
        $this->post("/teams/{$otherTeam->id}/respond", [
            'action' => 'decline',
        ])->assertRedirect('/teams');

        $this->post('/teams', [
            'name' => 'Tel-U Dev Squad',
            'quest_target' => 'Lomba Hackathon Inovasi Kampus',
        ])->assertRedirect();

        $this->assertDatabaseHas('teams', [
            'name' => 'Tel-U Dev Squad',
        ]);

        $this->post("/teams/{$primaryTeam->id}/members", [
            'username' => '@syadira',
            'role_in_team' => 'Software Engineer',
        ])->assertRedirect();

        $this->get('/teams')->assertSee('0 Permintaan');

        // Logout & Login as Admin -> approve student's submission & verify XP, Level, Badge, XpLog, Team XP, Notification!
        $xpBefore = $student->xp;
        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', [
            'identifier' => 'NIP-99001',
            'password' => 'password123',
        ])->assertRedirect('/admin/submissions');

        $this->get('/admin/submissions')
            ->assertOk()
            ->assertDontSee('Ke Portal Mahasiswa')
            ->assertDontSee('Basis Data Aktif SQLite');

        $this->post("/admin/submissions/{$createdSub->id}/status", [
            'status' => 'Disetujui',
            'admin_notes' => 'Bukti sah dan lengkap.',
        ])->assertRedirect('/admin/submissions');

        $student->refresh();
        $this->assertSame($xpBefore + $mission->xp_reward, $student->xp);
        $this->assertSame(9, $student->level); // 1850 + 500 = 2350 XP -> Level 9 per config/gamification.php (>= 2200)
        $this->assertGreaterThanOrEqual(4, $student->badges()->count());

        $this->assertDatabaseHas('xp_histories', [
            'user_id' => $student->id,
            'source_type' => 'submission',
            'source_id' => $createdSub->id,
            'amount' => $mission->xp_reward,
        ]);

        // Admin can access Kelola Badge page (Epic 2)
        $this->get('/admin/badges')->assertOk()->assertSee('Kelola Master Badge');

        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'is_read' => false,
        ]);

        // Re-approving must NOT grant double XP (FR-40)
        $this->post("/admin/submissions/{$createdSub->id}/status", [
            'status' => 'Disetujui',
        ])->assertRedirect('/admin/submissions');
        $student->refresh();
        $this->assertSame($xpBefore + $mission->xp_reward, $student->xp);

        // Student logs back in and marks notifications read
        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', [
            'identifier' => $student->nim,
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->post('/notifications/read')->assertRedirect();
        $this->assertDatabaseMissing('notifications', [
            'user_id' => $student->id,
            'is_read' => false,
        ]);

        // Logout & test Registration (FR-01 to FR-05)
        $this->post('/logout')->assertRedirect('/');
        $this->post('/register', [
            'name' => 'Raka Pratama',
            'nim' => '103032400199',
            'email' => 'raka@student.telkomuniversity.ac.id',
            'faculty' => 'Fakultas Informatika',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'nim' => '103032400199',
            'role' => 'mahasiswa',
            'xp' => 0,
            'level' => 1,
        ]);
    }
}
