  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link {{ Request::is('dashboard') ? '' : 'collapsed' }}" href="/dashboard-atina">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ Request::is('pendaftaran_tambak*') ? '' : 'collapsed' }}" data-bs-target="#pendaftaran-tambak" data-bs-toggle="collapse" href="#">
        <i class="bi bi-clipboard-plus"></i>
        <span>Pendaftaran Tambak</span>
        <i class="bi bi-chevron-down ms-auto"></i>
        </a>
          <ul id="pendaftaran-tambak" class="nav-content collapse {{ Request::is('pendaftaran_tambak*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
              <li>
                  <a href="/form1">
                      <i class="bi bi-circle"></i><span>Pernyataan Petani Ecoshrimp</span>
                  </a>
              </li>
              <li>
                  <a href="/form2">
                      <i class="bi bi-circle"></i><span>Formulir Pendaftaran Tambak</span>
                  </a>
              </li>
              <li>
              <li>
                  <a href="/form3">
                      <i class="bi bi-circle"></i><span>Daftar Pertanyaan Awal Untuk Pengelola</span>
                  </a>
              </li>
              <li>
                  <a href="/form4">
                      <i class="bi bi-circle"></i><span>Daftar Pertanyaan Awal Untuk Pendega</span>
                  </a>
              </li>
              <li>
                  <a href="/form5">
                      <i class="bi bi-circle"></i><span>Peta Tambak</span>
                  </a>
              </li>
          </ul>
      </li>

      <li class="nav-item">
          <a class="nav-link {{ Request::is('setting*') ? '' : 'collapsed' }}" data-bs-target="#setting-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-gear-fill"></i>
              <span>Setting</span>
              <i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="setting-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
              <li>
                  <a href="/pengguna" class="{{ Request::is('setting/pengguna') ? 'active' : '' }}">
                      <i class="bi bi-circle"></i><span>Pengguna</span>
                  </a>
              </li>
              <li>
                  <a href="/jabatan" class="{{ Request::is('setting/jabatan') ? 'active' : '' }}">
                      <i class="bi bi-circle"></i><span>Jabatan</span>
                  </a>
              </li>
              <li>
                  <a href="/setting_formulir" class="{{ Request::is('setting/formulir') ? 'active' : '' }}">
                      <i class="bi bi-circle"></i><span>Setting Formulir</span>
                  </a>
              </li>
              <li>
                  <a href="/setting_aplikasi" class="{{ Request::is('setting/aplikasi') ? 'active' : '' }}">
                      <i class="bi bi-circle"></i><span>Setting Aplikasi</span>
                  </a>
              </li>
          </ul>
      </li>

     <li class="nav-item">
          <a class="nav-link {{ Request::is('data_transaksi*') ? '' : 'collapsed' }}" data-bs-target="#dataTransaksi-nav"
            data-bs-toggle="collapse" href="#">
              <i class="bi bi-receipt"></i>
              <span>Data Transaksi</span>
              <i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="dataTransaksi-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
              <li>
                  <a href="/hasil_panen" class="{{ Request::is('hasil_panen') ? 'active' : '' }}">
                      <i class="bi bi-circle"></i><span>Hasil Panen</span>
                  </a>
              </li>
          </ul>
      </li>

       <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#penyimpanan-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-file-earmark-pdf-fill"></i><span>Penyimpanan Kertas Kerja</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="penyimpanan-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li>
            <a href="/">
              <i class="bi bi-filetype-pdf"></i><span>File PDF</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ Request::is('laporan*') ? '' : 'collapsed' }}" data-bs-target="#laporan-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-bar-chart-fill"></i>
          <span>Laporan</span>
          <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="laporan-nav" class="nav-content collapse {{ Request::is('laporan*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
          <li>
            <a href="/laporan/harian" class="{{ Request::is('laporan/harian') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Master List Tambak</span>
            </a>
          </li>
          <li>
            <a href="/laporan/bulanan" class="{{ Request::is('laporan/bulanan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Daftar Tambak Panen</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Rekap Hasil Pengiriman Udang</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>List Pembenihan</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>List Tambak Ecoshrimp</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>List Petani</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Data Benur dan Bahan Penunjang</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Data Produktivitas dan Budidaya</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Realisasi Penerimaan</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>List Kesepatan Standar</span>
            </a>
          </li>
          <li>
            <a href="/laporan/tahunan" class="{{ Request::is('laporan/tahunan') ? 'active' : '' }}">
              <i class="bi bi-circle"></i><span>Hasil Inspeksi Rutin</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-item">
      <a class="nav-link {{ Request::is('audit_approval') ? 'active' : '' }}" href="/audit_approval">
        <i class="bi bi-check2-square"></i>
        <span>Audit Approval</span>
      </a>
    </li>
      </ul>
  </aside>
