<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\PortfolioExperience;
use App\Models\PortfolioStory;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        $stories = $student ? $student->portfolioStories()->get() : collect();
        $experiences = $student ? $student->portfolioExperiences()->get() : collect();
        $isOwner = $student && auth()->id() === $student->id;

        return view('portfolio.index', compact(
            'student',
            'students',
            'verifiedSubmissions',
            'stories',
            'experiences',
            'isOwner'
        ));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'headline' => 'nullable|string|max:140',
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:40',
            'social_link' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        /** @var User $user */
        $user = $request->user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $validated['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }
        unset($validated['avatar']);

        $user->update($validated);

        return redirect()->route('portfolio.index', ['tab' => $request->input('tab', 'cv')])
            ->with('success', 'Profil & personalisasi CV berhasil disimpan.');
    }

    public function storeStory(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1500',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('stories', 'public')
            : null;

        PortfolioStory::create([
            'user_id' => $request->user()->id,
            'content' => trim($validated['content']),
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('portfolio.index', ['tab' => 'profil'])
            ->with('success', 'Cerita pencapaian berhasil dipublikasikan.');
    }

    public function destroyStory(Request $request, PortfolioStory $story)
    {
        abort_unless($story->user_id === $request->user()->id, 403);

        if ($story->photo_path) {
            Storage::disk('public')->delete($story->photo_path);
        }
        $story->delete();

        return redirect()->route('portfolio.index', ['tab' => 'profil'])
            ->with('success', 'Postingan cerita dihapus.');
    }

    public function storeExperience(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:140',
            'organization' => 'nullable|string|max:140',
            'period' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:600',
        ]);

        PortfolioExperience::create([
            'user_id' => $request->user()->id,
            'title' => trim($validated['title']),
            'organization' => $validated['organization'] ? trim($validated['organization']) : null,
            'period' => $validated['period'] ? trim($validated['period']) : null,
            'description' => $validated['description'] ? trim($validated['description']) : null,
        ]);

        return redirect()->route('portfolio.index', ['tab' => 'cv'])
            ->with('success', 'Pengalaman/proyek berhasil ditambahkan ke CV.');
    }

    public function destroyExperience(Request $request, PortfolioExperience $experience)
    {
        abort_unless($experience->user_id === $request->user()->id, 403);

        $experience->delete();

        return redirect()->route('portfolio.index', ['tab' => 'cv'])
            ->with('success', 'Pengalaman dihapus dari CV.');
    }
}
