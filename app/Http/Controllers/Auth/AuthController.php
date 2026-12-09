<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $loginValue = trim($request->validated('login'));
        $password = $request->validated('password');
        $remember = $request->boolean('remember');

        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis_nip';

        if (! Auth::attempt([$field => $loginValue, 'password' => $password], $remember)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Email / NIS / NIP atau kata sandi tidak sesuai.',
                ]);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return redirect()
            ->intended(route($user->dashboardRoute()))
            ->with('success', "Selamat datang, {$user->name}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem SIMAK.');
    }
}
