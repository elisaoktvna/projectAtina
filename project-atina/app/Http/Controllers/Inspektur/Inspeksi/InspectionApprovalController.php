<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;


use Exception;
use Carbon\Carbon;
use App\Models\Pond;
use App\Models\Inspection;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ShrimpSeedSpread;
use App\Models\MilkfishSeedSpread;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\OtherSpeciesSeedSpread;
use Illuminate\Support\Facades\Storage;
use App\Models\SupportingInput; // Pastikan Model ini ada
use App\Models\InspectionHarvest; // Pastikan Model ini ada

class InspectionApprovalController extends Controller
{
   public function index()
    {
        $pendingInspections = Inspection::where('status', 'pending')
                                        ->with([
                                            'pond:id,name_of_farm,farmer_id',
                                            'pond.farmer:id,name_of_farmer'
                                        ])
                                        ->latest()
                                        ->select('id', 'kode_inspeksi', 'pond_id', 'created_at')
                                        ->paginate(10);

        return view('inspektur.inspeksi.approval-inspeksi.index', ['inspections' => $pendingInspections]);
    }


    public function show(Inspection $inspection)
    {
        // 1. Ambil data MASTER (ASLI) - Load Registration untuk Fallback
        $originalPond = Pond::with(['farmer', 'registration'])->find($inspection->pond_id);
        if (!$originalPond) {
            return redirect()->route('inspeksi.approval.index')->with('error', 'Data Tambak asli tidak ditemukan.');
        }

        // 2. Ambil data DRAFT (INSPEKSI) dan parse
        $flatFormData = $inspection->full_form_data;
        $parsedData = $this->parseFlatFormData($flatFormData);

        // 3. Helper untuk mengecek apakah ada data di array (seperti 'windu_data', dll.)
        $checkData = function($data) {
            if (!isset($data) || !is_array($data)) return false;
            foreach ($data as $item) {
                if (is_array($item) && !empty(array_filter($item))) return true;
            }
            return false;
        };

        // 4. Lakukan pengecekan
        $winduExists = $checkData($parsedData['windu_data'] ?? null);
        $bandengExists = $checkData($parsedData['bandeng_data'] ?? null);
        $lainnyaExists = $checkData($parsedData['lainnya_data'] ?? null);
        $panenWinduExists = $checkData($parsedData['panen_windu'] ?? null);
        $panenLainnyaExists = $checkData($parsedData['spesies_lainnya'] ?? null);
        $bahanPenunjangExists = $checkData($parsedData['bahan_penunjang'] ?? null);

        // 5. Kirim data ke view
        return view('inspektur.inspeksi.approval-inspeksi.show', [
            // PENTING: Load relasi supervisor & manager untuk menampilkan TTD yg ada
            'inspection'   => $inspection->load('supervisor', 'manager'),
            'form'         => $parsedData,
            'originalPond' => $originalPond,
            'winduExists'  => $winduExists,
            'bandengExists' => $bandengExists,
            'lainnyaExists' => $lainnyaExists,
            'panenWinduExists' => $panenWinduExists,
            'panenLainnyaExists' => $panenLainnyaExists,
            'bahanPenunjangExists' => $bahanPenunjangExists,
        ]);
    }

    /**
     * (PERBAIKAN) Menangani submit persetujuan berdasarkan JABATAN user
     * Cocok dengan route 'inspeksi.approval.process'
     */
    public function processApproval(Request $request, Inspection $inspection)
    {
        // Validasi HANYA TTD, 'approve_as' sudah dihapus
        $request->validate([
            'ttd_approval_data' => 'required|string', // Ini data Base64
        ]);

        // Ambil data user yang sedang login
        $user = auth()->user();
        $jabatan = $user->jabatan; // Ambil 'jabatan' dari user
        $signatureData = $request->input('ttd_approval_data');
        $userId = $user->id;

        // --- SKENARIO 1: APPROVE SEBAGAI SUPERVISOR ---
        if ($jabatan === 'Supervisor') { // Cek jabatan
            if (!empty($inspection->supervisor_id)) {
                return redirect()->back()->with('error', 'Laporan ini sudah disetujui oleh Supervisor.');
            }

            // 1. Ambil & Parse Data Form Saat Ini
            $currentFormData = $this->parseFlatFormData($inspection->full_form_data);
            $originalPond = Pond::with(['registration'])->find($inspection->pond_id);

            // 2. Ambil Status Awal untuk Verifikasi
            $statusAwal = $this->getDataOrFallback('status_awal', $currentFormData, $originalPond);

            // 3. Masukkan Data Verifikasi ke full_form_data
            $currentFormData['verifikasi_tanggal'] = now()->toDateString();
            $currentFormData['verifikasi_nama'] = $user->nama ?? $user->name ?? 'Supervisor';
            $currentFormData['verifikasi_jabatan'] = $user->jabatan;
            $currentFormData['verifikasi_status_tambak'] = $statusAwal ?? '-';

            $inspection->update([
                'supervisor_id' => $userId,
                'supervisor_approved_at' => now(),
                'ttd_supervisor' => $signatureData,
                'full_form_data' => $currentFormData,
                // Status TETAP 'pending', PDF BELUM digenerate
            ]);

            return redirect()->back()->with('success', 'Tanda tangan Supervisor telah disimpan. Menunggu finalisasi Manager.');
        }

        // --- SKENARIO 2: APPROVE SEBAGAI MANAGER (FINAL) ---
        elseif ($jabatan === 'Manager') { // Cek jabatan
            if (!empty($inspection->manager_id)) {
                return redirect()->back()->with('error', 'Laporan ini sudah difinalisasi oleh Manager.');
            }

            // (WAJIB) Pastikan Supervisor TTD dulu
            if (empty($inspection->supervisor_id)) {
                 return redirect()->back()->with('error', 'Supervisor harus menandatangani terlebih dahulu sebelum Manager.');
            }

            DB::beginTransaction();
            try {
                // 1. Ambil data form (perlu untuk finalizeInspectionData)
                $flatFormData = $inspection->full_form_data;
                $formData = $this->parseFlatFormData($flatFormData);

                // 2. Jalankan logika penyimpanan data master (Update Farmer, Pond, dll)
                $this->finalizeInspectionData($inspection, $formData);

                // 3. Simpan TTD Manager & Ubah Status
                $inspection->manager_id = $userId;
                $inspection->manager_approved_at = now();
                $inspection->ttd_manager = $signatureData;
                $inspection->status = 'approved';

                // 4. SIMPAN PERTAMA (SANGAT PENTING!)
                // Ini menyimpan TTD Manager ke database SEBELUM PDF dibuat.
                $inspection->save();

                // 5. Generate PDF
                // Sekarang, $inspection->refresh() di dalam generateFinalPdf()
                // akan bisa mengambil TTD Manager yang baru saja disimpan.
                $pdfPath = $this->generateFinalPdf($inspection, $formData);

                // 6. SIMPAN KEDUA
                // Simpan path PDF yang baru digenerate ke inspeksi.
                $inspection->path_pdf = $pdfPath;
                $inspection->save();

                // 7. Selesai
                DB::commit();
                return redirect()->route('inspeksi.approval.index')->with('success', 'Laporan disetujui! Data master diperbarui dan PDF telah digenerate.');

            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Gagal finalisasi inspeksi: ' . $e->getMessage() . ' di baris ' . $e->getLine());
                return redirect()->back()->with('error', 'GAGAL: Terjadi kesalahan saat memfinalisasi laporan. ' . $e->getMessage());
            }
        }

        // --- SKENARIO 3: JABATAN TIDAK DIKENALI ---
        return redirect()->back()->with('error', 'Jabatan Anda ("' . e($jabatan) . '") tidak dikenali atau tidak memiliki wewenang untuk menyetujui.');
    }

    /**
     * Menangani penolakan laporan.
     * Cocok dengan route 'inspeksi.approval.reject'
     */
    public function reject(Request $request, Inspection $inspection)
    {
        $inspection->update([
            'status' => 'rejected',
            'supervisor_id' => auth()->id(), // Catat siapa yang me-reject
            // 'manager_id' => auth()->id(), // Opsional
        ]);
        return redirect()->route('inspeksi.approval.index')->with('success', 'Laporan telah ditolak.');
    }


    // =================================================================
    // FUNGSI HELPER PRIVATE (BARU & LAMA)
    // =================================================================

    /**
     * Mengambil nilai berdasarkan hierarki prioritas:
     * 1. Data dari Form Inspeksi (Draft)
     * 2. Data dari Pond/Farmer Master (Database)
     * 3. Data dari Draft Registrasi (Jika Pond punya relasi Registration)
     * @param string $key Kunci data yang dicari (sama dengan nama input form).
     * @param array $formData Data dari full_form_data (Inspeksi Draft).
     * @param \App\Models\Pond $originalPond Objek Pond yang sudah di-load dengan Farmer dan Registration.
     * @return mixed Nilai data yang ditemukan, atau null jika tidak ada.
     */
    private function getDataOrFallback(string $key, array $formData, \App\Models\Pond $originalPond)
    {
        // Prioritas 1: Data dari Form Inspeksi (Draft)
        if (isset($formData[$key])) {
            return $formData[$key];
        }

        // Prioritas 2: Data dari Pond/Farmer Master (Database)
        // Lakukan pemetaan manual karena kunci DB dan Form berbeda-beda

        // Data di Pond (Tabel ponds)
        $pondMap = [
            'status_awal' => 'registered_by_initials',
            'total_luas' => 'total_area',
            'luas_efektif' => 'effective_area',
            'legality_of_farm' => 'legality_of_farm',
            'legalitas_lahan' => 'land_legality',
        ];

        // Data di Farmer (Tabel farmers)
        $farmerMap = [
            'nama_petani_utama' => 'name_of_farmer',
            'name_of_farmer' => 'name_of_farmer',
            'name_of_caretaker' => 'name_of_caretaker',
            'assistant_of_farmer' => 'assistant_of_farmer',
            // Data farmer lainnya (awal_budidaya, baca_tulis) tidak disimpan di master, jadi lewati.
        ];

        if (isset($pondMap[$key]) && isset($originalPond->{$pondMap[$key]})) {
            return $originalPond->{$pondMap[$key]};
        }

        if ($originalPond->farmer && isset($farmerMap[$key]) && isset($originalPond->farmer->{$farmerMap[$key]})) {
            return $originalPond->farmer->{$farmerMap[$key]};
        }

        // Prioritas 3: Data dari Draft Registrasi (jika relasi registration ada dan field ada di draftnya)
        if ($originalPond->registration && $originalPond->registration->draft_data) {
            $registrationDraft = $originalPond->registration->draft_data;

            // Mapping kunci Form Inspeksi ke kunci Draft Registrasi
            $regDraftMap = [
                'awal_budidaya_pemilik' => 'sejak_petani',
                'baca_tulis_pemilik' => 'kemampuan_petani',
                'awal_budidaya_asisten' => 'sejak_anemer',
                'baca_tulis_asisten' => 'kemampuan_anemer',
                'awal_budidaya_penjaga' => 'sejak_pendega',
                'baca_tulis_penjaga' => 'kemampuan_pendega', // Kunci yang dicari
                'jumlah_petakan' => 'jumlah_kedokan',
                'petakan_pembagi' => 'jumlah_jalon',       // Kunci yang dicari
                'name_of_caretaker' => 'nama_pendega',
            ];

            if (isset($regDraftMap[$key]) && isset($registrationDraft[$regDraftMap[$key]])) {
                return $registrationDraft[$regDraftMap[$key]];
            }
        }

        return null; // Tidak ada data ditemukan
    }

    /**
     * (HELPER) Logika untuk menyimpan data ke Master
     */
    private function finalizeInspectionData(Inspection $inspection, array $formData)
    {
        $pond = Pond::with('farmer')->findOrFail($inspection->pond_id);

        // 1. UPDATE DATA MASTER (POND & FARMER)
        $pondDataToUpdate = [];
        $pondFieldMap = [
            'status_awal'   => 'registered_by_initials',
            'total_luas'    => 'total_area',
            'luas_efektif'  => 'effective_area',
            // ... (Tambahkan pemetaan kolom lain jika perlu) ...
        ];
        foreach ($pondFieldMap as $formField => $dbField) {
             if (isset($formData[$formField]) && $pond->{$dbField} !== $formData[$formField]) {
                 $pondDataToUpdate[$dbField] = $formData[$formField];
             }
        }
        if (!empty($pondDataToUpdate)) $pond->update($pondDataToUpdate);

        if ($pond->farmer) {
            $farmerDataToUpdate = [];
            $farmerFields = ['name_of_farmer', 'name_of_caretaker', 'assistant_of_farmer'];
            foreach ($farmerFields as $field) {
                if (isset($formData[$field]) && $pond->farmer->{$field} !== $formData[$field]) {
                    $farmerDataToUpdate[$field] = $formData[$field];
                }
            }
            if (!empty($farmerDataToUpdate)) $pond->farmer->update($farmerDataToUpdate);
        }

        // 2. SIMPAN DATA RELASI BARU
        $pondId = $pond->id;

        // A. Tebar Benih Udang Windu (dari Step 1)
        // A. Tebar Benih Udang Windu (dari Step 1)
        if (!empty($formData['windu_data'])) {
            foreach (array_filter($formData['windu_data'], 'array_filter') as $seedData) {
                        // Ambil tanggal tebar untuk perhitungan
                $tanggalTebar = $seedData['tanggal'] ?? null;

                $dataToCreate = [
                'id_pond'    => $pondId,
                'date'     => $tanggalTebar,
                'total_release' => $seedData['jumlah_tebar'] ?? null,
                'number_of_pond' => $seedData['kedokan'] ?? null,
                'name_of_supplier' => $seedData['beli_dari'] ?? null,
                            // [PERBAIKAN] Tambahkan harvest_plan di sini
                'harvest_plan'   => $tanggalTebar ? Carbon::parse($tanggalTebar)->addDays(90)->toDateString() : null,
                ];

                if (!empty($seedData['tipe_benur']) && !empty($seedData['umur_benur'])) {
                $dataToCreate['stock_age'] = $seedData['umur_benur'];
                            $dataToCreate['type_of_stock'] = 'Benur';
                } elseif (!empty($seedData['tipe_gl']) && !empty($seedData['umur_gl'])) {
                $dataToCreate['stock_age'] = $seedData['umur_gl'];
                            $dataToCreate['type_of_stock'] = 'Gelondongan';
                }

                $inspection->shrimpSeedSpreads()->create($dataToCreate);
            }
        }

            // B. Tebar Benih Bandeng (dari Step 1)
        if (!empty($formData['bandeng_data'])) {
                foreach (array_filter($formData['bandeng_data'], 'array_filter') as $seedData) {
                    $inspection->milkfishSeedSpreads()->create([
                        'id_pond'       => $pondId,
                        'date'          => $seedData['tanggal'] ?? null,
                        'type_of_stock' => $seedData['tipe'] ?? null,
                        'total_release' => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond' => $seedData['kedokan'] ?? null,
                        'source_of_stock' => $seedData['beli_dari'] ?? null,
                    ]);
                }
        }

        // C. Tebar Benih Spesies Lain (dari Step 1)
          if (!empty($formData['lainnya_data'])) {
              foreach (array_filter($formData['lainnya_data'], 'array_filter') as $seedData) {
                  $remarks = null;
                  if (isset($seedData['keterangan']) && is_array($seedData['keterangan'])) {
                      $remarks = implode(', ', array_filter(Arr::flatten($seedData['keterangan'])));
                  }
                  $inspection->otherSpeciesSeedSpreads()->create([
                      'id_pond'       => $pondId,
                      'date'          => $seedData['tanggal'] ?? null,
                      'species'       => $seedData['spesies'] ?? null,
                      'total_release' => $seedData['jumlah_tebar'] ?? null,
                      'number_of_pond' => $seedData['kedokan'] ?? null,
                      'source_of_stock' => $seedData['beli_dari'] ?? null,
                      'remarks'       => $remarks,
                  ]);
               }
        }

        // D. Data Panen (dari Step 2)
        // ... (Tambahkan logika panen Anda di sini jika sudah ada) ...

        // E. Bahan Penunjang (dari Step 2)
        if (!empty($formData['bahan_penunjang'])) {
            foreach (array_filter($formData['bahan_penunjang'], 'array_filter') as $inputData) {

                // 1. Ambil tanggal mulai dan selesai
                $startDate = $inputData['mulai'] ?? null;
                $endDate = $inputData['selesai'] ?? null;

                // 2. Buat logika untuk kolom 'datee'
                $datee = null;
                if ($startDate && $endDate) {
                    // Jika keduanya ada
                    $datee = $startDate . ' - ' . $endDate;
                } elseif ($startDate) {
                    // Jika hanya tanggal mulai
                    $datee = $startDate;
                } elseif ($endDate) {
                    // Jika hanya tanggal selesai (agak aneh, tapi untuk keamanan)
                    $datee = $endDate;
                }
                // Jika keduanya null, $datee akan tetap null

                // 3. Masukkan 'datee' ke dalam method create()
                $inspection->supportingInputs()->create([
                    'id_pond'        => $pondId,
                    'start_date'     => $startDate, // Tetap simpan data aslinya
                    'end_date'       => $endDate,   // Tetap simpan data aslinya
                    'date'          => $datee,     // <-- Ini kolom baru Anda
                    'name_of_input'  => $inputData['jenis_produk'] ?? null,
                    'number_of_pond' => $inputData['petak_pengguna'] ?? null,
                    'quantity'       => $inputData['kuantitas'] ?? null,
                    'unit'           => 'kg', // Asumsi unit
                    'name_of_supplier' => $inputData['asal_beli'] ?? null,
                ]);
            }
        }
    }

    /**
     * (HELPER) Logika untuk generate PDF
     */
    private function generateFinalPdf(Inspection $inspection, array $formData): ?string
    {
        try {
            // Refresh data inspeksi agar TTD SPV/Manager yang baru ikut ter-load
            $inspection->refresh();
            // Load semua relasi yang dibutuhkan oleh PDF, termasuk 'pond.registration'
            $inspection->load('inspector', 'pond.farmer', 'pond.registration', 'supervisor', 'manager');

            $originalPond = $inspection->pond;

            $pdf = Pdf::loadView('inspektur.inspeksi.pdf.report', [
                'inspection' => $inspection,
                'form' => $formData,
                'originalPond' => $originalPond,
                // Kirim helper function ke view agar bisa diakses di blade PDF
                'getData' => fn($key) => $this->getDataOrFallback($key, $formData, $originalPond)
            ]);

            // Set page height untuk memberikan ruang footer yang cukup
            $pdf->setPaper('A4');

            $filename = 'inspeksi-' . $inspection->kode_inspeksi . '.pdf';
            $path = 'inspections/' . $filename;
            Storage::disk('public')->put($path, $pdf->output());

            return $path;

        } catch (Exception $pdfError) {
            Log::error('Gagal generate PDF untuk inspeksi Id ' . $inspection->id . ': ' . $pdfError->getMessage() . ' di baris ' . $pdfError->getLine());
            return null; // Kembalikan null jika gagal
        }
    }

    /**
     * (HELPER) Mengubah data flat dari JSON menjadi array nested
     */
    private function parseFlatFormData(array $flatData): array
    {
        $nestedData = [];
        foreach ($flatData as $key => $value) {
            if (preg_match('/^([a-zA-Z0-9_]+)\[(\d+)\]\[([a-zA-Z0-9_]+)\](?:\[\])?$/', $key, $matches)) {
                $mainKey  = $matches[1];
                $index    = $matches[2];
                $subKey   = $matches[3];

                if (str_ends_with($key, '[]')) {
                    $nestedData[$mainKey][$index][$subKey][] = $value;
                } else {
                    $nestedData[$mainKey][$index][$subKey] = $value;
                }
            } elseif (!str_contains($key, '[')) {
                $nestedData[$key] = $value;
            }
        }
        return array_merge($flatData, $nestedData);
    }

    public function search(Request $request)
    {
        $keyword = $request->input('q', '');

        $inspections = \App\Models\Inspection::with([
            'inspector',
            'pond:id,name_of_farm,farmer_id',
            'pond.farmer:id,name_of_farmer'
        ])
        ->when($keyword !== '', function ($query) use ($keyword) {
            $query->where('kode_inspeksi', 'like', "%{$keyword}%");
        })
        ->latest()
        ->take(50)
        ->get();

        return response()->json($inspections);
    }

}
