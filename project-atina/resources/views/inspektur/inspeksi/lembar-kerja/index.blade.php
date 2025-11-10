@extends('layout.inspektur.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3><i class="bi bi-archive me-2"></i>Lembar Kerja Inspeksi</h3>
            <p class="card-text">Daftar tambak yang memiliki riwayat inspeksi.</p>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>Petambak</th>
                            <th>Jumlah Laporan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ponds as $pond)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center"><strong>{{ $pond->code }}</strong></td>
                                <td>{{ $pond->name_of_farm }}</td>
                                <td>{{ $pond->farmer->name_of_farmer ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $pond->inspections_count }} Laporan</span>
                                </td>
                                <td class="text-center">
                                    {{-- Tombol ini mengarah ke halaman RIWAYAT --}}
                                    <a href="{{ route('lembar-kerja.inspeksi.show', $pond->id) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-folder-symlink"></i> Lihat Riwayat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada tambak yang memiliki laporan inspeksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
