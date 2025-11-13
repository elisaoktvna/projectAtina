<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Monitoring Panen</h4>
        <h6 class="fw-bold">Untuk Panen Anggota Tambak PT. Alter Trade Indonesia</h6>

        <form>
            <!-- Tanggal & Periode Panen -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Periode Panen</label>
                    <input type="text" class="form-control">
                </div>
            </div>

            <!-- Kunjungan -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kunjungan ini:</label>
                    <div class="form-check">
                        <input type="checkbox" name="kunjungan" value="diberitahukan" class="form-check-input" id="diberitahukan">
                        <label class="form-check-label" for="diberitahukan">Diberitahukan sebelumnya</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="kunjungan" value="tidak" class="form-check-input" id="tidak">
                        <label class="form-check-label" for="tidak">Tidak diberitahukan</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Inspeksi terakhir adalah:</label>
                    <div class="form-check">
                        <input type="checkbox" name="inspeksi" value="monitoring" class="form-check-input" id="monitoring">
                        <label class="form-check-label" for="monitoring">Monitoring panen</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="inspeksi" value="internal" class="form-check-input" id="internal">
                        <label class="form-check-label" for="internal">Inspeksi internal</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="inspeksi" value="eksternal" class="form-check-input" id="eksternal">
                        <label class="form-check-label" for="eksternal">Inspeksi eksternal</label>
                    </div>
                </div>
            </div>

            <!-- Jam Kunjungan -->
            <div class="row mb-3 align-items-center">
            <label class="col-sm-2 col-form-label">Jam Kunjungan</label>
            <div class="col-sm-4 d-flex align-items-center">
                <input type="time" class="form-control me-2" name="jam_mulai">
                <span class="me-2">s/d</span>
                <input type="time" class="form-control" name="jam_selesai">
            </div>
            </div>

            <!-- TTD -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama & Tanda Tangan Petugas Inspektur</label>
                    <textarea name="ttd_inspektur" rows="3" class="form-control"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama & Tanda tangan Orang yang Hadir Waktu Inspeksi dan Jabatannya</label>
                    <textarea name="ttd_hadir" rows="3" class="form-control"></textarea>
                </div>
            </div>

            <!-- Info Tambak -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Nama Tambak</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Reg</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kode</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Umur Udang Saat Panen</label>
                    <input type="text" class="form-control">
                </div>
            </div>

            <!-- Kirim Ke -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kirim ke</label>
                    <input type="text" class="form-control">
                </div>
            </div>

            <!-- Metode Panen -->
            <h5 class="mt-4">Metode Panen</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Prayang</label>
                    <div class="input-group">
                        <input type="text" class="form-control">
                        <span class="input-group-text">Prayang/titik</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Metode Lain (jika ada)</label>
                    <textarea class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Ragah / Jala</label>
                    <div class="input-group">
                        <input type="text" class="form-control">
                        <span class="input-group-text">Orang</span>
                    </div>
                </div>
            </div>

            <!-- Tabel Hasil Panen -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th colspan="6">Hasil Panen dalam 1 Periode Panen</th>
                        </tr>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jumlah Panen</th>
                            <th>Size Rata-rata</th>
                            <th>Dijual ke</th>
                            <th>Kondisi Kualitas Udang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><input type="date" class="form-control"></td>
                            <td>
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="0">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </td>
                            <td><input type="text" class="form-control"></td>
                            <td><input type="text" class="form-control"></td>
                            <td><input type="text" class="form-control"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pertanyaan Monitoring -->
            <?php
                $questions = [
                    '1. Apakah ada potensi kontaminasi penanganan panen dan pasca panen',
                    '2. Sebutkan alat yang digunakan untuk proses panen dan pasca panen dan kondisinya',
                    '3. Apakah petani memahami standar panen dan penanganan pasca panen',
                    '4. Proses dan kondisi timbangan',
                    '5. Orang yang hadir pada saat kunjungan',
                    '6. Kondisi lingkungan sekitar',
                    '7. Kesimpulan (sebutkan hasil temuan, ketidaksesuaian standar dan penggunaan bahan penunjang)',
                    '8. Penjelasan (Training standar yang disampaikan inspektur)'
                ];
            ?>

            <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mb-3">
                    <label class="form-label"><?php echo e($question); ?>:</label>
                    <textarea class="form-control" rows="2" name="question_<?php echo e($key+1); ?>"></textarea>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <!-- Tombol Simpan & Hapus -->
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
                <button type="reset" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/monitoring/monitoring_panen.blade.php ENDPATH**/ ?>