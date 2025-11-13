<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4"> 
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3 class="mb-0"><i class="bi bi-list-check me-2"></i> Daftar Pendaftaran Menunggu Persetujuan</h3>
        </div>
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No. REG</th>
                            <th scope="col">Nama Tambak</th>
                            <th scope="col">Inspektur</th>
                            <th scope="col">Tanggal Pengajuan</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registration): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong><?php echo e($registration->reg); ?></strong></td>
                                
                                <td><?php echo e($registration->nama_tambak ?? 'N/A'); ?></td>
                                
                                <td><?php echo e($registration->inspector->nama ?? 'N/A'); ?></td>
                                <td><?php echo e($registration->created_at->format('d M Y, H:i')); ?></td>
                                <td>
                                    
                                    <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                </td>
                                <td class="text-center">
                                    
                                    <a href="<?php echo e(route('approval.detail', $registration->id)); ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail & Proses
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <p class="mb-0">Tidak ada pendaftaran yang menunggu persetujuan saat ini.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="d-flex justify-content-center mt-3">
                <?php echo e($registrations->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/approvals/index.blade.php ENDPATH**/ ?>