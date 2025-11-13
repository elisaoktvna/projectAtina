<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.inspektur');
        }
        return view('login-register.login');
    }

    public function login(Request $request)
    {
        // PERBAIKAN 1: Validasi 'email', bukan 'username'
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // PERBAIKAN 2: Ambil 'email' untuk kredensial
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Logika redirect Anda (ke dashboard.inspektur) sudah benar
            return redirect()->intended(route('dashboard.inspektur'));
        }

        // PERBAIKAN 3: Kembalikan error ke field 'email'
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email', 'remember'); // PERBAIKAN 4: Kembalikan juga input 'email' & 'remember'
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
