<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link <?php echo e(Request::is('dashboard/inspektur') ? '' : 'collapsed'); ?>"
                href="<?php echo e(route('dashboard.inspektur')); ?>">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        

        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas'])): ?>
            <li class="nav-item">
                
                <a class="nav-link <?php echo e(Route::is('registration.*') ? '' : 'collapsed'); ?>"
                    href="<?php echo e(route('registration.index')); ?>">
                    <i class="bi bi-clipboard-plus"></i>
                    <span>Pendaftaran Tambak</span>
                </a>
            </li>
        <?php endif; ?>

        
        <?php if(auth()->user()->role->name == 'inspektur_admin'): ?>
            <li class="nav-item">
                
                
                <a class="nav-link <?php echo e(Request::is('setting*') ? '' : 'collapsed'); ?>" data-bs-target="#setting-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-gear-fill"></i>
                    <span>Setting</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="setting-nav" class="nav-content collapse <?php echo e(Request::is('setting*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        
                        <a href="<?php echo e(route('pengguna.index')); ?>" 
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('pengguna.*') ? 'active' : ''); ?>">
                            <i class="bi bi-people me-2"></i><span>Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="/jabatan"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('setting/jabatan') ? 'active' : ''); ?>">
                            <i class="bi bi-person-badge me-2"></i><span>Jabatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/setting_formulir"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('setting/formulir') ? 'active' : ''); ?>">
                            <i class="bi bi-ui-checks me-2"></i><span>Setting Formulir</span>
                        </a>
                    </li>
                    <li>
                        <a href="/setting_aplikasi"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('setting/aplikasi') ? 'active' : ''); ?>">
                            <i class="bi bi-sliders me-2"></i><span>Setting Aplikasi</span>
                        </a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>


            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('wilayah*') ? '' : 'collapsed'); ?>"
                    data-bs-target="#wilayah-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Wilayah</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="wilayah-nav" class="nav-content collapse <?php echo e(Request::is('wilayah*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">

                    <li>
                        <a href="<?php echo e(route('regencies.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('regencies.*') ? 'active' : ''); ?>">
                            <i class="bi bi-geo me-2"></i><span>Kabupaten</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('kecamatan.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('kecamatan.*') ? 'active' : ''); ?>">
                            <i class="bi bi-pin-map-fill"></i><span>Kecamatan</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('villages.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('villages.*') ? 'active' : ''); ?>">
                            <i class="bi bi-house-fill"></i><span>Desa</span>
                        </a>
                    </li>

                </ul>
            </li>


        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas'])): ?>
            <li class="nav-item">
                
                <a class="nav-link <?php echo e(Route::is('inspeksi.*') || Route::is('standar-budidaya.*') ? '' : 'collapsed'); ?>"
                    data-bs-target="#inspeksiRoutin-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-calendar-month me-2"></i>
                    <span>Inspeksi Routin</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="inspeksiRoutin-nav"
                    class="nav-content collapse <?php echo e(Route::is('inspeksi.*') || Route::is('kesepakatan.*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">

                    
                    <li>
                        <a href="<?php echo e(route('inspeksi.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('inspeksi.*') ? 'active' : ''); ?>">
                            <i class="bi bi-journal-check me-2"></i>
                            <span>Form Inspeksi Routin</span>
                        </a>
                    </li>

                    
                    <li>
                        <a href="<?php echo e(route('kesepakatan.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('kesepakatan.*') ? 'active' : ''); ?>">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <span>Kesepakatan Standar Budidaya</span>
                        </a>
                    </li>
                </ul>
            </li>

            
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is(['F8eco*', 'monitoringpanen*', 'verifikasipanen*']) ? '' : 'collapsed'); ?>"
                    data-bs-target="#monitoringPanen-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-receipt"></i>
                    <span>Monitoring Panen</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="monitoringPanen-nav"
                    class="nav-content collapse <?php echo e(Request::is(['F8eco*', 'monitoringpanen*', 'verifikasipanen*']) ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="<?php echo e(url('/F8eco')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('F8eco*') ? 'active' : ''); ?>">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <span>Surat Pernyataan Petani</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(url('/monitoringpanen')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('monitoringpanen*') ? 'active' : ''); ?>">
                            <i class="bi bi-clipboard-check me-2"></i>
                            <span>Input Hasil Panen Pertambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(url('/verifikasipanen')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('verifikasipanen*') ? 'active' : ''); ?>">
                            <i class="bi bi-basket3 me-2"></i>
                            <span>ICS Verifikasi Monitoring Panen</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved'])): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#penyimpanan-nav" data-bs-toggle="collapse"
                    href="#">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <span>Penyimpanan Kertas Kerja</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="penyimpanan-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/lembar-kerja" class="nav-link d-flex align-items-center">
                            <i class="bi bi-filetype-pdf me-2"></i><span>File PDF</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas', 'inspektur_approved'])): ?>
            <?php
                // Disederhanakan karena semua laporan sekarang di bawah prefix 'laporan'
                $laporanActive = Request::is('laporan*');
            ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e($laporanActive ? '' : 'collapsed'); ?>" data-bs-target="#laporan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Laporan</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="laporan-nav" class="nav-content collapse <?php echo e($laporanActive ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">

                    <li>
                        <a href="<?php echo e(route('laporan.masterlist.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/masterlist*') ? 'active' : ''); ?>">
                            <i class="bi bi-card-list me-2"></i><span>Master List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.farmer.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/farmer*') ? 'active' : ''); ?>">
                            <i class="bi bi-people me-2"></i><span>List Petani</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.pond.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/pond*') ? 'active' : ''); ?>">
                            <i class="bi bi-list-ul me-2"></i><span>List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.shrimp.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/shrimp-seed-spread*') ? 'active' : ''); ?>">
                            <i class="bi bi-bug me-2"></i><span>Tebar Benih Windu</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.milkfish.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/milkfish-seed-spread*') ? 'active' : ''); ?>">
                            <i class="bi bi-clipboard-check me-2"></i><span>Tebar Benih Bandeng</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.otherspecies.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/other-species-seed-spread*') ? 'active' : ''); ?>">
                            <i class="bi bi-box-seam me-2"></i><span>Species Lain</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.supportinginput.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('laporan/supporting-input*') ? 'active' : ''); ?>">
                            <i class="bi bi-box-seam me-2"></i><span>Bahan Penunjang</span>
                        </a>
                    </li>

                    
                    <li>
                        <a href="#" 
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('produktifitas*') ? 'active' : ''); ?>">
                            <i class="bi bi-graph-up-arrow me-2"></i><span>Produktifitas Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" 
                            class="nav-link d-flex align-items-center <?php echo e(Request::is('rekap-panen-tambak*') ? 'active' : ''); ?>">
                            <i class="bi bi-clipboard-data me-2"></i><span>Rekap Hasil Panen</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved'])): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(Route::is('approval.*') ? '' : 'collapsed'); ?>"
                    data-bs-target="#auditApproval-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-check2-square"></i>
                    <span>Audit Approval</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="auditApproval-nav" class="nav-content collapse <?php echo e(Route::is('approval.*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        
                        <a href="<?php echo e(route('approval.index')); ?>"
                            class="nav-link d-flex align-items-center <?php echo e(Route::is('approval.*') ? 'active' : ''); ?>">
                            <i class="bi bi-hourglass-split me-2"></i>
                            <span>List Approval</span> 
                        </a>
                    </li>
                    
                    <li>
                        <a href="#" class="nav-link d-flex align-items-center disabled"
                            style="color: #a5a5a5;">
                            <i class="bi bi-check-circle me-2"></i>
                            <span>Approve Final</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>
    </ul>
</aside>
<?php /**PATH D:\project\projectAtina\project-atina\resources\views/layout/inspektur/sidebar.blade.php ENDPATH**/ ?>