<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\Submission;
use App\Models\UserNotification;
use App\Services\GamificationService;
use Illuminate\Http\Request;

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

    public function updateStatus(Request $request, Submission $submission, GamificationService $gamification)
    {
        $validated = $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
            'notes' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $adminNote = trim((string) ($validated['admin_notes'] ?? $validated['notes'] ?? ''));
        $previousStatus = $submission->status;
        $missionTitle = $submission->mission->title ?? 'Misi Kampus';

        $submission->update([
            'status' => $validated['status'],
            'admin_notes' => $adminNote !== '' ? $adminNote : $submission->admin_notes,
            'validated_by' => auth()->id(),
            'validated_at' => now(),
        ]);

        $student = $submission->user;
        $awardedXp = 0;

        if ($student && $validated['status'] === 'Disetujui' && $previousStatus !== 'Disetujui') {
            $awardedXp = $gamification->award($student, $submission->mission, 'submission', $submission->id);

            if ($awardedXp > 0) {
                foreach ($student->teams()->get() as $team) {
                    $team->update(['total_xp' => $team->members()->sum('xp')]);
                }

                UserNotification::create([
                    'user_id' => $student->id,
                    'title' => "Pengajuan Disetujui (+{$awardedXp} XP)",
                    'message' => "Bukti untuk {$missionTitle} telah disetujui. Total XP Anda sekarang " . number_format($student->xp) . " XP (Level {$student->level}).",
                    'is_read' => false,
                ]);
            }
        } elseif ($student && $validated['status'] === 'Ditolak') {
            $reason = $adminNote !== '' ? " Alasan: {$adminNote}" : '';
            UserNotification::create([
                'user_id' => $student->id,
                'title' => 'Pengajuan Ditolak',
                'message' => "Pengajuan untuk {$missionTitle} perlu diperbaiki.{$reason}",
                'is_read' => false,
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $submission->status,
                'xp_reward' => $awardedXp ?: ($submission->mission->xp_reward ?? 0),
                'student_name' => $student->name ?? 'Mahasiswa',
                'message' => 'Status pengajuan berhasil diperbarui.',
            ]);
        }

        return redirect()->route('admin.submissions')
            ->with('success', 'Status pengajuan ' . ($student->name ?? 'Mahasiswa') . " diperbarui menjadi {$submission->status}.");
    }
}
