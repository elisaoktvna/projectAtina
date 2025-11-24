<?php

namespace App\Http\Controllers\Approval;

use Carbon\Carbon;
use App\Models\Pond;
use App\Models\Farmer;
use Illuminate\Support\Str;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\SupportingInput;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ShrimpSeedSpread;
use App\Models\MilkfishSeedSpread;
use App\Models\OtherSpeciesSeedSpread;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApprovalController extends Controller
{
    // Manampilkan daftar semua pendaftaran yang butuh approval.
    public function index()
    {

        $registrations = Registration::where('status', 'pending_approval')
            ->with('inspector') // Mengambil data inspektur untuk efisiensi
            ->latest() // Mengurutkan dari yang terbaru
            ->paginate(10); // Hanya ambil 10 data per halaman

        return view('inspektur.approvals.index', compact('registrations'));
    }


    // Menampilkan halaman detail lengkap pendaftaran (read-only).
    public function detail(Registration $registration)
    {
        // dd($registration);
        // Pengecekan status untuk memastikan pendaftaran masih relevan
        if ($registration->status !== 'pending_approval') {
            return redirect()->route('approval.index')->with('error', 'Pendaftaran ini sudah diproses.');
        }

        $registration->load('inspector');

        // Cukup kirim objek $registration ke view.
        // Data 'draft_data' akan otomatis menjadi array karena properti $casts di Model.
        return view('inspektur.approvals.detail', compact('registration'));
    }


    // Menampilkan form persetujuan yang ringkas untuk diisi oleh approver.
    public function showApproveForm(Registration $registration)
    {
        if ($registration->status !== 'pending_approval') {
            return redirect()->route('approval.index')->with('error', 'Pendaftaran ini sudah diproses.');
        }

        // kode otomatis
        $draftData = $registration->draft_data;
        $kecamatanName = $draftData['nama_kecamatan'] ?? 'NN';
        $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $kecamatanName), 0, 2));

        if (strlen($prefix) < 2) {
            $prefix = str_pad($prefix, 2, 'X');
        }

        // Cari kode tertinggi (tanpa lock, karena ini hanya preview)
        $latestPond = Pond::where('code', 'LIKE', $prefix . '%')
                            ->orderBy('code', 'desc')
                            ->first();

        $nextNumber = 1;
        if ($latestPond) {
            $lastNumber = (int) substr($latestPond->code, 2);
            $nextNumber = $lastNumber + 1;
        }

        // Kode preview yang akan ditampilkan di view
        $previewCode = $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        return view('inspektur.approvals.approval', compact('registration', 'previewCode'));
    }

    // memproses formulir persetujuan, membuat data master, dan generate PDF
    public function approve(Request $request, Registration $registration)
    {
        $farmer = null;
        $pond = null;

        try {
            DB::transaction(function () use ($request, $registration, &$farmer, &$pond) {

                $validatedApproval = $request->validate([
                    // 'code' => 'required|string|unique:ponds,code',
                    'farm_status' => 'nullable|string|in:active,inactive,other',
                    'registered_by_initials' => 'nullable|string|max:10',
                    'ttd_approver' => 'nullable|string',
                ]);

                // 2. Update status pendaftaran
                $registration->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'ttd_approver' => $validatedApproval['ttd_approver'] ?? null, // Simpan TTD
                ]);

                // 3. Ambil data lengkap dari kolom JSON
                $draftData = $registration->draft_data;

                // logika kode otomatis
                $kecamatanName = $draftData['nama_kecamatan'] ?? 'NN';
                $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $kecamatanName), 0, 2));
                if (strlen($prefix) < 2) {
                    $prefix = str_pad($prefix, 2, 'X');
                }
                // lockForUpdate() penting untuk mencegah duplikat jika ada 2 approval bersamaan
                $latestPond = Pond::where('code', 'LIKE', $prefix . '%')
                                    ->orderBy('code', 'desc')
                                    ->lockForUpdate()
                                    ->first();
                $nextNumber = 1;
                if ($latestPond) {
                    $lastNumber = (int) substr($latestPond->code, 2);
                    $nextNumber = $lastNumber + 1;
                }
                $newGeneratedCode = $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
                // end

                // 4. Buat atau Update data Farmer
                $farmer = Farmer::updateOrCreate(
                    ['name_of_farmer' => $draftData['nama_petani']],
                    [
                        'farmer_code' => 'FARM-' . Str::random(6),
                        'name_of_caretaker' => $draftData['nama_pendega'] ?? null,
                        'assistant_of_farmer' => $draftData['nama_anemer'] ?? null,
                        'telephone_number' => $draftData['hp'] ?? null,
                        'farm_location' => $draftData['alamat'] ?? null,
                        'status' => 'active',
                    ]
                );

                // 5. Buat data Pond (Tambak) baru
                $pond = Pond::create([
                    'registration_id' => $registration->id,
                    'farmer_id' => $farmer->id,
                    'inspector_id' => $registration->inspector_id,
                    'regency_id' => $draftData['id_regency'] ?? null,
                    'subdistrict_id' => $draftData['id_subdistrict'] ?? null,
                    'village_id' => $draftData['id_village'] ?? null,
                    'code' => $newGeneratedCode,
                    'name_of_farm' => $draftData['nama_tambak'],
                    'total_pond' => $draftData['jumlah_kedokan'] ?? null,
                    'village' => $draftData['desa'] ?? null,
                    'regency' => $draftData['kabupaten'] ?? null,
                    'coordinates' => $draftData['koordinat_lokasi'] ?? null,
                    'total_area' => $draftData['luas'] ?? null,
                    'legality_of_farm' => $draftData['status_kepemilikan'] ?? null,
                    'effective_area' => $draftData['luas_efektif_ha'] ?? null,
                    'farm_status' => $validatedApproval['farm_status'] ?? 'active',
                    'registration_date' => $draftData['tanggal'] ?? now(),
                    'registered_by_initials' => strtoupper($validatedApproval['registered_by_initials'] ?? null),
                    'activity_start_hour' => !empty($draftData['jam_mulai']) ? Carbon::parse($draftData['jam_mulai'])->toDateTimeString() : null,
                    'activity_end_hour' => !empty($draftData['jam_selesai']) ? Carbon::parse($draftData['jam_selesai'])->toDateTimeString() : null,
                ]);

                // 6. Buat data Tebar Benih Windu
                $tebarWinduData = $draftData['tables']['tebar_windu'] ?? [];
                foreach ($tebarWinduData as $item) {
                    if (!empty($item['tanggal'])) {
                        $type = 'Unknown'; $age = 0;
                        if (!empty($item['tipe_benur'])) { $type = 'Benur'; $age = $item['umur_benur']; }
                        elseif (!empty($item['tipe_gl'])) { $type = 'Gelondongan'; $age = $item['umur_gl']; }

                        ShrimpSeedSpread::create([
                            'id_pond' => $pond->id,
                            'date' => $item['tanggal'],
                            'type_of_stock' => $type,
                            'stock_age' => $age,
                            'total_release' => $item['jumlah_tebar'],
                            'number_of_pond' => $item['kedokan'],
                            'name_of_supplier' => $item['beli_dari'],
                            'harvest_plan' => Carbon::parse($item['tanggal'])->addDays(90)->toDateString(),
                        ]);
                    }
                }

                // 7. Buat data Tebar Benih Bandeng
                $tebarBandengData = $draftData['tables']['tebar_bandeng'] ?? [];
                foreach ($tebarBandengData as $item) {
                    if (!empty($item['tanggal'])) {
                        MilkfishSeedSpread::create([
                            'id_pond' => $pond->id,
                            'date' => $item['tanggal'],
                            'type_of_stock' => $item['tipe'],
                            'total_release' => $item['jumlah_tebar'],
                            'number_of_pond' => $item['kedokan'],
                            'source_of_stock' => $item['beli_dari'],
                            'estimated_harvest_kg' => ($item['jumlah_tebar'] ?? 0) * 2,
                        ]);
                    }
                }

                // logika new 04/11/2024
               // [BARU] 8. Buat data Tebar Benih Spesies Lain
                // Menggunakan key 'tebar_spesies_lainnya' sesuai data Anda
                $tebarLainData = $draftData['tables']['tebar_spesies_lainnya'] ?? [];

                foreach ($tebarLainData as $item) {
                    // Hanya simpan jika ada tanggal dan nama spesies
                    if (!empty($item['tanggal']) && !empty($item['spesies'])) {

                        OtherSpeciesSeedSpread::create([
                            'id_pond' => $pond->id,
                            'date' => $item['tanggal'],

                            // [DIUBAH] Menyesuaikan dengan $fillable Anda
                            // Kita asumsikan form mengirim 'tipe' dan 'umur'
                            'type_of_stock' => $item['tipe'] ?? null,
                            'stock_age' => $item['umur'] ?? null,

                            'total_release' => $item['jumlah_tebar'] ?? null,
                            'number_of_pond' => $item['kedokan'] ?? null,
                            'source_of_stock' => $item['beli_dari'] ?? null,

                            'species' => $item['spesies'], // <-- Sesuai $fillable
                            'remarks' => $item['keterangan'] ?? null, // <-- Sesuai $fillable
                        ]);
                    }
                }

                $BahanPenunjang = $draftData['tables']['pemakaian_penunjang'] ?? [];
                foreach ($BahanPenunjang as $item) {
                    if (!empty($item['tanggal'])) {
                        SupportingInput::create([
                            'id_pond' => $pond->id,
                            'date' => $item['tanggal'],
                            'name_of_input' => $item['nama_produk'],
                            'number_of_pond' => $item['kedokan'],
                            'quantity' => $item['kuantitas'],
                            'name_of_supplier' => $item['beli_dari'],
                        ]);
                    }
                }

            });
        } catch (\Illuminate\Validation\ValidationException $e) {
        // [BARU] Tangkap error validasi (termasuk 'unique code') secara spesifik
        return redirect()->back()->withErrors($e->errors())->withInput(); // <-- TITIK KOMA DI SINI

        } catch (\Exception $e) {
        // Tangkap semua error lain (gagal query, dll)
        Log::error('Gagal memproses approval: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]); // [BARU] Logging
        return redirect()->back()->with('error', 'Gagal memproses approval: ' . $e->getMessage())->withInput(); // <-- DAN DI SINI
        }

        if ($pond) {
           try {
             $registration->refresh();

             $registration->load('inspector');
             $draftData = $registration->draft_data;
                // 8. Siapkan semua data yang dibutuhkan untuk PDF
                $pdfData = [
                    'registration' => $registration,
                    'draftData'    => $draftData, // Kirim semua data mentah dari pendaftaran
                    'pond'         => $pond,       // Kirim data pond yang baru dibuat
                    'farmer'       => $farmer,     // Kirim data farmer yang baru dibuat/diupdate
                ];

                // 9. Buat PDF dari view Blade, dengan mengirimkan semua data di atas
                // Pastikan path view 'pdf.report' sudah benar
                $pdf = PDF::loadView('inspektur.registration.pdf.report', $pdfData);

                $pdfFileName = 'laporan-pendaftaran-' . $registration->reg . '.pdf';
                $pdfPath = 'pdfs/' . $pdfFileName; // Path relatif di dalam 'storage/app/public'

                // 10. Simpan file PDF ke disk 'public'
                Storage::disk('public')->put($pdfPath, $pdf->output());

                // 11. Update path PDF di tabel ponds dengan URL yang bisa diakses publik
                $publicUrl = Storage::url($pdfPath);
                $pond->update(['path_pdf' => $publicUrl]);

           } catch (\Exception $e) {
              return redirect()->route('approval.index')->with('success', 'Pendaftaran berhasil disetujui, TETAPI gagal membuat file PDF: 1-9' . $e->getMessage());
           }

           try {

                // ===================================================
                // ===== ⬇️ [PERBAIKAN TTD] ⬇️ =====
                // ===================================================
                // Fungsi kecil untuk konversi path /storage/file.png ke Base64
                $convertPathToBase64 = function ($path) {
                    if (empty($path) || !Str::startsWith($path, '/storage/')) {
                        return null; // Bukan path atau kosong
                    }
                    // Ubah '/storage/signatures/file.png' -> 'signatures/file.png'
                    $storagePath = Str::remove('/storage/', $path);

                    if (!Storage::disk('public')->exists($storagePath)) {
                        Log::warning('File TTD tidak ditemukan di: ' . $storagePath);
                        return null; // File tidak ada
                    }

                    try {
                        $fileContents = Storage::disk('public')->get($storagePath);
                        $mimeType = Storage::disk('public')->mimeType($storagePath); // cth: 'image/png'
                        return 'data:' . $mimeType . ';base64,' . base64_encode($fileContents);
                    } catch (\Exception $e) {
                        Log::error('Gagal konversi TTD ke Base64: ' . $e->getMessage());
                        return null;
                    }
                };

                // Ambil data TTD yang berupa path
                $ttd_petambak_path = $draftData['ttd_petambak'] ?? null;
                $ttd_istri_path = $draftData['ttd_istri'] ?? null;
                $ttd_penjaga_path = $draftData['ttd_penjaga'] ?? null;

                // Timpa data di $draftData dengan versi Base64
                $draftData['ttd_petambak'] = $convertPathToBase64($ttd_petambak_path);
                $draftData['ttd_istri'] = $convertPathToBase64($ttd_istri_path);
                $draftData['ttd_penjaga'] = $convertPathToBase64($ttd_penjaga_path);

                // ===================================================
                // ===== ⬆️ [AKHIR PERBAIKAN TTD] ⬆️ =====
                // ===================================================

                $agreementPdfData = [
                    'formData'     => $draftData, // $draftData SEKARANG berisi TTD Base64
                    'registration' => $registration,
                    'pond'         => $pond,
                    'farmer'       => $farmer
                ];

                $pdfAgreement = PDF::loadView('inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.index', $agreementPdfData)
                                    ->setPaper('a4', 'landscape'); // Setting landscape kamu sudah benar

                $agreementFileName = 'kesepakatan-budidaya-' . $registration->reg . '.pdf';
                $agreementPath = 'agreements/' . $agreementFileName;
                Storage::disk('public')->put($agreementPath, $pdfAgreement->output());
                $agreementUrl = Storage::url($agreementPath);
                $pond->update(['path_pdf_kesepakatan' => $agreementUrl]);

            } catch (\Exception $e) {
                Log::error('Gagal membuat PDF Kesepakatan: ' . $e->getMessage());
                return redirect()->route('approval.index')->with('success', 'Pendaftaran disetujui, PDF 1-9 dibuat, TETAPI gagal PDF Kesepakatan: ' . $e->getMessage());
            }
        }


        return redirect()->route('approval.index')->with('success', 'Pendaftaran berhasil disetujui dan laporan PDF telah dibuat!');
    }


    // memproses penolakan pendaftaran
    public function reject(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $registration->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            // 'approved_by' => '1',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('approval.index')->with('success', 'Pendaftaran telah ditolak.');
    }

   public function search(Request $request)
    {
        $keyword = $request->input('q', '');

        $registrations = \App\Models\Registration::with('inspector')
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where('reg', 'like', "%{$keyword}%");
            })
            ->latest()
            ->take(50)
            ->get();

        // panggil accessor agar tersedia di JSON
        $registrations->each(function($reg){
            $reg->nama_tambak; // pastikan accessor dijalankan
        });

        return response()->json($registrations);
    }

}
