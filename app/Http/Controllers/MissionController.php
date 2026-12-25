<?php

namespace App\Http\Controllers;

use App\Models\Mission;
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

        return view('missions.index', compact('missions'));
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

        // shortcut: joined missions stored in session, upgrade to mission_registrations table when auth persistence is needed
        $registeredIds = array_values(array_unique(array_merge(
            $request->session()->get('registered_mission_ids', []),
            [$mission->id]
        )));
        $request->session()->put('registered_mission_ids', $registeredIds);

        return redirect()->route('missions.register', $mission)
            ->with('registered', "Pendaftaran {$validated['participant_name']} (NIM {$validated['participant_nim']}) telah diteruskan ke mitra {$mission->resolvedPartnerName()}.");
    }
}
