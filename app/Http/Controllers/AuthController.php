<?php

namespace App\Http\Controllers;

use App\Models\LoginAttempt;
use App\Models\User;
use App\Services\LoginMonitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private LoginMonitor $monitor) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($this->monitor->isLocked($credentials['email'])) {
            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan gagal. Coba lagi setelah '.LoginMonitor::WINDOW.' menit.',
            ])->onlyInput('email');
        }

        // Tambahan role => admin memastikan hanya akun admin yang dapat masuk.
        if (Auth::attempt($credentials + ['role' => 'admin'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            LoginAttempt::create([
                'user_id' => Auth::id(),
                'email' => $credentials['email'],
                'status' => 'success',
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'attempted_at' => now(),
            ]);

            return redirect()->intended(route('admin.dashboard'));
        }

        $attempt = LoginAttempt::create([
            'user_id' => User::where('email', $credentials['email'])->value('id'),
            'email' => $credentials['email'],
            'status' => 'failed',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'attempted_at' => now(),
        ]);

        $this->monitor->report($attempt);

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}