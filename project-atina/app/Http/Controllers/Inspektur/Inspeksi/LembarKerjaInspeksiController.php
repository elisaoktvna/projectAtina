<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;

use App\Models\Pond;
use App\Models\Inspection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class LembarKerjaInspeksiController extends Controller
{
     public function index()
     {
         $ponds = Pond::whereHas('inspections', function ($query) {
                 $query->where('status', 'approved');
             })
             // PERBAIKAN: Tambahkan with('farmer') agar data petani tersedia di view
             ->with('farmer')
             ->withCount(['inspections' => function ($query) {
                 $query->where('status', 'approved');
             }]) // Menghitung jumlah inspeksi yang sudah disetujui
             ->get();

         // Menggunakan path view dari kodemu
         return view('inspektur.inspeksi.lembar-kerja.index', compact('ponds'));
     }

    /**
     * Menampilkan riwayat semua inspeksi untuk SATU tambak.
     */
    public function show(Pond $pond)
    {
        // Ambil semua inspeksi yang 'approved' untuk tambak ini, urutkan dari terbaru
        $inspections = $pond->inspections()
            ->where('status', 'approved')

            // PERBAIKAN: Optimalkan relasi, hanya ambil ID dan Nama inspektur
            // (Asumsi kolom nama adalah 'name', sesuaikan jika perlu)
            ->with('inspector:id,nama')

            ->latest() // Urutkan dari yang terbaru (order by created_at desc)

            // =================================================================
            // PERBAIKAN UTAMA: 'Out of sort memory'
            // Kita hanya memilih kolom yang diperlukan, bukan 'select *'.
            // Ini akan membuat query jauh lebih ringan dan cepat.
            // Pastikan Anda menyertakan 'inspector_id' (foreign key untuk relasi).
            ->select(
                'id',
                'kode_inspeksi',
                'created_at',
                'path_pdf',
                'pond_id', // Diperlukan oleh relasi
                'user_id' // PERBAIKAN: Ganti 'inspector_id' menjadi 'user_id' (foreign key untuk relasi inspector)
            )
            // =================================================================

            ->get();

        // Menggunakan path view dari kodemu
        return view('inspektur.inspeksi.lembar-kerja.show', compact('pond', 'inspections'));
    }

    /**
     * Menampilkan file PDF dari inspeksi yang dipilih.
     */
    public function viewPdf(Inspection $inspection)
    {
        // Pastikan hanya inspeksi yang 'approved' yang bisa dilihat
        if ($inspection->status !== 'approved' || !$inspection->path_pdf) {
            // PERBAIKAN: Gunakan redirect back agar lebih ramah pengguna
            return redirect()->back()->with('error', 'File PDF tidak ditemukan atau laporan belum disetujui.');
        }

        // PERBAIKAN: Eager-load relasi yang dibutuhkan oleh file PDF
        $inspection->load('inspector', 'pond');

        $path = $inspection->path_pdf;

        if (!Storage::disk('public')->exists($path)) {
            return redirect()->back()->with('error', 'File PDF tidak ditemukan di storage.');
        }

        // Ambil file dari storage dan tampilkan di browser
        // Menghapus header Content-Disposition agar PDF tampil inline (langsung)
        return Storage::disk('public')->response($path);
    }
}
