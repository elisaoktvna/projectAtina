@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- Header & Tombol Aksi --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold"><i class="bi bi-database-fill text-primary me-2"></i> Master Data Panen</h3>
            <div class="d-flex align-items-center gap-2">

                {{-- Tombol Export --}}
                <a href="#" class="btn btn-success text-white">
                    <i class="bi bi-file-excel me-1"></i> Export Excel
                </a>

                {{-- Tombol Refresh --}}
                <a href="{{ route('harvest.master.index') }}" class="btn text-white" style="background:#3f51b5;">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
            </div>
        </div>

        {{-- CARD UTAMA --}}
        <div class="card shadow-sm border-0">

            {{-- HEADER BIRU --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-table"></i> Daftar Data Panen Selesai
            </div>

            <div class="card-body">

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
                                $baseUrl = route('harvest.master.index');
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
                        Menampilkan <strong>{{ $completedHarvests->firstItem() ?? 0 }}</strong> -
                        <strong>{{ $completedHarvests->lastItem() ?? 0 }}</strong>
                        dari <strong>{{ $completedHarvests->total() }}</strong> data
                    </small>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0"
                        style="font-size: 0.9rem; min-width: 1800px;">
                        <thead class="text-center text-white fw-bold" style="background:#3f51b5; vertical-align: middle;">
                            <tr>
                                <th rowspan="2" class="bg-secondary">No</th>
                                <th rowspan="2">Reg Anggota</th>
                                <th rowspan="2">Kode Tambak</th>
                                <th rowspan="2">Lokasi (Desa)</th>
                                <th rowspan="2">Nama Tambak</th>
                                <th rowspan="2">Nama Petani</th>
                                <th rowspan="2">Tanggal Panen</th>
                                <th rowspan="2">Spesies</th>
                                <th rowspan="2" style="background:#198754;">TOTAL (Kg)</th>
                                <th colspan="7" style="background:#2c3e50;">Rincian Size (Kg)</th>
                                <th rowspan="2">Dijual Ke</th>
                                <th rowspan="2">Status</th>
                                <th rowspan="2">Aksi</th>
                            </tr>
                            <tr>
                                {{-- Sub-header untuk Size --}}
                                <th style="background:#34495e;">LL</th>
                                <th style="background:#34495e;">L</th>
                                <th style="background:#34495e;">M</th>
                                <th style="background:#34495e;">S</th>
                                <th style="background:#34495e;">SS</th>
                                <th style="background:#34495e;">Curah</th>
                                <th style="background:#c0392b;">Reject</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($completedHarvests as $index => $harvest)
                                <tr>
                                    <td class="text-center">{{ $completedHarvests->firstItem() + $index }}</td>
                                    <td class="fw-bold">{{ $harvest->pond->registration->reg ?? '-' }}</td>
                                    <td class="fw-bold text-primary">{{ $harvest->pond->code }}</td>
                                    <td>{{ $harvest->pond->village->village_name ?? '-' }}</td>
                                    <td>{{ $harvest->pond->name_of_farm }}</td>
                                    <td>{{ $harvest->pond->farmer->name_of_farmer ?? '-' }}</td>
                                    <td class="text-center">
                                        {{ $harvest->harvest_date ? $harvest->harvest_date->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $harvest->species }}</td>

                                    {{-- TOTAL KG --}}
                                    <td class="text-end fw-bold bg-success text-white" style="font-size:1rem;">
                                        {{ number_format($harvest->total_kg, 2) }}
                                    </td>

                                    {{-- RINCIAN SIZE --}}
                                    <td class="text-end">
                                        {{ $harvest->size_ll > 0 ? number_format($harvest->size_ll, 2) : '-' }}</td>
                                    <td class="text-end">
                                        {{ $harvest->size_l > 0 ? number_format($harvest->size_l, 2) : '-' }}</td>
                                    <td class="text-end">
                                        {{ $harvest->size_m > 0 ? number_format($harvest->size_m, 2) : '-' }}</td>
                                    <td class="text-end">
                                        {{ $harvest->size_s > 0 ? number_format($harvest->size_s, 2) : '-' }}</td>
                                    <td class="text-end">
                                        {{ $harvest->size_ss > 0 ? number_format($harvest->size_ss, 2) : '-' }}</td>
                                    <td class="text-end">
                                        {{ $harvest->size_c > 0 ? number_format($harvest->size_c, 2) : '-' }}</td>
                                    <td class="text-end text-danger fw-bold" style="background:#fdeaea;">
                                        {{ $harvest->size_reject > 0 ? number_format($harvest->size_reject, 2) : '-' }}
                                    </td>

                                    <td>{{ $harvest->findings_of_non_conformity ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success">Selesai</span>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="text-center">
                                        <a href="{{ route('harvest.export_pdf', $harvest->id) }}"
                                            class="btn btn-sm btn-danger" target="_blank" title="Cetak PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="19" class="text-center py-5 text-muted fs-5">
                                        Belum ada data panen yang selesai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINK --}}
                <div class="mt-4 mb-2">
                    {{ $completedHarvests->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
