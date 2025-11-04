<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Models\Pond;
use App\Models\Farmer;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\FinalizeRegistrationRequest;

class RegistrationController extends Controller
{
    /**
     * Rute dasar untuk pendaftaran.
     * Mengarahkan ke halaman 'start' sebagai gerbang masuk utama.
     */
    public function index()
    {
        return redirect()->route('registration.start');
    }

    /**
     * Menampilkan halaman pilihan draf (start page).
     * Halaman ini akan memeriksa draf di browser pengguna.
     */
    public function start()
    {
        return view('inspektur.registration.start');
    }

    // Ganti FinalizeRegistrationRequest menjadi Request biasa untuk sementara
    public function finalize(Request $request)
    {
        // Karena validasi otomatis tidak berjalan, kita ambil semua data mentah
        $validator = Validator::make($request->all(), [
        'reg' => 'required|string|unique:registrations,reg', // Ganti 'registrations' dengan NAMA TABEL Anda
        ]);


    // 2. JIKA VALIDASI GAGAL (Termasuk 'reg' duplikat)
    if ($validator->fails()) {
        // INILAH YANG AKAN MENGIRIM ERROR 422
        // JavaScript Anda akan menangkap ini dan menampilkan popup "Nomor Bentrok"
        return response()->json(['errors' => $validator->errors()], 422);
    }
        $allData = $request->all();
        $validatedData = $validator->validated();

        try {
            // Hapus data lama jika ada untuk tes ulang (opsional)
            // Registration::where('reg', $allData['reg'] ?? '')->delete();

            Registration::create([
                'reg'             => $allData['reg'] ?? null,
                'inspector_id' => auth()->id(), // Tetap hardcode untuk tes
                'status'          => 'pending_approval',
                'inspection_date' => $allData['tanggal'] ?? now(),

                // Simpan SEMUA data mentah dari 9 step
                'draft_data' => $allData,
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pendaftaran (mode tes): ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menyimpan data mentah.'], 500);
        }

        return response()->json(['message' => 'Pendaftaran (mode tes) berhasil dikirim!'], 200);
    }


    // final step 9
    // public function finalize(FinalizeRegistrationRequest $request)
    // {
    //     // 1. Ambil data yang sudah divalidasi dari request
    //     $validatedData = $request->validated();

    //     try {
    //         // 2. Simpan ke tabel registrations
    //         Registration::create([
    //             'reg'             => $validatedData['reg'],
    //             'inspector_id'  => Auth::id() ?? 1,
    //             // 'inspector_id'    => Auth::id() ?? 1, // fallback ke 1 kalau belum login
    //             'status'          => 'pending_approval',
    //             'inspection_date' => $validatedData['tanggal'] ?? now(),

    //             // 3. Simpan semua data mentah dari form ke JSON
    //             // Ganti baris Anda dengan yang ini
    //             'draft_data' => json_encode($request->all(), JSON_UNESCAPED_UNICODE),
    //             // 'draft_data'      => json_encode($validatedData, JSON_UNESCAPED_UNICODE),
    //         ]);

    //     } catch (\Exception $e) {
    //         // Log error supaya bisa dilihat di laravel.log
    //         Log::error('Gagal menyimpan pendaftaran: ' . $e->getMessage());

    //         return response()->json([
    //             'message' => 'Terjadi kesalahan internal saat menyimpan data.'
    //         ], 500);
    //     }

    //     // 4. Kirim response sukses ke frontend
    //     return response()->json([
    //         'message' => 'Pendaftaran berhasil dikirim dan menunggu approval!'
    //     ], 200);
    // }

//     public function finalize(FinalizeRegistrationRequest $request)
// {
//     $validatedData = $request->validated();

//     try {
//         $reg = Registration::create([
//             'reg' => $validatedData['reg'],
//             'inspector_id' => '1',
//             'status' => 'pending_approval',
//             'inspection_date' => $validatedData['tanggal'] ?? now(),
//             'draft_data' => $validatedData,
//         ]);
//     } catch (\Exception $e) {
//         dd($e->getMessage()); // debug langsung
//     }

//     return response()->json([
//         'message' => 'Pendaftaran berhasil dikirim dan menunggu approval!'
//     ], 200);
// }


}

