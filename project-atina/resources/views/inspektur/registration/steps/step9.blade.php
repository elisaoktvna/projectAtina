@extends('inspektur.registration.index')

@section('registration-content')
    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">Data Final & Peta Tambak</h3>

            <form id="form-step9" novalidate>
                @csrf

                {{-- Bagian Atas: Info Umum --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="nama_tambak" class="form-label">Nama Tambak</label>
                        <input type="text" class="form-control" id="nama_tambak" name="nama_tambak" readonly
                            style="background-color: #e9ecef;">
                    </div>
                    <div class="col-md-6">
                        <label for="reg_kode" class="form-label">Reg / Kode</label>
                        <input type="text" class="form-control" id="reg_kode" name="reg_kode" readonly
                            style="background-color: #e9ecef;">
                    </div>
                    <div class="col-md-6">
                        <label for="koordinat_lokasi" class="form-label">Koordinat Lokasi</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="koordinat_lokasi" name="koordinat_lokasi"
                                placeholder="Contoh: -7.2575, 112.7521">
                            <button class="btn btn-outline-secondary" type="button" id="btnGetCoords">
                                <i class="bi bi-geo-alt-fill"></i> Ambil GPS
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="alamat_lokasi" class="form-label">Alamat</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pin-map"></i></span>
                            <input type="text" class="form-control" id="alamat_lokasi" name="alamat_lokasi"
                                placeholder="Alamat bisa diketik manual jika offline dan bisa dikosongkan akan terisi otomatis jika online">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="total_luas" class="form-label">Total Luas (m²)</label>
                        <input type="number" class="form-control" id="total_luas" step="any" name="total_luas">
                    </div>
                    <div class="col-md-4">
                        <label for="update_date" class="form-label">Update</label>
                        <input type="date" class="form-control" id="update_date" name="update_date">
                    </div>
                    <div class="col-md-4">
                        <label for="luas_efektif" class="form-label">Luas Efektif (m²)</label>
                        <input type="number" class="form-control" id="luas_efektif" step="any" name="luas_efektif">
                    </div>
                </div>

                {{-- Bagian Tengah: Gambar Peta Tambak --}}
                <div class="mb-4">
                    <div
                        style="border:1px solid #000; padding:10px; background-color:#f9f9f9; border-radius:6px; position: relative;">
                        <strong>Gambar Tambak</strong><br>
                        <small>Sertakan posisi gubuk, pintu air, nomor petakan, nama tetangga, lingkungan sekitar, dan arah
                            mata angin.</small>
                        <div style="position: absolute; top: 20px; right: 20px; opacity: 0.5; pointer-events: none;">
                            <img src="{{ asset('images/compass-rose.png') }}" alt="Compass Rose" width="80">
                        </div>
                        <canvas id="map-canvas" class="mt-2"
                            style="border:1px solid #ccc; width:100%; height:450px; touch-action: none;"></canvas><br>
                        <button type="button" id="clear" class="btn btn-warning btn-sm mt-2">Hapus Gambar</button>
                        <button type="button" id="undo" class="btn btn-secondary btn-sm mt-2">↩️ Undo</button>
                        <input type="hidden" name="gambar_peta_tambak">

                        {{-- kode revisi tambahan --}}
                        <div class="text-center my-2 fw-bold">ATAU</div>

                        <div class="mb-2">
                            <label for="peta_tambak_upload" class="form-label">Upload File Gambar Peta:</label>
                            <input type="file" class="form-control form-control-sm" id="peta_tambak_upload"
                                accept="image/*">
                            <input type="hidden" name="peta_tambak_upload_base64" id="peta_tambak_upload_base64">
                        </div>
                        <div id="peta_upload_preview_wrapper" style="display: none; position: relative; max-width: 400px;">
                            <img id="peta_upload_preview" src="" alt="Preview Upload Peta" class="img-thumbnail"
                                style="width: 100%;">
                            <button type="button" id="clear_peta_upload" class="btn btn-danger btn-sm"
                                style="position: absolute; top: 5px; right: 5px;">&times;</button>
                        </div>
                        {{-- akhir kode --}}
                    </div>
                </div>

                {{-- Keterangan / Legend (sebagai panduan) --}}
                <div class="mb-4">
                    <h6>Keterangan (Panduan Menggambar)</h6>
                    <table class="table table-bordered table-sm" style="font-size: 0.9em;">
                        <tbody>
                            <tr>
                                <td><span class="border border-dark rounded-circle px-2 me-1">X</span> No. Petakan</td>
                                <td>🏠 Gubuk</td>
                                <td>⛩️ Pintu air utama</td>
                                <td>|| Pintu air sekunder</td>
                            </tr>
                            <tr>
                                <td>🏡 Gubuk kecil / Canguk</td>
                                <td>〰️ Sungai</td>
                                <td>- - Anak sungai</td>
                                <td>↕️ Jarak Sepadan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Bagian Bawah: Luas per Petak --}}
                <h6>Luas per Petak</h6>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Petak 1 (m²)</label><input type="number"
                            class="form-control" name="luas_petak_1"></div>
                    <div class="col-md-4"><label class="form-label">Tandon (m²)</label><input type="number"
                            class="form-control" name="luas_tandon"></div>
                    <div class="col-md-4"><label class="form-label">Petak 2 (m²)</label><input type="number"
                            class="form-control" name="luas_petak_2"></div>
                    <div class="col-md-4"><label class="form-label">Petak Pembagi (m²)</label><input type="number"
                            class="form-control" name="luas_petak_pembagi"></div>
                    <div class="col-md-4"><label class="form-label">Petak 3 (m²)</label><input type="number"
                            class="form-control" name="luas_petak_3"></div>
                    <div class="col-md-4"><label class="form-label">Jarak Sepadan (m)</label><input type="number"
                            class="form-control" name="jarak_sepadan"></div>
                </div>

                {{-- TOMBOL NAVIGASI FINAL --}}
                <div class="d-flex justify-content-between mt-5">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i>
                        Kembali ke Step 8</button>
                    <div>
                        <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                        <button type="button" class="btn btn-success" id="btnFinalSubmit"><i
                                class="bi bi-check-circle-fill"></i> Simpan & Selesaikan</button>
                        <button type="submit" 
                            formaction="{{ route('registration.previewPdf') }}" 
                            formtarget="_blank"
                            class="btn btn-info">
                        Preview PDF
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ### SCRIPT SECTION ### --}}

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/idb.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/idb.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", async function() {
        // --- 1. DEFINISI VARIABEL UTAMA ---
        const formStep9 = document.getElementById('form-step9');
        const storeName = "step9"; // <-- Deklarasi PERTAMA (Benar)

        // Variabel Canvas Peta
        const canvas = document.getElementById('map-canvas');
        const mapPad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)'
        });
        const clearCanvasBtn = document.getElementById('clear');
        const undoBtn = document.getElementById('undo');
        const canvasHiddenInput = document.getElementsByName('gambar_peta_tambak')[0];

        // Variabel Upload File Peta
        const fileInput = document.getElementById('peta_tambak_upload');
        const filePreviewWrapper = document.getElementById('peta_upload_preview_wrapper');
        const filePreview = document.getElementById('peta_upload_preview');
        const clearUploadBtn = document.getElementById('clear_peta_upload');
        const uploadHiddenInput = document.getElementById('peta_tambak_upload_base64');

        // --- 2. FUNGSI-FUNGSI BANTU ---
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            mapPad.fromData(mapPad.toData());
        }

        // --- 3. INISIALISASI HALAMAN ---
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        const urlParams = new URLSearchParams(window.location.search);
        const currentReg = urlParams.get('reg');

        if (!currentReg) {
            Swal.fire('Error!', 'Nomor Pendaftaran (REG) tidak ditemukan.', 'error')
                .then(() => window.location.href = `{{ route('registration.step1.create') }}`);
            return;
        }

        // const storeName = "step9"; // <-- DIPERBAIKI: Dihapus karena sudah dideklarasi di atas
        await idb.initDraft();

        // --- 4. MEMUAT & MENGISI DATA DRAF ---

        // LANGKAH A: Muat dulu semua data yang tersimpan spesifik untuk draf Step 9.
        const signaturePads = {
            gambar_peta_tambak: {
                pad: mapPad
            }
        };
        await idb.restoreDraftToForm(formStep9, currentReg, [storeName], signaturePads);

        // LANGKAH B (Baru): Muat data upload file (manual)
        const draft = await idb.getDraft(currentReg, storeName);
        const uploadedBase64 = draft.peta_tambak_upload_base64;
        if (uploadedBase64) {
            filePreview.src = uploadedBase64;
            filePreviewWrapper.style.display = 'block';
            uploadHiddenInput.value = uploadedBase64;
        }

        // LANGKAH B: Setelah data Step 9 dimuat, baru isi field yang kosong dengan data dari step lain.
        async function populateHeaderData() {
            // Isi field Reg/Kode dari variabel URL
            const regKodeInput = document.getElementById('reg_kode');
            if (regKodeInput) regKodeInput.value = currentReg;

            // Ambil data dari draf Step 1
            const step1Data = await idb.getDraft(currentReg, 'step1');
            const namaTambakInput = document.getElementById('nama_tambak');
            if (namaTambakInput && step1Data && step1Data.nama_tambak) {
                namaTambakInput.value = step1Data.nama_tambak;
            }

            const totalLuasInput = document.getElementById('total_luas');
            if (totalLuasInput.value === '' && step1Data && step1Data.luas) {
                totalLuasInput.value = step1Data.luas;

                totalLuasInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            // Ambil data dari draf Step 4
            const step4Data = await idb.getDraft(currentReg, 'step4');
            const luasEfektifInput = document.getElementById('luas_efektif');
            if (luasEfektifInput.value === '' && step4Data && step4Data.luas_efektif_ha) {
                luasEfektifInput.value = step4Data.luas_efektif_ha;

                luasEfektifInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }


        // --- 5. PENGATURAN EVENT LISTENER LAINNYA ---

        // Atur auto-save untuk semua perubahan di form ini
        idb.setupAutoSave(formStep9, () => currentReg, storeName);

        await populateHeaderData();

        // Atur auto-save untuk canvas
        // perubahan revisi
        const saveCanvas = () => {
            const dataURL = mapPad.isEmpty() ? "" : mapPad.toDataURL();
            idb.saveDraft(currentReg, 'gambar_peta_tambak', dataURL, storeName);
            if (canvasHiddenInput) canvasHiddenInput.value = dataURL;
            // Kosongkan file upload jika canvas diisi
            if (!mapPad.isEmpty()) {
                fileInput.value = null;
                filePreview.src = '';
                filePreviewWrapper.style.display = 'none';
                uploadHiddenInput.value = '';
                idb.saveDraft(currentReg, 'peta_tambak_upload_base64', null, storeName);
            }
        };
        mapPad.addEventListener("endStroke", saveCanvas);
        clearCanvasBtn.addEventListener("click", () => {
            mapPad.clear();
            saveCanvas();
        });

        // Tombol Undo Canvas
        undoBtn.addEventListener('click', () => {
            let data = mapPad.toData();
            if (data.length) {
                data.pop();
                mapPad.fromData(data);
                saveCanvas();
            }
        });

        // --- B. Saat meng-upload file ---
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (re) => {
                const base64 = re.target.result;
                filePreview.src = base64;
                filePreviewWrapper.style.display = 'block';
                uploadHiddenInput.value = base64;
                idb.saveDraft(currentReg, 'peta_tambak_upload_base64', base64, storeName);
                // Kosongkan canvas jika file di-upload
                mapPad.clear();
                if (canvasHiddenInput) canvasHiddenInput.value = '';
                idb.saveDraft(currentReg, 'gambar_peta_tambak', '', storeName);
            };
            reader.readAsDataURL(file);
        });

        // --- C. Tombol Hapus Upload ---
        clearUploadBtn.addEventListener('click', () => {
            fileInput.value = null;
            filePreview.src = '';
            filePreviewWrapper.style.display = 'none';
            uploadHiddenInput.value = '';
            idb.saveDraft(currentReg, 'peta_tambak_upload_base64', null, storeName);
        });
        // end perubahan revisi

        // --- 6. FUNGSI SINKRONISASI & PENGAMBILAN KOORDINAT ---

        async function syncAddressIfNeeded() {
            if (!currentReg) return;
            const data = await idb.getDraft(currentReg, storeName);

            if (data && data.koordinat_lokasi && !data.alamat_lokasi) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'info',
                    title: 'Menyinkronkan alamat...'
                });

                const [lat, lon] = data.koordinat_lokasi.split(',').map(s => s.trim());
                const apiUrl =
                    `/registration/reverse-geocode?lat=${lat}&lon=${lon}`;

                try {
                    const response = await fetch(apiUrl);
                    const apiData = await response.json();
                    const address = apiData.display_name || 'Alamat tidak ditemukan.';
                    document.getElementById('alamat_lokasi').value = address;
                    await idb.saveDraft(currentReg, 'alamat_lokasi', address, storeName);
                    Toast.fire({
                        icon: 'success',
                        title: 'Alamat berhasil disinkronkan!'
                    });
                } catch (error) {
                    console.error("Gagal sinkronisasi alamat:", error);
                    Toast.fire({
                        icon: 'error',
                        title: 'Gagal menyinkronkan alamat.'
                    });
                }
            }
        }
        syncAddressIfNeeded();
        window.addEventListener('online', syncAddressIfNeeded);

        document.getElementById('btnGetCoords').addEventListener('click', () => {
            if (!navigator.geolocation) {
                return Swal.fire('Error', 'Geolocation tidak didukung oleh browser ini.', 'error');
            }
            Swal.fire({
                title: 'Mengambil lokasi...',
                text: 'Mohon tunggu sebentar.',
                didOpen: () => Swal.showLoading(),
                allowOutsideClick: false
            });
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    const accuracy = position.coords.accuracy.toFixed(1);
                    const coordsString = `${lat.toFixed(6)}, ${lon.toFixed(6)}`;
                    document.getElementById('koordinat_lokasi').value = coordsString;
                    document.getElementById('koordinat_lokasi').dispatchEvent(new Event(
                        'input', {
                            bubbles: true
                        }));

                    const alamatInput = document.getElementById('alamat_lokasi');
                    if (navigator.onLine) {
                        Swal.update({
                            title: 'Mencari alamat...'
                        });
                        const apiUrl =
                            `/registration/reverse-geocode?lat=${lat}&lon=${lon}`;
                        fetch(apiUrl).then(response => response.json()).then(data => {
                            const address = data.display_name ||
                                'Alamat tidak ditemukan.';
                            alamatInput.value = address;
                            alamatInput.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));
                            Swal.close();
                            Swal.fire('Berhasil!',
                                `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br>Alamat: ${address}`,
                                'success');
                        }).catch(err => {
                            alamatInput.value = 'Gagal mengambil alamat.';
                            alamatInput.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));
                            Swal.close();
                            Swal.fire('Berhasil!',
                                `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br>(Gagal mengambil detail alamat)`,
                                'success');
                        });
                    } else {
                        alamatInput.value = '';
                        alamatInput.dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                        Swal.close();
                        Swal.fire('Berhasil!',
                            `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br><span class='text-danger'>(Anda offline, alamat akan disinkronkan nanti)</span>`,
                            'success');
                    }
                },
                () => {
                    Swal.fire('Gagal',
                        'Tidak dapat mengambil lokasi. Pastikan izin lokasi telah diberikan.',
                        'error');
                }
            );
        });

        // --- 7. LOGIKA TOMBOL NAVIGASI ---
        document.getElementById("btnBack").addEventListener("click", () => {
            window.location.href =
                `{{ route('registration.step8.create') }}?reg=${encodeURIComponent(currentReg)}`;
        });

        document.getElementById("btnReset").addEventListener("click", (e) => {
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
                    formStep9.reset();
                    mapPad.clear();
                    fileInput.value = null;
                    filePreview.src = '';
                    filePreviewWrapper.style.display = 'none';
                    await populateHeaderData
                    (); // Panggil lagi untuk mengisi ulang data dari step lain
                }
            });
        });
        // mulai

        // --- 7. LOGIKA FINAL SUBMIT ---

        /**
         * Fungsi pintar untuk mengirim data ke server.
         * Bisa dipanggil berulang kali jika terjadi konflik dan perlu kirim ulang.
         * @param {string} regToSubmit - Nomor REG yang akan disubmit.
         */
        async function submitFinalDataToServer(regToSubmit) {
            Swal.fire({
                title: 'Menggabungkan & Mengirim Data...',
                text: `Mencoba mengirim data untuk REG: ${regToSubmit}`,
                didOpen: () => Swal.showLoading(),
                allowOutsideClick: false
            });

            // 1. Mengumpulkan semua data draft dari IndexedDB
            const allStepNames = ['step1', 'step2', 'step3', 'step4', 'step5', 'step6', 'step7',
                'step8', 'step9'
            ];
            const combinedData = await idb.getCombinedDraft(regToSubmit, allStepNames);

            // Pastikan 'reg' ada di dalam data yang dikirim ke controller
            combinedData.reg = regToSubmit;

            try {
                // 2. Mengirim data ke server
                const response = await fetch("{{ route('registration.finalize') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('#form-step9 input[name="_token"]').value
                    },
                    body: JSON.stringify(combinedData)
                });

                const responseData = await response.json();

                // 3. Jika pengiriman SUKSES
                if (response.ok) {
                    await idb.deleteAllDraftsForReg(regToSubmit); // Hapus draft yang berhasil
                    Swal.fire('Sukses!', 'Pendaftaran berhasil dikirim dan menunggu approval.',
                            'success')
                        .then(() => window.location.href = '/dashboard/inspektur');
                    return; // Proses selesai
                }

                // 4. Jika GAGAL karena REG BENTROK/DUPLIKAT (Error 422)
                if (response.status === 422 && responseData.errors && responseData.errors.reg) {

                    const {
                        value: newReg
                    } = await Swal.fire({
                        title: 'Nomor Pendaftaran Bentrok!',
                        html: `Nomor REG "<b>${regToSubmit}</b>" sudah digunakan di server.<br>Silakan masukkan nomor pendaftaran baru untuk draft ini.`,
                        icon: 'warning',
                        input: 'number',
                        inputLabel: 'Nomor Pendaftaran Baru',
                        inputPlaceholder: 'Masukkan nomor unik baru',
                        showCancelButton: true,
                        confirmButtonText: 'Simpan & Kirim Ulang',
                        cancelButtonText: 'Batal',
                        inputValidator: (value) => {
                            if (!value) return 'Anda harus mengisi nomor baru!';
                            if (value == regToSubmit)
                                return 'Nomor baru tidak boleh sama dengan yang lama!';
                        }
                    });

                    // Jika pengguna memasukkan nomor baru
                    if (newReg) {
                        Swal.fire({
                            title: 'Mengganti Nomor REG...',
                            text: 'Mohon tunggu...',
                            didOpen: () => Swal.showLoading()
                        });
                        await idb.renameAllDraftsForReg(regToSubmit, newReg); // Ganti nama di IndexedDB
                        Swal.close();

                        // Panggil lagi fungsi ini untuk mencoba kirim ulang dengan REG baru
                        await submitFinalDataToServer(newReg);
                    }

                } else {
                    // 5. Jika GAGAL karena error lain (validasi field lain, server error, dll)
                    let errorMessage = responseData.message || 'Terjadi kesalahan di server.';
                    if (responseData.errors) {
                        errorMessage = Object.values(responseData.errors).flat().join('<br>');
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Validasi!',
                        html: errorMessage
                    });
                }

            } catch (error) {
                // 6. Jika GAGAL karena masalah jaringan (fetch error)
                console.error('Fetch Error:', error);
                Swal.fire('Error Jaringan!',
                    'Gagal terhubung ke server. Data Anda tetap aman. Coba lagi nanti.', 'error');
            }
        }

        // Event listener utama untuk tombol submit, sekarang lebih sederhana
        // revisi
        // Event listener utama untuk tombol submit
        // --- GANTI KODE LAMA ANDA DENGAN YANG BARU INI ---
    document.getElementById("btnFinalSubmit").addEventListener("click", async () => {

      // --- 1. Validasi Peta/Gambar ---
      const isMapEmpty = mapPad.isEmpty();
      const isUploadEmpty = !uploadHiddenInput.value;

      if (isMapEmpty && isUploadEmpty) {
        return Swal.fire('Gambar Peta Kosong',
          'Anda harus (pilih salah satu) menggambar peta di canvas ATAU upload file gambar peta.',
          'warning');
      }

      // --- 2. Validasi Form HTML5 ---
      // Cek semua field yang punya atribut 'required'
      if (!formStep9.checkValidity()) {
        // Kita cari field pertama yang error untuk dilaporkan
        let firstErrorField = null;
        formStep9.querySelectorAll(':invalid').forEach((el) => {
          if (!firstErrorField) {
            firstErrorField = el;
          }
        });

        // Tampilkan error bawaan browser yang menunjuk ke field
        formStep9.reportValidity();

        // Tampilkan juga SweetAlert yang lebih spesifik
        let fieldName = firstErrorField ? firstErrorField.name.replace(/_/g, ' ') : 'salah satu field';
        let label = firstErrorField ? document.querySelector(`label[for='${firstErrorField.id}']`) : null;

        // Ambil teks label, atau gunakan 'name' jika label tidak ada
                // KODE INI DIPERBAIKI UNTUK MENGAMBIL LABEL "Luas per Petak"
        let fieldLabel = "field yang tidak dikenal";
                if (label) {
                    fieldLabel = label.textContent;
                } else if (firstErrorField) {
                    // Jika label tidak pakai 'for', cari label terdekat
                    let parent = firstErrorField.closest('div');
                    if(parent && parent.querySelector('label')) {
                        fieldLabel = parent.querySelector('label').textContent;
                    } else {
                        fieldLabel = `(field: ${fieldName})`;
                    }
                }

        return Swal.fire('Form Belum Lengkap',
          `Harap periksa kembali isian Anda. Field <b>'${fieldLabel}'</b> sepertinya belum terisi dengan benar.`,
          'warning');
      }

      // --- 3. Konfirmasi (Jika semua lolos) ---
      const result = await Swal.fire({
        title: 'Selesaikan Pendaftaran?',
        text: "Pastikan semua data sudah benar. Data akan dikirim ke server.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Batal',
      });

      if (!result.isConfirmed) return;

      // --- 4. Simpan penanda selesai ---
      await idb.saveDraft(currentReg, 'step9_completed', true, storeName);

      // --- 5. Kirim data ---
      if (navigator.onLine) {
        await submitFinalDataToServer(currentReg);
      } else {
        Swal.fire({
          title: 'Anda Sedang Offline',
          html: "Data Anda aman tersimpan.<br>Silakan tekan tombol ini lagi saat kembali online.",
          icon: 'info'
        });
      }
    });
        // revisi


        // revisi
        document.getElementById("btnPreview").addEventListener("click", () => {
            // Ambil semua data form
            const form = document.querySelector("form");
            const formData = new FormData(form);

            // Ambil data gambar (pilih mana yang terisi)
            const canvasBase64 = canvasHiddenInput.value;
            const uploadBase64 = uploadHiddenInput.value;
            // Kirim 'gambar_peta_final' agar backend mudah memprosesnya
            formData.append('gambar_peta_final', uploadBase64 || canvasBase64 || '');

            const query = new URLSearchParams(formData).toString();
            // Buka tab baru untuk preview PDF step 9
            // DIPERBAIKI: Menghapus typo 't' di depan window.open
            window.open(`{{ route('registration.step9.preview') }}?${query}`, '_blank');
        });
        // end revisi

        // end
    });

    // untuk button Cetak
</script>
@endsection
