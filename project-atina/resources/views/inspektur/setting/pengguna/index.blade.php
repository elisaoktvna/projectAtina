@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Manajemen Pengguna</h3>
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary">Tambah Pengguna</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                {{-- PERBAIKAN: Menambahkan kolom Email --}}
                                <th>Email</th>
                                <th>Username</th>
                                {{-- PERBAIKAN: Menambahkan kolom Jabatan --}}
                                <th>Jabatan</th>
                                <th>Role</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td>{{ $user->nama }}</td>
                                    {{-- PERBAIKAN: Menampilkan data Email --}}
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->username }}</td>
                                    {{-- PERBAIKAN: Menampilkan data Jabatan --}}
                                    <td>{{ $user->jabatan ?? '-' }}</td>
                                    <td>
                                        {{--
                                            Catatan: Kode Anda menggunakan $user->role->name, ini sudah benar.
                                            Jika Anda ingin mengganti 'nama' kolom di database,
                                            Anda juga harus menggantinya di sini.
                                        --}}
                                        @switch($user->role->name ?? '')
                                            @case('inspektur_admin')
                                                Admin
                                            @break

                                            @case('inspektur_petugas')
                                                Petugas
                                            @break

                                            @case('inspektur_approved')
                                                Approver
                                            @break

                                            @default
                                                {{ $user->role->name ?? 'N/A' }}
                                        @endswitch
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('pengguna.edit', $user->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('pengguna.destroy', $user->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    {{-- PERBAIKAN: Colspan diubah dari 5 menjadi 7 --}}
                                    <td colspan="7" class="text-center">Tidak ada data pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
