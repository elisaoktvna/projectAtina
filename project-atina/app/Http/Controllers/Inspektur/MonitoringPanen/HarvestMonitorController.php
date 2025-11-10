<?php

namespace App\Http\Controllers\Inspektur\MonitoringPanen;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Models\HarvestMonitor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class HarvestMonitorController extends Controller
{
    public function indexPonds()
    {
        // Menampilkan daftar semua tambak.
        // Di view nanti, kita filter mana yang tombol "Buat Pernyataan"-nya aktif
        // berdasarkan status inspeksi terakhir.
        $ponds = Pond::where('farm_status', 'active')
                     ->with(['latestInspection', 'farmer']) // Eager load relasi penting
                     ->paginate(25);

        return view('inspektur.monitoring-panen.index', compact('ponds'));
    }

    // =================================================================
    // TAHAP 1: Form Pernyataan Petani (Langkah 9 - Offline First)
    // =================================================================
    public function createStatement(Pond $pond)
    {
        // Menampilkan Form 9 untuk diisi (bisa offline nantinya).
        return view('inspektur.monitoring-panen.create_statement', compact('pond'));
    }

    public function storeStatement(Request $request, Pond $pond)
    {
        try {
            // 1. Validasi Data Dasar
            $validated = $request->validate([
                'statement_date' => 'required|date',
                'nomor_panen' => 'required|string|max:50',
                'farmer_name_signature' => 'required|string|max:100',
                'farmer_signature_path' => 'required|string', // Ini string Base64
                'q' => 'required|array', // Array 24 jawaban
            ]);

            // 2. Simpan ke Database
            $harvest = HarvestMonitor::create([
                'pond_id' => $pond->id,
                'status' => 'pending_approval', // Status awal selalu ini
                // Simpan 24 jawaban langsung sebagai JSON (karena sudah di-cast di Model)
                'statement_answers' => [
                    'nomor_panen' => $validated['nomor_panen'],
                    'tanggal_pernyataan' => $validated['statement_date'],
                    'jawaban_kuesioner' => $validated['q']
                ],
                'farmer_name_signature' => $validated['farmer_name_signature'],
                // Simpan data Base64 tanda tangan.
                // CATATAN: Untuk produksi, sebaiknya convert Base64 ini jadi file fisik (JPG/PNG)
                // dan simpan path-nya saja. Tapi untuk sekarang, kita simpan Base64-nya langsung agar mudah.
                'farmer_signature_path' => $validated['farmer_signature_path'],
            ]);

            // 3. Respon
            // Jika request datang dari AJAX (Sync Offline), kita kirim JSON
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data berhasil disinkronisasi ke server.',
                    'id' => $harvest->id
                ]);
            }

            // Jika submit biasa (jarang terjadi karena kita pakai offline-first, tapi untuk jaga-jaga)
            return redirect()->route('harvest.ponds.index')
                             ->with('success', 'Pernyataan panen berhasil disimpan!');

        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Gagal menyimpan statement panen: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Terjadi kesalahan di server: ' . $e->getMessage())->withInput();
        }
    }

    // =================================================================
    // TAHAP 2: Approval oleh Manajer (Langkah 11)
    // =================================================================
     public function indexApproval()
    {
        // Menampilkan daftar yang menunggu approval
        $pendingHarvests = HarvestMonitor::where('status', 'pending_approval')
                                         ->with(['pond.farmer', 'pond.village']) // Load relasi untuk ditampilkan di tabel
                                         ->latest()
                                         ->get();

        return view('inspektur.monitoring-panen.approval.index_approval', compact('pendingHarvests'));
    }

    public function showApproval(HarvestMonitor $harvest)
    {
        // Pastikan hanya yang pending yang bisa direview
        if ($harvest->status !== 'pending_approval') {
             return redirect()->route('harvest.approval.index')
                              ->with('error', 'Data panen ini sudah diproses.');
        }

        return view('inspektur.monitoring-panen.approval.show_approval', compact('harvest'));
    }

    public function approve(Request $request, HarvestMonitor $harvest)
    {
        try {
            // 1. (Opsional) Generate PDF di sini jika diperlukan
            // $pdf = Pdf::loadView('...', [...]);
            // Storage::put('public/harvests/statement-'.$harvest->id.'.pdf', $pdf->output());
            // $pdfPath = 'storage/harvests/statement-'.$harvest->id.'.pdf';

            // 2. Update Status menjadi Approved
            $harvest->update([
                'status' => 'approved',
                'approved_by_user_id' => auth()->id(), // Siapa yang login saat ini
                'approved_at' => now(),
                // 'statement_pdf_path' => $pdfPath ?? null,
            ]);

            return redirect()->route('harvest.approval.index')
                             ->with('success', 'Pernyataan panen berhasil disetujui! Data siap untuk input hasil.');

        } catch (\Exception $e) {
            Log::error('Gagal approve panen: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyetujui data.');
        }
    }

    // =================================================================
    // TAHAP 3: Input Hasil Panen Akhir (Langkah 12 - Online)
    // =================================================================
    public function indexInput()
    {
        // Hanya tampilkan yang sudah diapprove manajer
        $approvedHarvests = HarvestMonitor::where('status', 'approved')
                                          ->with(['pond.farmer'])
                                          ->latest('approved_at')
                                          ->get();

        // Sesuaikan path view dengan folder Anda
        return view('inspektur.monitoring-panen.index_input', compact('approvedHarvests'));
    }

    public function editInput(HarvestMonitor $harvest)
    {
        // Pastikan statusnya benar
        if ($harvest->status !== 'approved') {
             return redirect()->route('harvest.input.index')
                              ->with('error', 'Data panen ini tidak dalam status siap input.');
        }

        return view('inspektur.monitoring-panen.edit_input', compact('harvest'));
    }

    public function updateInput(Request $request, HarvestMonitor $harvest)
    {
        // 1. Validasi Data Utama (Kuantitatif)
        $validated = $request->validate([
            'harvest_date' => 'required|date',
            'species' => 'required|string',
            'total_kg' => 'required|numeric|min:0',
            'size_ll' => 'nullable|numeric|min:0',
            'size_l' => 'nullable|numeric|min:0',
            'size_m' => 'nullable|numeric|min:0',
            'size_s' => 'nullable|numeric|min:0',
            'size_ss' => 'nullable|numeric|min:0',
            'size_c' => 'nullable|numeric|min:0',
            'size_reject' => 'nullable|numeric|min:0',
            'sell_to_other' => 'nullable|string|max:255',
            'findings_of_non_conformity' => 'nullable|string',
        ]);

        try {
            // 2. Ambil data monitoring tambahan (dari input name="md[...]""")
            $monitoringData = $request->input('md', []);

            // 3. Tambahkan Nama Inspektur (User Login) secara otomatis ke data monitoring
            $monitoringData['inspector_name'] = auth()->user()->nama ?? 'Admin';

            // 4. Update data panen sekaligus
            $harvest->update(array_merge($validated, [
                'status' => 'harvested',                 // Status FINAL
                'inputted_by_user_id' => auth()->id(),   // ID petugas yang input
                'monitoring_data' => $monitoringData,    // Simpan semua data tambahan sebagai JSON
            ]));

            // 5. Redirect ke Master Data Panen
            return redirect()->route('harvest.master.index')
                             ->with('success', 'Hasil panen berhasil disimpan dan masuk ke Master Data.');

        } catch (\Exception $e) {
            Log::error('Gagal input hasil panen: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    // =================================================================
    // TAHAP 4: Master Data Panen Selesai (Langkah 13)
    // =================================================================
     public function indexMaster()
    {
        // Ambil semua data yang statusnya sudah FINAL ('harvested')
        // Kita load banyak relasi agar tabelnya lengkap saat ditampilkan
        $completedHarvests = HarvestMonitor::where('status', 'harvested')
                                           ->with([
                                               'pond.farmer',       // Untuk nama petani
                                               'pond.village',      // Untuk lokasi desa
                                               'pond.registration', // Untuk nomor registrasi anggota
                                               'approver',          // (Opsional) Siapa yang approve
                                               'inputter'           // (Opsional) Siapa yang input hasil
                                           ])
                                           ->latest('harvest_date') // Urutkan dari tanggal panen terbaru
                                           ->get();

        return view('inspektur.monitoring-panen.master.index', compact('completedHarvests'));
    }

    public function exportPdf(HarvestMonitor $harvest)
    {
        // 1. Ambil data panen dan semua relasinya
        $harvest->load([
            'pond.farmer',
            'pond.village',
            'pond.subdistrict',
            'pond.registration'
        ]);

        // 2. Siapkan data untuk dikirim ke "Cetakan PDF"
        $data = [
            'harvest' => $harvest,
            'pond' => $harvest->pond,
            // Ini helper untuk membuat simbol centang ☑ atau ☐
            'check' => function($actual, $expected) {
                if ($actual === $expected) {
                    // Gunakan font DejaVu Sans agar simbol centang unicode terbaca
                    return '<span style="font-family: DejaVu Sans, sans-serif;">☑</span>';
                } else {
                    return '<span style="font-family: DejaVu Sans, sans-serif;">☐</span>';
                }
            }
        ];

        // 3. Panggil View "Cetakan" yang kita buat di Langkah 3
        $pdf = Pdf::loadView('inspektur.monitoring-panen.pdf.monitoring_report', $data);

        // 4. Atur kertas menjadi A4 Potrait
        $pdf->setPaper('A4', 'portrait');

        // 5. Tampilkan PDF di browser
        return $pdf->stream('Monitoring-Panen-' . $harvest->pond->code . '.pdf');
    }

}
