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
                    {{-- Form Pencarian --}}
                    <form action="{{ route('laporan.shrimp.index') }}" method="GET" class="row g-2 mb-4">
                        <div class="col-md-6 col-lg-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    class="form-control"
                                    placeholder="Cari berdasarkan kode atau nama tambak...">
                                <button type="submit" class="btn btn-primary">Cari</button>

                                @if(request('search'))
                                    <a href="{{ route('laporan.shrimp.index') }}" class="btn btn-secondary">Reset</a>
                                @endif
                            </div>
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
                        {{-- Pagination --}}
                        <div class="mt-4 mb-2">
                            {{ $spreads->links('pagination::bootstrap-5') }}
                        </div>
                </div>
            </div>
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
