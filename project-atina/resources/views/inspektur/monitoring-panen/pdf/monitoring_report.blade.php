<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monitoring Panen - {{ $pond->code }}</title>
    <style>
        /* Pengaturan Halaman & Margin */
        @page {
            margin: 30px 40px 50px 40px; /* Atas Kanan Bawah Kiri */
            font-family: "Times New Roman", Times, serif;
        }
        body {
            font-size: 11px; /* Ukuran font standar formulir */
            line-height: 1.3; /* Sedikit lebih renggang agar mudah dibaca */
        }

        /* Style Tabel Utama yang Kaku */
        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: -1px; /* Trik agar garis antar tabel menyatu */
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px; /* Padding standar formulir */
            vertical-align: top;
            text-align: left;
        }

        /* Utility Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .no-border-bottom { border-bottom: none !important; }
        .no-border-top { border-top: none !important; }
        .no-border-left { border-left: none !important; }
        .no-border-right { border-right: none !important; }
        .bg-grey { background-color: #f2f2f2; }
        .valign-middle { vertical-align: middle; }

        /* Khusus Header */
        .header-logo {
            width: 20%;
            text-align: center;
            vertical-align: middle;
            padding: 5px;
        }
        .header-text {
            width: 80%;
            text-align: center;
            vertical-align: middle;
        }
        .header-title {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .header-subtitle {
            font-size: 13px;
            font-style: italic;
        }

        /* Style untuk Checkbox Custom */
        .cb {
            font-family: DejaVu Sans, sans-serif; /* Wajib untuk simbol unicode */
            font-size: 14px;
        }

        /* Footer Tetap di Bawah */
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0px;
            right: 0px;
            height: 30px;
            font-size: 10px;
            border: 1px solid #000;
        }
        .footer-table {
            width: 100%;
            border: none;
        }
        .footer-table td {
            border: none;
            border-right: 1px solid #000; /* Garis pemisah internal footer */
            vertical-align: middle;
            padding: 3px 10px;
        }
        .footer-table td:last-child { border-right: none; }

        /* Kotak Tanda Tangan */
        .ttd-box {
            height: 90px;
            vertical-align: top !important;
        }
        .ttd-img-container {
            height: 55px;
            text-align: center;
            margin-top: 5px;
        }
        .ttd-img-container img {
            max-height: 50px;
            max-width: 80%;
        }
        .ttd-name {
            text-align: center;
            font-weight: bold;
            margin-top: 2px;
        }

        /* Isian titik-titik */
        .dots { border-bottom: 1px dotted #000; padding: 0 5px; }

    </style>
</head>
<body>

    @php
        $m = $harvest->monitoring_data ?? [];
        $s = $harvest->statement_answers ?? [];
        $f = $pond->farmer; // Shortcut ke data Master Petani

        // Helper Checkbox
        $check = function($val, $expected) {
            return ($val === $expected) ? '<span class="cb">☑</span>' : '<span class="cb">☐</span>';
        };
    @endphp

    <!-- === HEADER === -->
    <table>
        <tr>
            <td class="header-logo">
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="max-width: 120px; height: auto;">
            </td>
            <td class="header-text">
                <div class="header-title">MONITORING PANEN</div>
                <div class="header-subtitle">Untuk Panen Anggota Tambak PT. Alter Trade Indonesia</div>
            </td>
        </tr>
    </table>

    <!-- === BARIS 1: Tanggal, Periode, Kunjungan === -->
    <table>
        <tr>
            <td width="40%" class="no-border-bottom">
                Tanggal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                {{ $harvest->harvest_date ? $harvest->harvest_date->format('d-m-Y') : '..................' }}
            </td>
            <td width="30%" class="no-border-bottom">
                Periode panen : {{ $s['nomor_panen'] ?? '-' }}
            </td>
            <td width="30%">
                Kunjungan ini :<br>
                {!! $check($m['kunjungan'] ?? '', 'diberitahukan') !!} diberitahukan sebelumnya<br>
                {!! $check($m['kunjungan'] ?? '', 'tidak_diberitahukan') !!} tidak diberitahukan
            </td>
        </tr>
        <tr>
            <td class="no-border-top">
                Jam kunjungan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                {{ $m['jam_mulai'] ?? '...' }} s/d {{ $m['jam_selesai'] ?? '...' }}
            </td>
            <td class="no-border-top"></td>
            <td>
                Inspeksi terakhir adalah :<br>
                {!! $check($m['last_inspeksi'] ?? '', 'monitoring') !!} Monitoring panen<br>
                {!! $check($m['last_inspeksi'] ?? '', 'internal') !!} Inspeksi internal<br>
                {!! $check($m['last_inspeksi'] ?? '', 'eksternal') !!} Inspeksi eksternal
            </td>
        </tr>
    </table>

    <!-- === BARIS 2: Tanda Tangan Digital === -->
    <table>
        <tr>
            <td width="40%" class="ttd-box">
                Nama & Tanda Tangan Petugas Inspektur
                <div class="ttd-img-container">
                    @if(!empty($m['ttd_inspector']))
                        <img src="{{ $m['ttd_inspector'] }}">
                    @endif
                </div>
                <div class="ttd-name">
                    ( {{ $m['inspector_name'] ?? '.........................' }} )
                </div>
            </td>
            <td width="60%" class="ttd-box">
                Nama & Tanda tangan orang yang<br>hadir waktu Inspektur dan Jabatannya
                <div class="ttd-img-container">
                    @if(!empty($m['ttd_attendee']))
                        <img src="{{ $m['ttd_attendee'] }}">
                    @endif
                </div>
                <div class="ttd-name">
                    ( {{ $m['nama_hadir'] ?? '........................................' }} )
                </div>
            </td>
        </tr>
    </table>

    <!-- === BARIS 3: IDENTITAS TAMBAK (DARI MASTER) === -->
    <table>
        <tr>
            <td width="60%">Nama Tambak &nbsp;&nbsp;: {{ $pond->name_of_farm }}</td>
            <td width="20%">Reg : {{ $pond->registration->reg_code ?? '-' }}</td>
            <td width="20%">Kode : {{ $pond->code }}</td>
        </tr>
    </table>
    <table>
        <tr>
            {{-- MENGAMBIL DARI MASTER PETANI ($f) --}}
            <td width="40%">Pengelola &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $f->name_of_farmer ?? '-' }}</td>
            <td width="30%">Anemer : {{ $f->assistant_of_farmer ?? '-' }}</td>
            <td width="30%">Pendega : {{ $f->name_of_caretaker ?? '-' }}</td>
        </tr>
    </table>
    <table>
        <tr>
            <td width="40%">Jam kunjungan : {{ $m['jam_mulai'] ?? '...' }} s/d {{ $m['jam_selesai'] ?? '...' }}</td>
            <td width="60%">Umur udang saat panen : {{ $m['umur_udang'] ?? '...' }} hari</td>
        </tr>
        <tr>
            <td colspan="2">Kirim ke &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $harvest->sell_to_other ?? '-' }}</td>
        </tr>
    </table>

    <!-- === METODE PANEN === -->
    <table style="margin-top: 5px;">
        <tr>
            <th colspan="2" class="text-center bg-grey">Metode panen</th>
        </tr>
        <tr>
            <td width="40%" class="no-border-right">Prayang &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $m['prayang'] ?? '...' }} Prayang/titik</td>
            <td width="60%" class="no-border-left">Sebutkan kalau ada metode lain : {{ $m['metode_lain'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="2">Ragah/Jala &nbsp;&nbsp;: {{ $m['ragah'] ?? '...' }} Orang</td>
        </tr>
    </table>

    <!-- === HASIL PANEN (Loop Rincian Size) === -->
    @php
        $rincianPanen = [];
        if($harvest->size_ll > 0) $rincianPanen[] = ['size' => 'Size LL', 'berat' => $harvest->size_ll];
        if($harvest->size_l > 0)  $rincianPanen[] = ['size' => 'Size L',  'berat' => $harvest->size_l];
        if($harvest->size_m > 0)  $rincianPanen[] = ['size' => 'Size M',  'berat' => $harvest->size_m];
        if($harvest->size_s > 0)  $rincianPanen[] = ['size' => 'Size S',  'berat' => $harvest->size_s];
        if($harvest->size_ss > 0) $rincianPanen[] = ['size' => 'Size SS', 'berat' => $harvest->size_ss];
        if($harvest->size_c > 0)  $rincianPanen[] = ['size' => 'Size Curah', 'berat' => $harvest->size_c];
        if($harvest->size_reject > 0) $rincianPanen[] = ['size' => 'Reject/BS', 'berat' => $harvest->size_reject];

        $minRows = 5;
        $filledRows = count($rincianPanen);
        $emptyRows = max(0, $minRows - $filledRows);
    @endphp

    <table style="margin-top: 5px;">
        <tr>
            <th colspan="6" class="text-center bg-grey">Hasil panen dalam 1 periode panen</th>
        </tr>
        <tr class="text-center bg-grey">
            <th width="5%">No</th>
            <th width="15%">Tanggal</th>
            <th width="20%">Jumlah panen<br>(kg)</th>
            <th width="30%">Size rata-rata</th>
            <th width="15%">Di jual ke</th>
            <th width="15%">Kondisi kualitas udang</th>
        </tr>

        @forelse($rincianPanen as $index => $item)
            <tr>
                <td class="text-center valign-middle">{{ $index + 1 }}</td>
                <td class="text-center valign-middle">
                    {{ $index === 0 ? ($harvest->harvest_date ? $harvest->harvest_date->format('d-m-Y') : '-') : '' }}
                </td>
                <td class="text-center valign-middle">{{ number_format($item['berat'], 2) }}</td>
                <td class="text-center valign-middle">{{ $item['size'] }}</td>
                <td class="text-center valign-middle">
                    {{ $index === 0 ? ($harvest->sell_to_other ?? '-') : '' }}
                </td>
                <td class="text-center valign-middle">
                    {{ $index === 0 ? ($harvest->findings_of_non_conformity ?? '-') : '' }}
                </td>
            </tr>
        @empty
             <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">Belum ada data rincian panen.</td>
            </tr>
        @endforelse

        @for($i = 0; $i < $emptyRows; $i++)
            <tr>
                <td style="height: 18px;">&nbsp;</td><td></td><td></td><td></td><td></td><td></td>
            </tr>
        @endfor

        <tr class="bg-grey text-bold">
            <td colspan="2" class="text-right" style="padding-right: 10px;">TOTAL</td>
            <td class="text-center">{{ number_format($harvest->total_kg, 2) }}</td>
            <td colspan="3"></td>
        </tr>
    </table>

    <!-- === PERTANYAAN MONITORING (8 Soal) === -->
    <table style="margin-top: 10px;">
        @php
            $questions = [
                '1. Apakah ada potensi kontaminasi penanganan panen dan pasca panen :',
                '2. Sebutkan alat yang digunakan untuk proses panen dan pasca panen dan kondisinya :',
                '3. Apakah petani memahami standar panen dan penanganan pasca panen :',
                '4. Proses dan kondisi timbangan :',
                '5. Orang yang hadir pada saat kunjungan :',
                '6. Kondisi lingkungan sekitar :',
                '7. Kesimpulan (sebutkan hasil temuan, ketidaksesuaian standar dan penggunaan bahan penunjang) :',
                '8. Penjelasan (Training standar yang disampaikan inspektur) :'
            ];
        @endphp
        @foreach($questions as $key => $qText)
        <tr>
            <td style="padding: 3px 5px;">
                <div style="margin-bottom: 3px;">{{ $qText }}</div>
                <div style="font-family: Courier, monospace; margin-left: 15px;">
                    {{ $m['q'.($key+1)] ?? '................................................................................................' }}
                </div>
            </td>
        </tr>
        @endforeach
    </table>

    <!-- === FOOTER (Fixed Position) === -->
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td width="30%">INS.1.F.11.01</td>
                <td width="40%" class="text-center">
                    {{ now()->format('d F Y') }}
                </td>
                <td width="30%" style="text-align: right;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>

</body>
</html>
