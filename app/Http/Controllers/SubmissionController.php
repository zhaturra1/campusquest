<?php

namespace App\Http\Controllers;

use App\Models\Mission;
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
        $submissions = Submission::with(['user', 'mission'])->latest()->get();
        $students = User::where('role', 'mahasiswa')->get();

        $registeredIds = array_map('intval', (array) $request->session()->get('registered_mission_ids', []));
        $requestedMissionId = (int) $request->query('mission_id', 0);

        $selectedMission = $requestedMissionId > 0
            ? $missions->firstWhere('id', $requestedMissionId)
            : null;

        if (! $selectedMission && ! empty($registeredIds)) {
            $selectedMission = $missions->firstWhere('id', end($registeredIds));
        }

        $selectedMission ??= $missions->first();

        return view('submissions.index', compact('missions', 'submissions', 'students', 'selectedMission', 'registeredIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mission_id' => 'required|exists:missions,id',
            'user_id' => 'nullable|exists:users,id',
            'participation_role' => 'nullable|string|max:60',
            'proof_file_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $student = isset($validated['user_id'])
            ? User::find($validated['user_id'])
            : (auth()->user() ?? User::where('role', 'mahasiswa')->first());

        $baseNotes = trim((string) ($validated['notes'] ?? ''));
        $rolePrefix = ! empty($validated['participation_role']) ? "[Peran: {$validated['participation_role']}]" : '';
        if ($baseNotes === '') {
            $finalNotes = $rolePrefix !== '' ? $rolePrefix : 'Pengajuan bukti partisipasi mahasiswa.';
        } else {
            $finalNotes = ($rolePrefix !== '' && ! str_starts_with($baseNotes, '[Peran:'))
                ? "{$rolePrefix} {$baseNotes}"
                : $baseNotes;
        }

        Submission::create([
            'user_id' => $student ? $student->id : 1,
            'mission_id' => $validated['mission_id'],
            'proof_file' => $validated['proof_file_name'] ?? 'Sertifikat_Kegiatan_TelU.pdf',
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
