<?php $__env->startSection('content'); ?>
    <div class="container-fluid">

        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Milkfish Seed Spread Data</h3>
            <a href="<?php echo e(route('laporan.milkfish.index')); ?>" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        
        <div class="card shadow-sm border-0">
            <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
                <i class="bi bi-database"></i> Daftar Data Tebar Benih Bandeng
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('laporan.milkfish.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                    
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="search"
                                value="<?php echo e(request('search')); ?>"
                                class="form-control" placeholder="Cari berdasarkan kode/nama tambak...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            <?php if(request('search')): ?>
                                <a href="<?php echo e(route('laporan.milkfish.index')); ?>" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                
                <div class="table-responsive">
                    <table id="tabelBenihBandeng" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 8%;">Reg</th>
                                <th style="width: 8%;">Kode</th>
                                <th style="width: 12%;">Nama Tambak</th>
                                <th style="width: 10%;">Tanggal</th>
                                <th style="width: 15%;">Tipe & Umur (hari)</th>
                                <th style="width: 12%;">Jumlah Tebar</th>
                                <th style="width: 10%;">Kedokan No.</th>
                                <th style="width: 12%;">Estimasi Panen (kg)</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $spreads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $spread): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><?php echo e($spread->pond->registration->reg ?? '-'); ?></td>
                                    <td class="kode-tambak"><?php echo e($spread->pond?->code ?? '-'); ?></td>
                                    <td class="nama-tambak"><?php echo e($spread->pond?->name_of_farm ?? '-'); ?></td>
                                    <td><?php echo e($spread->date); ?></td>
                                    <td><?php echo e($spread->type_of_stock); ?> (<?php echo e($spread->stock_age); ?> hari)</td>
                                    <td><?php echo e($spread->total_release); ?></td>
                                    <td><?php echo e($spread->number_of_pond); ?></td>
                                    <td><?php echo e($spread->estimated_harvest_kg); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        Tidak ada data benih bandeng
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                    
                    <div class="mt-4 mb-2">
                        <?php echo e($spreads->links('pagination::bootstrap-5')); ?>

                    </div>
            </div>
        </div>
    </div>

<script>
    const input = document.getElementById("searchTable");
    const rows = document.querySelectorAll("#tabelBenihWindu tbody tr");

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

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/laporan/tebar-benih-bandeng.blade.php ENDPATH**/ ?>