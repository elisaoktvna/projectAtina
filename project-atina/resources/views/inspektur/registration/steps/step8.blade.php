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
                        <strong>Gambar Tambak (Sketsa Canvas)</strong><br>
                        <span>Sertakan penunjuk arah: posisi gubuk, lahan & tukuan: jumlah pohon di tiap galengan <br>
                            Luas (ha) tiap kedok (GPS)</span>

                        {{-- Canvas untuk menggambar --}}
                        <canvas id="signature-pad" class="mt-2"
                            style="border:1px solid #ccc; width:100%; height:400px; touch-action: none;"></canvas><br>

                        {{-- Tombol-tombol untuk canvas --}}
                        <button type="button" id="clear" class="btn btn-warning btn-sm mt-2">Hapus Gambar</button>
                        <button type="button" id="undo" class="btn btn-secondary btn-sm mt-2">↩ Undo</button>

                        {{-- Input tersembunyi untuk menyimpan data gambar (base64) --}}
                        <input type="hidden" name="gambar_tambak" id="gambar_tambak">
                        <small class="text-muted d-block mt-1">Silakan Gambar di Atas</small>

                        {{-- --- TAMBAHAN setelah revisi --- --}}
                        <div class="text-center my-2 fw-bold">Atau Upload Gambar</div>

                        <div class="mb-2">
                            <label for="gambar_tambak_upload" class="form-label">Upload File Gambar Tambak:</label>
                            <input type="file" class="form-control form-control-sm" id="gambar_tambak_upload"
                                accept="image/*">
                            <input type="hidden" name="gambar_tambak_upload_base64" id="gambar_tambak_upload_base64">
                            {{-- Input untuk file upload --}}
                        </div>
                        <div id="upload_preview_wrapper" style="display: none; position: relative; max-width: 400px;">
                            <img id="upload_preview" src="" alt="Preview Upload" class="img-thumbnail"
                                style="width: 100%;">
                            <button type="button" id="clear_upload" class="btn btn-danger btn-sm"
                                style="position: absolute; top: 5px; right: 5px;">&times;</button>
                        </div>
                        {{-- --- akhir BLOK TAMBAHAN --- --}}
                    </div>
                </div>

                {{-- Memo Laporan --}}
                <div class="mb-3">
                    <label for="memo" class="form-label fw-bold">Memo Laporan</label>
                    <textarea name="memo" id="memo" class="form-control" rows="5"
                        placeholder="Tulis catatan laporan di sini..."></textarea>
                </div>

                {{-- TOMBOL NAVIGASI BARU --}}
                <div class="d-flex justify-content-between mt-5">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali
                        ke Step 7</button>
                    <div>
                        <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                        <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 9 <i
                                class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    {{-- ### SCRIPT SECTION ### --}}
    {{-- Library yang dibutuhkan --}}
    {{-- ### SCRIPT SECTION ### --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/idb.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            // 1. Inisialisasi Form & Variabel
            const formStep8 = document.getElementById('form-step8');
            const storeName = "step8";

            // Variabel Canvas
            const canvas = document.getElementById('signature-pad');
            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgb(255, 255, 255)'
            });
            const clearCanvasBtn = document.getElementById('clear');
            const undoBtn = document.getElementById('undo');
            const canvasHiddenInput = document.getElementById('gambar_tambak');

            // Variabel Upload File
            const fileInput = document.getElementById('gambar_tambak_upload');
            const filePreviewWrapper = document.getElementById('upload_preview_wrapper');
            const filePreview = document.getElementById('upload_preview');
            const clearUploadBtn = document.getElementById('clear_upload');
            const uploadHiddenInput = document.getElementById('gambar_tambak_upload_base64');

            // Resize Canvas
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.fromData(signaturePad.toData());
            }
            window.addEventListener("resize", resizeCanvas);
            resizeCanvas();

            // 2. Pengambilan REG
            const urlParams = new URLSearchParams(window.location.search);
            const currentReg = urlParams.get('reg');
            if (!currentReg) {
                Swal.fire('Error!', 'Nomor Pendaftaran (REG) tidak ditemukan.', 'error')
                    .then(() => window.location.href = `{{ route('registration.step1.create') }}`);
                return;
            }

            // 3. Inisialisasi IDB
            await idb.initDraft();

            // 4. Memuat Ulang Data (Restore Draft)
            const signaturePads = {
                gambar_tambak: {
                    pad: signaturePad
                }
            };
            await idb.restoreDraftToForm(formStep8, currentReg, [storeName], signaturePads);

            // Muat data upload (manual)
            const draft = await idb.getDraft(currentReg, storeName);
            const uploadedBase64 = draft.gambar_tambak_upload_base64;
            if (uploadedBase64) {
                filePreview.src = uploadedBase64;
                filePreviewWrapper.style.display = 'block';
                uploadHiddenInput.value = uploadedBase64;
            }

            // 5. Setup Auto-Save
            // Auto-save untuk memo
            idb.setupAutoSave(formStep8, () => currentReg, storeName);

            // --- LOGIKA "BOTH/EITHER/NEITHER" UNTUK CANVAS DAN UPLOAD ---

            // A. Saat menggambar di canvas
            const saveCanvas = () => {
                const dataURL = signaturePad.isEmpty() ? "" : signaturePad.toDataURL();
                idb.saveDraft(currentReg, 'gambar_tambak', dataURL, storeName);
                canvasHiddenInput.value = dataURL;

                // **TIDAK ADA PENGOSONGAN UPLOAD**
            };
            signaturePad.addEventListener("endStroke", saveCanvas);

            clearCanvasBtn.addEventListener("click", () => {
                signaturePad.clear();
                saveCanvas(); // Simpan string kosong
            });

            // Tombol Undo
            undoBtn.addEventListener('click', () => {
                let data = signaturePad.toData();
                if (data && data.length > 0) {
                    data.pop();
                    signaturePad.fromData(data);
                    saveCanvas(); // Simpan state setelah undo
                }
            });

            // B. Saat meng-upload file
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (!file) {
                    // Jika user membatalkan pilihan file, kita anggap sama dengan clear
                    clearUploadBtn.click();
                    return;
                }
                const reader = new FileReader();
                reader.onload = (re) => {
                    const base64 = re.target.result;
                    filePreview.src = base64;
                    filePreviewWrapper.style.display = 'block';
                    uploadHiddenInput.value = base64;

                    // Simpan ke IDB
                    idb.saveDraft(currentReg, 'gambar_tambak_upload_base64', base64, storeName);

                    // **TIDAK ADA PENGOSONGAN CANVAS**
                };
                reader.readAsDataURL(file);
            });

            // C. Tombol Hapus Upload
            clearUploadBtn.addEventListener('click', () => {
                fileInput.value = null;
                filePreview.src = '';
                filePreviewWrapper.style.display = 'none';
                uploadHiddenInput.value = '';
                idb.saveDraft(currentReg, 'gambar_tambak_upload_base64', null, storeName);
            });

            // 6. Setup Tombol Navigasi dan Reset

            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href =
                    `{{ route('registration.step7.create') }}?reg=${encodeURIComponent(currentReg)}`;
            });

            // --- MODIFIKASI btnNext DIMULAI DI SINI ---
            document.getElementById("btnNext").addEventListener("click", async () => {

                // 1. Validasi: Pastikan memo terisi DAN **salah satu** gambar (canvas/upload) terisi
                const isCanvasEmpty = signaturePad.isEmpty();
                const isUploadEmpty = !uploadHiddenInput.value; // Cek hidden input

                // Validasi: memo tidak boleh kosong DAN (canvas tidak kosong ATAU upload tidak kosong)
                const isFormValid = formStep8.checkValidity();
                const isImageProvided = !isCanvasEmpty || !isUploadEmpty;

                if (!isFormValid || !isImageProvided) {
                    // Tambahkan validasi pada textarea memo
                    const memoTextarea = document.getElementById('memo');
                    if (!memoTextarea.value.trim()) {
                        memoTextarea.setCustomValidity("Memo Laporan tidak boleh kosong.");
                    } else {
                        memoTextarea.setCustomValidity("");
                    }
                    
                    formStep8.reportValidity();
                    
                    if (!isImageProvided) {
                         Swal.fire('Perhatian',
                            'Harap lengkapi memo laporan dan **salah satu** gambar tambak (di canvas ATAU upload file gambar).',
                            'warning');
                    } else if (!isFormValid) {
                         Swal.fire('Perhatian',
                            'Harap lengkapi semua isian yang dibutuhkan.',
                            'warning');
                    }
                    
                    return;
                }
                // Pastikan custom validity direset
                document.getElementById('memo').setCustomValidity("");

                // 2. Konfirmasi
                const confirm = await Swal.fire({
                    title: "Lanjut ke Step 9?",
                    text: "Pastikan gambar tambak dan memo sudah benar.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Lanjut",
                    cancelButtonText: "Batal",
                });

                if (confirm.isConfirmed) {
                    // 3. Simpan penanda selesai
                    // Perlu dipastikan saveCanvas dan saveDraft memo terakhir sudah terpanggil
                    // Kita panggil saveCanvas dan saveDraft memo (jika perlu) secara eksplisit di sini
                    saveCanvas(); // Memastikan canvas terakhir tersimpan
                    await idb.saveDraft(currentReg, 'memo', document.getElementById('memo').value, storeName);
                    
                    await idb.saveDraft(currentReg, 'step8_completed', true, storeName);
                    // --- 👆 BATAS PENERAPAN 👆 ---

                    // 4. Redirect
                    window.location.href =
                        `{{ route('registration.step9.create') }}?reg=${encodeURIComponent(currentReg)}`;
                }
            });
            // --- MODIFIKASI btnNext SELESAI ---

            document.getElementById("btnReset").addEventListener("click", (e) => {
                e.preventDefault();
                Swal.fire({
                    title: 'Reset Form?',
                    text: "Draft untuk halaman ini akan dihapus.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Reset',
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        // Hapus semua data dari IDB untuk step ini
                        await idb.saveDraft(currentReg, 'gambar_tambak', '', storeName);
                        await idb.saveDraft(currentReg, 'gambar_tambak_upload_base64', null,
                            storeName);
                        await idb.saveDraft(currentReg, 'memo', '', storeName);

                        // Reset Tampilan
                        formStep8.reset();
                        signaturePad.clear();
                        fileInput.value = null;
                        filePreview.src = '';
                        filePreviewWrapper.style.display = 'none';
                        // Tambahkan baris untuk mereset input hidden upload (sudah dilakukan di atas)
                        // Tambahkan baris untuk mereset input hidden canvas (sudah dilakukan di atas)
                        Swal.fire('Reset Berhasil', 'Data draft telah dihapus.', 'success');
                    }
                });
            });
        });
    </script>
@endsection