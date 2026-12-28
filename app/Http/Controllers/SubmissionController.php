<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionRegistration;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * EPIC 1: Manajemen Pengajuan Misi Mahasiswa
 * PIC: Nayla Assyifa (103032400078)
 */
class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $missions = Mission::where('is_active', true)->orderByDesc('xp_reward')->get();
        $userId = auth()->id();

        $submissions = Submission::with(['user', 'mission'])
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->latest()
            ->get();

        $registeredIds = $userId
            ? MissionRegistration::where('user_id', $userId)
                ->latest('registered_at')
                ->pluck('mission_id')
                ->map(fn ($id) => (int) $id)
                ->all()
            : [];

        $requestedMissionId = (int) $request->query('mission_id', 0);

        $selectedMission = $requestedMissionId > 0
            ? $missions->firstWhere('id', $requestedMissionId)
            : null;

        if (! $selectedMission && ! empty($registeredIds)) {
            $selectedMission = $missions->firstWhere('id', $registeredIds[0]);
        }

        $selectedMission ??= $missions->first();

        return view('submissions.index', compact('missions', 'submissions', 'selectedMission', 'registeredIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mission_id' => 'required|exists:missions,id',
            'participation_role' => 'nullable|string|max:60',
            'activity_date' => 'nullable|date',
            'proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'proof_file_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        if (! $request->hasFile('proof_file') && empty($validated['proof_file_name'])) {
            return back()
                ->withErrors(['proof_file' => 'Unggah file bukti (PDF, JPG, atau PNG maksimal 5 MB).'])
                ->withInput();
        }

        $student = auth()->user() ?? User::where('role', 'mahasiswa')->first();
        $userId = $student ? $student->id : 1;

        // FR-27: Reject duplicate active or already-approved submission for the same mission
        $duplicate = Submission::where('user_id', $userId)
            ->where('mission_id', $validated['mission_id'])
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->exists();

        if ($duplicate) {
            $msg = 'Anda sudah memiliki pengajuan yang sedang Menunggu atau sudah Disetujui untuk misi ini.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return redirect()->route('submissions.index', ['mission_id' => $validated['mission_id']])
                ->withErrors(['mission_id' => $msg])
                ->withInput();
        }

        $storedProof = $request->hasFile('proof_file')
            ? $request->file('proof_file')->store('proofs', 'public')
            : trim((string) $validated['proof_file_name']);

        $role = trim((string) ($validated['participation_role'] ?? 'Peserta / Individu'));
        $baseNotes = trim((string) ($validated['notes'] ?? ''));
        $finalNotes = $baseNotes !== '' ? $baseNotes : null;

        Submission::create([
            'user_id' => $userId,
            'mission_id' => $validated['mission_id'],
            'participation_role' => $role,
            'activity_date' => $validated['activity_date'] ?? now()->toDateString(),
            'proof_file' => $storedProof,
            'notes' => $finalNotes,
            'status' => 'Menunggu',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengajuan bukti misi berhasil disimpan dan menunggu validasi Admin!',
            ]);
        }

        return redirect()->route('submissions.index')
            ->with('success', 'Pengajuan bukti misi berhasil dikirim dan menunggu validasi Admin!');
    }
}
