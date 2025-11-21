@extends('inspektur.registration.index')

@section('registration-content')
    {{-- Link Font Awesome & CSS untuk lampiran foto (DARI STEP 1) --}}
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
            object-fit: cover;
            /* Tambahan agar gambar proporsional */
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
        }

        .attachment-wrapper {
            position: relative;
        }
    </style>

    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">
                DAFTAR PERTANYAAN AWAL UNTUK <br>
                TAMBAK BUDIDAYA UDANG WINDU ECOSHRIMP<br>
                <small class="text-muted">-untuk pengelola-</small>
            </h3>
            <hr>
            <form id="form-step3" class="row g-3" method="POST" action="{{ route('registration.step3.store') }}" novalidate>
                @csrf

                {{-- vb;Bagian 1: Detail Inspeksi --}}
                <strong>1. Detail dari Inspeksi</strong>
                <table class="table table-bordered align-middle">
                    <tr>
                        <td style="width: 33%; vertical-align: top;">
                            <label class="form-label">Tanggal Kunjungan:</label>
                            <input type="date" class="form-control mb-2" name="tanggal">
                            <label class="form-label">Jam Kunjungan:</label>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="time" class="form-control" name="jam_mulai">
                                <span>s/d</span>
                                <input type="time" class="form-control" name="jam_selesai">
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- Bagian 2: Operasional --}}
                <strong class="mt-4">2. Operasional</strong>
                <table class="table table-bordered">
                    <tr>
                        <td style="width: 40%;"><label class="form-label">Nama Tambak</label><input type="text"
                                class="form-control" name="nama_tambak" readonly></td>
                        <td style="width: 30%;"><label class="form-label">Kecamatan</label><input type="text"
                                class="form-control" name="nama_kecamatan" readonly></td>
                        <td style="width: 30%;"><label class="form-label">Desa</label><input type="text"
                                class="form-control" name="desa" readonly></td>
                    </tr>

                    <tr>
                        <td colspan="3">
                            <label class="form-label">Nama, sejak kapan, dan kemampuan baca tulis dari:</label>
                            <div class="row mt-2">
                                {{-- Bagian Pengelola --}}
                                <div class="col-md-6">
                                    {{-- PERUBAHAN: Dari radio button ke checkbox 'centang_pengelola' --}}
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="centang_pengelola"
                                            id="centang_pengelola" value="1">
                                        <label class="form-check-label" for="centang_pengelola">Pengelola:</label>
                                    </div>

                                    {{-- Inputan terkait Pengelola --}}
                                    <input type="text" class="form-control mb-2 mt-1" name="nama_petani"
                                        placeholder="Nama Pengelola/pemilik">
                                    <label class="form-label">Sejak</label>
                                    <input type="date" class="form-control mb-2" name="sejak_petani" placeholder="Tahun">

                                    {{-- Radio button kemampuan (tetap radio karena pilihan tunggal: Bisa atau Tidak) --}}
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_petani" value="bisa"
                                            id="kemampuan_petani_bisa">
                                        <label class="form-check-label" for="kemampuan_petani_bisa">Bisa</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_petani" value="tidak"
                                            id="kemampuan_petani_tidak">
                                        <label class="form-check-label" for="kemampuan_petani_tidak">Tidak</label>
                                    </div>
                                </div>

                                {{-- Bagian Anemer --}}
                                <div class="col-md-6">
                                    {{-- PERUBAHAN: Dari radio button ke checkbox 'centang_anemer' --}}
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="centang_anemer"
                                            id="centang_anemer" value="1">
                                        <label class="form-check-label" for="centang_anemer">Anemer:</label>
                                    </div>

                                    {{-- Inputan terkait Anemer --}}
                                    <input type="text" class="form-control mb-2 mt-1" name="nama_anemer"
                                        placeholder="Nama Anemer">
                                    <label class="form-label">Sejak</label>
                                    <input type="date" class="form-control mb-2" name="sejak_anemer" placeholder="Tahun">

                                    {{-- Radio button kemampuan (tetap radio karena pilihan tunggal: Bisa atau Tidak) --}}
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_anemer" value="bisa"
                                            id="kemampuan_anemer_bisa">
                                        <label class="form-check-label" for="kemampuan_anemer_bisa">Bisa</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_anemer" value="tidak"
                                            id="kemampuan_anemer_tidak">
                                        <label class="form-check-label" for="kemampuan_anemer_tidak">Tidak</label>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="3">
                            <label class="form-label">Pengambil Keputusan dalam Manajemen Lahan</label><br>
                            @foreach (['pengelola', 'anemer', 'pendega', 'kwintalan'] as $role)
                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox"
                                        name="keputusan[]" value="{{ $role }}"><label
                                        class="form-check-label">{{ ucfirst($role) }}</label></div>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Status Lahan</label>
                                    <select class="form-select" name="status_tanah" id="status_tanah">
                                        <option value="">-- Pilih --</option>
                                        <option value="Sertifikat">Sertifikat</option>
                                        <option value="Petok D">Petok (D)</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <div id="statusTanahLainnya" style="display: none; margin-top:10px;"><label
                                            class="form-label">Keterangan Lainnya</label><input type="text"
                                            class="form-control" name="status_tanah_lainnya"></div>
                                    <label class="form-label mt-2">Cara Pembuktian:</label><br>
                                    @foreach (['fotokopi' => 'Fotokopi', 'bppn' => 'Konfirmasi dari BPPN'] as $val => $label)
                                        <div class="form-check"><input class="form-check-input" type="checkbox"
                                                name="pembuktian[]" value="{{ $val }}"><label
                                                class="form-check-label">{{ $label }}</label></div>
                                    @endforeach
                                    <input type="text" class="form-control mt-2" name="pembuktian_lain"
                                        placeholder="Lainnya...">
                                    {{-- tambahan revisi presentasi september --}}
                                    <h6 class="mt-4">Upload Bukti Pendukung (Opsional)</h6>
                                    <div id="lampiran-step3-container" class="row g-3">
                                        {{-- Kontainer ini akan diisi oleh JavaScript --}}
                                    </div>
                                    <div class="col-12 mt-3">
                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                            id="add-attachment-step3-btn">
                                            <i class="fas fa-plus"></i> Tambah Bukti
                                        </button>
                                    </div>
                                    {{-- end --}}
                                    <div class="row mt-2">
                                        <div class="col"><label class="form-label">Total Luas Lahan (ha)</label><input
                                                type="number" class="form-control" name="luas" readonly></div>
                                        <div class="col"><label class="form-label">Dibuka Tahun</label><input type="number"
                                                class="form-control" name="tahun_dibuka"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Status Pengelolaan Lahan</label>
                                    <select class="form-select" name="status_kepemilikan" id="status_kepemilikan">
                                        <option value="">-- Pilih --</option>
                                        <option value="Milik Pribadi">Pribadi</option>
                                        <option value="Kolektif">Kolektif</option>
                                        <option value="Perusahaan">Perusahaan</option>
                                        <option value="Sewa">Sewa</option>
                                    </select>
                                    <div class="mt-2" id="nama_perusahaan_wrapper" style="display:none;"><label
                                            class="form-label">Nama Perusahaan</label><input type="text"
                                            class="form-control" name="nama_perusahaan"></div>
                                    <div class="mt-2" id="sewa_wrapper" style="display:none;">
                                        <label class="form-label">Disewa dari</label><input type="text" class="form-control"
                                            name="disewa_dari">
                                        <label class="form-label mt-2">Masa Sewa</label>
                                        <div class="row">
                                            <div class="col"><input type="date" class="form-control"
                                                    name="tanggal_mulai_sewa"></div>
                                            <div class="col"><input type="date" class="form-control"
                                                    name="tanggal_selesai_sewa"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Benih</label> <br>
                                    <label class="form-label">Nama supplier yang sering dipakai: </label> <br>
                                    <label class="form-label mt-1">a) Hatchery PL</label><input type="text"
                                        class="form-control" name="hatchery_pl">
                                    <label class="form-label mt-1">b) Gelondongan</label><input type="text"
                                        class="form-control" name="gelondongan">
                                    <label class="form-label mt-1">c) Nener/Gelondongan bandeng</label><input type="text"
                                        class="form-control" name="nener">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Penjualan</label>
                                    <select class="form-select" name="penjualan" id="penjualanSelect">
                                        <option value="">-- Pilih --</option>
                                        <option value="lelang">Lelang</option>
                                        <option value="tebas">Tebas</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                    <div id="penjualanLainnyaWrapper" style="display: none; margin-top:10px;"><label
                                            class="form-label">Sebutkan Lainnya</label><input type="text"
                                            class="form-control" name="penjualan_lainnya"></div>
                                    <label class="form-label mt-2">Jelaskan cara & metode penjualan</label>
                                    <textarea class="form-control mt-2" name="penjualan_keterangan"></textarea>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- Bagian 3: Pencatatan --}}
                <strong class="mt-4">3. Pencatatan</strong>
                <table class="table table-bordered">
                    {{-- GANTI KODE <TR> UNTUK PERTANYAAN (a) DENGAN INI --}}
                    <tr>
                        <td>
                            <label class="form-label">a) Apakah pembelian barang seperti benih, kapur, pupuk
                                dicatat?</label><br>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pencatatan_pembelian" value="tidak"
                                    id="pembelian_tidak">
                                <label class="form-check-label" for="pembelian_tidak">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pencatatan_pembelian" value="ya"
                                    id="pembelian_ya">
                                <label class="form-check-label" for="pembelian_ya">Ya</label>
                            </div>

                            <div id="pencatatan_pembelian_wrapper"
                                style="display: none; margin-top: 10px; padding: 10px; border: 1px dashed #ccc; border-radius: 5px;">
                                <label class="form-label">Jelaskan bagaimana:</label>
                                <input type="text" class="form-control" name="pencatatan_pembelian_keterangan"
                                    placeholder="Jelaskan bagaimana jika Ya">

                                <label class="form-label mt-2">Upload Bukti Catatan Kertas (Opsional):</label>
                                <input type="file" class="form-control form-control-sm" id="file_pembelian"
                                    accept="image/*">

                                <input type="hidden" name="pencatatan_pembelian_base64" id="pencatatan_pembelian_base64">

                                <div id="preview_pembelian_wrapper" class="mt-2"
                                    style="display: none; position: relative; max-width: 150px;">
                                    <img id="preview_pembelian_img" src="" alt="Preview" class="img-thumbnail">
                                    <button type="button" id="clear_pembelian" class="btn btn-danger btn-sm"
                                        style="position: absolute; top: 5px; right: 5px;">&times;</button>
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- GANTI KODE <TR> UNTUK PERTANYAAN (b) DENGAN INI --}}
                    <tr>
                        <td>
                            <label class="form-label">b) Apakah hasil panen/penjualan dicatat?</label><br>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pencatatan_penjualan" value="tidak"
                                    id="penjualan_tidak">
                                <label class="form-check-label" for="penjualan_tidak">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pencatatan_penjualan" value="ya"
                                    id="penjualan_ya">
                                <label class="form-check-label" for="penjualan_ya">Ya</label>
                            </div>

                            <div id="pencatatan_penjualan_wrapper"
                                style="display: none; margin-top: 10px; padding: 10px; border: 1px dashed #ccc; border-radius: 5px;">
                                <label class="form-label">Jelaskan bagaimana:</label>
                                <input type="text" class="form-control" name="pencatatan_penjualan_keterangan"
                                    placeholder="Jelaskan bagaimana jika Ya">

                                <label class="form-label mt-2">Upload Bukti Catatan Kertas (Opsional):</label>
                                <input type="file" class="form-control form-control-sm" id="file_penjualan"
                                    accept="image/*">

                                <input type="hidden" name="pencatatan_penjualan_base64" id="pencatatan_penjualan_base64">

                                <div id="preview_penjualan_wrapper" class="mt-2"
                                    style="display: none; position: relative; max-width: 150px;">
                                    <img id="preview_penjualan_img" src="" alt="Preview" class="img-thumbnail">
                                    <button type="button" id="clear_penjualan" class="btn btn-danger btn-sm"
                                        style="position: absolute; top: 5px; right: 5px;">&times;</button>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered align-middle">
                    <tr>
                        <td style="width: 33%; vertical-align: top; text-align:center;">
                            <label class="form-label d-block mb-2">Tanda Tangan Inspektur:</label>
                            <div>
                                <canvas id="signature-pad-inspektur"
                                    style="border:1px solid #ccc; display:block; margin:0 auto;"></canvas>
                                <button type="button" id="clear-inspektur"
                                    class="btn btn-warning btn-sm mt-2">Hapus</button>
                                <input type="hidden" name="ttd_inspektur">
                            </div>
                        </td>

                        <td style="width: 34%; vertical-align: top; text-align:center;">
                            <label class="form-label d-block mb-2">Tanda Tangan Pengelola:</label>
                            <div>
                                <canvas id="signature-pad-hadir"
                                    style="border:1px solid #ccc; display:block; margin:0 auto;"></canvas>
                                <button type="button" id="clear-hadir" class="btn btn-warning btn-sm mt-2">Hapus</button>
                                <input type="hidden" name="ttd_hadir">
                            </div>
                        </td>

                    </tr>
                </table>

                {{-- Tombol Navigasi --}}
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i>
                        Kembali ke
                        Step 2</button>
                    <div>
                        <button type="reset" class="btn btn-danger me-2">Reset</button>

                        <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 4 <i
                                class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="{{ asset('js/idb.js') }}"></script>

    <script>
        function setupFileUpload(fileInputId, hiddenInputId, previewWrapperId, previewImgId, clearBtnId) {
            const fileInput = document.getElementById(fileInputId);
            const hiddenInput = document.getElementById(hiddenInputId);
            const previewWrapper = document.getElementById(previewWrapperId);
            const previewImg = document.getElementById(previewImgId);
            const clearBtn = document.getElementById(clearBtnId);

            if (!fileInput || !hiddenInput || !previewWrapper || !previewImg || !clearBtn) {
                console.warn(`[FileUpload Setup] Elemen dengan ID: ${fileInputId} atau turunannya tidak ditemukan.`);
                return;
            }

            fileInput.addEventListener('change', e => {
                const file = e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = re => {
                    const base64 = re.target.result;
                    hiddenInput.value = base64; // Simpan Base64 di input tersembunyi
                    previewImg.src = base64;
                    previewWrapper.style.display = 'block';

                    // Picu auto-save dari idb.js
                    hiddenInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                };
                reader.readAsDataURL(file);
            });

            clearBtn.addEventListener('click', () => {
                fileInput.value = null; // Hapus file dari input
                hiddenInput.value = ''; // Hapus Base64
                previewImg.src = '';
                previewWrapper.style.display = 'none';

                // Picu auto-save dari idb.js
                hiddenInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            });
        }

        document.addEventListener("DOMContentLoaded", async function () {
            const form = document.getElementById('form-step3');
            const storeName = "step3";

            // ================== FUNGSI BARU UNTUK MENGATUR CANVAS ==================
            function resizeCanvas(canvasElement) {
                // Dapatkan rasio piksel perangkat untuk hasil yang tajam di layar retina
                const ratio = Math.max(window.devicePixelRatio || 1, 1);

                // Atur lebar dan tinggi ATRIBUT (resolusi internal) canvas
                // agar sesuai dengan lebar wadahnya (<td>)
                canvasElement.width = canvasElement.offsetWidth * ratio;
                canvasElement.height = canvasElement.offsetHeight * ratio;

                // Skalakan konteks gambar agar goresan sesuai
                canvasElement.getContext("2d").scale(ratio, ratio);
            }

            // 1. Ambil 'reg' dari URL
            const urlParams = new URLSearchParams(window.location.search);
            const currentReg = urlParams.get('reg');
            if (!currentReg) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Nomor Pendaftaran (REG) tidak ditemukan.',
                    icon: 'error'
                })
                    .then(() => {
                        window.location.href = `{{ route('registration.step1.create') }}`;
                    });
                return;
            }
            const getCurrentReg = () => currentReg;

            const canvasInspektur = document.getElementById("signature-pad-inspektur");
            const canvasHadir = document.getElementById("signature-pad-hadir");

            resizeCanvas(canvasInspektur);
            resizeCanvas(canvasHadir);

            // 2. Setup Signature Pads
            const signaturePads = {
                ttd_inspektur: {
                    pad: new SignaturePad(canvasInspektur),
                    clearBtn: document.getElementById("clear-inspektur"),
                },
                ttd_hadir: {
                    pad: new SignaturePad(canvasHadir),
                    clearBtn: document.getElementById("clear-hadir"),
                }
            };


            // 3. Inisialisasi & Muat Data Draf
            await idb.initDraft();
            await idb.restoreDraftToForm(form, currentReg, ['step1', storeName], signaturePads);

            const lampiranContainer = document.getElementById('lampiran-step3-container');
            // Ganti addAttachmentBtn menjadi btn yang benar:
            const addAttachmentBtn = document.getElementById('add-attachment-step3-btn');
            let attachmentCounter = 0; // Untuk file tambahan

            // 2. Fungsi untuk menyimpan SEMUA lampiran ke IDB (VERSI PERBAIKAN)
            const saveAllAttachmentsToIDB = async () => {
                const currentReg = getCurrentReg(); // Fungsi ini sudah ada di kodemu
                if (!currentReg) return;

                const attachments = [];
                // QuerySelectorALL untuk mendapatkan SEMUA elemen preview yang ada
                lampiranContainer.querySelectorAll('.attachment-preview').forEach(preview => {
                    const base64 = preview.getAttribute('data-base64');
                    const type = preview.getAttribute('data-type');
                    const wrapper = preview.closest('.attachment-wrapper');
                    const input = wrapper ? wrapper.querySelector('.attachment-input') : null;

                    // Hanya simpan yang punya base64 dan name yang benar
                    if (input && input.name === 'pembuktian_files[]' && base64 && type) {
                        attachments.push({
                            id: input.id,
                            name: input.name,
                            base64: base64,
                            type: type
                        });
                    }
                });

                // Menyimpan array 'attachments' ke dalam key 'pembuktian_step3_attachments' di IDB
                await idb.saveDraft(currentReg, 'pembuktian_step3_attachments', attachments, storeName);
                console.log(`[Debug] ${attachments.length} lampiran tambahan disimpan ke IDB (${storeName}.pembuktian_step3_attachments)`);
            };

            // 3. Fungsi untuk menambah kotak upload baru (VERSI PERBAIKAN)
            const addAttachmentField = (id = null, base64 = null, fileType = null) => {
                // Tentukan ID
                const newId = id || `lampiran_tambahan_${++attachmentCounter}`;
                // Penting: Gunakan nama yang sama agar dikirim sebagai array ke Laravel
                const newName = 'pembuktian_files[]';

                let previewHTML;
                let labelStyle = 'flex';
                if (base64) {
                    labelStyle = 'none'; // Sembunyikan label jika ada preview
                    if (fileType && fileType.startsWith('image/')) {
                        // Jika gambar
                        previewHTML = `<img src="${base64}" class="attachment-preview" alt="Preview Tambahan"
                                                 style="display: block;" data-type="${fileType}" data-base64="${base64}">`;
                    } else if (fileType) {
                        // Jika bukan gambar (misal PDF)
                        previewHTML = `<div class="attachment-preview d-flex align-items-center justify-content-center"
                                                 style="display: flex; width: 100%; height: 100%;" data-type="${fileType}" data-base64="${base64}">
                                                 <i class="fas fa-file-pdf" style="font-size: 4rem; color: #dc3545;" title="File PDF"></i>
                                                </div>`;
                    }
                }

                // Jika tidak ada base64, gunakan default preview kosong
                if (!previewHTML) {
                    previewHTML = `<img src="" class="attachment-preview" alt="Preview Tambahan" style="display: none;" data-type="" data-base64="">`;
                }

                const newAttachmentHTML = `
                    <div class="col-md-4 attachment-wrapper mt-3">
                        <div class="attachment-box">
                            <label for="${newId}" class="form-label attachment-label" style="display: ${labelStyle};">
                                <i class="fas fa-plus"></i>
                                <span>Bukti Pendukung</span>
                            </label>
                            <input class="form-control attachment-input" type="file" id="${newId}" name="${newName}" accept="image/*,application/pdf">
                            ${previewHTML}
                            <button type="button" class="remove-attachment-btn">&times;</button>
                        </div>
                    </div>`;
                lampiranContainer.insertAdjacentHTML('beforeend', newAttachmentHTML);
            };

            // 4. Fungsi untuk me-restore lampiran dari IDB saat halaman dimuat
            const restoreAttachments = async (reg) => {
                const draftData = await idb.getDraft(reg, storeName);
                if (!draftData) return;

                // Bersihkan dulu jika ada (walaupun seharusnya kosong)
                lampiranContainer.querySelectorAll('.attachment-wrapper').forEach(w => w.remove());
                attachmentCounter = 0;

                const savedAttachments = draftData.pembuktian_step3_attachments; // Ambil dari key 'pembuktian_step3_attachments'

                if (savedAttachments && Array.isArray(savedAttachments)) {
                    console.log(`[Debug] Me-restore ${savedAttachments.length} lampiran dari IDB (Step3).`);
                    savedAttachments.forEach(att => {
                        // Ini adalah lampiran tambahan, buat kotaknya
                        addAttachmentField(att.id, att.base64, att.type);
                        // Sesuaikan counter untuk penambahan baru berikutnya
                        const num = parseInt(att.id.replace('lampiran_tambahan_', ''));
                        if (!isNaN(num) && num > attachmentCounter) {
                            attachmentCounter = num;
                        }
                    });
                } else {
                    console.log("[Debug] Tidak ada 'pembuktian_step3_attachments' di draf IDB step3.");
                }
            };

            // 5. Panggil restoreAttachments (Ini PENTING)
            await restoreAttachments(currentReg);


            // 6. Event Listener untuk 'Tambah Bukti'
            addAttachmentBtn.addEventListener('click', () => {
                addAttachmentField();
            });


            // 7. Event Listener untuk 'Hapus' (pada tombol X)
            lampiranContainer.addEventListener('click', async (e) => {
                if (e.target.classList.contains('remove-attachment-btn')) {
                    e.target.closest('.attachment-wrapper').remove();
                    await saveAllAttachmentsToIDB(); // Simpan perubahan ke IDB
                }
            });

            // 8. Event Listener untuk 'Change' (saat file dipilih)
            lampiranContainer.addEventListener('change', async (e) => {
                if (e.target.classList.contains('attachment-input')) {
                    const file = e.target.files[0];
                    if (!file) return;

                    const isImage = file.type.startsWith('image/');
                    const isPdf = file.type === 'application/pdf';
                    const box = e.target.closest('.attachment-box');
                    const label = box.querySelector('.attachment-label');

                    // Hapus preview lama (jika ada)
                    let preview = box.querySelector('.attachment-preview');
                    if (preview) {
                        preview.remove();
                    }

                    const reader = new FileReader();
                    reader.onload = async (re) => {
                        const base64 = re.target.result;
                        let newPreviewHTML = '';

                        if (isImage) {
                            newPreviewHTML = `<img src="${base64}" class="attachment-preview" alt="Preview"
                                                         style="display: block;" data-type="${file.type}" data-base64="${base64}">`;
                        } else if (isPdf) {
                            newPreviewHTML = `<div class="attachment-preview d-flex align-items-center justify-content-center"
                                                         style="display: flex; width: 100%; height: 100%;" data-type="${file.type}" data-base64="${base64}">
                                                         <i class="fas fa-file-pdf" style="font-size: 4rem; color: #dc3545;" title="File PDF"></i>
                                                        </div>`;
                        } else {
                            // Tipe file lain tidak didukung
                            Swal.fire('Error', 'Tipe file tidak didukung. Harap upload Gambar (jpg, png) atau PDF.', 'error');
                            e.target.value = null; // Reset input file
                            label.style.display = 'flex'; // Tampilkan label lagi
                            return;
                        }

                        // Masukkan preview baru ke dalam box
                        box.insertAdjacentHTML('beforeend', newPreviewHTML);
                        label.style.display = 'none'; // Sembunyikan label

                        await saveAllAttachmentsToIDB(); // Simpan ke IDB
                    };
                    reader.readAsDataURL(file);
                }
            });


            // setupFileUpload untuk input pencatatan (yang sudah ada)
            setupFileUpload(
                'file_pembelian',
                'pencatatan_pembelian_base64',
                'preview_pembelian_wrapper',
                'preview_pembelian_img',
                'clear_pembelian'
            );

            setupFileUpload(
                'file_penjualan',
                'pencatatan_penjualan_base64',
                'preview_penjualan_wrapper',
                'preview_penjualan_img',
                'clear_penjualan'
            );


            // --- Logika Tambahan untuk Restore Tampilan ---

            // 1. Tampilkan wrapper jika 'ya' terpilih
            const pembelianYa = document.querySelector('input[name="pencatatan_pembelian"][value="ya"]');
            if (pembelianYa && pembelianYa.checked) {
                document.getElementById('pencatatan_pembelian_wrapper').style.display = 'block';
            }

            const penjualanYa = document.querySelector('input[name="pencatatan_penjualan"][value="ya"]');
            if (penjualanYa && penjualanYa.checked) {
                document.getElementById('pencatatan_penjualan_wrapper').style.display = 'block';
            }

            // 2. Tampilkan preview gambar dari Base64
            const base64Pembelian = document.getElementById('pencatatan_pembelian_base64').value;
            if (base64Pembelian) {
                document.getElementById('preview_pembelian_img').src = base64Pembelian;
                document.getElementById('preview_pembelian_wrapper').style.display = 'block';
            }

            const base64Penjualan = document.getElementById('pencatatan_penjualan_base64').value;
            if (base64Penjualan) {
                document.getElementById('preview_penjualan_img').src = base64Penjualan;
                document.getElementById('preview_penjualan_wrapper').style.display = 'block';
            }

            // 4. Atur Auto-Save
            idb.setupAutoSave(form, getCurrentReg, storeName);
            for (const name in signaturePads) {
                const {
                    pad,
                    clearBtn
                } = signaturePads[name];
                idb.setupSignaturePad(pad, clearBtn, getCurrentReg, name, storeName);
            }

            // 5. Event Listeners untuk Tampilan (Toggle)
            document.getElementById('status_tanah').addEventListener('change', function () {
                document.getElementById('statusTanahLainnya').style.display = (this.value ===
                    'Lainnya') ?
                    'block' : 'none';
            });
            document.getElementById('status_kepemilikan').addEventListener('change', function () {
                document.getElementById('nama_perusahaan_wrapper').style.display = (this.value ===
                    'Perusahaan') ? 'block' : 'none';
                document.getElementById('sewa_wrapper').style.display = (this.value === 'Sewa') ?
                    'block' : 'none';
            });
            document.getElementById('penjualanSelect').addEventListener('change', function () {
                document.getElementById('penjualanLainnyaWrapper').style.display = (this.value ===
                    'lainnya') ? 'block' : 'none';
            });

            // Listener untuk Pencatatan Pembelian
            const radioPembelian = document.querySelectorAll('input[name="pencatatan_pembelian"]');
            const wrapperPembelian = document.getElementById('pencatatan_pembelian_wrapper');
            radioPembelian.forEach(radio => {
                radio.addEventListener('change', function () {
                    wrapperPembelian.style.display = (this.value === 'ya') ? 'block' : 'none';
                });
            });

            // Listener untuk Pencatatan Penjualan
            const radioPenjualan = document.querySelectorAll('input[name="pencatatan_penjualan"]');
            const wrapperPenjualan = document.getElementById('pencatatan_penjualan_wrapper');
            radioPenjualan.forEach(radio => {
                radio.addEventListener('change', function () {
                    wrapperPenjualan.style.display = (this.value === 'ya') ? 'block' : 'none';
                });
            });

            // 6. Logika Tombol Navigasi (DIPERBAIKI)
            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href =
                    `{{ route('registration.step2.create') }}?reg=${encodeURIComponent(currentReg)}`;
            });

            // 6. Logika Tombol Navigasi (DIPERBAIKI)
            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href =
                    `{{ route('registration.step2.create') }}?reg=${encodeURIComponent(currentReg)}`;
            });

            document.getElementById("btnNext").addEventListener("click", async () => {
                try {
                    // 1. Simpan tanda tangan DAHULU (Pastikan data base64 TTD terisi)
                    // Lakukan konversi TTD sebelum validasi form
                    for (const name in signaturePads) {
                        const inputElement = form.elements.namedItem(name);
                        if (inputElement && !signaturePads[name].pad.isEmpty()) {
                            inputElement.value = signaturePads[name].pad.toDataURL();
                        } else if (inputElement) {
                            inputElement.value = '';
                        }
                    }

                    // 2. Lakukan Validasi Browser (HTML5 Validation)
                    if (!form.checkValidity()) {
                        form.reportValidity();
                        Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).', 'warning');
                        return;
                    }

                    // 3. Simpan SEMUA data form (termasuk input hidden base64 dari TTD) ke IndexedDB
                    await idb.saveDraftFromForm(form, currentReg, storeName, signaturePads);

                    // 4. Simpan SEMUA lampiran tambahan ke IDB
                    await saveAllAttachmentsToIDB();

                    // 5. Tampilkan Konfirmasi SweetAlert
                    const confirm = await Swal.fire({
                        title: "Lanjut ke Step 4?",
                        text: "Data untuk Step 3 sudah disimpan dalam draf.",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Ya, Lanjut",
                        cancelButtonText: "Batal",
                    });

                    if (confirm.isConfirmed) {

                        // Tandai bahwa step3 sudah submit
                         await idb.saveDraft(currentReg, 'step3_submit', '1', 'step3');
                        // 6. Tandai step ini sebagai selesai di draf
                        await idb.saveDraft(currentReg, 'step3_completed', true, storeName);

                        // 7. Navigasi ke Step 4
                        window.location.href =
                            `{{ route('registration.step4.create') }}?reg=${encodeURIComponent(currentReg)}`;
                    }
                } catch (error) {
                    console.error('Error saat memproses Next Step:', error);
                    Swal.fire({
                        title: 'Error Jaringan/Database!',
                        text: 'Terjadi kesalahan saat menyimpan data draf. Harap coba lagi atau hubungi administrator. (Detail: ' + error.message + ')',
                        icon: 'error'
                    });
                }
            });
        });
    </script>
@endsection
