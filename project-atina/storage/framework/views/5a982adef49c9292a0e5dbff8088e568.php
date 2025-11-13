<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Tambak Siap Panen</h3>
        
        
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold" style="background:#3f51b5;">
            <i class="bi bi-water me-2"></i> Pilih Tambak untuk Memulai Proses Panen
        </div>
        <div class="card-body">

            
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 10%">Kode</th>
                            <th style="width: 20%">Nama Tambak</th>
                            <th style="width: 20%">Nama Petani</th>
                            <th style="width: 15%">Lokasi (Desa)</th>
                            <th style="width: 15%">Status Inspeksi Terakhir</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration + $ponds->firstItem() - 1); ?></td>
                                <td class="fw-bold"><?php echo e($pond->code); ?></td>
                                <td><?php echo e($pond->name_of_farm); ?></td>
                                <td><?php echo e($pond->farmer->name_of_farmer ?? '-'); ?></td>
                                <td><?php echo e($pond->village->village_name ?? '-'); ?></td>

                                
                                <td class="text-center">
                                    <?php if($pond->latestInspection): ?>
                                        <?php if($pond->latestInspection->manager_approved_at): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle-fill me-1"></i> Siap Panen
                                            </span>
                                            <br><small class="text-muted" style="font-size: 0.75rem;">
                                                Disetujui: <?php echo e($pond->latestInspection->manager_approved_at->format('d/m/Y')); ?>

                                            </small>
                                        <?php elseif($pond->latestInspection->supervisor_approved_at): ?>
                                            <span class="badge bg-info text-dark">
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Manajer
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-hourglass-split me-1"></i> Proses Inspeksi
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-x-circle me-1"></i> Belum Diinspeksi
                                        </span>
                                    <?php endif; ?>
                                </td>

                                
                                <td class="text-center">
                                    <?php if($pond->latestInspection && $pond->latestInspection->manager_approved_at): ?>
                                        
                                        <a href="<?php echo e(route('harvest.statement.create', $pond->id)); ?>" class="btn btn-primary btn-sm w-100">
                                            <i class="bi bi-file-earmark-text me-1"></i> Buat Pernyataan
                                        </a>
                                    <?php else: ?>
                                        
                                        <button class="btn btn-secondary btn-sm w-100" disabled title="Selesaikan inspeksi terlebih dahulu">
                                            <i class="bi bi-lock-fill me-1"></i> Terkunci
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data tambak yang aktif.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-4 d-flex justify-content-end">
                <?php echo e($ponds->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/monitoring-panen/index.blade.php ENDPATH**/ ?>