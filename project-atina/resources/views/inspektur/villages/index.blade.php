@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('villages.index') }}" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>

        <a href="{{ route('villages.create') }}" class="btn text-white" style="background:#198754;">
            <i class="bi bi-plus-circle"></i> Tambah Desa
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Data Desa
        </div>
        <div class="card-body">
            <form action="{{ route('villages.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="villages_name"
                                value="{{ request('villages_name') }}"
                                class="form-control" placeholder="Cari berdasarkan nama desa...">

                            <button type="submit" class="btn btn-primary">Cari</button>

                            {{-- Tombol Reset muncul hanya saat sedang melakukan pencarian --}}
                            @if(request('villages_name'))
                                <a href="{{ route('villages.index') }}" class="btn btn-secondary">Reset</a>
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

                    {{-- Info Pagination --}}
                    <div class="col-md-3 col-lg-4 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong>{{ $villages->firstItem() }}</strong> - <strong>{{ $villages->lastItem() }}</strong>
                            dari <strong>{{ $villages->total() }}</strong> data
                        </small>
                    </div>
            </form>
            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="tabelDesa">
                    <thead class="text-dark">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center">Kabupaten</th>
                            <th class="text-center">Kecamatan</th>
                            <th class="text-center">Desa</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($villages as $index => $village)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">
                                    {{ $village->subdistrict->regency->regency_name ?? '-' }}
                                </td>
                                <td class="text-center">
                                    {{ $village->subdistrict->subdistrict_name ?? '-' }}
                                </td>
                                <td class="text-center nama-desa">{{ $village->village_name }}</td>
                                <td class="text-center">
                                    <a href="{{ route('villages.edit', $village->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('villages.destroy', $village->id) }}" method="POST" class="d-inline">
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
                                <td colspan="5" class="text-center text-muted py-3">
                                    Tidak ada data desa
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
    const input = document.getElementById("searchTable");
    const rows = document.querySelectorAll("table tbody tr");

    input.addEventListener("keyup", function() {
        const value = this.value.toLowerCase();

        rows.forEach(row => {
            const namaDesa = row.cells[3]?.textContent.toLowerCase(); // kolom nama desa
            row.style.display = namaDesa.includes(value) ? "" : "none";
        });

        // Kalau input dikosongin, tampilkan semua lagi
        if (value === "") {
            rows.forEach(row => row.style. display = "");
        }
    });
</script>

@endsection
