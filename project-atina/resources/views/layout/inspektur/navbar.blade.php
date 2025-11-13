<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <a href="#" class="logo d-flex align-items-center">
      <img src="{{ asset('assets/img/atina.png') }}" alt="" style="height: 200px;">
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>

  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

      {{-- Pastikan hanya tampilkan jika user sudah login --}}
      @auth

        {{-- ================================================ --}}
        {{-- (BARU) NOTIFIKASI APPROVAL --}}
        {{-- ================================================ --}}
        {{-- Hanya tampilkan untuk Admin atau Approver --}}
        @if (in_array(auth()->user()->role->name, ['inspektur_admin', 'inspektur_approved']))
            <li class="nav-item dropdown">

                <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-bell"></i>
                    {{-- Tampilkan badge HANYA jika ada notifikasi --}}
                    @if ($totalPending > 0)
                        {{-- PERBAIKAN: Menggunakan 'bg-success' (hijau) sesuai permintaan --}}
                        <span class="badge bg-success badge-number">{{ $totalPending }}</span>
                    @endif
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
                    <li class="dropdown-header">
                        Anda memiliki {{ $totalPending }} tugas approval
                    </li>
                    <li><hr class="dropdown-divider"></li>

                    {{-- Link ke Approval Pendaftaran --}}
                    {{-- Asumsi route 'approval.index' (dari sidebar) --}}
                    <li class="notification-item">
                        <a href="{{ route('approval.index') }}" class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-plus text-primary"></i>
                            <div>
                                <h4>Approval Pendaftaran</h4>
                                <p>{{ $registrationCount }} laporan menunggu</p>
                            </div>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>

                    {{-- Link ke Approval Inspeksi --}}
                    <li class="notification-item">
                         <a href="{{ route('inspeksi.approval.index') }}" class="d-flex align-items-center">
                            <i class="bi bi-clipboard-check text-warning"></i>
                            <div>
                                <h4>Approval Inspeksi</h4>
                                <p>{{ $inspectionCount }} laporan menunggu</p>
                            </div>
                         </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>

                    {{-- Link ke Approval Panen (asumsi route 'harvest.approval.index') --}}
                    <li class="notification-item">
                        <a href="{{ route('harvest.approval.index') }}" class="d-flex align-items-center">
                            <i class="bi bi-basket text-success"></i>
                            <div>
                                <h4>Approval Panen</h4>
                                <p>{{ $harvestCount }} laporan menunggu</p>
                            </div>
                        </a>
                    </li>

                </ul>
            </li>
        @endif
        {{-- ================================================ --}}
        {{-- AKHIR DARI NOTIFIKASI APPROVAL --}}
        {{-- ================================================ --}}


        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : asset('asset/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ auth()->user()->nama }}</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ auth()->user()->nama }}</h6>
              <span>
                @if(auth()->user()->role->name == 'inspektur_admin')
                  Admin
                @elseif(auth()->user()->role->name == 'inspektur_petugas')
                  Petugas
                @elseif(auth()->user()->role->name == 'inspektur_approved')
                  Approver
                @else
                  {{ auth()->user()->role->name }}
                @endif
              </span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('profile.show') }}">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center"
                 href="https://wa.me/6281455057453?text=Halo%20Admin%2C%20saya%20butuh%20bantuan%20Aplikasi%20Inspeksi."
                 target="_blank">
                <i class="bi bi-whatsapp"></i>
                <span>Contact Support</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item d-flex align-items-center">
                  <i class="bi bi-box-arrow-right"></i>
                  <span>Sign Out</span>
                </button>
              </form>
            </li>
          </ul>
        </li>
      @endauth

    </ul>
  </nav>
</header>
