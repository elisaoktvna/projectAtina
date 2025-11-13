<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;


use App\Models\Pond;
use App\Models\Inspection;
use App\Models\SupportingInput; // Pastikan Model ini ada
use App\Models\InspectionHarvest; // Pastikan Model ini ada
use App\Models\ShrimpSeedSpread;
use App\Models\MilkfishSeedSpread;
use App\Models\OtherSpeciesSeedSpread;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Support\Arr;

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
                                        ->paginate(10); // ganti dari get() ke paginate()

        return view('inspektur.inspeksi.approval-inspeksi.index', ['inspections' => $pendingInspections]);
    }

    public function show(Inspection $inspection)
    {
        // 1. Ambil data MASTER (ASLI) dari database
        $originalPond = Pond::with('farmer')->find($inspection->pond_id);

        if (!$originalPond) {
            return redirect()->route('inspeksi.approval.index')->with('error', 'Data Tambak asli tidak ditemukan.');
        }

        // 2. Ambil data DRAFT (formatnya flat) dan PARSE
        $flatFormData = $inspection->full_form_data;
        $parsedData = $this->parseFlatFormData($flatFormData);

        // 3. (BARU) Definisikan helper logic untuk pengecekan data di sini
        $checkData = function($data) {
            if (!isset($data) || !is_array($data)) {
                return false;
            }
            // Periksa apakah ada item di dalam array yang memiliki data valid
            foreach ($data as $item) {
                if (is_array($item) && !empty(array_filter($item))) {
                    return true;
                }
            }
            return false;
        };

        // 4. (BARU) Lakukan semua pengecekan di Controller
        $winduExists = $checkData($parsedData['windu_data'] ?? null);
        $bandengExists = $checkData($parsedData['bandeng_data'] ?? null);
        $lainnyaExists = $checkData($parsedData['lainnya_data'] ?? null);
        $panenWinduExists = $checkData($parsedData['panen_windu'] ?? null);
        $panenLainnyaExists = $checkData($parsedData['spesies_lainnya'] ?? null);
        $bahanPenunjangExists = $checkData($parsedData['bahan_penunjang'] ?? null);


        // 5. Kirim data yang SUDAH DI-PARSING DAN DIPROSES ke view
        return view('inspektur.inspeksi.approval-inspeksi.show', [
            'inspection'   => $inspection,
            'form'         => $parsedData,
            'originalPond' => $originalPond,
            'winduExists'          => $winduExists,
            'bandengExists'        => $bandengExists,
            'lainnyaExists'        => $lainnyaExists,
            'panenWinduExists'     => $panenWinduExists,
            'panenLainnyaExists'   => $panenLainnyaExists,
            'bahanPenunjangExists' => $bahanPenunjangExists,
        ]);
    }


    public function approve(Request $request, Inspection $inspection)
    {
        // 1. Ambil dan Parse data dari JSON
        $flatFormData = $inspection->full_form_data;
        $formData = $this->parseFlatFormData($flatFormData);

        DB::beginTransaction();
        try {
            $pond = Pond::with('farmer')->findOrFail($inspection->pond_id);

            $pondDataToUpdate = [];

            // Definisikan pemetaan: [Nama_di_Form] => [Nama_Kolom_DB_Pond]
            $pondFieldMap = [
                'status_awal'   => 'registered_by_initials',
                'total_luas'    => 'total_area',
                'luas_efektif'  => 'effective_area',

                // --- (Opsional) Kamu bisa tambahkan field lain dari Bagian 3 (Data Lahan) jika perlu ---
                // 'jumlah_petakan'  => 'number_of_plots',
                // 'status_lahan'    => 'legality_of_farm',
                // 'legalitas_lahan' => 'land_legality',
                // 'jenis_ijin'      => 'permit_type',
                // 'pelanggaran'     => 'violation', // Pastikan nama kolom DB-nya benar
                // 'sewa_dari'       => 'lease_start_date', // Pastikan nama kolom DB-nya benar
                // 'sewa_sampai'     => 'lease_end_date', // Pastikan nama kolom DB-nya benar
            ];

            foreach ($pondFieldMap as $formField => $dbField) {
                // Periksa apakah data ada di form hasil inspeksi
                // DAN nilainya berbeda dari data asli di database
                if (isset($formData[$formField]) && $pond->{$dbField} !== $formData[$formField]) {
                    $pondDataToUpdate[$dbField] = $formData[$formField];
                }
            }

            // Jika ada data yang perlu di-update, lakukan update ke model Pond
            if (!empty($pondDataToUpdate)) {
                $pond->update($pondDataToUpdate);
            }

            // BAGIAN 1: UPDATE DATA MASTER (POND & FARMER)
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

            // =================================================================
            // BAGIAN 2: PERBAIKAN LOGIKA PENYIMPANAN DATA RELASI
            // =================================================================

            $pondId = $pond->id; // Ambil pond_id untuk di-pass manual

            // A. Tebar Benih Udang Windu (dari Step 1)
            if (!empty($formData['windu_data'])) {
                foreach (array_filter($formData['windu_data'], 'array_filter') as $seedData) {
                    $dataToCreate = [
                        'id_pond'         => $pondId, // PERBAIKAN: Sesuaikan dengan $fillable Model
                        'date'            => $seedData['tanggal'] ?? null,
                        'total_release'   => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond'  => $seedData['kedokan'] ?? null,
                        'name_of_supplier'=> $seedData['beli_dari'] ?? null,
                    ];
                    if (!empty($seedData['tipe_benur']) && !empty($seedData['umur_benur'])) {
                        $dataToCreate['stock_age'] = $seedData['umur_benur']; $dataToCreate['type_of_stock'] = 'Benur';
                    } elseif (!empty($seedData['tipe_gl']) && !empty($seedData['umur_gl'])) {
                        $dataToCreate['stock_age'] = $seedData['umur_gl']; $dataToCreate['type_of_stock'] = 'Gelondongan';
                    }

                    // <-- PERBAIKAN 2: Logika 'remarks' ('keterangan') DIHAPUS
                    // karena Model ShrimpSeedSpread Anda tidak memiliki kolom 'remarks'

                    // PERBAIKAN: Ganti relasi kembali ke 'inspection'
                    $inspection->shrimpSeedSpreads()->create($dataToCreate);
                }
            }

            // B. Tebar Benih Bandeng (dari Step 1)
            if (!empty($formData['bandeng_data'])) {
                foreach (array_filter($formData['bandeng_data'], 'array_filter') as $seedData) {

                    // <-- PERBAIKAN 3: Logika 'remarks' ('keterangan') DIHAPUS
                    // karena Model MilkfishSeedSpread Anda tidak memiliki kolom 'remarks'

                    $inspection->milkfishSeedSpreads()->create([ // PERBAIKAN: Ganti relasi kembali ke 'inspection'
                        'id_pond'         => $pondId, // PERBAIKAN: Sesuaikan dengan $fillable Model
                        'date'            => $seedData['tanggal'] ?? null,
                        'type_of_stock'   => $seedData['tipe'] ?? null,
                        'total_release'   => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond'  => $seedData['kedokan'] ?? null,
                        'source_of_stock' => $seedData['beli_dari'] ?? null,
                        // 'remarks' DIHAPUS
                    ]);
                }
            }

            // C. Tebar Benih Spesies Lain (dari Step 1)
             if (!empty($formData['lainnya_data'])) {
                foreach (array_filter($formData['lainnya_data'], 'array_filter') as $seedData) {

                    // <-- PERBAIKAN 4: 'remarks' ('keterangan') DIPERBAIKI
                    // Model OtherSpeciesSeedSpread PUNYA kolom 'remarks'
                    $remarks = null;
                    if (isset($seedData['keterangan']) && is_array($seedData['keterangan'])) {
                        // Gunakan Arr::flatten untuk mengatasi array bertingkat [['value']]
                        $remarks = implode(', ', array_filter(Arr::flatten($seedData['keterangan'])));
                    }

                    $inspection->otherSpeciesSeedSpreads()->create([ // PERBAIKAN: Ganti relasi kembali ke 'inspection'
                        'id_pond'         => $pondId, // PERBAIKAN: Sesuaikan dengan $fillable Model
                        'date'            => $seedData['tanggal'] ?? null,
                        'species'         => $seedData['spesies'] ?? null,
                        'total_release'   => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond'  => $seedData['kedokan'] ?? null,
                        'source_of_stock' => $seedData['beli_dari'] ?? null,
                        'remarks'         => $remarks, // <-- Gunakan variabel $remarks yang sudah aman
                    ]);
                }
            }

            // D. Data Panen (dari Step 2)
            // ... (Kode panen Anda masih di-comment, jadi kita lewati) ...
            // JIKA NANTI DIAKTIFKAN, pastikan model Panen Anda punya kolom 'remarks'
            // dan gunakan Arr::flatten() seperti di PERBAIKAN 4

            // E. Bahan Penunjang (dari Step 2)
            if (!empty($formData['bahan_penunjang'])) {
                foreach (array_filter($formData['bahan_penunjang'], 'array_filter') as $inputData) {

                    // <-- PERBAIKAN 5: Logika 'remarks' ('keterangan') DIHAPUS
                    // karena Model SupportingInput Anda tidak memiliki kolom 'remarks'
                    // Data Anda ('Persiapan Budidaya') adalah string, tapi kolomnya tidak ada.

                    $inspection->supportingInputs()->create([ // PERBAIKAN: Ganti relasi kembali ke 'inspection'
                        'id_pond'         => $pondId, // PERBAIKAN: Sesuaikan dengan $fillable Model
                        'start_date'      => $inputData['mulai'] ?? null,
                        'end_date'        => $inputData['selesai'] ?? null,
                        'name_of_input'   => $inputData['jenis_produk'] ?? null,
                        'number_of_pond'  => $inputData['petak_pengguna'] ?? null,
                        'quantity'        => $inputData['kuantitas'] ?? null,
                        'unit'            => 'kg', // Asumsi unit
                        'name_of_supplier'=> $inputData['asal_beli'] ?? null,
                        // 'remarks' DIHAPUS
                    ]);
                }
            }

            // BAGIAN 3: FINALISASI (PDF & STATUS)
            try {
                $inspection->load('inspector');

                // Kita perlu load relasi pond dan farmer untuk PDF
                $inspection->load('pond.farmer');

                // Ambil data form yang sudah diparsing untuk PDF
                $pdf = Pdf::loadView('inspektur.inspeksi.pdf.report', [
                    'inspection' => $inspection,
                    'form' => $formData,
                    'originalPond' => $pond // Kirim data pond yg original
                ]);

                $filename = 'inspeksi-' . $inspection->kode_inspeksi . '.pdf';
                $path = 'inspections/' . $filename;
                Storage::disk('public')->put($path, $pdf->output());

                $inspection->update([
                    'status' => 'approved',
                    'path_pdf' => $path,
                    'supervisor_id' => auth()->id(),
                    'supervisor_approved_at' => now(),
                    'manager_id' => auth()->id(),
                    'manager_approved_at' => now(),
                ]);

            } catch (Exception $pdfError) {
                Log::error('Gagal generate PDF untuk inspeksi ' . $inspection->id . ': ' . $pdfError->getMessage() . ' di baris ' . $pdfError->getLine());
                $inspection->update([
                    'status' => 'approved',
                    'path_pdf' => null,
                    'supervisor_id' => auth()->id(),
                    'supervisor_approved_at' => now(),
                    'manager_id' => auth()->id(),      // <--- TAMBAHAN
                    'manager_approved_at' => now(),
                ]);
            }

            DB::commit();
            return redirect()->route('inspeksi.approval.index')->with('success', 'Laporan disetujui! Data master diperbarui dan data baru telah ditambahkan.');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyetujui inspeksi: ' . $e->getMessage() . ' di baris ' . $e->getLine());
            return redirect()->back()->with('error', 'GAGAL: Terjadi kesalahan saat memproses laporan. ' . $e->getMessage());
        }
    }

    public function reject(Request $request, Inspection $inspection)
    {
        $inspection->update([
            'status' => 'rejected',
            'supervisor_id' => auth()->id(),
            'manager_id' => auth()->id(),
        ]);
        return redirect()->route('inspeksi.approval.index')->with('success', 'Laporan telah ditolak.');
    }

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
