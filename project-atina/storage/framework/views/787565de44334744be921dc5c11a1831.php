<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <a href="<?php echo e(route('harvest.input.index_v2')); ?>" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Input Batch
    </a>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i> Terdapat Kesalahan Input!</h5>
            <hr>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <!-- Judul -->
            <div class="text-center">
                <h1 class="card-title" style="font-size:20px; margin-bottom:2px;">MONITORING PANEN</h1>
                <h6 class="fw-bold" style="font-size:15px; margin:0 0 15px 0;">
                    Untuk Panen Anggota Tambak PT. Alter Trade Indonesia (Langkah 12)
                </h6>
            </div>
            <hr style="border:1px solid #000; margin:10px 0 20px 0;">

            
            <form id="form-monitoringpanen-v2" action="<?php echo e(route('harvest.input.update_batch', $harvest->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <input type="hidden" name="species" value="<?php echo e($harvest->species ?? 'udang'); ?>">
                <input type="hidden" name="harvest_date_main" value="<?php echo e(old('harvest_date_main', date('Y-m-d'))); ?>">

                
                <h5 class="fw-bold text-primary mb-3 mt-4">A. Data Kunjungan & Tambak</h5>
                <table class="table table-bordered align-middle table-sm">
                    <tr>
                        <td style="width: 33%;"><label class="form-label small fw-bold">Tanggal</label><input type="date" class="form-control form-control-sm" name="md[tanggal]" value="<?php echo e(old('md.tanggal', date('Y-m-d'))); ?>"></td>
                        <td style="width: 33%;"><label class="form-label small fw-bold">Periode Panen</label><input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->statement_answers['nomor_panen'] ?? 'N/A'); ?>" readonly></td>
                        <td style="width: 34%;">
                            <label class="form-label small fw-bold">Kunjungan ini:</label>
                            <select name="md[kunjungan]" class="form-select form-select-sm">
                                <option value="diberitahukan" <?php echo e(old('md.kunjungan') == 'diberitahukan' ? 'selected' : ''); ?>>Diberitahukan sebelumnya</option>
                                <option value="tidak_diberitahukan" <?php echo e(old('md.kunjungan') == 'tidak_diberitahukan' ? 'selected' : ''); ?>>Tidak diberitahukan</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%;">
                            <label class="form-label small fw-bold">Jam Kunjungan</label>
                            <div class="d-flex align-items-center">
                                <input type="time" class="form-control form-control-sm me-2" name="md[jam_mulai]" style="width: 120px;" value="<?php echo e(old('md.jam_mulai')); ?>">
                                <span class="me-2">s/d</span>
                                <input type="time" class="form-control form-control-sm" name="md[jam_selesai]" style="width: 120px;" value="<?php echo e(old('md.jam_selesai')); ?>">
                            </div>
                        </td>
                        <td colspan="2">
                            <label class="form-label small fw-bold">Inspeksi terakhir adalah:</label>
                            <select name="md[last_inspeksi]" class="form-select form-select-sm">
                                <option value="monitoring" <?php echo e(old('md.last_inspeksi') == 'monitoring' ? 'selected' : ''); ?>>Monitoring panen</option>
                                <option value="internal" <?php echo e(old('md.last_inspeksi') == 'internal' ? 'selected' : ''); ?>>Inspeksi internal</option>
                                <option value="eksternal" <?php echo e(old('md.last_inspeksi') == 'eksternal' ? 'selected' : ''); ?>>Inspeksi eksternal</option>
                            </select>
                        </td>
                    </tr>
                </table>

                
                <table class="table table-bordered align-middle table-sm">
                    <tr>
                        <td style="width: 33%;">
                            <label class="form-label small fw-bold">Nama Tambak</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->pond->name_of_farm ?? '-'); ?>" readonly>
                        </td>
                        <td style="width: 33%;">
                            <label class="form-label small fw-bold">Reg</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->pond->registration->reg_code ?? '-'); ?>" readonly>
                        </td>
                        <td style="width: 34%;">
                            <label class="form-label small fw-bold">Kode</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->pond->code ?? '-'); ?>" readonly>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 33%;">
                            <label class="form-label small fw-bold">Pengelola (Petani)</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->pond->farmer->name_of_farmer ?? '-'); ?>" readonly>
                        </td>
                        <td style="width: 33%;">
                            <label class="form-label small fw-bold">Anemer</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->pond->farmer->assistant_of_farmer ?? '-'); ?>" readonly>
                        </td>
                        <td style="width: 34%;">
                            <label class="form-label small fw-bold">Pendega</label>
                            <input type="text" class="form-control form-control-sm bg-light" value="<?php echo e($harvest->pond->farmer->name_of_caretaker ?? '-'); ?>" readonly>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label class="form-label small fw-bold">Jam Kunjungan (Lain)</label>
                            <div class="d-flex align-items-center">
                                <input type="time" class="form-control form-control-sm me-2" name="md[jam_mulai2]" style="width: 120px;" value="<?php echo e(old('md.jam_mulai2')); ?>">
                                <span class="me-2">s/d</span>
                                <input type="time" class="form-control form-control-sm" name="md[jam_selesai2]" style="width: 120px;" value="<?php echo e(old('md.jam_selesai2')); ?>">
                            </div>
                        </td>
                        <td>
                            <label class="form-label small fw-bold">Kirim Ke</label>
                            <input type="text" class="form-control form-control-sm" name="findings_of_non_conformity" placeholder="Nama tujuan pengiriman" value="<?php echo e(old('findings_of_non_conformity')); ?>">
                        </td>
                        <td>
                            <label class="form-label small fw-bold">Umur Udang Saat Panen (Hari)</label>
                            <input type="number" class="form-control form-control-sm" name="md[umur_udang]" value="<?php echo e(old('md.umur_udang')); ?>">
                        </td>
                    </tr>
                </table>

                
                <h5 class="fw-bold text-primary mb-3 mt-4">B. Metode Panen</h5>
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th colspan="3" class="text-center text-dark">Metode Panen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <label class="form-label small">Prayang</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" name="md[prayang]" value="<?php echo e(old('md.prayang')); ?>" placeholder="0">
                                    <span class="input-group-text">Prayang/titik</span>
                                </div>
                            </td>
                            <td>
                                <label class="form-label small">Ragah / Jala</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" name="md[ragah]" value="<?php echo e(old('md.ragah')); ?>" placeholder="0">
                                    <span class="input-group-text">Orang</span>
                                </div>
                            </td>
                            <td>
                                <label class="form-label small">Metode Lain (jika ada)</label>
                                <textarea class="form-control" rows="1" name="md[metode_lain]"><?php echo e(old('md.metode_lain')); ?></textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>

                
                <h5 class="fw-bold text-primary mb-3 mt-4">C. Hasil Panen dalam 1 Periode Panen</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center align-middle table-sm" id="hasil-panen-table">
                        <thead class="table-secondary">
                            <tr>
                                <th colspan="6">Hasil Panen dalam 1 Periode Panen</th>
                            </tr>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th style="width: 20%">Tanggal</th>
                                <th style="width: 20%">Jumlah Panen (kg)</th>
                                <th style="width: 20%">Size Rata-rata</th>
                                <th style="width: 20%">Dijual ke</th>
                                <th style="width: 15%">Kondisi Kualitas Udang / Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $hasOldData = count(old('hasil_tanggal', [])) > 0;
                                $loopCount = $hasOldData ? count(old('hasil_tanggal')) : 1;
                            ?>
                            <?php for($i = 0; $i < $loopCount; $i++): ?>
                            <tr class="row-input">
                                <td class="row-number"><?php echo e($i + 1); ?></td>
                                <td><input type="date" name="hasil_tanggal[]" class="form-control form-control-sm" required value="<?php echo e(old('hasil_tanggal.'.$i, date('Y-m-d'))); ?>"></td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" name="hasil_jumlah[]" class="form-control input-jumlah-kg" required placeholder="0.00" value="<?php echo e(old('hasil_jumlah.'.$i)); ?>">
                                        <span class="input-group-text">kg</span>
                                    </div>
                                </td>
                                <td><input type="text" name="hasil_size[]" class="form-control form-control-sm" required placeholder="Cth: 60/Kg" value="<?php echo e(old('hasil_size.'.$i)); ?>"></td>
                                <td><input type="text" name="hasil_dijual[]" class="form-control form-control-sm" placeholder="Nama Pembeli/Pengepul" value="<?php echo e(old('hasil_dijual.'.$i)); ?>"></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <input type="text" name="hasil_kondisi[]" class="form-control form-control-sm me-1" placeholder="Baik/BS/Lainnya" value="<?php echo e(old('hasil_kondisi.'.$i)); ?>">
                                        <button type="button" class="btn btn-danger btn-sm remove-row" style="display: <?php echo e($i > 0 ? 'inline-block' : 'none'); ?>;"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                        <tfoot>
                             <tr>
                                <td colspan="3" class="text-start">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-row-btn">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Baris Panen
                                    </button>
                                </td>
                                <td colspan="3" class="text-end fw-bold">
                                    TOTAL KESELURUHAN:
                                    <input type="number" step="0.01" id="total_kg_display" class="form-control form-control-sm fw-bold text-success d-inline w-50" readonly value="0.00"> kg
                                    <input type="hidden" name="total_kg" id="total_kg_hidden" value="0.00">
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                
                <h5 class="fw-bold text-primary mb-3 mt-4">D. Pertanyaan Monitoring</h5>
                <?php
                    $questions = [
                        '1' => 'Apakah ada potensi kontaminasi penanganan panen dan pasca panen',
                        '2' => 'Sebutkan alat yang digunakan untuk proses panen dan pasca panen dan kondisinya',
                        '3' => 'Apakah petani memahami standar panen dan penanganan pasca panen',
                        '4' => 'Proses dan kondisi timbangan',
                        '5' => 'Orang yang hadir pada saat kunjungan',
                        '6' => 'Kondisi lingkungan sekitar',
                        '7' => 'Kesimpulan (sebutkan hasil temuan, ketidaksesuaian standar dan penggunaan bahan penunjang)',
                        '8' => 'Penjelasan (Training standar yang disampaikan inspektur)',
                    ];
                ?>
                <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold"><?php echo e($question); ?>:</label>
                        <textarea class="form-control form-control-sm" rows="2" name="md[q<?php echo e($key); ?>]"><?php echo e(old('md.q'.$key)); ?></textarea>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <input type="hidden" name="md[nama_hadir]" id="nama_hadir_ttd_helper" value="<?php echo e(old('md.nama_hadir', $harvest->pond->farmer->name_of_farmer ?? 'Petani')); ?>">

                
                <h5 class="fw-bold text-primary mb-3 mt-4">E. Tanda Tangan</h5>
                <table class="table table-bordered table-sm">
                    <tr>
                        <!-- TTD Inspektur -->
                        <td style="width:50%; text-align:center;">
                            <label class="small fw-bold d-block">Nama & Tanda Tangan Petugas Inspektur</label>
                            <input type="text" class="form-control form-control-sm mb-2" name="monitoring_inspektur_display" style="max-width:250px; margin:auto;" value="<?php echo e(auth()->user()->nama ?? 'Inspektur ATINA'); ?>" readonly>
                            <canvas id="signature-pad-monitoring-inspektur" width="300" height="120"
                                    style="border:1px solid #000; display:block; margin:auto; cursor:default; background:#fff; touch-action: none;"></canvas>
                            <button type="button" id="clear-monitoring-inspektur" class="btn btn-warning btn-sm mt-2"><i class="bi bi-eraser me-1"></i> Hapus</button>
                            <input type="hidden" name="md[ttd_inspector]" id="ttd-monitoring-inspektur" value="<?php echo e(old('md.ttd_inspector')); ?>">
                        </td>

                        <!-- TTD Orang yang Hadir -->
                        <td style="width:50%; text-align:center;">
                            
                            <label class="small fw-bold d-block mb-2">Pilih yang Hadir (Untuk TTD) <span class="text-danger">*</span></label>
                            <select id="select_hadir_ttd" class="form-select form-select-sm mb-3" style="max-width:250px; margin:auto;">
                                <option value="" data-role="">-- Pilih Orang yang Hadir --</option>
                                <option value="<?php echo e($harvest->pond->farmer->name_of_farmer ?? ''); ?>" data-role="Pengelola">Pengelola (<?php echo e($harvest->pond->farmer->name_of_farmer ?? '-'); ?>)</option>
                                <option value="<?php echo e($harvest->pond->farmer->assistant_of_farmer ?? ''); ?>" data-role="Anemer">Anemer (<?php echo e($harvest->pond->farmer->assistant_of_farmer ?? '-'); ?>)</option>
                                <option value="<?php echo e($harvest->pond->farmer->name_of_caretaker ?? ''); ?>" data-role="Pendega">Pendega (<?php echo e($harvest->pond->farmer->name_of_caretaker ?? '-'); ?>)</option>
                                <option value="lainnya" data-role="Lainnya">Lainnya (Input Manual)</option>
                            </select>

                            <label class="small fw-bold d-block">Nama & Tanda Tangan Orang yang Hadir</label>
                            <input type="text" class="form-control form-control-sm mb-2" name="monitoring_anemer_display" id="anemer-display" style="max-width:250px; margin:auto;" value="<?php echo e(old('monitoring_anemer_display', $harvest->pond->farmer->name_of_farmer ?? 'Petani')); ?>" readonly>
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="edit-anemer-name">Edit Nama</button>

                            <canvas id="signature-pad-monitoring-anemer" width="300" height="120"
                                    style="border:1px solid #000; display:block; margin:auto; cursor:default; background:#fff; touch-action: none;"></canvas>
                            <button type="button" id="clear-monitoring-anemer" class="btn btn-warning btn-sm mt-2"><i class="bi bi-eraser me-1"></i> Hapus</button>
                            <input type="hidden" name="md[ttd_attendee]" id="ttd-monitoring-anemer" value="<?php echo e(old('md.ttd_attendee')); ?>">
                        </td>
                    </tr>
                </table>

                
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success btn-lg me-2 fw-bold"><i class="bi bi-check-circle-fill me-1"></i> SIMPAN FINAL</button>
                    <button type="reset" class="btn btn-danger btn-lg"><i class="bi bi-trash me-1"></i> Reset Form</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // --- Variabel DOM ---
        const selectHadir = document.getElementById('select_hadir_ttd');
        const anemerDisplayInput = document.getElementById('anemer-display');
        const namaHadirHelper = document.getElementById('nama_hadir_ttd_helper');
        const editNameBtn = document.getElementById('edit-anemer-name');

        // ===================================
        // A. LOGIKA TANDA TANGAN (TTD)
        // ===================================
        function initPad(canvasId, clearBtnId, hiddenInputId) {
            const canvas = document.getElementById(canvasId);
            const pad = new SignaturePad(canvas, { backgroundColor: 'rgba(255, 255, 255, 0)' });

            function resize() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);

                const oldData = document.getElementById(hiddenInputId).value;
                if (oldData) {
                    pad.fromDataURL(oldData);
                }
            }
            window.addEventListener("resize", resize);
            resize();

            document.getElementById(clearBtnId).addEventListener('click', function() {
                pad.clear();
                document.getElementById(hiddenInputId).value = '';
            });
            return pad;
        }

        var signaturePadInspektur = initPad('signature-pad-monitoring-inspektur', 'clear-monitoring-inspektur', 'ttd-monitoring-inspektur');
        var signaturePadAnemer = initPad('signature-pad-monitoring-anemer', 'clear-monitoring-anemer', 'ttd-monitoring-anemer');

        // ===================================
        // B. LOGIKA MULTI-INPUT (DYNAMIC ROWS)
        // ===================================
        const tableBody = document.querySelector('#hasil-panen-table tbody');
        const addRowBtn = document.getElementById('add-row-btn');
        const totalKgDisplay = document.getElementById('total_kg_display');
        const totalKgHidden = document.getElementById('total_kg_hidden');
        const initialRowCount = tableBody.querySelectorAll('.row-input').length;

        let templateRow = null;
        if (initialRowCount > 0) {
             templateRow = tableBody.querySelector('.row-input').cloneNode(true);
             templateRow.querySelectorAll('input').forEach(input => input.value = '');
             templateRow.querySelector('input[type="date"]').value = '<?php echo e(date("Y-m-d")); ?>';
             templateRow.querySelector('.remove-row').style.display = 'inline-block';
        }

        function calculateTotal() {
            let total = 0;
            const inputKgs = tableBody.querySelectorAll('.input-jumlah-kg');
            inputKgs.forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            totalKgDisplay.value = total.toFixed(2);
            totalKgHidden.value = total.toFixed(2);
        }

        function updateRowNumbers() {
            tableBody.querySelectorAll('.row-input').forEach((row, index) => {
                row.querySelector('.row-number').textContent = index + 1;
                const removeBtn = row.querySelector('.remove-row');
                if (removeBtn) {
                    removeBtn.style.display = index > 0 ? 'inline-block' : 'none';
                }
            });
        }

        // Setup event listeners for initial/existing rows
        tableBody.querySelectorAll('.row-input').forEach(row => {
            row.querySelector('.input-jumlah-kg').addEventListener('input', calculateTotal);
            row.querySelector('.remove-row').addEventListener('click', function() {
                this.closest('.row-input').remove();
                calculateTotal();
                updateRowNumbers();
            });
        });

        // Event listener for adding a new row
        addRowBtn.addEventListener('click', function() {
            if (!templateRow) return;

            const newRow = templateRow.cloneNode(true);

            newRow.querySelector('.input-jumlah-kg').addEventListener('input', calculateTotal);
            newRow.querySelector('.remove-row').addEventListener('click', function() {
                newRow.remove();
                calculateTotal();
                updateRowNumbers();
            });

            tableBody.appendChild(newRow);
            updateRowNumbers();
        });

        // Cek jika tidak ada baris sama sekali, tambahkan 1 (safety check)
        if (initialRowCount === 0 && templateRow) {
             tableBody.appendChild(templateRow.cloneNode(true));
        }

        // Hitung dan update nomor awal saat halaman dimuat
        calculateTotal();
        updateRowNumbers();

        // ===================================
        // C. LOGIKA PEMILIHAN ORANG HADIR
        // ===================================

        // Fungsi untuk mengatur status readonly dan tampilan tombol
        function setAnemerInputState(isReadOnly) {
            anemerDisplayInput.readOnly = isReadOnly;
            editNameBtn.style.display = isReadOnly ? 'inline-block' : 'none';
        }

        selectHadir.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const selectedName = selectedOption.value;

            if (selectedName === 'lainnya') {
                anemerDisplayInput.value = '';
                setAnemerInputState(false); // Boleh input manual
                anemerDisplayInput.focus();
            } else if (selectedName) {
                anemerDisplayInput.value = selectedName;
                setAnemerInputState(true); // Dikunci, tampilkan tombol Edit
            } else {
                anemerDisplayInput.value = '';
                setAnemerInputState(true); // Default: dikunci dan kosong
            }

            // Clear TTD jika nama berubah/dipilih ulang
            signaturePadAnemer.clear();
            document.getElementById('ttd-monitoring-anemer').value = '';
        });

        // Event listener untuk tombol edit nama
        editNameBtn.addEventListener('click', function(e) {
            e.preventDefault();
            setAnemerInputState(false); // Buka kunci input
            anemerDisplayInput.focus();
        });

        // Logika saat halaman dimuat (menangani nilai old())
        const initialAnemerDisplayValue = anemerDisplayInput.value;
        let foundMatch = false;

        // Coba cari apakah nilai old() cocok dengan opsi dropdown
        Array.from(selectHadir.options).forEach(opt => {
            if (opt.value === initialAnemerDisplayValue && opt.value !== '' && opt.value !== 'lainnya') {
                selectHadir.value = initialAnemerDisplayValue;
                setAnemerInputState(true); // Kunci, karena cocok dengan data master
                foundMatch = true;
            }
        });

        // Jika nilai old() ada tapi tidak cocok dengan master, asumsikan manual (lainnya)
        if (initialAnemerDisplayValue && !foundMatch) {
            selectHadir.value = 'lainnya';
            setAnemerInputState(false); // Buka kunci
            // Tampilkan tombol edit jika readOnly
            if (anemerDisplayInput.readOnly) {
                setAnemerInputState(true);
            }
        } else if (initialAnemerDisplayValue && foundMatch) {
             // Jika cocok dan di-set, kunci input
             setAnemerInputState(true);
        } else {
             // Jika input kosong, set default ke Pengelola jika ada
             selectHadir.value = '<?php echo e($harvest->pond->farmer->name_of_farmer ?? ""); ?>';
             anemerDisplayInput.value = '<?php echo e($harvest->pond->farmer->name_of_farmer ?? "Petani"); ?>';
             setAnemerInputState(true);
        }


        // ===================================
        // D. LOGIKA SUBMIT DAN VALIDASI
        // ===================================
        document.getElementById('form-monitoringpanen-v2').addEventListener('submit', function(e) {

            // 1. TTD Inspektur
            if (!signaturePadInspektur.isEmpty()) {
                document.getElementById('ttd-monitoring-inspektur').value = signaturePadInspektur.toDataURL('image/png');
            } else if (!document.getElementById('ttd-monitoring-inspektur').value) {
                 alert("Tanda tangan Petugas Inspektur wajib diisi!");
                 e.preventDefault(); return false;
            }

            // 2. TTD Orang Hadir
            const finalAttendeeName = anemerDisplayInput.value.trim();
            if (finalAttendeeName === '') {
                 alert("Nama Orang yang Hadir wajib diisi!");
                 e.preventDefault(); return false;
            }
            if (!signaturePadAnemer.isEmpty()) {
                document.getElementById('ttd-monitoring-anemer').value = signaturePadAnemer.toDataURL('image/png');
            } else if (!document.getElementById('ttd-monitoring-anemer').value) {
                 alert("Tanda tangan Orang yang Hadir wajib diisi!");
                 e.preventDefault(); return false;
            }

            // 3. Validasi Total KG
            if (parseFloat(totalKgHidden.value) <= 0) {
                 alert("Total Hasil Panen harus lebih dari 0 kg. Mohon isi data panen di tabel.");
                 e.preventDefault(); return false;
            }

            // 4. Set Nama Hadir ke hidden input (md[nama_hadir])
            document.getElementById('nama_hadir_ttd_helper').value = finalAttendeeName;

            // Lanjutkan submit...
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/edit_input_batch_v2.blade.php ENDPATH**/ ?>