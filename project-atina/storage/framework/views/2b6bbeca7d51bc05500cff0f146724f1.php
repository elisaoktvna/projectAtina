<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #2c3e50;">
            <i class="bi bi-graph-up-arrow me-2"></i> Laporan Produktivitas Tambak
        </h3>
        
        <button class="btn btn-success disabled">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                
                <table class="table table-bordered table-hover align-middle mb-0 text-center" style="font-size: 12px; min-width: 1600px;">

                    
                    <thead class="fw-bold text-white" style="background:#2c3e50; vertical-align: middle;">
                        <tr>
                            <th rowspan="2" style="background:#34495e;">Reg</th>
                            <th rowspan="2" style="background:#34495e;">Code</th>
                            <th rowspan="2" style="background:#34495e;">Subdistrict</th>
                            <th rowspan="2" style="background:#34495e;">Ponds Name</th>
                            <th rowspan="2" style="background:#34495e;">Farmer</th>
                            <th rowspan="2" style="background:#34495e;">Pond Area (Ha)</th>

                            <!-- HEADER KELOMPOK UDANG -->
                            <th colspan="4" style="background:#d35400; border-bottom: 1px solid #fff;">Shrimp (Udang)</th>
                            <!-- HEADER KELOMPOK BANDENG -->
                            <th colspan="4" style="background:#2980b9; border-bottom: 1px solid #fff;">Milk Fish (Bandeng)</th>
                        </tr>
                        <tr>
                            <!-- Sub-header Udang -->
                            <th style="background:#e67e22;">Release (Ekor)</th>
                            <th style="background:#e67e22;">Harvest (Kg)</th>
                            <th style="background:#e67e22;">SR (%)</th>
                            <th style="background:#e67e22;">Prod (kg/ha)</th>

                            <!-- Sub-header Bandeng -->
                            <th style="background:#3498db;">Release (Ekor)</th>
                            <th style="background:#3498db;">Harvest (Kg)</th>
                            <th style="background:#3498db;">SR (%)</th>
                            <th style="background:#3498db;">Prod (kg/ha)</th>
                        </tr>
                    </thead>

                    
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                
                                <td class="fw-bold"><?php echo e($pond->registration->reg_code ?? '-'); ?></td>
                                <td class="fw-bold text-primary"><?php echo e($pond->code); ?></td>
                                <td><?php echo e($pond->subdistrict->subdistrict_name ?? '-'); ?></td>
                                <td class="text-start"><?php echo e($pond->name_of_farm); ?></td>
                                <td class="text-start"><?php echo e($pond->farmer->name_of_farmer ?? '-'); ?></td>
                                <td class="fw-bold" style="background-color: #f8f9fa;"><?php echo e($pond->effective_area); ?></td>

                                
                                
                                <td>
                                    <?php echo e(number_format($pond->latestShrimpSeedSpread->total_release ?? 0)); ?>

                                </td>
                                
                                <td>
                                    <?php echo e($pond->shrimp_harvest_kg > 0 ? number_format($pond->shrimp_harvest_kg, 2) : '-'); ?>

                                </td>
                                
                                <td class="<?php echo e($pond->shrimp_sr > 0 ? 'fw-bold' : 'text-muted'); ?>">
                                    <?php echo e($pond->shrimp_sr > 0 ? number_format($pond->shrimp_sr, 1).'%' : '-'); ?>

                                </td>
                                
                                <td class="<?php echo e($pond->shrimp_productivity > 0 ? 'fw-bold text-success' : 'text-muted'); ?>" style="background-color: #fdfefe;">
                                    <?php echo e($pond->shrimp_productivity > 0 ? number_format($pond->shrimp_productivity, 0) : '-'); ?>

                                </td>

                                
                                
                                <td>
                                    <?php echo e(number_format($pond->latestMilkfishSeedSpread->total_release ?? 0)); ?>

                                </td>
                                
                                <td>
                                    <?php echo e($pond->milkfish_harvest_kg > 0 ? number_format($pond->milkfish_harvest_kg, 2) : '-'); ?>

                                </td>
                                
                                <td class="<?php echo e($pond->milkfish_sr > 0 ? 'fw-bold' : 'text-muted'); ?>">
                                    <?php echo e($pond->milkfish_sr > 0 ? number_format($pond->milkfish_sr, 1).'%' : '-'); ?>

                                </td>
                                
                                <td class="<?php echo e($pond->milkfish_productivity > 0 ? 'fw-bold text-primary' : 'text-muted'); ?>" style="background-color: #f8fbff;">
                                    <?php echo e($pond->milkfish_productivity > 0 ? number_format($pond->milkfish_productivity, 0) : '-'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="14" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                    Belum ada data tambak aktif untuk dihitung produktivitasnya.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="p-3 d-flex justify-content-end">
                <?php echo e($ponds->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/laporan/produktifitas/index.blade.php ENDPATH**/ ?>