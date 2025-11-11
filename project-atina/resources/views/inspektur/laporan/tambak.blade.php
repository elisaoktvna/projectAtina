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
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card Wrapper --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Tambak
        </div>
        <div class="card-body">
                <form action="{{ route('laporan.pond.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="code"
                                value="{{ request('code') }}"
                                class="form-control" placeholder="Cari berdasarkan Code...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            @if(request('code'))
                                <a href="{{ route('laporan.pond.index') }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>

                    {{-- Dropdown Jumlah Data --}}
                    <div class="col-md-3 col-lg-3">
                        <div class="input-group">
                            <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                            <select name="per_page" class="form-select" onchange="this.form.submit()">
                                @foreach ([10, 25, 50, 100] as $size)
                                    <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                        {{ $size }}
                                    </option>
                                @endforeach
                            </select>
                            <label class="input-group-text bg-light">Data</label>
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-2"> {{-- Kolom baru --}}
                        <a href="{{ route('laporan.pond.exportExcel', request()->query()) }}" class="btn btn-success w-100">
                            <i class="bi bi-file-earmark-excel"></i> Export Excel
                        </a>
                    </div>

                    {{-- Info Pagination --}}
                    <div class="col-md-3 col-lg-4 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong>{{ $ponds->firstItem() }}</strong> - <strong>{{ $ponds->lastItem() }}</strong>
                            dari <strong>{{ $ponds->total() }}</strong> data
                        </small>
                    </div>
                </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="tabelTambak">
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
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ponds as $index => $pond)
                            <tr>
                                <td class="text-center">{{ $ponds->firstItem() + $index }}</td>
                                <td>{{ $pond->registration->reg ?? '-' }}</td>
                                <td class="kode-tambak">{{ $pond->code }}</td>
                                <td class="nama-tambak">{{ $pond->name_of_farm }}</td>
                                <td>{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                                <td>{{ $pond->farmer->name_of_caretaker ?? '-' }}</td>
                                <td>{{ $pond->farmer->assistant_of_farmer ?? '-' }}</td>
                                <td>{{ $pond->inspector->nama ?? '-' }}</td>
                                <td>{{ $pond->regency?->regency_name ?? '-' }}</td>
                                <td>{{ $pond->subdistrict->subdistrict_name ?? '-' }}</td>
                                <td>{{ $pond->village?->village_name ?? '-' }}</td>
                                <td>{{ $pond->total_area }}</td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-sm btn-primary me-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="#" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center text-muted py-3">
                                    Tidak ada data tambak
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-center">
                {{ $ponds->appends(request()->all())->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

{{-- Script Live Search --}}
<script>
    document.getElementById("searchTambak").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelTambak tbody tr");

        rows.forEach(function(row) {
            let kode = row.querySelector(".kode-tambak")?.textContent.toLowerCase() || "";
            let nama = row.querySelector(".nama-tambak")?.textContent.toLowerCase() || "";

            row.style.display = (kode.includes(input) || nama.includes(input)) ? "" : "none";
        });
    });
</script>
@endsection
