<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use Illuminate\Http\Request;

class PercobaanController extends Controller
{
    public function index()
    {
        $ponds = Pond::latest()->get(); // Ambil semua data tambak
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
