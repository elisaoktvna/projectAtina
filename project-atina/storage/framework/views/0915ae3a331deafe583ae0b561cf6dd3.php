<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Ponds Data</h3>
            <a href="<?php echo e(route('laporan.pond.index')); ?>" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Tambak
        </div>
        <div class="card-body">
                <form action="<?php echo e(route('laporan.pond.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                    
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="code"
                                value="<?php echo e(request('code')); ?>"
                                class="form-control" placeholder="Cari berdasarkan Code...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            <?php if(request('code')): ?>
                                <a href="<?php echo e(route('laporan.pond.index')); ?>" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="col-md-3 col-lg-3">
                        <div class="input-group">
                            <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                            <select name="per_page" class="form-select" onchange="this.form.submit()">
                                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($size); ?>" <?php echo e(request('per_page', 10) == $size ? 'selected' : ''); ?>>
                                        <?php echo e($size); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <label class="input-group-text bg-light">Data</label>
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-2"> 
                        <a href="<?php echo e(route('laporan.pond.exportExcel', request()->query())); ?>" class="btn btn-success w-100">
                            <i class="bi bi-file-earmark-excel"></i> Export Excel
                        </a>
                    </div>

                    
                    <div class="col-md-3 col-lg-4 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong><?php echo e($ponds->firstItem()); ?></strong> - <strong><?php echo e($ponds->lastItem()); ?></strong>
                            dari <strong><?php echo e($ponds->total()); ?></strong> data
                        </small>
                    </div>
                </form>

            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="tabelTambak">
                    <thead class="table-light text-center fw-semibold">
                        <tr>
                            <th>No</th>
                            <th>Reg</th>
                            <th>Kode</th>
                            <th>Nama Tambak</th>
                            <th>Nama Petani</th>
                            <th>Pendega</th>
                            <th>Anemer</th>
                            <th>Inspektur</th>
                            <th>Kabupaten</th>
                            <th>Kecamatan</th>
                            <th>Desa</th>
                            <th>Total Area</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($ponds->firstItem() + $index); ?></td>
                                <td><?php echo e($pond->registration->reg ?? '-'); ?></td>
                                <td class="kode-tambak"><?php echo e($pond->code); ?></td>
                                <td class="nama-tambak"><?php echo e($pond->name_of_farm); ?></td>
                                <td><?php echo e($pond->farmer->name_of_farmer ?? '-'); ?></td>
                                <td><?php echo e($pond->farmer->name_of_caretaker ?? '-'); ?></td>
                                <td><?php echo e($pond->farmer->assistant_of_farmer ?? '-'); ?></td>
                                <td><?php echo e($pond->inspector->nama ?? '-'); ?></td>
                                <td><?php echo e($pond->regency?->regency_name ?? '-'); ?></td>
                                <td><?php echo e($pond->subdistrict->subdistrict_name ?? '-'); ?></td>
                                <td><?php echo e($pond->village?->village_name ?? '-'); ?></td>
                                <td><?php echo e($pond->total_area); ?></td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-sm btn-primary me-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="#" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="13" class="text-center text-muted py-3">
                                    Tidak ada data tambak
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-3 d-flex justify-content-center">
                <?php echo e($ponds->appends(request()->all())->links('pagination::bootstrap-5')); ?>

            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<script>
    document.getElementById("searchTambak").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelTambak tbody tr");

        rows.forEach(function(row) {
            let kode = row.querySelector(".kode-tambak")?.textContent.toLowerCase() || "";
            let nama = row.querySelector(".nama-tambak")?.textContent.toLowerCase() || "";

            row.style.display = (kode.includes(input) || nama.includes(input)) ? "" : "none";
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/laporan/tambak.blade.php ENDPATH**/ ?>