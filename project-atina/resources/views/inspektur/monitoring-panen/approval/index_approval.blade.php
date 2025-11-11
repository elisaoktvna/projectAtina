@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4 fw-bold"><i class="bi bi-check-circle-fill text-warning me-2"></i> Daftar Approval Panen</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <th>Kode Tambak</th>
                            <th>Nama Tambak</th>
                            <th>Petani</th>
                            <th>Lokasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendingHarvests as $harvest)
                            <tr>
                                <td>{{ $harvest->created_at->format('d M Y, H:i') }}</td>
                                <td class="fw-bold">{{ $harvest->pond->code }}</td>
                                <td>{{ $harvest->pond->name_of_farm }}</td>
                                <td>{{ $harvest->pond->farmer->name_of_farmer ?? '-' }}</td>
                                <td>{{ $harvest->pond->village->village_name ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('harvest.approval.show', $harvest->id) }}" class="btn btn-sm btn-warning text-dark fw-bold">
                                        <i class="bi bi-eye me-1"></i> Review & Approve
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Tidak ada pengajuan panen yang menunggu approval.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
