<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * EPIC 6: Digital Achievement Portfolio
 * PIC: Fathurrahman Alfarizi (103032400035)
 */
class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $allBadges = Badge::orderBy('min_xp')->get();
        $students = User::with('badges')->where('role', 'mahasiswa')->orderByDesc('xp')->get();
        $selectedNim = $request->query('nim');

        $student = $selectedNim
            ? $students->firstWhere('nim', $selectedNim)
            : ($students->firstWhere('id', auth()->id()) ?? $students->first());

        if (! $student) {
            $student = $students->first();
        }

        if ($student && $student->badges->isEmpty()) {
            $student->setRelation('badges', $allBadges->filter(fn ($b) => $student->xp >= $b->min_xp)->values());
        }

        $verifiedSubmissions = $student
            ? Submission::with('mission')
                ->where('user_id', $student->id)
                ->where('status', 'Disetujui')
                ->latest('validated_at')
                ->latest()
                ->get()
            : collect();

        return view('portfolio.index', compact('student', 'students', 'verifiedSubmissions'));
    }
}
