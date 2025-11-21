@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>All Supporting Input Data</h3> 
        <a href="{{ route('laporan.supportinginput.index') }}" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card Wrapper --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Daftar Data Bahan Penunjang
        </div>
        <div class="card-body">
            {{-- Form Pencarian --}}
            <form action="{{ route('laporan.supportinginput.index') }}" method="GET" class="row align-items-center mb-3 g-3">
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
                            <a href="{{ route('laporan.supportinginput.index') }}" class="btn btn-secondary">Reset</a>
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

                <div class="col-md-2 col-lg-2">
                    <a href="{{ route('laporan.supportinginput.exportExcel', request()->query()) }}"
                       class="btn btn-success btn-sm w-100">
                        <i class="bi bi-file-earmark-excel"></i> Export
                    </a>
                </div>

                {{-- Info Pagination --}}
                <div class="col-md-3 col-lg-4 text-md-end text-center">
                    <small class="text-muted">
                        Menampilkan <strong>{{ $data->firstItem() }}</strong> -
                        <strong>{{ $data->lastItem() }}</strong>
                        dari <strong>{{ $data->total() }}</strong> data
                    </small>
                </div>
            </form>


            {{-- Tabel --}}
            <div class="table-responsive">
                <table id="tabelSupporting" class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>No</th>
                            <th>Reg</th>
                            <th>Kode</th>
                            <th>Nama Tambak</th>
                            <th>Tanggal</th>
                            <th>Jenis / Nama Produk</th>
                            <th>Kedokan No</th>
                            <th>Kuantitas (kg)</th>
                            <th>Beli Dari</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $index => $item)
                        <tr>
                            <td>{{ $data->firstItem() + $index }}</td>
                            <td>{{ $item->pond->registration->reg ?? '-' }}</td>
                            <td>{{ $item->pond->code ?? '-' }}</td>
                            <td>{{ $item->pond->name_of_farm ?? '-' }}</td>
                            <td>{{ $item->date }}</td>
                            <td>{{ $item->name_of_input }}</td>
                            <td>{{ $item->number_of_pond }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->name_of_supplier }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">
                                Tidak ada data bahan penunjang
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 mb-2">
                {{ $data->links('pagination::bootstrap-5') }}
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
