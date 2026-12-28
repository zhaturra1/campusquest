<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BadgeController extends Controller
{
    public function index()
    {
        return view('gamification.badges', ['badges' => Badge::orderBy('min_xp')->get()]);
    }

    public function store(Request $request, GamificationService $game)
    {
        return $this->save($request, new Badge, $game);
    }

    public function update(Request $request, Badge $badge, GamificationService $game)
    {
        return $this->save($request, $badge, $game);
    }

    private function save(Request $request, Badge $badge, GamificationService $game)
    {
        $data = $request->validate([
            'name' => ['required', 'max:100', Rule::unique('badges')->ignore($badge->id)],
            'icon' => 'required|max:16',
            'description' => 'required|max:255',
            'min_xp' => 'required|integer|min:0',
        ]);

        $badge->fill($data)->save();
        User::where('role', 'mahasiswa')->get()->each(fn ($u) => $game->syncBadges($u));

        return redirect()->route('admin.badges.index')->with('success', 'Badge tersimpan.');
    }
}