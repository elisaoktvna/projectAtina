<?php

namespace App\Http\Controllers\Inspektur\MonitoringPanen;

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
    public function indexPonds()
    {
        // Menampilkan daftar semua tambak.
        $ponds = Pond::where('farm_status', 'active')
                     ->with(['latestInspection', 'farmer'])
                     ->paginate(25);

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
    // =================================================================
     public function indexApproval()
    {
        $pendingHarvests = HarvestMonitor::where('status', 'pending_approval')
                                         ->with(['pond.farmer', 'pond.village'])
                                         ->latest()
                                         ->get();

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
                // Coba beberapa kemungkinan field untuk reg_code/reg
                'reg' => $harvest->pond->registration->reg_code ?? $harvest->pond->registration->reg ?? '-',
                'kode' => $harvest->pond->code ?? '-',
                'kecamatan' => $harvest->pond->subdistrict->subdistrict_name ?? '-',
                'desa' => $harvest->pond->village->village_name ?? '-',
                'petani' => $harvest->pond->farmer->name_of_farmer ?? '-',
                // Coba beberapa kemungkinan untuk kode petani
                'kode_petani' => $harvest->pond->farmer->farmer_code ?? $harvest->pond->farmer->code ?? '-',

                // --- PERBAIKAN LOGIKA PENGAMBILAN NAMA ---
                // Coba ambil assistant_name dari registration dulu, kalau null coba dari farmer
                'ass_petani' => $harvest->pond->registration->assistant_name
                                ?? $harvest->pond->farmer->assistant_name
                                ?? '-',
                // Coba ambil guard_name dari pond dulu, kalau null coba dari farmer (caretaker)
                'penjaga_tambak' => $harvest->pond->guard_name
                                    ?? $harvest->pond->farmer->name_of_caretaker
                                    ?? '-',
                // -----------------------------------------

                'nama_petani' => $harvest->farmer_name_signature ?? '-',
                'tempat' => $harvest->pond->village->village_name ?? 'Indonesia',
                'tgl_inspeksi' => $harvest->created_at->format('d F Y'),
                'jam_inspeksi' => $harvest->created_at->format('H:i'),
                'inspeksi' => $harvest->inspector_name_signature,
                'manajer' => $managerUser->nama ?? 'Manajer Atina',
            ];

            // --- PERBAIKAN LOOPING JAWABAN ---
            // Paksa loop 1-24 agar semua key q1-q24 ada isinya (minimal 'tidak')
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
    public function indexInput()
    {
        $approvedHarvests = HarvestMonitor::where('status', 'approved')
                                          ->with(['pond.farmer'])
                                          ->latest('approved_at')
                                          ->get();

        return view('inspektur.monitoring-panen.index_input', compact('approvedHarvests'));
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
    // TAHAP 4: Master Data Panen Selesai (Langkah 13)
    // =================================================================
     public function indexMaster()
    {
        $completedHarvests = HarvestMonitor::where('status', 'harvested')
                                           ->with([
                                               'pond.farmer',
                                               'pond.village',
                                               'pond.registration',
                                               'approver',
                                               'inputter'
                                           ])
                                           ->latest('harvest_date')
                                           ->get();

        return view('inspektur.monitoring-panen.master.index', compact('completedHarvests'));
    }

    public function exportPdf(HarvestMonitor $harvest)
    {
        $harvest->load([
            'pond.farmer',
            'pond.village',
            'pond.subdistrict',
            'pond.registration'
        ]);

        $data = [
            'harvest' => $harvest,
            'pond' => $harvest->pond,
            'check' => function($actual, $expected) {
                if ($actual === $expected) {
                    return '<span style="font-family: DejaVu Sans, sans-serif;">☑</span>';
                } else {
                    return '<span style="font-family: DejaVu Sans, sans-serif;">☐</span>';
                }
            }
        ];

        $pdf = Pdf::loadView('inspektur.monitoring-panen.pdf.monitoring_report', $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Monitoring-Panen-' . $harvest->pond->code . '.pdf');
    }
}
