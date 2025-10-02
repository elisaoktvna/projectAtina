<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Registration;

class InspectionController extends Controller
{
    /**
     * Menampilkan form Step 1 dan mengirimkan data registrasi
     * yang sudah disetujui untuk pilihan dropdown.
     */
    public function createStep1()
    {
        // Ambil pendaftaran yang statusnya 'approved' dan sudah punya data 'pond'
        $registrations = Registration::where('status', 'approved')
            ->whereHas('pond') // Memastikan hanya registrasi yang sudah punya pond yang diambil
            ->with('pond')     // Mengambil juga data pond terkaitnya agar efisien
            ->get();

        return view('inspektur.inspeksi.step1-rutin', compact('registrations'));
    }

    /**
     * Menampilkan halaman form Inspeksi Step 2.
     */
    public function createStep2()
    {
        return view('inspektur.inspeksi.step2');
    }

    /**
     * Menampilkan halaman form Inspeksi Step 3.
     */
    public function createStep3()
    {
        return view('inspektur.inspeksi.step3');
    }

    /**
     * Method untuk AJAX request.
     * Mengambil detail data tambak berdasarkan 'code' (dari tabel ponds)
     * ATAU 'reg' (dari tabel registrations).
     */
    public function getPondDetails(Request $request)
    {
        // dd($request->all()); // PERBAIKAN: Hapus atau beri komentar baris ini

        $request->validate(['identifier' => 'required|string']);
        $identifier = $request->input('identifier');

        // Query untuk mencari Pond dengan logika ganda
        $pond = Pond::with([
            // Relasi utama
            'farmer',
            'subdistrict',
            'registration',

            // Memanfaatkan relasi 'latestOfMany' yang efisien dari model Pond
            'latestShrimpSeedSpread',
            'latestMilkfishSeedSpread',
            'latestOtherSpeciesSeedSpread'
        ])
        ->where(function($query) use ($identifier) {
            // Opsi 1: Cari berdasarkan 'code' di tabel 'ponds'
            $query->where('code', $identifier)
                  // Opsi 2: Cari berdasarkan 'reg' di tabel 'registrations' yang terhubung
                  ->orWhereHas('registration', function($subQuery) use ($identifier) {
                      $subQuery->where('reg', $identifier);
                  });
        })
        ->first();

        if ($pond) {
            return response()->json(['success' => true, 'data' => $pond]);
        }

        return response()->json(['success' => false, 'message' => 'Data tambak tidak ditemukan.'], 404);
    }
}
