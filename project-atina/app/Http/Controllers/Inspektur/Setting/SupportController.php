<?php

namespace App\Http\Controllers\Inspektur\Setting;

use Illuminate\Http\Request;
use App\Mail\SupportRequestMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SupportController extends Controller
{
    public function send(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10', // Minimal 10 karakter
        ]);

        // 2. Dapatkan semua data yang dibutuhkan
        $user = Auth::user(); // User yang sedang login
        $subjek = $request->input('subject');
        $pesan = $request->input('message');

        // 3. Coba kirim email
        try {
            // Kirim email menggunakan Mailable yang sudah kita buat
            // Email 'tujuan' sudah diatur di dalam SupportRequestMail
            Mail::send(new SupportRequestMail($user, $subjek, $pesan));

            // 4. Kirim kembali ke halaman sebelumnya dengan pesan sukses
            return redirect()->back()->with('success', 'Pesan Anda telah terkirim!');

        } catch (\Exception $e) {

            // 5. Jika gagal, catat error & kirim pesan error
            // dd($e->getMessage());
            Log::error('Gagal kirim email support: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Gagal mengirim pesan. Coba lagi nanti.');
        }
    }
}
