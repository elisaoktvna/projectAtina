@extends('layout.inspektur.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Riwayat Inspeksi</h3>
            <p class="text-muted mb-0">Tambak: <strong>{{ $pond->name_of_farm }} ({{ $pond->code }})</strong></p>
        </div>
        <a href="{{ route('lembar-kerja.inspeksi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tambak
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Inspeksi</th>
                            <th>Tanggal Laporan</th>
                            <th>Diinspeksi Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inspections as $inspection)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center"><strong>{{ $inspection->kode_inspeksi }}</strong></td>
                                <td class="text-center">{{ $inspection->created_at->translatedFormat('d F Y') }}</td>

                                {{-- PERBAIKAN: Menggunakan relasi 'inspector' --}}
                                <td>{{ $inspection->inspector->nama ?? 'N/A' }}</td>

                                <td class="text-center">
                                    {{-- Tombol ini mengarah ke PDF-nya --}}
                                    <a href="{{ route('lembar-kerja.inspeksi.pdf', $inspection->id) }}" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada laporan inspeksi yang disetujui untuk tambak ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
