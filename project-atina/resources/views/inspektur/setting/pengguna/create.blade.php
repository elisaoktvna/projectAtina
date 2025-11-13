@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">
    <h3>Tambah Pengguna Baru</h3>

    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('pengguna.store') }}" method="POST" enctype="multipart/form-data" class="mt-3">
                @csrf
                {{-- Menggunakan Grid System (row g-3) untuk layout 2 kolom --}}
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- (BARU) Field Email --}}
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email (Untuk Login) <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="id_role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_role') is-invalid @enderror" id="id_role" name="id_role" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                {{-- LOGIKA FILTER NAMA ROLE --}}
                                @php
                                    $roleDisplayName = $role->name;
                                    if ($role->name === 'inspektur_admin') {
                                        $roleDisplayName = 'Admin';
                                    } elseif ($role->name === 'inspektur_petugas') {
                                        $roleDisplayName = 'Petugas';
                                    } elseif ($role->name === 'inspektur_approved') {
                                        $roleDisplayName = 'Approver';
                                    }
                                @endphp

                                {{-- PENTING: data-role-name tetap menggunakan nama ASLI dari database untuk logika JS --}}
                                <option value="{{ $role->id }}"
                                        data-role-name="{{ $role->name }}"
                                        {{ old('id_role') == $role->id ? 'selected' : '' }}>
                                    {{ $roleDisplayName }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- (BARU) Wrapper untuk Jabatan agar bisa di-show/hide --}}
                    <div class="col-12" id="jabatan-wrapper" style="display: none;"> {{-- Disembunyikan secara default --}}
                        <label for="jabatan" class="form-label">Jabatan <span id="jabatan-required" class="text-danger" style="display: none;">*</span></label>
                        <select class="form-select @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan">
                            {{-- Opsi di-generate oleh JavaScript --}}
                        </select>
                        <small class="form-text text-muted">Jabatan diatur otomatis berdasarkan Role. Khusus 'Approver' harus dipilih.</small>
                        @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- PERBAIKAN: Menambahkan Ikon Mata (Password) --}}
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="password-toggle">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                            <i class="bi bi-eye toggle-eye" data-target="password"></i>
                        </div>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- PERBAIKAN: Menambahkan Ikon Mata (Konfirmasi Password) --}}
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <div class="password-toggle">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            <i class="bi bi-eye toggle-eye" data-target="password_confirmation"></i>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="profile_picture" class="form-label">Foto Profil (Opsional)</label>
                        <input class="form-control @error('profile_picture') is-invalid @enderror" type="file" id="profile_picture" name="profile_picture">
                        @error('profile_picture') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 mt-4">
                        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- JAVASCRIPT untuk logika Role -> Jabatan DAN Ikon Mata --}}
@push('scripts')
{{-- (BARU) CSS untuk Ikon Mata dan Readonly Select --}}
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
    }

    /* (PERBAIKAN) Membuat select readonly terlihat disabled */
    select[readonly] {
        background-color: #e9ecef;
        pointer-events: none;
        touch-action: none;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        const roleSelect = $('#id_role');
        const jabatanWrapper = $('#jabatan-wrapper');
        const jabatanSelect = $('#jabatan');
        const jabatanRequired = $('#jabatan-required');

        // Nilai 'old' dari server (jika ada error validasi)
        const oldJabatan = "{{ old('jabatan') }}";

        function updateJabatanField() {
            // Ambil nama role ASLI dari atribut 'data-role-name'
            const selectedRoleName = roleSelect.find('option:selected').data('role-name');

            if (selectedRoleName === 'inspektur_approved') {
                // Tampilkan & Wajibkan Jabatan (Bisa diedit)
                jabatanWrapper.slideDown();
                jabatanRequired.show();
                jabatanSelect.prop('required', true);
                jabatanSelect.prop('disabled', false);
                jabatanSelect.prop('readonly', false); // Pastikan tidak readonly

                // Isi opsi untuk Approver
                jabatanSelect.html(`
                    <option value="">-- Pilih Jabatan --</option>
                    <option value="Supervisor" ${oldJabatan === 'Supervisor' ? 'selected' : ''}>Supervisor</option>
                    <option value="Manager" ${oldJabatan === 'Manager' ? 'selected' : ''}>Manager</option>
                `);

            } else if (selectedRoleName === 'inspektur_admin') {
                // Tampilkan, tapi kunci sebagai 'Admin'
                jabatanWrapper.slideDown();
                jabatanRequired.hide();
                jabatanSelect.prop('required', false);
                jabatanSelect.prop('disabled', false); // <-- TIDAK boleh disabled
                jabatanSelect.prop('readonly', true);  // <-- GUNAKAN readonly

                // Isi opsi dan pilih 'Admin'
                jabatanSelect.html(`
                    <option value="Admin" selected>Admin</option>
                `);

            } else if (selectedRoleName === 'inspektur_petugas') {
                // Tampilkan, tapi kunci sebagai 'Inspektur'
                jabatanWrapper.slideDown();
                jabatanRequired.hide();
                jabatanSelect.prop('required', false);
                jabatanSelect.prop('disabled', false); // <-- TIDAK boleh disabled
                jabatanSelect.prop('readonly', true);  // <-- GUNAKAN readonly

                // Isi opsi dan pilih 'Inspektur'
                jabatanSelect.html(`
                    <option value="Inspektur" selected>Inspektur</option>
                `);

            } else {
                // Sembunyikan untuk role lain (jika ada) atau jika "-- Pilih Role --"
                jabatanWrapper.slideUp();
                jabatanRequired.hide();
                jabatanSelect.prop('required', false);
                jabatanSelect.prop('disabled', false);
                jabatanSelect.prop('readonly', false);
                jabatanSelect.html('<option value="">-- Tidak Ada Jabatan --</option>');
            }
        }

        // 1. Panggil saat halaman pertama kali dimuat
        updateJabatanField();

        // 2. Panggil setiap kali dropdown Role berubah
        roleSelect.on('change', function() {
            updateJabatanField();
        });

        // ===========================================
        // (BARU) Logika untuk show/hide password
        // ===========================================
        $('.toggle-eye').on('click', function() {
            // Ambil target input dari atribut data-target
            const targetId = $(this).data('target');
            const passwordInput = $('#' + targetId);

            // Ubah tipe input
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);

            // Ubah ikon mata
            $(this).toggleClass('bi-eye bi-eye-slash');
        });
    });
</script>
@endpush

