<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>All Supporting Input Data</h3>
        <a href="<?php echo e(route('laporan.supportinginput.index')); ?>" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Bahan Penunjang
        </div>
        <div class="card-body">
            
            <form action="<?php echo e(route('laporan.supportinginput.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>

                        
                        <input
                            type="text"
                            id="searchInput"
                            name="search"
                            value="<?php echo e(request('search')); ?>"
                            class="form-control"
                            placeholder="Cari berdasarkan kode/nama tambak...">

                        <button type="submit" class="btn btn-primary">Cari</button>

                        <?php if(request('search')): ?>
                            <a href="<?php echo e(route('laporan.supportinginput.index')); ?>" class="btn btn-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>


            
            <div class="table-responsive">
                <table id="tabelSupporting" class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>No</th>
                            <th>Reg</th>
                            <th>Kode</th>
                            <th>Nama Tambak</th>
                            <th>Tanggal</th>
                            <th>Jenis / Nama Produk</th>
                            <th>Kedokan No</th>
                            <th>Kuantitas (kg)</th>
                            <th>Beli Dari</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($data->firstItem() + $index); ?></td>
                            <td><?php echo e($item->pond->registration->reg ?? '-'); ?></td>
                            <td><?php echo e($item->pond->code ?? '-'); ?></td>
                            <td><?php echo e($item->pond->name_of_farm ?? '-'); ?></td>
                            <td><?php echo e($item->date); ?></td>
                            <td><?php echo e($item->name_of_input); ?></td>
                            <td><?php echo e($item->number_of_pond); ?></td>
                            <td><?php echo e($item->quantity); ?></td>
                            <td><?php echo e($item->name_of_supplier); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">
                                Tidak ada data bahan penunjang
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-4 mb-2">
                <?php echo e($data->links('pagination::bootstrap-5')); ?>

            </div>

        </div>
    </div>
</div>
<script>
    const input = document.getElementById("searchTable");
    const rows = document.querySelectorAll("#tabelSupporting tbody tr");

    input.addEventListener("keyup", function() {
        const value = this.value.toLowerCase();

        rows.forEach(row => {
            const kode = row.cells[2]?.textContent.toLowerCase() || "";
            const nama = row.cells[3]?.textContent.toLowerCase() || "";
            row.style.display = (kode.includes(value) || nama.includes(value)) ? "" : "none";
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/laporan/bahan-penunjang.blade.php ENDPATH**/ ?>