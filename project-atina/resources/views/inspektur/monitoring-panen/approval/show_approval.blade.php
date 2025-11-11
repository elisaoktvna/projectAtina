@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    <a href="{{ route('harvest.approval.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Approval
    </a>

    {{-- Kita bungkus semua dalam form --}}
    <form id="approval-form" action="{{ route('harvest.approve', $harvest->id) }}" method="POST">
        @csrf

        {{-- Hidden input untuk menampung TTD Manajer --}}
        <input type="hidden" name="manager_signature_path" id="manager_signature_path">

        <div class="card shadow-sm border-0">
            <div class="card-header text-white fw-bold d-flex justify-content-between align-items-center" style="background:#007BFF;">
                <span><i class="bi bi-check-circle me-2"></i> Review dan Approval Pernyataan Panen (Langkah 11)</span>
                <span class="badge bg-dark">{{ $harvest->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="card-body">

                {{-- ... (INFO TAMBAK - Biarkan sama) ... --}}
                <div class="row g-3 mb-4 bg-light p-3 rounded border">
                    <div class="col-md-4">
                        <label class="fw-bold text-muted">Tambak</label>
                        <p class="fs-5 mb-0">{{ $harvest->pond->name_of_farm }} ({{ $harvest->pond->code }})</p>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold text-muted">Petani</label>
                        <p class="fs-5 mb-0">{{ $harvest->pond->farmer->name_of_farmer ?? '-' }}</p>
                    </div>
                     <div class="col-md-4">
                        <label class="fw-bold text-muted">Nomor Panen (Dari Form)</label>
                        <p class="fs-5 mb-0 fw-bold text-primary">{{ $harvest->statement_answers['nomor_panen'] ?? '-' }}</p>
                    </div>
                </div>

                {{-- ... (TABEL 24 JAWABAN - Biarkan sama) ... --}}
                <h5 class="fw-bold mb-3">Detail Pernyataan Petani</h5>
                <div class="table-responsive mb-4">
                    {{-- ... (Isi tabel pertanyaan biarkan sama) ... --}}
                     <table class="table table-bordered table-sm table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th rowspan="2" style="width: 5%;">No</th>
                                <th rowspan="2">Nama Bahan Penunjang</th>
                                <th colspan="3">Jawaban Petani</th>
                            </tr>
                            <tr>
                                <th style="width: 15%;"><small>Di Tanah</small></th>
                                <th style="width: 15%;"><small>Saat Budidaya</small></th>
                                <th style="width: 15%;"><small>TIDAK Dipakai</small></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $pertanyaan = [
                                    'Saponen', 'Tembakau', 'Tuba', 'Pestisida Kimia', 'Sianida',
                                    'Pupuk Kandang', 'Bokashi', 'Pupuk Organik Cair', 'Katul/Dedak',
                                    'Pupuk Organik Pabrikan', 'Kapur Pertanian (CaCO3)', 'Kapur Tohor (Ca(OH)2)',
                                    'Dolomit', 'Zeolit', 'SP-36 / TSP', 'Phonska (NPK)', 'Urea', 'KCL',
                                    'Kotoran Manusia', 'Pakan Alami', 'Probiotik', 'Plankton Katalis',
                                    'Pakan Pabrik (Pelet)', 'Antibiotik'
                                ];
                                $jawaban = $harvest->statement_answers['jawaban_kuesioner'] ?? [];
                            @endphp

                            @foreach($pertanyaan as $index => $soal)
                                @php $jawab = $jawaban[$index + 1] ?? null; @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $soal }}</td>
                                    <td class="text-center">
                                        @if($jawab == 'tanah') <i class="bi bi-check-circle-fill text-success fs-5"></i> @endif
                                    </td>
                                    <td class="text-center">
                                        @if($jawab == 'budidaya') <i class="bi bi-check-circle-fill text-success fs-5"></i> @endif
                                    </td>
                                    <td class="text-center bg-light">
                                        @if($jawab == 'tidak') <i class="bi bi-check-circle-fill text-secondary fs-5"></i> @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- TANDA TANGAN (DIUBAH) --}}
                <h5 class="fw-bold mb-3">Tanda Tangan (Review)</h5>
                <div class="row mb-4 justify-content-center text-center">

                    {{-- TTD PETANI (Review) --}}
                    <div class="col-md-4">
                        <label class="fw-bold text-muted mb-2">Tanda Tangan Petani</label>
                        <div class="border p-3 bg-white rounded" style="min-height: 150px;">
                            <img src="{{ $harvest->farmer_signature_path }}" alt="TTD Petani" style="max-height: 120px;">
                        </div>
                        <p class="fw-bold mt-2">{{ $harvest->farmer_name_signature }}</p>
                    </div>

                    {{-- TTD INSPEKTUR (Review) --}}
                    <div class="col-md-4">
                        <label class="fw-bold text-muted mb-2">Tanda Tangan Inspektur</label>
                        <div class="border p-3 bg-white rounded" style="min-height: 150px;">
                            <img src="{{ $harvest->inspector_signature_path }}" alt="TTD Inspektur" style="max-height: 120px;">
                        </div>
                        <p class="fw-bold mt-2">{{ $harvest->inspector_name_signature }}</p>
                    </div>
                </div>

                <hr>

                {{-- TANDA TANGAN MANAJER (BARU) --}}
                <div class="row mb-4 justify-content-center">
                    <div class="col-md-5 text-center">
                        <label class="fw-bold text-dark mb-2 required">Tanda Tangan Manajer (Approval) <span class="text-danger">*</span></label>
                        <div class="border border-primary border-2 p-2 bg-light rounded">
                            <canvas id="signature-pad-manager" class="w-100 h-100" style="height: 200px; touch-action: none;"></canvas>
                        </div>
                         <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted fst-italic">*TTD Anda di kotak ini</small>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="clear-signature-manager">
                                <i class="bi bi-eraser me-1"></i> Hapus
                            </button>
                        </div>
                        <p class="fw-bold mt-2">{{ auth()->user()->nama ?? 'Manajer ATINA' }}</p>
                    </div>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="card-footer bg-white d-flex justify-content-end pt-3">
                <button type="submit" class="btn btn-success btn-lg px-5 fw-bold" id="btn-approve">
                    <i class="bi bi-check-lg me-2"></i> SETUJUI (APPROVE)
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
{{-- Load Library Signature Pad --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // --- Setup TTD Manajer ---
        const canvasManager = document.getElementById('signature-pad-manager');
        const signaturePadManager = new SignaturePad(canvasManager, {
            backgroundColor: 'rgba(255, 255, 255, 0)', penColor: 'rgb(0, 0, 0)'
        });
        document.getElementById('clear-signature-manager').addEventListener('click', () => signaturePadManager.clear());

        function resizeCanvas(canvas) {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
        }
        window.addEventListener("resize", () => resizeCanvas(canvasManager));
        resizeCanvas(canvasManager);


        // --- Logika Submit Form Approval ---
        const form = document.getElementById('approval-form');
        const btnApprove = document.getElementById('btn-approve');
        const hiddenInput = document.getElementById('manager_signature_path');

        form.addEventListener('submit', function(e) {
            // 1. Validasi TTD Manajer
            if (signaturePadManager.isEmpty()) {
                e.preventDefault(); // Hentikan submit
                alert("Tanda Tangan Manajer wajib diisi untuk melakukan approval.");
                return false;
            }

            // 2. TTD ada, ubah jadi Base64 dan masukkan ke hidden input
            hiddenInput.value = signaturePadManager.toDataURL('image/png');

            // 3. Ubah tombol jadi loading
            btnApprove.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            btnApprove.disabled = true;

            // 4. Lanjutkan submit form...
            return true;
        });
    });
</script>
@endpush
