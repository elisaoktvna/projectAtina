<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Farmers Data</h3>
            <a href="<?php echo e(route('laporan.farmer.index')); ?>" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Petani
        </div>
        <div class="card-body">
                <form action="<?php echo e(route('laporan.farmer.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                    
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="search"
                                value="<?php echo e(request('search')); ?>"
                                class="form-control" placeholder="Cari berdasarkan nama petani...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            <?php if(request('search')): ?>
                                <a href="<?php echo e(route('laporan.farmer.index')); ?>" class="btn btn-secondary">Reset</a>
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

                    
                    <div class="col-md-3 col-lg-4 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong><?php echo e($farmers->firstItem()); ?></strong> - <strong><?php echo e($farmers->lastItem()); ?></strong>
                            dari <strong><?php echo e($farmers->total()); ?></strong> data
                        </small>
                    </div>
                </form>

            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center fw-semibold">
                        <tr>
                            <th>No</th>
                            <th>Nama Petani</th>
                            <th>Nama Anemer</th>
                            <th>Nama Pendega</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="dataBody">
                        <?php $__empty_1 = true; $__currentLoopData = $farmers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $farmer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($farmers->firstItem() + $index); ?></td>
                                <td><?php echo e($farmer->name_of_farmer); ?></td>
                                <td><?php echo e($farmer->assistant_of_farmer); ?></td>
                                <td><?php echo e($farmer->name_of_caretaker); ?></td>
                                <td><?php echo e($farmer->telephone_number); ?></td>
                                <td><?php echo e($farmer->farm_location); ?></td>
                                <td><span class="badge bg-success">Aktif</span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Tidak ada data petani</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

            
            <div class="mt-3 d-flex justify-content-center">
                <?php echo e($farmers->appends(request()->all())->links('pagination::bootstrap-5')); ?>

            </div>

        </div>
    </div>
</div>
<script>
    const input = document.getElementById("searchTable");
    const rows = document.querySelectorAll("table tbody tr");

    input.addEventListener("keyup", function() {
        const value = this.value.toLowerCase();

        rows.forEach(row => {
            const nama = row.cells[1]?.textContent.toLowerCase(); // ubah dari 2 ke 1
            row.style.display = nama.includes(value) ? "" : "none";
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/laporan/petani.blade.php ENDPATH**/ ?>