<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>All Other Species Seed Spread Data</h3>
        <a href="<?php echo e(route('laporan.otherspecies.index')); ?>" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Jenis Lain
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('laporan.otherspecies.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchTable" name="code"
                            value="<?php echo e(request('code')); ?>"
                            class="form-control" placeholder="Cari berdasarkan Code...">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if(request('code')): ?>
                            <a href="<?php echo e(route('laporan.otherspecies.index')); ?>" class="btn btn-secondary">Reset</a>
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
                        Menampilkan <strong><?php echo e($data->firstItem()); ?></strong> -
                        <strong><?php echo e($data->lastItem()); ?></strong>
                        dari <strong><?php echo e($data->total()); ?></strong> data
                    </small>
                </div>
            </form>

            
            <div class="table-responsive">
                <table id="tabelJenisLain" class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>No</th>
                            <th>Reg</th>
                            <th>Kode</th>
                            <th>Nama Tambak</th>
                            <th>Tanggal</th>
                            <th>Jenis/Benih</th>
                            <th>Umur</th>
                            <th>Total Tebar</th>
                            <th>Kedokan No</th>
                            <th>Sumber</th>
                            <th>Spesies</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($data->firstItem() + $index); ?></td>
                                <td><?php echo e($item->pond->registration->reg ?? '-'); ?></td>
                                <td class="kode-tambak"><?php echo e($item->pond->code ?? '-'); ?></td>
                                <td class="nama-tambak"><?php echo e($item->pond->name_of_farm ?? '-'); ?></td>
                                <td><?php echo e($item->date); ?></td>
                                <td><?php echo e($item->type_of_stock); ?></td>
                                <td><?php echo e($item->stock_age); ?></td>
                                <td><?php echo e($item->total_release); ?></td>
                                <td><?php echo e($item->number_of_pond); ?></td>
                                <td><?php echo e($item->source_of_stock); ?></td>
                                <td><?php echo e($item->species); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="11" class="text-center text-muted py-3">
                                    Tidak ada data jenis lain
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-3 d-flex justify-content-end">
                <?php echo e($data->links('pagination::bootstrap-5')); ?>

            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<script>
    document.getElementById("searchTable").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelJenisLain tbody tr");

        rows.forEach(function(row) {
            let kode = row.querySelector(".kode-tambak")?.textContent.toLowerCase() || "";
            let nama = row.querySelector(".nama-tambak")?.textContent.toLowerCase() || "";

            if (kode.includes(input) || nama.includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/laporan/tebar-benih-lain.blade.php ENDPATH**/ ?>