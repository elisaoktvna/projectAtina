@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>All Ponds Data</h3>
        <a href="{{ route('laporan.pond.index') }}" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Tambak
        </div>
        <div class="card-body">

            {{-- Form Pencarian & Tombol Export --}}
            <div class="row align-items-center mb-3 g-3">
                {{-- Kolom Pencarian --}}
                <div class="col-md-6 col-lg-6">
                    <form action="{{ route('laporan.pond.index') }}" method="GET" class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari berdasarkan kode/nama tambak...">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        @if(request('search'))
                            <a href="{{ route('laporan.pond.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </form>
                </div>

                {{-- Tombol Export di kanan --}}
                <div class="col-md-6 col-lg-6 d-flex justify-content-end">
                    <a href="{{ route('laporan.pond.exportExcel', request()->query()) }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel"></i> Export Excel
                    </a>
                </div>
            </div>


            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center fw-semibold">
                        <tr>
                            <th>No</th>
                            <th>Reg</th>
                            <th>Kode</th>
                            <th>Nama Tambak</th>
                            <th>Nama Petani</th>
                            <th>Pendega</th>
                            <th>Anemer</th>
                            <th>Inspektur</th>
                            <th>Kabupaten</th>
                            <th>Kecamatan</th>
                            <th>Desa</th>
                            <th>Total Area</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ponds as $index => $pond)
                            <tr>
                                <td class="text-center">{{ $ponds->firstItem() + $index }}</td>
                                <td>{{ $pond->registration->reg ?? '-' }}</td>
                                <td>{{ $pond->code }}</td>
                                <td>{{ $pond->name_of_farm }}</td>
                                <td>{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                                <td>{{ $pond->farmer->name_of_caretaker ?? '-' }}</td>
                                <td>{{ $pond->farmer->assistant_of_farmer ?? '-' }}</td>
                                <td>{{ $pond->inspector->nama ?? '-' }}</td>
                                <td>{{ $pond->regency?->regency_name ?? '-' }}</td>
                                <td>{{ $pond->subdistrict->subdistrict_name ?? '-' }}</td>
                                <td>{{ $pond->village?->village_name ?? '-' }}</td>
                                <td>{{ $pond->total_area }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-3">Tidak ada data tambak</td>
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
    const rows = document.querySelectorAll("table tbody tr");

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
