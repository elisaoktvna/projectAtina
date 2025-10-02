@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid mt-4"> {{-- Gunakan container-fluid untuk layout yang lebih lebar --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3 class="mb-0"><i class="bi bi-list-check me-2"></i> Daftar Pendaftaran Menunggu Persetujuan</h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No. REG</th>
                            <th scope="col">Nama Tambak</th>
                            <th scope="col">Inspektur</th>
                            <th scope="col">Tanggal Pengajuan</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $registration)
                            <tr>
                                <td><strong>{{ $registration->reg }}</strong></td>
                                {{-- KOREKSI: Ambil nama tambak dari kolom JSON 'draft_data' --}}
                                <td>{{ $registration->nama_tambak ?? 'N/A' }}</td>
                                {{-- Tampilkan nama inspektur dari relasi yang sudah di-load --}}
                                <td>{{ $registration->inspector->nama ?? 'N/A' }}</td>
                                <td>{{ $registration->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    {{-- Tampilkan status yang lebih ramah pengguna --}}
                                    <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                </td>
                                <td class="text-center">
                                    {{-- KOREKSI: Arahkan ke route 'approval.detail' --}}
                                    <a href="{{ route('approval.detail', $registration->id) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail & Proses
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <p class="mb-0">Tidak ada pendaftaran yang menunggu persetujuan saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilkan link pagination di luar div table-responsive --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
