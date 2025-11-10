<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h3 class="mb-4 fw-bold"><i class="bi bi-basket-fill text-success me-2"></i> Input Hasil Panen (Langkah 12)</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal Approve</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>Petani</th>
                            <th>Nomor Panen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $approvedHarvests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $harvest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($harvest->approved_at->format('d M Y')); ?></td>
                                <td class="fw-bold"><?php echo e($harvest->pond->code); ?></td>
                                <td><?php echo e($harvest->pond->name_of_farm); ?></td>
                                <td><?php echo e($harvest->pond->farmer->name_of_farmer ?? '-'); ?></td>
                                <td><span class="badge bg-primary"><?php echo e($harvest->statement_answers['nomor_panen'] ?? '-'); ?></span></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('harvest.input.edit', $harvest->id)); ?>" class="btn btn-sm btn-success fw-bold">
                                        <i class="bi bi-pencil-square me-1"></i> Input Hasil
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard-check fs-1 d-block mb-3"></i>
                                    Tidak ada data panen yang menunggu input hasil.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/index_input.blade.php ENDPATH**/ ?>