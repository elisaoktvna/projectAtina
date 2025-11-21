@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Tambak Siap Panen</h3>
        <a href="{{ route('harvest.ponds.index') }}" class="btn text-white" style="background:#3f51b5;">
             <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold" style="background:#3f51b5;">
            <i class="bi bi-water me-2"></i> Pilih Tambak untuk Memulai Proses Panen
        </div>
        <div class="card-body">

            {{-- Notifikasi Sukses/Error --}}
            @if(session('success'))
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
                    <select id="perPageSelect" class="form-select form-select-sm" onchange="window.location.href = this.value">
                        @php
                            $options = [10, 25, 50, 100];
                            $currentPerPage = request('per_page', 20);
                            // Sesuaikan nama route, asumsikan route untuk halaman ini adalah 'harvest.ponds.index'
                            $baseUrl = route('harvest.ponds.index');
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
                    Menampilkan <strong>{{ $ponds->firstItem() ?? 0 }}</strong> -
                    <strong>{{ $ponds->lastItem() ?? 0 }}</strong>
                    dari <strong>{{ $ponds->total() }}</strong> data
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 10%">Kode</th>
                            <th style="width: 20%">Nama Tambak</th>
                            <th style="width: 20%">Nama Petani</th>
                            <th style="width: 15%">Lokasi (Desa)</th>
                            <th style="width: 15%">Status Inspeksi Terakhir</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ponds as $index => $pond)
                            <tr>
                                {{-- Penomoran Pagination --}}
                                <td class="text-center">{{ $ponds->firstItem() + $index }}</td>

                                <td class="fw-bold">{{ $pond->code }}</td>
                                <td>{{ $pond->name_of_farm }}</td>
                                <td>{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                                <td>{{ $pond->village->village_name ?? '-' }}</td>

                                {{-- KOLOM STATUS INSPEKSI (LOGIKA KUNCI) --}}
                                <td class="text-center">
                                    @if ($pond->latestInspection)
                                        @if ($pond->latestInspection->manager_approved_at)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle-fill me-1"></i> Siap Panen
                                            </span>
                                            <br><small class="text-muted" style="font-size: 0.75rem;">
                                                Disetujui: {{ $pond->latestInspection->manager_approved_at->format('d/m/Y') }}
                                            </small>
                                        @elseif ($pond->latestInspection->supervisor_approved_at)
                                            <span class="badge bg-info text-dark">
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Manajer
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-hourglass-split me-1"></i> Proses Inspeksi
                                            </span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-x-circle me-1"></i> Belum Diinspeksi
                                        </span>
                                    @endif
                                </td>

                                {{-- KOLOM TOMBOL AKSI --}}
                                <td class="text-center">
                                    @if ($pond->latestInspection && $pond->latestInspection->manager_approved_at)
                                        {{-- Tombol AKTIF: Menuju Form Langkah 9 --}}
                                        <a href="{{ route('harvest.statement.create', $pond->id) }}" class="btn btn-primary btn-sm w-100">
                                            <i class="bi bi-file-earmark-text me-1"></i> Buat Pernyataan
                                        </a>
                                    @else
                                        {{-- Tombol NONAKTIF --}}
                                        <button class="btn btn-secondary btn-sm w-100" disabled title="Selesaikan inspeksi terlebih dahulu">
                                            <i class="bi bi-lock-fill me-1"></i> Terkunci
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data tambak yang aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION LINK --}}
            <div class="mt-4 mb-2 d-flex justify-content-center">
                {{ $ponds->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection
