<?php

namespace App\Http\Controllers\Inspektur\MonitoringPanen;

use Carbon\Carbon;
use App\Models\Pond;
use Illuminate\Http\Request;
use App\Models\HarvestMonitor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HarvestMonitorController extends Controller
{
    public function indexPonds(Request $request)
    {
        // Menampilkan daftar semua tambak.
        $perPage = $request->get('per_page', 20);

    // Pastikan nilai perPage adalah salah satu nilai yang diizinkan untuk keamanan
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 20;
        }

        $ponds = Pond::where('farm_status', 'active')
                     ->with(['latestInspection', 'farmer'])
                     ->paginate($perPage);

        return view('inspektur.monitoring-panen.index', compact('ponds'));
    }

    // =================================================================
    // TAHAP 1: Form Pernyataan Petani (Langkah 9)
    // =================================================================
    public function createStatement(Pond $pond)
    {
        return view('inspektur.monitoring-panen.create_statement', compact('pond'));
    }

    public function storeStatement(Request $request, Pond $pond)
    {
        try {
            // 1. Validasi Data
            $validated = $request->validate([
                'statement_date' => 'required|date',
                'nomor_panen' => 'required|string|max:50',
                'farmer_name_signature' => 'required|string|max:100',
                'farmer_signature_path' => 'required|string',
                'inspector_name_signature' => 'required|string|max:100',
                'inspector_signature_path' => 'required|string',
                'q' => 'required|array',
            ]);

            // 2. Simpan ke Database
            $harvest = HarvestMonitor::create([
                'pond_id' => $pond->id,
                'status' => 'pending_approval',
                'statement_answers' => [
                    'nomor_panen' => $validated['nomor_panen'],
                    'tanggal_pernyataan' => $validated['statement_date'],
                    'jawaban_kuesioner' => $validated['q']
                ],
                'farmer_name_signature' => $validated['farmer_name_signature'],
                'farmer_signature_path' => $validated['farmer_signature_path'],
                'inspector_name_signature' => $validated['inspector_name_signature'],
                'inspector_signature_path' => $validated['inspector_signature_path'],
            ]);

            // 3. Respon
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data berhasil disinkronisasi ke server.',
                    'id' => $harvest->id
                ]);
            }

            return redirect()->route('harvest.ponds.index')
                             ->with('success', 'Pernyataan panen berhasil disimpan!');

        } catch (\Exception $e) {
            Log::error('Gagal menyimpan statement panen: ' . $e->getMessage());
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Terjadi kesalahan di server: ' . $e->getMessage())->withInput();
        }
    }

    // =================================================================
    // TAHAP 2: Approval oleh Manajer (Langkah 11)
    //=================================================================
     public function indexApproval(Request $request)
    {
        $perPage = $request->get('per_page', 20);

        // Pastikan nilai perPage adalah salah satu nilai yang diizinkan untuk keamanan
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }
        $pendingHarvests = HarvestMonitor::where('status', 'pending_approval')
                                         ->with(['pond.farmer', 'pond.village'])
                                         ->latest()
                                         ->paginate($perPage);

        return view('inspektur.monitoring-panen.approval.index_approval', compact('pendingHarvests'));
    }

    public function showApproval(HarvestMonitor $harvest)
    {
        if ($harvest->status !== 'pending_approval') {
             return redirect()->route('harvest.approval.index')
                              ->with('error', 'Data panen ini sudah diproses.');
        }

        return view('inspektur.monitoring-panen.approval.show_approval', compact('harvest'));
    }

    public function approve(Request $request, HarvestMonitor $harvest)
    {
        if ($harvest->status !== 'pending_approval') {
             return redirect()->route('harvest.approval.index')
                              ->with('error', 'Data panen ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'manager_signature_path' => 'required|string',
        ]);

        try {
            // Load relasi lengkap
            $harvest->load(['pond.farmer', 'pond.registration', 'pond.village', 'pond.subdistrict']);
            $managerUser = Auth::user();

            // --- PERSIAPAN DATA PDF ---
            $pertanyaan = [
                'Saponen (berasal dari biji/bungkil teh)', 'Tembakau', 'Tuba',
                'Jenis Pestisida (Akodan®, Thiodan®, Brestan®, dll)', 'Sianida',
                'Pupuk kandang (sapi, kambing, ayam, dll)', 'Bokashi',
                'Pupuk organik cair (tetes tebu, dll)', 'Katul / Dedak',
                'Pupuk organik pabrikan (Petroganik, dll)', 'Kapur Pertanian (CaCO3)',
                'Kapur Tohor (Ca(OH)2)', 'Dolomit (CaMg(CO3)2)', 'Zeolit',
                'Pupuk SP-36 / TSP', 'Pupuk Phonska (NPK)', 'Pupuk Urea', 'Pupuk KCL',
                'Kotoran manusia', 'Pakan alami (rumput, daun mangrove, dll)',
                'Probiotik (EM4®, Super NB®, dll)', 'Plankton katalis (Raja Bandeng®, dll)',
                'Pakan Buatan Pabrik (Pelet)', 'Antibiotik'
            ];

            // Ambil jawaban mentah dari DB
            $jawabanDB = $harvest->statement_answers['jawaban_kuesioner'] ?? [];

            $formData = [
                'nomor_panen' => $harvest->statement_answers['nomor_panen'] ?? '-',
                'nama_tambak' => $harvest->pond->name_of_farm ?? '-',
                'reg' => $harvest->pond->registration->reg_code ?? $harvest->pond->registration->reg ?? '-',
                'kode' => $harvest->pond->code ?? '-',
                'kecamatan' => $harvest->pond->subdistrict->subdistrict_name ?? '-',
                'desa' => $harvest->pond->village->village_name ?? '-',
                'petani' => $harvest->pond->farmer->name_of_farmer ?? '-',
                'kode_petani' => $harvest->pond->farmer->farmer_code ?? $harvest->pond->farmer->code ?? '-',
                'ass_petani' => $harvest->pond->registration->assistant_name
                                     ?? $harvest->pond->farmer->assistant_name
                                     ?? '-',
                'penjaga_tambak' => $harvest->pond->guard_name
                                         ?? $harvest->pond->farmer->name_of_caretaker
                                         ?? '-',
                'nama_petani' => $harvest->farmer_name_signature ?? '-',
                'tempat' => $harvest->pond->village->village_name ?? 'Indonesia',
                'tgl_inspeksi' => $harvest->created_at->format('d F Y'),
                'jam_inspeksi' => $harvest->created_at->format('H:i'),
                'inspeksi' => $harvest->inspector_name_signature,
                'manajer' => $managerUser->nama ?? 'Manajer Atina',
            ];

            // --- PERBAIKAN LOOPING JAWABAN ---
            for ($i = 1; $i <= count($pertanyaan); $i++) {
                $formData['q' . $i] = $jawabanDB[$i] ?? 'tidak';
            }

            // Siapkan 3 TTD untuk dikirim ke View PDF
            $data = [
                'formData' => $formData,
                'pertanyaan' => $pertanyaan,
                'ttd_petani' => $harvest->farmer_signature_path,
                'ttd_inspektur' => $harvest->inspector_signature_path,
                'ttd_manajer' => $validated['manager_signature_path'],
                'instruksi_code' => 'INS.1.F.11.01', // Tambahkan instruksi_code
            ];

            // --- GENERATE & SIMPAN PDF ---
            $pdf = Pdf::loadView('inspektur.monitoring-panen.pdf.statement_report', $data);
            $pdf->setPaper('A4', 'portrait');

            $filename = 'statement-' . $harvest->id . '-' . time() . '.pdf';
            $directory = 'public/harvest_statements';
            if (!Storage::exists($directory)) { Storage::makeDirectory($directory); }
            Storage::put($directory . '/' . $filename, $pdf->output());
            $pdfPath = 'harvest_statements/' . $filename;

            // --- UPDATE DATABASE ---
            $harvest->update([
                'status' => 'approved',
                'approved_by_user_id' => $managerUser->id,
                'approved_at' => now(),
                'statement_pdf_path' => $pdfPath,
                'manager_name_signature' => $managerUser->nama ?? 'Manajer Atina',
                'manager_signature_path' => $validated['manager_signature_path'],
            ]);

            return redirect()->route('harvest.approval.index')
                             ->with('success', 'Pernyataan panen berhasil disetujui! PDF telah digenerate.');

        } catch (\Exception $e) {
            Log::error('Approve Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // =================================================================
    // TAHAP 3: Input Hasil Panen Akhir (Langkah 12 - Online)
    // =================================================================
    public function indexInput(Request $request)
    {
        $perPage = $request->get('per_page', 20);

        // Pastikan nilai perPage adalah salah satu nilai yang diizinkan untuk keamanan
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }
        $approvedHarvests = HarvestMonitor::where('status', 'approved')
                                         ->with(['pond.farmer'])
                                         ->latest('approved_at')
                                         ->paginate($perPage);

        return view('inspektur.monitoring-panen.index_input', compact('approvedHarvests'));
    }

    // --- [BARU] INDEX INPUT V2 ---
    public function indexInputBatchV2(Request $request)
    {
        $perPage = $request->get('per_page', 20);

        // Pastikan nilai perPage adalah salah satu nilai yang diizinkan untuk keamanan
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $approvedHarvests = HarvestMonitor::whereIn('status', ['approved'])
                                         ->with(['pond.farmer'])
                                         ->latest('approved_at')
                                         ->paginate($perPage);

        return view('inspektur.monitoring-panen.index_input_batch_v2', compact('approvedHarvests'));
    }

    public function editInput(HarvestMonitor $harvest)
    {
        if ($harvest->status !== 'approved') {
             return redirect()->route('harvest.input.index')
                              ->with('error', 'Data panen ini tidak dalam status siap input.');
        }

        return view('inspektur.monitoring-panen.edit_input', compact('harvest'));
    }

    public function updateInput(Request $request, HarvestMonitor $harvest)
    {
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
            $monitoringData = $request->input('md', []);
            $monitoringData['inspector_name'] = auth()->user()->nama ?? 'Admin';

            $harvest->update(array_merge($validated, [
                'status' => 'harvested',
                'inputted_by_user_id' => auth()->id(),
                'monitoring_data' => $monitoringData,
            ]));

            return redirect()->route('harvest.master.index')
                             ->with('success', 'Hasil panen berhasil disimpan dan masuk ke Master Data.');

        } catch (\Exception $e) {
            Log::error('Gagal input hasil panen: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    // =================================================================
    // TAHAP 3.1: HELPER UNTUK TANDA TANGAN DAN DATA PDF
    // =================================================================

    /**
     * Menyimpan gambar Base64 TTD ke storage.
     */
    private function saveBase64Signature($base64Image, $prefix)
    {
        if (empty($base64Image) || strpos($base64Image, 'data:') !== 0) {
            return null;
        }

        try {
            $data = substr($base64Image, strpos($base64Image, ',') + 1);
            $data = base64_decode($data);

            $filename = $prefix . '-' . time() . '-' . uniqid() . '.png';
            $directory = 'monitoring_signatures';

            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            Storage::disk('public')->put($directory . '/' . $filename, $data);

            return $directory . '/' . $filename;

        } catch (\Exception $e) {
            Log::error('Failed to save signature: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mempersiapkan data untuk view PDF Monitoring Report.
     */
    private function prepareMonitoringPdfData(HarvestMonitor $harvest)
    {
        // PENTING: Memuat semua relasi yang diperlukan secara eksplisit
        $harvest->load(['pond.farmer', 'pond.village', 'pond.subdistrict', 'pond.registration', 'inputter']);

        // Prioritaskan pengambilan data dari kolom baru (batch_harvest_data)
        $monitoring = $harvest->batch_harvest_data ?? $harvest->monitoring_data ?? [];

        // Normalisasi: pastikan $monitoring adalah array asosiatif (bisa datang sebagai object/stdClass)
        if (!is_array($monitoring)) {
            if (is_object($monitoring)) {
                $monitoring = json_decode(json_encode($monitoring), true);
            } else {
                $monitoring = (array) $monitoring;
            }
        }

        // --- Logika Penyiapan Data Hasil Panen (Array Satuan) ---
        $batchData = $monitoring['hasil_panen_batch'] ?? [];
        $harvestResults = [];

        // Pastikan semua array memiliki panjang yang sama
        $count = count($batchData['tanggal'] ?? []);

        for ($i = 0; $i < $count; $i++) {
            $jumlah = $batchData['jumlah'][$i] ?? 0;
            $harvestResults[] = [
                'no' => $i + 1,
                'tanggal' => Carbon::parse($batchData['tanggal'][$i] ?? now())->format('d/m/Y'),
                'jumlah' => number_format((float)($jumlah), 2, ',', '.') . ' kg',
                'size' => $batchData['size'][$i] ?? '-',
                'dijual' => $batchData['dijual'][$i] ?? '-',
                'kondisi' => $batchData['kondisi'][$i] ?? '-',
            ];
        }
        // --- Akhir Logika Penyiapan Data Hasil Panen ---

        // Cek total kg
        $totalKg = $harvest->total_kg ?? 0;

        $data = [
            'harvest' => $harvest,
            'pond' => $harvest->pond, // Objek Pond yang sudah dimuat

            // FUNGSI CHECK UNTUK CHECKBOX DI PDF
            'check' => function($actual, $expected) {
                // Gunakan entitas HTML untuk kotak centang agar kompatibel dengan DOMPDF
                if ($actual == $expected) {
                    return '&#9745;'; // ☑ (Checkmark box)
                } else {
                    return '&#9744;'; // ☐ (Empty box)
                }
            },

            // FUNGSI HELPER UNTUK GAMBAR DI DOMPDF (TTD)
            'image_helper' => function($path) {
                if ($path) {
                    // Gunakan base64 untuk mengatasi masalah path gambar di DOMPDF
                    $fullPath = storage_path('app/public/' . $path);
                    if (file_exists($fullPath)) {
                        $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                        $data = file_get_contents($fullPath);
                        return 'data:image/' . $type . ';base64,' . base64_encode($data);
                    }
                }
                return null;
            },

            'data' => [
                // Metadata
                'tanggal_kunjungan' => \Carbon\Carbon::parse($monitoring['tanggal'] ?? now())->format('d F Y'),
                'jam_mulai' => $monitoring['jam_mulai'] ?? '-',
                'jam_selesai' => $monitoring['jam_selesai'] ?? '-',
                'jam_mulai2' => $monitoring['jam_mulai2'] ?? '-',
                'jam_selesai2' => $monitoring['jam_selesai2'] ?? '-',
                'inspektur' => $harvest->inputter->nama ?? 'Inspektur',
                'nama_hadir' => $monitoring['nama_hadir'] ?? '-', // Orang yang hadir

                'nama_tambak' => $harvest->pond->name_of_farm ?? '-',
                'reg' => $harvest->pond->registration->reg_code ?? '-',
                'kode' => $harvest->pond->code ?? '-',
                'pengelola' => $harvest->pond->farmer->name_of_farmer ?? '-',
                'anemer' => $harvest->pond->farmer->assistant_of_farmer ?? '-',
                'pendega' => $harvest->pond->farmer->name_of_caretaker ?? '-',
                'umur_udang' => $monitoring['umur_udang'] ?? '-',
                'kirim_ke' => $harvest->findings_of_non_conformity ?? '-',

                // Info Kunjungan
                'periode_panen' => $harvest->statement_answers['nomor_panen'] ?? '-',
                'kunjungan_type' => $monitoring['kunjungan'] ?? '-', // diberitahukan / tidak_diberitahukan
                'inspeksi_terakhir' => $monitoring['last_inspeksi'] ?? '-', // monitoring / internal / eksternal

                // Metode Panen
                'prayang' => $monitoring['prayang'] ?? '-',
                'ragah' => $monitoring['ragah'] ?? '-',
                'metode_lain' => $monitoring['metode_lain'] ?? '-',

                // Hasil Panen (Sudah di-format menjadi array siap cetak)
                'hasil_panen_batch' => $harvestResults,
                'total_kg' => number_format((float)$totalKg, 2, ',', '.'),

                // Pertanyaan Monitoring
                'q1' => $monitoring['q1'] ?? '-',
                'q2' => $monitoring['q2'] ?? '-',
                'q3' => $monitoring['q3'] ?? '-',
                'q4' => $monitoring['q4'] ?? '-',
                'q5' => $monitoring['q5'] ?? '-',
                'q6' => $monitoring['q6'] ?? '-',
                'q7' => $monitoring['q7'] ?? '-',
                'q8' => $monitoring['q8'] ?? '-',

                // Tanda Tangan
                'ttd_inspektur_path' => $monitoring['ttd_inspector'] ?? null,
                'ttd_hadir_path' => $monitoring['ttd_attendee'] ?? null,
            ],

            'tgl_cetak' => now()->format('d Desember Y'),
            'instruksi_code' => 'INS.1.F.11.01', // KEY PERBAIKAN
        ];

        return $data;
    }


    // =================================================================
    // TAHAP 3.2: Input Hasil Panen Akhir (Versi Multi-Input/Batch) - BARU
    // =================================================================

    /**
     * [BARU] Menampilkan form input hasil panen versi Multi-Input Batch (V2).
     */
    public function editInputBatchV2(HarvestMonitor $harvest)
    {
        if ($harvest->status === 'harvested') { // Perbaikan UX
            return redirect()->route('harvest.master.index')
                             ->with('error', 'Data panen ini sudah selesai diinput dan masuk Master Data.');
        }
        if ($harvest->status !== 'approved') {
             return redirect()->route('harvest.input.index_v2')
                             ->with('error', 'Data panen ini tidak dalam status siap input.');
        }

        // Ambil data dari kolom baru (batch_harvest_data) jika sudah pernah diisi
        $monitoringData = $harvest->batch_harvest_data ?? [];

        return view('inspektur.monitoring-panen.edit_input_batch_v2', compact('harvest', 'monitoringData'));
    }

    /**
     * [BARU] Menyimpan hasil panen versi Multi-Input Batch (V2) ke kolom batch_harvest_data.
     * DAN MENGEMBALIKAN REDIRECT SETELAH MENYIMPAN PATH PDF.
     */
    public function updateInputBatch(Request $request, HarvestMonitor $harvest)
    {
        // 1. Validasi Data
        $validated = $request->validate([
            'harvest_date_main' => 'required|date',
            'species' => 'required|string',
            'findings_of_non_conformity' => 'nullable|string',

            // Data Monitoring/Pertanyaan (md[])
            'md' => 'required|array',
            'md.tanggal' => 'required|date',
            'md.jam_mulai' => 'nullable|date_format:H:i',
            'md.jam_selesai' => 'nullable|date_format:H:i',
            'md.jam_mulai2' => 'nullable|date_format:H:i',
            'md.jam_selesai2' => 'nullable|date_format:H:i',
            'md.kunjungan' => 'nullable|string',
            'md.last_inspeksi' => 'nullable|string',
            'md.prayang' => 'nullable|numeric',
            'md.ragah' => 'nullable|numeric',
            'md.metode_lain' => 'nullable|string|max:255',
            'md.umur_udang' => 'nullable|numeric',
            'md.nama_hadir' => 'required|string|max:255',
            'md.ttd_inspector' => 'required|string',
            'md.ttd_attendee' => 'required|string',
            'md.q1' => 'nullable|string', 'md.q2' => 'nullable|string', 'md.q3' => 'nullable|string',
            'md.q4' => 'nullable|string', 'md.q5' => 'nullable|string', 'md.q6' => 'nullable|string',
            'md.q7' => 'nullable|string', 'md.q8' => 'nullable|string',

            // Data Input Hasil (ARRAY/BATCH INPUT)
            'hasil_tanggal' => 'required|array',
            'hasil_tanggal.*' => 'required|date',
            'hasil_jumlah' => 'required|array',
            'hasil_jumlah.*' => 'required|numeric|min:0.01',
            'hasil_size' => 'required|array',
            'hasil_size.*' => 'required|string|max:50',
            'hasil_dijual' => 'required|array',
            'hasil_dijual.*' => 'nullable|string|max:255',
            'hasil_kondisi' => 'required|array',
            'hasil_kondisi.*' => 'nullable|string|max:255',
        ]);

        try {
            if ($harvest->status !== 'approved') {
                return back()->with('error', 'Data panen ini sudah diproses sebelumnya.');
            }

            // 2. Simpan Tanda Tangan dan dapatkan path
            $inspectorPath = $this->saveBase64Signature($validated['md']['ttd_inspector'], 'insp');
            $attendeePath = $this->saveBase64Signature($validated['md']['ttd_attendee'], 'attd');

            // 3. Hitung Total Hasil
            $totalKg = array_sum($validated['hasil_jumlah']);

            // 4. SIAPKAN DATA UNTUK KOLOM JSON BARU (batch_harvest_data)
            $batchHarvestData = $validated['md'];
            $batchHarvestData['ttd_inspector'] = $inspectorPath;
            $batchHarvestData['ttd_attendee'] = $attendeePath;

            // Tambahkan data hasil panen array ke batch_harvest_data
            $batchHarvestData['hasil_panen_batch'] = [
                'tanggal' => $validated['hasil_tanggal'],
                'jumlah' => $validated['hasil_jumlah'],
                'size' => $validated['hasil_size'],
                'dijual' => $validated['hasil_dijual'],
                'kondisi' => $validated['hasil_kondisi'],
            ];

            // 5. Update Database utama (tanpa monitoring_pdf_path dulu)
            $harvest->update([
                'status' => 'harvested',
                'harvest_date' => $validated['harvest_date_main'],
                'species' => $validated['species'],
                'total_kg' => $totalKg,
                'size_ll' => 0, 'size_l' => 0, 'size_m' => 0,
                'size_s' => 0, 'size_ss' => 0, 'size_c' => 0, 'size_reject' => 0,
                'sell_to_other' => null,
                'findings_of_non_conformity' => $validated['findings_of_non_conformity'],

                'batch_harvest_data' => $batchHarvestData, // DISIMPAN DI KOLOM BARU
                'inputted_by_user_id' => auth()->id(),
            ]);

            // 6. Generate dan Simpan PDF Laporan Monitoring
            try {
                $harvest->refresh(); // Ambil data terbaru
                $pdfData = $this->prepareMonitoringPdfData($harvest);

                // --- KODE GENERATE PDF ASLI ---
                $pdf = Pdf::loadView('inspektur.monitoring-panen.pdf.monitoring_report_v2', $pdfData);
                $pdf->setPaper('A4', 'portrait');

                $filename = 'Monitoring-Report-' . $harvest->pond->code . '-' . time() . '.pdf';
                $directory = 'monitoring_reports';

                // Gunakan storage disk 'public' untuk menyimpan di storage/app/public
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }

                $pdfPath = $directory . '/' . $filename;
                $pdfContent = $pdf->output();

                if (Storage::disk('public')->put($pdfPath, $pdfContent)) {
                    // 7. Update path PDF di database
                    $harvest->update(['monitoring_pdf_path' => $pdfPath]);
                    Log::info('PDF berhasil disimpan: ' . $pdfPath);
                } else {
                    Log::error('PDF GAGAL DISIMPAN ke storage path - Storage::put mengembalikan false');
                    return back()->with('error', 'Gagal menyimpan PDF. Cek izin folder storage.');
                }
            } catch (\Exception $pdfException) {
                Log::error('Error saat generate/simpan PDF: ' . $pdfException->getMessage());
                Log::error('Stack trace: ' . $pdfException->getTraceAsString());
                return back()->with('error', 'Gagal generate PDF: ' . $pdfException->getMessage())->withInput();
            }

            // 8. Redirect ke Master Data dengan pesan sukses
            return redirect()->route('harvest.master.index')
                             ->with('success', 'Hasil panen (Multi-Input) berhasil disimpan dan laporan PDF telah digenerate!');

        } catch (\Exception $e) {
            Log::error('Gagal input hasil panen batch: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    // =================================================================
    // TAHAP 4: Master Data Panen Selesai (Langkah 13)
    // =================================================================
     public function indexMaster(Request $request)
    {
        $perPage = $request->get('per_page', 20);


        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $completedHarvests = HarvestMonitor::where('status', 'harvested')
                                           ->with([
                                               'pond.farmer',
                                               'pond.village',
                                               'pond.registration',
                                               'approver',
                                               'inputter'
                                           ])
                                           ->latest('harvest_date')
                                           ->paginate($perPage);

        return view('inspektur.monitoring-panen.master.index', compact('completedHarvests'));
    }

    /**
     * Mengembalikan stream PDF (Digunakan untuk rute export_pdf)
     */
    public function exportPdf(HarvestMonitor $harvest)
    {
        // 1. Tentukan View mana yang harus digunakan
        $viewName = 'inspektur.monitoring-panen.pdf.monitoring_report'; // Default (Lama)

        // Cek apakah ada data di kolom V2 (batch_harvest_data)
        if ($harvest->batch_harvest_data !== null) {
            $viewName = 'inspektur.monitoring-panen.pdf.monitoring_report_v2';
        }

        // 2. Cek apakah PDF sudah pernah digenerate dan disimpan
        if ($harvest->monitoring_pdf_path && Storage::exists('public/' . $harvest->monitoring_pdf_path)) {
            // Gunakan file yang sudah disimpan
            return Storage::download('public/' . $harvest->monitoring_pdf_path, 'Monitoring-Panen-' . $harvest->pond->code . '.pdf');
        }

        // 3. Jika belum ada path, generate data PDF secara on-the-fly
        $data = $this->prepareMonitoringPdfData($harvest);

        $pdf = Pdf::loadView($viewName, $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Monitoring-Panen-' . $harvest->pond->code . '.pdf');
    }
}
