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
                    <input type="text" class="form-control" id="nama_tambak" name="nama_tambak" readonly style="background-color: #e9ecef;">
                </div>
                <div class="col-md-6">
                    <label for="reg_kode" class="form-label">Reg / Kode</label>
                    <input type="text" class="form-control" id="reg_kode" name="reg_kode" readonly style="background-color: #e9ecef;">
                </div>
                <div class="col-md-6">
                    <label for="koordinat_lokasi" class="form-label">Koordinat Lokasi</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="koordinat_lokasi" name="koordinat_lokasi" placeholder="Contoh: -7.2575, 112.7521">
                        <button class="btn btn-outline-secondary" type="button" id="btnGetCoords">
                            <i class="bi bi-geo-alt-fill"></i> Ambil GPS
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="alamat_lokasi" class="form-label">Alamat Terdeteksi</label>
                     <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-pin-map"></i></span>
                        <input type="text" class="form-control" id="alamat_lokasi" name="alamat_lokasi" placeholder="Nama jalan/desa (membutuhkan internet)..." readonly style="background-color: #e9ecef;">
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="total_luas" class="form-label">Total Luas (m²)</label>
                    <input type="number" class="form-control" id="total_luas" name="total_luas">
                </div>
                <div class="col-md-4">
                    <label for="update_date" class="form-label">Update</label>
                    <input type="date" class="form-control" id="update_date" name="update_date">
                </div>
                <div class="col-md-4">
                    <label for="luas_efektif" class="form-label">Luas Efektif (m²)</label>
                    <input type="number" class="form-control" id="luas_efektif" name="luas_efektif">
                </div>
            </div>

            {{-- Bagian Tengah: Gambar Peta Tambak --}}
            <div class="mb-4">
                <div style="border:1px solid #000; padding:10px; background-color:#f9f9f9; border-radius:6px; position: relative;">
                    <strong>Gambar Tambak</strong><br>
                    <small>Sertakan posisi gubuk, pintu air, nomor petakan, nama tetangga, lingkungan sekitar, dan arah mata angin.</small>
                    <div style="position: absolute; top: 20px; right: 20px; opacity: 0.5; pointer-events: none;">
                        <img src="https://i.ibb.co/6rWzQdY/compass-rose.png" alt="Compass Rose" width="80">
                    </div>
                    <canvas id="map-canvas" class="mt-2" style="border:1px solid #ccc; width:100%; height:450px; touch-action: none;"></canvas><br>
                    <button type="button" id="clear" class="btn btn-warning btn-sm mt-2">Hapus Gambar</button>
                    <button type="button" id="undo" class="btn btn-secondary btn-sm mt-2">↩️ Undo</button>
                    <input type="hidden" name="gambar_peta_tambak">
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
                <div class="col-md-4"><label class="form-label">Petak 1 (m²)</label><input type="number" class="form-control" name="luas_petak_1"></div>
                <div class="col-md-4"><label class="form-label">Tandon (m²)</label><input type="number" class="form-control" name="luas_tandon"></div>
                <div class="col-md-4"><label class="form-label">Petak 2 (m²)</label><input type="number" class="form-control" name="luas_petak_2"></div>
                <div class="col-md-4"><label class="form-label">Petak Pembagi (m²)</label><input type="number" class="form-control" name="luas_petak_pembagi"></div>
                <div class="col-md-4"><label class="form-label">Petak 3 (m²)</label><input type="number" class="form-control" name="luas_petak_3"></div>
                <div class="col-md-4"><label class="form-label">Jarak Sepadan (m)</label><input type="number" class="form-control" name="jarak_sepadan"></div>
            </div>

            {{-- TOMBOL NAVIGASI FINAL --}}
            <div class="d-flex justify-content-between mt-5">
                <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali ke Step 8</button>
                <div>
                    <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                    <button type="button" class="btn btn-success me-2" id="btnPreview">
                        <i class="bi bi-printer"></i> Cetak / Preview PDF
                    </button>
                    <button type="button" class="btn btn-success" id="btnFinalSubmit"><i class="bi bi-check-circle-fill"></i> Simpan & Selesaikan</button>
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
document.addEventListener("DOMContentLoaded", async function () {
    // --- 1. DEFINISI VARIABEL UTAMA ---
    const formStep9 = document.getElementById('form-step9');
    const canvas = document.getElementById('map-canvas');
    const mapPad = new SignaturePad(canvas, { backgroundColor: 'rgb(255, 255, 255)' });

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

    const storeName = "step9";
    await idb.initDraft();

    // --- 4. MEMUAT & MENGISI DATA DRAF ---

    // LANGKAH A: Muat dulu semua data yang tersimpan spesifik untuk draf Step 9.
    const signaturePads = { gambar_peta_tambak: { pad: mapPad } };
    await idb.restoreDraftToForm(formStep9, currentReg, [storeName], signaturePads);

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
        }

        // Ambil data dari draf Step 4
        const step4Data = await idb.getDraft(currentReg, 'step4');
        const luasEfektifInput = document.getElementById('luas_efektif');
        if (luasEfektifInput.value === '' && step4Data && step4Data.luas_efektif_ha) {
            luasEfektifInput.value = step4Data.luas_efektif_ha;
        }
    }
    await populateHeaderData();

    // --- 5. PENGATURAN EVENT LISTENER LAINNYA ---

    // Atur auto-save untuk semua perubahan di form ini
    idb.setupAutoSave(formStep9, () => currentReg, storeName);

    // Atur auto-save untuk canvas
    idb.setupSignaturePad(mapPad, document.getElementById('clear'), () => currentReg, 'gambar_peta_tambak', storeName);

    document.getElementById('undo').addEventListener('click', () => {
        let data = mapPad.toData();
        if (data.length) {
            data.pop();
            mapPad.fromData(data);
            const dataURL = mapPad.isEmpty() ? "" : mapPad.toDataURL();
            idb.saveDraft(currentReg, 'gambar_peta_tambak', dataURL, storeName);
        }
    });

    // --- 6. FUNGSI SINKRONISASI & PENGAMBILAN KOORDINAT ---

    async function syncAddressIfNeeded() {
        if (!currentReg) return;
        const data = await idb.getDraft(currentReg, storeName);

        if (data && data.koordinat_lokasi && !data.alamat_lokasi) {
            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });
            Toast.fire({ icon: 'info', title: 'Menyinkronkan alamat...' });

            const [lat, lon] = data.koordinat_lokasi.split(',').map(s => s.trim());
            const apiUrl = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`;

            try {
                const response = await fetch(apiUrl);
                const apiData = await response.json();
                const address = apiData.display_name || 'Alamat tidak ditemukan.';
                document.getElementById('alamat_lokasi').value = address;
                await idb.saveDraft(currentReg, 'alamat_lokasi', address, storeName);
                Toast.fire({ icon: 'success', title: 'Alamat berhasil disinkronkan!' });
            } catch (error) {
                console.error("Gagal sinkronisasi alamat:", error);
                Toast.fire({ icon: 'error', title: 'Gagal menyinkronkan alamat.' });
            }
        }
    }
    syncAddressIfNeeded();
    window.addEventListener('online', syncAddressIfNeeded);

    document.getElementById('btnGetCoords').addEventListener('click', () => {
        if (!navigator.geolocation) {
            return Swal.fire('Error', 'Geolocation tidak didukung oleh browser ini.', 'error');
        }
        Swal.fire({ title: 'Mengambil lokasi...', text: 'Mohon tunggu sebentar.', didOpen: () => Swal.showLoading(), allowOutsideClick: false });
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                const accuracy = position.coords.accuracy.toFixed(1);
                const coordsString = `${lat.toFixed(6)}, ${lon.toFixed(6)}`;
                document.getElementById('koordinat_lokasi').value = coordsString;
                document.getElementById('koordinat_lokasi').dispatchEvent(new Event('input', { bubbles: true }));

                const alamatInput = document.getElementById('alamat_lokasi');
                if (navigator.onLine) {
                    Swal.update({ title: 'Mencari alamat...' });
                    const apiUrl = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`;
                    fetch(apiUrl).then(response => response.json()).then(data => {
                        const address = data.display_name || 'Alamat tidak ditemukan.';
                        alamatInput.value = address;
                        alamatInput.dispatchEvent(new Event('input', { bubbles: true }));
                        Swal.close();
                        Swal.fire('Berhasil!', `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br>Alamat: ${address}`, 'success');
                    }).catch(err => {
                        alamatInput.value = 'Gagal mengambil alamat.';
                        alamatInput.dispatchEvent(new Event('input', { bubbles: true }));
                        Swal.close();
                        Swal.fire('Berhasil!', `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br>(Gagal mengambil detail alamat)`, 'success');
                    });
                } else {
                    alamatInput.value = '';
                    alamatInput.dispatchEvent(new Event('input', { bubbles: true }));
                    Swal.close();
                    Swal.fire('Berhasil!', `Koordinat: ${coordsString}<br><b>Akurasi: ± ${accuracy} meter</b><br><br><span class='text-danger'>(Anda offline, alamat akan disinkronkan nanti)</span>`, 'success');
                }
            },
            () => { Swal.fire('Gagal', 'Tidak dapat mengambil lokasi. Pastikan izin lokasi telah diberikan.', 'error'); }
        );
    });

    // --- 7. LOGIKA TOMBOL NAVIGASI ---
    document.getElementById("btnBack").addEventListener("click", () => {
        window.location.href = `{{ route('registration.step8.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });

    document.getElementById("btnReset").addEventListener("click", (e) => {
        Swal.fire({
            title: 'Reset Form?', text: "Draft untuk halaman ini akan dihapus.", icon: 'warning',
            showCancelButton: true, confirmButtonText: 'Ya, Reset', cancelButtonText: 'Batal',
        }).then(async (result) => {
            if (result.isConfirmed) {
                await idb.clearDraft(currentReg, storeName);
                formStep9.reset();
                mapPad.clear();
                await populateHeaderData(); // Panggil lagi untuk mengisi ulang data dari step lain
            }
        });
    });
    // mulai
    // --- 7. LOGIKA FINAL SUBMIT ---
document.getElementById("btnFinalSubmit").addEventListener("click", async () => {
    const result = await Swal.fire({
        title: 'Selesaikan Pendaftaran?',
        text: "Pastikan semua data sudah benar. Data akan dikirim ke server jika online.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Batal',
    });

    if (!result.isConfirmed) return;

    if (navigator.onLine) {
        Swal.fire({
            title: 'Menggabungkan & Mengirim Data...',
            text: 'Mohon tunggu sebentar, proses ini mungkin memakan waktu beberapa saat.',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });

        const allStepNames = ['step1','step2','step3','step4','step5','step6','step7','step8','step9'];
        const nestedData = await idb.getCombinedDraft(currentReg, allStepNames);

        let flatData = {};
        if (nestedData && !nestedData.step1) {
            // Sudah flat
            flatData = { ...nestedData, reg: currentReg };
        } else {
            for (const stepName of allStepNames) {
                if (nestedData[stepName]) {
                    Object.assign(flatData, nestedData[stepName]);
                }
            }
            flatData.reg = currentReg;
        }

        console.log("flatData (before send):", flatData);

        try {
            const response = await fetch("{{ route('registration.finalize') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(flatData)
            });

            if (response.ok) {
                await idb.deleteAllDraftsForReg(currentReg);
                Swal.fire('Sukses!', 'Pendaftaran berhasil dikirim dan menunggu approval.', 'success')
                    .then(() => window.location.href = '/dashboard/inspektur');
            } else {
                const errorData = await response.json();
                let errorMessage = 'Terjadi kesalahan di server. Silakan coba lagi.';
                if (errorData && errorData.errors) {
                    errorMessage = Object.values(errorData.errors).flat().join('<br>');
                }
                Swal.fire({ icon: 'error', title: 'Gagal Validasi!', html: errorMessage });
            }
        } catch (error) {
            console.error('Fetch Error:', error);
            Swal.fire('Error Jaringan!', 'Gagal terhubung ke server. Data Anda tetap aman di perangkat. Coba lagi nanti.', 'error');
        }
    } else {
        Swal.fire({
            title: 'Anda Sedang Offline',
            html: "Data Anda aman tersimpan di perangkat ini.<br><br>Silakan tekan tombol ini lagi saat Anda kembali online untuk mengirim data.",
            icon: 'info'
        });
    }
});

    // end
});

// untuk button Cetak
document.getElementById("btnPreview").addEventListener("click", () => {
    // Ambil semua data form
    const form = document.querySelector("form");
    const formData = new FormData(form);
    const query = new URLSearchParams(formData).toString();

    // Buka tab baru untuk preview PDF step 9
    window.open(`{{ route('registration.step9.preview') }}?${query}`, '_blank');
});
</script>
@endsection
