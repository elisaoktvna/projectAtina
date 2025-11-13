<?php

namespace App\Http\Controllers\Inspektur\Pengguna;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('login-register.forgot-password');
    }

    /**
     * 2. Mengirim link reset ke email.
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Validasi: email harus diisi, valid, dan ada di tabel users
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Mengirim link reset (menggunakan broker password 'users' default)
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Cek status pengiriman
        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('status', 'Kami telah mengirimkan link reset password ke email Anda!');
        }

        return back()->withErrors(['email' => 'Gagal mengirim link reset. Silakan coba lagi.']);
    }

    /**
     * 3. Menampilkan form untuk reset password baru (dibuka dari link di email).
     */
    public function showResetForm(Request $request, $token = null)
    {
        // Mengirim token dan email ke view
        return view('login-register.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * 4. Memproses dan menyimpan password baru.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' berarti harus ada 'password_confirmation'
        ]);

        // Gunakan broker 'users' untuk mereset password
        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                // Update password user di database
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            // Jika berhasil, redirect ke login dengan pesan sukses
            return redirect()->route('login')->with('status', 'Password Anda telah berhasil direset! Silakan login.');
        }

        // Jika token tidak valid atau error
        return back()->withErrors(['email' => 'Token reset password ini tidak valid atau sudah kedaluwarsa.']);
    }
}
