@extends('layout.inspektur.app') {{-- Sesuaikan dengan layout utama Anda --}}

@section('content')
<div class="pagetitle">
  <h1>Profile</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#">Home</a></li>
      <li class="breadcrumb-item active">Profile</li>
    </ol>
  </nav>
</div><section class="section profile">
  <div class="row">

    {{-- Kolom Kiri: Info Singkat (Opsional tapi bagus) --}}
    <div class="col-xl-4">
      <div class="card">
        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

          <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('asset/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
          <h2>{{ $user->nama }}</h2>
          <h3>
            @if($user->role->name == 'inspektur_admin')
              Admin
            @elseif($user->role->name == 'inspektur_petugas')
              Petugas
            @elseif($user->role->name == 'inspektur_approved')
              Approver
            @else
              {{ $user->role->name }}
            @endif
          </h3>
          {{-- Anda bisa tambahkan info lain di sini --}}
        </div>
      </div>
    </div>

    {{-- Kolom Kanan: Form dengan Tabs --}}
    <div class="col-xl-8">
      <div class="card">
        <div class="card-body pt-3">

          {{-- Tampilkan pesan sukses JIKA ADA (dari update profile atau password) --}}
          @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('status') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <ul class="nav nav-tabs nav-tabs-bordered">
            <li class="nav-item">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profil</button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Ubah Password</button>
            </li>
          </ul>

          <div class="tab-content pt-2">

            {{-- 1. TAB FORM EDIT PROFIL --}}
            <div class="tab-pane fade show active profile-edit pt-3" id="profile-edit">

              {{-- PENTING: enctype="multipart/form-data" wajib untuk upload file --}}
              <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                  <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Foto Profil</label>
                  <div class="col-md-8 col-lg-9">
                    <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('asset/img/profile-img.jpg') }}" alt="Profile" style="max-height: 120px;">
                    <div class="pt-2">
                      <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" id="profile_picture">
                      @error('profile_picture')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                      <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                    </div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="nama" class="col-md-4 col-lg-3 col-form-label">Nama Lengkap</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="nama" type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" value="{{ old('nama', $user->nama) }}" required>
                    @error('nama')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="username" class="col-md-4 col-lg-3 col-form-label">Username</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="username" type="text" class="form-control @error('username') is-invalid @enderror" id="username" value="{{ old('username', $user->username) }}" required>
                     @error('username')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
                </div>
              </form></div>

            {{-- 2. TAB FORM UBAH PASSWORD --}}
            <div class="tab-pane fade pt-3" id="profile-change-password">

              <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                <div class="row mb-3">
                  <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Password Lama</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" required>
                    @error('current_password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="password" class="col-md-4 col-lg-3 col-form-label">Password Baru</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="password" required>
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="password_confirmation" class="col-md-4 col-lg-3 col-form-label">Konfirmasi Password Baru</label>
                  <div class="col-md-8 col-lg-9">
                    <input name="password_confirmation" type="password" class="form-control" id="password_confirmation" required>
                  </div>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Simpan Password</button>
                </div>
              </form></div>
          </div></div>
      </div>
    </div>
  </div>
</section>
@endsection
