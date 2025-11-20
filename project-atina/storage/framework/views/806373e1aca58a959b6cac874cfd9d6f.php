<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3><i class="bi bi-archive me-2"></i>Lembar Kerja Inspeksi</h3>
            <p class="card-text">Daftar tambak yang memiliki riwayat inspeksi.</p>
        </div>
        <div class="card-body">
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>Petambak</th>
                            <th>Jumlah Laporan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="text-center"><strong><?php echo e($pond->code); ?></strong></td>
                                <td><?php echo e($pond->name_of_farm); ?></td>
                                <td><?php echo e($pond->farmer->name_of_farmer ?? 'N/A'); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?php echo e($pond->inspections_count); ?> Laporan</span>
                                </td>
                                <td class="text-center">
                                    
                                    <a href="<?php echo e(route('lembar-kerja.inspeksi.show', $pond->id)); ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-folder-symlink"></i> Lihat Riwayat
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada tambak yang memiliki laporan inspeksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/inspeksi/lembar-kerja/index.blade.php ENDPATH**/ ?>