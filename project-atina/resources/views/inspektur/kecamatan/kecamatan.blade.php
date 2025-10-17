@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="" class="btn text-white" style="background:#3f51b5;">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>

        <a href="{{ route('kecamatan.create') }}" class="btn text-white" style="background:#198754">
            <i class="bi bi-plus-circle"></i> Tambah Kecamatan
        </a>
    </div>


    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Card Wrapper --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white fw-bold mb-3" style="background:#3f51b5;">
            <i class="bi bi-database"></i> Data Kecamatan
        </div>
        <div class="card-body">

             <!-- Input Pencarian -->
            <div class="row mb-3">
                <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="searchKecamatan" class="form-control" placeholder="Type the name of the subdistrict">
                </div>
            </div>
            </div>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Kabupaten</th>
                            <th class="text-center">Nama Kecamatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                            @forelse ($data as $index => $kec)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>

                            {{-- Tambahkan relasi ini --}}
                            <td class="text-center">
                                {{ $kec->regency ? $kec->regency->regency_name : '-' }}
                            </td>

                            <td class="text-center">{{ $kec->subdistrict_name }}</td>

                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <a href="{{ route('kecamatan.edit', $kec->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('kecamatan.destroy', $kec->id) }}" method="POST" class="d-inline">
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
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data kecamatan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Script Live Search -->
<script>
    document.getElementById("searchKecamatan").addEventListener("keyup", function() {
        let input = this.value.toLowerCase();
        let rows = document.querySelectorAll("#tabelKecamatan tbody tr");

        rows.forEach(function(row) {
            let nama = row.querySelector(".nama-kecamatan")?.textContent.toLowerCase();
            if (nama.includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>
@endsection
