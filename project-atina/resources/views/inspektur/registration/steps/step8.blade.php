@extends('inspektur.registration.index')

@section('registration-content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title text-center">Gambar Tambak & Memo Laporan</h3>

        {{-- PASTIKAN ID FORM SUDAH BENAR dan hapus action/method bawaan --}}
        <form id="form-step8" novalidate>
            @csrf

            {{-- Signature Pad / Canvas --}}
            <div class="mb-3">
                <div style="border:1px solid #000; padding:10px; background-color:#f9f9f9; border-radius:6px;">
                    <strong>Gambar Tambak</strong><br>
                    <span>Sertakan penunjuk arah: posisi gubuk, lahan & tukuan: jumlah pohon di tiap galengan <br>
                    Luas (ha) tiap kedok (GPS)</span>

                    {{-- Canvas untuk menggambar --}}
                    <canvas id="signature-pad" class="mt-2" style="border:1px solid #ccc; width:100%; height:400px; touch-action: none;"></canvas><br>

                    {{-- Tombol-tombol untuk canvas --}}
                    <button type="button" id="clear" class="btn btn-warning btn-sm mt-2">Hapus Gambar</button>
                    <button type="button" id="undo" class="btn btn-secondary btn-sm mt-2">↩️ Undo</button>

                    {{-- Input tersembunyi untuk menyimpan data gambar (base64) --}}
                    <input type="hidden" name="gambar_tambak" id="gambar_tambak">
                    <small class="text-muted d-block mt-1">Silakan gambar/sketsa di atas</small>
                </div>
            </div>

            {{-- Memo Laporan --}}
            <div class="mb-3">
                <label for="memo" class="form-label fw-bold">Memo Laporan</label>
                <textarea name="memo" id="memo" class="form-control" rows="5" placeholder="Tulis catatan laporan di sini..."></textarea>
            </div>

            {{-- TOMBOL NAVIGASI BARU --}}
            <div class="d-flex justify-content-between mt-5">
                <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali ke Step 7</button>
                <div>
                    <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                    <button type="button" class="btn btn-success me-2" id="btnPreview">
                        <i class="bi bi-printer"></i> Cetak / Preview PDF
                    </button>
                    <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 9 <i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </form>

    </div>
</div>

{{-- ### SCRIPT SECTION ### --}}
{{-- Library yang dibutuhkan --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/idb.js') }}"></script>

<script>
document.addEventListener("DOMContentLoaded", async function () {
    // 1. Inisialisasi Form & Signature Pad
    const formStep8 = document.getElementById('form-step8');
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)'
    });

    // Fungsi untuk resize canvas agar responsif
    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.fromData(signaturePad.toData()); // re-draw
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    // 2. Pengambilan REG dari URL (sama seperti step sebelumnya)
    const urlParams = new URLSearchParams(window.location.search);
    const currentReg = urlParams.get('reg');

    if (!currentReg) {
        Swal.fire('Error!', 'Nomor Pendaftaran (REG) tidak ditemukan.', 'error')
             .then(() => window.location.href = `{{ route('registration.step1.create') }}`);
        return;
    }

    const storeName = "step8"; // Nama object store untuk step ini

    // 3. Inisialisasi IndexedDB
    await idb.initDraft();

    // 4. Memuat Ulang Data (Restore Draft)
    // Buat objek untuk menampung signature pad
    const signaturePads = {
        // key 'gambar_tambak' HARUS SAMA dengan `name` pada input hidden
        gambar_tambak: { pad: signaturePad }
    };
    // Panggil restoreDraftToForm dengan menyertakan objek signaturePads
    await idb.restoreDraftToForm(formStep8, currentReg, [storeName], signaturePads);

    // 5. Setup Auto-Save
    // Setup untuk input biasa (seperti textarea memo)
    idb.setupAutoSave(formStep8, () => currentReg, storeName);

    // Setup KHUSUS untuk signature pad
    const clearButton = document.getElementById('clear');
    idb.setupSignaturePad(signaturePad, clearButton, () => currentReg, 'gambar_tambak', storeName);

    // Tambahkan event listener untuk tombol undo
    document.getElementById('undo').addEventListener('click', function () {
        let data = signaturePad.toData();
        if (data && data.length > 0) {
            data.pop();
            signaturePad.fromData(data);

            // Simpan state setelah undo
            const dataURL = signaturePad.isEmpty() ? "" : signaturePad.toDataURL();
            idb.saveDraft(currentReg, 'gambar_tambak', dataURL, storeName);
        }
    });

    // 6. Setup Tombol Navigasi dan Reset
    document.getElementById("btnBack").addEventListener("click", () => {
        window.location.href = `{{ route('registration.step7.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });

    document.getElementById("btnNext").addEventListener("click", () => {
        // Ganti step8 menjadi step9
        window.location.href = `{{ route('registration.step9.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });

    document.getElementById("btnReset").addEventListener("click", (e) => {
        e.preventDefault();
        Swal.fire({
            title: 'Reset Form?',
            text: "Draft untuk halaman ini akan dihapus.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal',
        }).then(async (result) => {
            if (result.isConfirmed) {
                await idb.clearDraft(currentReg, storeName);
                formStep8.reset();
                signaturePad.clear(); // Jangan lupa clear canvas juga
            }
        });
    });
});

// untuk button Cetak
document.getElementById("btnPreview").addEventListener("click", async () => {
    // Jika kamu pakai IndexedDB untuk simpan draft
    if (typeof saveData === "function") {
        await saveData();
    }

    // Ambil semua data dari form
    const form = document.querySelector("form");
    const formData = new FormData(form);
    const query = new URLSearchParams(formData).toString();

    // Buka tab baru untuk preview PDF Step 8
    window.open(`{{ route('registration.step8.preview') }}?${query}`, '_blank');
});
</script>
@endsection
