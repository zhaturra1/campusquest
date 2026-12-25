<?php

namespace Tests\Feature;

use App\Models\Mission;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampusQuestUiHighFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_ui_pages_render_without_blocking_tailwind_cdn_and_persist_controls(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/login', '/dashboard', '/missions', '/submissions', '/admin/submissions', '/leaderboard', '/teams', '/portfolio'] as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $res->assertDontSee('cdn.tailwindcss.com');
            $res->assertSee('css/tailwind.css');
        }

        $this->get('/')->assertSee('Masuk Portal SSO')->assertSee('9,820');
        $this->get('/dashboard')->assertDontSee('admin/submissions');
        $this->get('/admin/submissions')->assertDontSee('Ke Portal Mahasiswa');

        $student = User::where('nim', '103032400078')->firstOrFail();
        $mission = Mission::firstOrFail();

        $this->post('/submissions', [
            'user_id' => $student->id,
            'mission_id' => $mission->id,
            'participation_role' => 'Panitia Pelaksana',
            'proof_file_name' => 'sk_panitia.pdf',
            'notes' => 'Divisi acara kampus.',
        ])->assertRedirect('/submissions');

        $this->assertDatabaseHas('submissions', [
            'user_id' => $student->id,
            'notes' => '[Peran: Panitia Pelaksana] Divisi acara kampus.',
        ]);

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

        $this->get("/missions/{$mission->id}/register")->assertOk()->assertSee('Formulir Pendaftaran Peserta');
        $this->post("/missions/{$mission->id}/register", [
            'participant_name' => 'Fathurrahman Alfarizi',
            'participant_nim' => '103032400035',
            'participant_email' => 'fathur@student.telkomuniversity.ac.id',
        ])->assertRedirect("/missions/{$mission->id}/register");

        $this->get("/submissions?mission_id={$mission->id}")
            ->assertOk()
            ->assertSee($mission->title)
            ->assertSee('Sudah Diikuti');
    }
}
