 

<?php $__env->startSection('inspeksi-content'); ?>
    <div class="card">
        <div class="card-body">
            <form id="form-inspeksi-step1" novalidate>
                <input type="hidden" name="id_pond" id="id_pond">

                <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN)</h3>
                <div class="bg-light rounded mb-4 p-3 text-sm">
                    Dengan menyerahkan laporan ini, inspektur internal/auditor eksternal menegaskan bahwa manajer
                    tambak/penjaga tambak telah memahami dan menyetujui isi laporan ini.
                </div>

                
                
                
                <h5 class="mb-3"><b>1. Detail dari Inspeksi</b></h5>
                <div class="row mb-3 align-items-end">
                    <div class="col-md-3">
                        <label for="pond_identifier" class="form-label fw-bold">Cari Reg / Kode Tambak</label>
                        <select name="identifier" id="pond_identifier" class="form-control" style="width: 100%;">
                            <option value="">-- Pilih atau Cari Tambak --</option>
                            <?php $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registration): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($registration->reg); ?>" data-pond-id="<?php echo e($registration->pond?->id); ?>">
                                    <?php echo e($registration->reg); ?> /
                                    <?php echo e($registration->pond?->code); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kode_inspeksi" class="form-label fw-bold">Kode Inspeksi</label>
                        <input type="text" class="form-control" id="kode_inspeksi" name="kode_inspeksi"
                            placeholder="Otomatis" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="status_awal" class="form-label fw-bold">Status Awal</label>
                        <input type="text" class="form-control" id="status_awal" name="status_awal"
                            placeholder="Status dari registrasi">
                    </div>
                    <div class="col-md-3">
                        <label for="model_inspeksi" class="form-label">Model Inspeksi</label>
                        <input type="text" class="form-control" id="model_inspeksi" name="model_inspeksi">
                    </div>
                </div>
                <table class="table table-bordered align-middle mb-4">
                    <thead class="text-center table-light">
                        <tr>
                            <th>Nama Inspektur</th>
                            <th>Nama Petani</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Jam Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" class="form-control" name="nama_inspektur"
                                    value="<?php echo e(Auth::user()->nama ?? 'Nama Inspektur'); ?>" readonly></td>
                            <td><input type="text" class="form-control" id="nama_petani_utama" name="nama_petani_utama"
                                    readonly>
                            </td>
                            <td><input type="date" class="form-control" name="tanggal_kunjungan"></td>
                            <td>
                                <div class="d-flex align-items-center gap-2"><input type="time" class="form-control"
                                        name="jam_mulai"><span>s/d</span><input type="time" class="form-control"
                                        name="jam_selesai"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="bg-light rounded mb-4 p-3 d-flex align-items-center gap-2 text-sm flex-wrap">
                    <span>Orang yang hadir:</span>
                    <select class="form-select w-auto" name="nama_hadir" id="select_nama_hadir">
                        <option value="">Pilih Nama</option>
                    </select>
                    <span>Jabatan:</span>
                    <input type="text" class="form-control w-auto" name="jabatan_hadir" placeholder="Jabatan">
                </div>

                
                
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><b>2. Operasional</b></h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary toggle-edit-btn"
                        data-target="#operasional-data">
                        <i class="bi bi-pencil-square me-1"></i> Ubah Data
                    </button>
                </div>
                <div id="operasional-data" class="editable-section">
                    <table class="table table-bordered align-middle mb-4">
                        <tbody>
                            <tr>
                                <td>Nama Tambak <br><input type="text" name="name_of_farm" class="form-control" readonly>
                                </td>
                                <td>Desa <br><input type="text" name="village" class="form-control" readonly></td>
                                <td>Kecamatan <br><input type="text" name="subdistrict" class="form-control" readonly>
                                </td>
                            </tr>
                            <tr class="table-light text-center">
                                <th>Nama</th>
                                <th>Awal Budidaya</th>
                                <th>Kemampuan Baca Tulis</th>
                            </tr>
                            <tr>
                                <td>Pemilik / Pengelola<br><input type="text" name="name_of_farmer" class="form-control"
                                        readonly></td>
                                <td><input type="date" name="awal_budidaya_pemilik" class="form-control" readonly></td>
                                <td>
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="baca_tulis_pemilik" value="bisa" id="bisa_pemilik" disabled><label
                                            class="form-check-label" for="bisa_pemilik">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_pemilik" value="tidak" id="tidak_pemilik"
                                            disabled><label class="form-check-label" for="tidak_pemilik">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Asisten Petani<br><input type="text" name="assistant_of_farmer"
                                        class="form-control" readonly></td>
                                <td><input type="date" name="awal_budidaya_asisten" class="form-control" readonly>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_asisten" value="bisa" id="bisa_asisten"
                                            disabled><label class="form-check-label" for="bisa_asisten">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_asisten" value="tidak" id="tidak_asisten"
                                            disabled><label class="form-check-label" for="tidak_asisten">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Penjaga Tambak<br><input type="text" name="name_of_caretaker" class="form-control"
                                        readonly></td>
                                <td><input type="date" name="awal_budidaya_penjaga" class="form-control" readonly>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_penjaga" value="bisa" id="bisa_penjaga"
                                            disabled><label class="form-check-label" for="bisa_penjaga">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_penjaga" value="tidak" id="tidak_penjaga"
                                            disabled><label class="form-check-label" for="tidak_penjaga">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><b>3. Data Lahan & Pengolahan</b></h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary toggle-edit-btn"
                        data-target="#lahan-data">
                        <i class="bi bi-pencil-square me-1"></i> Ubah Data
                    </button>
                </div>
                <div id="lahan-data" class="editable-section">
                    <table class="table table-bordered align-middle mb-4">
                        <tbody>
                            <tr class="table-secondary text-center">
                                <th style="width:40%">Data Lahan</th>
                                <th colspan="2" style="width:60%">Sistem Pengolahan Lahan</th>
                            </tr>
                            <tr>
                                <td valign="top">
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="total_luas" disabled><label
                                            class="form-check-label">Total Luas</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="total_luas" readonly> Ha
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="luas_efektif" disabled><label
                                            class="form-check-label">Luas Efektif</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="luas_efektif" readonly> Ha
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="jumlah_petakan" disabled><label
                                            class="form-check-label">Jumlah Petakan</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="jumlah_petakan" readonly>
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="petakan_pembagi" disabled><label
                                            class="form-check-label">Petakan Pembagi</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="petakan_pembagi" readonly>
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="tandon" disabled><label
                                            class="form-check-label">Tandon</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="tandon_ket" readonly>
                                    </div>
                                    <div class="form-check"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="lainnya" disabled><label
                                            class="form-check-label">Lainnya</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="lainnya_ket" readonly>
                                    </div>
                                </td>
                                <td colspan="2" valign="top">
                                    <div class="form-check form-check-inline"><input type="radio"
                                            class="form-check-input" name="status_lahan" value="Milik Pribadi"
                                            disabled><label class="form-check-label">Milik Pribadi</label></div>
                                    <div class="form-check form-check-inline"><input type="radio"
                                            class="form-check-input" name="status_lahan" value="Kolektif" disabled><label
                                            class="form-check-label">Kolektif/Kerjasama</label></div>
                                    <div class="form-check form-check-inline"><input type="radio"
                                            class="form-check-input" name="status_lahan" value="Perusahaan"
                                            disabled><label class="form-check-label">Perusahaan</label></div>
                                    <div id="sewaWrapper" class="form-check mt-2" style="display:none;"><input
                                            type="checkbox" class="form-check-input" name="sewa" value="1"
                                            disabled><label class="form-check-label">Sewa dari</label><input
                                            type="date" class="form-control d-inline-block w-25 ms-2" name="sewa_dari"
                                            readonly><span class="ms-2">Masa sewa sampai</span><input type="date"
                                            class="form-control d-inline-block w-25 ms-2" name="sewa_sampai" readonly>
                                    </div>
                                    <div class="mt-3"><label class="form-label">Legalitas Lahan</label>
                                        <textarea class="form-control" name="legalitas_lahan" rows="2" readonly></textarea>
                                    </div>
                                    <div class="mt-3"><label class="form-label">Jenis Ijin yang dimiliki</label><input
                                            type="text" class="form-control" name="jenis_ijin" readonly></div>
                                    <div class="mt-3"><label class="form-label">Apakah ada pelanggaran hukum terhadap
                                            operasional</label>
                                        <textarea class="form-control" name="pelanggaran" rows="2" readonly></textarea>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                
                
                <h5 class="mb-3"><b>4. Tebar Benih & Panen</b></h5>
                <strong>● Tebar Benih</strong>
                <div class="ms-3 mt-2">
                    ➤ <strong>Windu (Shrimp)</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-2">
                            <thead class="text-center table-light">
                                <tr>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th style="width: 20%;">Tipe & Umur (hari)</th>
                                    <th>Jumlah Tebar</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th style="width: 18%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="windu-tbody">
                                <?php for($i = 0; $i < 3; $i++): ?>
                                    <tr>
                                        <td><input type="date" name="windu_data[<?php echo e($i); ?>][tanggal]"
                                                class="form-control"></td>
                                        <td>
                                            <div class="form-check"><input type="checkbox" class="form-check-input"
                                                    name="windu_data[<?php echo e($i); ?>][tipe_benur]"
                                                    onchange="toggleNextInput(this)"><label class="form-check-label">Benur
                                                    (PL):</label></div>
                                            <input type="number" class="form-control form-control-sm mt-1"
                                                name="windu_data[<?php echo e($i); ?>][umur_benur]" placeholder="Umur"
                                                style="display: none;">

                                            <div class="form-check mt-2"><input type="checkbox" class="form-check-input"
                                                    name="windu_data[<?php echo e($i); ?>][tipe_gl]"
                                                    onchange="toggleNextInput(this)"><label
                                                    class="form-check-label">Gelondongan (GL):</label></div>
                                            <input type="number" class="form-control form-control-sm mt-1"
                                                name="windu_data[<?php echo e($i); ?>][umur_gl]" placeholder="Umur"
                                                style="display: none;">
                                        </td>
                                        <td><input type="number" name="windu_data[<?php echo e($i); ?>][jumlah_tebar]"
                                                class="form-control"></td>
                                        <td><input type="text" name="windu_data[<?php echo e($i); ?>][kedokan]"
                                                class="form-control"></td>
                                        <td><input type="text" name="windu_data[<?php echo e($i); ?>][beli_dari]"
                                                class="form-control"></td>
                                        <td>
                                            <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                                        value="<?php echo e($ket); ?>"
                                                        name="windu_data[<?php echo e($i); ?>][keterangan][]"><label
                                                        class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i
                                                    class="bi bi-trash"></i></button></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row"
                        data-target="#windu-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>

                <div class="ms-3 mt-3">
                    ➤ <strong>Bandeng (Milkfish)</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-2">
                            <thead class="text-center table-light">
                                <tr>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th style="width: 20%;">Tipe</th>
                                    <th>Jumlah Tebar</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th style="width: 18%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bandeng-tbody">
                                <?php for($i = 0; $i < 3; $i++): ?>
                                    <tr>
                                        <td><input type="date" name="bandeng_data[<?php echo e($i); ?>][tanggal]"
                                                class="form-control"></td>
                                        <td>
                                            <div class="form-check"><input class="form-check-input" type="radio"
                                                    value="nener" name="bandeng_data[<?php echo e($i); ?>][tipe]"><label
                                                    class="form-check-label">Nener</label></div>
                                            <div class="form-check"><input class="form-check-input" type="radio"
                                                    value="gelondongan"
                                                    name="bandeng_data[<?php echo e($i); ?>][tipe]"><label
                                                    class="form-check-label">Gelondongan</label></div>
                                        </td>
                                        <td><input type="number" name="bandeng_data[<?php echo e($i); ?>][jumlah_tebar]"
                                                class="form-control"></td>
                                        <td><input type="text" name="bandeng_data[<?php echo e($i); ?>][kedokan]"
                                                class="form-control"></td>
                                        <td><input type="text" name="bandeng_data[<?php echo e($i); ?>][beli_dari]"
                                                class="form-control"></td>
                                        <td>
                                            <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                                        value="<?php echo e($ket); ?>"
                                                        name="bandeng_data[<?php echo e($i); ?>][keterangan][]"><label
                                                        class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i
                                                    class="bi bi-trash"></i></button></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row"
                        data-target="#bandeng-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>

                <div class="ms-3 mt-3">
                    ➤ <strong>Spesies Lainnya</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-2">
                            <thead class="text-center table-light">
                                <tr>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th>Spesies</th>
                                    <th>Jumlah Tebar</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th style="width: 18%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="lainnya-tbody">
                                <?php for($i = 0; $i < 3; $i++): ?>
                                    <tr>
                                        <td><input type="date" name="lainnya_data[<?php echo e($i); ?>][tanggal]"
                                                class="form-control"></td>
                                        <td><input type="text" name="lainnya_data[<?php echo e($i); ?>][spesies]"
                                                class="form-control"></td>
                                        <td><input type="number" name="lainnya_data[<?php echo e($i); ?>][jumlah_tebar]"
                                                class="form-control"></td>
                                        <td><input type="text" name="lainnya_data[<?php echo e($i); ?>][kedokan]"
                                                class="form-control"></td>
                                        <td><input type="text" name="lainnya_data[<?php echo e($i); ?>][beli_dari]"
                                                class="form-control"></td>
                                        <td>
                                            <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                                        value="<?php echo e($ket); ?>"
                                                        name="lainnya_data[<?php echo e($i); ?>][keterangan][]"><label
                                                        class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i
                                                    class="bi bi-trash"></i></button></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row"
                        data-target="#lainnya-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>

                
                <div style="margin-left: 20px; margin-top: 10px;">
                    <strong>● Panen</strong>
                </div>
                <div class="px-4">
                    <table class="table table-bordered align-middle mt-2">
                        <tr>
                            <td style="width: 50%; vertical-align: top;">
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="pasca_panen" value="ya">
                                    <label class="form-check-label">Penanganan pasca panen (jelaskan):</label>
                                </div>
                                <textarea name="penanganan_pasca_panen" class="form-control" rows="2"
                                    placeholder="Contoh: disortir, dimasukkan ke cold box + es"></textarea>

                                <div class="form-check mt-3">
                                    <input type="checkbox" class="form-check-input" name="pencatatan_hasil"
                                        value="ya">
                                    <label class="form-check-label">Apakah ada pencatatan hasil panen:</label>
                                </div>
                                <input type="text" name="pencatatan_hasil_text" class="form-control mt-2"
                                    placeholder="Tuliskan hasil panen">
                            </td>
                            <td style="width: 50%; vertical-align: top;">
                                <label class="fw-bold">Cara panen yang pernah dilakukan (sebutkan):</label>
                                <textarea name="cara_panen_lain" class="form-control mt-2" rows="4"
                                    placeholder="Contoh: panen total, panen parsial, pakai jaring dll"></textarea>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" id="btnNext" class="btn btn-primary"><i
                            class="bi bi-arrow-right-circle me-1"></i> Lanjut & Simpan Draft</button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            padding-top: 5px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .readonly-row {
            background-color: #e9ecef;
            opacity: 0.8;
            cursor: not-allowed;
        }

        .readonly-row input,
        .readonly-row .btn,
        .readonly-row .form-check-input {
            pointer-events: none;
        }

        .editable-section.editing-active {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: .25rem;
            padding: 1rem;
        }

        input[readonly],
        textarea[readonly] {
            background-color: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }
    </style>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    

    <script>
        $(document).ready(function() {
            const form = $('#form-inspeksi-step1');
            const pondIdentifierSelect = $('#pond_identifier');
            const storeName = 'drafts_inspeksi';

            pondIdentifierSelect.select2({
                placeholder: "Pilih atau Cari Tambak",
                allowClear: true,
                width: '100%'
            });

            // ========================================================
            // FUNGSI INI DIPERBAIKI (URUTAN LOGIKA)
            // ========================================================
            async function loadPondData(identifier) {
                if (!identifier) {
                    resetFullForm();
                    return;
                }

                // 1. Nonaktifkan semua saat loading
                form.find('input, button, select').prop('disabled', true);

                // 2. Ambil Data Master (dari server atau cache)
                let masterData;
                try {
                    const result = await $.ajax({
                        url: `<?php echo e(route('inspeksi.getPondDetails')); ?>`,
                        type: 'GET',
                        data: {
                            identifier
                        }
                    });
                    if (result.success && result.data) {
                        masterData = result.data;
                        await idbInspeksi.saveData('master_tambak', identifier, masterData);
                    } else {
                        throw new Error("Data tidak ditemukan di server.");
                    }
                } catch (error) {
                    const cachedMaster = await idbInspeksi.restoreData('master_tambak', identifier);
                    if (cachedMaster) masterData = cachedMaster;
                    else Swal.fire('Error',
                        'Gagal memuat detail tambak. Tidak ada koneksi dan tidak ada data cache.', 'error');
                }

                // 3. Ambil Data Draft
                const draftData = await idbInspeksi.restoreData(storeName, identifier);

                // 4. Ambil ID Pond
                if (masterData && masterData.id) {
                    $('#id_pond').val(masterData.id);
                } else {
                    const opt = pondIdentifierSelect.find(`option[value="${identifier}"]`);
                    const pid = opt.data('pond-id');
                    if (pid) $('#id_pond').val(pid);
                    else $('#id_pond').val('');
                }

                // ===================================
                // PERBAIKAN UTAMA (URUTAN)
                // ===================================

                // 5. AKTIFKAN SEMUA INPUT SEBELUM MENGISI FORM
                form.find('input, button, select').prop('disabled', false);

                // 6. BARU ISI FORM-NYA (sekarang inputnya aktif)
                // Fungsi ini juga sudah diupdate untuk 'village.village_name'
                populateFullForm(masterData, draftData);

                // 7. KUNCI KEMBALI BAGIAN YANG SEHARUSNYA TERKUNCI
                $('.editable-section:not(.editing-active)').find('input, textarea, select').prop('disabled', true);

                // 8. Pastikan Select2 utama tetap aktif
                pondIdentifierSelect.prop('disabled', false);
                // ===================================
                // AKHIR PERBAIKAN
                // ===================================

                document.dispatchEvent(new CustomEvent('draftIdCreated', {
                    detail: {
                        draftId: identifier
                    }
                }));
            }

            // ========================================================
            //  Inisialisasi Halaman
            // ========================================================
            (async function initializePage() {
                if (typeof idbInspeksi === 'undefined') return console.error(
                    "Pustaka idb-inspeksi.js tidak ditemukan.");
                await idbInspeksi.init(['drafts_inspeksi', 'master_tambak']);

                $('tbody[id$="-tbody"]').each(function() {
                    $(this).data('template-row', $(this).find('tr:first').prop('outerHTML'));
                });

                const draftIdFromUrl = new URLSearchParams(window.location.search).get('draft_id');
                if (draftIdFromUrl) {
                    pondIdentifierSelect.val(draftIdFromUrl).trigger('change.select2');
                    await loadPondData(draftIdFromUrl);
                }

                setupAutoSave();
            })();

            // ========================================================
            //  Event Listeners
            // ========================================================
            pondIdentifierSelect.on('change', function() {
                const selectedId = $(this).val();
                if (selectedId) {
                    // selectedId is the registration identifier (reg) used as draft key
                    loadPondData(selectedId);
                } else {
                    resetFullForm();
                }
            });

            $('#btnNext').on('click', async function() {
                const validationErrors = validateStep1();
                if (validationErrors.length > 0) {
                    let errorHtml = '<ul class="text-start mb-0">';
                    validationErrors.forEach(err => {
                        errorHtml += `<li class="mb-1">${err}</li>`;
                    });
                    errorHtml += '</ul>';
                    Swal.fire({
                        icon: 'error',
                        title: 'Form Belum Lengkap!',
                        html: errorHtml,
                        confirmButtonText: 'Baik, saya lengkapi'
                    });
                    return;
                }
                const draftId = getDraftId();
                if (!draftId) return Swal.fire('Error', 'Harap pilih Tambak terlebih dahulu.', 'error');

                try {
                    let obj = getCleanFormDataObject(); // Ambil data bersih
                    obj.step1_completed = true; // Tambahkan penanda selesai
                    await idbInspeksi.updateData(storeName, draftId, obj);
                    window.location.href =
                        `<?php echo e(route('inspeksi.step2.create')); ?>?draft_id=${encodeURIComponent(draftId)}`;
                } catch (err) {
                    console.error('Gagal menyimpan draft:', err);
                    Swal.fire('Error', 'Gagal menyimpan draft.', 'error');
                }
            });

            form.on('change', 'input[name*="[tipe_benur]"], input[name*="[tipe_gl]"]', function() {
                toggleNextInput(this);
            });

            $('.btn-add-row').on('click', function() {
                const $tbody = $($(this).data('target'));
                const $newRow = $($tbody.data('template-row')).clone(true);
                $newRow.removeClass('readonly-row');
                $tbody.append($newRow);
                reindexRows($tbody);
            });

            form.on('click', '.btn-delete-row', function() {
                const $row = $(this).closest('tr');
                if ($row.hasClass('readonly-row')) return;
                const $tbody = $row.closest('tbody');
                if ($tbody.find('tr:not(.readonly-row)').length >
                    0) { // Hanya hitung baris yang bisa diedit
                    if ($tbody.find('tr:not(.readonly-row)').length > 1) {
                        $row.remove();
                    } else {
                        // Reset baris terakhir jika hanya sisa satu
                        const $newRow = $($tbody.data('template-row')).clone(true);
                        $row.replaceWith($newRow);
                    }
                }
                reindexRows($tbody);
            });

            $('.toggle-edit-btn').on('click', function() {
                const targetSelector = $(this).data('target');
                const $targetSection = $(targetSelector);
                const isEditing = $targetSection.hasClass('editing-active');

                if (isEditing) {
                    $targetSection.find('input, textarea, select').not(
                        '[name="name_of_farm"], [name="village"], [name="subdistrict"]').prop(
                        'readonly', true);
                    $targetSection.find('input[type=radio], input[type=checkbox], select').prop('disabled',
                        true);
                    $targetSection.removeClass('editing-active');
                    $(this).html('<i class="bi bi-pencil-square me-1"></i> Ubah Data').removeClass(
                        'btn-secondary').addClass('btn-outline-secondary');
                } else {
                    $targetSection.find('input, textarea, select').prop('readonly', false).prop('disabled',
                        false);
                    $targetSection.addClass('editing-active');
                    $(this).html('<i class="bi bi-lock-fill me-1"></i> Kunci Data').removeClass(
                        'btn-outline-secondary').addClass('btn-secondary');
                }
            });

            // ========================================================
            //  Fungsi-Fungsi Pembantu
            // ========================================================
            // Draft ID (used as key for indexedDB) should remain the registration identifier (reg)
            const getDraftId = () => pondIdentifierSelect.val() || null;

            function setupAutoSave() {
                if (typeof idbInspeksi !== 'undefined') {
                    form.on('input change', async () => {
                        const id = getDraftId();
                        if (id) {
                            let data = getCleanFormDataObject();
                            await idbInspeksi.updateData(storeName, id, data);
                        }
                    });
                }
            }

            function reindexRows(tbody) {
                $(tbody).find('tr').each(function(rowIndex) {
                    $(this).find('[name]').each(function() {
                        const currentName = $(this).attr('name');
                        if (currentName) $(this).attr('name', currentName.replace(/\[\d+\]/g,
                            `[${rowIndex}]`));
                    });
                });
            }

            function toggleNextInput(checkbox) {
                const inputUmur = checkbox.closest('.form-check')?.nextElementSibling;
                if (inputUmur && inputUmur.tagName === 'INPUT') {
                    inputUmur.style.display = checkbox.checked ? 'block' : 'none';
                    if (!checkbox.checked) inputUmur.value = '';
                }
            }

            function resetFullForm() {
                const selectedPond = pondIdentifierSelect.val();
                form[0].reset();
                pondIdentifierSelect.val(selectedPond).trigger('change.select2');
                $('#select_nama_hadir').empty().append('<option value="">Pilih Nama</option>');
                $('.editable-section').removeClass('editing-active').find('input, textarea, select').prop(
                    'readonly', true).prop('disabled', true);
                $('.toggle-edit-btn').html('<i class="bi bi-pencil-square me-1"></i> Ubah Data').removeClass(
                    'btn-secondary').addClass('btn-outline-secondary');
                $('tbody[id$="-tbody"]').each(function() {
                    const $tbody = $(this);
                    $tbody.empty();
                    for (let i = 0; i < 3; i++) {
                        if ($tbody.data('template-row')) {
                            $tbody.append($($tbody.data('template-row')).clone(true));
                        }
                    }
                    reindexRows($tbody);
                });
            }

            // ========================================================
            // FUNGSI INI DIPERBAIKI (UNTUK village_name)
            // ========================================================
            function populateFullForm(masterData, draftData) {
                resetFullForm();

                // Tahap 1: Isi data master (sebagai basis)
                if (masterData) {
                    const fill = (selector, value) => form.find(selector).val(value || '').trigger('input');
                    const fillRadio = (name, value) => {
                        if (value) form.find(`input[name="${name}"][value="${value}"]`).prop('checked', true);
                    };
                    const farmer = masterData.farmer || {};

                    fill('#nama_petani_utama', farmer.name_of_farmer);
                    fill('input[name="name_of_farm"]', masterData.name_of_farm);

                    // --- PERBAIKAN UNTUK DESA ---
                    fill('input[name="village"]', masterData.village?.village_name);
                    fill('input[name="subdistrict"]', masterData.subdistrict?.subdistrict_name);
                    // --- AKHIR PERBAIKAN ---

                    fill('input[name="status_awal"]', masterData.registered_by_initials);

                    fill('input[name="name_of_farmer"]', farmer.name_of_farmer);
                    fill('input[name="awal_budidaya_pemilik"]', farmer.start_of_cultivation_owner);
                    fillRadio('baca_tulis_pemilik', farmer.literacy_owner);
                    fill('input[name="assistant_of_farmer"]', farmer.assistant_of_farmer);
                    fill('input[name="awal_budidaya_asisten"]', farmer.start_of_cultivation_assistant);
                    fillRadio('baca_tulis_asisten', farmer.literacy_assistant);
                    fill('input[name="name_of_caretaker"]', farmer.name_of_caretaker);
                    fill('input[name="awal_budidaya_penjaga"]', farmer.start_of_cultivation_caretaker);
                    fillRadio('baca_tulis_penjaga', farmer.literacy_caretaker);

                    fill('input[name="total_luas"]', masterData.total_area);
                    fill('input[name="luas_efektif"]', masterData.effective_area);
                    fill('input[name="jumlah_petakan"]', masterData.number_of_plots);
                    fill('textarea[name="legalitas_lahan"]', masterData.land_legality);
                    fill('input[name="jenis_ijin"]', masterData.permit_type);
                    fillRadio('status_lahan', masterData.legality_of_farm);
                    if (masterData.legality_of_farm !== 'Milik Pribadi') $('#sewaWrapper').show();

                    const selectHadir = $('#select_nama_hadir');
                    if (farmer.name_of_farmer) selectHadir.append(
                        `<option value="${farmer.name_of_farmer}">${farmer.name_of_farmer}</option>`);
                    if (farmer.name_of_caretaker) selectHadir.append(
                        `<option value="${farmer.name_of_caretaker}">${farmer.name_of_caretaker}</option>`);
                    if (farmer.assistant_of_farmer) selectHadir.append(
                        `<option value="${farmer.assistant_of_farmer}">${farmer.assistant_of_farmer}</option>`);
                }

                // Tahap 2: Timpa dengan data dari draft untuk field STATIS
                if (draftData) {
                    idbInspeksi.restoreToForm(form[0], draftData);
                }

                // Tahap 3: Rekonstruksi & Isi tabel DINAMIS (Tebar Benih) dari draft
                if (draftData) {
                    ['windu', 'bandeng', 'lainnya'].forEach(type => {
                        const dataKey = `${type}_data`;
                        const $tbody = $(`#${type}-tbody`);
                        const templateRow = $tbody.data('template-row');

                        if (draftData[dataKey] && Array.isArray(draftData[dataKey])) {
                            $tbody.empty();

                            draftData[dataKey].forEach((rowData, index) => {
                                if (!rowData) return;

                                const $newRow = $(templateRow).clone(true);

                                $newRow.find('[name$="[tanggal]"]').val(rowData.tanggal || '');
                                $newRow.find('[name$="[jumlah_tebar]"]').val(rowData.jumlah_tebar ||
                                    '');
                                $newRow.find('[name$="[kedokan]"]').val(rowData.kedokan || '');
                                $newRow.find('[name$="[beli_dari]"]').val(rowData.beli_dari || '');
                                if (type === 'lainnya') {
                                    $newRow.find('[name$="[spesies]"]').val(rowData.spesies || '');
                                }

                                if (rowData.keterangan && Array.isArray(rowData.keterangan)) {
                                    rowData.keterangan.forEach(ketValue => {
                                        $newRow.find(
                                            `input[name$="[keterangan][]"][value="${ketValue}"]`
                                            ).prop('checked', true);
                                    });
                                }

                                if (type === 'windu') {
                                    if (rowData.tipe_benur) {
                                        const cb = $newRow.find('[name$="[tipe_benur]"]').prop(
                                            'checked', true);
                                        $newRow.find('[name$="[umur_benur]"]').val(rowData
                                            .umur_benur || '');
                                        toggleNextInput(cb[0]);
                                    }
                                    if (rowData.tipe_gl) {
                                        const cb = $newRow.find('[name$="[tipe_gl]"]').prop(
                                            'checked', true);
                                        $newRow.find('[name$="[umur_gl]"]').val(rowData.umur_gl ||
                                            '');
                                        toggleNextInput(cb[0]);
                                    }
                                } else if (type === 'bandeng') {
                                    if (rowData.tipe) {
                                        $newRow.find(
                                                `input[name$="[tipe]"][value="${rowData.tipe}"]`)
                                            .prop('checked', true);
                                    }
                                }

                                $tbody.append($newRow);
                            });
                            reindexRows($tbody);
                        }
                    });
                }

                // Tahap 4: Kunci baris riwayat dari master (setelah semua data draft dimuat)
                if (masterData) {
                    const lockAndFillRow = ($tbody, seedData, type) => {
                        if (!seedData || !Object.keys(seedData).length || !seedData.date) return;
                        const $row = $tbody.find('tr:first');
                        if ($row.length === 0) return;

                        $row.addClass('readonly-row').find('input, select, button').prop('disabled', true);
                        $row.find('[name$="[tanggal]"]').val(seedData.date);
                        $row.find('[name$="[jumlah_tebar]"]').val(seedData.total_release);
                        $row.find('[name$="[kedokan]"]').val(seedData.number_of_pond);

                        if (type === 'windu') {
                            $row.find('[name$="[beli_dari]"]').val(seedData.name_of_supplier);
                            const stockType = String(seedData.type_of_stock).toLowerCase();
                            if (stockType.includes('benur')) {
                                const cb = $row.find('[name$="[tipe_benur]"]').prop('checked', true);
                                $row.find('[name$="[umur_benur]"]').val(seedData.stock_age);
                                toggleNextInput(cb[0]);
                            }
                        } else {
                            $row.find('[name$="[beli_dari]"]').val(seedData.source_of_stock);
                            if (type === 'bandeng' && seedData.type_of_stock) {
                                $row.find(`[name$="[tipe]"][value="${seedData.type_of_stock.toLowerCase()}"]`)
                                    .prop('checked', true);
                            }
                            if (type === 'lainnya') {
                                $row.find('[name$="[spesies]"]').val(seedData.species);
                            }
                        }
                    };
                    lockAndFillRow($('#windu-tbody'), masterData.latest_shrimp_seed_spread, 'windu');
                    lockAndFillRow($('#bandeng-tbody'), masterData.latest_milkfish_seed_spread, 'bandeng');
                    lockAndFillRow($('#lainnya-tbody'), masterData.latest_other_species_seed_spread, 'lainnya');
                }

                $('input[name*="[tipe_benur]"], input[name*="[tipe_gl]"]', form).each(function() {
                    toggleNextInput(this);
                });
            }

            function validateStep1() {
                const errors = [];
                if (!$('#pond_identifier').val()) errors.push('<b>Kode Tambak</b> harus dipilih.');
                if (!$('input[name="tanggal_kunjungan"]').val()) errors.push(
                    '<b>Tanggal Kunjungan</b> harus diisi.');
                if (!$('input[name="jam_mulai"]').val() || !$('input[name="jam_selesai"]').val()) errors.push(
                    '<b>Jam Kunjungan</b> harus diisi.');
                return errors;
            }

            // ========================================================
            // FUNGSI INI DIPERBAIKI (AGAR BISA MENYIMPAN DATA DISABLED)
            // ========================================================
            function getCleanFormDataObject() {
                // 1. Temukan SEMUA input yang 'disabled' (termasuk .readonly-row DAN .editable-section)
                const disabledInputs = form.find('[name]').filter(function() {
                    return $(this).is(':disabled');
                });

                // 2. Aktifkan sementara semua input yang disabled
                disabledInputs.prop('disabled', false);

                // 3. Ambil FormData (sekarang semua data akan terambil)
                const fd = new FormData(form[0]);
                let obj = (typeof idbInspeksi?._formDataToObject === 'function') ?
                    idbInspeksi._formDataToObject(fd) :
                    Object.fromEntries(fd.entries());

                // 4. Kembalikan ke state 'disabled' semula
                disabledInputs.prop('disabled', true);

                // 5. Proses sisa data (ini sudah benar dari kode Anda sebelumnya)
                obj = collectCheckboxData(obj);
                return obj;
            }

            function collectCheckboxData(formDataObject) {
                ['windu', 'bandeng', 'lainnya'].forEach(type => {
                    $(`#${type}-tbody tr:not(.readonly-row)`).each(function() {
                        const rowIndex = $(this).index();
                        const key = `${type}_data[${rowIndex}][keterangan][]`;
                        const checkedValues = $(this).find(`input[name='${key}']:checked`).map(
                            function() {
                                return $(this).val();
                            }).get();
                        delete formDataObject[key];
                        if (checkedValues.length > 0) formDataObject[key] = checkedValues;
                    });
                });
                return formDataObject;
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('inspektur.inspeksi.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/inspeksi/step1-rutin.blade.php ENDPATH**/ ?>