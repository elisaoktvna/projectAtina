<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan kamu sudah install barryvdh/laravel-dompdf


class Step6Controller extends Controller
{
    public function create()
    {
        return view('inspektur.registration.steps.step6');
    }

    public function store(Request $request)
    {
        // Aturan validasi untuk semua field
        $rules = [
            // Bagian Budidaya (Form Biasa)
            'air_tanah' => 'nullable|string|in:air_sumur,air_sungai',
            'pompa' => 'nullable|string|in:tidak,pakai',
            'catatan_pompa' => 'nullable|string|max:255',
            'kincir' => 'nullable|string|in:tidak,pakai',
            'catatan_kincir' => 'nullable|string|max:255',
            'pengaman' => 'nullable|string|in:tidak,pakai',
            'catatan_pengaman' => 'nullable|string|max:255',
            'kondisi_pengaman' => 'nullable|string|in:baik,rusak',
            'pakan' => 'nullable|string|in:tidak,pakai',
            'catatan_pakan' => 'nullable|string|max:255',
            'penyakit' => 'nullable|string|in:tidak,ada',
            'catatan_penyakit' => 'nullable|string|max:255',
            'kematian' => 'nullable|string|in:tidak,ada',
            'catatan_kematian' => 'nullable|string|max:255',
            'lumpur' => 'nullable|string|in:tidak,ada',
            'catatan_lumpur' => 'nullable|string|max:255',

            // Bagian Tabel Panen Windu (Array)
            'panen_windu' => 'nullable|array',
            'panen_windu.*.tanggal' => 'nullable|string|max:100',
            'panen_windu.*.umur' => 'nullable|numeric',
            'panen_windu.*.total_panen' => 'nullable|numeric',
            'panen_windu.*.kedokan' => 'nullable|string|max:100',
            'panen_windu.*.pembeli' => 'nullable|string|max:150',
            'panen_windu.*.keterangan' => 'nullable|array',

            // Bagian Tabel Panen Bandeng (Array)
            'panen_bandeng' => 'nullable|array',
            'panen_bandeng.*.tanggal' => 'nullable|date',
            'panen_bandeng.*.umur' => 'nullable|string|max:50',
            'panen_bandeng.*.total_panen' => 'nullable|numeric',
            'panen_bandeng.*.kedokan' => 'nullable|string|max:100',
            'panen_bandeng.*.pembeli' => 'nullable|string|max:150',
            'panen_bandeng.*.keterangan' => 'nullable|array',

            // Bagian Tabel Panen Lain-lain (Array)
            'panen_lain' => 'nullable|array',
            'panen_lain.*.tanggal' => 'nullable|date',
            'panen_lain.*.jenis' => 'nullable|string|max:100',
            'panen_lain.*.total_panen' => 'nullable|numeric',
            'panen_lain.*.pembeli' => 'nullable|string|max:150',
            'panen_lain.*.keterangan' => 'nullable|string',
        ];

        // Lakukan validasi
        $validatedData = $request->validate($rules);

        // --- PROSES PENYIMPANAN DATA KE DATABASE DI SINI ---
        // Anda bisa menyimpan $validatedData ke dalam satu kolom JSON di tabel registrasi Anda.
        // Contoh:
        // $registration = Registration::find($sessionId);
        // $registration->step6_data = $validatedData;
        // $registration->save();

        // Untuk debugging, Anda bisa melihat data yang berhasil divalidasi
        // dd($validatedData);

        // Jika berhasil, arahkan ke Step 7
        return redirect()->route('registration.step7.create')->with('success', 'Data Step 6 berhasil disimpan!');
    }

    public function preview(Request $request)
{
    // Ambil semua data dari form (GET)
    $draftData = $request->all();

    // Kirim ke view PDF Step 6
    $pdf = PDF::loadView('inspektur.registration.pdf.step6-pdf', compact('draftData'))
               ->setPaper('A4', 'portrait');

    return $pdf->stream('step6-preview.pdf');
}


}
