@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('laporan.otherspecies.index') }}" class="btn text-white" style="background:#3f51b5;">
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
                <i class="bi bi-database"></i> Daftar Data Jenis Lain
            </div>
            <div class="card-body">

                <!-- Input Pencarian -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="searchbenihLain" class="form-control" placeholder="Ketik kode/nama tambak...">
                        </div>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="table-responsive">
                    <table id="tabelJenisLain" class="table table-bordered table-hover align-middle">
                        <thead class="text-dark">
                            <tr>
                                <th>No</th>
                                <th>Reg</th>
                                <th>Kode</th>
                                <th>Nama Tambak</th>
                                <th>Tanggal</th>
                                <th>Jenis/Benih</th>
                                <th>Umur</th>
                                <th>Total Tebar</th>
                                <th>Kedokan No</th>
                                <th>Sumber</th>
                                <th>Spesies</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->pond->registration->reg ?? '-'  }}</td>
                                    <td class="kode-tambak">{{ $item->pond->code }}</td>
                                    <td class="nama-tambak">{{ $item->pond->name_of_farm }}</td>
                                    <td>{{ $item->date }}</td>
                                    <td class="nama-input">{{ $item->type_of_stock }}</td>
                                    <td>{{ $item->stock_age }}</td>
                                    <td>{{ $item->total_release }}</td>
                                    <td>{{ $item->number_of_pond }}</td>
                                    <td>{{ $item->source_of_stock }}</td>
                                    <td>{{ $item->species }}</td>
                                    <td class="text-center">
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-3">
                                        Tidak ada data jenis lain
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
        document.getElementById("searchbenihLain").addEventListener("keyup", function() {
            let input = this.value.toLowerCase();
            let rows = document.querySelectorAll("#tabelJenisLain tbody tr");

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
