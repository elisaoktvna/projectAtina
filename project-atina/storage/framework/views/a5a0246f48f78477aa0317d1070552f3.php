 

<?php $__env->startSection('inspeksi-content'); ?>
<div class="card">
    <div class="card-body">
        <form id="form-inspeksi-step2" novalidate>
            <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN) - Bagian 2</h3>

            <h5 class="mb-3 mt-4"><b>5. Detail Panen, Bahan Penunjang & Budidaya</b></h5>

            
            <strong>● Panen</strong>
            <div class="ms-0 ms-md-3 mt-2">
                ➤ <strong>Windu</strong>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle responsive-table">
                        <thead class="text-center table-light">
                            <tr>
                                <th scope="col">Periode</th>
                                <th scope="col">Total Panen (kg)</th>
                                <th scope="col">Petak Panen</th>
                                <th scope="col">Pembeli</th>
                                <th scope="col">Keterangan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="panen-windu-tbody">
                            <?php for($i = 0; $i < 3; $i++): ?>
                            <tr>
                                <td data-label="Periode">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <input type="date" name="panen_windu[<?php echo e($i); ?>][mulai]" class="form-control" style="min-width: 140px;">
                                        <span>s/d</span>
                                        <input type="date" name="panen_windu[<?php echo e($i); ?>][selesai]" class="form-control" style="min-width: 140px;">
                                    </div>
                                </td>
                                <td data-label="Total Panen (kg)"><input type="number" name="panen_windu[<?php echo e($i); ?>][total_panen]" class="form-control" placeholder="kg"></td>
                                <td data-label="Petak Panen"><input type="text" name="panen_windu[<?php echo e($i); ?>][petak]" class="form-control"></td>
                                <td data-label="Pembeli"><input type="text" name="panen_windu[<?php echo e($i); ?>][pembeli]" class="form-control"></td>
                                <td data-label="Keterangan">
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Sudah"><label class="form-check-label">Sudah</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Rencana"><label class="form-check-label">Rencana</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Baik"><label class="form-check-label">Baik</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Cukup"><label class="form-check-label">Cukup</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Kurang"><label class="form-check-label">Kurang</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Gagal"><label class="form-check-label">Gagal</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Total"><label class="form-check-label">Total</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Culik"><label class="form-check-label">Culik</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[<?php echo e($i); ?>][keterangan][]" value="Sisa"><label class="form-check-label">Sisa</label></div>
                                    </div>
                                    <input type="text" name="panen_windu[<?php echo e($i); ?>][keterangan_text]" class="form-control mt-2" placeholder="Keterangan tambahan">
                                </td>
                                <td data-label="Aksi"><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row w-100"><i class="bi bi-trash"></i> <span class="d-inline d-md-none">Hapus Baris</span></button></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#panen-windu-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>

            <div class="ms-0 ms-md-3 mt-3">
                ➤ <strong>Spesies lainnya</strong>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mt-2 responsive-table">
                        <thead class="text-center table-light">
                            <tr>
                                <th scope="col">Periode</th>
                                <th scope="col">Total Panen (kg)</th>
                                <th scope="col">Spesies</th>
                                <th scope="col">Petak Panen</th>
                                <th scope="col">Pembeli</th>
                                <th scope="col">Keterangan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="panen-lainnya-tbody">
                            <?php for($i = 0; $i < 3; $i++): ?>
                                <tr>
                                    <td data-label="Periode"><input type="date" name="spesies_lainnya[<?php echo e($i); ?>][tanggal]" class="form-control"></td>
                                    <td data-label="Total Panen (kg)"><input type="number" name="spesies_lainnya[<?php echo e($i); ?>][total_panen]" class="form-control" placeholder="kg"></td>
                                    <td data-label="Spesies"><input type="text" name="spesies_lainnya[<?php echo e($i); ?>][spesies]" class="form-control"></td>
                                    <td data-label="Petak Panen"><input type="text" name="spesies_lainnya[<?php echo e($i); ?>][petak_panen]" class="form-control"></td>
                                    <td data-label="Pembeli"><input type="text" name="spesies_lainnya[<?php echo e($i); ?>][pembeli]" class="form-control"></td>
                                    <td data-label="Keterangan"><input type="text" name="spesies_lainnya[<?php echo e($i); ?>][keterangan]" class="form-control"></td>
                                    <td data-label="Aksi"><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row w-100"><i class="bi bi-trash"></i> <span class="d-inline d-md-none">Hapus Baris</span></button></td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#panen-lainnya-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>

            <div class="mt-3 p-3 border rounded">
                <div class="row gy-2">
                    <div class="col-12">
                        <label class="fw-bold">Catatan Panen:</label>
                        <div class="ms-2">
                            <div class="form-check"><input type="radio" class="form-check-input" name="catatan_panen" value="Tersedia"><label class="form-check-label">Tersedia</label></div>
                            <div class="form-check"><input type="radio" class="form-check-input" name="catatan_panen" value="Tidak Tersedia"><label class="form-check-label">Tidak Tersedia</label></div>
                        </div>
                    </div>
                    <div class="col-12" data-toggle-container>
                         <label class="fw-bold">Petani mendapat bukti transaksi penjualan berupa nota:</label>
                         <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                             <div class="form-check mb-0"><input type="radio" class="form-check-input" name="transaksi" value="Tidak"><label class="form-check-label">Tidak</label></div>
                             <div class="form-check mb-0"><input type="radio" class="form-check-input" name="transaksi" value="Ya"><label class="form-check-label">Ya, jelaskan</label></div>
                         </div>
                         <div class="mt-2 toggle-target" style="display: none;">
                             <input type="text" name="transaksi_text" class="form-control form-control-sm" style="max-width: 300px;" placeholder="Jelaskan bukti transaksi...">
                         </div>
                    </div>
                </div>
                <small class="d-block mt-2"><i>(Inspektur melampirkan bukti foto pencatatan panen dan bukti transaksi penjualan)</i></small>
                <div class="photo-upload-area mt-2" id="photo-area-panen" data-name="foto_panen">
                    <div class="photo-upload-slot add-photo-btn"><i class="bi bi-plus-lg"></i></div>
                </div>
            </div>

            <strong class="d-block mt-4">● Pemakaian Bahan Penunjang</strong> <small>(antibiotik, pupuk, saporin, bengeran, pestisida, dll)</small>
            <div class="ms-0 ms-md-3 mt-2">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mt-2 responsive-table">
                        <thead class="text-center table-light"><tr><th scope="col">Tanggal</th><th scope="col">Jenis/Nama Produk</th><th scope="col">Petak</th><th scope="col">Kuantitas (Kg)</th><th scope="col">Asal Beli</th><th scope="col">Keterangan</th><th scope="col">Aksi</th></tr></thead>
                        <tbody id="bahan-penunjang-tbody">
                            <?php for($i = 0; $i < 3; $i++): ?>
                            <tr>
                                <td data-label="Tanggal">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <input type="date" name="bahan_penunjang[<?php echo e($i); ?>][mulai]" class="form-control" style="min-width: 140px;">
                                        <span>s/d</span>
                                        <input type="date" name="bahan_penunjang[<?php echo e($i); ?>][selesai]" class="form-control" style="min-width: 140px;">
                                    </div>
                                </td>
                                <td data-label="Jenis/Nama Produk"><input type="text" name="bahan_penunjang[<?php echo e($i); ?>][jenis_produk]" class="form-control"></td>
                                <td data-label="Petak"><input type="text" name="bahan_penunjang[<?php echo e($i); ?>][petak_pengguna]" class="form-control"></td>
                                <td data-label="Kuantitas (Kg)"><input type="number" name="bahan_penunjang[<?php echo e($i); ?>][kuantitas]" class="form-control" placeholder="kg"></td>
                                <td data-label="Asal Beli"><input type="text" name="bahan_penunjang[<?php echo e($i); ?>][asal_beli]" class="form-control"></td>
                                <td data-label="Keterangan"><input type="text" name="bahan_penunjang[<?php echo e($i); ?>][keterangan]" class="form-control"></td>
                                <td data-label="Aksi"><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row w-100"><i class="bi bi-trash"></i> <span class="d-inline d-md-none">Hapus Baris</span></button></td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#bahan-penunjang-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>

            <div class="mt-3 p-3 border rounded">
                <div class="row gy-2">
                    <div class="col-12">
                        <label class="fw-bold">Catatan penggunaan bahan penunjang:</label>
                        <div class="ms-2">
                            <div class="form-check"><input type="radio" class="form-check-input" name="catatan_penggunaan" value="Tersedia"><label class="form-check-label">Tersedia</label></div>
                            <div class="form-check"><input type="radio" class="form-check-input" name="catatan_penggunaan" value="Tidak Tersedia"><label class="form-check-label">Tidak Tersedia</label></div>
                        </div>
                    </div>
                     <div class="col-12" data-toggle-container>
                         <label class="fw-bold">Petani mendapatkan bukti pembelian bahan penunjang:</label>
                         <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                             <div class="form-check mb-0"><input type="radio" class="form-check-input" name="bukti" value="Tidak"><label class="form-check-label">Tidak</label></div>
                             <div class="form-check mb-0"><input type="radio" class="form-check-input" name="bukti" value="Ya"><label class="form-check-label">Ya, jelaskan</label></div>
                         </div>
                         <div class="mt-2 toggle-target" style="display: none;">
                             <input type="text" name="bukti_text" class="form-control form-control-sm" style="max-width: 300px;" placeholder="Jelaskan bukti pembelian...">
                         </div>
                    </div>
                </div>
                <small class="d-block mt-2"><i>(Inspektur melampirkan bukti foto pencatatan bahan penunjang dan bukti transaksi pembelian bahan penunjang)</i></small>
                <div class="photo-upload-area mt-2" id="photo-area-bahan" data-name="foto_bahan">
                    <div class="photo-upload-slot add-photo-btn"><i class="bi bi-plus-lg"></i></div>
                </div>
            </div>

            <strong class="d-block mt-4">● Budidaya</strong>
            <div class="row mt-2 g-3">
                <div class="col-md-6 col-lg-3">
                    <label class="form-label">Peralatan yang digunakan:</label>
                    <textarea name="peralatan_digunakan" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label">Manajemen pengelolaan air:</label>
                    <textarea name="manajemen_air" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label">Pengelolaan air buangan:</label>
                    <textarea name="pengelolaan_air_buangan" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label">Manajemen pakan selama budidaya:</label>
                    <textarea name="manajemen_pakan" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <h5 class="mb-3 mt-4"><b>6. Predator Kontrol</b></h5>
            <div class="row g-3">
                <div class="col-lg-4 col-md-6" data-toggle-container>
                    <label class="form-label">Predator/satwa liar dikendalikan dengan tindakan mematikan:</label>
                    <div class="mt-1">
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mematikan" value="Ya"><label class="form-check-label">Ya</label></div>
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mematikan" value="Tidak"><label class="form-check-label">Tidak</label></div>
                    </div>
                    <div class="mt-2 toggle-target" style="display: none;">
                        <textarea name="predator_mematikan_ket" class="form-control" rows="2" placeholder="Jelaskan jika Ya..."></textarea>
                    </div>
                </div>
                 <div class="col-lg-4 col-md-6" data-toggle-container>
                    <label class="form-label">Predator/satwa liar pernah ditemukan mati tidak sengaja:</label>
                    <div class="mt-1">
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mati" value="Ya"><label class="form-check-label">Ya</label></div>
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mati" value="Tidak"><label class="form-check-label">Tidak</label></div>
                    </div>
                    <div class="mt-2 toggle-target" style="display: none;">
                        <textarea name="predator_mati_ket" class="form-control" rows="2" placeholder="Jelaskan jika Ya..."></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <label class="form-label">Cara pencegahan predator masuk:</label>
                    <textarea name="bahan_atau_alat" class="form-control mt-1" rows="3"></textarea>
                </div>
            </div>

            <h5 class="mb-3 mt-4"><b>7. Lingkungan, Kebersihan & Manajemen Penyakit</b></h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lahan budidaya dibangun pada tahun:</label>
                    <input type="text" name="tahun_budidaya" class="form-control mt-1">
                </div>
                <div class="col-md-6" data-toggle-container>
                    <label class="form-label">Terjadi perluasan wilayah setelah tahun 1980:</label>
                    <div class="mt-1">
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="perluasan" value="Tidak"><label class="form-check-label">Tidak</label></div>
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="perluasan" value="Ya"><label class="form-check-label">Ya, Jelaskan</label></div>
                    </div>
                    <div class="mt-2 toggle-target" style="display: none;">
                        <textarea name="perluasan_keterangan" class="form-control" rows="2" placeholder="Jelaskan jika Ya..."></textarea>
                    </div>
                </div>
            </div>
            <div class="mt-3"><label class="form-label"><b>Apakah lokasi tambak pada wilayah hutan lindung/konservasi, jelaskan:</b></label><textarea name="lokasi_hutan" class="form-control mt-1" rows="3"></textarea></div>
            <div class="mt-3"><label class="form-label">Bagaimana pengelolaan sampah:</label><textarea name="pengelolaan_sampah" class="form-control mt-1" rows="2"></textarea></div>
            <div class="mt-3"><label class="form-label">Lokasi tambak:</label><input type="text" name="lokasi_tambak" class="form-control mt-1"></div>
            <div class="mt-3"><label class="form-label">Apakah ada potensi kontaminasi terhadap budidaya dan produk:</label><textarea name="kontaminasi" class="form-control mt-1" rows="2"></textarea></div>
            <div class="mt-3"><label class="form-label">Bagaimana mengelola buangan tidak mempengaruhi lingkungan pertanian:</label><textarea name="pengelolaan_buangan" class="form-control mt-1" rows="2"></textarea></div>
            <div class="mt-3"><label class="form-label"><b>Bagaimana pengelolaan kesehatan udang, penanganan penyakit dan kematian udang (jelaskan):</b></label><textarea name="kesehatan_udang" class="form-control mt-1" rows="3"></textarea></div>


            
            <div class="d-flex justify-content-between mt-4">
                <button type="button" id="btn-to-step-1" class="btn btn-secondary"><i class="bi bi-arrow-left-circle me-1"></i> Kembali</button>
                <button type="button" id="btn-to-step-3" class="btn btn-primary">Lanjut <i class="bi bi-arrow-right-circle ms-1"></i></button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<style>
    .photo-upload-area { display: flex; flex-wrap: wrap; gap: 10px; }
    .photo-upload-slot { width: 100px; height: 100px; border: 2px dashed #ccc; border-radius: 8px; display: flex; justify-content: center; align-items: center; cursor: pointer; position: relative; overflow: hidden; }
    .photo-upload-slot.add-photo-btn { font-size: 2.5rem; color: #aaa; }
    .photo-upload-slot.add-photo-btn:hover { background-color: #f8f9fa; color: #888; }
    .photo-upload-slot img { width: 100%; height: 100%; object-fit: cover; }
    .photo-upload-slot .remove-photo-btn { position: absolute; top: 2px; right: 2px; width: 24px; height: 24px; background-color: rgba(0,0,0,0.6); color: white; border: none; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 14px; line-height: 1; cursor: pointer; opacity: 0; transition: opacity 0.2s; }
    .photo-upload-slot:hover .remove-photo-btn { opacity: 1; }

    /* CSS Untuk tabel responsif */
    @media screen and (max-width: 768px) {
        .responsive-table thead { display: none; }
        .responsive-table tr { display: block; margin-bottom: 1.5rem; border: 1px solid #ddd; border-radius: .25rem; padding: 1rem; }
        .responsive-table td { display: flex; justify-content: space-between; align-items: center; border: none; padding: .5rem .25rem; border-bottom: 1px solid #eee; }
        .responsive-table td:last-child { border-bottom: none; }
        .responsive-table td[data-label="Aksi"] { justify-content: center; }
        .responsive-table td::before { content: attr(data-label); font-weight: bold; margin-right: 1rem; flex-shrink: 0; }
    }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // ========================================================
    //  INISIALISASI & KONFIGURASI
    // ========================================================
    const form = $('#form-inspeksi-step2');
    const storeName = 'drafts_inspeksi';
    const draftId = new URLSearchParams(window.location.search).get('draft_id');

    if (!draftId) {
        alert("ID Draf tidak ditemukan! Anda akan dikembalikan ke Step 1.");
        window.location.href = `<?php echo e(route('inspeksi.step1.create')); ?>`;
        return;
    }

    const getDraftId = () => draftId;

    // ========================================================
    //  FUNGSI FOTO
    // ========================================================
    function createPhotoPreview(base64, name, container) {
        const previewHtml = `
            <div class="photo-upload-slot">
                <input type="hidden" name="${name}[]" value="${base64}">
                <img src="${base64}" alt="Preview">
                <button type="button" class="remove-photo-btn" aria-label="Hapus foto">&times;</button>
            </div>
        `;
        $(container).find('.add-photo-btn').before(previewHtml);
    }

    // ===== KODE PERBAIKAN DIMULAI DI SINI =====
    function restorePhotos(draftData) {
        $('.photo-upload-area').each(function() {
            const container = this;
            const name = $(container).data('name'); // Contoh: 'foto_panen'
            const arrayName = name + '[]';          // Contoh: 'foto_panen[]'

            // 1. Cek data dengan kunci 'foto_panen[]' dan 'foto_panen', ambil mana saja yang ada.
            let rawPhotos = draftData[arrayName] || draftData[name];
            let photos = []; // Siapkan array kosong sebagai default.

            // 2. Normalisasi data menjadi array
            if (rawPhotos) {
                if (Array.isArray(rawPhotos)) {
                    // Jika sudah array, langsung gunakan.
                    photos = rawPhotos;
                } else {
                    // Jika bukan array (kemungkinan besar string), ubah menjadi array dengan satu elemen.
                    photos = [rawPhotos];
                }
            }

            // Hapus preview foto yang mungkin sudah ada
            $(container).find('.photo-upload-slot:not(.add-photo-btn)').remove();

            // 3. Tampilkan foto dari array yang sudah dinormalisasi
            if (photos.length > 0) {
                photos.forEach(base64 => {
                    if (base64) {
                        createPhotoPreview(base64, name, container);
                    }
                });
            }
        });
    }
    // ===== KODE PERBAIKAN SELESAI DI SINI =====

    form.on('click', '.add-photo-btn', function() {
        const area = $(this).closest('.photo-upload-area');
        const fileInput = $('<input type="file" accept="image/*" multiple style="display: none;">');
        fileInput.click();

        fileInput.on('change', function(event) {
            const files = event.target.files;
            if (!files) return;

            for (const file of files) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const base64 = e.target.result;
                    const name = area.data('name');
                    createPhotoPreview(base64, name, area);
                    form.trigger('input');
                };
                reader.readAsDataURL(file);
            }
        });
    });

    form.on('click', '.remove-photo-btn', function() {
        $(this).closest('.photo-upload-slot').remove();
        form.trigger('input');
    });

    // ========================================================
    //  FUNGSI UTAMA
    // ========================================================
    // ===== KODE PERBAIKAN DIMULAI DI SINI =====
    async function initializePage() {
        if (typeof idbInspeksi === 'undefined') {
            return console.error("idb-inspeksi.js tidak termuat.");
        }

        await idbInspeksi.init([storeName]);
        const draftData = await idbInspeksi.restoreData(storeName, draftId);

        if (draftData) {
            // TAHAP 1: Pulihkan foto menggunakan fungsi baru yang lebih tangguh
            restorePhotos(draftData);

            // TAHAP 2: Hapus semua kemungkinan kunci foto dari objek draft agar tidak diproses lagi.
            // Ini untuk mencegah konflik dengan restoreToForm.
            delete draftData['foto_panen'];
            delete draftData['foto_panen[]'];
            delete draftData['foto_bahan'];
            delete draftData['foto_bahan[]'];

            // TAHAP 3: Pulihkan sisa form dengan data yang sudah bersih
            await idbInspeksi.restoreToForm(form[0], draftData);
        }

        idbInspeksi.setupAutoSave(form[0], getDraftId, storeName);
        setupToggleableInputs();
    }
    // ===== KODE PERBAIKAN SELESAI DI SINI =====

    // ========================================================
    //  LOGIKA UNTUK MENAMPILKAN INPUT "YA, JELASKAN"
    // ========================================================
    function setupToggleableInputs() {
        $('input[type="radio"]').each(function() {
            const radioName = $(this).attr('name');
            const container = $(`input[name="${radioName}"]`).first().closest('[data-toggle-container]');
            const target = container.find('.toggle-target');

            if (target.length > 0) {
                if ($(`input[name="${radioName}"]:checked`).val() === 'Ya') {
                    target.show();
                } else {
                    target.hide();
                }
            }
        });

        form.on('change', 'input[type="radio"]', function() {
            const radioName = $(this).attr('name');
            const container = $(`input[name="${radioName}"]`).first().closest('[data-toggle-container]');
            const target = container.find('.toggle-target');

            if (target.length > 0) {
                if ($(this).val() === 'Ya' && this.checked) {
                    target.slideDown();
                } else {
                    target.slideUp();
                }
            }
        });
    }

    // ========================================================
    //  EVENT LISTENERS UNTUK TABEL DINAMIS
    // ========================================================
    function reindexRows(tbody) {
        $(tbody).find('tr').each(function(rowIndex) {
            $(this).find('input, textarea, select').each(function() {
                const currentName = $(this).attr('name');
                if (currentName) {
                    const newName = currentName.replace(/\[\d+\]/, `[${rowIndex}]`);
                    $(this).attr('name', newName);
                }
            });
        });
    }

    $('.btn-add-row').on('click', function() {
        const targetSelector = $(this).data('target');
        const $tbody = $(targetSelector);
        const $newRow = $tbody.find('tr:first').clone(true);
        $newRow.find('input, textarea').val('');
        $newRow.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);
        $tbody.append($newRow);
        reindexRows($tbody);
    });

    form.on('click', '.btn-delete-row', function() {
        const $row = $(this).closest('tr');
        const $tbody = $row.closest('tbody');
        if ($tbody.find('tr').length > 1) {
            $row.remove();
            reindexRows($tbody);
        } else {
            $row.find('input, textarea').val('');
            $row.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);
        }
    });

    function validateStep2() {
        const errors = [];
        if ($('input[name="catatan_panen"]:checked').length === 0) {
            errors.push('Opsi <b>Catatan Panen</b> harus dipilih.');
        }
        if ($('textarea[name="kesehatan_udang"]').val().trim() === '') {
            errors.push('Bagian <b>Pengelolaan Kesehatan Udang</b> harus diisi.');
        }
        return errors;
    }

    // Tombol navigasi
    $('#btn-to-step-1').on('click', function() {
        window.location.href = `<?php echo e(route('inspeksi.step1.create')); ?>?draft_id=${draftId}`;
    });

    $('#btn-to-step-3').on('click', async function() {
        const validationErrors = validateStep2();
        if (validationErrors.length > 0) {
            let errorHtml = '<ul class="text-start mb-0">';
            validationErrors.forEach(err => { errorHtml += `<li class="mb-1">${err}</li>`; });
            errorHtml += '</ul>';
            Swal.fire({ icon: 'error', title: 'Form Belum Lengkap!', html: errorHtml, confirmButtonText: 'Baik, saya lengkapi' });
            return;
        }

        try {
            if (typeof idbInspeksi === 'undefined') {
                throw new Error("Pustaka IndexedDB tidak ditemukan.");
            }

            const existingData = await idbInspeksi.restoreData(storeName, draftId) || {};
            const fd = new FormData(form[0]);
            const currentData = (typeof idbInspeksi._formDataToObject === 'function')
                ? idbInspeksi._formDataToObject(fd)
                : Object.fromEntries(fd.entries());
            const mergedData = { ...existingData, ...currentData };
            mergedData.step2_completed = true;

            await idbInspeksi.updateData(storeName, draftId, mergedData);
            window.location.href = `<?php echo e(route('inspeksi.step3.create')); ?>?draft_id=${draftId}`;
        } catch (err) {
            console.error('Gagal menyimpan draft atau menandai step 2 selesai:', err);
            Swal.fire('Error', 'Gagal menyimpan draft. Periksa console untuk detail.', 'error');
        }
    });

    // Jalankan inisialisasi saat halaman dimuat
    initializePage();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('inspektur.inspeksi.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/inspeksi/step2.blade.php ENDPATH**/ ?>