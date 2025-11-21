<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use Illuminate\Http\Request;

class PercobaanController extends Controller
{
    // PondController.php

    public function index(Request $request)
    {
        // 1. Ambil nilai per_page dari request, default-nya 20
        $perPage = $request->get('per_page', 20);

        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $query = Pond::latest();

        // 2. Tambahkan filter verifikasi (Asumsi: registration_status = 'approved')
        // Sesuaikan nama kolom status jika berbeda di database Anda.
        $query->whereHas('registration', function ($q) {
            $q->where('status', 'approved');
        });

        // 3. Terapkan filter pencarian jika ada
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                // Mencari berdasarkan kode atau nama tambak
                $q->where('code', 'like', "%{$search}%")
                ->orWhere('name_of_farm', 'like', "%{$search}%");
            });
        }

        // 4. Panggil paginate
        $ponds = $query->paginate($perPage);

        // Menggunakan path view dari kodemu
        return view('inspektur.ponds.index', compact('ponds'));
    }

    /**
     * METHOD BARU: Menemukan pond berdasarkan kode dan mengarahkan ke PDF-nya.
     */
    public function viewPdf($code)
    {
        // 1. Cari data tambak di database berdasarkan 'code' yang unik.
        //    firstOrFail() akan otomatis menampilkan halaman 404 jika kode tidak ditemukan.
        $pond = Pond::where('code', $code)->firstOrFail();

        // 2. Periksa apakah path PDF ada di database.
        if (!$pond->path_pdf) {
            // Jika path kosong, kembalikan ke halaman sebelumnya dengan pesan error.
            return redirect()->back()->with('error', 'Laporan PDF untuk tambak ini tidak ditemukan.');
        }

        // 3. Jika path ada, langsung arahkan (redirect) browser ke URL PDF tersebut.
        return redirect($pond->path_pdf);
    }

    public function viewPdfBudidaya($code)
    {
        // 1. Cari data tambak di database berdasarkan 'code' yang unik.
        //    firstOrFail() akan otomatis menampilkan halaman 404 jika kode tidak ditemukan.
        $pond = Pond::where('code', $code)->firstOrFail();

        // 2. Periksa apakah path PDF ada di database.
        if (!$pond->path_pdf_kesepakatan) {
            // Jika path kosong, kembalikan ke halaman sebelumnya dengan pesan error.
            return redirect()->back()->with('error', 'Laporan PDF untuk tambak ini tidak ditemukan.');
        }

        // 3. Jika path ada, langsung arahkan (redirect) browser ke URL PDF tersebut.
        return redirect($pond->path_pdf_kesepakatan);
    }

}
