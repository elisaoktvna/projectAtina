<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class Step3Controller extends Controller
{
     public function create()
    {
        return view('inspektur.registration.steps.step3');
    }

    public function store(Request $request)
    {
        // =======================================================
        // BAGIAN VALIDASI UNTUK SEMUA INPUT DI STEP 3
        // =======================================================
        $validated = $request->validate([
            // --- Bagian 1: Detail Inspeksi ---
            'inspektur' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i',
            'hadir' => 'nullable|string',
            'ttd_inspektur' => 'nullable|string', // Base64 TTD
            'ttd_hadir' => 'nullable|string',     // Base64 TTD

            // --- Bagian 2: Operasional ---
            'nama_tambak' => 'nullable|string', // Data dari step 1
            'nama_kecamatan' => 'nullable|string',// Data dari step 1
            'desa' => 'nullable|string',        // Data dari step 1
            'pemilik_anemer_radio' => 'nullable|string|in:pengelola,anemer',
            'nama_petani' => 'nullable|string|max:255',
            'sejak_petani' => 'nullable|string|max:100',
            'kemampuan_petani' => 'nullable|string|in:bisa,tidak',
            'nama_anemer' => 'nullable|string|max:255',
            'sejak_anemer' => 'nullable|string|max:100',
            'kemampuan_anemer' => 'nullable|string|in:bisa,tidak',

            'keputusan' => 'nullable|array',
            'keputusan.*' => 'string|in:petani,anemer,pendega,kwintalan', // Validasi setiap item di dalam array

            'status_tanah' => 'nullable|string',
            'status_tanah_lainnya' => 'required_if:status_tanah,Lainnya|nullable|string|max:255',

            'pembuktian' => 'nullable|array',
            'pembuktian.*' => 'string|in:fotokopi,bppn', // Validasi setiap item di dalam array
            'pembuktian_lain' => 'nullable|string|max:255',

            'luas_lahan' => 'nullable|numeric', // Data dari step 1
            'tahun_dibuka' => 'nullable|digits:4|integer|min:1900',

            'status_kepemilikan' => 'nullable|string',
            'nama_perusahaan' => 'required_if:status_kepemilikan,Perusahaan|nullable|string|max:255',
            'disewa_dari' => 'required_if:status_kepemilikan,Sewa|nullable|string|max:255',
            'tanggal_mulai_sewa' => 'required_if:status_kepemilikan,Sewa|nullable|date',
            'tanggal_selesai_sewa' => 'required_if:status_kepemilikan,Sewa|nullable|date|after_or_equal:tanggal_mulai_sewa',

            'hatchery_pl' => 'nullable|string|max:255',
            'gelondongan' => 'nullable|string|max:255',
            'nener' => 'nullable|string|max:255',

            'penjualan' => 'nullable|string',
            'penjualan_lainnya' => 'required_if:penjualan,lainnya|nullable|string|max:255',
            'penjualan_keterangan' => 'nullable|string',

            // --- Bagian 3: Pencatatan ---
            'pencatatan_pembelian' => 'nullable|string|in:ya,tidak',
            'pencatatan_pembelian_keterangan' => 'nullable|string',
            'pencatatan_penjualan' => 'nullable|string|in:ya,tidak',
            'pencatatan_penjualan_keterangan' => 'nullable|string',
        ]);

        // =======================================================
        // PROSES PENYIMPANAN DATA KE DATABASE
        // =======================================================
        //
        // Di sini Anda akan menulis logika untuk menyimpan data `$validated` ke database.
        // Cara yang umum adalah dengan mengambil ID pendaftaran yang disimpan di session
        // saat step 1, lalu meng-update record tersebut.
        //
        // Contoh:
        // $registrationId = session('registration_id');
        // if ($registrationId) {
        //     $registration = Registration::findOrFail($registrationId);
        //     $registration->update($validated);
        // } else {
        //     // Handle jika session tidak ditemukan
        //     return back()->with('error', 'Sesi pendaftaran tidak ditemukan, silakan mulai dari awal.');
        // }
        //
        // =======================================================


        // Arahkan ke halaman Step 4 dengan notifikasi sukses
        return redirect()->route('registration.step4.create')->with([
            'success' => 'Data Step 3 berhasil disimpan. Silakan lanjut ke langkah berikutnya.',
        ]);
    }

    public function preview(Request $request)
    {
        // Ambil semua input dari form (tanpa validasi database)
        $draftData = $request->all();

        // Tambahkan nilai default bila perlu
        $draftData['tanggal'] = $draftData['tanggal'] ?? now()->format('Y-m-d');
        $draftData['inspektur'] = $draftData['inspektur'] ?? 'Belum diisi';

        // Generate PDF dari view
        $pdf = Pdf::loadView('inspektur.registration.pdf.step3-pdf', compact('draftData'))
            ->setPaper('A4', 'portrait');

        // Tampilkan langsung di browser
        return $pdf->stream('step3-preview.pdf');
        // Jika ingin langsung diunduh, pakai baris ini:
        // return $pdf->download('step3-preview.pdf');
    }
}
