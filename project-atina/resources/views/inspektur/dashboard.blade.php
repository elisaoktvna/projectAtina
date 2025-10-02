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
        <select id="tahunSelect" style="padding:6px; border-radius:4px; border:1px solid #ccc; min-width:100px;"></select>
        <button id="btnTampilkan" style="background:#3f51b5; color:white; border:none; padding:6px 12px; border-radius:4px; cursor:pointer;">
            Tampilkan
        </button>
    </div>

    <!-- Tabel -->
    <table style="width:100%; border-collapse:collapse; text-align:center;">
        <thead>
            <tr style="background:#5c4bc5; color:white;">
                <th style="padding:8px;">Wilayah</th>
                <th style="padding:8px;">Petani</th>
                <th style="padding:8px;">Tambak</th>
                <th style="padding:8px;">Luas (Ha)</th>
            </tr>
        </thead>
        <tbody id="dataTabel"></tbody>
    </table>
</div>

<!-- Card Grafik -->
<div style="background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); padding:16px;">
    <h5 style="margin-bottom:16px;">Grafik Data Anggota Tambak</h5>
    <canvas id="grafikTambak" height="120"></canvas>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const tahunSelect = document.getElementById('tahunSelect');
    const tahunLabel = document.getElementById('tahunLabel');
    const dataTabel = document.getElementById('dataTabel');

    const tahunSekarang = new Date().getFullYear();
    const tahunAwal = tahunSekarang - 5;

    // Data contoh per tahun
    const dataPerTahun = {
        2023: [
            { wilayah: 'Kab. Sidoarjo', petani: 2, tambak: 2, luas: 10 },
            { wilayah: 'Kab. Gresik',   petani: 3, tambak: 4, luas: 15 },
            { wilayah: 'Sulawesi',      petani: 5, tambak: 6, luas: 25 }
        ],
        2024: [
            { wilayah: 'Kab. Sidoarjo', petani: 4, tambak: 3, luas: 14 },
            { wilayah: 'Kab. Gresik',   petani: 5, tambak: 6, luas: 20 },
            { wilayah: 'Sulawesi',      petani: 6, tambak: 7, luas: 30 }
        ],
        2025: [
            { wilayah: 'Kab. Sidoarjo', petani: 3, tambak: 4, luas: 12 },
            { wilayah: 'Kab. Gresik',   petani: 4, tambak: 5, luas: 18 },
            { wilayah: 'Sulawesi',      petani: 7, tambak: 8, luas: 35 }
        ]
    };

    // Isi dropdown tahun otomatis
    for (let t = tahunSekarang; t >= tahunAwal; t--) {
        let option = document.createElement('option');
        option.value = t;
        option.textContent = t;
        if (t === tahunSekarang) option.selected = true;
        tahunSelect.appendChild(option);
    }

    // Fungsi untuk render tabel
    function renderTabel(tahun) {
        tahunLabel.textContent = tahun;
        dataTabel.innerHTML = "";

        // Jika data tidak ada, isi dengan default 0
        const data = dataPerTahun[tahun] || [
            { wilayah: 'Kab. Sidoarjo', petani: 0, tambak: 0, luas: 0 },
            { wilayah: 'Kab. Gresik',   petani: 0, tambak: 0, luas: 0 },
            { wilayah: 'Sulawesi',      petani: 0, tambak: 0, luas: 0 }
        ];

        data.forEach((row, idx) => {
            let tr = document.createElement('tr');
            if (idx % 2 === 0) tr.style.background = "#f8f8f8";
            tr.innerHTML = `
                <td style="padding:8px;">${row.wilayah}</td>
                <td style="padding:8px;">${row.petani}</td>
                <td style="padding:8px;">${row.tambak}</td>
                <td style="padding:8px;">${row.luas}</td>
            `;
            dataTabel.appendChild(tr);
        });
    }

    // Setup grafik
    const ctx = document.getElementById('grafikTambak').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Kab. Sidoarjo', 'Kab. Gresik', 'Sulawesi'],
            datasets: [
                { label: 'Petani', data: [], backgroundColor: 'rgba(54, 162, 235, 0.6)' },
                { label: 'Tambak', data: [], backgroundColor: 'rgba(255, 99, 132, 0.6)' },
                { label: 'Luas (Ha)', data: [], backgroundColor: 'rgba(255, 206, 86, 0.6)' }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Fungsi update grafik
    function updateChart(tahun) {
        const dataset = dataPerTahun[tahun] || [
            { petani: 0, tambak: 0, luas: 0 },
            { petani: 0, tambak: 0, luas: 0 },
            { petani: 0, tambak: 0, luas: 0 }
        ];

        chart.data.datasets[0].data = dataset.map(d => d.petani);
        chart.data.datasets[1].data = dataset.map(d => d.tambak);
        chart.data.datasets[2].data = dataset.map(d => d.luas);
        chart.update();
    }

    // Event tombol tampilkan
    document.getElementById('btnTampilkan').addEventListener('click', function () {
        const tahunDipilih = tahunSelect.value;
        renderTabel(tahunDipilih);
        updateChart(tahunDipilih);
    });

    // Init awal
    renderTabel(tahunSekarang);
    updateChart(tahunSekarang);
</script>
@endsection
