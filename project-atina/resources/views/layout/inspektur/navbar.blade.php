<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <a href="#" class="logo d-flex align-items-center">
      <img src="{{ asset('assets/img/atina.png') }}" alt="" style="height: 200px;">
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div><nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

      {{-- Pastikan hanya tampilkan jika user sudah login --}}
      @auth
      <li class="nav-item dropdown pe-3">
        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

          {{-- Ganti Profile Picture --}}
          {{-- Ini asumsi gambar disimpan di 'storage' dan sudah di-link. Sesuaikan jika perlu. --}}
          <img src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : asset('asset/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">

          {{-- Ganti Nama User --}}
          <span class="d-none d-md-block dropdown-toggle ps-2">{{ auth()->user()->nama }}</span>
        </a><ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">

            {{-- Ganti Nama User di Dropdown --}}
            <h6>{{ auth()->user()->nama }}</h6>

            {{-- Ganti Role User di Dropdown (sesuai request) --}}
            {{-- Ini asumsi Anda punya relasi 'role' di model User --}}
            <span>
              @if(auth()->user()->role->name == 'inspektur_admin')
                Admin
              @elseif(auth()->user()->role->name == 'inspektur_petugas')
                Petugas
              @elseif(auth()->user()->role->name == 'inspektur_approved')
                Approver
              @else
                {{-- Fallback jika ada role lain --}}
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
              <span>Contact Support</span> {{-- <-- Sudah diganti --}}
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
        </ul></li>@endauth

    </ul>
  </nav></header>
