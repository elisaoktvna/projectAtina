<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Laporan Inspeksi Rutin - {{ $inspection->kode_inspeksi }}</title>
    <style>
        /* Menggunakan font DejaVu Sans agar mendukung simbol (✔/☑) */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            margin: 0;
            /* PENTING: Tambahkan padding bawah yang cukup (sekitar 35px) untuk memberi ruang pada footer fixed */
            padding-bottom: 35px;
        }

        h3 {
            margin: 4px;
            font-size: 14px
        }

        h5 {
            margin: 4px 0;
            font-size: 13px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3px;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }

        .note {
            display: inline-block;
            padding: 5px;
            margin: 0 0 5px 0;
            font-size: 11px;
            line-height: 1.2;
            border: 1px solid #000;
        }

        .small-text {
            font-size: 9px;
            line-height: 1.2;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* CSS untuk Page Break */
        .page-break {
            page-break-after: always;
        }

        /* --- FOOTER PERBAIKAN --- */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 11px;
            width: 100%;
            page-break-after: avoid;
        }

        footer table {
            width: 100%;
            border-collapse: collapse;
        }

        footer td {
            border: none;
            padding: 3px;
        }

        footer .footer-line {
            border-top: 1px solid #000;
            margin-bottom: 3px;
        }



        /* --- CSS Tambahan untuk sub-view --- */
        .signature-table { font-size: 11px; margin-top: 5px; table-layout: fixed; }
        .signature-table th, .signature-table td { width: 25%; vertical-align: top; text-align: center; }
        .signature-table .signature-row td { height: 100px; padding: 5px; vertical-align: middle; }
        .signature-table .name-row td { padding-top: 5px; border-top: none; vertical-align: top; }
        .lampiran-container::after { content: ""; display: table; clear: both; }
        .foto-item { float: left; width: 48%; margin: 1%; padding: 5px; border: 1px solid #eee; box-sizing: border-box; page-break-inside: avoid; height: 380px; text-align: center; }
        .foto-item img { width: 100%; height: 100%; max-height: 360px; object-fit: contain; vertical-align: middle; }

    </style>
</head>

<body>

    {{-- JUDUL HANYA DI HALAMAN PERTAMA --}}
    <table>
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle; border: none;">
                {{-- public_path() penting untuk dompdf --}}
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle; border: none;">
                <div style="font-size: 16px; font-weight: bold;">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br>
                    (INSPEKSI RUTIN)</div>
            </td>
        </tr>
    </table>

    {{-- FOOTER GLOBAL (Berlaku untuk semua halaman) --}}
    <footer>
        <div class="footer-line"></div>
        <table>
            <tr>
                <td style="width: 40%;">INS.I.F.06.02</td>
                <td style="width: 30%; text-align: center;">1 April 2024</td>
                <td style="width: 30%; text-align: right;">
                    Halaman <script type="text/php">echo $pdf->get_page_number();</script> dari <script type="text/php">echo $pdf->get_page_count();</script>
                </td>
            </tr>
        </table>
    </footer>

    <main>
        {{-- Bagian 1: Diambil dari file _step1.blade.php --}}
        @include('inspektur.inspeksi.pdf._step1', ['form' => $form, 'inspection' => $inspection, 'originalPond' => $originalPond, 'getData' => $getData])

        <div class="page-break"></div>

        {{-- Bagian 2: Diambil dari file _step2.blade.php --}}
        @include('inspektur.inspeksi.pdf._step2', ['form' => $form, 'inspection' => $inspection, 'getData' => $getData])

        <div class="page-break"></div>

        {{-- Bagian 3: Diambil dari file _step3.blade.php --}}
        @include('inspektur.inspeksi.pdf._step3', ['form' => $form, 'inspection' => $inspection, 'getData' => $getData])
    </main>

</body>

</html>
