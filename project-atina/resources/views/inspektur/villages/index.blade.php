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

            {{-- Pencarian --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="searchDesa" class="form-control" placeholder="Ketik nama desa...">
                    </div>
                </div>
            </div>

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

{{-- Script Live Search --}}
<script>
    document.getElementById("searchDesa").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelDesa tbody tr");

        rows.forEach(function(row) {
            let nama = row.querySelector(".nama-desa")?.textContent.toLowerCase();
            row.style.display = nama.includes(input) ? "" : "none";
        });
    });
</script>
@endsection
