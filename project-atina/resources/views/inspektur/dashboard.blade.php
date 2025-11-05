@extends('layout.inspektur.app')
@section('content')

<!-- Judul Dashboard -->
<div style="margin-bottom:20px; padding:20px; background:linear-gradient(90deg, #3f51b5, #5c4bc5); border-radius:8px; color:white; text-align:center;">
    <h1 style="margin:0; font-size:26px; font-weight:bold;">Dashboard Produksi Tambak ATINA</h1>
    <p style="margin:5px 0 0; font-size:14px;">Laporan total tambak, petani, dan hasil produksi di seluruh wilayah</p>
</div>

<!-- Card Summary -->
<div class="row text-center mb-4">
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0" style="background:#3f51b5; color:white;">
            <div class="card-body">
                <h4>{{ $totalPetani ?? 0 }}</h4>
                <p class="mb-0">Total Petani</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0" style="background:#198754; color:white;">
            <div class="card-body">
                <h4>{{ $totalTambak ?? 0 }}</h4>
                <p class="mb-0">Total Tambak</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0" style="background:#ff9800; color:white;">
            <div class="card-body">
                <h4>{{ number_format($totalKecamatan ?? 0) }} </h4>
                <p class="mb-0">Total Kecamatan Terdaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0" style="background:#e91e63; color:white;">
            <div class="card-body">
                <h4>{{ $totalDesa ?? 0 }}</h4>
                <p class="mb-0">Total Desa Terdaftar</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Ringkasan per Kabupaten -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header text-white fw-bold" style="background:#3f51b5;">
        <i class="bi bi-table"></i> Ringkasan Produksi per Kabupaten
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Kabupaten</th>
                    <th>Total Petani</th>
                    <th>Total Tambak</th>
                    <th>Total Luas (Ha)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanKabupaten as $row)
                <tr>
                    <td>{{ $row->regency_name }}</td>
                    <td>{{ $row->total_petani }}</td>
                    <td>{{ $row->total_tambak }}</td>
                    <td>{{ number_format($row->total_area, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-muted">Tidak ada data tersedia</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Grafik Produksi -->
<div class="card shadow-sm border-0">
    <div class="card-header text-white fw-bold" style="background:#3f51b5;">
        <i class="bi bi-bar-chart-fill"></i> Grafik Tebar Benih per Kabupaten
    </div>
    <div class="card-body">
        <canvas id="grafikProduksi" height="120"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('grafikProduksi').getContext('2d');
    const grafikProduksi = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($laporanKabupaten->pluck('regency_name') ?? []),
            datasets: [{
                label: 'Produksi (kg)',
                data: @json($laporanKabupaten->pluck('total_produksi') ?? []),
                backgroundColor: 'rgba(63, 81, 181, 0.7)',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>

@endsection
