<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ Request::is('dashboard/inspektur') ? '' : 'collapsed' }}"
                href="{{ route('dashboard.inspektur') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        {{-- Tampil hanya untuk ADMIN dan PETUGAS --}}

        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas']))
            <li class="nav-item">
                {{-- Mengarahkan ke halaman utama pendaftaran dan aktif selama proses pendaftaran --}}
                <a class="nav-link {{ Route::is('registration.*') ? '' : 'collapsed' }}"
                    href="{{ route('registration.index') }}">
                    <i class="bi bi-clipboard-plus"></i>
                    <span>Pendaftaran Tambak</span>
                </a>
            </li>
        @endif

        {{-- <li class="nav-item"> --}}
            {{-- Arahkan href ke route 'registration.start' yang baru --}}
            {{-- <a class="nav-link {{ Request::routeIs('registration.*') ? 'active' : '' }}"
                href="{{ route('registration.start') }}">
                <i class="bi bi-clipboard-plus"></i>
                <span>Pendaftaran Tambak</span>
            </a>
        </li> --}}

        {{-- Tampil hanya untuk ADMIN --}}
        @if (auth()->user()->role->name == 'inspektur_admin')
            <li class="nav-item">
                {{-- URL dan route untuk menu Setting tidak disediakan, jadi saya pertahankan yang lama --}}
                {{-- Disarankan untuk membuat named route juga untuk bagian ini --}}
                <a class="nav-link {{ Request::is('setting*') ? '' : 'collapsed' }}" data-bs-target="#setting-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-gear-fill"></i>
                    <span>Setting</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="setting-nav" class="nav-content collapse {{ Request::is('setting*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        {{-- Menggunakan helper route() untuk memanggil rute bernama 'pengguna.index' --}}
                        <a href="{{ route('pengguna.index') }}" {{-- Menggunakan Route::is() agar menu tetap aktif di halaman create/edit --}}
                            class="nav-link d-flex align-items-center {{ Route::is('pengguna.*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i><span>Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="/jabatan"
                            class="nav-link d-flex align-items-center {{ Request::is('setting/jabatan') ? 'active' : '' }}">
                            <i class="bi bi-person-badge me-2"></i><span>Jabatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/setting_formulir"
                            class="nav-link d-flex align-items-center {{ Request::is('setting/formulir') ? 'active' : '' }}">
                            <i class="bi bi-ui-checks me-2"></i><span>Setting Formulir</span>
                        </a>
                    </li>
                    <li>
                        <a href="/setting_aplikasi"
                            class="nav-link d-flex align-items-center {{ Request::is('setting/aplikasi') ? 'active' : '' }}">
                            <i class="bi bi-sliders me-2"></i><span>Setting Aplikasi</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endif


            <li class="nav-item">
                <a class="nav-link {{ Request::is('wilayah*') ? '' : 'collapsed' }}"
                    data-bs-target="#wilayah-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Wilayah</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="wilayah-nav" class="nav-content collapse {{ Request::is('wilayah*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    <li>
                        <a href="{{ route('regencies.index') }}"
                            class="nav-link d-flex align-items-center {{ Route::is('regencies.*') ? 'active' : '' }}">
                            <i class="bi bi-geo me-2"></i><span>Kabupaten</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('kecamatan.index') }}"
                            class="nav-link d-flex align-items-center {{ Route::is('kecamatan.*') ? 'active' : '' }}">
                            <i class="bi bi-pin-map-fill"></i><span>Kecamatan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('villages.index') }}"
                            class="nav-link d-flex align-items-center {{ Route::is('villages.*') ? 'active' : '' }}">
                            <i class="bi bi-house-fill"></i><span>Desa</span>
                        </a>
                    </li>

                </ul>
            </li>


        {{-- Tampil hanya untuk ADMIN dan PETUGAS --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas']))
            <li class="nav-item">
                {{-- Pengecekan standar-budidaya.* dipertahankan jika akan ada route untuk itu nanti --}}
                <a class="nav-link {{ Route::is('inspeksi.*') || Route::is('standar-budidaya.*') ? '' : 'collapsed' }}"
                    data-bs-target="#inspeksiRoutin-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-calendar-month me-2"></i>
                    <span>Inspeksi Routin</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="inspeksiRoutin-nav"
                    class="nav-content collapse {{ Route::is('inspeksi.*') || Route::is('kesepakatan.*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    {{-- Menu Inspeksi - Mengarah ke step 1 sebagai halaman awal --}}
                    <li>
                        <a href="{{ route('inspeksi.index') }}"
                            class="nav-link d-flex align-items-center {{ Route::is('inspeksi.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-check me-2"></i>
                            <span>Form Inspeksi Routin</span>
                        </a>
                    </li>

                    {{-- Menu Standar Budidaya --}}
                    <li>
                        <a href="{{ route('kesepakatan.index') }}"
                            class="nav-link d-flex align-items-center {{ Route::is('kesepakatan.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <span>Kesepakatan Standar Budidaya</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Route untuk menu Monitoring Panen tidak disediakan, jadi saya pertahankan yang lama --}}
            <li class="nav-item">
                <a class="nav-link {{ Request::is(['F8eco*', 'monitoringpanen*', 'verifikasipanen*']) ? '' : 'collapsed' }}"
                    data-bs-target="#monitoringPanen-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-receipt"></i>
                    <span>Monitoring Panen</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="monitoringPanen-nav"
                    class="nav-content collapse {{ Request::is(['F8eco*', 'monitoringpanen*', 'verifikasipanen*']) ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ url('/F8eco') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('F8eco*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <span>Surat Pernyataan Petani</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/monitoringpanen') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('monitoringpanen*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check me-2"></i>
                            <span>Input Hasil Panen Pertambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/verifikasipanen') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('verifikasipanen*') ? 'active' : '' }}">
                            <i class="bi bi-basket3 me-2"></i>
                            <span>ICS Verifikasi Monitoring Panen</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- Route untuk menu Penyimpanan tidak disediakan, jadi saya pertahankan yang lama --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved']))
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
        @endif

        {{-- Tampil untuk SEMUA ROLE (ADMIN, PETUGAS, APPROVED) --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_petugas', 'inspektur_approved']))
            @php
                // Disederhanakan karena semua laporan sekarang di bawah prefix 'laporan'
                $laporanActive = Request::is('laporan*');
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
                        <a href="{{ route('laporan.masterlist.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/masterlist*') ? 'active' : '' }}">
                            <i class="bi bi-card-list me-2"></i><span>Master List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.farmer.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/farmer*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i><span>List Petani</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.pond.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/pond*') ? 'active' : '' }}">
                            <i class="bi bi-list-ul me-2"></i><span>List Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.shrimp.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/shrimp-seed-spread*') ? 'active' : '' }}">
                            <i class="bi bi-bug me-2"></i><span>Tebar Benih Windu</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.milkfish.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/milkfish-seed-spread*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check me-2"></i><span>Tebar Benih Bandeng</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.otherspecies.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/other-species-seed-spread*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam me-2"></i><span>Species Lain</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan.supportinginput.index') }}"
                            class="nav-link d-flex align-items-center {{ Request::is('laporan/supporting-input*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam me-2"></i><span>Bahan Penunjang</span>
                        </a>
                    </li>

                    {{-- TODO: Route untuk Produktifitas dan Rekap Panen belum ada di file web.php yang baru --}}
                    <li>
                        <a href="#" {{-- Href dinonaktifkan sementara --}}
                            class="nav-link d-flex align-items-center {{ Request::is('produktifitas*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow me-2"></i><span>Produktifitas Tambak</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" {{-- Href dinonaktifkan sementara --}}
                            class="nav-link d-flex align-items-center {{ Request::is('rekap-panen-tambak*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-data me-2"></i><span>Rekap Hasil Panen</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- Tampil hanya untuk ADMIN dan APPROVED --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved']))
            <li class="nav-item">
                <a class="nav-link {{ Route::is('approval.*') ? '' : 'collapsed' }}"
                    data-bs-target="#auditApproval-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-check2-square"></i>
                    <span>Audit Approval</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="auditApproval-nav" class="nav-content collapse {{ Route::is('approval.*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        {{-- Mengarahkan ke halaman daftar approval --}}
                        <a href="{{ route('approval.index') }}"
                            class="nav-link d-flex align-items-center {{ Route::is('approval.*') ? 'active' : '' }}">
                            <i class="bi bi-hourglass-split me-2"></i>
                            <span>List Approval</span> {{-- Teks diubah agar lebih sesuai --}}
                        </a>
                    </li>
                    {{-- Item Approve Final dipertahankan jika akan digunakan di kemudian hari --}}
                    <li>
                        <a href="#" class="nav-link d-flex align-items-center disabled"
                            style="color: #a5a5a5;">
                            <i class="bi bi-check-circle me-2"></i>
                            <span>Approve Final</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
    </ul>
</aside>
