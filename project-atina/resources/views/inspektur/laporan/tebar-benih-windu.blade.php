@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>All Shrimp Seed Spread Data</h3>
            <a href="{{ route('laporan.shrimp.index') }}" class="btn text-white" style="background:#3f51b5;">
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
                <i class="bi bi-database"></i> Daftar Data Tebar Benih Windu
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.shrimp.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="code"
                                value="{{ request('code') }}"
                                class="form-control" placeholder="Cari berdasarkan Code...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            @if(request('code'))
                                <a href="{{ route('laporan.shrimp.index') }}" class="btn btn-secondary">Reset</a>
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

                    <div class="col-md-3 col-lg-2">
                        <a href="{{ route('laporan.shrimp.exportExcel', request()->query()) }}"
                        class="btn btn-success btn-sm w-100">
                            <i class="bi bi-file-earmark-excel"></i> Export
                        </a>
                    </div>

                    {{-- Info Pagination --}}
                    <div class="col-md-3 col-lg-4 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong>{{ $spreads->firstItem() }}</strong> -
                            <strong>{{ $spreads->lastItem() }}</strong>
                            dari <strong>{{ $spreads->total() }}</strong> data
                        </small>
                    </div>
                </form>

                {{-- Tabel --}}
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
                                {{-- <th style="width: 12%;">Nama</th> --}}
                                <th style="width: 12%;">Supplier</th>
                                {{-- <th style="width: 8%;">Area (m²)</th> --}}
                                <th style="width: 10%;">Rencana Panen</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($spreads as $index => $spread)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $spread->pond->registration->reg ?? '-' }}</td>
                                    <td class="kode-tambak">{{ $spread->pond->code }}</td>
                                    <td class="nama-tambak">{{ $spread->pond->name_of_farm }}</td>
                                    <td>{{ $spread->date }}</td>
                                    <td>{{ $spread->type_of_stock }} ({{ $spread->stock_age }} hari)</td>
                                    <td>{{ $spread->total_release }}</td>
                                    <td>{{ $spread->number_of_pond }}</td>
                                    {{-- <td>{{ $spread->name }}</td> --}}
                                    <td>{{ $spread->name_of_supplier }}</td>
                                    {{-- <td>{{ $spread->area }}</td> --}}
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

            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    {{-- Script Live Search --}}
    <script>
        document.getElementById("searchbenihwindu").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelBenihWindu tbody tr");

            rows.forEach(function(row) {
                let kode = row.querySelector(".kode-tambak")?.textContent.toLowerCase() || "";
                let nama = row.querySelector(".nama-tambak")?.textContent.toLowerCase() || "";

                if (kode.includes(input) || nama.includes(input)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    </script>
@endsection
