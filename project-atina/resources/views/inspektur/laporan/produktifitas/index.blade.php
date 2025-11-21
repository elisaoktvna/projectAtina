@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #2c3e50;">
            <i class="bi bi-graph-up-arrow me-2"></i> Laporan Produktivitas Tambak
        </h3>
        {{-- Tombol Export (Bisa diaktifkan nanti jika fitur export sudah dibuat) --}}
        <button class="btn btn-success disabled">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            {{-- Form Pencarian --}}
            <form action="{{ route('laporan.produktifitas.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>

                        {{-- ID diganti agar tidak terkena live search script --}}
                        <input
                            type="text"
                            id="searchInput"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Cari berdasarkan kode/nama tambak...">

                        <button type="submit" class="btn btn-primary">Cari</button>

                        @if(request('search'))
                            <a href="{{ route('laporan.produktifitas.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                {{-- Tabel dengan style kaku agar mirip laporan resmi --}}
                <table class="table table-bordered table-hover align-middle mb-0 text-center" style="font-size: 12px; min-width: 1600px;">

                    {{-- HEADER TABEL KOMPLEKS --}}
                    <thead class="fw-bold text-white" style="background:#2c3e50; vertical-align: middle;">
                        <tr>
                            <th rowspan="2" style="background:#34495e;">Reg</th>
                            <th rowspan="2" style="background:#34495e;">Code</th>
                            <th rowspan="2" style="background:#34495e;">Subdistrict</th>
                            <th rowspan="2" style="background:#34495e;">Ponds Name</th>
                            <th rowspan="2" style="background:#34495e;">Farmer</th>
                            <th rowspan="2" style="background:#34495e;">Pond Area (Ha)</th>

                            <!-- HEADER KELOMPOK UDANG -->
                            <th colspan="4" style="background:#d35400; border-bottom: 1px solid #fff;">Shrimp (Udang)</th>
                            <!-- HEADER KELOMPOK BANDENG -->
                            <th colspan="4" style="background:#2980b9; border-bottom: 1px solid #fff;">Milk Fish (Bandeng)</th>
                        </tr>
                        <tr>
                            <!-- Sub-header Udang -->
                            <th style="background:#e67e22;">Release (Ekor)</th>
                            <th style="background:#e67e22;">Harvest (Kg)</th>
                            <th style="background:#e67e22;">SR (%)</th>
                            <th style="background:#e67e22;">Prod (kg/ha)</th>

                            <!-- Sub-header Bandeng -->
                            <th style="background:#3498db;">Release (Ekor)</th>
                            <th style="background:#3498db;">Harvest (Kg)</th>
                            <th style="background:#3498db;">SR (%)</th>
                            <th style="background:#3498db;">Prod (kg/ha)</th>
                        </tr>
                    </thead>

                    {{-- ISI TABEL --}}
                    <tbody>
                        @forelse ($ponds as $pond)
                            <tr>
                                {{-- === DATA MASTER TAMBAK === --}}
                                <td class="fw-bold">{{ $pond->registration->reg_code ?? '-' }}</td>
                                <td class="fw-bold text-primary">{{ $pond->code }}</td>
                                <td>{{ $pond->subdistrict->subdistrict_name ?? '-' }}</td>
                                <td class="text-start">{{ $pond->name_of_farm }}</td>
                                <td class="text-start">{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                                <td class="fw-bold" style="background-color: #f8f9fa;">{{ $pond->effective_area }}</td>

                                {{-- === DATA UDANG (SHRIMP) === --}}
                                {{-- 1. Release (dari data tebar benih terakhir) --}}
                                <td>
                                    {{ number_format($pond->latestShrimpSeedSpread->total_release ?? 0) }}
                                </td>
                                {{-- 2. Harvest Kg (dihitung di controller) --}}
                                <td>
                                    {{ $pond->shrimp_harvest_kg > 0 ? number_format($pond->shrimp_harvest_kg, 2) : '-' }}
                                </td>
                                {{-- 3. SR % (dihitung di controller) --}}
                                <td class="{{ $pond->shrimp_sr > 0 ? 'fw-bold' : 'text-muted' }}">
                                    {{ $pond->shrimp_sr > 0 ? number_format($pond->shrimp_sr, 1).'%' : '-' }}
                                </td>
                                {{-- 4. Productivity kg/ha (dihitung di controller) --}}
                                <td class="{{ $pond->shrimp_productivity > 0 ? 'fw-bold text-success' : 'text-muted' }}" style="background-color: #fdfefe;">
                                    {{ $pond->shrimp_productivity > 0 ? number_format($pond->shrimp_productivity, 0) : '-' }}
                                </td>

                                {{-- === DATA BANDENG (MILKFISH) === --}}
                                {{-- 1. Release --}}
                                <td>
                                    {{ number_format($pond->latestMilkfishSeedSpread->total_release ?? 0) }}
                                </td>
                                {{-- 2. Harvest Kg --}}
                                <td>
                                    {{ $pond->milkfish_harvest_kg > 0 ? number_format($pond->milkfish_harvest_kg, 2) : '-' }}
                                </td>
                                {{-- 3. SR % --}}
                                <td class="{{ $pond->milkfish_sr > 0 ? 'fw-bold' : 'text-muted' }}">
                                    {{ $pond->milkfish_sr > 0 ? number_format($pond->milkfish_sr, 1).'%' : '-' }}
                                </td>
                                {{-- 4. Productivity kg/ha --}}
                                <td class="{{ $pond->milkfish_productivity > 0 ? 'fw-bold text-primary' : 'text-muted' }}" style="background-color: #f8fbff;">
                                    {{ $pond->milkfish_productivity > 0 ? number_format($pond->milkfish_productivity, 0) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                    Belum ada data tambak aktif untuk dihitung produktivitasnya.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

             {{-- Pagination --}}
            <div class="mt-4 mb-2">
                {{ $ponds->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
<script>
    const input = document.getElementById("searchTable");
    const rows = document.querySelectorAll("#tabelSupporting tbody tr");

    input.addEventListener("keyup", function() {
        const value = this.value.toLowerCase();

        rows.forEach(row => {
            const kode = row.cells[2]?.textContent.toLowerCase() || "";
            const nama = row.cells[3]?.textContent.toLowerCase() || "";
            row.style.display = (kode.includes(value) || nama.includes(value)) ? "" : "none";
        });
    });
</script>
@endsection
