<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        {{-- DASHBOARD --}}
        <li class="nav-item">
            <a class="nav-link {{ Request::is('dashboard/inspektur') ? '' : 'collapsed' }}"
                href="{{ route('dashboard.inspektur') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- ===================================================================== --}}
        {{-- MODUL PENDAFTARAN (Petugas & Admin) --}}
        {{-- ===================================================================== --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas']))
            <li class="nav-item">
                <a class="nav-link {{ Route::is('registration.*') ? '' : 'collapsed' }}"
                    href="{{ route('registration.start') }}">
                    <i class="bi bi-clipboard-plus"></i>
                    <span>Pendaftaran Tambak</span>
                </a>
            </li>
        @endif

        {{-- ===================================================================== --}}
        {{-- MODUL SETTING & WILAYAH (Hanya Admin) --}}
        {{-- ===================================================================== --}}
        @if (auth()->user()->role->name == 'inspektur_admin')
            @php
                $settingActive = Route::is('pengguna.*') || Request::is('jabatan') || Request::is('setting_formulir') || Request::is('setting_aplikasi');
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ $settingActive ? '' : 'collapsed' }}" data-bs-target="#setting-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-gear-fill"></i>
                    <span>Setting</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="setting-nav" class="nav-content collapse {{ $settingActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('pengguna.index') }}" class="nav-link {{ Route::is('pengguna.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Pengguna</span>
                        </a>
                    </li>
                    {{-- <li>
                        <a href="/jabatan" class="nav-link {{ Request::is('jabatan') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Jabatan</span>
                        </a>
                    </li> --}}
                    {{-- <li>
                        <a href="/setting_formulir" class="nav-link {{ Request::is('setting_formulir') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Setting Formulir</span>
                        </a>
                    </li> --}}
                    {{-- <li>
                        <a href="/setting_aplikasi" class="nav-link {{ Request::is('setting_aplikasi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Setting Aplikasi</span>
                        </a>
                    </li> --}}
                </ul>
            </li>

            @php
                $wilayahActive = Route::is('regencies.*') || Route::is('kecamatan.*') || Route::is('villages.*');
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ $wilayahActive ? '' : 'collapsed' }}" data-bs-target="#wilayah-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Wilayah</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="wilayah-nav" class="nav-content collapse {{ $wilayahActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('regencies.index') }}" class="nav-link {{ Route::is('regencies.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Kabupaten</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kecamatan.index') }}" class="nav-link {{ Route::is('kecamatan.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Kecamatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('villages.index') }}" class="nav-link {{ Route::is('villages.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Desa</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ===================================================================== --}}
        {{-- MODUL INSPEKSI ROUTIN (Petugas & Admin) --}}
        {{-- ===================================================================== --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas']))

            {{-- [PERBAIKAN]: Logika tumpang tindih route 'inspeksi.*' --}}
            @php
                $isInspeksiActive = (Route::is('inspeksi.*') && !Route::is('inspeksi.approval.*')) || Route::is('kesepakatan.*');
            @endphp

            <li class="nav-item">
                <a class="nav-link {{ $isInspeksiActive ? '' : 'collapsed' }}"
                    data-bs-target="#inspeksiRoutin-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-calendar-month me-2"></i>
                    <span>Inspeksi Routin</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="inspeksiRoutin-nav"
                    class="nav-content collapse {{ $isInspeksiActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        {{-- [PERBAIKAN]: Sub-menu juga harus spesifik --}}
                        <a href="{{ route('inspeksi.index') }}" class="nav-link {{ (Route::is('inspeksi.*') && !Route::is('inspeksi.approval.*')) ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Form Inspeksi Routin</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kesepakatan.index') }}" class="nav-link {{ Route::is('kesepakatan.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Standar Budidaya</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- ===================================================================== --}}
            {{-- [MODUL BARU] MONITORING PANEN --}}
            {{-- ===================================================================== --}}
            <li class="nav-item">
                {{-- [PERBAIKAN]: Dibuat tidak aktif jika route-nya harvest.approval.* --}}
                @php
                    $isHarvestActive = Route::is('harvest.*') && !Route::is('harvest.approval.*');
                @endphp
                <a class="nav-link {{ $isHarvestActive ? '' : 'collapsed' }}"
                    data-bs-target="#monitoringPanen-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-basket3-fill me-2"></i>
                    <span>Monitoring Panen</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="monitoringPanen-nav"
                    class="nav-content collapse {{ $isHarvestActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    {{-- 1. Form Pernyataan --}}
                    <li>
                        <a href="{{ route('harvest.ponds.index') }}"
                            class="nav-link {{ Route::is('harvest.ponds.*') || Route::is('harvest.statement.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Form Pernyataan Petani</span>
                        </a>
                    </li>

                    {{-- 2. Approval Panen (Sudah dipindah ke Audit Approval) --}}

                    {{-- 3. Input Hasil --}}
                    <li>
                        <a href="{{ route('harvest.input.index') }}"
                            class="nav-link {{ Route::is('harvest.input.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Input Realisasi Panen</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('harvest.input.index_v2') }}"
                            class="nav-link {{ Route::is('harvest.input.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Input Realisasi Panen V2</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ===================================================================== --}}
        {{-- MODUL APPROVAL & PENYIMPANAN (Admin & Approved User) --}}
        {{-- ===================================================================== --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved']))
            <li class="nav-item">
                <a class="nav-link {{ Request::is('lembar-kerja*') ? '' : 'collapsed' }}" data-bs-target="#penyimpanan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <span>Penyimpanan Kertas Kerja</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="penyimpanan-nav" class="nav-content collapse {{ Request::is('lembar-kerja*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/lembar-kerja" class="nav-link {{ Request::is('lembar-kerja') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>File PDF Pendaftaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="/lembar-kerja-inspeksi" class="nav-link {{ Request::is('lembar-kerja-inspeksi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>File PDF Inspeksi</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                {{-- [PERBAIKAN]: Ditambahkan 'harvest.approval.*' agar ikut aktif --}}
                @php
                    $isAuditActive = Route::is('approval.*') || Route::is('inspeksi.approval.*') || Route::is('harvest.approval.*');
                @endphp
                <a class="nav-link {{ $isAuditActive ? '' : 'collapsed' }}"
                    data-bs-target="#auditApproval-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-check2-square"></i>
                    <span>Audit Approval</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="auditApproval-nav"
                    class="nav-content collapse {{ $isAuditActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('approval.index') }}" class="nav-link {{ Route::is('approval.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Approval Pendaftaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('inspeksi.approval.index') }}" class="nav-link {{ Route::is('inspeksi.approval.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Approval Inspeksi</span>
                        </a>
                    </li>

                    {{-- [PERBAIKAN]: Menu Approval Panen dipindah ke sini --}}

                    <li>
                        <a href="{{ route('harvest.approval.index') }}"
                            class="nav-link {{ Route::is('harvest.approval.*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Approval Panen</span>
                        </a>
                    </li>

                </ul>
            </li>
        @endif

        {{-- ===================================================================== --}}
        {{-- MODUL LAPORAN (Semua Role Terkait) --}}
        {{-- ===================================================================== --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas', 'inspektur_approved']))
            @php
                $laporanActive = Request::is('laporan*') || Route::is('harvest.master.*');
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ $laporanActive ? '' : 'collapsed' }}" data-bs-target="#laporan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Laporan</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="laporan-nav" class="nav-content collapse {{ $laporanActive ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    <li>
                        <a href="{{ route('laporan.masterlist.index') }}" class="nav-link {{ Request::is('laporan/masterlist*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Master List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.farmer.index') }}" class="nav-link {{ Request::is('laporan/farmer*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>List Petani</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.pond.index') }}" class="nav-link {{ Request::is('laporan/pond*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.shrimp.index') }}" class="nav-link {{ Request::is('laporan/shrimp-seed-spread*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Tebar Benih Windu</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.milkfish.index') }}" class="nav-link {{ Request::is('laporan/milkfish-seed-spread*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Tebar Benih Bandeng</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.otherspecies.index') }}" class="nav-link {{ Request::is('laporan/other-species-seed-spread*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Species Lain</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.supportinginput.index') }}" class="nav-link {{ Request::is('laporan/supporting-input*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Bahan Penunjang</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.produktifitas.index') }}"
                            class="nav-link {{ Request::is('laporan/produktifitas*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow me-2"></i><span>Produktifitas Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link {{ Request::is('rekap-panen-tambak*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Rekap Hasil Panen</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('harvest.master.index') }}" class="nav-link {{ Route::is('harvest.master.*') ? 'active' : '' }}">
                            <i class="bi bi-circle text-success"></i><span class="fw-bold">Master Data Panen</span>
                        </a>
                    </li>

                </ul>
            </li>
        @endif

    </ul>
</aside>
