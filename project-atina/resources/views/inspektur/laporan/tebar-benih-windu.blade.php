@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Shrimp Seed Spread Data</h3>
            <div class="d-flex align-items-center gap-2">
                {{-- Tombol Export --}}
                <a href="{{ route('laporan.shrimp.exportExcel', request()->query()) }}" class="btn btn-success text-white">
                    <i class="bi bi-file-earmark-excel"></i> Export
                </a>

                {{-- Tombol Refresh --}}
                <a href="{{ route('laporan.shrimp.index') }}" class="btn text-white" style="background:#3f51b5;">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
            </div>
        </div>

        <hr class="mt-0">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Card Konten Utama --}}
        <div class="card shadow-sm border-0">
            {{-- HEADER BARU: Daftar Data Shrimp (seperti Daftar Data Tambak) --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-database"></i> Daftar Data Shrimp
            </div>

            <div class="card-body">

                {{-- Form Pencarian & Info Pagination --}}
                <form action="{{ route('laporan.shrimp.index') }}" method="GET" class="row align-items-center mb-3 g-2">

                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-8">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" id="searchTable" value="{{ request('search') }}"
                                class="form-control" placeholder="Cari berdasarkan kode atau nama tambak...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            @if (request('search'))
                                <a href="{{ route('laporan.shrimp.index') }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>

                    {{-- Info Pagination --}}
                    <div class="col-md-6 col-lg-4 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong>{{ $spreads->firstItem() }}</strong> -
                            <strong>{{ $spreads->lastItem() }}</strong>
                            dari <strong>{{ $spreads->total() }}</strong> data
                        </small>
                    </div>
                </form>

                <hr class="mt-0">

                {{-- Tabel Data Benih Udang --}}
                <div class="table-responsive">
                    <table id="tabelBenihWindu" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 8%;">Reg</th>
                                <th style="width: 8%;">Kode</th>
                                <th style="width: 12%;">Nama Tambak</th>
                                <th style="width: 10%;">Tanggal</th>
                                <th style="width: 10%;">Tipe & Umur (hari)</th>
                                <th style="width: 10%;">Jumlah Tebar</th>
                                <th style="width: 10%;">Kedikan No.</th>
                                <th style="width: 12%;">Supplier</th>
                                <th style="width: 10%;">Rencana Panen</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($spreads as $index => $spread)
                                <tr>
                                    <td>{{ $spreads->firstItem() + $index }}</td>
                                    <td>{{ $spread->pond->registration->reg ?? '-' }}</td>
                                    <td class="kode-tambak">{{ $spread->pond->code }}</td>
                                    <td class="nama-tambak">{{ $spread->pond->name_of_farm }}</td>
                                    <td>{{ $spread->date }}</td>
                                    <td>{{ $spread->type_of_stock }} ({{ $spread->stock_age }} hari)</td>
                                    <td>{{ $spread->total_release }}</td>
                                    <td>{{ $spread->number_of_pond }}</td>
                                    <td>{{ $spread->name_of_supplier }}</td>
                                    <td>{{ $spread->harvest_plan }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-3">
                                        Tidak ada data benih windu
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4 mb-2">
                    {{ $spreads->links('pagination::bootstrap-5') }}
                </div>

            </div> {{-- Penutup card-body --}}
        </div> {{-- Penutup card --}}

    </div>

    <script>
        const input = document.getElementById("searchTable");
        const rows = document.querySelectorAll("#tabelBenihWindu tbody tr");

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
