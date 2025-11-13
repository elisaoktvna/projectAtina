@extends('layout.inspektur.app') {{-- Sesuaikan dengan layout utama Anda --}}

@section('content')
<div class="pagetitle">
  <h1>Profile</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.inspektur') }}">Home</a></li>
      <li class="breadcrumb-item active">Profile</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section profile">
  <div class="row">

    {{-- ====================================================== --}}
    {{-- KOLOM KIRI (PERBAIKAN WARNA) --}}
    {{-- ====================================================== --}}
    <div class="col-xl-4">
      {{-- (PERBAIKAN) Card Diberi Style Biru BARU (#4148A2) --}}
      <div class="card" style="border-radius: 15px; background: linear-gradient(45deg, #4148A2, #3A4088); color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

          <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('asset/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid rgba(255,255,255,0.7);">
          <h2 class="mt-3 text-white">{{ $user->nama }}</h2>

          {{-- Layout baru untuk Role (kiri) and Jabatan (kanan) --}}
          <div class="w-100 px-3 mt-3">
              <div class="row">
                  <div class="col-6 text-center border-end border-white-50">
                      <span class="small" style="opacity: 0.8;">Role</span>
                      <h5 class="mb-0 text-white" style="font-size: 1.1rem;">
                          @if($user->role->name == 'inspektur_admin')
                            Admin
                          @elseif($user->role->name == 'inspektur_petugas')
                            Petugas
                          @elseif($user->role->name == 'inspektur_approved')
                            Approver
                          @else
                            {{ $user->role->name }}
                          @endif
                      </h5>
                  </div>
                  <div class="col-6 text-center">
                      <span class="small" style="opacity: 0.8;">Jabatan</span>
                      <h5 class="mb-0 text-white" style="font-size: 1.1rem;">{{ $user->jabatan ?? '-' }}</h5>
                  </div>
              </div>
          </div>

        </div>
      </div>
    </div>

    {{-- ====================================================== --}}
    {{-- KOLOM KANAN (PERBAIKAN STRUKTUR HEADER) --}}
    {{-- ====================================================== --}}
    <div class="col-xl-8">

        {{-- Tampilkan pesan sukses JIKA ADA --}}
        @if (session('status'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        {{-- Tampilkan error password lama JIKA ADA --}}
        @error('current_password')
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ $message }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @enderror

        {{-- Tampilan Detail (Default) --}}
        <div id="detail-view">
            <div class="card" id="detail-profile-card">
                {{-- (PERBAIKAN) Card Header Biru BARU --}}
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #4148A2; color: white; border-radius: 0.375rem 0.375rem 0 0;">
                    <h5 class="card-title mb-0 text-white" style="font-size: 1.1rem;">Detail Profil</h5>
                    {{-- (PERBAIKAN) Tombol diubah jadi btn-light (putih) --}}
                    <button type="button" id="btn-edit-profile" class="btn btn-light btn-sm" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .75rem; --bs-btn-font-size: .875rem;">
                       <i class="bi bi-pencil-square me-1"></i> Edit Profil
                    </button>
                </div>
                <div class="card-body pt-3">
                    {{-- Hapus <hr> dan <h5> lama, diganti header --}}
                    <div class="row">
                        <div class="col-lg-3 col-md-4 label fw-bold">Nama Lengkap</div>
                        <div class="col-lg-9 col-md-8">{{ $user->nama }}</div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 label fw-bold">Email</div>
                        <div class="col-lg-9 col-md-8">{{ $user->email }}</div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 label fw-bold">Username</div>
                        <div class="col-lg-9 col-md-8">{{ $user->username }}</div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 label fw-bold">Role</div>
                        <div class="col-lg-9 col-md-8">
                            @if($user->role->name == 'inspektur_admin') Admin
                            @elseif($user->role->name == 'inspektur_petugas') Petugas
                            @elseif($user->role->name == 'inspektur_approved') Approver
                            @else {{ $user->role->name }}
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 label fw-bold">Jabatan</div>
                        <div class="col-lg-9 col-md-8">{{ $user->jabatan ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="card" id="security-card">
                {{-- (PERBAIKAN) Card Header Biru BARU --}}
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #4148A2; color: white;">
                    <h5 class="card-title mb-0 text-white" style="font-size: 1.1rem;">Keamanan</h5>
                    <button type="button" id="btn-change-password" class="btn btn-light btn-sm" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .75rem; --bs-btn-font-size: .875rem;">
                       <i class="bi bi-key me-1"></i> Ubah Password
                    </button>
                </div>
                <div class="card-body pt-3">
                    <p class="text-muted small mb-0">Klik tombol di atas untuk mengubah password Anda. Anda disarankan mengubah password yang diberikan oleh Admin.</p>
                </div>
            </div>
        </div>

        {{-- Tampilan Form Edit Profil (Hidden) --}}
        <div id="edit-profile-view" style="display: none;">
            <div class="card">
                {{-- (PERBAIKAN) Card Header Biru BARU --}}
                <div class="card-header" style="background-color: #4148A2; color: white;">
                    <h5 class="card-title mb-0 text-white" style="font-size: 1.1rem;">Edit Profil</h5>
                </div>
                <div class="card-body pt-3">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                          <div class="col-12">
                            <label for="profileImage" class="form-label">Foto Profil</label>
                            <div class="d-flex align-items-center">
                                <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('asset/img/profile-img.jpg') }}" alt="Profile" style="max-height: 100px; width: 100px; object-fit: cover;" class="rounded me-3">
                                <div class="pt-2 w-100">
                                    <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" id="profile_picture">
                                    @error('profile_picture')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                                </div>
                            </div>
                          </div>
                          <div class="col-12">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input name="nama" type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" value="{{ old('nama', $user->nama) }}" required>
                            @error('nama')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                          <div class="col-12">
                            <label for="username" class="form-label">Username</label>
                            <input name="username" type="text" class="form-control @error('username') is-invalid @enderror" id="username" value="{{ old('username', $user->username) }}" required>
                             @error('username')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                          <div class="col-12">
                            <label for="email" class="form-label">Email (Login)</label>
                            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                              <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                          </div>
                        </div>
                        <div class="text-center mt-3">
                          <button type="button" class="btn btn-secondary btn-cancel-edit">Batal</button>
                          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Tampilan Form Ubah Password (Hidden) --}}
        <div id="change-password-view" style="display: none;">
            <div class="card">
                {{-- (PERBAIKAN) Card Header Biru BARU --}}
                <div class="card-header" style="background-color: #4148A2; color: white;">
                    <h5 class="card-title mb-0 text-white" style="font-size: 1.1rem;">Ubah Password</h5>
                </div>
                <div class="card-body pt-3">
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                          <div class="col-12">
                            <label for="current_password" class="form-label">Password Lama</label>
                            <div class="password-toggle">
                              <input name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" required>
                              <i class="bi bi-eye toggle-eye" data-target="current_password"></i>
                              @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                            </div>
                          </div>
                          <div class="col-12">
                            <label for="password" class="form-label">Password Baru</label>
                            <div class="password-toggle">
                              <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="password" required>
                              <i class="bi bi-eye toggle-eye" data-target="password"></i>
                              @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                            </div>
                          </div>
                          <div class="col-12">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <div class="password-toggle">
                              <input name="password_confirmation" type="password" class="form-control" id="password_confirmation" required>
                              <i class="bi bi-eye toggle-eye" data-target="password_confirmation"></i>
                            </div>
                          </div>
                        </div>
                        <div class="text-center mt-3">
                           <button type="button" class="btn btn-secondary btn-cancel-edit">Batal</button>
                          <button type="submit" class="btn btn-primary">Simpan Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
  </div>
</section>
@endsection

{{-- JAVASCRIPT untuk Ikon Mata DAN Logika Tampilan --}}
@push('scripts')
{{-- CSS untuk Ikon Mata --}}
<style>
    .password-toggle {
        position: relative;
    }
    .password-toggle .toggle-eye {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
        z-index: 100;
    }
    /* Aturan untuk label di mode detail */
    #detail-profile-card .row {
        padding-bottom: 0.75rem;
        padding-top: 0.75rem;
    }
    #detail-profile-card .label {
        color: #5a758e;
    }

    /* (PERBAIKAN) Aturan untuk card-header baru */
    .card-header .card-title {
        padding: 0; /* Hapus padding default */
        font-size: 1.1rem; /* Samakan ukuran font */
    }
</style>

{{-- Pastikan jQuery sudah di-load --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        // ===================================
        // LOGIKA TAMPILAN (VIEW)
        // ===================================
        const detailView = $('#detail-view');
        const editProfileView = $('#edit-profile-view');
        const changePasswordView = $('#change-password-view');

        // Tombol
        const btnEditProfile = $('#btn-edit-profile');
        const btnChangePassword = $('#btn-change-password');
        const btnCancel = $('.btn-cancel-edit');

        // Tampilkan Tampilan Detail
        function showDetailView() {
            editProfileView.slideUp(200);
            changePasswordView.slideUp(200);
            detailView.slideDown(300);
        }

        // Tampilkan Form Edit Profil
        btnEditProfile.on('click', function() {
            detailView.slideUp(200, function() {
                editProfileView.slideDown(300);
            });
        });

        // Tampilkan Form Ubah Password
        btnChangePassword.on('click', function() {
            detailView.slideUp(200, function() {
                changePasswordView.slideDown(300);
            });
        });

        // Tombol Batal
        btnCancel.on('click', function() {
            showDetailView();
        });

        // Cek error validasi saat halaman dimuat
        const hasProfileErrors = {{ $errors->has('nama') || $errors->has('username') || $errors->has('email') ? 'true' : 'false' }};
        const hasPasswordErrors = {{ $errors->has('current_password') || $errors->has('password') ? 'true' : 'false' }};

        if (hasPasswordErrors) {
            // Jika ada error password, langsung tampilkan form password
            detailView.hide();
            changePasswordView.show();
        } else if (hasProfileErrors) {
            // Jika ada error profil, langsung tampilkan form profil
            detailView.hide();
            editProfileView.show();
        }
        // Jika tidak ada error, biarkan tampilan detail (default)


        // ===================================
        // LOGIKA IKON MATA (TETAP SAMA)
        // ===================================
        $('.toggle-eye').on('click', function() {
            const targetId = $(this).data('target');
            const passwordInput = $('#' + targetId);
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);
            $(this).toggleClass('bi-eye bi-eye-slash');
        });
    });
</script>
@endpush
