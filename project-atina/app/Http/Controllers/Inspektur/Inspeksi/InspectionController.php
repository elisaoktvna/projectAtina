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

        // 1. Cari data tambak (Pond) utama
        $pond = Pond::with([
            'farmer',
            'subdistrict',
            'village',
            'registration',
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

        if (!$pond) {
            return response()->json(['success' => false, 'message' => 'Data tambak tidak ditemukan.'], 404);
        }

        // ========================================================
        // MULAI LOGIKA PENGAMBILAN DATA DINAMIS
        // ========================================================

        // 2. Cek Riwayat Inspeksi Terakhir yang Approved
        $lastApprovedInspection = Inspection::where('pond_id', $pond->id)
                                            ->where('status', 'approved')
                                            ->latest('tanggal_kunjungan')
                                            ->first();

        $dynamicData = []; // Ini akan menampung data yang dinamis/draft
        $pondData = $pond->toArray(); // Ubah ke array agar mudah dimodifikasi

        // Helper function untuk konversi keterangan (bisa string atau array)
        $formatKeterangan = function($keterangan) {
            if (is_array($keterangan)) return $keterangan;
            if (is_string($keterangan)) return array_map('trim', explode(',', $keterangan));
            return [];
        };

        if ($lastApprovedInspection) {
            // ========================================================
            // 3. JIKA ADA (Inspeksi Berulang): Ambil dari Draft Inspeksi
            // ========================================================

            $draft = $lastApprovedInspection->full_form_data;
            // AMBIL JUGA DRAFT REGISTRASI SEBAGAI FALLBACK
            $registrationDraft = $pond->registration->draft_data ?? [];

            // Data Lahan (Section 3) - Cek draft inspeksi DULU, lalu fallback ke draft registrasi
            $dynamicData['number_of_plots'] = $draft['jumlah_petakan'] ?? $registrationDraft['jumlah_kedokan'] ?? null;
            $dynamicData['total_area'] = $draft['total_luas'] ?? $registrationDraft['total_luas'] ?? null;
            $dynamicData['effective_area'] = $draft['luas_efektif'] ?? $registrationDraft['luas_efektif'] ?? null;
            $dynamicData['petakan_pembagi'] = $draft['petakan_pembagi'] ?? $registrationDraft['jumlah_jalon'] ?? null;
            $dynamicData['land_legality'] = $draft['legalitas_lahan'] ?? $registrationDraft['status_tanah'] ?? null;
            $dynamicData['legality_of_farm'] = $draft['status_lahan'] ?? $registrationDraft['status_kepemilikan'] ?? null;
            $dynamicData['jenis_ijin'] = $draft['jenis_ijin'] ?? null; // Field dari draft
            $dynamicData['pelanggaran'] = $draft['pelanggaran'] ?? null; // Field dari draft

            // Data Operasional (Section 2 - Petani/Pengelola/Penjaga) - Cek draft inspeksi DULU, lalu fallback ke draft registrasi
            $dynamicData['name_of_farmer'] = $draft['name_of_farmer'] ?? $registrationDraft['nama_petani'] ?? null;
            $dynamicData['start_of_cultivation_owner'] = $draft['awal_budidaya_pemilik'] ?? $registrationDraft['sejak_petani'] ?? null;
            $dynamicData['literacy_owner'] = $draft['baca_tulis_pemilik'] ?? $registrationDraft['kemampuan_petani'] ?? null;

            $dynamicData['assistant_of_farmer'] = $draft['assistant_of_farmer'] ?? $registrationDraft['nama_anemer'] ?? null;
            $dynamicData['start_of_cultivation_assistant'] = $draft['awal_budidaya_asisten'] ?? $registrationDraft['sejak_anemer'] ?? null;
            $dynamicData['literacy_assistant'] = $draft['baca_tulis_asisten'] ?? $registrationDraft['kemampuan_anemer'] ?? null;

            $dynamicData['name_of_caretaker'] = $draft['name_of_caretaker'] ?? $registrationDraft['nama_pendega'] ?? null;
            $dynamicData['start_of_cultivation_caretaker'] = $draft['awal_budidaya_penjaga'] ?? $registrationDraft['sejak_pendega'] ?? null;
            $dynamicData['literacy_caretaker'] = $draft['baca_tulis_penjaga'] ?? $registrationDraft['kemampuan_pendega'] ?? null;

            // Memastikan 'keterangan' menjadi array untuk riwayat dari $pondData (tetap)
            if (isset($pondData['latest_shrimp_seed_spread'])) {
                $keterangan = $pondData['latest_shrimp_seed_spread']['keterangan'] ?? [];
                $pondData['latest_shrimp_seed_spread']['keterangan_array'] = $formatKeterangan($keterangan);
            }
            if (isset($pondData['latest_milkfish_seed_spread'])) {
                $keterangan = $pondData['latest_milkfish_seed_spread']['keterangan'] ?? [];
                $pondData['latest_milkfish_seed_spread']['keterangan_array'] = $formatKeterangan($keterangan);
            }
            if (isset($pondData['latest_other_species_seed_spread'])) {
                $keterangan = $pondData['latest_other_species_seed_spread']['keterangan'] ?? [];
                $pondData['latest_other_species_seed_spread']['keterangan_array'] = $formatKeterangan($keterangan);
            }


        } else {
            // ========================================================
            // 4. JIKA TIDAK ADA (Inspeksi Pertama): Ambil dari Draft Registrasi
            // ========================================================

            $registration = $pond->registration;

            if ($registration && $registration->draft_data) {
                // Ambil data dari draft registrasi
                $draft = $registration->draft_data;

                // Data Lahan (Section 3)
                $dynamicData['number_of_plots'] = $draft['jumlah_kedokan'] ?? null;
                $dynamicData['total_area'] = $draft['total_luas'] ?? null;
                $dynamicData['effective_area'] = $draft['luas_efektif'] ?? null;
                $dynamicData['petakan_pembagi'] = $draft['jumlah_jalon'] ?? null;
                $dynamicData['land_legality'] = $draft['status_tanah'] ?? null;
                $dynamicData['legality_of_farm'] = $draft['status_kepemilikan'] ?? null;

                // Data Operasional (Section 2 - Petani/Pengelola/Penjaga)
                $dynamicData['name_of_farmer'] = $draft['nama_petani'] ?? null;
                $dynamicData['start_of_cultivation_owner'] = $draft['sejak_petani'] ?? null;
                $dynamicData['literacy_owner'] = $draft['kemampuan_petani'] ?? null;

                $dynamicData['assistant_of_farmer'] = $draft['nama_anemer'] ?? null;
                $dynamicData['start_of_cultivation_assistant'] = $draft['sejak_anemer'] ?? null;
                $dynamicData['literacy_assistant'] = $draft['kemampuan_anemer'] ?? null;

                $dynamicData['name_of_caretaker'] = $draft['nama_pendega'] ?? null;
                $dynamicData['start_of_cultivation_caretaker'] = $draft['sejak_pendega'] ?? null;
                $dynamicData['literacy_caretaker'] = $draft['kemampuan_pendega'] ?? null;

                // Membaca data 'Tebar Benih' dari draf registrasi (menggantikan data relasi Pond jika kosong)
                if (isset($draft['tables']['tebar_windu'][0])) {
                    $tebarWindu = $draft['tables']['tebar_windu'][0];
                    $pondData['latest_shrimp_seed_spread'] = [ // Timpa data relasi yang mungkin kosong
                        'date' => $tebarWindu['tanggal'] ?? null,
                        'total_release' => $tebarWindu['jumlah_tebar'] ?? null,
                        'number_of_pond' => $tebarWindu['kedokan'] ?? null,
                        'name_of_supplier' => $tebarWindu['beli_dari'] ?? null,
                        'type_of_stock' => ($tebarWindu['tipe_benur'] ?? false) ? 'benur' : (($tebarWindu['tipe_gl'] ?? false) ? 'gl' : null),
                        'stock_age' => ($tebarWindu['tipe_benur'] ?? false) ? $tebarWindu['umur_benur'] : $tebarWindu['umur_gl'],
                        'keterangan_array' => $formatKeterangan($tebarWindu['keterangan'] ?? [])
                    ];
                }
                if (isset($draft['tables']['tebar_bandeng'][0])) {
                    $tebarBandeng = $draft['tables']['tebar_bandeng'][0];
                    $pondData['latest_milkfish_seed_spread'] = [
                        'date' => $tebarBandeng['tanggal'] ?? null,
                        'total_release' => $tebarBandeng['jumlah_tebar'] ?? null,
                        'number_of_pond' => $tebarBandeng['kedokan'] ?? null,
                        'source_of_stock' => $tebarBandeng['beli_dari'] ?? null,
                        'type_of_stock' => $tebarBandeng['tipe'] ?? null,
                        'keterangan_array' => $formatKeterangan($tebarBandeng['keterangan'] ?? [])
                    ];
                }
                if (isset($draft['tables']['tebar_spesies_lainnya'][0])) {
                    $tebarLain = $draft['tables']['tebar_spesies_lainnya'][0];
                    $pondData['latest_other_species_seed_spread'] = [
                        'date' => $tebarLain['tanggal'] ?? null,
                        'species' => $tebarLain['spesies'] ?? null,
                        'total_release' => $tebarLain['jumlah_tebar'] ?? null,
                        'number_of_pond' => $tebarLain['kedokan'] ?? null,
                        'source_of_stock' => $tebarLain['beli_dari'] ?? null,
                        'keterangan_array' => $formatKeterangan($tebarLain['keterangan'] ?? [])
                    ];
                }
            }
        }

        // 5. Timpa data master ($pondData) dengan data dinamis ($dynamicData)
        // Logika ini yang memastikan semua data Operasional dan Lahan terisi!

        // 5.1. Timpa field di level atas (Data Lahan)
        // Gunakan operator Null Coalescing (??) untuk fallback ke data lama jika data dinamis kosong
        $pondData['number_of_plots'] = $dynamicData['number_of_plots'] ?? $pondData['number_of_plots'] ?? null;
        $pondData['total_area'] = $dynamicData['total_area'] ?? $pondData['total_area'] ?? null;
        $pondData['effective_area'] = $dynamicData['effective_area'] ?? $pondData['effective_area'] ?? null;
        $pondData['petakan_pembagi'] = $dynamicData['petakan_pembagi'] ?? $pondData['petakan_pembagi'] ?? null;

        // Untuk field yang TIDAK ada di Model Pond (namun ada di form), kita tambahkan/timpa ke root
        // Ini termasuk data lahan spesifik yang diambil dari draft
        $pondData['land_legality'] = $dynamicData['land_legality'] ?? $pondData['land_legality'] ?? null;
        $pondData['legality_of_farm'] = $dynamicData['legality_of_farm'] ?? $pondData['legality_of_farm'] ?? null;
        $pondData['jenis_ijin'] = $dynamicData['jenis_ijin'] ?? null; // Ambil dari dynamicData saja jika ada
        $pondData['pelanggaran'] = $dynamicData['pelanggaran'] ?? null; // Ambil dari dynamicData saja jika ada


        // 5.2. Timpa field di dalam relasi 'farmer' (Data Operasional)
        if (isset($pondData['farmer'])) {
            // Pastikan data farmer adalah array (untuk mencegah error toArray)
            if (!is_array($pondData['farmer'])) {
                $pondData['farmer'] = $pondData['farmer']->toArray();
            }

            // Pemilik
            $pondData['farmer']['name_of_farmer'] = $dynamicData['name_of_farmer'] ?? $pondData['farmer']['name_of_farmer'] ?? null;
            $pondData['farmer']['start_of_cultivation_owner'] = $dynamicData['start_of_cultivation_owner'] ?? $pondData['farmer']['start_of_cultivation_owner'] ?? null;
            $pondData['farmer']['literacy_owner'] = $dynamicData['literacy_owner'] ?? $pondData['farmer']['literacy_owner'] ?? null;

            // Asisten
            $pondData['farmer']['assistant_of_farmer'] = $dynamicData['assistant_of_farmer'] ?? $pondData['farmer']['assistant_of_farmer'] ?? null;
            $pondData['farmer']['start_of_cultivation_assistant'] = $dynamicData['start_of_cultivation_assistant'] ?? $pondData['farmer']['start_of_cultivation_assistant'] ?? null;
            $pondData['farmer']['literacy_assistant'] = $dynamicData['literacy_assistant'] ?? $pondData['farmer']['literacy_assistant'] ?? null;

            // Penjaga
            $pondData['farmer']['name_of_caretaker'] = $dynamicData['name_of_caretaker'] ?? $pondData['farmer']['name_of_caretaker'] ?? null;
            $pondData['farmer']['start_of_cultivation_caretaker'] = $dynamicData['start_of_cultivation_caretaker'] ?? $pondData['farmer']['start_of_cultivation_caretaker'] ?? null;
            $pondData['farmer']['literacy_caretaker'] = $dynamicData['literacy_caretaker'] ?? $pondData['farmer']['literacy_caretaker'] ?? null;
        }

        // ========================================================
        // AKHIR LOGIKA PENGAMBILAN DATA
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
