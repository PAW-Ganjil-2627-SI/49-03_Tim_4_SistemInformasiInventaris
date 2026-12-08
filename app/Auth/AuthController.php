<?php

namespace App\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route(config('alur.setelah_login')))
                ->with('success', 'Berhasil login!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => User::ROLE_GUEST,
            'password' => Hash::make($validated['password']),
        ]);

        if (config('alur.auto_login_setelah_register')) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route(config('alur.setelah_register'))
                ->with('success', 'Akun berhasil dibuat, selamat datang!');
        }

        return redirect()->route(config('alur.jika_belum_login'))
            ->with('success', 'Akun berhasil dibuat, silakan login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(config('alur.setelah_logout'))
            ->with('success', 'Anda sudah logout.');
    }
}
