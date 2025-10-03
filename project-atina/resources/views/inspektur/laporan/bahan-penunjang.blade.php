@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="#" class="btn text-white" style="background:#3f51b5;">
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

            <!-- Input Pencarian -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="searchbahanPenunjang" class="form-control" placeholder="Ketik nama kode/nama tambak...">
                    </div>
                </div>
            </div>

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
                            <th>Kuantitas(kg)</th>
                            <th>unit</th>
                            <th>Beli Dari</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="kode-tambak">{{ $item->pond->registration->reg ?? '-' }}</td>
                                <td class="nama-tambak">{{ $item->pond->code }}</td>
                                <td>{{ $item->pond->name_of_farm }}</td>
                                <td>{{ $item->date }}</td>
                                <td class="nama-input">{{ $item->name_of_input }}</td>
                                <td>{{ $item->number_of_pond }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->unit }}</td>
                                <td>{{ $item->name_of_supplier }}</td>
                                <td class="text-center">
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">
                                    Tidak ada data bahan penunjang
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $data->links() }}
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Script Live Search -->
<script>
        document.getElementById("searchbahanPenunjang").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelSupporting tbody tr");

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
