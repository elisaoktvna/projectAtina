<?php $__env->startSection('content'); ?>
    <div class="container-fluid">

        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Shrimp Seed Spread Data</h3>
            <a href="<?php echo e(route('laporan.shrimp.index')); ?>" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        
        <div class="card shadow-sm border-0">
            <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
                <i class="bi bi-database"></i> Daftar Data Tebar Benih Windu
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('laporan.shrimp.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                    
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="code"
                                value="<?php echo e(request('code')); ?>"
                                class="form-control" placeholder="Cari berdasarkan Code...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            <?php if(request('code')): ?>
                                <a href="<?php echo e(route('laporan.shrimp.index')); ?>" class="btn btn-secondary">Reset</a>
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
                            Menampilkan <strong><?php echo e($spreads->firstItem()); ?></strong> -
                            <strong><?php echo e($spreads->lastItem()); ?></strong>
                            dari <strong><?php echo e($spreads->total()); ?></strong> data
                        </small>
                    </div>
                </form>

                
                <div class="table-responsive">
                    <table id="tabelBenihWindu" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 8%;">Reg</th>
                                <th style="width: 8%;">Kode</th>
                                <th style="width: 12%;">Nama Tambak</th>
                                <th style="width: 10%;">Tanggal</th>
                                <th style="width: 10%;">Tipe & Umur (hari)</th>
                                <th style="width: 10%;">Jumlah Tebar</th>
                                <th style="width: 10%;">Kedikan No.</th>
                                
                                <th style="width: 12%;">Supplier</th>
                                
                                <th style="width: 10%;">Rencana Panen</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $spreads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $spread): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><?php echo e($spread->pond->registration->reg ?? '-'); ?></td>
                                    <td class="kode-tambak"><?php echo e($spread->pond->code); ?></td>
                                    <td class="nama-tambak"><?php echo e($spread->pond->name_of_farm); ?></td>
                                    <td><?php echo e($spread->date); ?></td>
                                    <td><?php echo e($spread->type_of_stock); ?> (<?php echo e($spread->stock_age); ?> hari)</td>
                                    <td><?php echo e($spread->total_release); ?></td>
                                    <td><?php echo e($spread->number_of_pond); ?></td>
                                    
                                    <td><?php echo e($spread->name_of_supplier); ?></td>
                                    
                                    <td><?php echo e($spread->harvest_plan); ?></td>

                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-3">
                                        Tidak ada data benih windu
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <script>
        document.getElementById("searchbenihwindu").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelBenihWindu tbody tr");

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

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/laporan/tebar-benih-windu.blade.php ENDPATH**/ ?>