<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    <a href="<?php echo e(route('harvest.input.index')); ?>" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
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

    
    <form id="form-input-hasil" action="<?php echo e(route('harvest.input.update', $harvest->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row">
            
            
            
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header fw-bold text-white" style="background: #3f51b5;">
                        <i class="bi bi-clipboard-data me-2"></i> Data Monitoring Lapangan
                    </div>
                    <div class="card-body">

                        
                        <h6 class="fw-bold text-primary mb-3">A. Informasi Kunjungan</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small">Jam Mulai</label>
                                <input type="time" name="md[jam_mulai]" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Jam Selesai</label>
                                <input type="time" name="md[jam_selesai]" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Jenis Kunjungan</label>
                                <select name="md[kunjungan]" class="form-select">
                                    <option value="diberitahukan">Diberitahukan sebelumnya</option>
                                    <option value="tidak_diberitahukan">Tidak diberitahukan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Inspeksi Terakhir</label>
                                <select name="md[last_inspeksi]" class="form-select">
                                    <option value="monitoring">Monitoring panen</option>
                                    <option value="internal">Inspeksi internal</option>
                                    <option value="eksternal">Inspeksi eksternal</option>
                                </select>
                            </div>
                        </div>

                        
                        <h6 class="fw-bold text-primary mb-3 mt-4">B. Metode Panen</h6>
                        <div class="row g-3 mb-3">
                             <div class="col-md-4">
                                <label class="form-label small">Prayang (titik)</label>
                                <input type="number" name="md[prayang]" class="form-control" placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Ragah/Jala (orang)</label>
                                <input type="number" name="md[ragah]" class="form-control" placeholder="0">
                            </div>
                             <div class="col-md-4">
                                <label class="form-label small">Lainnya</label>
                                <input type="text" name="md[metode_lain]" class="form-control" placeholder="-">
                            </div>
                        </div>

                        
                        <h6 class="fw-bold text-primary mb-3 mt-4">C. Info Kehadiran & Lainnya</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small">Umur Udang (Hari)</label>
                                <input type="number" name="md[umur_udang]" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-success fw-bold">Siapa yang Hadir?</label>
                                <select id="select_kehadiran" class="form-select border-success">
                                    <option value="">-- Pilih Nama --</option>
                                    <?php if($harvest->pond->farmer->name_of_farmer): ?>
                                        <option value="<?php echo e($harvest->pond->farmer->name_of_farmer); ?>">Petani (<?php echo e($harvest->pond->farmer->name_of_farmer); ?>)</option>
                                    <?php endif; ?>
                                    <?php if($harvest->pond->farmer->assistant_of_farmer): ?>
                                        <option value="<?php echo e($harvest->pond->farmer->assistant_of_farmer); ?>">Anemer (<?php echo e($harvest->pond->farmer->assistant_of_farmer); ?>)</option>
                                    <?php endif; ?>
                                    <?php if($harvest->pond->farmer->name_of_caretaker): ?>
                                        <option value="<?php echo e($harvest->pond->farmer->name_of_caretaker); ?>">Pendega (<?php echo e($harvest->pond->farmer->name_of_caretaker); ?>)</option>
                                    <?php endif; ?>
                                    <option value="lainnya">Lainnya (Ketik Sendiri)...</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small required">Nama Yang Hadir (Untuk Tanda Tangan)</label>
                                <input type="text" name="md[nama_hadir]" id="nama_hadir" class="form-control fw-bold bg-light" required placeholder="Pilih dropdown atau ketik manual">
                            </div>
                        </div>

                        
                        <h6 class="fw-bold text-primary mb-3 mt-4">D. Catatan Monitoring</h6>
                        <?php
                            $questions = [
                                '1. Potensi kontaminasi penanganan panen & pasca panen',
                                '2. Alat yang digunakan & kondisinya',
                                '3. Pemahaman petani tentang standar',
                                '4. Proses dan kondisi timbangan',
                                '5. Orang yang hadir saat kunjungan',
                                '6. Kondisi lingkungan sekitar',
                                '7. Kesimpulan (temuan ketidaksesuaian)',
                                '8. Penjelasan/Training yang disampaikan'
                            ];
                        ?>
                        <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-2">
                                <label class="form-label small fw-bold"><?php echo e($q); ?></label>
                                <textarea name="md[q<?php echo e($key+1); ?>]" class="form-control" rows="1"></textarea>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        
                        <h6 class="fw-bold text-primary mb-3 mt-4">E. Tanda Tangan Digital</h6>
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-center d-block required">TTD Inspektur (Anda)</label>
                                <div class="border border-secondary bg-light rounded">
                                    <canvas id="canvas-inspector" style="width: 100%; height: 150px; touch-action: none;"></canvas>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-1" id="clear-inspector">Hapus</button>
                                <input type="hidden" name="md[ttd_inspector]" id="ttd_inspector">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-center d-block required">TTD Orang Hadir</label>
                                <div class="border border-secondary bg-light rounded">
                                    <canvas id="canvas-attendee" style="width: 100%; height: 150px; touch-action: none;"></canvas>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-1" id="clear-attendee">Hapus</button>
                                <input type="hidden" name="md[ttd_attendee]" id="ttd_attendee">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            
            
            
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 20px; z-index: 10;">
                    <div class="card-header text-white fw-bold" style="background:#198754;">
                        <i class="bi bi-basket me-2"></i> Input Realisasi Hasil Panen
                    </div>
                    <div class="card-body">
                        
                        <div class="alert alert-light border mb-3 small">
                            <strong>Tambak:</strong> <?php echo e($harvest->pond->name_of_farm); ?> |
                            <strong>No. Panen:</strong> <?php echo e($harvest->statement_answers['nomor_panen'] ?? '-'); ?>

                        </div>

                        <h5 class="fw-bold mb-3">Data Kuantitatif</h5>
                        <div class="mb-3">
                            <label class="form-label required">Tanggal Panen Aktual</label>
                            <input type="date" name="harvest_date" class="form-control" required value="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Spesies</label>
                            <select name="species" class="form-select" required>
                                <option value="Udang Windu">Udang Windu</option>
                                <option value="Udang Vaname">Udang Vaname</option>
                                <option value="Bandeng">Bandeng</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <h5 class="fw-bold mb-3 mt-4">Rincian Size (Kg)</h5>
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-6"><label class="small">Size LL</label><input type="number" step="0.01" name="size_ll" class="form-control size-input" placeholder="0"></div>
                                    <div class="col-6"><label class="small">Size L</label><input type="number" step="0.01" name="size_l" class="form-control size-input" placeholder="0"></div>
                                    <div class="col-6"><label class="small">Size M</label><input type="number" step="0.01" name="size_m" class="form-control size-input" placeholder="0"></div>
                                    <div class="col-6"><label class="small">Size S</label><input type="number" step="0.01" name="size_s" class="form-control size-input" placeholder="0"></div>
                                    <div class="col-6"><label class="small">Size SS</label><input type="number" step="0.01" name="size_ss" class="form-control size-input" placeholder="0"></div>
                                    <div class="col-6"><label class="small">Size C</label><input type="number" step="0.01" name="size_c" class="form-control size-input" placeholder="0"></div>
                                    <div class="col-12"><label class="small text-danger">Reject / BS</label><input type="number" step="0.01" name="size_reject" class="form-control size-input" placeholder="0"></div>
                                </div>
                                <hr>
                                <div class="mb-0">
                                    <label class="form-label fw-bold fs-5">TOTAL (Kg)</label>
                                    <input type="number" step="0.01" name="total_kg" id="total_kg" class="form-control form-control-lg fw-bold text-success" readonly value="0">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Dijual Kepada (Opsional)</label>
                            <input type="text" name="sell_to_other" class="form-control">
                        </div>

                        <div class="mb-3">
                             <label class="form-label">Catatan Ketidaksesuaian (Opsional)</label>
                             <textarea name="findings_of_non_conformity" class="form-control" rows="2" placeholder="Catat jika ada temuan..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold mt-4" id="btn-submit">
                            <i class="bi bi-check-circle-fill me-2"></i> SIMPAN FINAL
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- 1. Hitung Total Otomatis ---
        const inputs = document.querySelectorAll('.size-input');
        const totalInput = document.getElementById('total_kg');
        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => { total += parseFloat(input.value) || 0; });
            totalInput.value = total.toFixed(2);
        }
        inputs.forEach(input => { input.addEventListener('input', calculateTotal); });

        // --- 2. Dropdown Kehadiran Otomatis ---
        const selectKehadiran = document.getElementById('select_kehadiran');
        const inputNamaHadir = document.getElementById('nama_hadir');
        if (selectKehadiran && inputNamaHadir) {
            selectKehadiran.addEventListener('change', function() {
                if (this.value === 'lainnya') {
                    inputNamaHadir.value = '';
                    inputNamaHadir.readOnly = false;
                    inputNamaHadir.focus();
                    inputNamaHadir.classList.remove('bg-light');
                } else if (this.value !== '') {
                    inputNamaHadir.value = this.value;
                    // inputNamaHadir.readOnly = true; // Opsional
                    // inputNamaHadir.classList.add('bg-light'); // Opsional
                }
            });
        }

        // --- 3. Signature Pads (Inspektur & Attendee) ---
        function initPad(canvasId, clearBtnId, hiddenInputId) {
            const canvas = document.getElementById(canvasId);
            const pad = new SignaturePad(canvas, { backgroundColor: 'rgba(255, 255, 255, 0)' });

            // Resize canvas agar pas
            function resize() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                // pad.clear(); // Hati-hati, ini menghapus TTD saat resize layar
            }
            window.addEventListener("resize", resize);
            resize();

            document.getElementById(clearBtnId).addEventListener('click', () => pad.clear());
            return { pad, hiddenInput: document.getElementById(hiddenInputId) };
        }

        const inspector = initPad('canvas-inspector', 'clear-inspector', 'ttd_inspector');
        const attendee = initPad('canvas-attendee', 'clear-attendee', 'ttd_attendee');

        // --- 4. Validasi TTD Sebelum Submit ---
        document.getElementById('form-input-hasil').addEventListener('submit', function(e) {
            if (inspector.pad.isEmpty()) {
                alert("Tanda tangan Inspektur belum diisi!");
                e.preventDefault(); return false;
            }
            if (attendee.pad.isEmpty()) {
                alert("Tanda tangan Orang yang Hadir belum diisi!");
                e.preventDefault(); return false;
            }
            // Masukkan data Base64 ke hidden input sebelum kirim
            inspector.hiddenInput.value = inspector.pad.toDataURL('image/png');
            attendee.hiddenInput.value = attendee.pad.toDataURL('image/png');
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/edit_input.blade.php ENDPATH**/ ?>