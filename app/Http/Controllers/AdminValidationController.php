<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Mission;
use App\Models\Submission;
use App\Models\UserNotification;
use App\Models\XpLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * EPIC 1: Validasi Misi oleh Admin / Verifikator Kampus
 * PIC: Nayla Assyifa (103032400078)
 */
class AdminValidationController extends Controller
{
    public function index()
    {
        $submissions = Submission::with(['user', 'mission'])->latest()->get();
        $missions = Mission::where('is_active', true)->get();

        $pendingCount = $submissions->where('status', 'Menunggu')->count();
        $approvedCount = $submissions->where('status', 'Disetujui')->count();
        $rejectedCount = $submissions->where('status', 'Ditolak')->count();
        $totalDistributedXp = $submissions->where('status', 'Disetujui')->sum(fn ($s) => $s->mission->xp_reward ?? 0);

        return view('admin.submissions', compact(
            'submissions',
            'missions',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalDistributedXp'
        ));
    }

    public function updateStatus(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
            'notes' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $adminNote = trim((string) ($validated['admin_notes'] ?? $validated['notes'] ?? ''));
        $previousStatus = $submission->status;
        $xpReward = (int) ($submission->mission->xp_reward ?? 0);
        $missionTitle = $submission->mission->title ?? 'Misi Kampus';

        DB::transaction(function () use ($submission, $validated, $adminNote, $previousStatus, $xpReward, $missionTitle) {
            $submission->update([
                'status' => $validated['status'],
                'admin_notes' => $adminNote !== '' ? $adminNote : $submission->admin_notes,
                'validated_by' => auth()->id(),
                'validated_at' => now(),
            ]);

            $student = $submission->user;
            if (! $student) {
                return;
            }

            if ($validated['status'] === 'Disetujui' && $previousStatus !== 'Disetujui') {
                $newXp = (int) $student->xp + $xpReward;
                $newLevel = self::calculateLevel($newXp);

                $student->update([
                    'xp' => $newXp,
                    'level' => $newLevel,
                ]);

                XpLog::create([
                    'user_id' => $student->id,
                    'source_type' => 'submission',
                    'source_id' => $submission->id,
                    'amount' => $xpReward,
                    'description' => "Persetujuan misi: {$missionTitle}",
                ]);

                $eligibleBadgeIds = Badge::where('min_xp', '<=', $newXp)->pluck('id')->all();
                if (! empty($eligibleBadgeIds)) {
                    $syncPayload = [];
                    foreach ($eligibleBadgeIds as $badgeId) {
                        $syncPayload[$badgeId] = ['awarded_at' => now()];
                    }
                    $student->badges()->syncWithoutDetaching($syncPayload);
                }

                foreach ($student->teams()->get() as $team) {
                    $team->update(['total_xp' => $team->members()->sum('xp')]);
                }

                UserNotification::create([
                    'user_id' => $student->id,
                    'title' => "Pengajuan Disetujui (+{$xpReward} XP)",
                    'message' => "Bukti untuk {$missionTitle} telah disetujui. Total XP Anda sekarang " . number_format($newXp) . " XP (Level {$newLevel}).",
                    'is_read' => false,
                ]);
            } elseif ($validated['status'] === 'Ditolak') {
                $reason = $adminNote !== '' ? " Alasan: {$adminNote}" : '';
                UserNotification::create([
                    'user_id' => $student->id,
                    'title' => 'Pengajuan Ditolak',
                    'message' => "Pengajuan untuk {$missionTitle} perlu diperbaiki.{$reason}",
                    'is_read' => false,
                ]);
            }
        });

        $submission->refresh();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $submission->status,
                'xp_reward' => $xpReward,
                'student_name' => $submission->user->name ?? 'Mahasiswa',
                'message' => 'Status pengajuan berhasil diperbarui.',
            ]);
        }

        return redirect()->route('admin.submissions')
            ->with('success', "Status pengajuan " . ($submission->user->name ?? 'Mahasiswa') . " diperbarui menjadi {$submission->status}.");
    }

    // Thresholds match docs/05-Ketentuan-XP-Level-dan-Badge.md (Level 1..10+, +800 XP per level after 10)
    public static function calculateLevel(int $xp): int
    {
        $thresholds = [
            10 => 3200,
            9 => 2500,
            8 => 1950,
            7 => 1700,
            6 => 1400,
            5 => 1100,
            4 => 750,
            3 => 450,
            2 => 200,
            1 => 0,
        ];

        if ($xp >= 4000) {
            return 10 + (int) floor(($xp - 3200) / 800);
        }

        foreach ($thresholds as $level => $minXp) {
            if ($xp >= $minXp) {
                return $level;
            }
        }

        return 1;
    }
}
