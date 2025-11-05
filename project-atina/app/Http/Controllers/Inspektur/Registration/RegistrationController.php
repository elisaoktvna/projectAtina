<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Models\Pond;
use App\Models\Farmer;
use Illuminate\Support\Str;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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

      public function finalize(Request $request)
    {
        // 1. Validasi REG, TTD, dan Checkbox "Setuju"
        // --- INI BAGIAN YANG DIPERBAIKI ---
        $validator = Validator::make($request->all(), [
            // Validasi REG (dari kodemu)
            'reg' => 'required|string|unique:registrations,reg', // 'registrations' = NAMA TABELMU

            // [VALIDASI BARU] Memastikan checkbox "Setuju" dicentang
            'status_persetujuan' => 'required|accepted', // 'accepted' berarti harus 'on', 'yes', '1', atau true

            // Validasi WAJIB dari Step 10 (Lembar 7)
            'ttd_petambak'  => 'required|string', // Memastikan base64 TTD tidak kosong
            'nama_petambak' => 'required|string|max:255',
            'tgl_petambak'  => 'required|date',
        ]);
        // --- AKHIR BAGIAN PERBAIKAN ---

        // 2. JIKA VALIDASI GAGAL (Termasuk 'reg' duplikat atau TTD/Setuju kosong)
        if ($validator->fails()) {
            // Ini akan mengirim error 422, ditangkap JS
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $allData = $request->all(); // Ambil SEMUA data (Step 1 s/d 10)

        // 3. PROSES TANDA TANGAN (BAGIAN BARU)
        // Kita ubah data TTD dari Base64 (panjang) menjadi path file (pendek)
        // sebelum menyimpannya ke JSON.
        try {
            // 'ttd_petambak' dll adalah 'name' dari hidden input di step10
            $allData['ttd_petambak'] = $this->saveBase64Signature($allData['ttd_petambak'] ?? null, $allData['reg'], 'petambak');
            $allData['ttd_istri']    = $this->saveBase64Signature($allData['ttd_istri'] ?? null, $allData['reg'], 'istri');
            $allData['ttd_penjaga']  = $this->saveBase64Signature($allData['ttd_penjaga'] ?? null, $allData['reg'], 'penjaga');

            // TTD PT kita set null, karena ini untuk approval nanti
            $allData['ttd_pt'] = null;

        } catch (\Exception $e) {
            Log::error('Gagal memproses TTD Base64: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memproses file tanda tangan.'], 500);
        }

        // 4. Simpan ke Database (Seperti kodemu, tapi lebih aman)
        try {
            Registration::create([
                'reg'             => $allData['reg'] ?? null,
                'inspector_id'    => auth()->id(), // Ambil ID inspektur yang login
                'status'          => 'pending_approval',

                // [DIUBAH] Ambil tanggal TTD petambak (dari step 10) sebagai tanggal inspeksi
                'inspection_date' => $allData['tgl_petambak'] ?? now(),

                // Simpan SEMUA data (yang TTD-nya sudah bersih) ke 'draft_data'
                'draft_data'      => $allData,
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pendaftaran: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menyimpan data ke database.'], 500);
        }

        return response()->json(['message' => 'Pendaftaran berhasil dikirim!'], 200);
    }


    /**
     * =================================================================
     * FUNGSI HELPER BARU (untuk simpan TTD)
     * =================================================================
     * Menyimpan gambar base64 ke storage dan mengembalikan path-nya.
     */
    private function saveBase64Signature($base64Data, $reg, $type)
    {
        // Cek jika datanya kosong atau bukan base64
        if (empty($base64Data) || !Str::contains($base64Data, 'data:image/png;base64,')) {
            return null;
        }

        try {
            // 1. Ambil data gambar (setelah 'base64,')
            $imageData = base64_decode(Str::after($base64Data, 'base64,'));

            // 2. Buat nama file unik: reg_1234_petambak_167888.png
            $filename = "reg_{$reg}_{$type}_" . time() . '.png';

            // 3. Tentukan path penyimpanan (di 'storage/app/public/signatures')
            $path = "public/signatures/{$filename}";

            // 4. Simpan file
            Storage::put($path, $imageData);

            // 5. Kembalikan path yang bisa diakses publik (untuk disimpan di DB)
            // Ini akan menjadi '/storage/signatures/namafile.png'
            return Storage::url($path);

        } catch (\Exception $e) {
            Log::error("Gagal menyimpan TTD {$type} untuk REG {$reg}: " . $e->getMessage());
            return null;
        }
    }

    // Ganti FinalizeRegistrationRequest menjadi Request biasa untuk sementara
    // public function finalize(Request $request)
    // {
    //     // Karena validasi otomatis tidak berjalan, kita ambil semua data mentah
    //     $validator = Validator::make($request->all(), [
    //     'reg' => 'required|string|unique:registrations,reg', // Ganti 'registrations' dengan NAMA TABEL Anda
    //     ]);


    // // 2. JIKA VALIDASI GAGAL (Termasuk 'reg' duplikat)
    // if ($validator->fails()) {
    //     // INILAH YANG AKAN MENGIRIM ERROR 422
    //     // JavaScript Anda akan menangkap ini dan menampilkan popup "Nomor Bentrok"
    //     return response()->json(['errors' => $validator->errors()], 422);
    // }
    //     $allData = $request->all();
    //     $validatedData = $validator->validated();

    //     try {
    //         // Hapus data lama jika ada untuk tes ulang (opsional)
    //         // Registration::where('reg', $allData['reg'] ?? '')->delete();

    //         Registration::create([
    //             'reg'             => $allData['reg'] ?? null,
    //             'inspector_id' => auth()->id(), // Tetap hardcode untuk tes
    //             'status'          => 'pending_approval',
    //             'inspection_date' => $allData['tanggal'] ?? now(),

    //             // Simpan SEMUA data mentah dari 9 step
    //             'draft_data' => $allData,
    //         ]);

    //     } catch (\Exception $e) {
    //         Log::error('Gagal menyimpan pendaftaran (mode tes): ' . $e->getMessage());
    //         return response()->json(['message' => 'Gagal menyimpan data mentah.'], 500);
    //     }

    //     return response()->json(['message' => 'Pendaftaran (mode tes) berhasil dikirim!'], 200);
    // }



}

