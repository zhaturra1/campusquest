<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionRegistration;
use Illuminate\Http\Request;

/**
 * EPIC 4: Campus Exploration / Katalog Quest
 * PIC: Naira Cahaya Putri Dermawan Sinaga (103032400100)
 */
class MissionController extends Controller
{
    public function index()
    {
        $missions = Mission::where('is_active', true)->orderByDesc('xp_reward')->get();
        $registeredIds = auth()->id()
            ? MissionRegistration::where('user_id', auth()->id())->pluck('mission_id')->all()
            : [];

        return view('missions.index', compact('missions', 'registeredIds'));
    }

    public function register(Mission $mission)
    {
        return view('missions.register', compact('mission'));
    }

    public function storeRegistration(Request $request, Mission $mission)
    {
        $validated = $request->validate([
            'participant_name' => 'required|string|max:120',
            'participant_nim' => 'required|string|max:30',
            'participant_email' => 'required|email|max:150',
        ]);

        if (auth()->id()) {
            MissionRegistration::firstOrCreate(
                ['user_id' => auth()->id(), 'mission_id' => $mission->id],
                ['registered_at' => now()]
            );
        }

        return redirect()->route('missions.register', $mission)
            ->with('registered', "Pendaftaran {$validated['participant_name']} (NIM {$validated['participant_nim']}) telah diteruskan ke mitra {$mission->resolvedPartnerName()}.");
    }
}
