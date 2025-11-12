@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Tombol Kembali --}}
    <a href="{{ route('harvest.ponds.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tambak
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold" style="background:#4CAF50;">
            <i class="bi bi-file-text me-2"></i> Form Pernyataan Petani (Langkah 9)
        </div>
        <div class="card-body">

            <div class="alert alert-info mb-4">
                <i class="bi bi-info-circle-fill me-2"></i>
                Formulir ini dapat diisi meskipun perangkat sedang <strong>offline</strong>.
            </div>

            {{-- FORM UTAMA --}}
            <form id="harvest-offline-form">
                {{-- Hidden Inputs penting --}}
                <input type="hidden" name="pond_id" value="{{ $pond->id }}">

                {{-- (TAMBAHAN) Simpan nama inspektur yang login --}}
                <input type="hidden" name="inspector_name_signature" value="{{ auth()->user()->nama ?? 'Inspektur ATINA' }}">


                <h5 class="card-title text-center mb-4 fw-bold">
                    PERNYATAAN PETANI<br>
                    <small class="text-muted fw-normal" style="font-size: 0.9rem;">Untuk Standar Ecoshrimp Setiap Pengiriman Udang</small>
                </h5>

                {{-- ... (BAGIAN 1: DATA TAMBAK - Biarkan sama) ... --}}
                <div class="row g-3 mb-4 bg-light p-3 rounded border">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Tambak</label>
                        <input type="text" class="form-control bg-white" value="{{ $pond->name_of_farm }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Kode Tambak</label>
                        <input type="text" class="form-control bg-white" value="{{ $pond->code }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Reg. Anggota</label>
                        <input type="text" class="form-control bg-white" value="{{ $pond->registration->reg_code ?? '-' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Desa / Kecamatan</label>
                        <input type="text" class="form-control bg-white"
                               value="{{ $pond->village->village_name ?? '-' }} / {{ $pond->subdistrict->subdistrict_name ?? '-' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Petani (Pemilik)</label>
                        <input type="text" class="form-control bg-white" value="{{ $pond->farmer->name_of_farmer ?? '-' }}" readonly>
                    </div>
                </div>

                {{-- ... (BAGIAN 2: DATA INPUT MANUAL - Biarkan sama) ... --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="nomor_panen" class="form-label fw-semibold required">Nomor Panen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nomor_panen" name="nomor_panen" required placeholder="Contoh: PN-2023-001">
                    </div>
                    <div class="col-md-4">
                         <label for="petani_hadir" class="form-label fw-semibold required">Nama Petani/Wakil yang Hadir <span class="text-danger">*</span></label>
                         <input type="text" class="form-control" id="petani_hadir" name="farmer_name_signature" required value="{{ $pond->farmer->name_of_farmer ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_pernyataan" class="form-label fw-semibold required">Tanggal Pernyataan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_pernyataan" name="statement_date" required value="{{ date('Y-m-d') }}">
                    </div>
                </div>

                {{-- ... (BAGIAN 3: PERTANYAAN - Biarkan sama) ... --}}
                <h6 class="mb-3 fw-bold border-bottom pb-2">Daftar Bahan Penunjang (Beri tanda [ √ ] pada jawaban yang benar)</h6>
                @php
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
                @endphp
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm table-striped align-middle" id="tabelBahan">
                        {{-- ... (Isi tabel pertanyaan biarkan sama) ... --}}
                        <thead class="table-light text-center align-middle">
                            <tr>
                                <th rowspan="2" style="width: 5%;">No</th>
                                <th rowspan="2" style="width: 50%;">Nama Bahan Penunjang</th>
                                <th colspan="3">Jawaban Petani</th>
                            </tr>
                            <tr>
                                <th style="width: 15%;"><small>Dipakai di Tanah</small></th>
                                <th style="width: 15%;"><small>Dipakai saat Budidaya</small></th>
                                <th style="width: 15%;"><small>TIDAK Dipakai</small></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pertanyaan as $index => $soal)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $soal }}</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="q[{{ $index + 1 }}]" value="tanah" required>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="q[{{ $index + 1 }}]" value="budidaya">
                                </td>
                                <td class="text-center bg-light">
                                    <input class="form-check-input" type="radio" name="q[{{ $index + 1 }}]" value="tidak" checked>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- =============================================== --}}
                {{-- BAGIAN 4: TANDA TANGAN (DIUBAH) --}}
                {{-- =============================================== --}}
                <div class="row mb-4 justify-content-center">

                    {{-- TTD PETANI --}}
                    <div class="col-md-5">
                        <label class="form-label fw-semibold d-block text-center required">Tanda Tangan Petani <span class="text-danger">*</span></label>
                        <div class="border border-secondary rounded p-2 bg-light text-center" style="height: 200px;">
                            <canvas id="signature-pad-petani" class="w-100 h-100" style="touch-action: none;"></canvas>
                        </div>
                        <input type="hidden" name="farmer_signature_path" id="farmer_signature_path">
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted fst-italic">*TTD Petani di kotak ini</small>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="clear-signature-petani">
                                <i class="bi bi-eraser me-1"></i> Hapus
                            </button>
                        </div>
                        <p class="text-center fw-bold mt-2" id="display-petani-hadir">{{ $pond->farmer->name_of_farmer ?? '' }}</p>
                    </div>

                    {{-- TTD INSPEKTUR --}}
                    <div class="col-md-5">
                        <label class="form-label fw-semibold d-block text-center required">Tanda Tangan Inspektur <span class="text-danger">*</span></label>
                        <div class="border border-secondary rounded p-2 bg-light text-center" style="height: 200px;">
                            <canvas id="signature-pad-inspektur" class="w-100 h-100" style="touch-action: none;"></canvas>
                        </div>
                        <input type="hidden" name="inspector_signature_path" id="inspector_signature_path">
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted fst-italic">*TTD Inspektur di kotak ini</small>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="clear-signature-inspektur">
                                <i class="bi bi-eraser me-1"></i> Hapus
                            </button>
                        </div>
                         <p class="text-center fw-bold mt-2">{{ auth()->user()->nama ?? 'Inspektur ATINA' }}</p>
                    </div>

                </div>

                {{-- TOMBOL SUBMIT --}}
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-light me-md-2">Reset Form</button>
                    <button type="submit" class="btn btn-success btn-lg px-5" id="btn-simpan-pernyataan">
                        <i class="bi bi-save me-2"></i> SIMPAN PERNYATAAN
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- =================================================================== --}}
{{-- SCRIPT SECTION (DIUBAH) --}}
{{-- =================================================================== --}}

{{-- 1. Load Library Signature Pad --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

{{-- 2. Load Script Database Offline Kita --}}
<script src="{{ asset('js/db_harvest.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // --- A. Inisialisasi Signature Pad (Sekarang ada 2) ---

        // Setup TTD Petani
        const canvasPetani = document.getElementById('signature-pad-petani');
        const signaturePadPetani = new SignaturePad(canvasPetani, {
            backgroundColor: 'rgba(255, 255, 255, 0)', penColor: 'rgb(0, 0, 0)'
        });
        document.getElementById('clear-signature-petani').addEventListener('click', () => signaturePadPetani.clear());

        // Setup TTD Inspektur
        const canvasInspektur = document.getElementById('signature-pad-inspektur');
        const signaturePadInspektur = new SignaturePad(canvasInspektur, {
            backgroundColor: 'rgba(255, 255, 255, 0)', penColor: 'rgb(0, 0, 0)'
        });
        document.getElementById('clear-signature-inspektur').addEventListener('click', () => signaturePadInspektur.clear());

        // Fungsi agar canvas responsif
        function resizeCanvas(canvas) {
            if (!canvas) return;
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
        }

        window.addEventListener("resize", () => {
            resizeCanvas(canvasPetani);
            resizeCanvas(canvasInspektur);
        });
        resizeCanvas(canvasPetani);
        resizeCanvas(canvasInspektur);

        // Update nama petani di bawah TTD saat diketik
        document.getElementById('petani_hadir').addEventListener('keyup', function(e) {
            document.getElementById('display-petani-hadir').textContent = e.target.value;
        });


        // --- B. Logika Submit Offline ---
        const form = document.getElementById('harvest-offline-form');
        const btnSimpan = document.getElementById('btn-simpan-pernyataan');

        form.addEventListener('submit', async function(e) {
            e.preventDefault(); // 1. CEGAT pengiriman form

            // 2. Validasi wajib (Sekarang ada 2 TTD)
            if (signaturePadPetani.isEmpty()) {
                alert("Mohon lengkapi Tanda Tangan Petani terlebih dahulu.");
                return false;
            }
            if (signaturePadInspektur.isEmpty()) {
                alert("Mohon lengkapi Tanda Tangan Inspektur terlebih dahulu.");
                return false;
            }

            // 3. Ubah tampilan tombol
            const originalText = btnSimpan.innerHTML;
            btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            btnSimpan.disabled = true;

            try {
                // 4. Kumpulkan semua data dari form
                const formData = new FormData(form);
                let offlineData = {};
                let qAnswers = {};

                for (let [key, value] of formData.entries()) {
                    if (key.startsWith('q[')) {
                        let index = key.match(/\d+/)[0];
                        qAnswers[index] = value;
                    } else {
                        offlineData[key] = value;
                    }
                }
                offlineData.q = qAnswers;

                // 5. Tambahkan data Tanda Tangan (Sekarang ada 2)
                offlineData.farmer_signature_path = signaturePadPetani.toDataURL('image/png');
                offlineData.inspector_signature_path = signaturePadInspektur.toDataURL('image/png'); // BARU

                // 6. Tambahkan info tambahan
                offlineData.status = 'pending_sync';

                // 7. PANGGIL FUNGSI DARI db_harvest.js
                await saveHarvestOffline(offlineData);

                // 8. Sukses!
                alert("✅ Data BERHASIL DISIMPAN di perangkat ini!\n\nData akan otomatis dikirim ke server saat Anda mendapatkan sinyal internet.");
                window.location.href = "{{ route('harvest.ponds.index') }}";

            } catch (error) {
                // 9. Error handling
                console.error("Gagal menyimpan offline:", error);
                alert("❌ GAGAL menyimpan data. Memori perangkat mungkin penuh. Silakan coba lagi.");
                btnSimpan.innerHTML = originalText;
                btnSimpan.disabled = false;
            }
        });
    });
</script>
@endsection
