<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Farmers & Ponds Data</h3>
            <a href="<?php echo e(route('laporan.masterlist.index')); ?>" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        
        <div class="card shadow-sm border-0">
            <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
                <i class="bi bi-database"></i> Master List
            </div>
            <div class="card-body">

                <!-- MODIFIKASI: Wrapper baru untuk menampung form dan tombol ekspor -->
                <div class="row align-items-start mb-3 g-3">

                    
                    <div class="col-md-7 col-lg-8">
                        <form action="<?php echo e(route('laporan.masterlist.index')); ?>" method="GET" class="row g-3">
                            
                            <!-- MODIFIKASI: Ukuran kolom diubah agar pas di dalam wrapper baru -->
                            <div class="col-lg-7">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                    <input type="text" id="searchTable" name="code" value="<?php echo e(request('code')); ?>"
                                        class="form-control" placeholder="Cari berdasarkan Code...">
                                    <button type="submit" class="btn btn-primary">Cari</button>
                                    <?php if(request('code')): ?>
                                        <a href="<?php echo e(route('laporan.masterlist.index')); ?>"
                                            class="btn btn-secondary">Reset</a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            
                            <!-- MODIFIKASI: Ukuran kolom diubah agar pas di dalam wrapper baru -->
                            <div class="col-lg-5">
                                <div class="input-group">
                                    <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                                    <select name="per_page" class="form-select" onchange="this.form.submit()">
                                        <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($size); ?>"
                                                <?php echo e(request('per_page', 10) == $size ? 'selected' : ''); ?>>
                                                <?php echo e($size); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <label class="input-group-text bg-light">Data</label>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- BARU: Kolom untuk Tombol Ekspor -->
                    <div class="col-md-5 col-lg-4 d-flex justify-content-md-end">
                        <div class="btn-group">
                            <a href="<?php echo e(route('laporan.exportExcel', request()->query())); ?>" class="btn btn-success">
                                <i class="bi bi-file-earmark-excel"></i> Export Excel
                            </a>
                            <a href="<?php echo e(route('laporan.exportPdf', request()->query())); ?>" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                        </div>
                    </div>
                </div>

                <!-- MODIFIKASI: Info Pagination dipindahkan ke barisnya sendiri agar rapi -->
                <div class="text-md-end text-center mb-3">
                    <small class="text-muted">
                        Menampilkan <strong><?php echo e($ponds->firstItem()); ?></strong> - <strong><?php echo e($ponds->lastItem()); ?></strong>
                        dari <strong><?php echo e($ponds->total()); ?></strong> data
                    </small>
                </div>


                
                <div class="table-responsive" style="max-height: 75vh; overflow:auto; border:1px solid #ddd;">
                    <table class="table table-bordered table-hover table-striped align-middle mb-0" id="tabelData"
                        style="font-size: 12px;">
                        <thead class="text-center align-middle"
                            style="position: sticky; top:0; z-index:5; background:#f8f9fa; font-size:11px;">
                            
                            <tr>
                                <th rowspan="2">No</th>
                                <th rowspan="2">Reg</th>
                                <th rowspan="2">Code</th>
                                <th rowspan="2">Location</th>
                                <th rowspan="2">Name of Farms</th>
                                <th rowspan="2">Name of Farmer</th>
                                <th rowspan="2">Assistant of Farmer</th>
                                <th rowspan="2">Name of Caretaker</th>
                                <th rowspan="2">Total Area (Ha)</th>
                                <th rowspan="2">Effective Area (Ha)</th>
                                <th rowspan="2">Date</th>
                                <th rowspan="2">Hour</th>
                                <th rowspan="2">INISIAL / INTERNAL</th>
                                <th rowspan="2">Name of Inspector</th>
                                <th rowspan="2">Legality of Farms</th>
                                <th rowspan="2">Total Pond</th>
                                <th rowspan="2">Date Agreement</th>
                                <th rowspan="2">Status of Farms</th>
                                <th rowspan="2">Register Members</th>
                                <th rowspan="2">Farm Location</th>

                                
                                <th colspan="7" class="text-center" style="background-color:#e2f5e2;">Shrimp</th>
                                <th colspan="7" class="text-center" style="background-color:#e6f9f0;">Milkfish</th>
                                <th colspan="6" class="text-center" style="background-color:#fff9e6;">Other Species</th>
                                <th colspan="9" class="text-center" style="background-color:#e9f7fb;">Supporting Inputs
                                </th>
                                <th colspan="7" class="text-center" style="background-color:#fdeaea;">Audit / Training
                                </th>
                            </tr>
                            <tr>
                                
                                <th>Date</th>
                                <th>Pond</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Source</th>
                                <th>Harvest Plan</th>
                                <th>Action</th>
                                
                                <th>Date</th>
                                <th>Pond</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Source</th>
                                <th>Est. Harvest (Kg)</th>
                                <th>Action</th>
                                
                                <th>Date</th>
                                <th>Species</th>
                                <th>Type</th>
                                <th>Total</th>
                                <th>Source</th>
                                <th>Action</th>
                                
                                <th>Input Name</th>
                                <th>Date</th>
                                <th>Pond</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Allowed/Forbidden</th>
                                <th>Phase</th>
                                <th>Supplier</th>
                                <th>Action</th>
                                
                                <th>Findings</th>
                                <th>Training Date</th>
                                <th>Training Hour</th>
                                <th>Legality</th>
                                <th>Certificate</th>
                                <th>Location</th>
                                <th>File Inspection</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $ponds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="text-center"><?php echo e($ponds->firstItem() + $loop->index); ?></td>
                                    <td><?php echo e($pond->registration->reg ?? '-'); ?></td>
                                    <td><?php echo e($pond->code); ?></td>
                                    <td><?php echo e($pond->regency?->regency_name ?? '-'); ?></td>
                                    <td><?php echo e($pond->name_of_farm); ?></td>
                                    <td><?php echo e($pond->farmer->name_of_farmer ?? '-'); ?></td>
                                    <td><?php echo e($pond->farmer->assistant_of_farmer ?? '-'); ?></td>
                                    <td><?php echo e($pond->farmer->name_of_caretaker ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->total_area); ?></td>
                                    <td class="text-center"><?php echo e($pond->effective_area); ?></td>
                                    <td><?php echo e($pond->registration_date?->format('d-m-Y') ?? '-'); ?></td>
                                    <td>
                                        <?php if($pond->activity_start_hour || $pond->activity_end_hour): ?>
                                            <?php echo e($pond->activity_start_hour?->format('H:i') ?? '...'); ?> -
                                            <?php echo e($pond->activity_end_hour?->format('H:i') ?? '...'); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($pond->registered_by_initials ?? '-'); ?></td>
                                    <td><?php echo e($pond->inspector->nama ?? '-'); ?></td>
                                    <td><?php echo e($pond->legality_of_farm ?? '-'); ?></td>
                                    <td class="text-center">-</td>
                                    <td><?php echo e($pond->registration->approved_at?->format('d-m-Y') ?? '-'); ?></td>
                                    <td class="text-center">
                                        <?php if($pond->farm_status == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php elseif($pond->farm_status == 'inactive'): ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?php echo e(ucfirst($pond->farm_status)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($pond->registration->approved_at?->format('d-m-Y') ?? '-'); ?></td>
                                    <td>
                                        <?php
                                            // [REVISI] Ambil nama dari relasi, bukan properti lama
                                            $locationParts = [
                                                $pond->village?->village_name,
                                                $pond->subdistrict?->subdistrict_name,
                                                $pond->regency?->regency_name,
                                            ];

                                            // Hapus bagian yang kosong atau null
                                            $locationParts = array_filter($locationParts);

                                            // Gabungkan dengan koma, atau tampilkan '-' jika kosong
                                            echo !empty($locationParts) ? implode(', ', $locationParts) : '-';
                                        ?>
                                    </td>

                                    
                                    <td><?php echo e($pond->latestShrimpSeedSpread->date ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->latestShrimpSeedSpread->number_of_pond ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestShrimpSeedSpread->type_of_stock ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->latestShrimpSeedSpread->total_release ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestShrimpSeedSpread->name_of_supplier ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestShrimpSeedSpread->harvest_plan ?? '-'); ?></td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary <?php echo e(!$pond->latestShrimpSeedSpread ? 'disabled' : ''); ?>">View</a>
                                    </td>

                                    
                                    <td><?php echo e($pond->latestMilkfishSeedSpread->date ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->latestMilkfishSeedSpread->number_of_pond ?? '-'); ?>

                                    </td>
                                    <td><?php echo e($pond->latestMilkfishSeedSpread->type_of_stock ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->latestMilkfishSeedSpread->total_release ?? '-'); ?>

                                    </td>
                                    <td><?php echo e($pond->latestMilkfishSeedSpread->name_of_supplier ?? '-'); ?></td>
                                    <td class="text-center">
                                        <?php echo e($pond->latestMilkfishSeedSpread->estimated_harvest_kg ?? '-'); ?></td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary <?php echo e(!$pond->latestMilkfishSeedSpread ? 'disabled' : ''); ?>">View</a>
                                    </td>

                                    
                                    <td><?php echo e($pond->latestOtherSpeciesSeedSpread->date ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestOtherSpeciesSeedSpread->species ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestOtherSpeciesSeedSpread->type_of_stock ?? '-'); ?></td>
                                    <td class="text-center">
                                        <?php echo e($pond->latestOtherSpeciesSeedSpread->total_release ?? '-'); ?>

                                    </td>
                                    <td><?php echo e($pond->latestOtherSpeciesSeedSpread->name_of_supplier ?? '-'); ?></td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary <?php echo e(!$pond->latestOtherSpeciesSeedSpread ? 'disabled' : ''); ?>">View</a>
                                    </td>

                                    
                                    <td><?php echo e($pond->latestSupportingInput->name_of_input ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestSupportingInput->date ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->latestSupportingInput->number_of_pond ?? '-'); ?></td>
                                    <td class="text-center"><?php echo e($pond->latestSupportingInput->quantity ?? '-'); ?></td>
                                    <td><?php echo e($pond->latestSupportingInput->unit ?? '-'); ?></td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td><?php echo e($pond->latestSupportingInput->name_of_supplier ?? '-'); ?></td>
                                    <td class="text-center"><a href="#"
                                            class="btn btn-sm btn-primary <?php echo e(!$pond->latestSupportingInput ? 'disabled' : ''); ?>">View</a>
                                    </td>

                                    
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="54" class="text-center text-muted p-5">
                                        <h4>Data Tidak Ditemukan</h4>
                                        <p>Belum ada data tambak yang telah disetujui.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="mt-3">
                    <?php echo e($ponds->links()); ?>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple table search
        // CATATAN: Script search ini hanya mencari di halaman yang tampil (client-side).
        // Search 'code' Anda sudah ditangani oleh form (server-side), jadi
        // Anda mungkin tidak memerlukan script ini, atau Anda ingin mengubahnya
        // agar tidak konflik dengan 'name="code"'.
        document.getElementById("searchTable").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelData tbody tr");
            rows.forEach(function(row) {
                // Cek jika baris bukan baris 'Data tidak ditemukan'
                if (row.querySelectorAll('td').length > 1) {
                    let text = row.textContent.toLowerCase();
                    row.style.display = text.includes(input) ? "" : "none";
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/laporan/master-list.blade.php ENDPATH**/ ?>