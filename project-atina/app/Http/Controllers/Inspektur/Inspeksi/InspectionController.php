<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;

use App\Models\Pond;
use App\Models\Inspection;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class InspectionController extends Controller
{

    // Menampilkan form step 1 dan mengirimkan data registrasi yang sudah disetujui untuk pilihan dropdown
    public function index()
    {
        // Arahkan ke halaman hub/indeks yang baru kita buat
        return view('inspektur.inspeksi.start');
    }
    public function createStep1()
    {
        // Ambil pendaftaran yang statusnya 'approved' dan sudah punya data 'pond'
        $registrations = Registration::where('status', 'approved')
            ->whereHas('pond') // Memastikan hanya registrasi yang sudah punya pond yang diambil
            ->with('pond')     // Mengambil juga data pond terkaitnya agar efisien
            ->get();

        return view('inspektur.inspeksi.step1-rutin', compact('registrations'));
    }


    // menampilkan halaman form inspeksi step 2
    public function createStep2()
    {
        return view('inspektur.inspeksi.step2');
    }

    // menampilkan halaman form inspeksi step 3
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
        $request->validate(['identifier' => 'required|string']);
        $identifier = $request->input('identifier');

        // 1. Cari data tambak (Pond) utama, sama seperti kodemu sebelumnya
        $pond = Pond::with([
            'farmer',
            'subdistrict',
            'registration', // Pastikan relasi ini ada di Model Pond: public function registration() { return $this->hasOne(Registration::class); }
            'latestShrimpSeedSpread',
            'latestMilkfishSeedSpread',
            'latestOtherSpeciesSeedSpread'
        ])
        ->where(function($query) use ($identifier) {
            $query->where('code', $identifier)
                  ->orWhereHas('registration', function($subQuery) use ($identifier) {
                      $subQuery->where('reg', $identifier);
                  });
        })
        ->first();

        // Pindahkan pengecekan ke atas (fail-fast)
        if (!$pond) {
            return response()->json(['success' => false, 'message' => 'Data tambak tidak ditemukan.'], 404);
        }

        // ========================================================
        // MULAI LOGIKA BARU
        // ========================================================

        // 2. Cek Riwayat Inspeksi Terakhir yang Approved
        //    Pastikan model Inspection di-import: use App\Models\Inspection;
        $lastApprovedInspection = Inspection::where('pond_id', $pond->id)
                                            ->where('status', 'approved')
                                            ->latest('tanggal_kunjungan') // atau 'created_at'
                                            ->first();

        $dynamicData = []; // Ini akan menampung data yang dinamis

        if ($lastApprovedInspection) {
            // ========================================================
            // 3. JIKA ADA (Inspeksi Berulang)
            // ========================================================

            // ASUMSI: Model Inspection-mu punya cast JSON untuk 'full_form_data'
            // protected $casts = ['full_form_data' => 'array'];
            $draft = $lastApprovedInspection->full_form_data;

            // ========================================================
            // TAMBAHKAN DD DI SINI JIKA MENGUJI INSPEKSI BERULANG
            // (Hapus '//' di baris bawah ini jika kamu menguji skenario ini)
            // dd('Dari Inspeksi Terakhir:', $draft);
            // ========================================================

            // Ambil data dari draft inspeksi sebelumnya
            // 'jumlah_petakan' adalah key langsung di 'full_form_data'
            $dynamicData['number_of_plots'] = $draft['jumlah_petakan'] ?? null;
            $dynamicData['total_area'] = $draft['total_luas'] ?? null;
            $dynamicData['effective_area'] = $draft['luas_efektif'] ?? null;
            $dynamicData['start_of_cultivation_owner'] = $draft['awal_budidaya_pemilik'] ?? null;
            $dynamicData['start_of_cultivation_assistant'] = $draft['awal_budidaya_asisten'] ?? null;
            $dynamicData['start_of_cultivation_caretaker'] = $draft['awal_budidaya_penjaga'] ?? null;

            // ================= TAMBAHKAN INI (Inspeksi Berulang) =================
            $dynamicData['literacy_owner'] = $draft['baca_tulis_pemilik'] ?? null;
            $dynamicData['literacy_assistant'] = $draft['baca_tulis_asisten'] ?? null;
            $dynamicData['literacy_caretaker'] = $draft['baca_tulis_penjaga'] ?? null;
            $dynamicData['petakan_pembagi'] = $draft['petakan_pembagi'] ?? null;
            $dynamicData['land_legality'] = $draft['legalitas_lahan'] ?? null; // Textarea
            $dynamicData['legality_of_farm'] = $draft['status_lahan'] ?? null; // Radio
            // =====================================================================

        } else {
            // ========================================================
            // 4. JIKA TIDAK ADA (Inspeksi Pertama)
            // ========================================================

            // Ambil dari data registrasi yang sudah di-load
            $registration = $pond->registration;

            // ASUMSI: Model Registration-mu punya kolom 'draft_data' dengan cast JSON
            // protected $casts = ['draft_data' => 'array'];
            // ASUMSI: Strukturnya memiliki 'step_X_data'
            if ($registration && $registration->draft_data) {
                $draft = $registration->draft_data;

                // ========================================================
                // !! dd() SUDAH DIHAPUS/DI-NONAKTIFKAN !!
                // ========================================================
                // dd('Dari Registrasi Awal:', $draft);
                // ========================================================

                // Ambil data dari draft registrasi
                // ================= PERUBAHAN TOTAL DI SINI =================
                // Sesuaikan path/key berdasarkan output dd()

                // Path lama (salah): $draft['step_3_data']['jumlah_petakan']
                // Path baru (sesuai dd): $draft['jumlah_kedokan']
                $dynamicData['number_of_plots'] = $draft['jumlah_kedokan'] ?? null;

                // Path lama (salah): $draft['step_3_data']['total_luas']
                // Path baru (sesuai dd): $draft['total_luas']
                $dynamicData['total_area'] = $draft['total_luas'] ?? null;

                // Path lama (salah): $draft['step_3_data']['luas_efektif']
                // Path baru (sesuai dd): $draft['luas_efektif']
                $dynamicData['effective_area'] = $draft['luas_efektif'] ?? null;

                // Path lama (salah): $draft['step_2_data']['awal_budidaya_pemilik']
                // Path baru (sesuai dd): $draft['sejak_petani']
                $dynamicData['start_of_cultivation_owner'] = $draft['sejak_petani'] ?? null;

                // Path lama (salah): $draft['step_2_data']['awal_budidaya_asisten']
                // Path baru (sesuai dd): $draft['sejak_pendega']
                $dynamicData['start_of_cultivation_assistant'] = $draft['sejak_pendega'] ?? null;

                // Path lama (salah): $draft['step_2_data']['awal_budidaya_penjaga']
                // Path baru (sesuai dd): $draft['tgl_penjaga']
                $dynamicData['start_of_cultivation_caretaker'] = $draft['tgl_penjaga'] ?? null;

                // ================= TAMBAHKAN INI (Inspeksi Pertama) =================
                $dynamicData['literacy_owner'] = $draft['kemampuan_petani'] ?? null;
                $dynamicData['literacy_assistant'] = $draft['kemampuan_pendega'] ?? null;
                $dynamicData['literacy_caretaker'] = null; // Key 'kemampuan_penjaga' tidak ada di dd()
                $dynamicData['petakan_pembagi'] = $draft['luas_petak_pembagi'] ?? null;
                $dynamicData['land_legality'] = $draft['status_tanah'] ?? null; // Textarea
                $dynamicData['legality_of_farm'] = $draft['status_kepemilikan'] ?? null; // Radio
                // ======================================================================
            }
        }

        // 5. Timpa data master (dari $pond) dengan data dinamis

        // Ubah $pond menjadi array agar mudah dimodifikasi
        $pondData = $pond->toArray();

        // Timpa field di level atas (number_of_plots, total_area, dll)
        // ================= PERUBAHAN DI SINI =================
        // Kita ganti 'isset' dengan 'array_key_exists'
        // Ini memastikan bahwa 'null' dari draft juga akan menimpa data master.

        if (array_key_exists('number_of_plots', $dynamicData)) {
            $pondData['number_of_plots'] = $dynamicData['number_of_plots'];
        }
        if (array_key_exists('total_area', $dynamicData)) {
            $pondData['total_area'] = $dynamicData['total_area'];
        }
        if (array_key_exists('effective_area', $dynamicData)) {
            $pondData['effective_area'] = $dynamicData['effective_area'];
        }

        // ================= TAMBAHKAN INI (Bagian Timpa Data) =================
        if (array_key_exists('petakan_pembagi', $dynamicData)) {
            // Kita buat key baru di $pondData karena di model Pond mungkin tidak ada
            $pondData['petakan_pembagi'] = $dynamicData['petakan_pembagi'];
        }
        if (array_key_exists('land_legality', $dynamicData)) {
            $pondData['land_legality'] = $dynamicData['land_legality']; // Untuk Textarea
        }
         if (array_key_exists('legality_of_farm', $dynamicData)) {
            $pondData['legality_of_farm'] = $dynamicData['legality_of_farm']; // Untuk Radio
        }
        // =====================================================================


        // Timpa field di dalam relasi 'farmer'
        if (isset($pondData['farmer'])) { // 'farmer' sendiri boleh pakai isset

            // ================= PERUBAHAN DI SINI =================
            if (array_key_exists('start_of_cultivation_owner', $dynamicData)) {
                $pondData['farmer']['start_of_cultivation_owner'] = $dynamicData['start_of_cultivation_owner'];
            }
            if (array_key_exists('start_of_cultivation_assistant', $dynamicData)) {
                $pondData['farmer']['start_of_cultivation_assistant'] = $dynamicData['start_of_cultivation_assistant'];
            }
            if (array_key_exists('start_of_cultivation_caretaker', $dynamicData)) {
                $pondData['farmer']['start_of_cultivation_caretaker'] = $dynamicData['start_of_cultivation_caretaker'];
            }

            // ================= TAMBAHKAN INI (Bagian Timpa Data Farmer) =================
            if (array_key_exists('literacy_owner', $dynamicData)) {
                $pondData['farmer']['literacy_owner'] = $dynamicData['literacy_owner'];
            }
            if (array_key_exists('literacy_assistant', $dynamicData)) {
                $pondData['farmer']['literacy_assistant'] = $dynamicData['literacy_assistant'];
            }
            if (array_key_exists('literacy_caretaker', $dynamicData)) {
                $pondData['farmer']['literacy_caretaker'] = $dynamicData['literacy_caretaker'];
            }
            // ============================================================================

        }

        // ========================================================
        // AKHIR LOGIKA BARU
        // ========================================================

        // 6. Kirim data yang sudah dimodifikasi
        return response()->json(['success' => true, 'data' => $pondData]);
    }

    public function store(Request $request)
    {
        // 1. Validasi data yang masuk
        $validator = Validator::make($request->all(), [
            'id_pond' => 'required|exists:ponds,id', // Pastikan id_pond ada dan valid di tabel ponds
            'tanggal_kunjungan' => 'nullable|date',
            // Tambahkan validasi lain jika perlu
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $validator->errors()
            ], 422); // 422 Unprocessable Entity
        }

        // Gunakan transaksi untuk keamanan
        DB::beginTransaction();
        try {
            $allData = $request->all();

            $inspection = Inspection::create([
                'pond_id' => $allData['id_pond'],
                'user_id' => Auth::id(),
                'kode_inspeksi' => 'INSP-' . time(),
                'status' => 'pending',
                'tanggal_kunjungan' => $allData['tanggal_kunjungan'] ?? null,
                'full_form_data' => $allData, // Eloquent akan menangani json_encode secara otomatis
            ]);

            DB::commit(); // Konfirmasi transaksi jika berhasil

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil diajukan untuk ditinjau.',
                'inspection_code' => $inspection->kode_inspeksi
            ]);

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan transaksi jika ada error

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
}
