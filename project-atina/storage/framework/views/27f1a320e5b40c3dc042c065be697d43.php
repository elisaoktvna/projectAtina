<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4"> 
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3 class="mb-0"><i class="bi bi-list-check me-2"></i> Daftar Pendaftaran Menunggu Persetujuan</h3>
        </div>
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

        <div class="card-body">
            <form action="<?php echo e(route('approval.index')); ?>" method="GET" class="row align-items-center mb-3 g-3">
                
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" name="search" value="<?php echo e(request('search')); ?>" class="form-control"
                            placeholder="Cari berdasarkan nomor REG...">
                        <button type="button" class="btn btn-primary" id="btnSearch">Cari</button>
                        <?php if(request('search')): ?>
                            <a href="<?php echo e(route('approval.index')); ?>" class="btn btn-secondary">Reset</a>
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
                        Menampilkan <strong><?php echo e($registrations->firstItem()); ?></strong> - <strong><?php echo e($registrations->lastItem()); ?></strong>
                        dari <strong><?php echo e($registrations->total()); ?></strong> data
                    </small>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No. REG</th>
                            <th scope="col">Nama Tambak</th>
                            <th scope="col">Inspektur</th>
                            <th scope="col">Tanggal Pengajuan</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <!-- PENTING: beri id dataBody supaya JS bisa update isi tabel -->
                    <tbody id="dataBody">
                        <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registration): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong><?php echo e($registration->reg); ?></strong></td>
                                <td><?php echo e($registration->nama_tambak ?? 'N/A'); ?></td>
                                <td><?php echo e($registration->inspector->nama ?? 'N/A'); ?></td>
                                <td><?php echo e($registration->created_at->format('d M Y, H:i')); ?></td>
                                <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('approval.detail', $registration->id)); ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail & Proses
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada pendaftaran yang menunggu persetujuan saat ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
            
            <div class="d-flex justify-content-center mt-3">
                <?php echo e($registrations->links()); ?>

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
                const url = `<?php echo e(route('approval.search')); ?>?q=${encodeURIComponent(q)}`;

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

                        data.forEach(item => {
                        const kode = item.kode_inspeksi ?? 'N/A';
                        const tambak = item.pond?.name_of_farm ?? 'N/A';
                        const petani = item.pond?.farmer?.name_of_farmer ?? 'N/A';
                        const tanggal = item.created_at ? new Date(item.created_at).toLocaleString('id-ID') : '-';

                        tbody.innerHTML += `
                            <tr>
                                <td><strong>${escapeHtml(kode)}</strong></td>
                                <td>${escapeHtml(tambak)}</td>
                                <td>${escapeHtml(petani)}</td>
                                <td>${escapeHtml(tanggal)}</td>
                                <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                <td class="text-center">
                                    <a href="/inspeksi/approval/${item.id}/detail" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail & Proses
                                    </a>
                                </td>
                            </tr>
                        `;
                    });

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

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/approvals/index.blade.php ENDPATH**/ ?>