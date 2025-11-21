{{-- File: resources/views/dashboard.blade.php --}}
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
        <i class="bi bi-bar-chart-fill"></i> Grafik Tebar Benih Bulan Ini
    </div>
    <div class="card-body">
        <canvas id="grafikProduksi" height="120"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
{{-- File: resources/views/dashboard.blade.php --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (navigator.onLine) {
            console.log('ONLINE (dari Dashboard): Memulai pre-load semua halaman offline...');
            preloadAllOfflinePages();
        }
    });

    /**
     * Fungsi untuk "memanaskan" cache (pre-loading).
     */
    function preloadAllOfflinePages() {

        // 1. URL AMAN (Tidak butuh parameter)
        const safeUrls = [
            '{{ route("registration.step1.create") }}',
            '{{ route("inspeksi.step1.create") }}',
            '{{ route("inspeksi.index") }}',
            '{{ route("harvest.ponds.index") }}',
            '{{ route("registration.start") }}',
            '{{ route("logout") }}',
             // Dari error "no-response" sebelumnya

            // --- 👇 INI PERBAIKAN UNTUK ERROR "idb is not defined" 👇 ---
            '{{ route("registration.index") }}', // Memperbaiki error redirect
            '/js/idb.js',
            '/js/db_harvest.js',
            '/js/sync_harvest.js',
            '/js/idb-inspeksi.js'
            // --- --------------------------------------------------- ---
        ];

        // 2. URL Registrasi (Butuh ?reg=PRELOAD)
        const registrationUrls = [
            '{{ route("registration.step2.create") }}',
            '{{ route("registration.step3.create") }}',
            '{{ route("registration.step4.create") }}',
            '{{ route("registration.step5.create") }}',
            '{{ route("registration.step6.create") }}',
            '{{ route("registration.step7.create") }}',
            '{{ route("registration.step8.create") }}',
            '{{ route("registration.step9.create") }}',
            '{{ route("registration.step10.create") }}',
        ];

        // 3. URL Inspeksi (Butuh param dummy)
        const inspeksiUrls = [
             '{{ route("inspeksi.step2.create") }}',
             '{{ route("inspeksi.step3.create") }}'
        ];

        // --- Eksekusi Fetch (Tidak ada perubahan di sini) ---
        const fetchOptions = { headers: { 'Accept': 'text/html' } };
        const fetchOptionsJS = { }; // Opsi default untuk JS

        // Eksekusi Fetch 1 (Aman)
        safeUrls.forEach(url => {
            // Kita bedakan opsinya jika itu file JS
            const options = url.endsWith('.js') ? fetchOptionsJS : fetchOptions;
            fetch(url, options)
                .catch(err => console.warn(`[Preload Safe] Gagal memuat ${url}`, err));
        });

        // Eksekusi Fetch 2 (Registrasi)
        registrationUrls.forEach(url => {
            fetch(url + '?reg=PRELOAD', fetchOptions)
                .catch(err => console.warn(`[Preload Reg] Gagal memuat ${url}`, err));
        });

        // Eksekusi Fetch 3 (Inspeksi)
        inspeksiUrls.forEach(url => {
            fetch(url + '?draft_id=PRELOAD', fetchOptions)
                .catch(err => console.warn(`[Preload Inspeksi] Gagal memuat ${url}`, err));
        });
    }
    const ctx = document.getElementById('grafikProduksi').getContext('2d');

    const grafikProduksi = new Chart(ctx, {
        type: 'line', // boleh "bar" kalau lebih suka
        data: {
            labels: @json($labels),

            datasets: [
                {
                    label: "Shrimp (Udang)",
                    data: @json($labels->map(fn($d) => $shrimp->firstWhere('hari', $d)->total ?? 0)),
                    borderWidth: 2,
                    fill: false
                },
                {
                    label: "Milkfish (Bandeng)",
                    data: @json($labels->map(fn($d) => $milkfish->firstWhere('hari', $d)->total ?? 0)),
                    borderWidth: 2,
                    fill: false
                },
                {
                    label: "Other Species",
                    data: @json($labels->map(fn($d) => $other->firstWhere('hari', $d)->total ?? 0)),
                    borderWidth: 2,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

</script>
@endpush

@endsection


