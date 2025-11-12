@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>

        <a href="{{ route('regencies.create') }}" class="btn text-white" style="background:#198754">
            <i class="bi bi-plus-circle"></i> Tambah Kabupaten
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card Wrapper --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Data Kabupaten
        </div>
        <div class="card-body">
            <form action="{{ route('regencies.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchTable" name="regency_name"
                                value="{{ request('regency_name') }}"
                                class="form-control" placeholder="Cari berdasarkan nama kabupaten...">

                            <button type="submit" class="btn btn-primary">Cari</button>

                            {{-- Tombol Reset muncul hanya saat sedang melakukan pencarian --}}
                            @if(request('regency_name'))
                                <a href="{{ route('regencies.index') }}" class="btn btn-secondary">Reset</a>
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
                            Menampilkan <strong>{{ $regencies->firstItem() }}</strong> - <strong>{{ $regencies->lastItem() }}</strong>
                            dari <strong>{{ $regencies->total() }}</strong> data
                        </small>
                    </div>
            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table id="tabelKabupaten" class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Kabupaten</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($regencies as $index => $regency)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center nama-kabupaten">{{ $regency->regency_name }}</td>
                                <td class="text-center">
                                    <a href="{{ route('regencies.edit', $regency->id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('regencies.destroy', $regency->id) }}" method="POST" class="d-inline">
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
                                <td colspan="3" class="text-center text-muted py-3">
                                    Tidak ada data kabupaten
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

<!-- Script Live Search -->
<script>
    document.getElementById("searchTable").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelKabupaten tbody tr");

        rows.forEach(function(row) {
            let nama = row.querySelector(".nama-kabupaten")?.textContent.toLowerCase();
            row.style.display = nama.includes(input) ? "" : "none";
        });
    });
</script>
@endsection
