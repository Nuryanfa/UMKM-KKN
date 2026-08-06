<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // HONEYPOT CHECK
        if ($request->filled('username_website')) {
            abort(403, 'Bot activity detected.');
        }

        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');
        $lockoutKey = 'lockout_user_' . strtolower($request->email);
        $attemptsKey = 'login_attempts_' . strtolower($request->email);

        if (\Illuminate\Support\Facades\Cache::has($lockoutKey)) {
            return back()->withErrors([
                'email' => 'Akun Anda terkunci sementara (15 menit) karena terlalu banyak percobaan gagal.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $remember)) {
            \Illuminate\Support\Facades\Cache::forget($attemptsKey);
            $request->session()->regenerate();
            
            // Cek apakah user aktif
            if (! Auth::user()->isActive()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return back()->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan.',
                ])->onlyInput('email');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        $attempts = \Illuminate\Support\Facades\Cache::increment($attemptsKey);
        if ($attempts >= 5) {
            \Illuminate\Support\Facades\Cache::put($lockoutKey, true, now()->addMinutes(15));
            \Illuminate\Support\Facades\Cache::forget($attemptsKey);
            return back()->withErrors([
                'email' => 'Akun Anda terkunci sementara (15 menit) karena terlalu banyak percobaan gagal.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Kredensial salah. Sisa percobaan: ' . (5 - $attempts),
        ])->onlyInput('email');
    }


    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
