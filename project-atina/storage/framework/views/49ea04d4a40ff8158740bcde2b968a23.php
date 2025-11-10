<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h3 class="mb-4 fw-bold"><i class="bi bi-check-circle-fill text-warning me-2"></i> Daftar Approval Panen</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>Petani</th>
                            <th>Lokasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pendingHarvests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $harvest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($harvest->created_at->format('d M Y, H:i')); ?></td>
                                <td class="fw-bold"><?php echo e($harvest->pond->code); ?></td>
                                <td><?php echo e($harvest->pond->name_of_farm); ?></td>
                                <td><?php echo e($harvest->pond->farmer->name_of_farmer ?? '-'); ?></td>
                                <td><?php echo e($harvest->pond->village->village_name ?? '-'); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('harvest.approval.show', $harvest->id)); ?>" class="btn btn-sm btn-warning text-dark fw-bold">
                                        <i class="bi bi-eye me-1"></i> Review & Approve
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Tidak ada pengajuan panen yang menunggu approval.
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

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/approval/index_approval.blade.php ENDPATH**/ ?>