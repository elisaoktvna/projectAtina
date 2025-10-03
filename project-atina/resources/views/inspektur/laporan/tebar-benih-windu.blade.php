@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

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

                {{-- Input pencarian --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" id="searchbenihwindu" class="form-control"
                            placeholder="Cari data benih windu...">
                    </div>
                </div>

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
                                    <td>{{ optional($spread->pond->registration)->reg ?? '-' }}</td>
                                    <td>{{ $spread->pond->code }}</td>
                                    <td>{{ $spread->pond->name_of_farm }}</td>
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

    {{-- Script Live Search --}}
    <script>
        document.getElementById("searchbenihwindu").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelBenihWindu tbody tr");

            rows.forEach(function(row) {
                let rowText = row.textContent.toLowerCase();
                row.style.display = rowText.includes(input) ? "" : "none";
            });
        });
    </script>
@endsection
