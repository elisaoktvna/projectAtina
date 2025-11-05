@extends('inspektur.registration.index')

@section('registration-content')
    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">Data Final & Peta Tambak</h3>

           <form id="form-step9" method="POST" novalidate>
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
                        
                        <button type="submit" 
                            formaction="{{ route('registration.previewPdf') }}" 
                            formmethod="POST"
                            formtarget="_blank"
                            class="btn btn-info btn-sm">
                            Preview PDF
                        <button type="button" class="btn btn-success me-2" id="btnPreview">
                            <i class="bi bi-printer"></i> Cetak / Preview PDF
                        </button>
                        <button type="button" class="btn btn-primary" id="btnNextToStep10"><i
                                class="bi bi-check-circle-fill"></i> Lanjut ke Persetujuan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ### SCRIPT SECTION ### --}}



    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/idb.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            // --- 1. DEFINISI VARIABEL UTAMA ---
            const formStep9 = document.getElementById('form-step9');
            const storeName = "step9";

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

            // ### PERUBAHAN 1: Definisikan input ini di atas agar bisa diakses global ###
            const koordinatLokasiInput = document.getElementById('koordinat_lokasi');
            const alamatLokasiInput = document.getElementById('alamat_lokasi');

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

            await idb.initDraft();

            // --- 4. MEMUAT & MENGISI DATA DRAF ---
            const signaturePads = {
                gambar_peta_tambak: {
                    pad: mapPad
                }
            };
            await idb.restoreDraftToForm(formStep9, currentReg, [storeName], signaturePads);

            // Muat data upload file (manual)
            const draft = await idb.getDraft(currentReg, storeName);
            const uploadedBase64 = draft.peta_tambak_upload_base64;
            if (uploadedBase64) {
                filePreview.src = uploadedBase64;
                filePreviewWrapper.style.display = 'block';
                uploadHiddenInput.value = uploadedBase64;
            }

            async function populateHeaderData() {
                const regKodeInput = document.getElementById('reg_kode');
                if (regKodeInput) regKodeInput.value = currentReg;

                const step1Data = await idb.getDraft(currentReg, 'step1');
                const namaTambakInput = document.getElementById('nama_tambak');
                if (namaTambakInput && step1Data && step1Data.nama_tambak) {
                    namaTambakInput.value = step1Data.nama_tambak;
                }

                const totalLuasInput = document.getElementById('total_luas');
                if (totalLuasInput.value === '' && step1Data && step1Data.luas) {
                    totalLuasInput.value = step1Data.luas;
                    totalLuasInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }

                const step4Data = await idb.getDraft(currentReg, 'step4');
                const luasEfektifInput = document.getElementById('luas_efektif');
                if (luasEfektifInput.value === '' && step4Data && step4Data.luas_efektif_ha) {
                    luasEfektifInput.value = step4Data.luas_efektif_ha;
                    luasEfektifInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            }

            // --- 5. PENGATURAN EVENT LISTENER LAINNYA ---

            // Atur auto-save untuk semua perubahan di form ini
            // Ini yang akan menyimpan alamat_lokasi saat Anda ketik manual
            idb.setupAutoSave(formStep9, () => currentReg, storeName);

            await populateHeaderData();

            // Atur auto-save untuk canvas
            const saveCanvas = () => {
                const dataURL = mapPad.isEmpty() ? "" : mapPad.toDataURL();
                idb.saveDraft(currentReg, 'gambar_peta_tambak', dataURL, storeName);
                if (canvasHiddenInput) canvasHiddenInput.value = dataURL;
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

            undoBtn.addEventListener('click', () => {
                let data = mapPad.toData();
                if (data.length) {
                    data.pop();
                    mapPad.fromData(data);
                    saveCanvas();
                }
            });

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
                    mapPad.clear();
                    if (canvasHiddenInput) canvasHiddenInput.value = '';
                    idb.saveDraft(currentReg, 'gambar_peta_tambak', '', storeName);
                };
                reader.readAsDataURL(file);
            });

            clearUploadBtn.addEventListener('click', () => {
                fileInput.value = null;
                filePreview.src = '';
                filePreviewWrapper.style.display = 'none';
                uploadHiddenInput.value = '';
                idb.saveDraft(currentReg, 'peta_tambak_upload_base64', null, storeName);
            });


            // --- 6. FUNGSI SINKRONISASI & PENGAMBILAN KOORDINAT (DIREVISI TOTAL) ---

            /**
             * [FUNGSI BARU]
             * Dipanggil SETIAP KALI koordinat berubah (manual atau GPS).
             * Mengosongkan alamat lama dan mencoba mencari yang baru.
             */
            async function handleCoordinateChange() {
                const newCoords = koordinatLokasiInput.value.trim();

                // 1. KOSONGKAN ALAMAT (FIX MASALAH "CEKET")
                // Cek dulu agar tidak memicu save jika nilainya sudah kosong
                if (alamatLokasiInput.value !== '') {
                    alamatLokasiInput.value = '';
                    // Beri tahu idb.js (via setupAutoSave) bahwa alamat sekarang KOSONG
                    alamatLokasiInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }

                // 2. Cek apakah koordinat valid (format "lat, lon")
                const coordsArray = newCoords.split(',').map(s => parseFloat(s.trim()));
                if (coordsArray.length === 2 && !isNaN(coordsArray[0]) && !isNaN(coordsArray[1])) {
                    const [lat, lon] = coordsArray;

                    // 3. Jika online, langsung coba fetch alamat baru
                    if (navigator.onLine) {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                        Toast.fire({
                            icon: 'info',
                            title: 'Mencari alamat baru...'
                        });

                        const apiUrl = `/registration/reverse-geocode?lat=${lat}&lon=${lon}`;
                        try {
                            const response = await fetch(apiUrl);
                            const apiData = await response.json();
                            const address = apiData.display_name || 'Alamat tidak ditemukan.';

                            alamatLokasiInput.value = address;
                            // Beri tahu idb.js (via setupAutoSave) tentang alamat BARU
                            alamatLokasiInput.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));

                            Toast.fire({
                                icon: 'success',
                                title: 'Alamat baru ditemukan!'
                            });
                        } catch (error) {
                            console.error("Gagal reverse-geocode:", error);
                            Toast.fire({
                                icon: 'error',
                                title: 'Gagal mencari alamat.'
                            });
                        }
                    } else {
                        console.log("Offline. Alamat akan disinkronkan nanti saat online.");
                    }
                }
            }

            /**
             * [FUNGSI LAMA - Dipertahankan]
             * Dipanggil HANYA saat halaman load.
             * Bertugas mengisi alamat jika HANYA JIKA alamat kosong tapi koordinat ada.
             */
            async function syncAddressIfNeeded() {
                if (!currentReg) return;
                const data = await idb.getDraft(currentReg, storeName);

                // Kondisi ini penting: hanya jalan jika alamat BENAR-BENAR KOSONG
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
                        alamatLokasiInput.value = address;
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

            // --- Panggil listener ---

            // [BARU] Pasang listener 'input' ke field koordinat.
            // Ini akan memicu handleCoordinateChange setiap kali diketik manual ATAU diisi GPS
            koordinatLokasiInput.addEventListener('input', handleCoordinateChange);

            // [LAMA] Tetap panggil ini untuk load awal
            syncAddressIfNeeded();
            window.addEventListener('online', syncAddressIfNeeded);

            /**
             * [DIREVISI/DISEDERHANAKAN]
             * Tombol GPS sekarang HANYA bertugas mengambil koordinat.
             * Sisanya (simpan & cari alamat) akan ditangani oleh event 'input' di atas.
             */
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

                        // 1. Set nilai koordinat
                        koordinatLokasiInput.value = coordsString;

                        // 2. PICU EVENT 'input'
                        // Ini akan (A) menyimpan koordinat ke IDB (via setupAutoSave)
                        // dan (B) memicu listener handleCoordinateChange BARU kita.
                        koordinatLokasiInput.dispatchEvent(new Event('input', {
                            bubbles: true
                        }));

                        // 3. Tutup loading dan tampilkan sukses (tanpa logic fetch alamat)
                        Swal.close();
                        Swal.fire('Berhasil!',
                            `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br>Mencari alamat...`,
                            'success');
                    },
                    () => {
                        Swal.fire('Gagal',
                            'Tidak dapat mengambil lokasi. Pastikan izin lokasi telah diberikan.',
                            'error');
                    }
                );
            });

            // --- 7. LOGIKA TOMBOL NAVIGASI ---
            // (Tidak ada perubahan di bagian ini)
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

            // GANTI DENGAN BLOK BARU INI
            document.getElementById("btnNextToStep10").addEventListener("click", async () => {
                // 1. Kita tetap ambil validasi dari kode lama
                const isMapEmpty = mapPad.isEmpty();
                const isUploadEmpty = !uploadHiddenInput.value;

                if (isMapEmpty && isUploadEmpty) {
                    return Swal.fire('Gambar Peta Kosong',
                        'Anda harus (pilih salah satu) menggambar peta di canvas ATAU upload file gambar peta.',
                        'warning');
                }

                // 2. Validasi form (juga dari kode lama)
                if (!formStep9.checkValidity()) {
                    let firstErrorField = null;
                    formStep9.querySelectorAll(':invalid').forEach((el) => {
                        if (!firstErrorField) {
                            firstErrorField = el;
                        }
                    });
                    formStep9.reportValidity();
                    let fieldName = firstErrorField ? firstErrorField.name.replace(/_/g, ' ') :
                        'salah satu field';
                    let label = firstErrorField ? document.querySelector(
                        `label[for='${firstErrorField.id}']`) : null;
                    let fieldLabel = "field yang tidak dikenal";
                    if (label) {
                        fieldLabel = label.textContent;
                    } else if (firstErrorField) {
                        let parent = firstErrorField.closest('div');
                        if (parent && parent.querySelector('label')) {
                            fieldLabel = parent.querySelector('label').textContent;
                        } else {
                            fieldLabel = `(field: ${fieldName})`;
                        }
                    }
                    return Swal.fire('Form Belum Lengkap',
                        `Harap periksa kembali isian Anda. Field <b>'${fieldLabel}'</b> sepertinya belum terisi dengan benar.`,
                        'warning');
                }

                // 3. INI BAGIAN BARUNYA: Pindah ke Step 10
                try {
                    // Simpan data step 9 saat ini (sebagai 'completed')
                    await idb.saveDraft(currentReg, 'step9_completed', true, storeName);

                    // Arahkan ke Step 10
                    window.location.href =
                        `{{ route('registration.step10.create') }}?reg=${encodeURIComponent(currentReg)}`;

                } catch (err) {
                    console.error("Gagal menyimpan step 9:", err);
                    Swal.fire('Error', 'Gagal menyimpan data Step 9 sebelum lanjut. Coba lagi.',
                        'error');
                }
            });

            document.getElementById("btnPreview").addEventListener("click", () => {
                const form = document.querySelector("form");
                const formData = new FormData(form);
                const canvasBase64 = canvasHiddenInput.value;
                const uploadBase64 = uploadHiddenInput.value;
                formData.append('gambar_peta_final', uploadBase64 || canvasBase64 || '');
                const query = new URLSearchParams(formData).toString();
                window.open(`{{ route('registration.step9.preview') }}?${query}`, '_blank');
            });
        });
    </script>
@endsection
