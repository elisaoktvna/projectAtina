<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
        return $this->redirectBasedOnRole(Auth::user());
        }

        return response()
            ->view('login-register.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    protected function redirectBasedOnRole($user)
    {
        $role = $user->role->nama ?? '';

        if (str_contains($role, 'marketing')) {
            return redirect()->route('dashboard.marketing');
        }

        if (str_contains($role, 'inspektur')) {
            return redirect()->route('dashboard.inspektur');
        }

        return redirect('/'); // default kalau role tidak dikenali
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

}
