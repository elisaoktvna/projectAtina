<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class Step4Controller extends Controller
{
     public function create()
    {
        return view('inspektur.registration.steps.step4');
    }

    public function store(Request $request)
    {
        // === VALIDASI SEMUA INPUT DARI FORM STEP 4 ===
        // Aturan 'nullable' berarti field boleh kosong.
        // Hapus 'nullable' jika sebuah field wajib diisi.
        $validatedData = $request->validate([
            // --- Bagian 1: Detail Inspeksi ---
            'inspektur_step4' => 'nullable|string|max:255',
            'ttd_inspektur_step4' => 'nullable|string',
            'tanggal_step4' => 'nullable|date',
            'jam_mulai_step4' => 'nullable|string',
            'jam_selesai_step4' => 'nullable|string',
            'nama_pendega_hadir' => 'nullable|string',
            'ttd_hadir_step4' => 'nullable|string',

            // --- Bagian 2: Operasional ---
            'status_pekerja' => 'nullable|string|in:pendega,kwintalan',
            'nama_pendega' => 'nullable|string|max:255',
            'sejak_pendega' => 'nullable|string|max:255',
            'kemampuan_pendega' => 'nullable|string|in:bisa,tidak',
            'nama_kwintalan' => 'nullable|string|max:255',
            'sejak_kwintalan' => 'nullable|string|max:255',
            'kemampuan_kwintalan' => 'nullable|string|in:bisa,tidak',

            // --- Tabel Bagi Hasil ---
            'pendapatan' => 'nullable|string|in:bersih,kotor',
            'pengelola_windu' => 'nullable|string|max:255',
            'pengelola_bandeng' => 'nullable|string|max:255',
            'pengelola_werus' => 'nullable|string|max:255',
            'pengelola_lain' => 'nullable|string|max:255',
            'pengelola_ket' => 'nullable|string',
            'mandor_windu' => 'nullable|string|max:255',
            'mandor_bandeng' => 'nullable|string|max:255',
            'mandor_werus' => 'nullable|string|max:255',
            'mandor_lain' => 'nullable|string|max:255',
            'mandor_ket' => 'nullable|string',
            'pendega_windu' => 'nullable|string|max:255',
            'pendega_bandeng' => 'nullable|string|max:255',
            'pendega_werus' => 'nullable|string|max:255',
            'pendega_lain' => 'nullable|string|max:255',
            'pendega_ket' => 'nullable|string',
            'kwintalan_windu' => 'nullable|string|max:255',
            'kwintalan_bandeng' => 'nullable|string|max:255',
            'kwintalan_werus' => 'nullable|string|max:255',
            'kwintalan_lain' => 'nullable|string|max:255',
            'kwintalan_ket' => 'nullable|string',

            // --- Data Lahan & Sistem Budidaya ---
            'luas_efektif_ha' => 'nullable|string|max:255',
            'jumlah_kedokan' => 'nullable|string|max:255',
            'jumlah_jalon' => 'nullable|string|max:255',
            'jumlah_gutekan' => 'nullable|string|max:255',
            'lahan_lain_lain' => 'nullable|string',
            'sistem_budidaya' => 'nullable|string|in:sekali,lain',
            'sistem_budidaya_lain_ket' => 'nullable|string',

            // --- Pasca Panen ---
            'penanganan_disimpan_sementara' => 'nullable|string', // Checkbox akan mengirim 'on' atau null
            'penanganan_disimpan_sementara_ket' => 'nullable|string',
            'penanganan_langsung_gudang' => 'nullable|string',
            'penanganan_langsung_gudang_ket' => 'nullable|string',
            'cara_panen' => 'nullable|array', // Untuk checkbox group 'cara_panen[]'
            'cara_panen.*' => 'string|in:payang,ragah,jala,kondom,elektrik', // Validasi setiap item di dalam array
            'cara_panen_lain' => 'nullable|string|max:255',
        ]);

        // === JIKA VALIDASI BERHASIL, ARAHKAN KE STEP 5 ===
        // Saat ini kita belum menyimpan data, hanya redirect.
        return redirect()->route('registration.step5.create')->with([
            'success' => 'Step 4 berhasil divalidasi. Silakan lanjut ke Step 5.',
        ]);
    }

    public function preview(Request $request)
    {
        $draftData = $request->all();

        $draftData['tanggal'] = $draftData['tanggal'] ?? now()->format('Y-m-d');
        $draftData['inspektur'] = $draftData['inspektur'] ?? 'Belum diisi';

        $pdf = Pdf::loadView('inspektur.registration.pdf.step4-pdf', compact('draftData'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('step4-preview.pdf');
    }

}
