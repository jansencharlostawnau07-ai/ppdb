<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AppAuthController extends Controller
{
    public function showLogin()
    {
        return view('ppdb.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isPpdbAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('ppdb.home')->with('success', 'Selamat datang kembali.');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ppdb.home')->with('success', 'Anda telah keluar.');
    }

    public function googleRedirect()
    {
        try {
            $socialite = app(\Laravel\Socialite\Contracts\Factory::class);
            return $socialite->driver('google')->redirect();
        } catch (\Throwable $e) {
            Log::warning('Google login tidak tersedia: '.$e->getMessage());
            return back()->with('error', 'Login melalui Google belum tersedia. Silakan gunakan login manual.');
        }
    }

    public function googleCallback(Request $request)
    {
        try {
            $socialite = app(\Laravel\Socialite\Contracts\Factory::class);
            $googleUser = $socialite->driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google callback gagal: '.$e->getMessage());
            return back()->with('error', 'Login melalui Google gagal. Silakan gunakan login manual.');
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?? $googleUser->getEmail(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->isPpdbAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('ppdb.home')->with('success', 'Selamat datang, '.$user->name.'.');
    }
}
