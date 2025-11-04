@extends('inspektur.registration.index')

@section('registration-content')

{{-- Link Font Awesome & CSS untuk lampiran foto --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    .attachment-box {
        position: relative; border: 2px dashed #ccc; border-radius: 8px;
        height: 150px; display: flex; justify-content: center;
        align-items: center; overflow: hidden; background-color: #f8f9fa;
    }
    .attachment-label {
        cursor: pointer; display: flex; flex-direction: column;
        align-items: center; justify-content: center; font-size: 1rem;
        color: #6c757d; text-align: center;
    }
    .attachment-label i { font-size: 2rem; margin-bottom: 8px; }
    .attachment-input { display: none; }
    .attachment-preview {
        max-width: 100%; max-height: 100%; position: absolute; top: 50%;
        left: 50%; transform: translate(-50%, -50%); display: none;
    }
    .remove-attachment-btn {
        position: absolute; top: -10px; right: -10px; background-color: #dc3545;
        color: white; border: none; border-radius: 50%; width: 25px;
        height: 25px; line-height: 23px; text-align: center; cursor: pointer;
        font-weight: bold; z-index: 10; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .attachment-wrapper {
        position: relative;
    }
</style>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
  <div class="card-body">
    <h3 class="card-title text-center">
      FORMULIR PENDAFTARAN TAMBAK
    </h3>
    <hr>
    <form class="row g-3" id="form-step1" method="POST" action="{{ route('registration.step1.store') }}" enctype="multipart/form-data" novalidate>
      @csrf

      {{-- Nomor Pendaftaran (REG) --}}
      <div class="col-md-12">
        <label for="reg" class="form-label">Nomor Pendaftaran (REG)</label>
        <input type="number" class="form-control" id="reg" name="reg" placeholder="Masukkan Nomor Pendaftaran Unik" required>
        <div class="form-text">Nomor ini akan menjadi acuan utama untuk draf offline Anda.</div>
      </div>

      <hr class="my-3">

      {{-- Nama Tambak & Luas --}}
      <div class="col-md-6">
        <label for="nama_tambak" class="form-label">Nama Tambak</label>
        <input type="text" class="form-control" id="nama_tambak" name="nama_tambak" required>
      </div>
      <div class="col-md-6">
        <label for="luas" class="form-label">Luas (Ha)</label>
        <input type="number" step="0.01" class="form-control" id="luas" name="luas" required>
      </div>

      {{-- Kabupaten & Kecamatan --}}
      <div class="col-md-6">
        <label for="kabupaten" class="form-label">Kabupaten</label>
        <input type="text" class="form-control" id="kabupaten" name="kabupaten" required>
      </div>
      <div class="col-md-6">
        <label for="id_kecamatan" class="form-label">Kecamatan</label>
        <select name="id_kecamatan" id="id_kecamatan" class="form-select" required>
            <option value="">-- Pilih Kecamatan --</option>
            @foreach($subdistricts as $row)
                <option value="{{ $row->id }}">{{ $row->subdistrict_name }}</option>
            @endforeach
        </select>
        <input type="hidden" name="nama_kecamatan" id="nama_kecamatan">
      </div>

      {{-- Desa --}}
      <div class="col-12">
        <label for="desa" class="form-label">Desa</label>
        <input type="text" class="form-control" id="desa" name="desa" required>
      </div>

      {{-- Status Kepemilikan --}}
      <div class="col-12">
        <label for="statusKepemilikan" class="form-label">Status Kepemilikan</label>
        <select class="form-select" id="statusKepemilikan" name="status_kepemilikan" onchange="toggleTanggalSewa()" required>
          <option selected disabled value="">Pilih Status</option>
          <option value="Milik Pribadi">Milik Pribadi</option>
          <option value="Kolektif">Kolektif</option>
          <option value="Perusahaan">Perusahaan</option>
          <option value="Sewa">Sewa</option>
        </select>
      </div>

      {{-- Tanggal Sewa (Conditional) --}}
      <div class="col-12" id="tanggalSewaFields" style="display: none;">
        <div class="row mt-2">
          <div class="col-md-6"><label for="tanggal_sewa_mulai" class="form-label">Tanggal Sewa Mulai</label><input type="date" class="form-control" id="tanggal_sewa_mulai" name="tanggal_sewa_mulai"></div>
          <div class="col-md-6"><label for="tanggal_sewa_selesai" class="form-label">Tanggal Sewa Selesai</label><input type="date" class="form-control" id="tanggal_sewa_selesai" name="tanggal_sewa_selesai"></div>
        </div>
      </div>

      {{-- Status Tanah --}}
      <div class="col-12">
        <label for="status_tanah" class="form-label">Status Tanah</label>
        <select class="form-select" id="status_tanah" name="status_tanah" onchange="toggleStatusTanah()" required>
          <option selected disabled value="">Pilih Status Tanah</option>
          <option value="Sertifikat">Sertifikat</option>
          <option value="Petok D">Petok (D)</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </div>
      <div class="col-12" id="statusTanahLainnya" style="display: none; margin-top: 8px;">
        <label for="status_tanah_lainnya" class="form-label">Keterangan Status Lainnya</label>
        <input type="text" class="form-control" id="status_tanah_lainnya" name="status_tanah_lainnya" placeholder="Isi status tanah lainnya">
      </div>

      {{-- Sejarah Lahan --}}
      <div class="col-12">
        <label for="sejarah_lahan" class="form-label">Sejarah Lahan (3 tahun terakhir)</label>
        <select class="form-select" id="sejarah_lahan" name="sejarah_lahan" required>
          <option selected disabled value="">Pilih Sejarah Lahan</option>
          <option value="Tradisional">Tradisional</option>
          <option value="Tradisional Plus">Tradisional plus</option>
          <option value="Semi Intensif">Semi Intensif</option>
          <option value="Intensif">Intensif</option>
        </select>
      </div>

      {{-- Detail Pemilik & Kontak --}}
      <div class="col-12"><label for="nama_petani" class="form-label">Nama Pemilik / Penyewa / Pengelola</label><input type="text" class="form-control" id="nama_petani" name="nama_petani" required></div>
      <div class="col-12"><label for="alamat" class="form-label">Alamat</label><textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea></div>
      <div class="col-md-6"><label for="hp" class="form-label">HP</label><input type="number" class="form-control" id="hp" name="hp" required></div>
      <div class="col-md-6"><label for="no_tlp" class="form-label">Telepon</label><input type="number" class="form-control" id="no_tlp" name="no_tlp" placeholder="ketik 0 jika tidak ada"></div>


      {{-- Detail Pekerja --}}
      <div class="col-12"><label for="nama_anemer" class="form-label">Nama Anemer (bila ada)</label><input type="text" class="form-control" id="nama_anemer" name="nama_anemer"></div>
      <div class="col-12"><label for="nama_pendega" class="form-label">Nama Pendega</label><input type="text" class="form-control" id="nama_pendega" name="nama_pendega" required></div>

      {{-- Rencana Budidaya --}}
      <div class="col-md-6"><label for="rencana_panen" class="form-label">Rencana panen terdekat (bulan/tahun)</label><input type="date" class="form-control" id="rencana_panen" name="rencana_panen" required></div>
      <div class="col-md-6"><label for="umur_udang" class="form-label">Umur udang (hari)</label><input type="number" class="form-control" id="umur_udang" name="umur_udang" required></div>

      {{-- Rencana Jual --}}
      <div class="col-12">
        <label for="rencana_jual" class="form-label">Rencana jual</label>
        <select class="form-select" id="rencana_jual" name="rencana_jual" onchange="toggleRencanaJual()" required>
          <option selected disabled value="">Pilih Rencana Jual</option>
          <option value="Lelang">Lelang</option>
          <option value="Atina">PT.ALTER TRADE INDONESI (ATINA)</option>
          <option value="dll">Lainnya</option>
        </select>
      </div>
      <div class="col-12" id="rencanaJualLainnya" style="display: none; margin-top: 8px;">
        <label for="rencana_jual_lainnya" class="form-label">Keterangan Rencana Jual Lainnya</label>
        <input type="text" class="form-control" id="rencana_jual_lainnya" name="rencana_jual_lainnya" placeholder="Isi rencana jual lainnya">
      </div>

      {{-- Tabel Pemakaian --}}
      <h4 class="card-title mt-4">Pemakaian Pupuk/Pestisida/Kapur (3 Tahun)</h4>
      <div class="table-responsive">
        <table class="table table-bordered" id="tabelPemakaian">
          <thead class="text-center"><tr><th>Jenis</th><th>Jumlah (kg)</th><th>Bulan/Tahun</th></tr></thead>
          <tbody>
            @for ($i = 0; $i < 5; $i++)
            <tr>
              <td><input type="text" class="form-control" name="jenis[]"></td>
              <td><input type="number" step="0.01" class="form-control" name="jumlah[]"></td>
              <td><input type="text" class="form-control" name="bulan_tahun[]"></td>
            </tr>
            @endfor
          </tbody>
        </table>
      </div>

      {{-- Lampiran Foto --}}
      <h6 class="mt-4">Lampiran Foto</h6>
      <div id="lampiran-container" class="row g-3">
          <div class="col-md-4"><div class="attachment-box"><label for="foto_ktp" class="form-label attachment-label"><i class="fas fa-plus"></i><span>Foto KTP *</span></label><input class="form-control attachment-input" type="file" id="foto_ktp" name="foto_ktp" accept="image/*"><img class="attachment-preview" alt="Preview KTP"></div></div>
          <div class="col-md-4"><div class="attachment-box"><label for="foto_petani" class="form-label attachment-label"><i class="fas fa-plus"></i><span>Foto Petani *</span></label><input class="form-control attachment-input" type="file" id="foto_petani" name="foto_petani" accept="image/*"><img class="attachment-preview" alt="Preview Petani"></div></div>
          <div class="col-md-4"><div class="attachment-box"><label for="foto_npwp" class="form-label attachment-label"><i class="fas fa-plus"></i><span>Foto NPWP</span></label><input class="form-control attachment-input" type="file" id="foto_npwp" name="foto_npwp" accept="image/*"><img class="attachment-preview" alt="Preview NPWP"></div></div>
      </div>
      <div class="col-12 mt-3"><button type="button" class="btn btn-outline-primary" id="add-attachment-btn"><i class="fas fa-plus"></i> Tambah Foto Lainnya</button></div>

       {{-- Tanda Tangan & Tanggal --}}
      <div class="row mt-4 align-items-end">
        <div class="col-md-6"><label for="tanggal" class="form-label">Tanggal</label><input type="date" class="form-control" id="tanggal" name="tanggal" required></div>
        <div class="col-md-6 text-end">
          <label class="form-label">Tanda Tangan</label><br>
          <canvas id="signature-pad-f2" style="border:1px solid #ccc; width:300px; height:150px;"></canvas><br>
          <button type="button" id="clear-f2" class="btn btn-warning btn-sm mt-2">Hapus</button>
          <input type="hidden" name="ttd" id="ttd-f2">
        </div>
      </div>

      {{-- Tombol Navigasi --}}
      <div class="text-center mt-4">
        <button type="button" class="btn btn-primary" id="btnNext">Next</button>
        <button type="button" class="btn btn-secondary" id="btnReset">Reset</button>
        <div class="text-center mt-3">
          <button type="button" class="btn btn-success" id="btnPreview">
              <i class="fa fa-print"></i> Cetak Draft
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="{{ asset('js/idb.js') }}"></script>

<script>
document.addEventListener("DOMContentLoaded", async function () {
    // --- 1. DEFINISI VARIABEL UTAMA ---
    const form = document.getElementById("form-step1");
    const regInput = document.getElementById("reg");
    const kecamatanSelect = document.getElementById("id_kecamatan");
    const lampiranContainer = document.getElementById('lampiran-container');
    const addAttachmentBtn = document.getElementById('add-attachment-btn');
    const storeName = "step1";
    let attachmentCounter = 0;

    const signaturePads = {
        ttd: {
            pad: new SignaturePad(document.getElementById("signature-pad-f2")),
            clearBtn: document.getElementById("clear-f2"),
        },
    };

    //untuk hubungkan tombol Cetak
    document.getElementById("btnPreview").addEventListener("click", () => {
        const queryString = new URLSearchParams(new FormData(form)).toString();
        window.open("{{ route('registration.step1.preview') }}?" + queryString, "_blank");
    });

    // --- 2. FUNGSI-FUNGSI BANTU ---
    const getCurrentReg = () => regInput.value.trim();

    const reloadDraft = async () => {
        const currentReg = getCurrentReg();
        if (currentReg) {
            await idb.restoreDraftToForm(form, currentReg, [storeName], signaturePads);
            await restoreAttachments(currentReg);
        }
    };

    // --- 3. LOGIKA UNTUK LAMPIRAN FOTO ---
    const saveAllAttachmentsToIDB = async () => {
        const currentReg = getCurrentReg();
        if (!currentReg) return;
        const attachments = [];
        lampiranContainer.querySelectorAll('.attachment-input').forEach(input => {
            const preview = input.closest('.attachment-box').querySelector('.attachment-preview');
            if (preview && preview.src.startsWith('data:image')) {
                attachments.push({ id: input.id, name: input.name, base64: preview.src });
            }
        });
        await idb.saveDraft(currentReg, 'form_attachments', attachments, storeName);
    };

    const addAttachmentField = (id, name, base64 = null) => {
        const newId = id || `lampiran_tambahan_${++attachmentCounter}`;
        const newName = name || 'lampiran_tambahan[]';
        const newAttachmentHTML = `
            <div class="col-md-4 attachment-wrapper mt-3">
                <div class="attachment-box">
                    <label for="${newId}" class="form-label attachment-label" style="display: ${base64 ? 'none' : 'flex'};"><i class="fas fa-plus"></i><span>Foto Lainnya</span></label>
                    <input class="form-control attachment-input" type="file" id="${newId}" name="${newName}" accept="image/*">
                    <img src="${base64 || ''}" class="attachment-preview" alt="Preview Tambahan" style="display: ${base64 ? 'block' : 'none'};">
                    <button type="button" class="remove-attachment-btn">&times;</button>
                </div>
            </div>`;
        lampiranContainer.insertAdjacentHTML('beforeend', newAttachmentHTML);
    };

    const restoreAttachments = async (reg) => {
        const draftData = await idb.getDraft(reg, storeName);
        lampiranContainer.querySelectorAll('.attachment-wrapper').forEach(w => w.remove());
        attachmentCounter = 0;

        const savedAttachments = draftData.form_attachments;
        if (savedAttachments && Array.isArray(savedAttachments)) {
            savedAttachments.forEach(att => {
                const existingInput = document.getElementById(att.id);
                if (existingInput) {
                    const box = existingInput.closest('.attachment-box');
                    const preview = box.querySelector('.attachment-preview');
                    preview.src = att.base64;
                    preview.style.display = 'block';
                    box.querySelector('.attachment-label').style.display = 'none';
                } else {
                    addAttachmentField(att.id, att.name, att.base64);
                }
            });
        }
    };

    // --- 4. INISIALISASI HALAMAN ---
    await idb.initDraft();

    const urlParams = new URLSearchParams(window.location.search);
    const regFromUrl = urlParams.get('reg');
    if (regFromUrl) {
        regInput.value = regFromUrl;
        await reloadDraft();
    }

    // --- 5. PENGATURAN EVENT LISTENER ---

    // Panggil setupAutoSave SATU KALI SAJA.
    // 'reg' ditambahkan sebagai argumen ke-4 untuk memberitahu agar field ini diabaikan saat auto-save.
    // Pastikan input REG Anda memiliki name="reg".
    idb.setupAutoSave(form, getCurrentReg, storeName, 'reg');

    // Panggil setupSignaturePad SATU KALI SAJA.
    // Fungsi `getCurrentReg` di dalamnya akan selalu mengambil nilai REG terbaru secara dinamis.
    idb.setupSignaturePad(signaturePads.ttd.pad, signaturePads.ttd.clearBtn, getCurrentReg, 'ttd', storeName);

    // Listener 'blur' ini bagus untuk me-load draf yang ada ketika pengguna selesai mengetik REG dan pindah field.
    regInput.addEventListener('blur', reloadDraft);

    // Listener untuk dropdown kecamatan (tidak ada perubahan).
    kecamatanSelect.addEventListener('change', function() {
        const currentReg = getCurrentReg();
        if (!currentReg) return;
        const selectedOption = this.options[this.selectedIndex];
        const kecamatanId = selectedOption.value;
        const kecamatanName = (kecamatanId) ? selectedOption.text : '';
        idb.saveDraft(currentReg, 'id_kecamatan', kecamatanId, storeName);
        idb.saveDraft(currentReg, 'nama_kecamatan', kecamatanName, storeName);
        const namaKecamatanInput = document.getElementById("nama_kecamatan");
        if(namaKecamatanInput) namaKecamatanInput.value = kecamatanName;
    });

    // Listener untuk lampiran foto (tidak ada perubahan).
    lampiranContainer.addEventListener('change', async (e) => {
        if (e.target.classList.contains('attachment-input')) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = async (re) => {
                const box = e.target.closest('.attachment-box');
                const preview = box.querySelector('.attachment-preview');
                preview.src = re.target.result;
                preview.style.display = 'block';
                box.querySelector('.attachment-label').style.display = 'none';
                await saveAllAttachmentsToIDB();
            };
            reader.readAsDataURL(file);
        }
    });

    // Listener untuk tombol tambah lampiran (tidak ada perubahan).
    addAttachmentBtn.addEventListener('click', () => addAttachmentField());

    // Listener untuk tombol hapus lampiran (tidak ada perubahan).
    lampiranContainer.addEventListener('click', async (e) => {
        if (e.target.classList.contains('remove-attachment-btn')) {
            e.target.closest('.attachment-wrapper').remove();
            await saveAllAttachmentsToIDB();
        }
    });

    // end 5

    // --- 6. LOGIKA TOMBOL NAVIGASI ---
    document.getElementById("btnNext").addEventListener("click", async () => {
        const currentReg = getCurrentReg();
        if (!currentReg) {
            Swal.fire('Error', 'Nomor Pendaftaran (REG) wajib diisi.', 'error');
            regInput.focus();
            return;
        }
        if (!form.checkValidity()) {
            form.reportValidity();
            Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).', 'warning');
            return;
        }
        const confirm = await Swal.fire({
            title: "Lanjut ke Step 2?",
            text: `Semua data akan disimpan dalam draf dengan nomor ${currentReg}.`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Lanjut",
            cancelButtonText: "Batal",
        });
        if (confirm.isConfirmed) {
            kecamatanSelect.dispatchEvent(new Event('change'));
            await idb.saveDraft(currentReg, 'step1_completed', true, storeName); //ditambahkan untuk penguncian step 31/10/2025
            window.location.href = `{{ route('registration.step2.create') }}?reg=${encodeURIComponent(currentReg)}`;
        }
    });

    document.getElementById("btnReset").addEventListener("click", (e) => {
        e.preventDefault();
        Swal.fire({
            title: 'Reset Form?',
            text: "Semua isian di halaman ini akan dibersihkan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const currentRegValue = getCurrentReg();
                form.reset();
                regInput.value = currentRegValue;
                signaturePads.ttd.pad.clear();
                document.querySelectorAll('.attachment-preview').forEach(p => { p.src = ''; p.style.display = 'none'; });
                document.querySelectorAll('.attachment-label').forEach(l => l.style.display = 'flex');
                lampiranContainer.querySelectorAll('.attachment-wrapper').forEach(w => w.remove());
            }
        });
    });
});

// --- FUNGSI TOGGLE (Sudah Diisi Lengkap) ---
function toggleTanggalSewa() {
    const status = document.getElementById("statusKepemilikan").value;
    document.getElementById("tanggalSewaFields").style.display = status === "Sewa" ? "block" : "none";
}
function toggleStatusTanah() {
    const status = document.getElementById("status_tanah").value;
    document.getElementById("statusTanahLainnya").style.display = status === "Lainnya" ? "block" : "none";
}
function toggleRencanaJual() {
    const val = document.getElementById("rencana_jual").value;
    document.getElementById("rencanaJualLainnya").style.display = val === "dll" ? "block" : "none";
}
</script>

@endsection
