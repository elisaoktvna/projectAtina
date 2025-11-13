 

<?php $__env->startSection('content'); ?>
<div class="container py-4">

    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Detail Persetujuan: <?php echo e($inspection->kode_inspeksi); ?></h3>
            <p class="text-muted">Bandingkan data master dengan data hasil inspeksi. Perubahan ditandai dengan latar kuning.</p>
        </div>
        <a href="<?php echo e(route('inspeksi.approval.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    
    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <hr>

    
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-exchange-alt me-2"></i>Perbandingan Data Utama</h5>
        </div>
        <div class="card-body">
            <div class="row">
                
                <div class="col-md-6 border-end">
                    <h5 class="mb-3">Data Lama (Tersimpan)</h5>
                    <dl class="row">
                        <dt class="col-sm-5">Nama Pengelola</dt>
                        <dd class="col-sm-7"><?php echo e($originalPond->farmer->name_of_farmer ?? 'N/A'); ?></dd>
                        <dt class="col-sm-5">Nama Pendega</dt>
                        <dd class="col-sm-7"><?php echo e($originalPond->farmer->name_of_caretaker ?? 'N/A'); ?></dd>
                        <dt class="col-sm-5">Nama Anemer</dt>
                        <dd class="col-sm-7"><?php echo e($originalPond->farmer->assistant_of_farmer ?? 'N/A'); ?></dd>
                        <dt class="col-sm-5">Nama Tambak</dt>
                        <dd class="col-sm-7"><?php echo e($originalPond->name_of_farm ?? 'N/A'); ?></dd>
                    </dl>
                </div>

                
                <div class="col-md-6">
                    <h5 class="mb-3">Data Baru (Laporan)</h5>
                    <dl class="row">
                        <dt class="col-sm-5">Nama Pengelola</dt>
                        <dd class="col-sm-7 <?php echo e(compareAndHighlight($originalPond->farmer->name_of_farmer, $form['name_of_farmer'] ?? null)); ?>">
                            <?php echo e($form['name_of_farmer'] ?? 'Tidak diisi'); ?>

                        </dd>
                        <dt class="col-sm-5">Nama Pendega</dt>
                        <dd class="col-sm-7 <?php echo e(compareAndHighlight($originalPond->farmer->name_of_caretaker, $form['name_of_caretaker'] ?? null)); ?>">
                            <?php echo e($form['name_of_caretaker'] ?? 'Tidak diisi'); ?>

                        </dd>
                        <dt class="col-sm-5">Nama Anemer</dt>
                        <dd class="col-sm-7 <?php echo e(compareAndHighlight($originalPond->farmer->assistant_of_farmer, $form['assistant_of_farmer'] ?? null)); ?>">
                            <?php echo e($form['assistant_of_farmer'] ?? 'Tidak diisi'); ?>

                        </dd>
                        <dt class="col-sm-5">Nama Tambak</dt>
                        <dd class="col-sm-7 <?php echo e(compareAndHighlight($originalPond->name_of_farm, $form['name_of_farm'] ?? null)); ?>">
                            <?php echo e($form['name_of_farm'] ?? 'Tidak diisi'); ?>

                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-plus-circle me-2"></i>Data Baru yang Akan Ditambahkan (dari Step 1 & 2)</h5>
        </div>
        <div class="card-body">

            
            
            

            
            <?php if($winduExists): ?>
                <h6 class="mt-2"><strong>1. Tebar Benih - Udang Windu (Step 1)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Kedokan</th>
                                <th>Pemasok</th>
                                <th>Tipe/Umur</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $form['windu_data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($data) && !empty(array_filter($data))): ?>
                                    <tr>
                                        <td><?php echo e($data['tanggal'] ?? '-'); ?></td>
                                        <td><?php echo e(number_format((float)($data['jumlah_tebar'] ?? 0))); ?></td>
                                        <td><?php echo e($data['kedokan'] ?? '-'); ?></td>
                                        <td><?php echo e($data['beli_dari'] ?? '-'); ?></td>
                                        <td>
                                            <?php if(!empty($data['tipe_benur']) && !empty($data['umur_benur'])): ?> Benur (<?php echo e($data['umur_benur']); ?>) <?php endif; ?>
                                            <?php if(!empty($data['tipe_gl']) && !empty($data['umur_gl'])): ?> Gelondongan (<?php echo e($data['umur_gl']); ?>) <?php endif; ?>
                                        </td>

                                        
                                        
                                        
                                        <?php $keterangan = $data['keterangan'] ?? null; ?>
                                        <td><?php echo e(is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-')); ?></td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            
            <?php if($bandengExists): ?>
                 <h6 class="mt-3"><strong>2. Tebar Benih - Bandeng (Step 1)</strong></h6>
                 <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Kedokan</th>
                                <th>Sumber</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $form['bandeng_data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($data) && !empty(array_filter($data))): ?>
                                    <tr>
                                        <td><?php echo e($data['tanggal'] ?? '-'); ?></td>
                                        <td><?php echo e($data['tipe'] ?? '-'); ?></td>
                                        <td><?php echo e(number_format((float)($data['jumlah_tebar'] ?? 0))); ?></td>
                                        <td><?php echo e($data['kedokan'] ?? '-'); ?></td>
                                        <td><?php echo e($data['beli_dari'] ?? '-'); ?></td>

                                        
                                        
                                        
                                        <?php $keterangan = $data['keterangan'] ?? null; ?>
                                        <td><?php echo e(is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-')); ?></td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

             
            <?php if($lainnyaExists): ?>
                 <h6 class="mt-3"><strong>3. Tebar Benih - Spesies Lain (Step 1)</strong></h6>
                 <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Spesies</th>
                                <th>Jumlah</th>
                                <th>Kedokan</th>
                                <th>Sumber</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $form['lainnya_data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($data) && !empty(array_filter($data))): ?>
                                    <tr>
                                        <td><?php echo e($data['tanggal'] ?? '-'); ?></td>
                                        <td><?php echo e($data['spesies'] ?? '-'); ?></td>
                                        <td><?php echo e(number_format((float)($data['jumlah_tebar'] ?? 0))); ?></td>
                                        <td><?php echo e($data['kedokan'] ?? '-'); ?></td>
                                        <td><?php echo e($data['beli_dari'] ?? '-'); ?></td>

                                        
                                        
                                        
                                        <?php $keterangan = $data['keterangan'] ?? null; ?>
                                        <td><?php echo e(is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-')); ?></td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            
            
            

            
            <?php if($panenWinduExists): ?>
                <h6 class="mt-3"><strong>4. Panen - Windu (Step 2)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Periode Mulai</th>
                                <th>Periode Selesai</th>
                                <th>Total (kg)</th>
                                <th>Petak</th>
                                <th>Pembeli</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $form['panen_windu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($data) && !empty(array_filter($data))): ?>
                                    <tr>
                                        <td><?php echo e($data['mulai'] ?? '-'); ?></td>
                                        <td><?php echo e($data['selesai'] ?? '-'); ?></td>
                                        <td><?php echo e($data['total_panen'] ?? '0'); ?> kg</td>
                                        <td><?php echo e($data['petak'] ?? '-'); ?></td>
                                        <td><?php echo e($data['pembeli'] ?? '-'); ?></td>

                                        
                                        
                                        
                                        <td>
                                            <?php
                                                $keterangan = $data['keterangan'] ?? null;
                                                if (is_array($keterangan)) {
                                                    $keterangan = implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan)));
                                                }
                                            ?>
                                            <?php echo e($keterangan ?? ''); ?>

                                            <small class="d-block"><?php echo e($data['keterangan_text'] ?? ''); ?></small>
                                        </td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            
            <?php if($panenLainnyaExists): ?>
                <h6 class="mt-3"><strong>5. Panen - Spesies Lain (Step 2)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Total (kg)</th>
                                <th>Spesies</th>
                                <th>Petak</th>
                                <th>Pembeli</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $form['spesies_lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($data) && !empty(array_filter($data))): ?>
                                    <tr>
                                        <td><?php echo e($data['tanggal'] ?? '-'); ?></td>
                                        <td><?php echo e($data['total_panen'] ?? '0'); ?> kg</td>
                                        <td><?php echo e($data['spesies'] ?? '-'); ?></td>
                                        <td><?php echo e($data['petak_panen'] ?? '-'); ?></td>
                                        <td><?php echo e($data['pembeli'] ?? '-'); ?></td>

                                        
                                        
                                        
                                        <?php $keterangan = $data['keterangan'] ?? null; ?>
                                        <td><?php echo e(is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-')); ?></td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            
            <?php if($bahanPenunjangExists): ?>
                <h6 class="mt-3"><strong>6. Bahan Penunjang (Step 2)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Periode Mulai</th>
                                <th>Periode Selesai</th>
                                <th>Jenis Produk</th>
                                <th>Petak</th>
                                <th>Kuantitas</th>
                                <th>Asal Beli</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $form['bahan_penunjang']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($data) && !empty(array_filter($data))): ?>
                                    <tr>
                                        <td><?php echo e($data['mulai'] ?? '-'); ?></td>
                                        <td><?php echo e($data['selesai'] ?? '-'); ?></td>
                                        <td><?php echo e($data['jenis_produk'] ?? '-'); ?></td>
                                        <td><?php echo e($data['petak_pengguna'] ?? '-'); ?></td>
                                        <td><?php echo e($data['kuantitas'] ?? '0'); ?> kg</td>
                                        <td><?php echo e($data['asal_beli'] ?? '-'); ?></td>

                                        
                                        
                                        
                                        <?php $keterangan = $data['keterangan'] ?? null; ?>
                                        <td><?php echo e(is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-')); ?></td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>


            
            <?php if(!$winduExists && !$bandengExists && !$lainnyaExists && !$panenWinduExists && !$panenLainnyaExists && !$bahanPenunjangExists): ?>
                <p class="text-center text-muted">Tidak ada data tebar benih, panen, atau bahan penunjang baru yang dilaporkan dalam inspeksi ini.</p>
            <?php endif; ?>
        </div>
    </div>

    <hr>

    
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-check-circle me-2"></i>Tindakan Persetujuan</h5>
        </div>
        <div class="card-body text-center">
            <p>Setelah meninjau perbandingan data, silakan setujui atau tolak laporan ini.</p>
            <div class="d-flex justify-content-center gap-2">

                
                <form id="form-approve" action="<?php echo e(route('inspeksi.approval.approve', $inspection->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check me-2"></i> Setujui & Perbarui Data
                    </button>
                </form>

                
                <form id="form-reject" action="<?php echo e(route('inspeksi.approval.reject', $inspection->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type"submit" class="btn btn-danger btn-lg">
                        <i class="fas fa-times me-2"></i> Tolak Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Intercept form persetujuan
        $('#form-approve').on('submit', function(e) {
            e.preventDefault(); // Hentikan pengiriman form
            const form = this;

            Swal.fire({
                title: 'Setujui Laporan Ini?',
                text: "Data master akan diperbarui dan data baru akan ditambahkan. Tindakan ini tidak dapat dibatalkan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Harap tunggu, data sedang disimpan.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    form.submit(); // Lanjutkan pengiriman form
                }
            });
        });

        // Intercept form penolakan
        $('#form-reject').on('submit', function(e) {
            e.preventDefault(); // Hentikan pengiriman form
            const form = this;

            Swal.fire({
                title: 'TOLAK Laporan Ini?',
                text: "Laporan akan ditandai sebagai 'rejected' dan tidak akan diproses.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Lanjutkan pengiriman form
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/inspeksi/approval-inspeksi/show.blade.php ENDPATH**/ ?>