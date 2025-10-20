<?php

namespace App\Http\Controllers\Inspektur\Registration;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan kamu sudah install barryvdh/laravel-dompdf


class Step7Controller extends Controller
{
     public function create()
    {
        return view('inspektur.registration.steps.step7');
    }

    // sementaraa karna pada dasarnya step 1-9 itu kita hanya main di viewnya aja hehe
    public function store(Request $request)
    {
        $rules = [
            // --- Bagian Pencatatan ---
            'catatan_harian_nama' => 'nullable|string|max:255',
            'catatan_harian_status' => 'nullable|array',
            'catatan_harian_keterangan' => 'nullable|string',

            'kegiatan_harian_nama' => 'nullable|string|max:255',
            'kegiatan_harian_status' => 'nullable|array',
            'kegiatan_harian_keterangan' => 'nullable|string',

            'data_panen_nama' => 'nullable|string|max:255',
            'data_panen_status' => 'nullable|array',
            'data_panen_keterangan' => 'nullable|string',

            // --- Bagian Lingkungan & Kebersihan ---
            'kontaminasi' => 'nullable|array',
            'potensi_polusi' => 'nullable|string|max:255',
            'kondisi_kontaminasi' => 'nullable|string',
            'sampah_baterai' => 'nullable|string|max:255',
            'sampah_plastik' => 'nullable|string|max:255',
            'sampah_lain' => 'nullable|string|max:255',
            'toilet' => ['nullable', 'string', Rule::in(['ada', 'tidak'])],
            'lingkungan' => 'nullable|array',
            'kondisi_tanaman' => 'nullable|string|max:255',
            'jumlah_pohon' => ['nullable', 'string', Rule::in(['baik', 'cukup', 'kurang'])],
            'jumlah_pohon_ket' => 'nullable|string|max:255',
            'sempadan' => ['nullable', 'string', Rule::in(['baik', 'cukup', 'kurang'])],
            'sempadan_curah' => 'nullable|string|max:100',
            'sempadan_sungai' => 'nullable|string|max:100',
            'sempadan_pantai' => 'nullable|string|max:100',
            'pembukaan' => ['nullable', 'string', Rule::in(['tidak', 'ya'])],
            'pembukaan_lahan' => 'nullable|string',
        ];

        $validatedData = $request->validate($rules);

        // Proses penyimpanan ke database server...

        // Arahkan ke step selanjutnya
        return redirect()->route('registration.step8.create')->with('success', 'Data Step 7 berhasil disimpan!');
    }

    public function preview(Request $request)
    {
        // Ambil semua data form sementara (tidak disimpan ke database)
        $draftData = $request->all();

        // Tambahkan nilai default jika kosong
        $draftData['tanggal'] = $draftData['tanggal'] ?? now()->format('Y-m-d');
        $draftData['inspektur'] = $draftData['inspektur'] ?? 'Belum diisi';

        // Render view PDF Step 7
        $pdf = PDF::loadView('inspektur.registration.pdf.step7-pdf', compact('draftData'))
                ->setPaper('A4', 'portrait');

        // Tampilkan langsung di browser
        return $pdf->stream('step7-preview.pdf');
    }


}
