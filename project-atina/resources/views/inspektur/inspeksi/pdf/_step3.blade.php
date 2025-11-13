<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Inspeksi {{ $inspection->kode_inspeksi ?? '' }}</title>
    <style>
        /* CSS Dasar untuk PDF */
        @page {
            margin: 1cm; /* Margin halaman */
        }
        body {
            font-family: 'DejaVu Sans', sans-serif; /* DejaVu Sans mendukung checkbox ☑ */
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .content {
            padding: 0;
        }
        h5 {
            font-size: 14px;
            margin-bottom: 8px;
            margin-top: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ccc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            vertical-align: top; /* Jaga konsistensi */
        }
        table th {
            background-color: #f2f2f2;
            font-size: 11px;
        }
        .text-center {
            text-align: center;
        }
        .section-title {
            background-color: #f2f2f2;
        }

        /* PERBAIKAN: CSS untuk TTD & Lampiran */
        .signature-table {
            font-size: 11px;
            margin-top: 5px;
        }
        .signature-table th, .signature-table td {
            width: 25%; /* Pastikan 4 kolom sama lebar */
            vertical-align: top;
        }
        .signature-table .signature-row td {
            height: 100px; /* Beri ruang untuk TTD */
            padding: 5px;
        }
        .signature-table .name-row td {
            padding-top: 5px;
            border-top: none; /* Hapus border atas agar menyatu */
            vertical-align: top;
        }

        /* CSS Untuk Lampiran Foto */
        .page-break {
            page-break-before: always;
        }
        .lampiran-container {
            width: 100%;
            text-align: center;
        }
        .lampiran-container h6 {
            font-size: 13px;
            margin-top: 10px;
            margin-bottom: 10px;
            font-weight: bold;
            text-align: left;
        }
        .lampiran-foto {
            width: 48%; /* Tampil 2 kolom */
            max-width: 48%;
            height: auto;
            border: 1px solid #ccc;
            margin: 1%;
            display: inline-block; /* Trik agar bisa side-by-side */
            vertical-align: top;
        }
    </style>
</head>
<body>

@php
    // Helper untuk checkbox Dejavu Sans
    $box = fn($val) => !empty($val) ? '☑' : '☐';
@endphp
<div class="content">

    {{--
      CATATAN:
      Asumsi Bagian 1-5 (dari step-1.pdf.blade.php dan step-2.pdf.blade.php)
      sudah ada di atas sini.
    --}}

    <h5>6. Kondisi Lingkungan (Lanjutan)</h5>
    <table>
        <tr>
            <td class="section-title">
                <strong>Kondisi Tanaman</strong><br>
                <div style="font-weight: normal;">
                    Jenis dan jumlah pohon di pematang (jelaskan): <br>
                    {{ $form['kondisi_tanaman'] ?? '-' }}
                </div>
            </td>
        </tr>
        <tr>
            <td>
                Sempadan curah, sungai, pantai (jelaskan):
                {{-- Layout <span> ini sudah bagus, dapat mencegah tabel pecah --}}
                <div style="font-size:11px; margin-top:5px; line-height: 1.5;">
                    <span style="margin-right: 15px; white-space: nowrap;">
                        {!! $box($form['checkbox_anak_sungai'] ?? null) !!}
                        Sempadan anak sungai: {{ $form['sempadan_anak_sungai'] ?? '-' }} m
                    </span>
                    <span style="margin-right: 15px; white-space: nowrap;">
                        {!! $box($form['checkbox_sungai'] ?? null) !!}
                        Sempadan sungai: {{ $form['sempadan_sungai'] ?? '-' }} m
                    </span>
                    <span style="white-space: nowrap;">
                        {!! $box($form['checkbox_pantai'] ?? null) !!}
                        Sempadan pantai: {{ $form['sempadan_pantai'] ?? '-' }} m
                    </span>
                </div>
            </td>
        </tr>
    </table>

    <h5 style="margin-top: 10px;">7. Tenaga Kerja & Kesimpulan</h5>
    <div style="border:1px solid #000; padding:5px; font-size:11px; margin-bottom:8px;">
        <table style="width: 100%; font-size:11px; border: none;">
            {{-- Strukturnya sudah baik --}}
            <tr><td style="border:none;">Apakah ada Pekerja Anak: <span style="border-bottom:1px dotted #000;">{{ $form['pekerja_anak'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Sistem pembayaran upah: <span style="border-bottom:1px dotted #000;">{{ $form['sistem_upah'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Apakah pekerja ikut organisasi/asosiasi: <span style="border-bottom:1px dotted #000;">{{ $form['organisasi'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Kapan terakhir mengikuti pelatihan: <span style="border-bottom:1px dotted #000;">{{ $form['pelatihan'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Peralatan untuk keamanan kerja: <span style="border-bottom:1px dotted #000;">{{ $form['peralatan'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Keterlibatan perempuan: <span style="border-bottom:1px dotted #000;">{{ $form['perempuan'] ?? '-' }}</span></td></tr>
        </table>
    </div>

    <table>
        <tr>
            {{-- Penggunaan min-height sudah tepat --}}
            <td style="width:33%; min-height:70px; vertical-align: top;"><b>Jenis temuan:</b><br>{{ $form['jenis_temuan'] ?? '-' }}</td>
            <td style="width:33%; min-height:70px; vertical-align: top;"><b>Kriteria kepatuhan:</b><br>{{ $form['kriteria_kepatuhan'] ?? '-' }}</td>
            <td style="width:34%; min-height:70px; vertical-align: top;"><b>Kategori kepatuhan:</b><br>{{ $form['kategori_kepatuhan'] ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="min-height:100px; vertical-align: top;">
                <b>Kesimpulan inspeksi:</b> Sistem budidaya, pelanggaran, perubahan, udang (kapasitas, kondisi),
                bandeng (kapasitas, kondisi), rekomendasi, dll. <br>
                {{ $form['kesimpulan_inspeksi'] ?? '-' }}
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="min-height:100px; vertical-align: top;">
                <b>Training yang diberikan setelah Inspeksi:</b><br>
                {{ $form['training_setelah_inspeksi'] ?? '-' }}
                <br><br>
                <b>Memo Tambahan:</b> <br>
                {{ $form['memo_tambahan'] ?? '-' }}
            </td>
        </tr>
    </table>

    {{-- ====================================================== --}}
    {{-- BAGIAN 8: PERBAIKAN TOTAL PADA LAYOUT TTD --}}
    {{-- ====================================================== --}}
    <h5 style="margin-top: 15px;">8. Verifikasi & Tanda Tangan</h5>

    {{--
        PERBAIKAN: Menggunakan satu tabel dengan <thead> dan <tbody>.
        Baris 1 (signature-row) untuk gambar TTD.
        Baris 2 (name-row) untuk nama dan jabatan.
        Ini memperbaiki layout yang pecah di screenshot Anda.
    --}}
    <table class="text-center signature-table">
        <thead>
            <tr>
                <th>Interviewed</th>
                <th>Inspection by</th>
                <th>Verified by</th>
                <th>Approval by</th>
            </tr>
        </thead>
        <tbody>
            {{-- Baris untuk Tanda Tangan (Gambar) --}}
            <tr class="signature-row">
                <td>
                    {{-- TTD PETANI (dari $form) --}}
                    @if(!empty($form['ttd_interviewed']))
                        <img src="{{ $form['ttd_interviewed'] }}" alt="TTD Interviewed" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td>
                    {{-- TTD INSPEKTUR (dari $form) --}}
                    @if(!empty($form['ttd_inspection']))
                        <img src="{{ $form['ttd_inspection'] }}" alt="TTD Inspection" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td>
                    {{-- TTD SUPERVISOR (dari $inspection) --}}
                    @if(!empty($inspection->ttd_supervisor))
                        <img src="{{ $inspection->ttd_supervisor }}" alt="TTD Supervisor" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td>
                    {{-- TTD MANAGER (dari $inspection) --}}
                    @if(!empty($inspection->ttd_manager))
                        <img src="{{ $inspection->ttd_manager }}" alt="TTD Manager" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
            </tr>

            {{-- Baris untuk Nama & Jabatan --}}
            <tr class="name-row">
                <td>
                    Nama: {{ $form['interviewed_name'] ?? '-' }} <br>
                    (Farmer / Farm Manager)
                </td>
                <td>
                    Nama: {{ $inspection->inspector->nama ?? '-' }} <br>
                    (Inspector)
                </td>
                <td>
                    Nama: {{ $inspection->supervisor->nama ?? '-' }} <br>
                    (Supervisor Inspector)
                </td>
                <td>
                    Nama: {{ $inspection->manager->nama ?? '-' }} <br>
                    (Manager Inspector)
                </td>
            </tr>
        </tbody>
    </table>


    {{-- ====================================================== --}}
    {{-- (BARU) BAGIAN 9: LAMPIRAN FOTO --}}
    {{-- ====================================================== --}}

    {{-- Periksa apakah ada foto untuk ditampilkan --}}
    @php
        $hasFotoPanen = !empty($form['foto_panen']) && is_array($form['foto_panen']) && count(array_filter($form['foto_panen'])) > 0;
        $hasFotoBahan = !empty($form['foto_bahan']) && is_array($form['foto_bahan']) && count(array_filter($form['foto_bahan'])) > 0;
    @endphp

    @if($hasFotoPanen || $hasFotoBahan)
        <div class="page-break"></div>
        <h5>9. Lampiran Foto Catatan</h5>

        <div class="lampiran-container">

            {{-- Tampilkan Foto Catatan Panen --}}
            @if($hasFotoPanen)
                <h6>A. Foto Catatan Panen & Bukti Transaksi</h6>
                @foreach($form['foto_panen'] as $foto)
                    @if(!empty($foto))
                        <img src="{{ $foto }}" alt="Foto Panen" class="lampiran-foto">
                    @endif
                @endforeach
                <div style="clear: both; margin-top: 15px;"></div>
            @endif

            {{-- Tampilkan Foto Bahan Penunjang --}}
            @if($hasFotoBahan)
                <h6>B. Foto Catatan Bahan Penunjang & Bukti Pembelian</h6>
                @foreach($form['foto_bahan'] as $foto)
                    @if(!empty($foto))
                        <img src="{{ $foto }}" alt="Foto Bahan" class="lampiran-foto">
                    @endif
                @endforeach
                <div style="clear: both;"></div>
            @endif

        </div>
    @endif

</div>

</body>
</html>
