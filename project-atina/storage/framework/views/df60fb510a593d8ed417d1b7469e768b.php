 

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Daftar Persetujuan Laporan Inspeksi</h4>
                    <p class="card-text">Berikut adalah daftar laporan inspeksi yang menunggu persetujuan Anda.</p>
                </div>
                <div class="card-body">

                    <?php if(session('success')): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('inspeksi.approval.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                        
                        <div class="col-md-6 col-lg-5">
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchInput" name="search" value="<?php echo e(request('search')); ?>" class="form-control"
                                    placeholder="Cari berdasarkan kode inspeksi...">
                                <button type="submit" class="btn btn-primary">Cari</button>
                                <?php if(request('search')): ?>
                                    <a href="<?php echo e(route('inspeksi.approval.index')); ?>" class="btn btn-secondary">Reset</a>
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
                                Menampilkan <strong><?php echo e($inspections->firstItem()); ?></strong> - <strong><?php echo e($inspections->lastItem()); ?></strong>
                                dari <strong><?php echo e($inspections->total()); ?></strong> data
                            </small>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode Inspeksi</th>
                                    <th>Nama Tambak</th>
                                    <th>Petambak</th>
                                    <th>Tanggal Inspeksi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="dataBody">
                                <?php $__empty_1 = true; $__currentLoopData = $inspections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inspection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($loop->iteration); ?></td>
                                        <td><strong><?php echo e($inspection->kode_inspeksi); ?></strong></td>
                                        <td><?php echo e($inspection->pond->name_of_farm ?? 'N/A'); ?></td>
                                        <td><?php echo e($inspection->pond->farmer->name_of_farmer ?? 'N/A'); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($inspection->created_at)->translatedFormat('d F Y')); ?></td>
                                        <td class="text-center">
                                            
                                            <a href="<?php echo e(route('inspeksi.approval.show', $inspection->id)); ?>" class="btn btn-primary btn-sm">
                                                Tinjau & Bandingkan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="mb-0">Tidak ada laporan inspeksi yang menunggu persetujuan.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function(){
        const input = document.getElementById('searchInput');
        const tbody = document.getElementById('dataBody');
        let timer = null;

        if (!input || !tbody) {
            console.error('Element #searchInput atau #dataBody tidak ditemukan di DOM.');
            return;
        }

        input.addEventListener('keyup', function() {
            clearTimeout(timer);
            const q = this.value;

            // debounce 350ms agar tidak spam server tiap ketik
            timer = setTimeout(() => {
                const url = `<?php echo e(route('inspeksi.approval.search')); ?>?q=${encodeURIComponent(q)}`;

                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    })
                    .then(data => {
                        tbody.innerHTML = '';

                        if (!data || data.length === 0) {
                            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada hasil ditemukan</td></tr>`;
                            return;
                        }

                        data.forEach(reg => {
                            const pondName = reg.pond?.name_of_farm ?? 'N/A';
                            const farmerName = reg.pond?.farmer?.name_of_farmer ?? 'N/A';
                            const created = reg.created_at ? new Date(reg.created_at).toLocaleString('id-ID') : '';
                            tbody.innerHTML += `
                                <tr>
                                    <td><strong>${reg.kode_inspeksi}</strong></td>
                                    <td>${escapeHtml(pondName)}</td>
                                    <td>${escapeHtml(farmerName)}</td>
                                    <td>${escapeHtml(created)}</td>
                                    <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                    <td class="text-center">
                                        <a href="/approval/${reg.id}/detail" class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye"></i> Detail & Proses
                                        </a>
                                    </td>
                                </tr>
                            `;
                        });
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-3">Gagal mengambil data.</td></tr>`;
                    });
            }, 350);
        });

        // helper sederhana untuk mencegah injection (nilai dari server kita anggap aman, tapi tetap)
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    })();
    document.getElementById('btnSearch').addEventListener('click', () => {
        input.dispatchEvent(new Event('keyup'));
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\github\projectAtina\project-atina\resources\views/inspektur/inspeksi/approval-inspeksi/index.blade.php ENDPATH**/ ?>