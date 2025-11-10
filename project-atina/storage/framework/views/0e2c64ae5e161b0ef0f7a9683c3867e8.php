<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    <a href="<?php echo e(route('harvest.approval.index')); ?>" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Approval
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold d-flex justify-content-between align-items-center" style="background:#ffc107; color:#000 !important;">
            <span><i class="bi bi-eye me-2"></i> Review Pengajuan Panen</span>
            <span class="badge bg-dark"><?php echo e($harvest->created_at->format('d M Y, H:i')); ?></span>
        </div>
        <div class="card-body">

            
            <div class="row g-3 mb-4 bg-light p-3 rounded border">
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Tambak</label>
                    <p class="fs-5 mb-0"><?php echo e($harvest->pond->name_of_farm); ?> (<?php echo e($harvest->pond->code); ?>)</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold text-muted">Petani</label>
                    <p class="fs-5 mb-0"><?php echo e($harvest->pond->farmer->name_of_farmer ?? '-'); ?></p>
                </div>
                 <div class="col-md-4">
                    <label class="fw-bold text-muted">Nomor Panen (Dari Form)</label>
                    <p class="fs-5 mb-0 fw-bold text-primary"><?php echo e($harvest->statement_answers['nomor_panen'] ?? '-'); ?></p>
                </div>
            </div>

            
            <h5 class="fw-bold mb-3">Detail Pernyataan Petani</h5>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm table-striped align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th rowspan="2" style="width: 5%;">No</th>
                            <th rowspan="2">Nama Bahan Penunjang</th>
                            <th colspan="3">Jawaban Petani</th>
                        </tr>
                        <tr>
                            <th style="width: 15%;"><small>Di Tanah</small></th>
                            <th style="width: 15%;"><small>Saat Budidaya</small></th>
                            <th style="width: 15%;"><small>TIDAK Dipakai</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $pertanyaan = [
                                'Saponen', 'Tembakau', 'Tuba', 'Pestisida Kimia', 'Sianida',
                                'Pupuk Kandang', 'Bokashi', 'Pupuk Organik Cair', 'Katul/Dedak',
                                'Pupuk Organik Pabrikan', 'Kapur Pertanian (CaCO3)', 'Kapur Tohor (Ca(OH)2)',
                                'Dolomit', 'Zeolit', 'SP-36 / TSP', 'Phonska (NPK)', 'Urea', 'KCL',
                                'Kotoran Manusia', 'Pakan Alami', 'Probiotik', 'Plankton Katalis',
                                'Pakan Pabrik (Pelet)', 'Antibiotik'
                            ];
                            // Ambil jawaban dari JSON
                            $jawaban = $harvest->statement_answers['jawaban_kuesioner'] ?? [];
                        ?>

                        <?php $__currentLoopData = $pertanyaan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $soal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $jawab = $jawaban[$index + 1] ?? null; ?>
                            <tr>
                                <td class="text-center"><?php echo e($index + 1); ?></td>
                                <td><?php echo e($soal); ?></td>
                                <td class="text-center">
                                    <?php if($jawab == 'tanah'): ?> <i class="bi bi-check-circle-fill text-success fs-5"></i> <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($jawab == 'budidaya'): ?> <i class="bi bi-check-circle-fill text-success fs-5"></i> <?php endif; ?>
                                </td>
                                <td class="text-center bg-light">
                                    <?php if($jawab == 'tidak'): ?> <i class="bi bi-check-circle-fill text-secondary fs-5"></i> <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            
            <div class="row mb-4 justify-content-center">
                <div class="col-md-5 text-center">
                    <label class="fw-bold text-muted mb-2">Tanda Tangan Petani</label>
                    <div class="border p-3 bg-white rounded">
                        <?php if($harvest->farmer_signature_path): ?>
                            <img src="<?php echo e($harvest->farmer_signature_path); ?>" alt="TTD" style="max-height: 120px;">
                        <?php else: ?>
                            <p class="text-muted my-4">Tidak ada tanda tangan</p>
                        <?php endif; ?>
                    </div>
                    <p class="fw-bold mt-2"><?php echo e($harvest->farmer_name_signature); ?></p>
                </div>
            </div>

            
            <div class="card-footer bg-white d-flex justify-content-end pt-3">
                <form action="<?php echo e(route('harvest.approve', $harvest->id)); ?>" method="POST" onsubmit="return confirm('Yakin setujui data ini?');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-success btn-lg px-5 fw-bold">
                        <i class="bi bi-check-lg me-2"></i> SETUJUI (APPROVE)
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/approval/show_approval.blade.php ENDPATH**/ ?>