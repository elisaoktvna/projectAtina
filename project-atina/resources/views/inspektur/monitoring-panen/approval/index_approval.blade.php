@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">
        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="bi bi-check-circle-fill text-warning me-2"></i> Daftar Approval Panen</h3>
            <a href="{{ route('harvest.approval.index') }}" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        <div class="card shadow-sm border-0">

            {{-- HEADER BIRU BARU --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-check2-square me-2"></i> Pengajuan Panen Menunggu Approval
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- DROPDOWN PER PAGE & INFO PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center mb-3">

                    {{-- Dropdown Per Page --}}
                    <div class="d-flex align-items-center">
                        <label for="perPageSelect" class="me-2 text-muted">Tampilkan:</label>
                        <select id="perPageSelect" class="form-select form-select-sm"
                            onchange="window.location.href = this.value">
                            @php
                                $options = [10, 20, 50, 100];
                                $currentPerPage = request('per_page', 20);
                                // Sesuaikan nama route, asumsikan route untuk halaman ini adalah 'harvest.approval.index'
                                $baseUrl = route('harvest.approval.index');
                            @endphp

                            @foreach ($options as $option)
                                <option value="{{ $baseUrl }}?per_page={{ $option }}"
                                    {{ $currentPerPage == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Info Pagination --}}
                    <small class="text-muted">
                        Menampilkan <strong>{{ $pendingHarvests->firstItem() ?? 0 }}</strong> -
                        <strong>{{ $pendingHarvests->lastItem() ?? 0 }}</strong>
                        dari <strong>{{ $pendingHarvests->total() }}</strong> data
                    </small>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th style="width: 20%">Tanggal Pengajuan</th>
                                <th style="width: 15%">Kode Tambak</th>
                                <th style="width: 20%">Nama Tambak</th>
                                <th style="width: 15%">Petani</th>
                                <th style="width: 15%">Lokasi</th>
                                <th class="text-center" style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendingHarvests as $index => $harvest)
                                <tr>
                                    {{-- Penomoran Pagination --}}
                                    <td class="text-center">{{ $pendingHarvests->firstItem() + $index }}</td>

                                    <td>{{ $harvest->created_at->format('d M Y, H:i') }}</td>
                                    <td class="fw-bold">{{ $harvest->pond->code }}</td>
                                    <td>{{ $harvest->pond->name_of_farm }}</td>
                                    <td>{{ $harvest->pond->farmer->name_of_farmer ?? '-' }}</td>
                                    <td>{{ $harvest->pond->village->village_name ?? '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('harvest.approval.show', $harvest->id) }}"
                                            class="btn btn-sm btn-warning text-dark fw-bold">
                                            <i class="bi bi-eye me-1"></i> Review & Approve
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                        Tidak ada pengajuan panen yang menunggu approval.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINK --}}
                <div class="mt-4 mb-2 d-flex justify-content-center">
                    {{ $pendingHarvests->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
