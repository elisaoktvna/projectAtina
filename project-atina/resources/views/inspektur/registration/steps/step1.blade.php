@extends('inspektur.registration.index')

@section('registration-content')

    {{-- Link Font Awesome & CSS untuk lampiran foto --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .attachment-box {
            position: relative;
            border: 2px dashed #ccc;
            border-radius: 8px;
            height: 150px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        .attachment-label {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #6c757d;
            text-align: center;
        }

        .attachment-label i {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .attachment-input {
            display: none;
        }

        .attachment-preview {
            max-width: 100%;
            max-height: 100%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: none;
        }

        .remove-attachment-btn {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            line-height: 23px;
            text-align: center;
            cursor: pointer;
            font-weight: bold;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            /* Pastikan tombol hapus tidak terlihat di awal */
            display: none; 
        }

        .attachment-wrapper {
            position: relative;
        }
    </style>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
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
            <form class="row g-3" id="form-step1" method="POST" action="{{ route('registration.step1.store') }}"
                enctype="multipart/form-data" novalidate>
                @csrf

                {{-- Nomor Pendaftaran (REG) --}}
                <div class="col-md-12">
                    <label for="reg" class="form-label">Nomor Pendaftaran (REG)</label>
                    <input type="number" class="form-control" id="reg" name="reg"
                        placeholder="Masukkan Nomor Pendaftaran Unik" required>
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

                {{-- revisi kecamatan --}}
                {{-- TAMBAHKAN BLOK INI (3 DIV) SEBAGAI GANTINYA --}}
                <div class="col-md-4">
                    <label for="id_regency" class="form-label">Kabupaten</label>
                    <select name="id_regency" id="id_regency" class="form-select" required>
                        <option value="">-- Pilih Kabupaten --</option>
                        {{-- Loop menggunakan $regencies dari controller baru --}}
                        @foreach ($regencies as $reg)
                            <option value="{{ $reg->id }}">{{ $reg->regency_name }}</option>
                        @endforeach
                    </select>
                    {{-- Hidden input untuk menyimpan NAMA kabupaten (name="kabupaten") --}}
                    <input type="hidden" name="kabupaten" id="nama_kabupaten">
                </div>

                <div class="col-md-4">
                    <label for="id_subdistrict" class="form-label">Kecamatan</label>
                    <select name="id_subdistrict" id="id_subdistrict" class="form-select" required disabled>
                        <option value="">-- Pilih Kabupaten Dulu --</option>
                    </select>
                    {{-- Hidden input untuk NAMA kecamatan (sudah benar) --}}
                    <input type="hidden" name="nama_kecamatan" id="nama_kecamatan">
                </div>

                <div class="col-md-4">
                    <label for="id_village" class="form-label">Desa</label>
                    <select name="id_village" id="id_village" class="form-select" required disabled>
                        <option value="">-- Pilih Kecamatan Dulu --</option>
                    </select>
                    {{-- Hidden input untuk menyimpan NAMA desa (name="desa") --}}
                    <input type="hidden" name="desa" id="nama_desa">
                </div>
                {{-- BATAS TAMBAH --}}

                {{-- Status Kepemilikan --}}
                <div class="col-12">
                    <label for="statusKepemilikan" class="form-label">Status Kepemilikan</label>
                    <select class="form-select" id="statusKepemilikan" name="status_kepemilikan"
                        onchange="toggleTanggalSewa()" required>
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
                        <div class="col-md-6"><label for="tanggal_sewa_mulai" class="form-label">Tanggal Sewa
                                Mulai</label><input type="date" class="form-control" id="tanggal_sewa_mulai"
                                name="tanggal_sewa_mulai"></div>
                        <div class="col-md-6"><label for="tanggal_sewa_selesai" class="form-label">Tanggal Sewa
                                Selesai</label><input type="date" class="form-control" id="tanggal_sewa_selesai"
                                name="tanggal_sewa_selesai"></div>
                    </div>
                </div>

                {{-- Status Tanah --}}
                <div class="col-12">
                    <label for="status_tanah" class="form-label">Status Tanah</label>
                    <select class="form-select" id="status_tanah" name="status_tanah" onchange="toggleStatusTanah()"
                        required>
                        <option selected disabled value="">Pilih Status Tanah</option>
                        <option value="Sertifikat">Sertifikat</option>
                        <option value="Petok D">Petok (D)</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-12" id="statusTanahLainnya" style="display: none; margin-top: 8px;">
                    <label for="status_tanah_lainnya" class="form-label">Keterangan Status Lainnya</label>
                    <input type="text" class="form-control" id="status_tanah_lainnya" name="status_tanah_lainnya"
                        placeholder="Isi status tanah lainnya">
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
                <div class="col-12"><label for="nama_petani" class="form-label">Nama Pemilik / Penyewa /
                        Pengelola</label><input type="text" class="form-control" id="nama_petani" name="nama_petani"
                        required></div>
                <div class="col-12"><label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea>
                </div>
                <div class="col-md-6"><label for="hp" class="form-label">HP</label><input type="number"
                        class="form-control" id="hp" name="hp" required></div>
                <div class="col-md-6"><label for="no_tlp" class="form-label">Telepon</label><input type="number"
                        class="form-control" id="no_tlp" name="no_tlp" placeholder="ketik 0 jika tidak ada"></div>


                {{-- Detail Pekerja --}}
                <div class="col-12"><label for="nama_anemer" class="form-label">Nama Anemer (bila ada)</label><input
                        type="text" class="form-control" id="nama_anemer" name="nama_anemer"></div>
                <div class="col-12"><label for="nama_pendega" class="form-label">Nama Pendega</label><input
                        type="text" class="form-control" id="nama_pendega" name="nama_pendega" required></div>

                {{-- Rencana Budidaya --}}
                <div class="col-md-6"><label for="rencana_panen" class="form-label">Rencana panen terdekat
                        (bulan/tahun)</label><input type="date" class="form-control" id="rencana_panen"
                        name="rencana_panen" required></div>
                <div class="col-md-6"><label for="umur_udang" class="form-label">Umur udang (hari)</label><input
                        type="number" class="form-control" id="umur_udang" name="umur_udang" required></div>

                {{-- Rencana Jual --}}
                <div class="col-12">
                    <label for="rencana_jual" class="form-label">Rencana jual</label>
                    <select class="form-select" id="rencana_jual" name="rencana_jual" onchange="toggleRencanaJual()"
                        required>
                        <option selected disabled value="">Pilih Rencana Jual</option>
                        <option value="Lelang">Lelang</option>
                        <option value="Atina">PT.ALTER TRADE INDONESI (ATINA)</option>
                        <option value="dll">Lainnya</option>
                    </select>
                </div>
                <div class="col-12" id="rencanaJualLainnya" style="display: none; margin-top: 8px;">
                    <label for="rencana_jual_lainnya" class="form-label">Keterangan Rencana Jual Lainnya</label>
                    <input type="text" class="form-control" id="rencana_jual_lainnya" name="rencana_jual_lainnya"
                        placeholder="Isi rencana jual lainnya">
                </div>

                {{-- Tabel Pemakaian --}}
                <h4 class="card-title mt-4">Pemakaian Pupuk/Pestisida/Kapur (3 Tahun)</h4>
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelPemakaian">
                        <thead class="text-center">
                            <tr>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Bulan/Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 0; $i < 5; $i++)
                                <tr>
                                    <td><input type="text" class="form-control" name="jenis[]"></td>
                                    <td><input type="text" step="0.01" class="form-control" name="jumlah[]"></td>
                                    <td><input type="text" class="form-control" name="bulan_tahun[]"></td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>

                {{-- Lampiran Foto (Diperbaiki) --}}
                <h6 class="mt-4">Lampiran Foto</h6>
                <div id="lampiran-container" class="row g-3">
                    {{-- FOTO KTP --}}
                    <div class="col-md-4 attachment-wrapper">
                        <div class="attachment-box">
                            <label for="foto_ktp" class="form-label attachment-label"><i
                                    class="fas fa-plus"></i><span>Foto KTP *</span></label>
                            <input class="form-control attachment-input" type="file" id="foto_ktp" name="foto_ktp"
                                accept="image/*">
                            <img class="attachment-preview" alt="Preview KTP">
                            <button type="button" class="remove-attachment-btn" style="display: none;">&times;</button>
                        </div>
                    </div>
                    {{-- FOTO PETANI --}}
                    <div class="col-md-4 attachment-wrapper">
                        <div class="attachment-box">
                            <label for="foto_petani" class="form-label attachment-label"><i
                                    class="fas fa-plus"></i><span>Foto Petani *</span></label>
                            <input class="form-control attachment-input" type="file" id="foto_petani" name="foto_petani"
                                accept="image/*">
                            <img class="attachment-preview" alt="Preview Petani">
                            <button type="button" class="remove-attachment-btn" style="display: none;">&times;</button>
                        </div>
                    </div>
                    {{-- FOTO NPWP --}}
                    <div class="col-md-4 attachment-wrapper">
                        <div class="attachment-box">
                            <label for="foto_npwp" class="form-label attachment-label"><i
                                    class="fas fa-plus"></i><span>Foto NPWP *</span></label>
                            <input class="form-control attachment-input" type="file" id="foto_npwp" name="foto_npwp"
                                accept="image/*">
                            <img class="attachment-preview" alt="Preview NPWP">
                            <button type="button" class="remove-attachment-btn" style="display: none;">&times;</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 mt-3"><button type="button" class="btn btn-outline-primary"
                        id="add-attachment-btn"><i class="fas fa-plus"></i> Tambah Foto Lainnya</button></div>

                {{-- Tanda Tangan & Tanggal --}}
                <div class="row mt-4 align-items-end">
                    <div class="col-md-6"><label for="tanggal" class="form-label">Tanggal</label><input type="date"
                            class="form-control" id="tanggal" name="tanggal" required></div>
                    <div class="col-md-6 text-end">
                        <label class="form-label">Tanda Tangan</label><br>
                        <canvas id="signature-pad-f2"
                            style="border:1px solid #ccc; width:300px; height:150px;"></canvas><br>
                        <button type="button" id="clear-f2" class="btn btn-warning btn-sm mt-2">Hapus</button>
                        <input type="hidden" name="ttd" id="ttd-f2" required>
                    </div>
                </div>

                {{-- Tombol Navigasi --}}
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary" id="btnNext">Next</button>
                    <button type="button" class="btn btn-secondary" id="btnReset">Reset</button>
                    {{-- <div class="text-center mt-3">
                        <button type="button" class="btn btn-success" id="btnPreview">
                            <i class="fa fa-print"></i> Cetak Draft
                        </button>
                    </div> --}}
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="{{ asset('js/idb.js') }}"></script>
    <script>
        // Data dari Controller (sudah benar)
        const allKecamatans = {!! $allSubdistricts->map(
            fn($s) => [
                'id' => $s->id,
                'name' => $s->subdistrict_name,
                'regency_id' => $s->regency_id,
            ],
        )->values()->toJson() !!};

        const allDesas = {!! $allVillages->map(
            fn($v) => [
                'id' => $v->id,
                'name' => $v->village_name,
                'subdistrict_id' => $v->subdistrict_id,
            ],
        )->values()->toJson() !!};
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            // --- 1. DEFINISI VARIABEL UTAMA ---
            const form = document.getElementById("form-step1");
            const regInput = document.getElementById("reg");
            const regencySelect = document.getElementById("id_regency");
            const subdistrictSelect = document.getElementById("id_subdistrict");
            const villageSelect = document.getElementById("id_village");

            const namaKabupatenInput = document.getElementById("nama_kabupaten");
            const namaKecamatanInput = document.getElementById("nama_kecamatan");
            const namaDesaInput = document.getElementById("nama_desa");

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

            // --- 2. FUNGSI-FUNGSI BANTU ---
            const getCurrentReg = () => regInput.value.trim();

            function populateDropdown(selectElement, items, defaultOptionText) {
                selectElement.innerHTML = `<option value="">-- ${defaultOptionText} --</option>`;
                items.forEach(item => {
                    selectElement.options.add(new Option(item.name, item.id));
                });
                selectElement.disabled = false;
            }

            function resetDropdown(selectElement, defaultOptionText) {
                selectElement.innerHTML = `<option value="">-- ${defaultOptionText} --</option>`;
                selectElement.disabled = true;
            }

            // --- 👇 FUNGSI-FUNGSI HELPER UNTUK DROPDOWN ---

            /**
             * Memfilter dan mengisi dropdown Kecamatan berdasarkan ID Kabupaten.
             * Juga mereset dropdown Desa.
             */
            function filterKecamatan(kabupatenId) {
                const selectedId = String(kabupatenId);
                // Dapatkan teks dari opsi yang dipilih
                const selectedOpt = regencySelect.querySelector(`option[value="${selectedId}"]`);
                const selectedText = selectedOpt ? selectedOpt.text : '';

                if (namaKabupatenInput) namaKabupatenInput.value = selectedText;

                // Reset dropdown di bawahnya
                resetDropdown(subdistrictSelect, 'Pilih Kabupaten Dulu');
                resetDropdown(villageSelect, 'Pilih Kecamatan Dulu');
                if (namaKecamatanInput) namaKecamatanInput.value = '';
                if (namaDesaInput) namaDesaInput.value = '';

                if (selectedId) {
                    const filteredKecamatans = allKecamatans.filter(k => String(k.regency_id) === selectedId);
                    populateDropdown(subdistrictSelect, filteredKecamatans, 'Pilih Kecamatan');
                }
            }

            /**
             * Memfilter dan mengisi dropdown Desa berdasarkan ID Kecamatan.
             */
            function filterDesa(kecamatanId) {
                const selectedId = String(kecamatanId);
                const selectedOpt = subdistrictSelect.querySelector(`option[value="${selectedId}"]`);
                const selectedText = selectedOpt ? selectedOpt.text : '';

                if (namaKecamatanInput) namaKecamatanInput.value = selectedText;

                // Reset dropdown di bawahnya
                resetDropdown(villageSelect, 'Pilih Kecamatan Dulu');
                if (namaDesaInput) namaDesaInput.value = '';

                if (selectedId) {
                    const filteredDesas = allDesas.filter(d => String(d.subdistrict_id) === selectedId);
                    populateDropdown(villageSelect, filteredDesas, 'Pilih Desa');
                }
            }

            /**
             * Mengisi input hidden nama_desa berdasarkan ID Desa.
             */
            function setDesaName(desaId) {
                const selectedId = String(desaId);
                const selectedOpt = villageSelect.querySelector(`option[value="${selectedId}"]`);
                const selectedText = selectedOpt ? selectedOpt.text : '';
                if (namaDesaInput) namaDesaInput.value = selectedText;
            }

            // --- 👆 BATAS FUNGSI HELPER UNTUK DROPDOWN ---


            /**
             * Fungsi reloadDraft yang sudah diperbaiki.
             * TIDAK LAGI MENGGUNAKAN dispatchEvent untuk me-load data.
             */
            const reloadDraft = async () => {
                const currentReg = getCurrentReg();
                if (currentReg) {
                    // 1. Ambil data mentah dari IDB
                    const draftData = await idb.getDraft(currentReg, storeName);
                    if (!draftData) {
                        console.warn(`Draft dengan REG ${currentReg} tidak ditemukan di IDB.`);
                        return;
                    }

                    // 2. Ambil ID yang tersimpan
                    const restoredKabId = draftData.id_regency;
                    const restoredKecId = draftData.id_subdistrict;
                    const restoredDesaId = draftData.id_village;

                    // 3. Panggil restoreDraftToForm DULU
                    // Ini akan mengisi Nama Tambak, Luas, DAN regencySelect.value
                    await idb.restoreDraftToForm(form, currentReg, [storeName], signaturePads);

                    // 4. Restore attachments
                    await restoreAttachments(currentReg);

                    // 5. SEKARANG, jalankan filter & set value secara manual
                    // Ini jauh lebih stabil daripada dispatchEvent
                    if (restoredKabId) {
                        // 1. Panggil filter pertama secara manual
                        // Nilai regencySelect.value sudah di-set oleh restoreDraftToForm
                        filterKecamatan(restoredKabId);

                        // Karena filterKecamatan sinkron, kita bisa langsung set nilainya
                        if (restoredKecId) {
                            subdistrictSelect.value = restoredKecId;

                            // 2. Panggil filter kedua secara manual
                            filterDesa(restoredKecId);

                            // Karena filterDesa sinkron, kita bisa langsung set nilainya
                            if (restoredDesaId) {
                                villageSelect.value = restoredDesaId;

                                // 3. Panggil set nama desa
                                setDesaName(restoredDesaId);
                            }
                        }
                    }
                }
            };

            // --- 3. LOGIKA UNTUK LAMPIRAN FOTO ---
            const saveAllAttachmentsToIDB = async () => {
                const currentReg = getCurrentReg();
                if (!currentReg) return;
                const attachments = [];
                // Ambil semua input file attachment, termasuk yang bawaan (KTP, Petani, NPWP)
                lampiranContainer.querySelectorAll('.attachment-input').forEach(input => {
                    const preview = input.closest('.attachment-box').querySelector(
                        '.attachment-preview');
                    if (preview && preview.src.startsWith('data:image')) {
                        attachments.push({
                            id: input.id,
                            name: input.name,
                            base64: preview.src
                        });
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
                    <label for="${newId}" class="form-label attachment-label" style="display: ${base64 ? 'none' : 'flex'};"><i class="fas fa-plus"></i><span>${id ? (id === 'foto_ktp' ? 'Foto KTP *' : (id === 'foto_petani' ? 'Foto Petani *' : 'Foto NPWP *')) : 'Foto Lainnya'}</span></label>
                    <input class="form-control attachment-input" type="file" id="${newId}" name="${newName}" accept="image/*">
                    <img src="${base64 || ''}" class="attachment-preview" alt="Preview ${id ? id.split('_').pop().toUpperCase() : 'Tambahan'}" style="display: ${base64 ? 'block' : 'none'};">
                    <button type="button" class="remove-attachment-btn" style="display: ${base64 ? 'block' : 'none'};">&times;</button>
                </div>
            </div>`;

                // Untuk lampiran bawaan, kita tidak menambah field baru, hanya update tampilannya.
                if (id && (id === 'foto_ktp' || id === 'foto_petani' || id === 'foto_npwp')) {
                    const existingWrapper = document.getElementById(id).closest('.attachment-wrapper');
                    if (existingWrapper) {
                         // Hanya update elemen preview dan label
                        const box = existingWrapper.querySelector('.attachment-box');
                        const preview = box.querySelector('.attachment-preview');
                        const label = box.querySelector('.attachment-label');
                        const removeBtn = box.querySelector('.remove-attachment-btn');

                        if (base64) {
                            preview.src = base64;
                            preview.style.display = 'block';
                            label.style.display = 'none';
                            removeBtn.style.display = 'block';
                        } else {
                            preview.src = '';
                            preview.style.display = 'none';
                            label.style.display = 'flex';
                            removeBtn.style.display = 'none';
                        }
                    }
                } else {
                    // Untuk lampiran tambahan, tambahkan ke container
                    lampiranContainer.insertAdjacentHTML('beforeend', newAttachmentHTML);
                }
            };

            // Fungsi untuk membersihkan satu attachment (digunakan oleh tombol hapus)
            const clearAttachment = async (wrapperElement) => {
                const input = wrapperElement.querySelector('.attachment-input');
                const preview = wrapperElement.querySelector('.attachment-preview');
                const label = wrapperElement.querySelector('.attachment-label');
                const removeBtn = wrapperElement.querySelector('.remove-attachment-btn');

                if (input.id === 'foto_ktp' || input.id === 'foto_petani' || input.id === 'foto_npwp') {
                    // Untuk lampiran bawaan, hanya hapus file dan tampilkan label lagi
                    input.value = null; // Clear input file
                    preview.src = '';
                    preview.style.display = 'none';
                    label.style.display = 'flex';
                    removeBtn.style.display = 'none';
                } else {
                    // Untuk lampiran tambahan, hapus seluruh div
                    wrapperElement.remove();
                }
                await saveAllAttachmentsToIDB(); // Simpan perubahan ke IDB
            };

            const restoreAttachments = async (reg) => {
                const draftData = await idb.getDraft(reg, storeName);
                
                // Hapus semua lampiran tambahan yang mungkin ada
                lampiranContainer.querySelectorAll('.attachment-wrapper:not(:has(#foto_ktp)):not(:has(#foto_petani)):not(:has(#foto_npwp))').forEach(w => w.remove());
                attachmentCounter = 0;

                const savedAttachments = draftData.form_attachments;
                if (savedAttachments && Array.isArray(savedAttachments)) {
                    savedAttachments.forEach(att => {
                        const existingInput = document.getElementById(att.id);
                        if (existingInput) {
                            // Untuk lampiran bawaan (KTP, Petani, NPWP)
                            addAttachmentField(att.id, att.name, att.base64);
                            const box = existingInput.closest('.attachment-box');
                            box.querySelector('.remove-attachment-btn').style.display = 'block';
                        } else {
                            // Untuk lampiran tambahan
                            addAttachmentField(att.id, att.name, att.base64);
                        }
                    });
                } else {
                     // Reset tampilan lampiran bawaan jika tidak ada data tersimpan
                    ['foto_ktp', 'foto_petani', 'foto_npwp'].forEach(id => {
                        const existingInput = document.getElementById(id);
                        if(existingInput) {
                            clearAttachment(existingInput.closest('.attachment-wrapper'));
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
                await reloadDraft(); // Panggil fungsi reloadDraft yang baru
            }

            // --- 5. PENGATURAN EVENT LISTENER ---

            // Panggil setupAutoSave SATU KALI SAJA.
            idb.setupAutoSave(form, getCurrentReg, storeName, 'reg');

            // Panggil setupSignaturePad SATU KALI SAJA.
            idb.setupSignaturePad(signaturePads.ttd.pad, signaturePads.ttd.clearBtn, getCurrentReg, 'ttd',
                storeName);

            // Listener 'blur' ini bagus untuk me-load draf yang ada.
            regInput.addEventListener('blur', reloadDraft);

            // Listener untuk dropdown (tidak ada perubahan di sini)
            regencySelect.addEventListener('change', function() {
                filterKecamatan(this.value);
            });

            subdistrictSelect.addEventListener('change', function() {
                filterDesa(this.value);
            });

            villageSelect.addEventListener('change', function() {
                setDesaName(this.value);
            });


            // Listener untuk lampiran foto (Diperbaiki untuk menampilkan tombol hapus)
            lampiranContainer.addEventListener('change', async (e) => {
                if (e.target.classList.contains('attachment-input')) {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = async (re) => {
                        const box = e.target.closest('.attachment-box');
                        const preview = box.querySelector('.attachment-preview');
                        const removeBtn = box.querySelector('.remove-attachment-btn'); // Ambil tombol hapus
                        preview.src = re.target.result;
                        preview.style.display = 'block';
                        box.querySelector('.attachment-label').style.display = 'none';
                        removeBtn.style.display = 'block'; // Tampilkan tombol hapus
                        await saveAllAttachmentsToIDB();
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Listener untuk tombol tambah lampiran (tidak ada perubahan).
            addAttachmentBtn.addEventListener('click', () => addAttachmentField());

            // Listener untuk tombol hapus lampiran (Diperbaiki untuk menggunakan clearAttachment)
            lampiranContainer.addEventListener('click', async (e) => {
                if (e.target.classList.contains('remove-attachment-btn')) {
                    const wrapper = e.target.closest('.attachment-wrapper');
                    if (wrapper) {
                        // Menggunakan fungsi clearAttachment untuk menghapus lampiran
                        await clearAttachment(wrapper);
                    }
                }
            });
            // end 5

            // --- 6. LOGIKA TOMBOL NAVIGASI ---
            // (Tidak ada perubahan di sini)
            document.getElementById("btnNext").addEventListener("click", async () => {
                const currentReg = getCurrentReg();
                if (!currentReg) {
                    Swal.fire('Error', 'Nomor Pendaftaran (REG) wajib diisi.', 'error');
                    regInput.focus();
                    return;
                }
                if (!form.checkValidity()) {
                    form.reportValidity();
                    Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).',
                        'warning');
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
                    // Logika penyimpanan Anda sudah benar
                    try {
                        await idb.saveDraft(currentReg, 'nama_kecamatan', namaKecamatanInput.value,
                            storeName);
                        await idb.saveDraft(currentReg, 'desa', namaDesaInput.value, storeName);
                        await idb.saveDraft(currentReg, 'kabupaten', namaKabupatenInput.value,
                            storeName);
                    } catch (e) {
                        console.error("Gagal menyimpan nama secara manual:", e);
                    }

                    // Simpan sisa form
                    idb.setupAutoSave(form, getCurrentReg, storeName, 'reg');
                    // Simpan penanda 'completed'
                    await idb.saveDraft(currentReg, 'step1_completed', true, storeName);

                    // Pindah halaman
                    window.location.href =
                        `{{ route('registration.step2.create') }}?reg=${encodeURIComponent(currentReg)}`;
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
                        document.querySelectorAll('.attachment-preview').forEach(p => {
                            p.src = '';
                            p.style.display = 'none';
                        });
                        document.querySelectorAll('.attachment-label').forEach(l => l.style
                            .display = 'flex');
                        // Sembunyikan semua tombol hapus
                        document.querySelectorAll('.remove-attachment-btn').forEach(btn => btn.style.display = 'none');
                        // Hapus lampiran tambahan
                        lampiranContainer.querySelectorAll('.attachment-wrapper:not(:has(#foto_ktp)):not(:has(#foto_petani)):not(:has(#foto_npwp))').forEach(w => w
                            .remove());


                        // Reset dropdown secara manual
                        resetDropdown(subdistrictSelect, 'Pilih Kabupaten Dulu');
                        resetDropdown(villageSelect, 'Pilih Kecamatan Dulu');
                    }
                });
            });
        });

        // --- FUNGSI TOGGLE (Tidak ada perubahan) ---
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