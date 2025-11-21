@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Farmers Data</h3>
            <a href="{{ route('laporan.farmer.index') }}" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
            </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Card --}}
        <div class="card shadow-sm border-0">
            <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
                <i class="bi bi-database"></i> Daftar Data Petani
                </div>
            <div class="card-body">

                {{-- Form Pencarian, Export, & Info Pagination (SUDAH DIPERBAIKI) --}}
                <form action="{{ route('laporan.farmer.index') }}" method="GET"
                    class="row align-items-center mb-3 g-3">

                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i
                                    class="bi bi-search"></i></span>
                            <input type="text" name="search" id="searchTable"
                                value="{{ request('search') }}" class="form-control"
                                placeholder="Cari berdasarkan nama petani...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            @if (request('search'))
                                <a href="{{ route('laporan.farmer.index') }}" class="btn btn-secondary">Reset</a>
                            @endif
                            </div>
                        </div> {{-- Penutup untuk kolom Pencarian --}}

                    {{-- Kolom Export --}}
                    <div class="col-md-3 col-lg-2">
                        <a href="{{ route('laporan.farmer.exportExcel', request()->query()) }}"
                            class="btn btn-success w-100"> {{-- Dihilangkan .btn-sm agar sejajar --}}
                            <i class="bi bi-file-earmark-excel"></i> Export
                            </a>
                        </div>

                    {{-- Info Pagination --}}
                    <div class="col-md-3 col-lg-5 text-md-end text-center"> {{-- Diubah menjadi col-lg-5 --}}
                        <small class="text-muted">
                            Menampilkan <strong>{{ $farmers->firstItem() }}</strong> -
                            <strong>{{ $farmers->lastItem() }}</strong>
                            dari <strong>{{ $farmers->total() }}</strong> data
                            </small>
                        </div>
                    </form>

                {{-- Tabel --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center fw-semibold">
                            <tr>
                                <th>No</th>
                                <th>Nama Petani</th>
                                <th>Nama Anemer</th>
                                <th>Nama Pendega</th>
                                <th>No. Telepon</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                </tr>
                            </thead>
                        <tbody>
                            @forelse($farmers as $index => $farmer)
                                <tr>
                                    <td class="text-center">
                                        {{ $farmers->firstItem() + $index }}</td>
                                    <td>{{ $farmer->name_of_farmer }}</td>
                                    <td>{{ $farmer->assistant_of_farmer }}</td>
                                    <td>{{ $farmer->name_of_caretaker }}</td>
                                    <td>{{ $farmer->telephone_number }}</td>
                                    <td>{{ $farmer->farm_location }}</td>
                                    <td><span class="badge bg-success">Aktif</span></td>
                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">
                                        Tidak ada data petani</td>
                                    </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                {{-- Pagination --}}
                <div class="mt-4 mb-2">
                    {{ $farmers->links('pagination::bootstrap-5') }}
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
                // Pastikan index kolom yang dicari sudah benar (indeks 1 untuk "Nama Petani" di baris <tbody>)
                const nama = row.cells[1]?.textContent.toLowerCase();
                row.style.display = nama && nama.includes(value) ? "" : "none";
            });
        });
    </script>
@endsection
