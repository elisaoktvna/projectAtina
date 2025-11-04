<?php

namespace App\Http\Controllers\Inspektur\Inspeksi;

use App\Models\Pond;
use App\Models\Inspection;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class InspectionApprovalController extends Controller
{
    public function index()
    {
        $pendingInspections = Inspection::where('status', 'pending')
                                    ->with([
                                        // Pilih juga kolom spesifik dari relasi
                                        'pond:id,name_of_farm,farmer_id',
                                        'pond.farmer:id,name_of_farmer'
                                    ])
                                    ->latest() // Ini adalah 'order by created_at desc'
                                    // BARIS KUNCI: Pilih HANYA kolom yang Anda butuhkan untuk tabel.
                                    ->select('id', 'kode_inspeksi', 'pond_id', 'created_at')
                                    ->get();

        return view('inspektur.inspeksi.approval-inspeksi.index', ['inspections' => $pendingInspections]);
    }

    // Menampilkan detail satu inspeksi untuk ditinjau dan dibandingkan antara data lama master dan data baru draft
    public function show(Inspection $inspection)
    {
        // 1. Ambil data DRAFT (formatnya flat)
        $flatFormData = $inspection->full_form_data;

        // 2. Siapkan array kosong untuk data yang sudah di-parsing (nested)
        $parsedData = [];

        // 3. Looping data flat untuk mengubahnya jadi nested
        foreach ($flatFormData as $key => $value) {
            // Regex ini mencari key seperti: "windu_data[1][tanggal]"
            // dan juga "bandeng_data[1][keterangan][]"
            if (preg_match('/^([a-zA-Z0-9_]+)\[(\d+)\]\[([a-zA-Z0-9_]+)\](\[\])?$/', $key, $matches)) {

                $mainKey  = $matches[1]; // Contoh: 'windu_data'
                $index    = $matches[2]; // Contoh: '1'
                $property = $matches[3]; // Contoh: 'tanggal' atau 'keterangan'

                // Masukkan value ke dalam array nested
                $parsedData[$mainKey][$index][$property] = $value;

            } else if (strpos($key, '[') === false) {
                // Ini untuk key simple seperti "name_of_farm", "village", dll.
                $parsedData[$key] = $value;
            }
            // Key lain yang lebih kompleks (seperti foto_bahan[]) bisa ditambahkan di sini jika perlu
        }

        // 4. Ambil data MASTER (ASLI) dari database
        $originalPond = Pond::with([
            'farmer',
            'shrimpSeedSpreads',
            'milkfishSeedSpreads',
            'otherSpeciesSeedSpreads'
        ])->find($inspection->pond_id);

        // 5. Kirim data yang SUDAH DI-PARSING ($parsedData) ke view
        return view('inspektur.inspeksi.approval-inspeksi.show', [
            'inspection'   => $inspection,
            'form'         => $parsedData, // <-- Gunakan $parsedData, BUKAN $flatFormData
            'originalPond' => $originalPond,
        ]);
    }

    // Memproses persetujuan laporan, memperbarui data master, dan menambahkan data tebar benih baru dari draft
    public function approve(Request $request, Inspection $inspection)
    {
        // Mulai transaksi database untuk memastikan integritas data.
        DB::beginTransaction();
        try {
            $formData = $inspection->full_form_data;
            $pond = Pond::with('farmer')->findOrFail($inspection->pond_id);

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
            $pondDataToUpdate = [];
            $pondFields = ['subdistrict_id', 'name_of_farm', 'village', 'regency', 'total_area', 'effective_area'];
            foreach ($pondFields as $field) {
                if (isset($formData[$field]) && $pond->{$field} != $formData[$field]) {
                    $pondDataToUpdate[$field] = $formData[$field];
                }
            }
            if (!empty($pondDataToUpdate)) $pond->update($pondDataToUpdate);

            // BAGIAN 2: HANYA MENAMBAHKAN DATA TEBAR BENIH BARU
            // A. Udang Windu
            if (isset($formData['windu_data']) && is_array($formData['windu_data'])) {
                foreach ($formData['windu_data'] as $seedData) {
                    if (empty(array_filter($seedData))) continue;
                    $dataToCreate = [
                        'date' => $seedData['tanggal'] ?? null,
                        'total_release' => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond' => $seedData['kedokan'] ?? null,
                        'name_of_supplier' => $seedData['beli_dari'] ?? null,
                    ];
                    if (!empty($seedData['umur_benur'])) {
                        $dataToCreate['stock_age'] = $seedData['umur_benur']; $dataToCreate['type_of_stock'] = 'Benur';
                    } elseif (!empty($seedData['umur_gl'])) {
                        $dataToCreate['stock_age'] = $seedData['umur_gl']; $dataToCreate['type_of_stock'] = 'Gelondongan';
                    }
                    if (isset($seedData['keterangan']) && is_array($seedData['keterangan']) && !empty(array_filter($seedData['keterangan']))) {
                        $dataToCreate['remarks'] = implode(', ', array_filter($seedData['keterangan']));
                    }
                    $pond->shrimpSeedSpreads()->create($dataToCreate);
                }
            }
            // B. Bandeng
            if (isset($formData['bandeng_data']) && is_array($formData['bandeng_data'])) {
                foreach ($formData['bandeng_data'] as $seedData) {
                    if (empty(array_filter($seedData))) continue;
                    $dataToCreate = [
                        'date' => $seedData['tanggal'] ?? null,
                        'type_of_stock' => $seedData['tipe'] ?? null,
                        'total_release' => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond' => $seedData['kedokan'] ?? null,
                        'source_of_stock' => $seedData['beli_dari'] ?? null,
                    ];
                    if (isset($seedData['keterangan']) && is_array($seedData['keterangan']) && !empty(array_filter($seedData['keterangan']))) {
                        $dataToCreate['remarks'] = implode(', ', array_filter($seedData['keterangan']));
                    }
                    $pond->milkfishSeedSpreads()->create($dataToCreate);
                }
            }
            // C. Spesies Lain
            if (isset($formData['lainnya_data']) && is_array($formData['lainnya_data'])) {
                foreach ($formData['lainnya_data'] as $seedData) {
                    if (empty(array_filter($seedData))) continue;
                    $dataToCreate = [
                        'date' => $seedData['tanggal'] ?? null,
                        'species' => $seedData['spesies'] ?? null,
                        'total_release' => $seedData['jumlah_tebar'] ?? null,
                        'number_of_pond' => $seedData['kedokan'] ?? null,
                        'source_of_stock' => $seedData['beli_dari'] ?? null,
                    ];
                    if (isset($seedData['keterangan']) && is_array($seedData['keterangan']) && !empty(array_filter($seedData['keterangan']))) {
                        $dataToCreate['remarks'] = implode(', ', array_filter($seedData['keterangan']));
                    }
                    $pond->otherSpeciesSeedSpreads()->create($dataToCreate);
                }
            }

            // BAGIAN 3: FINALISASI (PDF & STATUS)
            $pdf = Pdf::loadView('pdf.laporan_inspeksi', ['inspection' => $inspection, 'form' => $formData]);
            $filename = 'inspeksi-' . $inspection->kode_inspeksi . '.pdf';
            $path = 'inspections/' . $filename;
            Storage::disk('public')->put($path, $pdf->output());

            $inspection->update([
                'status' => 'approved',
                'path_pdf' => $path,
                'supervisor_id' => auth()->id(),
                'supervisor_approved_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('inspeksi.approval.index')->with('success', 'Laporan disetujui! Data master diperbarui dan data tebar benih baru telah ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'GAGAL: Terjadi kesalahan saat memproses laporan. ' . $e->getMessage());
        }
    }
    
    // memproses penolakan laporan inspeksi
    public function reject(Request $request, Inspection $inspection)
    {
        $inspection->status = 'rejected';
        $inspection->save();
        return redirect()->route('inspeksi.approval.index')->with('success', 'Laporan telah ditolak.');
    }
}
