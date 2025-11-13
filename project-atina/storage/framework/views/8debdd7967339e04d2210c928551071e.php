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
                    href="<?php echo e(route('registration.start')); ?>">
                    <i class="bi bi-clipboard-plus"></i>
                    <span>Pendaftaran Tambak</span>
                </a>
            </li>
        <?php endif; ?>

        
        
        
        <?php if(auth()->user()->role->name == 'inspektur_admin'): ?>
            <?php
                $settingActive = Route::is('pengguna.*') || Request::is('jabatan') || Request::is('setting_formulir') || Request::is('setting_aplikasi');
            ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e($settingActive ? '' : 'collapsed'); ?>" data-bs-target="#setting-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-gear-fill"></i>
                    <span>Setting</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="setting-nav" class="nav-content collapse <?php echo e($settingActive ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="<?php echo e(route('pengguna.index')); ?>" class="nav-link <?php echo e(Route::is('pengguna.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="/jabatan" class="nav-link <?php echo e(Request::is('jabatan') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Jabatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/setting_formulir" class="nav-link <?php echo e(Request::is('setting_formulir') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Setting Formulir</span>
                        </a>
                    </li>
                    <li>
                        <a href="/setting_aplikasi" class="nav-link <?php echo e(Request::is('setting_aplikasi') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Setting Aplikasi</span>
                        </a>
                    </li>
                </ul>
            </li>

            <?php
                $wilayahActive = Route::is('regencies.*') || Route::is('kecamatan.*') || Route::is('villages.*');
            ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e($wilayahActive ? '' : 'collapsed'); ?>" data-bs-target="#wilayah-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Wilayah</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="wilayah-nav" class="nav-content collapse <?php echo e($wilayahActive ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="<?php echo e(route('regencies.index')); ?>" class="nav-link <?php echo e(Route::is('regencies.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Kabupaten</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('kecamatan.index')); ?>" class="nav-link <?php echo e(Route::is('kecamatan.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Kecamatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('villages.index')); ?>" class="nav-link <?php echo e(Route::is('villages.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Desa</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        
        
        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas'])): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(Route::is('inspeksi.*') || Route::is('kesepakatan.*') ? '' : 'collapsed'); ?>"
                    data-bs-target="#inspeksiRoutin-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-calendar-month me-2"></i>
                    <span>Inspeksi Routin</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="inspeksiRoutin-nav"
                    class="nav-content collapse <?php echo e(Route::is('inspeksi.*') || Route::is('kesepakatan.*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="<?php echo e(route('inspeksi.index')); ?>" class="nav-link <?php echo e(Route::is('inspeksi.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Form Inspeksi Routin</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('kesepakatan.index')); ?>" class="nav-link <?php echo e(Route::is('kesepakatan.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Standar Budidaya</span>
                        </a>
                    </li>
                </ul>
            </li>

            
            
            
            <li class="nav-item">
                
                <a class="nav-link <?php echo e(Route::is('harvest.*') ? '' : 'collapsed'); ?>"
                    data-bs-target="#monitoringPanen-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-basket3-fill me-2"></i>
                    <span>Monitoring Panen</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="monitoringPanen-nav"
                    class="nav-content collapse <?php echo e(Route::is('harvest.*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">

                    
                    <li>
                        <a href="<?php echo e(route('harvest.ponds.index')); ?>"
                           class="nav-link <?php echo e(Route::is('harvest.ponds.*') || Route::is('harvest.statement.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Form Pernyataan Petani</span>
                        </a>
                    </li>

                    
                    <?php if(auth()->user()->role->name == 'inspektur_admin'): ?>
                        <li>
                            <a href="<?php echo e(route('harvest.approval.index')); ?>"
                               class="nav-link <?php echo e(Route::is('harvest.approval.*') ? 'active' : ''); ?>">
                                <i class="bi bi-circle"></i><span>Approval Panen</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    
                    <li>
                        <a href="<?php echo e(route('harvest.input.index')); ?>"
                           class="nav-link <?php echo e(Route::is('harvest.input.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Input Realisasi Panen</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        
        
        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved'])): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(Request::is('lembar-kerja*') ? '' : 'collapsed'); ?>" data-bs-target="#penyimpanan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <span>Penyimpanan Kertas Kerja</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="penyimpanan-nav" class="nav-content collapse <?php echo e(Request::is('lembar-kerja*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/lembar-kerja" class="nav-link <?php echo e(Request::is('lembar-kerja') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>File PDF</span>
                        </a>
                    </li>
                    <li>
                        <a href="/lembar-kerja-inspeksi" class="nav-link <?php echo e(Request::is('lembar-kerja-inspeksi') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>File PDF Inspeksi</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link <?php echo e(Route::is('approval.*') || Route::is('inspeksi.approval.*') ? '' : 'collapsed'); ?>"
                    data-bs-target="#auditApproval-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-check2-square"></i>
                    <span>Audit Approval</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="auditApproval-nav"
                    class="nav-content collapse <?php echo e(Route::is('approval.*') || Route::is('inspeksi.approval.*') ? 'show' : ''); ?>"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="<?php echo e(route('approval.index')); ?>" class="nav-link <?php echo e(Route::is('approval.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Approval Pendaftaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('inspeksi.approval.index')); ?>" class="nav-link <?php echo e(Route::is('inspeksi.approval.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Approval Inspeksi</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>

        
        
        
        <?php if(in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas', 'inspektur_approved'])): ?>
            <?php
                // Laporan aktif jika buka route laporan* ATAU route master data panen
                $laporanActive = Request::is('laporan*') || Route::is('harvest.master.*');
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
                        <a href="<?php echo e(route('laporan.masterlist.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/masterlist*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Master List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.farmer.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/farmer*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>List Petani</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.pond.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/pond*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.shrimp.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/shrimp-seed-spread*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Tebar Benih Windu</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.milkfish.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/milkfish-seed-spread*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Tebar Benih Bandeng</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.otherspecies.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/other-species-seed-spread*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Species Lain</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('laporan.supportinginput.index')); ?>" class="nav-link <?php echo e(Request::is('laporan/supporting-input*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Bahan Penunjang</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="<?php echo e(route('laporan.produktifitas.index')); ?>"
                           class="nav-link <?php echo e(Request::is('laporan/produktifitas*') ? 'active' : ''); ?>">
                            <i class="bi bi-graph-up-arrow me-2"></i><span>Produktifitas Tambak</span>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="nav-link <?php echo e(Request::is('rekap-panen-tambak*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle"></i><span>Rekap Hasil Panen</span>
                        </a>
                    </li>

                    
                    <li>
                        <a href="<?php echo e(route('harvest.master.index')); ?>" class="nav-link <?php echo e(Route::is('harvest.master.*') ? 'active' : ''); ?>">
                            <i class="bi bi-circle text-success"></i><span class="fw-bold">Master Data Panen</span>
                        </a>
                    </li>

                </ul>
            </li>
        <?php endif; ?>

    </ul>
</aside>
<?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/layout/inspektur/sidebar.blade.php ENDPATH**/ ?>