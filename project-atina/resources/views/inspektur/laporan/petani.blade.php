@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="" class="btn text-white" style="background:#3f51b5;">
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
            <i class="bi bi-database"></i> Daftar data petani
        </div>
        <div class="card-body">

             <!-- Input Pencarian -->
            <div class="row mb-3">
                <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="searchPetani" class="form-control" placeholder="Ketik nama petani...">
                </div>
            </div>
            </div>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Petani</th>
                            <th>Nama Anemer</th>
                            <th>Nama Pendega</th>
                            <th>No. telepon</th>
                            <th>Alamat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($farmers as $farmer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $farmer->name_of_farmer }}</td>
                            <td>{{ $farmer->assistant_of_farmer }}</td>
                            <td>{{ $farmer->name_of_caretaker }}</td>
                            <td>{{ $farmer->telephone_number }}</td>
                            <td>{{ $farmer->farm_location }}</td>
                            <td>{{ $farmer->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Tidak ada data petani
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
