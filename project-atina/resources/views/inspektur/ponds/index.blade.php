@extends('layout.inspektur.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3><i class="bi bi-view-list me-2"></i>Daftar Tambak Terverifikasi</h3>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>PDF Pendaftaran</th>
                            <th>PDF Kesepakatan budidaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ponds as $pond)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center"><strong>{{ $pond->code }}</strong></td>
                                <td>{{ $pond->name_of_farm }}</td>
                                <td class="text-center">
                                    {{-- INI ADALAH TOMBOL UNTUK MELIHAT PDF --}}
                                    <a href="{{ route('ponds.view-pdf', $pond->code) }}" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                    </a>
                                </td>
                                <td class="text-center">
                                    {{-- INI ADALAH TOMBOL UNTUK MELIHAT PDF --}}
                                    <a href="{{ route('ponds.view-pdf-budidaya', $pond->code) }}" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada tambak yang disetujui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
