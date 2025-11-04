@extends('inspektur.registration.index')

@section('registration-content')
<div class="card">
    <div class="card-body text-center">
        <h3 class="card-title">Halaman Step 9</h3>

        <h1>Halo saya elisa</h1>
        <p class="text-muted">Fitur untuk Step 9 sedang dalam pengembangan.</p>

        {{-- ================================= --}}
        {{-- TOMBOL NAVIGASI --}}
        {{-- ================================= --}}
        <div class="mt-5">
            {{-- Tombol ini sekarang mengarah ke Step 6 dengan membawa REG --}}
            <a href="{{ route('registration.step8.create', ['reg' => request()->query('reg')]) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Kembali ke Step 8
            </a>

            {{-- Tombol "Next" bisa ditambahkan di sini nanti --}}
            {{-- <a href="{{ route('registration.step8.create', ['reg' => request()->query('reg')]) }}" class="btn btn-primary">Next</a> --}}
        </div>

    </div>
</div>
@endsection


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
    const signaturePads = { gambar_peta_tambak: { pad: mapPad } };
    await idb.restoreDraftToForm(formStep9, currentReg, [storeName], signaturePads);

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
        }

        const step4Data = await idb.getDraft(currentReg, 'step4');
        const luasEfektifInput = document.getElementById('luas_efektif');
        if (luasEfektifInput.value === '' && step4Data && step4Data.luas_efektif_ha) {
            luasEfektifInput.value = step4Data.luas_efektif_ha;
        }
    }
    await populateHeaderData();

    // --- 5. PENGATURAN EVENT LISTENER LAINNYA ---
    idb.setupAutoSave(formStep9, () => currentReg, storeName);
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
    // ... (Semua logika tombol GetCoords, syncAddress, dll tetap sama, tidak perlu diubah) ...
    // ... Anda bisa salin tempel bagian ini dari kode lama Anda jika ada perbedaan ...

    // =========================================================================
    // ▼▼▼ INILAH BAGIAN YANG BERUBAH TOTAL ▼▼▼
    // =========================================================================

    // --- 7. LOGIKA FINAL SUBMIT (VERSI BARU DENGAN PENANGANAN KONFLIK) ---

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
        const allStepNames = ['step1','step2','step3','step4','step5','step6','step7','step8','step9'];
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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(combinedData)
            });

            const responseData = await response.json();

            // 3. Jika pengiriman SUKSES
            if (response.ok) {
                await idb.deleteAllDraftsForReg(regToSubmit); // Hapus draft yang berhasil
                Swal.fire('Sukses!', 'Pendaftaran berhasil dikirim dan menunggu approval.', 'success')
                    .then(() => window.location.href = '/dashboard/inspektur');
                return; // Proses selesai
            }

            // 4. Jika GAGAL karena REG BENTROK/DUPLIKAT (Error 422)
            if (response.status === 422 && responseData.errors && responseData.errors.reg) {

                const { value: newReg } = await Swal.fire({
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
                        if (value == regToSubmit) return 'Nomor baru tidak boleh sama dengan yang lama!';
                    }
                });

                // Jika pengguna memasukkan nomor baru
                if (newReg) {
                    Swal.fire({ title: 'Mengganti Nomor REG...', text: 'Mohon tunggu...', didOpen: () => Swal.showLoading() });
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
                Swal.fire({ icon: 'error', title: 'Gagal Validasi!', html: errorMessage });
            }

        } catch (error) {
            // 6. Jika GAGAL karena masalah jaringan (fetch error)
            console.error('Fetch Error:', error);
            Swal.fire('Error Jaringan!', 'Gagal terhubung ke server. Data Anda tetap aman. Coba lagi nanti.', 'error');
        }
    }

    // Event listener utama untuk tombol submit, sekarang lebih sederhana
    document.getElementById("btnFinalSubmit").addEventListener("click", async () => {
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

        if (navigator.onLine) {
            // Panggil fungsi submit utama dengan REG saat ini dari URL
            await submitFinalDataToServer(currentReg);
        } else {
            Swal.fire({
                title: 'Anda Sedang Offline',
                html: "Data Anda aman tersimpan.<br>Silakan tekan tombol ini lagi saat kembali online.",
                icon: 'info'
            });
        }
    });

    // --- Tombol Navigasi Lain & Cetak (Tidak Berubah) ---
    document.getElementById("btnBack").addEventListener("click", () => {
        window.location.href = `{{ route('registration.step8.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });

    document.getElementById("btnPreview").addEventListener("click", () => {
        const form = document.querySelector("form");
        const formData = new FormData(form);
        const query = new URLSearchParams(formData).toString();
        window.open(`{{ route('registration.step9.preview') }}?${query}`, '_blank');
    });

    // ... (Logika tombol reset Anda juga bisa diletakkan di sini, tidak ada perubahan) ...
});
</script>
