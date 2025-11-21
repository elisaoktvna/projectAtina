<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;

use App\Models\Pond;
use App\Models\Inspection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class LembarKerjaInspeksiController extends Controller
{
     public function index(Request $request)
    {
        // 1. Ambil nilai per_page dari request, default-nya 20
        $perPage = $request->get('per_page', 20);

        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $query = Pond::whereHas('inspections', function ($query) {
                    // Hanya tambak yang memiliki inspeksi berstatus 'approved'
                    $query->where('status', 'approved');
                 })
                 // Eager Load relasi
                 ->with('farmer')
                 ->withCount(['inspections' => function ($query) {
                     $query->where('status', 'approved');
                 }]);

        // 2. Terapkan filter pencarian jika ada
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                // Mencari berdasarkan kode atau nama tambak
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name_of_farm', 'like', "%{$search}%");

                // Opsional: Mencari berdasarkan nama petani (jika relasi farmer sudah di-load)
                $q->orWhereHas('farmer', function ($qFarmer) use ($search) {
                    $qFarmer->where('name_of_farmer', 'like', "%{$search}%");
                });
            });
        }

        // 3. Panggil paginate
        $ponds = $query->paginate($perPage);

        // Menggunakan path view dari kodemu
        return view('inspektur.inspeksi.lembar-kerja.index', compact('ponds'));
    }

    /**
     * Menampilkan riwayat semua inspeksi untuk SATU tambak.
     */
    // LembarKerjaInspeksiController.php

    public function show(Pond $pond, Request $request)
    {
        // 1. Ambil nilai per_page dari request, default-nya 10 (biasanya riwayat per item tidak sebanyak daftar utama)
        $perPage = $request->get('per_page', 10);

        if (!in_array($perPage, [5, 10, 20, 50])) {
            $perPage = 10;
        }

        $query = $pond->inspections()
            ->where('status', 'approved')
            ->with('inspector:id,nama')
            ->latest()
            ->select(
                'id',
                'kode_inspeksi',
                'created_at',
                'path_pdf',
                'pond_id',
                'user_id'
            );

        // 2. Terapkan filter pencarian kode inspeksi jika ada
        if ($search = $request->query('search')) {
            $query->where('kode_inspeksi', 'like', "%{$search}%");
        }

        // 3. Panggil paginate
        $inspections = $query->paginate($perPage);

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
