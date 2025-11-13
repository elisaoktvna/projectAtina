<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>

        <a href="<?php echo e(route('kecamatan.create')); ?>" class="btn text-white" style="background:#198754">
            <i class="bi bi-plus-circle"></i> Tambah Kecamatan
        </a>
    </div>


    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Data Kecamatan
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('kecamatan.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">

                    
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="subdistrict_name"
                                value="<?php echo e(request('subdistrict_name')); ?>"
                                class="form-control" placeholder="Cari berdasarkan nama kecamatan...">

                            <button type="submit" class="btn btn-primary">Cari</button>

                            
                            <?php if(request('subdistrict_name')): ?>
                                <a href="<?php echo e(route('kecamatan.index')); ?>" class="btn btn-secondary">Reset</a>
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
                            Menampilkan <strong><?php echo e($subdistricts->firstItem()); ?></strong> - <strong><?php echo e($subdistricts->lastItem()); ?></strong>
                            dari <strong><?php echo e($subdistricts->total()); ?></strong> data
                        </small>
                    </div>
            </form>
        </div>

            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Kabupaten</th>
                            <th class="text-center">Nama Kecamatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $subdistricts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center"><?php echo e($index + 1); ?></td>

                            
                            <td class="text-center">
                                <?php echo e($kec->regency ? $kec->regency->regency_name : '-'); ?>

                            </td>

                            <td class="text-center"><?php echo e($kec->subdistrict_name); ?></td>

                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <a href="<?php echo e(route('kecamatan.edit', $kec->id)); ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="<?php echo e(route('kecamatan.destroy', $kec->id)); ?>" method="POST" class="d-inline">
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
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data kecamatan
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-3">
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Script Live Search -->
<script>
    const input = document.getElementById("searchTable"); // id input kamu di form
    const rows = document.querySelectorAll("table tbody tr");

    input.addEventListener("keyup", function() {
        const value = this.value.toLowerCase();

        rows.forEach(row => {
            const nama = row.cells[2]?.textContent.toLowerCase(); // kolom nama kecamatan
            row.style.display = nama.includes(value) ? "" : "none";
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/kecamatan/kecamatan.blade.php ENDPATH**/ ?>