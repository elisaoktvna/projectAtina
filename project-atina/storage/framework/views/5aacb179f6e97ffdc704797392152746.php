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

             <!-- Input Pencarian -->
            <div class="row mb-3">
                <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="searchKecamatan" class="form-control" placeholder="Type the name of the subdistrict">
                </div>
            </div>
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
                            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
    document.getElementById("searchKecamatan").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelKecamatan tbody tr");

        rows.forEach(function(row) {
            let nama = row.querySelector(".nama-kecamatan")?.textContent.toLowerCase();
            if (nama.includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/kecamatan/kecamatan.blade.php ENDPATH**/ ?>