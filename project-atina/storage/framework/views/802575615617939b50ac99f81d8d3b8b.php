 

<?php $__env->startSection('content'); ?>
    <div class="container-fluid mt-4">

        
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Detail Pendaftaran: <strong><?php echo e($registration->reg); ?></strong>
                    </h4>
                    <small class="text-muted">Nama Tambak: <?php echo e($registration->nama_tambak); ?></small>
                </div>
                <div>
                    <a href="<?php echo e(route('approval.index')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>

            <div class="card-body">
                
                <div class="accordion" id="registrationDetailAccordion">

                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <strong>Step 1: Informasi Umum & Petani</strong>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    
                                    <div class="col-md-6">
                                        <h8>Informasi Tambak</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Nama Tambak</strong></td>
                                                <td>: <?php echo e($registration->draft_data['nama_tambak'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Luas</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas'] ?? 'N/A'); ?> Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Lokasi</strong></td>
                                                <td>: Desa <?php echo e($registration->draft_data['desa'] ?? 'N/A'); ?>, Kec.
                                                    <?php echo e($registration->draft_data['nama_kecamatan'] ?? 'N/A'); ?>,
                                                    <?php echo e($registration->draft_data['kabupaten'] ?? 'N/A'); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sejarah Lahan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sejarah_lahan'] ?? 'N/A'); ?></td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-3">Status Lahan</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Kepemilikan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['status_kepemilikan'] ?? 'N/A'); ?>

                                                    <?php if(($registration->draft_data['status_kepemilikan'] ?? '') === 'Sewa'): ?>
                                                        <br><small class="text-muted">(Sewa dari
                                                            <?php echo e(\Carbon\Carbon::parse($registration->draft_data['tanggal_sewa_mulai'])->format('d M Y')); ?>

                                                            s/d
                                                            <?php echo e(\Carbon\Carbon::parse($registration->draft_data['tanggal_sewa_selesai'])->format('d M Y')); ?>)</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status Tanah</strong></td>
                                                <td>: <?php echo e($registration->draft_data['status_tanah'] ?? 'N/A'); ?>

                                                    <?php if(($registration->draft_data['status_tanah'] ?? '') === 'Lainnya'): ?>
                                                        (<?php echo e($registration->draft_data['status_tanah_lainnya'] ?? ''); ?>)
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    
                                    <div class="col-md-6">
                                        <h8>Informasi Petani / Pengelola</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Nama Petani</strong></td>
                                                <td>: <?php echo e($registration->draft_data['nama_petani'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Alamat</strong></td>
                                                <td>: <?php echo e($registration->draft_data['alamat'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>No. HP</strong></td>
                                                <td>: <?php echo e($registration->draft_data['hp'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>No. Telepon</strong></td>
                                                <td>: <?php echo e($registration->draft_data['no_tlp'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Pendega</strong></td>
                                                <td>: <?php echo e($registration->draft_data['nama_pendega'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Anemer</strong></td>
                                                <td>: <?php echo e($registration->draft_data['nama_anemer'] ?? 'N/A'); ?></td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-3">Rencana Budidaya</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Rencana Panen</strong></td>
                                                <td>: <?php echo e($registration->draft_data['rencana_panen'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Umur Udang</strong></td>
                                                <td>: <?php echo e($registration->draft_data['umur_udang'] ?? 'N/A'); ?> hari</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Rencana Jual</strong></td>
                                                <td>: <?php echo e($registration->draft_data['rencana_jual'] ?? 'N/A'); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>

                                <h8 class="mt-3">Tabel Pemakaian Pupuk/Pestisida/Kapur (3 Tahun)</h8>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th>Jenis</th>
                                            <th>Jumlah (kg)</th>
                                            <th>Bulan/Tahun</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $jenisItems = $registration->draft_data['jenis[]'] ?? [];
                                            $jumlahItems = $registration->draft_data['jumlah[]'] ?? [];
                                            $bulanTahunItems = $registration->draft_data['bulan_tahun[]'] ?? [];
                                        ?>

                                        <?php if(!empty($jenisItems) && count(array_filter($jenisItems)) > 0): ?>
                                            <?php $__currentLoopData = $jenisItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(!empty($jenis) || !empty($jumlahItems[$index] ?? '')): ?>
                                                    <tr>
                                                        <td><?php echo e($jenis); ?></td>
                                                        <td class="text-center"><?php echo e($jumlahItems[$index] ?? ''); ?></td>
                                                        <td class="text-center"><?php echo e($bulanTahunItems[$index] ?? ''); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="text-muted text-center">Tidak ada data pemakaian
                                                    yang diisi.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                                <hr>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h8>Tanda Tangan & Tanggal</h8>
                                        <p><strong>Tanggal Pengajuan:</strong>
                                            <?php echo e(!empty($registration->draft_data['tanggal']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal'])->format('d F Y') : 'N/A'); ?>

                                        </p>
                                        <?php if(!empty($registration->draft_data['ttd'])): ?>
                                            <img src="<?php echo e($registration->draft_data['ttd']); ?>" class="img-thumbnail"
                                                style="max-height: 150px;" alt="TTD Step 1">
                                        <?php else: ?>
                                            <p class="text-muted">(Tidak ada tanda tangan)</p>
                                        <?php endif; ?>
                                    </div>

                                   <div class="col-md-6">
                                        <h8>Lampiran Foto</h8>
                                        <?php if(!empty($registration->draft_data['form_attachments'])): ?>
                                            <?php $__currentLoopData = $registration->draft_data['form_attachments']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <p class="mb-1">
                                                    <strong><?php echo e(Str::headline(str_replace('_', ' ', $attachment['id']))); ?>:</strong>
                                                </p>
                                                <img src="<?php echo e($attachment['base64']); ?>" class="img-thumbnail mb-2"
                                                    style="max-height: 200px;" alt="Lampiran">
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <p class="text-muted">(Tidak ada lampiran)</p>
                                        <?php endif; ?>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <strong>Step 2: Pernyataan Petani</strong>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">
                                <p class="text-muted">Berikut adalah pernyataan yang telah disetujui oleh petani atau
                                    pengelola.</p>
                                <table class="table table-sm table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="80%">Pernyataan</th>
                                            <th class="text-center">Jawaban</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Tidak menggunakan tenaga kerja di bawah umur.</td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q1'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Semua tenaga kerja resmi dan menerima upah dengan layak.</td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q2'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada diskriminasi dalam bentuk apapun di lingkungan kerja.</td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q3'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada kekerasan fisik atau verbal terhadap pekerja.</td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q4'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Pekerja berhak mendapatkan pelatihan K3 dan kebebasan berserikat.</td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q5'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada konflik dengan masyarakat sekitar terkait lahan.</td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q6'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Memiliki fungsi administratif untuk pencatatan produksi dan lacak balak.
                                            </td>
                                            <td class="text-center">
                                                <strong><?php echo e(ucfirst($registration->draft_data['q7'] ?? '?')); ?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <hr>

                                <h5 class="mt-3">Tanda Tangan Pengelola</h5>
                                <?php if(!empty($registration->draft_data['ttd_step_2'])): ?>
                                    <img src="<?php echo e($registration->draft_data['ttd_step_2']); ?>" class="img-thumbnail"
                                        style="max-height: 150px;" alt="TTD Step 2">
                                <?php else: ?>
                                    <p class="text-muted">(Tidak ada tanda tangan)</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    

                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <strong>Step 3: Riwayat Tambak, Operasional, & Pencatatan</strong>
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                
                                <h8>1. Detail Inspeksi</h8>
                                <div class="row border rounded p-3 mb-4">
                                    <div class="col-md-4">
                                        <strong>Inspektur:</strong>
                                        <p class="mb-1"><?php echo e($registration->inspector->nama ?? 'N/A'); ?></p>
                                        <?php if(!empty($registration->draft_data['ttd_inspektur'])): ?>
                                            <img src="<?php echo e($registration->draft_data['ttd_inspektur']); ?>" class="img-thumbnail"
                                                style="max-height: 120px;" alt="TTD Inspektur">
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Tanggal & Waktu Kunjungan:</strong>
                                        <p class="mb-1">
                                            <?php echo e(!empty($registration->draft_data['tanggal']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal'])->format('d F Y') : 'N/A'); ?>

                                        </p>
                                        <p>Jam <?php echo e($registration->draft_data['jam_mulai'] ?? ''); ?> s/d
                                            <?php echo e($registration->draft_data['jam_selesai'] ?? ''); ?>

                                        </p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Dihadiri Oleh Pengelola:</strong>
                                        <p class="mb-1"><?php echo e($registration->draft_data['nama_petani'] ?? 'N/A'); ?>

                                        </p>
                                        <?php if(!empty($registration->draft_data['ttd_hadir'])): ?>
                                            <img src="<?php echo e($registration->draft_data['ttd_hadir']); ?>" class="img-thumbnail"
                                                style="max-height: 120px;" alt="TTD Yang Hadir">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                
                                <h8>2. Operasional</h8>
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Penanggung Jawab Utama</strong></td>
                                                <td>:
                                                    <?php echo e(ucfirst($registration->draft_data['pemilik_anemer_radio'] ?? 'N/A')); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Pengelola</strong></td>
                                                <td>: <?php echo e($registration->draft_data['nama_petani'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sejak</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sejak_petani'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kemampuan Baca Tulis</strong></td>
                                                <td>: <?php echo e(ucfirst($registration->draft_data['kemampuan_petani'] ?? '?')); ?>

                                                </td>
                                            </tr>
                                            <?php if(!empty($registration->draft_data['nama_anemer'])): ?>
                                                <tr>
                                                    <td><strong>Nama Anemer</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['nama_anemer'] ?? 'N/A'); ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td><strong>Pengambil Keputusan</strong></td>
                                                <td>:
                                                    <?php echo e(!empty($registration->draft_data['keputusan']) ? implode(', ', array_map('ucfirst', $registration->draft_data['keputusan'])) : 'N/A'); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Luas Lahan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas'] ?? 'N/A'); ?> Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tambak Dibuka Tahun</strong></td>
                                                <td>: <?php echo e($registration->draft_data['tahun_dibuka'] ?? 'N/A'); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Status Pengelolaan Lahan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['status_kepemilikan'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <?php if(($registration->draft_data['status_kepemilikan'] ?? '') === 'Sewa'): ?>
                                                <tr>
                                                    <td><strong>Disewa Dari</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['disewa_dari'] ?? 'N/A'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Masa Sewa</strong></td>
                                                    <td>:
                                                        <?php echo e(!empty($registration->draft_data['tanggal_mulai_sewa']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal_mulai_sewa'])->format('d M Y') : ''); ?>

                                                        -
                                                        <?php echo e(!empty($registration->draft_data['tanggal_selesai_sewa']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal_selesai_sewa'])->format('d M Y') : ''); ?>

                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td><strong>Status Tanah</strong></td>
                                                <td>: <?php echo e($registration->draft_data['status_tanah'] ?? 'N/A'); ?>

                                                    <?php if(($registration->draft_data['status_tanah'] ?? '') === 'Lainnya'): ?>
                                                        (<?php echo e($registration->draft_data['status_tanah_lainnya'] ?? ''); ?>)
                                                    <?php endif; ?>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="3">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <h8>Status Lahan</h8>
                                                            <p><?php echo e($registration->draft_data['status_tanah'] ?? 'N/A'); ?>

                                                                <?php if(($registration->draft_data['status_tanah'] ?? '') === 'Lainnya'): ?>
                                                                    (<?php echo e($registration->draft_data['status_tanah_lainnya'] ?? ''); ?>)
                                                                <?php endif; ?>
                                                            </p>
                                                            <label class="form-label">Cara Pembuktian:</label>
                                                            <p>
                                                                <?php echo e(!empty($registration->draft_data['pembuktian']) ? implode(', ', $registration->draft_data['pembuktian']) : 'N/A'); ?>

                                                                <?php if(!empty($registration->draft_data['pembuktian_lain'])): ?>
                                                                    <small class="text-muted d-block fst-italic">(Lainnya:
                                                                        <?php echo e($registration->draft_data['pembuktian_lain']); ?>)</small>
                                                                <?php endif; ?>
                                                            </p>
                                                            
                                                            
                                                            <h8 class="mt-4">Bukti Pendukung Tambahan (Step 3)</h8>
                                                            <?php
                                                                // Ambil lampiran tambahan dinamis dari Step 3
                                                                // Kunci ini harus sama dengan yang digunakan di JavaScript Step 3 untuk menyimpan (form_attachments_step3)
                                                                $attachments_step3 = $registration->draft_data['pembuktian_step3_attachments'] ?? [];
                                                            ?>

                                                            <?php if(!empty($attachments_step3)): ?>
                                                                <div class="row">
                                                                    <?php $__currentLoopData = $attachments_step3; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <?php
                                                                            $id = $attachment['id'] ?? 'lampiran_tak_dikenal';
                                                                            $name = Str::headline(str_replace(['lampiran_', '_'], ['', ' '], $id));
                                                                        ?>
                                                                        <div class="col-6 mb-3">
                                                                            <p class="mb-1 small">
                                                                                <strong><?php echo e($name); ?>:</strong>
                                                                            </p>
                                                                            <img src="<?php echo e($attachment['base64']); ?>" class="img-thumbnail"
                                                                                style="max-height: 120px; width: 100%; object-fit: cover;" 
                                                                                alt="Bukti Tambahan">
                                                                        </div>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <p class="text-muted small">(Tidak ada foto pendukung tambahan di Step 3)</p>
                                                            <?php endif; ?>
                                                            
                                                            
                                                        <div class="col-md-6">
                                                            
                                                            
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><strong>Sumber Benih (Hatchery PL)</strong></td>
                                                <td>: <?php echo e($registration->draft_data['hatchery_pl'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sumber Benih (Gelondongan)</strong></td>
                                                <td>: <?php echo e($registration->draft_data['gelondongan'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sumber Benih (Nener)</strong></td>
                                                <td>: <?php echo e($registration->draft_data['nener'] ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Metode Penjualan</strong></td>
                                                <td>: <?php echo e(ucfirst($registration->draft_data['penjualan'] ?? '?')); ?>

                                                    <?php if(!empty($registration->draft_data['penjualan_keterangan'])): ?>
                                                        <small
                                                            class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['penjualan_keterangan']); ?>"</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <h8 class="mt-3">3. Pencatatan</h8>
                                <table class="table table-sm table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <strong>a) Apakah pembelian barang (benih, kapur, pupuk) dicatat?</strong>
                                            </td>
                                            <td width="50%">
                                                <strong><?php echo e(ucfirst($registration->draft_data['pencatatan_pembelian'] ?? '?')); ?></strong>
                                                <?php if(!empty($registration->draft_data['pencatatan_pembelian_keterangan'])): ?>
                                                    <small class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['pencatatan_pembelian_keterangan']); ?>"</small>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>b) Apakah hasil panen/penjualan dicatat?</strong>
                                            </td>
                                            <td>
                                                <strong><?php echo e(ucfirst($registration->draft_data['pencatatan_penjualan'] ?? '?')); ?></strong>
                                                <?php if(!empty($registration->draft_data['pencatatan_penjualan_keterangan'])): ?>
                                                    <small class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['pencatatan_penjualan_keterangan']); ?>"</small>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                
                                <h8>Bukti Foto Pencatatan</h8>
                                <div class="row">
                                    <?php
                                        $bukti_pembelian = $registration->draft_data['pencatatan_pembelian_base64'] ?? null;
                                        $bukti_penjualan = $registration->draft_data['pencatatan_penjualan_base64'] ?? null;
                                    ?>

                                    <?php if($bukti_pembelian): ?>
                                        <div class="col-md-6 mb-3">
                                            <strong>Bukti Pembelian:</strong>
                                            <div class="mt-1 border p-2 text-center" style="min-height: 150px;">
                                                <?php if(str_contains($bukti_pembelian, 'data:image')): ?>
                                                    <img src="<?php echo e($bukti_pembelian); ?>" class="img-fluid" style="max-height: 120px;" alt="Bukti Pembelian">
                                                <?php else: ?>
                                                    <p class="text-info mt-3"><i class="bi bi-file-earmark-text fs-3"></i><br>Data File Non-Gambar</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if($bukti_penjualan): ?>
                                        <div class="col-md-6 mb-3">
                                            <strong>Bukti Penjualan:</strong>
                                            <div class="mt-1 border p-2 text-center" style="min-height: 150px;">
                                                <?php if(str_contains($bukti_penjualan, 'data:image')): ?>
                                                    <img src="<?php echo e($bukti_penjualan); ?>" class="img-fluid" style="max-height: 120px;" alt="Bukti Penjualan">
                                                <?php else: ?>
                                                    <p class="text-info mt-3"><i class="bi bi-file-earmark-text fs-3"></i><br>Data File Non-Gambar</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(!$bukti_pembelian && !$bukti_penjualan): ?>
                                        <div class="col-12">
                                            <p class="text-muted small">(Tidak ada bukti foto untuk bagian pencatatan.)</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                

                                <hr> 

                                <table class="table table-bordered align-middle">
                                    

                            </div>
                        </div>
                    </div>
                    

                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <strong>Step 4: Pertanyaan untuk Pendega</strong>
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                
                                <h8>1. Detail Inspeksi</h8>
                                <div class="row border rounded p-3 mb-4">
                                    <div class="col-md-4">
                                        <strong>Inspektur:</strong>
                                        <p class="mb-1"><?php echo e($registration->inspector->nama ?? 'N/A'); ?></p>
                                        <?php if(!empty($registration->draft_data['ttd_inspektur_step4'])): ?>
                                            <img src="<?php echo e($registration->draft_data['ttd_inspektur_step4']); ?>"
                                                class="img-thumbnail" style="max-height: 120px;" alt="TTD Inspektur Step 4">
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Tanggal & Waktu Kunjungan:</strong>
                                        <p class="mb-1">
                                            <?php echo e(!empty($registration->draft_data['tanggal_step4']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal_step4'])->format('d F Y') : 'N/A'); ?>

                                        </p>
                                        <p>Jam <?php echo e($registration->draft_data['jam_mulai_step4'] ?? ''); ?> s/d
                                            <?php echo e($registration->draft_data['jam_selesai_step4'] ?? ''); ?>

                                        </p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Dihadiri Oleh Pendega:</strong>
                                        <p class="mb-1"><?php echo e($registration->draft_data['nama_pendega'] ?? 'N/A'); ?>

                                        </p>
                                        <?php if(!empty($registration->draft_data['ttd_pendega_step4'])): ?>
                                            <img src="<?php echo e($registration->draft_data['ttd_pendega_step4']); ?>"
                                                class="img-thumbnail" style="max-height: 120px;" alt="TTD Pendega Step 4">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                
                                <h8>2. Operasional</h8>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Informasi Pekerja</h5>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Status Pekerja</strong></td>
                                                <td>:
                                                    <?php echo e(ucfirst($registration->draft_data['status_pekerja_step4'] ?? 'N/A')); ?>

                                                </td>
                                            </tr>
                                            <?php if(($registration->draft_data['status_pekerja_step4'] ?? '') === 'pendega'): ?>
                                                <tr>
                                                    <td><strong>Nama Pendega</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['nama_pendega'] ?? 'N/A'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Sejak</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['sejak_pendega'] ?? 'N/A'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kemampuan Baca Tulis</strong></td>
                                                    <td>:
                                                        <?php echo e(ucfirst($registration->draft_data['kemampuan_pendega'] ?? '?')); ?>

                                                    </td>
                                                </tr>
                                            <?php elseif(($registration->draft_data['status_pekerja_step4'] ?? '') === 'kwintalan'): ?>
                                                <tr>
                                                    <td><strong>Nama Kwintalan</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['nama_kwintalan'] ?? 'N/A'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Sejak</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['sejak_kwintalan'] ?? 'N/A'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kemampuan Baca Tulis</strong></td>
                                                    <td>:
                                                        <?php echo e(ucfirst($registration->draft_data['kemampuan_kwintalan'] ?? '?')); ?>

                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </table>

                                        <h8 class="mt-3">Data Lahan</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Total Luas</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas'] ?? 'N/A'); ?> Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Luas Efektif</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_efektif_ha'] ?? 'N/A'); ?> Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jumlah Kedokan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['jumlah_kedokan'] ?? 'N/A'); ?> kedokan,
                                                    <?php echo e($registration->draft_data['jumlah_jalon'] ?? 'N/A'); ?> jalon,
                                                    <?php echo e($registration->draft_data['jumlah_gutekan'] ?? 'N/A'); ?> gutekan
                                                </td>
                                            </tr>
                                            <?php if(!empty($registration->draft_data['lahan_lain_lain'])): ?>
                                                <tr>
                                                    <td><strong>Lain-lain</strong></td>
                                                    <td>: <?php echo e($registration->draft_data['lahan_lain_lain']); ?></td>
                                                </tr>
                                            <?php endif; ?>
                                        </table>

                                        <h8 class="mt-3">Sistem Budidaya</h8>
                                        <p>
                                            <?php echo e(($registration->draft_data['sistem_budidaya'] ?? '') === 'sekali' ? 'Sekali tebar sekali panen' : 'Lain-lain'); ?>

                                            <?php if(($registration->draft_data['sistem_budidaya'] ?? '') === 'lain'): ?>
                                                <small
                                                    class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['sistem_budidaya_lain_ket'] ?? ''); ?>"</small>
                                            <?php endif; ?>
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <h8>Pasca Panen</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Cara Panen</strong></td>
                                                <td>:
                                                    <?php echo e(!empty($registration->draft_data['cara_panen']) ? implode(', ', array_map('ucfirst', $registration->draft_data['cara_panen'])) : 'N/A'); ?>

                                                    <?php if(!empty($registration->draft_data['cara_panen_lain'])): ?>
                                                        <small class="text-muted d-block fst-italic">(Lainnya:
                                                            <?php echo e($registration->draft_data['cara_panen_lain']); ?>)</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Penanganan (Simpan Sementara)</strong></td>
                                                <td>
                                                    <?php echo e(isset($registration->draft_data['penanganan_disimpan_sementara']) ? 'Ya' : 'Tidak'); ?>

                                                    <?php if(isset($registration->draft_data['penanganan_disimpan_sementara'])): ?>
                                                        <small
                                                            class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['penanganan_disimpan_sementara_ket'] ?? ''); ?>"</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Penanganan (Langsung Gudang)</strong></td>
                                                <td>
                                                    <?php echo e(isset($registration->draft_data['penanganan_langsung_gudang']) ? 'Ya' : 'Tidak'); ?>

                                                    <?php if(isset($registration->draft_data['penanganan_langsung_gudang'])): ?>
                                                        <small
                                                            class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['penanganan_langsung_gudang_ket'] ?? ''); ?>"</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>
                                <h8 class="mt-3">Skema Bagi Hasil (dari
                                    <?php echo e(ucfirst($registration->draft_data['pendapatan'] ?? '?')); ?>)
                                </h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Peran</th>
                                                <th>Windu</th>
                                                <th>Bandeng</th>
                                                <th>Werus</th>
                                                <th>Lain-lain</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = ['pengelola', 'mandor', 'pendega', 'kwintalan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    // Cek apakah ada data untuk baris ini agar tidak menampilkan baris kosong
                                                    $hasData =
                                                        !empty($registration->draft_data[$role . '_windu']) ||
                                                        !empty($registration->draft_data[$role . '_bandeng']) ||
                                                        !empty($registration->draft_data[$role . '_werus']) ||
                                                        !empty($registration->draft_data[$role . '_lain']) ||
                                                        !empty($registration->draft_data[$role . '_ket']);
                                                ?>
                                                <?php if($hasData): ?>
                                                    <tr>
                                                        <td><strong><?php echo e(ucfirst($role)); ?></strong></td>
                                                        <td><?php echo e($registration->draft_data[$role . '_windu'] ?? '-'); ?></td>
                                                        <td><?php echo e($registration->draft_data[$role . '_bandeng'] ?? '-'); ?>

                                                        </td>
                                                        <td><?php echo e($registration->draft_data[$role . '_werus'] ?? '-'); ?></td>
                                                        <td><?php echo e($registration->draft_data[$role . '_lain'] ?? '-'); ?></td>
                                                        <td><?php echo e($registration->draft_data[$role . '_ket'] ?? '-'); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                <strong>Step 5: Data Teknis Budidaya</strong>
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                <?php
                                    // Definisikan variabel $tables untuk akses yang lebih mudah
                                    $tables = $registration->draft_data['tables'] ?? [];
                                ?>

                                
                                <h8 class="mt-2">● Tebar Benih: Windu</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tipe & Umur (hari)</th>
                                                <th>Jumlah Tebar</th>
                                                <th>Kedokan No.</th>
                                                <th>Beli Dari</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <?php $__empty_1 = true; $__currentLoopData = $tables['tebar_windu'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                
                                                <?php if(!empty($item['tanggal'])): ?>
                                                    <tr>
                                                        <td><?php echo e(\Carbon\Carbon::parse($item['tanggal'])->format('d M Y')); ?>

                                                        </td>
                                                        <td>
                                                            <?php if(!empty($item['tipe_benur'])): ?>
                                                                Benur (<?php echo e($item['umur_benur'] ?? '?'); ?> hari) <br>
                                                            <?php endif; ?>
                                                            <?php if(!empty($item['tipe_gl'])): ?>
                                                                Gelondongan (<?php echo e($item['umur_gl'] ?? '?'); ?> hari)
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo e($item['jumlah_tebar'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kedokan'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['beli_dari'] ?? '-'); ?></td>
                                                        <td><?php echo e(!empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-'); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data tebar
                                                        benih windu.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                
                                <h8 class="mt-4">● Tebar Benih: Bandeng</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tipe</th>
                                                <th>Jumlah Tebar</th>
                                                <th>Kedokan No.</th>
                                                <th>Beli Dari</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <?php $__empty_1 = true; $__currentLoopData = $tables['tebar_bandeng'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if(!empty($item['tanggal'])): ?>
                                                    <tr>
                                                        <td><?php echo e(\Carbon\Carbon::parse($item['tanggal'])->format('d M Y')); ?>

                                                        </td>
                                                        <td><?php echo e(ucfirst($item['tipe'] ?? '-')); ?></td>
                                                        <td><?php echo e($item['jumlah_tebar'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kedokan'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['beli_dari'] ?? '-'); ?></td>
                                                        <td><?php echo e(!empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-'); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data tebar
                                                        benih bandeng.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                
                                <h8 class="mt-4">● Pengeringan</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Lama (hari)</th>
                                                <th>Kedokan No.</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <?php $__empty_1 = true; $__currentLoopData = $tables['pengeringan'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if(!empty($item['tanggal_mulai'])): ?>
                                                    <tr>
                                                        <td><?php echo e(\Carbon\Carbon::parse($item['tanggal_mulai'])->format('d M Y')); ?>

                                                        </td>
                                                        <td><?php echo e(!empty($item['tanggal_selesai']) ? \Carbon\Carbon::parse($item['tanggal_selesai'])->format('d M Y') : '-'); ?>

                                                        </td>
                                                        <td><?php echo e($item['lama'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kedokan'] ?? '-'); ?></td>
                                                        <td><?php echo e(ucfirst($item['keterangan'] ?? '-')); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="5" class="text-muted text-center">Tidak ada data
                                                        pengeringan.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                
                                <h8 class="mt-4">● Pemakaian Bahan Penunjang</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jenis/Nama Produk</th>
                                                <th>Kedokan No.</th>
                                                <th>Kuantitas (kg)</th>
                                                <th>Beli Dari</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <?php $__empty_1 = true; $__currentLoopData = $tables['pemakaian_penunjang'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if(!empty($item['tanggal'])): ?>
                                                    <tr>
                                                        <td><?php echo e(\Carbon\Carbon::parse($item['tanggal'])->format('d M Y')); ?>

                                                        </td>
                                                        <td class="text-start"><?php echo e($item['nama_produk'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kedokan'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kuantitas'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['beli_dari'] ?? '-'); ?></td>
                                                        <td class="text-start"><?php echo e($item['keterangan'] ?? '-'); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data
                                                        pemakaian bahan penunjang.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                <strong>Step 6: Data Panen dan Pasca Panen</strong>
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                <?php
                                    // Definisikan variabel untuk akses yang lebih mudah
                                    $budidaya = $registration->draft_data['budidaya'] ?? [];
                                    $panen = $registration->draft_data['panen'] ?? [];
                                ?>

                                
                                <h8 class="mb-3">● Budidaya</h8>
                                <div class="row">
                                    <div class="col-md-4">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Penggunaan Air Tanah</strong></td>
                                                <td>:
                                                    <?php echo e(Str::headline(str_replace('_', ' ', $budidaya['air_tanah'] ?? '-'))); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pencatatan Penyakit</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['penyakit'] ?? '-')); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td><small
                                                        class="text-muted fst-italic">"<?php echo e($budidaya['catatan_penyakit'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Pompa</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['pompa'] ?? '-')); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kincir</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['kincir'] ?? '-')); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pengaman</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['pengaman'] ?? '-')); ?></td>
                                            </tr>
                                            <?php if(($budidaya['pengaman'] ?? '') === 'pakai'): ?>
                                                <tr>
                                                    <td><strong>Kondisi Pengaman</strong></td>
                                                    <td>: <?php echo e(ucfirst($budidaya['kondisi_pengaman'] ?? '-')); ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td><strong>Pakan</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['pakan'] ?? '-')); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Temuan Kematian</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['kematian'] ?? '-')); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td><small
                                                        class="text-muted fst-italic">"<?php echo e($budidaya['catatan_kematian'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pembuangan Lumpur</strong></td>
                                                <td>: <?php echo e(ucfirst($budidaya['lumpur'] ?? '-')); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td><small
                                                        class="text-muted fst-italic">"<?php echo e($budidaya['catatan_lumpur'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>

                                
                                <h8 class="mt-4 mb-3">● Panen</h8>

                                
                                <h8 class="mt-3">Panen: Windu</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal (mulai-selesai)</th>
                                                <th>Umur (hari)</th>
                                                <th>Total Panen (kg)</th>
                                                <th>Kedokan No.</th>
                                                <th>Pembeli</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $panen['panen_windu'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if(!empty($item['tanggal'])): ?>
                                                    <tr>
                                                        <td><?php echo e($item['tanggal'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['umur'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['total_panen'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kedokan'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['pembeli'] ?? '-'); ?></td>
                                                        <td class="text-start">
                                                            <?php echo e(!empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-'); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data panen
                                                        windu.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                
                                <h8 class="mt-4">Panen: Bandeng</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Umur (bulan)</th>
                                                <th>Total Panen (kg)</th>
                                                <th>Kedokan No.</th>
                                                <th>Pembeli</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $panen['panen_bandeng'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if(!empty($item['tanggal'])): ?>
                                                    <tr>
                                                        <td><?php echo e(\Carbon\Carbon::parse($item['tanggal'])->format('d M Y')); ?>

                                                        </td>
                                                        <td><?php echo e($item['umur'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['total_panen'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['kedokan'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['pembeli'] ?? '-'); ?></td>
                                                        <td class="text-start">
                                                            <?php echo e(!empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-'); ?>

                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data panen
                                                        bandeng.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                
                                <h8 class="mt-4">Panen: Lain-lain</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jenis</th>
                                                <th>Total Panen (kg)</th>
                                                <th>Pembeli</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $panen['panen_lain'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <?php if(!empty($item['tanggal'])): ?>
                                                    <tr>
                                                        <td><?php echo e(\Carbon\Carbon::parse($item['tanggal'])->format('d M Y')); ?>

                                                        </td>
                                                        <td class="text-start"><?php echo e($item['jenis'] ?? '-'); ?></td>
                                                        <td><?php echo e($item['total_panen'] ?? '-'); ?></td>
                                                        <td class="text-start"><?php echo e($item['pembeli'] ?? '-'); ?></td>
                                                        <td><?php echo e(ucfirst($item['keterangan'] ?? '-')); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="5" class="text-muted text-center">Tidak ada data panen
                                                        lainnya.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>

                    

                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSeven">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                <strong>Step 7: Pencatatan, Lingkungan & Kebersihan</strong>
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                
                                <h8 class="mb-3">● Pencatatan</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 20%;">Jenis Catatan</th>
                                                <th style="width: 20%;">Nama Pengisi</th>
                                                <th style="width: 20%;">Status</th>
                                                <th style="width: 40%;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Catatan Harian</strong></td>
                                                <td><?php echo e($registration->draft_data['catatan_harian_nama'] ?? '-'); ?></td>
                                                <td><?php echo e(!empty($registration->draft_data['catatan_harian_status']) ? implode(', ', $registration->draft_data['catatan_harian_status']) : '-'); ?>

                                                </td>
                                                <td><small
                                                        class="text-muted fst-italic">"<?php echo e($registration->draft_data['catatan_harian_keterangan'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kegiatan Harian</strong></td>
                                                <td><?php echo e($registration->draft_data['kegiatan_harian_nama'] ?? '-'); ?></td>
                                                <td><?php echo e(!empty($registration->draft_data['kegiatan_harian_status']) ? implode(', ', $registration->draft_data['kegiatan_harian_status']) : '-'); ?>

                                                </td>
                                                <td><small
                                                        class="text-muted fst-italic">"<?php echo e($registration->draft_data['kegiatan_harian_keterangan'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Data Panen</strong> <small>(Siklus Lalu)</small></td>
                                                <td><?php echo e($registration->draft_data['data_panen_nama'] ?? '-'); ?></td>
                                                <td><?php echo e(!empty($registration->draft_data['data_panen_status']) ? implode(', ', $registration->draft_data['data_panen_status']) : '-'); ?>

                                                </td>
                                                <td><small
                                                        class="text-muted fst-italic">"<?php echo e($registration->draft_data['data_panen_keterangan'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                
                                <h8 class="mt-4 mb-3">● Lingkungan & Kebersihan</h8>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h8>Potensi & Kondisi Polusi</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Potensi Kontaminasi Dari</strong></td>
                                                <td>:
                                                    <?php echo e(!empty($registration->draft_data['kontaminasi']) ? implode(', ', $registration->draft_data['kontaminasi']) : '-'); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Penjelasan Potensi Polusi</strong></td>
                                                <td>: <small
                                                        class="text-muted fst-italic">"<?php echo e($registration->draft_data['potensi_polusi'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kondisi Kontaminasi</strong></td>
                                                <td>: <small
                                                        class="text-muted fst-italic">"<?php echo e($registration->draft_data['kondisi_kontaminasi'] ?? '-'); ?>"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Lingkungan Sekitar</strong></td>
                                                <td>:
                                                    <?php echo e(!empty($registration->draft_data['lingkungan']) ? implode(', ', $registration->draft_data['lingkungan']) : '-'); ?>

                                                    <?php if(!empty($registration->draft_data['lingkungan_lain_keterangan'])): ?>
                                                        <small class="text-muted d-block">(Lainnya:
                                                            <?php echo e($registration->draft_data['lingkungan_lain_keterangan']); ?>)</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-3">Manajemen Sampah & Sanitasi</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Pembuangan Baterai</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sampah_baterai'] ?? '-'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pembuangan Plastik, Kaleng, dll.</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sampah_plastik'] ?? '-'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pembuangan Sampah Lainnya</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sampah_lain'] ?? '-'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Ketersediaan Toilet</strong></td>
                                                <td>: <?php echo e(ucfirst($registration->draft_data['toilet'] ?? '?')); ?></td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="col-md-6">
                                        <h8>Kondisi Tanaman & Sempadan</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Jenis Pohon di Galengan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['kondisi_tanaman'] ?? '-'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jumlah Pohon</strong></td>
                                                <td>: <?php echo e(ucfirst($registration->draft_data['jumlah_pohon'] ?? '?')); ?>

                                                    <?php if(!empty($registration->draft_data['jumlah_pohon_ket'])): ?>
                                                        <small
                                                            class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['jumlah_pohon_ket']); ?>"</small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kondisi Sempadan</strong></td>
                                                <td>: <?php echo e(ucfirst($registration->draft_data['sempadan'] ?? '?')); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sempadan Curah</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sempadan_curah'] ?? '-'); ?> m</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sempadan Sungai</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sempadan_sungai'] ?? '-'); ?> m</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sempadan Pantai</strong></td>
                                                <td>: <?php echo e($registration->draft_data['sempadan_pantai'] ?? '-'); ?> m</td>
                                            </tr>
                                        </table>

                                        <h5 class="mt-3">Pembukaan Lahan Baru</h5>
                                        <p>
                                            <strong>Apakah ada pembukaan lahan baru di sebelah lahan?</strong><br>
                                            <?php echo e(ucfirst($registration->draft_data['pembukaan'] ?? '?')); ?>

                                            <?php if(($registration->draft_data['pembukaan'] ?? '') === 'ya'): ?>
                                                <small
                                                    class="text-muted d-block fst-italic">"<?php echo e($registration->draft_data['pembukaan_lahan'] ?? ''); ?>"</small>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    
                     
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingEight">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                <strong>Step 8: Gambar Tambak & Memo Laporan</strong>
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    
                                    <div class="col-md-7">
                                        <h8>Hasil Gambar/Sketsa & Foto Tambak</h8>

                                        <?php
                                            // Ambil kedua field data secara terpisah dari draft
                                            $gambarSketsa = $registration->draft_data['gambar_tambak'] ?? null;
                                            $gambarUpload = $registration->draft_data['gambar_tambak_upload_base64'] ?? null;
                                            
                                            // Cek apakah ada gambar yang tersimpan
                                            $hasImage = !empty($gambarSketsa) || !empty($gambarUpload);
                                        ?>

                                        <?php if($hasImage): ?>

                                            
                                            <?php if(!empty($gambarSketsa)): ?>
                                                <h6 class="mt-3">1. Sketsa/Gambar Tangan</h6>
                                                <div class="border rounded p-2 mb-3 d-inline-block">
                                                    <img src="<?php echo e($gambarSketsa); ?>"
                                                        class="img-fluid rounded" alt="Sketsa Tambak" style="max-height: 400px; width: auto;">
                                                </div>
                                            <?php endif; ?>

                                            
                                            <?php if(!empty($gambarUpload)): ?>
                                                <h6 class="mt-3 <?php if(!empty($gambarSketsa)): ?> mt-4 <?php endif; ?>">2. Foto Upload Tambak</h6>
                                                <div class="border rounded p-2 mb-3 d-inline-block">
                                                    <img src="<?php echo e($gambarUpload); ?>"
                                                        class="img-fluid rounded" alt="Foto Tambak Upload" style="max-height: 400px; width: auto;">
                                                </div>
                                            <?php endif; ?>
                                            
                                        <?php else: ?> 
                                            
                                            <p class="text-muted mt-3">(Tidak ada gambar sketsa atau foto upload.)</p>
                                        <?php endif; ?>
                                    </div>

                                    
                                    <div class="col-md-5">
                                        <h8>Memo Laporan</h8>
                                        <div class="p-3 rounded"
                                            style="background-color: #f8f9fa; border: 1px solid #dee2e6; min-height: 200px;">
                                            <p class="text-muted fst-italic">
                                                "<?php echo nl2br(e($registration->draft_data['memo'] ?? 'Tidak ada memo laporan.')); ?>"
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingNine">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                <strong>Step 9: Data Final & Peta Tambak</strong>
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                <div class="row">
                                    
                                    <div class="col-md-5">
                                        <h8>Data Lokasi & Luas</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Koordinat Lokasi (GPS)</strong></td>
                                                <td>: <?php echo e($registration->draft_data['koordinat_lokasi'] ?? '-'); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Alamat Terdeteksi</strong></td>
                                                <td>:
                                                    <?php echo e($registration->draft_data['alamat_lokasi'] ?? '(Tidak ada koneksi saat pengambilan)'); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tanggal Update</strong></td>
                                                <td>:
                                                    <?php echo e(!empty($registration->draft_data['update_date']) ? \Carbon\Carbon::parse($registration->draft_data['update_date'])->format('d F Y') : '-'); ?>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Luas</strong></td>
                                                <td>: <?php echo e($registration->draft_data['total_luas'] ?? '-'); ?> m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Luas Efektif</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_efektif'] ?? '-'); ?> m²</td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-4">Luas per Petak</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Petak 1</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_petak_1'] ?? '-'); ?> m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Petak 2</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_petak_2'] ?? '-'); ?> m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Petak 3</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_petak_3'] ?? '-'); ?> m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tandon</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_tandon'] ?? '-'); ?> m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Petak Pembagi</strong></td>
                                                <td>: <?php echo e($registration->draft_data['luas_petak_pembagi'] ?? '-'); ?> m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jarak Sepadan</strong></td>
                                                <td>: <?php echo e($registration->draft_data['jarak_sepadan'] ?? '-'); ?> m</td>
                                            </tr>
                                        </table>
                                    </div>

                                    
                                    <div class="col-md-7">
                                        <h8>Gambar Peta Tambak</h8>
                                        
                                        <?php
                                            $uploadedImage = $registration->draft_data['peta_tambak_upload_base64'] ?? null;
                                            $drawnImage = $registration->draft_data['gambar_peta_tambak'] ?? null;
                                            $imageSource = $uploadedImage ?: $drawnImage;
                                        ?>
                                        <?php if(!empty($imageSource)): ?>
                                            <div class="border rounded p-2 d-inline-block">
                                                
                                                <img src="<?php echo e($imageSource); ?>"
                                                    class="img-fluid rounded" style="max-height: 500px;" alt="Gambar Peta Tambak">
                                            </div>
                                            
                                            
                                            <p class="text-muted mt-2">
                                                Sumber Gambar: <?php echo e(!empty($uploadedImage) ? 'Upload File' : 'Canvas Gambar'); ?>

                                            </p>

                                        <?php else: ?>
                                            <p class="text-muted">(Tidak ada gambar peta tambak)</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    

                    

                </div>
            </div>

            <div class="card-footer text-end bg-light">
                
                <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle me-2"></i> Tolak Pendaftaran
                </button>
                <a href="<?php echo e(route('approval.showApproveForm', $registration->id)); ?>" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle me-2"></i> Lanjutkan ke Form Persetujuan
                </a>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Pendaftaran: <?php echo e($registration->reg); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="<?php echo e(route('approval.reject', $registration->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <p>Anda akan menolak pendaftaran ini. Harap berikan alasan yang jelas di bawah ini.</p>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Alasan Penolakan <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" name="rejection_reason" id="rejection_reason" rows="4" required
                                minlength="10"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/approvals/detail.blade.php ENDPATH**/ ?>