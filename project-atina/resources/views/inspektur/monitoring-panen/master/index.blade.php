@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-database-fill text-primary me-2"></i> Master Data Panen (Langkah 13)</h3>
        {{-- Tombol Export (Bisa ditambahkan nanti) --}}
        {{-- <div>
            <a href="#" class="btn btn-success"><i class="bi bi-file-excel me-1"></i> Export Excel</a>
        </div> --}}
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0" style="font-size: 0.9rem; min-width: 1800px;">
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
                        @forelse ($completedHarvests as $harvest)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $harvest->pond->registration->reg_code ?? '-' }}</td>
                                <td class="fw-bold text-primary">{{ $harvest->pond->code }}</td>
                                <td>{{ $harvest->pond->village->village_name ?? '-' }}</td>
                                <td>{{ $harvest->pond->name_of_farm }}</td>
                                <td>{{ $harvest->pond->farmer->name_of_farmer ?? '-' }}</td>
                                <td class="text-center">{{ $harvest->harvest_date ? $harvest->harvest_date->format('d/m/Y') : '-' }}</td>
                                <td>{{ $harvest->species }}</td>

                                {{-- TOTAL KG --}}
                                <td class="text-end fw-bold bg-success text-white" style="font-size:1rem;">
                                    {{ number_format($harvest->total_kg, 2) }}
                                </td>

                                {{-- RINCIAN SIZE --}}
                                <td class="text-end">{{ $harvest->size_ll > 0 ? number_format($harvest->size_ll, 2) : '-' }}</td>
                                <td class="text-end">{{ $harvest->size_l > 0 ? number_format($harvest->size_l, 2) : '-' }}</td>
                                <td class="text-end">{{ $harvest->size_m > 0 ? number_format($harvest->size_m, 2) : '-' }}</td>
                                <td class="text-end">{{ $harvest->size_s > 0 ? number_format($harvest->size_s, 2) : '-' }}</td>
                                <td class="text-end">{{ $harvest->size_ss > 0 ? number_format($harvest->size_ss, 2) : '-' }}</td>
                                <td class="text-end">{{ $harvest->size_c > 0 ? number_format($harvest->size_c, 2) : '-' }}</td>
                                <td class="text-end text-danger fw-bold" style="background:#fdeaea;">
                                    {{ $harvest->size_reject > 0 ? number_format($harvest->size_reject, 2) : '-' }}
                                </td>

                                <td>{{ $harvest->sell_to_other ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success">Selesai</span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('harvest.export_pdf', $harvest->id) }}" class="btn btn-sm btn-danger" target="_blank" title="Cetak PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="18" class="text-center py-5 text-muted fs-5">
                                    Belum ada data panen yang selesai.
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
