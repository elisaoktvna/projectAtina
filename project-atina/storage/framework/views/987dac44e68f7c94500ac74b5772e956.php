 

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Daftar Persetujuan Laporan Inspeksi</h4>
                    <p class="card-text">Berikut adalah daftar laporan inspeksi yang menunggu persetujuan Anda.</p>
                </div>
                <div class="card-body">

                    <?php if(session('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode Inspeksi</th>
                                    <th>Nama Tambak</th>
                                    <th>Petambak</th>
                                    <th>Tanggal Inspeksi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $inspections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inspection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($loop->iteration); ?></td>
                                        <td><strong><?php echo e($inspection->kode_inspeksi); ?></strong></td>
                                        <td><?php echo e($inspection->pond->name_of_farm ?? 'N/A'); ?></td>
                                        <td><?php echo e($inspection->pond->farmer->name_of_farmer ?? 'N/A'); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($inspection->created_at)->translatedFormat('d F Y')); ?></td>
                                        <td class="text-center">
                                            
                                            <a href="<?php echo e(route('inspeksi.approval.show', $inspection->id)); ?>" class="btn btn-primary btn-sm">
                                                Tinjau & Bandingkan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="mb-0">Tidak ada laporan inspeksi yang menunggu persetujuan.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/inspeksi/approval-inspeksi/index.blade.php ENDPATH**/ ?>