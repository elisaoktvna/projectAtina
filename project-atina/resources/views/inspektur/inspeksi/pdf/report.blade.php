<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Inspeksi Rutin - {{ $inspection->kode_inspeksi }}</title>
    <style>
        /* Menggunakan font DejaVu Sans agar mendukung simbol (✔) */
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; margin: 0px; }
        h3 { margin: 4px ; font-size: 14px }
        h5 { margin: 4px 0; font-size: 13px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        th, td { border: 1px solid #000; padding: 3px; vertical-align: top; }
        th { background: #f2f2f2; text-align: center; font-size: 11px; font-weight: bold; }

        .note {
            display: inline-block;
            padding: 5px;
            margin: 0 0 5px 0;
            font-size: 11px;
            line-height: 1.2;
            border: 1px solid #000;
        }

        .small-text { font-size: 9px; line-height: 1.2; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* CSS untuk Page Break */
        .page-break { page-break-after: always; }

        /* Footer untuk Nomor Halaman Otomatis */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 11px;
            width: 100%;
        }
        .footer table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer td {
            border: 1px solid #000;
            padding: 3px;
        }
        /* Script untuk nomor halaman (dijalankan oleh dompdf) */
        .footer .page-number:after {
            content: "Halaman " counter(page);
        }
    </style>
</head>
<body>

    <!-- Header Logo & Judul Utama (Hanya di Halaman 1) -->
    <table>
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                {{-- public_path() penting untuk dompdf --}}
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                <div style="font-size: 16px; font-weight: bold;">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br>
                (INSPEKSI RUTIN)</div>
            </td>
        </tr>
    </table>

    <!-- Footer Otomatis -->
    <div class="footer">
        <table>
            <tr>
                <td>INS.I.F.06.02</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($inspection->created_at)->translatedFormat('d F Y') }}</td>
                <td class="text-right page-number"></td>
            </tr>
        </table>
    </div>

    <!-- KONTEN UTAMA -->
    <main>
        {{-- Bagian 1: Diambil dari file _step1.blade.php --}}
        @include('inspektur.inspeksi.pdf._step1', ['form' => $form, 'inspection' => $inspection])

        <div class="page-break"></div>

        {{-- Bagian 2: Diambil dari file _step2.blade.php --}}
        @include('inspektur.inspeksi.pdf._step2', ['form' => $form, 'inspection' => $inspection])

        <div class="page-break"></div>

        {{-- Bagian 3: Diambil dari file _step3.blade.php --}}
        @include('inspektur.inspeksi.pdf._step3', ['form' => $form, 'inspection' => $inspection])
    </main>

</body>
</html>
