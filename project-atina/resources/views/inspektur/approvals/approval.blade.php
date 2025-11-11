@extends('layout.inspektur.app')

@section('content')
    <div class="container mt-4" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0"><i class="bi bi-check2-circle me-2"></i>Formulir Persetujuan Pendaftaran</h3>
            </div>
            <div class="card-body p-4">

                {{-- (Bagian alert session success/error kamu) --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger"><strong>Gagal!</strong> {{ session('error') }}</div>
                @endif

                <div class="alert alert-light border">
                    <p class="mb-1"><strong>No. Registrasi:</strong> {{ $registration->reg }}</p>
                    <p class="mb-0"><strong>Nama Tambak:</strong> {{ $registration->draft_data['nama_tambak'] ?? 'N/A' }}</p>
                </div>

                <p class="mt-3">Anda akan menyetujui pendaftaran ini. Silakan lengkapi data di bawah ini untuk finalisasi.</p>
                <hr>

                <form action="{{ route('approval.approve', $registration->id) }}" method="POST">
                    @csrf

                    {{-- KODE TAMBAK FINAL --}}
                    <div class="mb-3">
                        <label for="code" class="form-label"><strong>Kode Tambak Final (Otomatis)</strong></label>
                        <input type="text" class="form-control form-control-lg"
                            id="code" name="code" value="{{ $previewCode }}" disabled
                            style="text-transform: uppercase; background-color: #e9ecef;">
                        <div class="form-text">Kode ini di-generate otomatis oleh sistem berdasarkan Kecamatan.</div>
                        @error('code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- INISIAL INTERNAL --}}
                    <div class="mb-3">
                        <label for="registered_by_initials" class="form-label"><strong>Inisial Internal Pendaftar</strong></label>
                        <input type="text" class="form-control @error('registered_by_initials') is-invalid @enderror"
                            id="registered_by_initials" name="registered_by_initials"
                            value="{{ old('registered_by_initials') }}" style="text-transform: uppercase;"
                            placeholder="Contoh: Eco, dll">
                        <div class="form-text">Inisial petugas internal yang pertama kali mendaftarkan.</div>
                        @error('registered_by_initials')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- STATUS TAMBAK --}}
                    <div class="mb-3">
                        <label for="farm_status" class="form-label"><strong>Status Tambak</strong></label>
                        <select name="farm_status" id="farm_status" class="form-select @error('farm_status') is-invalid @enderror">
                            <option value="active" @if(old('farm_status', 'active') == 'active') selected @endif>Aktif</option>
                            <option value="inactive" @if(old('farm_status') == 'inactive') selected @endif>Tidak Aktif</option>
                            <option value="other" @if(old('farm_status') == 'other') selected @endif>Lainnya</option>
                        </select>
                        @error('farm_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- ========================================================= --}}
                    {{-- ============ [TAMBAHAN BARU] TTD APPROVER ============= --}}
                    {{-- ========================================================= --}}
                    <div class="mb-3">
                        <label for="signature-canvas" class="form-label"><strong>Tanda Tangan Approver (PT. ATINA)</strong></label>
                        <div class="w-100 border rounded" style="background-color: #f8f9fa;">
                            <canvas id="signature-canvas" class="signature-canvas"
                                style="width:100%; height:150px;"></canvas>
                        </div>
                        <button type="button" id="clear-signature" class="btn btn-outline-warning btn-sm mt-2">
                            <i class="bi bi-eraser me-1"></i> Hapus Tanda Tangan
                        </button>

                        {{-- Input tersembunyi untuk menyimpan data Base64 --}}
                        <input type="hidden" name="ttd_approver" id="ttd_approver_input">

                        @error('ttd_approver')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- ========================================================= --}}
                    {{-- ================== AKHIR TAMBAHAN BARU ================== --}}
                    {{-- ========================================================= --}}


                    <div class="mt-4 d-flex justify-content-end">
                        <a href="{{ route('approval.detail', $registration->id) }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi & Buat Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- ========================================================= --}}
{{-- ============ [TAMBAHAN BARU] SCRIPT TTD ================= --}}
{{-- ========================================================= --}}
@push('scripts')
{{-- Library Tanda Tangan --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('signature-canvas');
        const hiddenInput = document.getElementById('ttd_approver_input');
        const clearBtn = document.getElementById('clear-signature');

        // Inisialisasi SignaturePad
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(248, 249, 250)', // Warna background canvas
            penColor: 'black'
        });

        // Fungsi untuk resize canvas (penting untuk responsif)
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear(); // Hapus TTD saat resize
            hiddenInput.value = ''; // Kosongkan input
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas(); // Panggil saat halaman pertama kali dimuat

        // Simpan data TTD ke input tersembunyi setiap selesai menulis
        signaturePad.addEventListener('endStroke', () => {
            if (!signaturePad.isEmpty()) {
                hiddenInput.value = signaturePad.toDataURL('image/png');
            }
        });

        // Aksi tombol Hapus
        clearBtn.addEventListener('click', () => {
            signaturePad.clear();
            hiddenInput.value = '';
        });
    });
</script>
@endpush
