@extends('inspektur.registration.index')

@section('registration-content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title text-center">Pencatatan, Lingkungan & Kebersihan</h3>

        {{-- PASTIKAN ID FORM SUDAH BENAR --}}
        <form id="form-step7" method="POST" action="{{ route('registration.step7.store') }}" novalidate>
            @csrf
            {{-- Bagian HTML Form Anda tidak berubah, tetap sama seperti sebelumnya --}}
            <strongg>● Pencatatan</strong><p>
            <table class="table table-bordered" style="width: 100%;">
                <tbody>
                    <tr>
                        <td style="width:20%;"><b>Catatan Harian</b></td>

                        <td style="width:20%;">
                            <label class="form-label small mb-0">Nama Pengisi:</label>
                            <select name="catatan_harian_nama" class="form-select mt-1 nama-pengisi-select" required>
                                <option value="" selected disabled>-- Pilih Nama --</option>
                                {{-- Opsi akan diisi oleh JavaScript dari data Step 1 --}}
                            </select>
                        </td>

                        <td style="width:20%;">
                            <label><input type="checkbox" name="catatan_harian_status[]" value="baik" > baik</label><br>
                            <label><input type="checkbox" name="catatan_harian_status[]" value="cukup"> cukup</label><br>
                            <label><input type="checkbox" name="catatan_harian_status[]" value="kurang"> kurang</label><br>
                            <label><input type="checkbox" name="catatan_harian_status[]" value="tidak ada"> tidak ada</label>
                        </td>


                        <td style="width:40%;">
                           <textarea name="catatan_harian_keterangan" class="form-control mt-1" rows="3" placeholder="Keterangan..."></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td><b>Kegiatan Harian</b></td>
                        <td>
                            <label class="form-label small mb-0">Nama Pengisi:</label>
                            <select name="kegiatan_harian_nama" class="form-select mt-1 nama-pengisi-select" required>
                                <option value="" selected disabled>-- Pilih Nama --</option>
                                {{-- Opsi akan diisi oleh JavaScript dari data Step 1 --}}
                            </select>
                        </td>
                        <td>
                            <label><input type="checkbox" name="kegiatan_harian_status[]" value="baik" > baik</label><br>
                            <label><input type="checkbox" name="kegiatan_harian_status[]" value="cukup"> cukup</label><br>
                            <label><input type="checkbox" name="kegiatan_harian_status[]" value="kurang"> kurang</label><br>
                            <label><input type="checkbox" name="kegiatan_harian_status[]" value="tidak ada"> tidak ada</label>
                        </td>
                        <td><textarea name="kegiatan_harian_keterangan" class="form-control mt-1" rows="3" placeholder="Keterangan..." required></textarea></td>
                    </tr>
                    <tr>
                        <td>
                            <b>Data Panen</b><br><small>(siklus sebelumnya; windu, bandeng, dll)</small>
                        </td>
                        <td>
                            <label class="form-label small mb-0">Nama Pengisi:</label>
                            <select name="data_panen_nama" class="form-select mt-1 nama-pengisi-select" required>
                                <option value="" selected disabled>-- Pilih Nama --</option>
                                {{-- Opsi akan diisi oleh JavaScript dari data Step 1 --}}
                            </select>
                        </td>
                        <td>
                             <label><input type="checkbox" name="data_panen_status[]" value="baik" > baik</label><br>
                            <label><input type="checkbox" name="data_panen_status[]" value="cukup"> cukup</label><br>
                            <label><input type="checkbox" name="data_panen_status[]" value="kurang"> kurang</label><br>
                            <label><input type="checkbox" name="data_panen_status[]" value="tidak ada"> tidak ada</label>
                        </td>
                        <td><textarea name="data_panen_keterangan" class="form-control mt-1" rows="3" placeholder="Keterangan..." required></textarea></td>
                    </tr>
                </tbody>
            </table>

            <strong>3 Lingkungan & Kebersihan</strong><p></p>
            <table class="table table-bordered" style="width:100%;">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <b>Potensi kontaminasi dan polusi</b>
                            <small class="d-block text-muted">[limbah, sampah, kotoran manusia dan hewan]</small>
                            <label class="me-2"><input type="checkbox" name="kontaminasi[]" value="tambak sendiri"> dari tambak sendiri</label>
                            <label class="me-2"><input type="checkbox" name="kontaminasi[]" value="lahan pertanian"> dari lahan pertanian</label>
                            <label class="me-2"><input type="checkbox" name="kontaminasi[]" value="perkampungan"> dari perkampungan</label>
                            <label class="me-2"><input type="checkbox" name="kontaminasi[]" value="tambak tetangga"> dari tambak tetangga</label>
                            <label class="me-2"><input type="checkbox" name="kontaminasi[]" value="lain-lain"> lain-lain</label>
                            <textarea name="potensi_polusi" class="form-control mt-1" rows="2" placeholder="Jelaskan..." required></textarea>
                        </td>
                    </tr>
                     <tr>
                        <td colspan="2">
                            <b>Kondisi kontaminasi dan polusi (apa, dari mana, bagaimana, kapan):</b><br>
                            <textarea name="kondisi_kontaminasi" class="form-control" rows="2" required></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:50%; vertical-align:top;">
                            <b>Bagaimana anda membuang sampah di tambak:</b><br>
                            <label class="mt-2">Baterai:</label>
                            <textarea name="sampah_baterai" class="form-control" rows="2" placeholder="Jelaskan cara membuang baterai..." required></textarea>
                            <label class="mt-2">Plastik, kaleng dll:</label>
                            <textarea name="sampah_plastik" class="form-control" rows="2" placeholder="Jelaskan cara membuang plastik..." required></textarea>
                            <label class="mt-2">Lain-lain:</label>
                            <textarea name="sampah_lain" class="form-control" rows="2" placeholder="Jelaskan cara membuang sampah lain..." required></textarea>
                            <b class="d-block mt-3">Ada toilet di tambak?</b>
                            <label><input type="radio" name="toilet" value="ada"> Ada</label>
                            <label class="ms-3"><input type="radio" name="toilet" value="tidak"> Tidak</label>
                        </td>
                        <td style="width:50%; vertical-align:top;">
                            <b>Lingkungan sekitar (pilihan ganda OK)</b><br>
                            <label><input type="checkbox" name="lingkungan[]" value="lahan pertanian"> lahan pertanian</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="berohan"> berohan</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="tambak tradisi"> tambak tradisi</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="tambak intensif/semi"> tambak intensif/semi</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="desa"> desa atau perkampungan</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="perumahan"> perumahan</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="pantai"> pantai</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="curah"> curah</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="sungai"> sungai</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="hutan bakau"> hutan bakau</label><br>
                            <label><input type="checkbox" name="lingkungan[]" value="hutan lindung"> hutan lindung</label><br>
                            <div>
                                <input type="checkbox" name="lingkungan[]" value="lain lain" id="lingkungan_lain_checkbox">
                                <label for="lingkungan_lain_checkbox">lain lain:</label>
                                <textarea name="lingkungan_lain_keterangan" class="form-control-sm" placeholder="Sebutkan..." rows="2"></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <b>Kondisi tanaman</b><br>
                            <label>Jenis pohon yang ada digalengan:</label>
                            <textarea name="kondisi_tanaman" class="form-control mb-2" rows="2" placeholder="Sebutkan jenis-jenis pohon..." required></textarea>
                            <label>Jumlah pohon di galengan:</label>
                            <div class="mt-1">
                                <label class="me-2"><input type="radio" name="jumlah_pohon" value="baik"> Baik</label>
                                <label class="me-2"><input type="radio" name="jumlah_pohon" value="cukup"> Cukup</label>
                                <label class="me-2"><input type="radio" name="jumlah_pohon" value="kurang"> Kurang</label>
                            </div>
                            <small class="text-muted d-block mb-2">(Baik = Min 100%, dengan jarak tanam 7 m; Cukup = >80% dan <100%; Kurang = <80%)</small>
                            <textarea name="jumlah_pohon_ket" placeholder="Jumlah & jelaskan" class="form-control" rows="2" required></textarea>
                            <b class="d-block mt-2">Sempadan curah, sungai, pantai (jelaskan):</b>
                            <label><input type="radio" name="sempadan" value="baik"> Baik</label>
                            <label class="ms-2"><input type="radio" name="sempadan" value="cukup"> Cukup</label>
                            <label class="ms-2"><input type="radio" name="sempadan" value="kurang"> Kurang</label> <br>
                            <div class="mt-2">
                                <label>Sempadan curah:</label>
                                <input type="text" name="sempadan_curah" class="form-control-sm" style="width:100px;"> m &nbsp;
                                <label>Sempadan sungai:</label>
                                <input type="text" name="sempadan_sungai" class="form-control-sm" style="width:100px;"> m &nbsp;
                                <label>Sempadan pantai:</label>
                                <input type="text" name="sempadan_pantai" class="form-control-sm" style="width:100px;"> m
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <b>Apakah ada pembukaan lahan baru di sebelah lahan?</b><br>
                            <label><input type="radio" name="pembukaan" value="tidak"> Tidak</label>
                            <label class="ms-3"><input type="radio" name="pembukaan" value="ya"> Ya</label>
                            <textarea name="pembukaan_lahan" class="form-control mt-1" rows="2" placeholder="Jelaskan..."></textarea>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="d-flex justify-content-between mt-5">
                <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali ke Step 6</button>
                <div>
                    <button type="reset" class="btn btn-danger me-2" id="btnReset">Reset</button>
                    <button type="button" class="btn btn-success me-2" id="btnPreview">
                        <i class="bi bi-printer"></i> Cetak / Preview PDF
                    </button>
                    <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 8 <i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/idb.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", async function () {
    // Rename the form variable to avoid conflicts
    const step7Form = document.getElementById("form-step7");

    // Debugging log to verify form initialization
    console.log("Initialized step7Form:", step7Form);

    if (!step7Form) {
        console.error("Form dengan id='form-step7' tidak ditemukan di DOM!");
        return;
    }

    const urlParams = new URLSearchParams(window.location.search);
    const currentReg = urlParams.get('reg');

    // Debugging log to verify currentReg
    console.log("Nilai currentReg:", currentReg);

    if (!currentReg) {
        Swal.fire({
            title: 'Error!',
            text: 'Nomor Pendaftaran (REG) tidak ditemukan.',
            icon: 'error'
        }).then(() => {
            window.location.href = `{{ route('registration.step1.create') }}`;
        });
        return;
    }

    // Safety check for form existence and type
    if (!step7Form || !(step7Form instanceof HTMLFormElement)) {
        console.error("Form with id='form-step7' is either not found or not an HTMLFormElement:", step7Form);
        return;
    }

    // Define the store name for IndexedDB
    const storeName = "step7"; // Replace with the actual store name if different

    // Proceed with setup if the form is valid
    await idb.initDraft();

    async function populateNamaPengisi() {
        try {
            // Asumsi: data step1 disimpan di store 'step1'
            const step1Data = await idb.getDraft(currentReg, "step1");

            if (!step1Data) {
                console.warn("Data 'step1' tidak ditemukan di IndexedDB.");
                return;
            }

            // Kumpulkan nama-nama dari data step1
            const names = [
                step1Data.nama_petani,
                step1Data.nama_pendega,
                step1Data.nama_anemer
            ];

            // Filter nama agar unik dan hilangkan data yang kosong (null/undefined/'')
            const uniqueNames = [...new Set(names.filter(name => name && name.trim() !== ''))];

            // Cari semua elemen <select> yang akan kita isi
            const allSelects = document.querySelectorAll('.nama-pengisi-select');

            // Isi setiap <select> dengan nama-nama yang unik
            allSelects.forEach(select => {
                uniqueNames.forEach(name => {
                    const option = document.createElement('option');
                    option.value = name;
                    option.text = name;
                    select.appendChild(option);
                });
            });

            console.log("Daftar nama pengisi berhasil dimuat:", uniqueNames);

        } catch (error) {
            console.error("Gagal memuat data nama pengisi dari step1:", error);
        }
    }

    // Panggil fungsi baru SEBELUM me-restore draft step7
    await populateNamaPengisi();

    await idb.restoreDraftToForm(step7Form, currentReg, [storeName]);

    // Update the call to setupAutoSave to use step7Form
    idb.setupAutoSave(step7Form, () => currentReg, storeName);

    document.getElementById("btnBack").addEventListener("click", () => {
        window.location.href = `{{ route('registration.step6.create') }}?reg=${encodeURIComponent(currentReg)}`;
    });

    document.getElementById("btnNext").addEventListener("click", async () => {
        // perubahan
        if (!step7Form.checkValidity()) {
     step7Form.reportValidity();
     Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).', 'warning');
     return;
      }
        const confirm = await Swal.fire({
            title: "Lanjut ke Step 8?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Lanjut",
            cancelButtonText: "Batal",
        });
        if (confirm.isConfirmed) {
            await idb.saveDraft(currentReg, 'step7_completed', true, storeName);
            window.location.href = `{{ route('registration.step8.create') }}?reg=${encodeURIComponent(currentReg)}`;
        }
    });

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
                await idb.clearDraft(currentReg, storeName);
                step7Form.reset();
            }
        });
    });
});

document.getElementById("btnPreview").addEventListener("click", async () => {
    // Simpan dulu data draft (kalau kamu pakai IndexedDB)
    if (typeof saveData === "function") {
        await saveData();
    }

    // Ambil semua data form
    const form = document.querySelector("form");
    const formData = new FormData(form);
    const query = new URLSearchParams(formData).toString();

    // Buka tab baru untuk preview PDF
    window.open(`{{ route('registration.step7.preview') }}?${query}`, '_blank');
});
</script>
@endsection
