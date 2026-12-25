<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role === 'admin' ? 'admin.submissions' : 'dashboard');
        }

        $hasTables = Schema::hasTable('users') && Schema::hasTable('submissions');
        $studentCount = $hasTables ? User::where('role', 'mahasiswa')->count() : 0;
        $totalXp = $hasTables ? User::where('role', 'mahasiswa')->sum('xp') : 0;
        $approvedCount = $hasTables ? Submission::where('status', 'Disetujui')->count() : 0;

        return view('auth.login', compact('studentCount', 'totalXp', 'approvedCount'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'identifier' => 'required|string|max:150',
            'password' => 'required|string',
        ]);

        $id = trim($validated['identifier']);
        $user = User::where('email', $id)->orWhere('nim', $id)->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors(['identifier' => 'NIM/Email atau kata sandi tidak sesuai.'])
                ->onlyInput('identifier');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route(
            $user->role === 'admin' ? 'admin.submissions' : 'dashboard'
        );
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role === 'admin' ? 'admin.submissions' : 'dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'nim' => 'required|string|max:30|unique:users,nim',
            'email' => 'required|email|max:150|unique:users,email',
            'faculty' => 'required|string|max:100',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'nim' => trim($validated['nim']),
            'email' => strtolower(trim($validated['email'])),
            'faculty' => $validated['faculty'],
            'role' => 'mahasiswa',
            'xp' => 0,
            'level' => 1,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', "Selamat datang, {$user->name}! Akun CampusQuest Anda berhasil dibuat.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
