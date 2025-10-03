@extends('layout.inspektur.app')
@section('content')

<!-- Judul Dashboard -->
<div style="margin-bottom:20px; padding:20px; background:linear-gradient(90deg, #3f51b5, #5c4bc5); border-radius:8px; color:white; box-shadow:0 2px 6px rgba(0,0,0,0.2); text-align:center;">
    <h1 style="margin:0; font-size:26px; font-weight:bold;">Selamat Datang di Dashboard Manajemen Produksi ATINA</h1>
    <p style="margin:5px 0 0; font-size:14px;">Pantau dan kelola data produksi serta anggota tambak dengan mudah dan cepat</p>
</div>

<!-- Card Tabel -->
<div style="background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); padding:16px; margin-bottom:20px;">
    <h5 style="margin:0 0 16px 0;">Data Anggota Tambak Tahun <span id="tahunLabel"></span></h5>

    <!-- Filter Tahun -->
    <div style="display:flex; gap:8px; margin-bottom:12px;">
        <form method="GET" action="{{ route('dashboard.inspektur') }}">
            <select name="tahun" style="padding:6px; border-radius:4px; border:1px solid #ccc; min-width:100px;">
                <option value="">Semua Tahun</option>
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" style="background:#3f51b5; color:white; border:none; padding:6px 12px; border-radius:4px; cursor:pointer;">
                Tampilkan
            </button>
        </form>
    </div>


    <!-- Tabel -->
    <table style="width:100%; border-collapse:collapse; text-align:center; border:1px solid #ddd;">
        <thead>
            <tr style="background:#5c4bc5; color:white;">
                <th style="padding:8px; border:1px solid #ddd;">Wilayah</th>
                <th style="padding:8px; border:1px solid #ddd;">Petani</th>
                <th style="padding:8px; border:1px solid #ddd;">Tambak</th>
                <th style="padding:8px; border:1px solid #ddd;">Luas (Ha)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td style="padding:8px; border:1px solid #ddd;">{{ $row->subdistrict_name }}</td>
                    <td style="padding:8px; border:1px solid #ddd;">{{ $row->total_petani }}</td>
                    <td style="padding:8px; border:1px solid #ddd;">{{ $row->total_tambak }}</td>
                    <td style="padding:8px; border:1px solid #ddd;">{{ number_format($row->total_luas, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding:8px; border:1px solid #ddd;">Tidak ada data</td>
                </tr>
            @endforelse

            {{-- Grand total --}}
            @if($data->isNotEmpty())
                <tr style="font-weight:bold; background:#f7f7f7;">
                    <td style="padding:8px; border:1px solid #ddd;">Total</td>
                    <td style="padding:8px; border:1px solid #ddd;">{{ $data->sum('total_petani') }}</td>
                    <td style="padding:8px; border:1px solid #ddd;">{{ $data->sum('total_tambak') }}</td>
                    <td style="padding:8px; border:1px solid #ddd;">{{ number_format($data->sum('total_luas'), 2) }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<div style="background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); padding:16px; margin-top:20px;">
    <h5 style="margin-bottom:16px;">Grafik Tebar Benih per Kecamatan <span id="tahunLabel"></span></h5>
    <canvas id="grafikBenih" height="120"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Contoh data tebar benih per tahun (bisa kamu load dari backend Laravel nanti)
    const dataBenihPerTahun = {
        2024: [
            { kecamatan: 'Kec. Sedati', shrimp: 12000, milkfish: 8000, other: 3000 },
            { kecamatan: 'Kec. Buduran', shrimp: 10000, milkfish: 6000, other: 2500 },
            { kecamatan: 'Kec. Candi', shrimp: 14000, milkfish: 7000, other: 4000 }
        ],
        2025: [
            { kecamatan: 'Kec. Sedati', shrimp: 15000, milkfish: 9000, other: 3500 },
            { kecamatan: 'Kec. Buduran', shrimp: 11000, milkfish: 7500, other: 2700 },
            { kecamatan: 'Kec. Candi', shrimp: 16000, milkfish: 8000, other: 4200 }
        ]
    };

    // Setup chart
    const ctxBenih = document.getElementById('grafikBenih').getContext('2d');
    const chartBenih = new Chart(ctxBenih, {
        type: 'bar',
        data: {
            labels: [], // kecamatan
            datasets: [
                { label: 'Shrimp', data: [], backgroundColor: 'rgba(54, 162, 235, 0.7)' },
                { label: 'Milkfish', data: [], backgroundColor: 'rgba(255, 99, 132, 0.7)' },
                { label: 'Other Species', data: [], backgroundColor: 'rgba(255, 206, 86, 0.7)' }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, title: { display: true, text: 'Jumlah Tebar Benih' } } }
        }
    });

    // Fungsi update chart sesuai tahun
    function updateChartBenih(tahun) {
        const data = dataBenihPerTahun[tahun] || [];

        chartBenih.data.labels = data.map(d => d.kecamatan);
        chartBenih.data.datasets[0].data = data.map(d => d.shrimp);
        chartBenih.data.datasets[1].data = data.map(d => d.milkfish);
        chartBenih.data.datasets[2].data = data.map(d => d.other);
        chartBenih.update();
    }

    // Init (misal default tahun 2025)
    updateChartBenih(2025);
</script>
@endsection
