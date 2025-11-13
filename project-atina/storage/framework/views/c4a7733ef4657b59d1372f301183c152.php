<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-database-fill text-primary me-2"></i> Master Data Panen (Langkah 13)</h3>
        
        
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0" style="font-size: 0.9rem; min-width: 1800px;">
                    <thead class="text-center text-white fw-bold" style="background:#3f51b5; vertical-align: middle;">
                        <tr>
                            <th rowspan="2" class="bg-secondary">No</th>
                            <th rowspan="2">Reg Anggota</th>
                            <th rowspan="2">Kode Tambak</th>
                            <th rowspan="2">Lokasi (Desa)</th>
                            <th rowspan="2">Nama Tambak</th>
                            <th rowspan="2">Nama Petani</th>
                            <th rowspan="2">Tanggal Panen</th>
                            <th rowspan="2">Spesies</th>
                            <th rowspan="2" style="background:#198754;">TOTAL (Kg)</th>
                            <th colspan="7" style="background:#2c3e50;">Rincian Size (Kg)</th>
                            <th rowspan="2">Dijual Ke</th>
                            <th rowspan="2">Status</th>
                        </tr>
                        <tr>
                            
                            <th style="background:#34495e;">LL</th>
                            <th style="background:#34495e;">L</th>
                            <th style="background:#34495e;">M</th>
                            <th style="background:#34495e;">S</th>
                            <th style="background:#34495e;">SS</th>
                            <th style="background:#34495e;">Curah</th>
                            <th style="background:#c0392b;">Reject</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $completedHarvests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $harvest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="fw-bold"><?php echo e($harvest->pond->registration->reg_code ?? '-'); ?></td>
                                <td class="fw-bold text-primary"><?php echo e($harvest->pond->code); ?></td>
                                <td><?php echo e($harvest->pond->village->village_name ?? '-'); ?></td>
                                <td><?php echo e($harvest->pond->name_of_farm); ?></td>
                                <td><?php echo e($harvest->pond->farmer->name_of_farmer ?? '-'); ?></td>
                                <td class="text-center"><?php echo e($harvest->harvest_date ? $harvest->harvest_date->format('d/m/Y') : '-'); ?></td>
                                <td><?php echo e($harvest->species); ?></td>

                                
                                <td class="text-end fw-bold bg-success text-white" style="font-size:1rem;">
                                    <?php echo e(number_format($harvest->total_kg, 2)); ?>

                                </td>

                                
                                <td class="text-end"><?php echo e($harvest->size_ll > 0 ? number_format($harvest->size_ll, 2) : '-'); ?></td>
                                <td class="text-end"><?php echo e($harvest->size_l > 0 ? number_format($harvest->size_l, 2) : '-'); ?></td>
                                <td class="text-end"><?php echo e($harvest->size_m > 0 ? number_format($harvest->size_m, 2) : '-'); ?></td>
                                <td class="text-end"><?php echo e($harvest->size_s > 0 ? number_format($harvest->size_s, 2) : '-'); ?></td>
                                <td class="text-end"><?php echo e($harvest->size_ss > 0 ? number_format($harvest->size_ss, 2) : '-'); ?></td>
                                <td class="text-end"><?php echo e($harvest->size_c > 0 ? number_format($harvest->size_c, 2) : '-'); ?></td>
                                <td class="text-end text-danger fw-bold" style="background:#fdeaea;">
                                    <?php echo e($harvest->size_reject > 0 ? number_format($harvest->size_reject, 2) : '-'); ?>

                                </td>

                                <td><?php echo e($harvest->sell_to_other ?? '-'); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success">Selesai</span>
                                </td>

                                <td class="text-center">
                                    <a href="<?php echo e(route('harvest.export_pdf', $harvest->id)); ?>" class="btn btn-sm btn-danger" target="_blank" title="Cetak PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="18" class="text-center py-5 text-muted fs-5">
                                    Belum ada data panen yang selesai.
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

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/monitoring-panen/master/index.blade.php ENDPATH**/ ?>