<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?php echo e(route('villages.index')); ?>" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>

        <a href="<?php echo e(route('villages.create')); ?>" class="btn text-white" style="background:#198754;">
            <i class="bi bi-plus-circle"></i> Tambah Desa
        </a>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Data Desa
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('villages.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                    
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="villages_name"
                                value="<?php echo e(request('villages_name')); ?>"
                                class="form-control" placeholder="Cari berdasarkan nama desa...">

                            <button type="submit" class="btn btn-primary">Cari</button>

                            
                            <?php if(request('villages_name')): ?>
                                <a href="<?php echo e(route('villages.index')); ?>" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </div>
            </form>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="tabelDesa">
                    <thead class="text-dark">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center">Kabupaten</th>
                            <th class="text-center">Kecamatan</th>
                            <th class="text-center">Desa</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($index + 1); ?></td>
                                <td class="text-center">
                                    <?php echo e($village->subdistrict->regency->regency_name ?? '-'); ?>

                                </td>
                                <td class="text-center">
                                    <?php echo e($village->subdistrict->subdistrict_name ?? '-'); ?>

                                </td>
                                <td class="text-center nama-desa"><?php echo e($village->village_name); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('villages.edit', $village->id)); ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="<?php echo e(route('villages.destroy', $village->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Tidak ada data desa
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 mb-2">
                <?php echo e($villages->onEachSide(1)->links('pagination::bootstrap-5')); ?>

            </div>
        </div>
    </div>
</div>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
    const input = document.getElementById("searchTable");
    const rows = document.querySelectorAll("table tbody tr");

    input.addEventListener("keyup", function() {
        const value = this.value.toLowerCase();

        rows.forEach(row => {
            const namaDesa = row.cells[3]?.textContent.toLowerCase(); // kolom nama desa
            row.style.display = namaDesa.includes(value) ? "" : "none";
        });

        // Kalau input dikosongin, tampilkan semua lagi
        if (value === "") {
            rows.forEach(row => row.style. display = "");
        }
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/Inspektur/villages/index.blade.php ENDPATH**/ ?>