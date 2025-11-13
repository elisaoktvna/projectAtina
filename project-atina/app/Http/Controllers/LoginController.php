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
        // --- PERBAIKAN 1 ---
        // Validasi request untuk email, bukan username.
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // --- PERBAIKAN 2 ---
        // Ambil 'email' dari request, bukan 'username'.
        $credentials = $request->only('email', 'password');

        // Tambahkan $request->boolean('remember') untuk fungsionalitas "Remember me"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        // --- PERBAIKAN 3 ---
        // Kembalikan error ke field 'email', bukan 'username'.
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email', 'remember')); // Kembalikan input email & remember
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
