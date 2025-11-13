<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3><i class="bi bi-view-list me-2"></i>Daftar Tambak Terverifikasi</h3>
        </div>
        <div class="card-body">
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>PDF Pendaftaran</th>
                            <th>PDF Kesepakatan budidaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="text-center"><strong><?php echo e($pond->code); ?></strong></td>
                                <td><?php echo e($pond->name_of_farm); ?></td>
                                <td class="text-center">
                                    
                                    <a href="<?php echo e(route('ponds.view-pdf', $pond->code)); ?>" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                    </a>
                                </td>
                                <td class="text-center">
                                    
                                    <a href="<?php echo e(route('ponds.view-pdf-budidaya', $pond->code)); ?>" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada tambak yang disetujui.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/ponds/index.blade.php ENDPATH**/ ?>