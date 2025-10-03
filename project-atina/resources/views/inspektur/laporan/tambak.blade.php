@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="#" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>

            <a href="#" class="btn text-white" style="background:#198754">
                <i class="bi bi-plus-circle"></i> Tambah Tambak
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

                <!-- Input Pencarian -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="searchTambak" class="form-control" placeholder="Ketik kode/nama tambak...">
                        </div>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="tabelTambak">
                        <thead class="text-dark">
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
                                {{-- <th>Total Kolam</th> --}}
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ponds as $index => $pond)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pond->registration->reg ?? '-' }}</td>
                                    <td class="kode-tambak">{{ $pond->code }}</td>
                                    <td class="nama-tambak">{{ $pond->name_of_farm }}</td>
                                    <td>{{ $pond->farmer->name_of_farmer ?? '-' }}</td>
                                    <td>{{ $pond->farmer->name_of_caretaker ?? '-' }}</td>
                                    <td>{{ $pond->farmer->assistant_of_farmer ?? '-' }}</td>

                                    <td>{{ $pond->inspector->nama ?? '-' }}</td>
                                    <td>{{ $pond->regency }}</td>
                                    <td>{{ $pond->subdistrict->subdistrict_name ?? '-' }}</td>
                                    <td>{{ $pond->village }}</td>
                                    <td>{{ $pond->total_area }}</td>
                                    {{-- <td>{{ $pond->total_pond }}</td> --}}
                                    <td class="text-center">
                                        <!-- Tombol Edit -->
                                        <a href="#" class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="#" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center text-muted py-3">
                                        Tidak ada data tambak
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $ponds->links() }}
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Script Live Search -->
    <script>
        document.getElementById("searchTambak").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelTambak tbody tr");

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
