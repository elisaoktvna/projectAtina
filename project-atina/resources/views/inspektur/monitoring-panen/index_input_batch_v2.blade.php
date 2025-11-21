@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">
        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="bi bi-basket-fill text-primary me-2"></i> Input Hasil Panen - Versi Batch V2</h3>
            <a href="{{ route('harvest.input.index_v2') }}" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        <p class="text-muted">Daftar panen yang sudah disetujui (Approved) dan siap diinput hasil realisasi panennya
            menggunakan formulir **multi-input batch** baru.</p>

        <div class="card shadow-sm border-0">

            {{-- HEADER BIRU BARU --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-list-task me-2"></i> Daftar Panen Menunggu Input Hasil V2
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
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
                                // Sesuaikan nama route, asumsikan route untuk halaman ini adalah 'harvest.input.batch_v2.index'
                                $baseUrl = route('harvest.input.index_v2');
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
                        Menampilkan <strong>{{ $approvedHarvests->firstItem() ?? 0 }}</strong> -
                        <strong>{{ $approvedHarvests->lastItem() ?? 0 }}</strong>
                        dari <strong>{{ $approvedHarvests->total() }}</strong> data
                    </small>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th style="width: 15%">Tanggal Approve</th>
                                <th style="width: 15%">Kode Tambak</th>
                                <th style="width: 20%">Nama Tambak</th>
                                <th style="width: 15%">Petani</th>
                                <th style="width: 15%">Nomor Panen</th>
                                <th class="text-center" style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($approvedHarvests as $index => $harvest)
                                <tr>
                                    {{-- Penomoran Pagination --}}
                                    <td class="text-center">{{ $approvedHarvests->firstItem() + $index }}</td>

                                    <td>{{ $harvest->approved_at->format('d M Y') }}</td>
                                    <td class="fw-bold">{{ $harvest->pond->code }}</td>
                                    <td>{{ $harvest->pond->name_of_farm }}</td>
                                    <td>{{ $harvest->pond->farmer->name_of_farmer ?? '-' }}</td>
                                    <td><span
                                            class="badge bg-primary">{{ $harvest->statement_answers['nomor_panen'] ?? '-' }}</span>
                                    </td>
                                    <td class="text-center">
                                        {{-- Mengarahkan ke form input V2 yang baru --}}
                                        <a href="{{ route('harvest.input.edit_v2', $harvest->id) }}"
                                            class="btn btn-sm btn-primary fw-bold">
                                            <i class="bi bi-basket-fill me-1"></i> Input Batch V2
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-clipboard-check fs-1 d-block mb-3"></i>
                                        Tidak ada data panen yang menunggu input hasil V2.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINK --}}
                <div class="mt-4 mb-2 d-flex justify-content-center">
                    {{ $approvedHarvests->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
