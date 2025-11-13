<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Riwayat Inspeksi</h3>
            <p class="text-muted mb-0">Tambak: <strong><?php echo e($pond->name_of_farm); ?> (<?php echo e($pond->code); ?>)</strong></p>
        </div>
        <a href="<?php echo e(route('lembar-kerja.inspeksi.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tambak
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Inspeksi</th>
                            <th>Tanggal Laporan</th>
                            <th>Diinspeksi Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $inspections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inspection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="text-center"><strong><?php echo e($inspection->kode_inspeksi); ?></strong></td>
                                <td class="text-center"><?php echo e($inspection->created_at->translatedFormat('d F Y')); ?></td>

                                
                                <td><?php echo e($inspection->inspector->nama ?? 'N/A'); ?></td>

                                <td class="text-center">
                                    
                                    <a href="<?php echo e(route('lembar-kerja.inspeksi.pdf', $inspection->id)); ?>" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada laporan inspeksi yang disetujui untuk tambak ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/inspeksi/lembar-kerja/show.blade.php ENDPATH**/ ?>