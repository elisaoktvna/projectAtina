<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pernyataan Petani Ecoshrimp</title>
    <style>
        @page {
            margin: 20px 60px 50px 60px;
        }
        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        p {
            text-align: justify;
            margin-bottom: 10px;
            font-size: 11px; /* samakan dengan font default body */
        }

        /* Header */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
        }
        .header-table td {
            border: 1px solid #000;
            padding: 6px;
        }
        .header-logo {
            width: 20%;
            text-align: center;
        }
        .header-logo img {
            width: 100px;
            height: auto;
        }
        .header-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
        }

        /* Info table */
        .info-table {
            width: 100%;
            margin-top: 5px;
            border-collapse: collapse;
        }
        .info-table td {
            border: none;
            padding: 2px 4px;
        }
        .info-label {
            width: 130px;
        }

        /* Main table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
        }
        th {
            text-align: center;
        }
        td.checkbox {
            text-align: center;
            font-size: 14px;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;   /* pas di bawah */
            left: 0;
            right: 0;
        }
        .footer table {
            border-collapse: collapse;
            border: 1px solid #000;
            width: 100%;
        }
        .footer td {
            border: 1px solid #000;
            padding: 3px;
            font-size: 13px;
        }
        .page-number:before {
            content: "Halaman " counter(page) " dari 2" ;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <img src="{{ public_path('asset/img/logo-atina.png') }}">
            </td>
            <td class="header-title">
                PERNYATAAN PETANI UNTUK STANDAR ECOSHRIMP <br>
                <span style="font-weight: normal;">Setiap Pengiriman Udang</span>
            </td>
        </tr>
    </table>

    <!-- CONTENT -->
    <p>
        Form ini diisi oleh petani dengan tujuan untuk mengkonfirmasi bahwa udang yang ATINA beli sebagai udang Ecoshrimp memenuhi standar Budidaya Ecoshrimp. Apabila tidak sesuai dengan standar ATINA tidak akan membeli udang tersebut sebagai Ecoshrimp.
    </p>
    <hr>
    <p>
        Saya yang bertanda tangan dibawah ini menjamin bahwa Udang Windu yang dikirim ke PT. ALTER TRADE INDONESIA [ATINA] adalah benar udang yang dibudidayakan di tambak saya sendiri dibawah ini dan sesuai dengan Standar Ecoshrimp.
    </p>

    <p><strong>NOMOR PANEN</strong> : {{ $formData['nomor_panen'] ?? '' }}</p>

    <h4>INFORMASI TENTANG TAMBAK</h4>
    <table class="info-table">
        <tr>
            <td class="info-label">Nama Tambak</td>
            <td>:{{ $formData['nama_tambak'] ?? '' }}</td>
            <td >Reg/Kode</td>
            <td>:{{ $formData['reg'] ?? '' }} / {{ $formData['kode'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="info-label">Kecamatan</td>
            <td>: {{ $formData['kecamatan'] ?? '' }}</td>
            <td>Desa</td>
            <td>: {{ $formData['desa'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="info-label">Petani / Pengelola</td>
            <td>: {{ $formData['petani'] ?? '' }}</td>
            <td>Kode Petani</td>
            <td>: {{ $formData['kode_petani'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="info-label">Ass. Petani</td>
            <td>: {{ $formData['ass_petani'] ?? '' }}</td>
            <td>Penjaga Tambak</td>
            <td>: {{ $formData['penjaga_tambak'] ?? '' }}</td>
        </tr>
    </table>

    <h4>BAHAN PENUNJANG</h4>
    <p>Berilah tanda [ √ ] untuk jawaban yang benar pada kolom jawaban</p>

    <table>
        <thead>
            <tr class="text-center">
                <th rowspan="2" width="5%">No.</th>
                <th rowspan="2">DAFTAR BAHAN PENUNJANG</th>
                <th colspan="3">JAWABAN</th>
            </tr>
            <tr class="text-center">
                <th width="10%">PAKAI UNTUK TANAH TAMBAK</th>
                <th width="10%">PAKAI SELAMA BUDIDAYA</th>
                <th width="10%">TIDAK PAKAI</th>
            </tr>
        </thead>
        <tbody>
            {{-- Halaman 1: pertanyaan 1–16 --}}
            @foreach($pertanyaan as $i => $text)
                @if($i <= 15)   {{-- index 0 s/d 15 = 16 pertanyaan --}}
                <tr>
                    <td class="text-center">{{ $i+1 }}</td>
                    <td>{{ $text }}</td>
                    <td class="text-center">
                        {{-- KOREKSI: Menggunakan 'tanah' --}}
                        {{ ($formData['q'.($i+1)] ?? '') === 'tanah' ? '√' : '' }}
                    </td>
                    <td class="text-center">
                        {{-- KOREKSI: Menggunakan 'budidaya' --}}
                        {{ ($formData['q'.($i+1)] ?? '') === 'budidaya' ? '√' : '' }}
                    </td>
                    <td class="text-center">
                        {{-- Menggunakan 'tidak' --}}
                        {{ ($formData['q'.($i+1)] ?? '') === 'tidak' ? '√' : '' }}
                    </td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        <table width="100%">
            <tr>
                {{-- PERBAIKAN: Menghapus lebar eksplisit di <td> --}}
                <td>INS.I.F.08.01</td>
                <td style="text-align: center;">1 April 2024</td>
                <td style="text-align: right;">
                    <span class="page-number"></span>
                </td>
            </tr>
        </table>
    </div>

    <div class="page-break"></div>

    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <img src="{{ public_path('asset/img/logo-atina.png') }}">
            </td>
            <td class="header-title">
                PERNYATAAN PETANI UNTUK STANDAR ECOSHRIMP <br>
                <span style="font-weight: normal;">Setiap Pengiriman Udang</span>
            </td>
        </tr>
    </table>
    <br>

    <table>
        <thead>
            <tr class="text-center">
                <th rowspan="2" width="5%">No.</th>
                <th rowspan="2">DAFTAR BAHAN PENUNJANG</th>
                <th colspan="3">JAWABAN</th>
            </tr>
            <tr class="text-center">
                <th width="10%">PAKAI UNTUK TANAH TAMBAK</th>
                <th width="10%">PAKAI SELAMA BUDIDAYA</th>
                <th width="10%">TIDAK PAKAI</th>
            </tr>
        </thead>
        <tbody>
            {{-- Halaman 2: pertanyaan 17 dst --}}
            @foreach($pertanyaan as $i => $text)
                @if($i >= 16)   {{-- index mulai 16 = pertanyaan ke-17 --}}
                <tr>
                    <td class="text-center">{{ $i+1 }}</td>
                    <td>{{ $text }}</td>
                    <td class="text-center">
                        {{-- KOREKSI: Menggunakan 'tanah' --}}
                        {{ ($formData['q'.($i+1)] ?? '') === 'tanah' ? '√' : '' }}
                    </td>
                    <td class="text-center">
                        {{-- KOREKSI: Menggunakan 'budidaya' --}}
                        {{ ($formData['q'.($i+1)] ?? '') === 'budidaya' ? '√' : '' }}
                    </td>
                    <td class="text-center">
                        {{-- Menggunakan 'tidak' --}}
                        {{ ($formData['q'.($i+1)] ?? '') === 'tidak' ? '√' : '' }}
                    </td>
                </tr>
                @endif
            @endforeach

            {{-- Pertanyaan tambahan dari user --}}
            @if(!empty($formData['bahan_custom']))
                @foreach($formData['bahan_custom'] as $j => $bahan)
                    @php $no = count($pertanyaan) + $j + 1; @endphp
                    <tr>
                        <td class="text-center">{{ $no }}</td>
                        <td>{{ $bahan }}</td>
                        <td class="text-center">
                            {{ ($formData['q'.$no] ?? '') === 'tanah' ? '√' : '' }} {{-- KOREKSI: Menggunakan 'tanah' --}}
                        </td>
                        <td class="text-center">
                            {{ ($formData['q'.$no] ?? '') === 'budidaya' ? '√' : '' }} {{-- KOREKSI: Menggunakan 'budidaya' --}}
                        </td>
                        <td class="text-center">
                            {{ ($formData['q'.$no] ?? '') === 'tidak' ? '√' : '' }}
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <p>Demikian pernyataan ini saya buat dengan sebenar-benarnya sebagai jaminan terhadap UDANG WINDU (ECOSHRIMP)
        yang saya kelola dan dijual kepada PT. ALTER TRADE INDONESIA, apabila kemudian pada inspeksi ATINA
        ditemukan ketidaksesuaian dengan pernyataan diatas, maka saya bersedia menerima sanksi yang ditetapkan oleh PT. ALTER TRADE INDONESIA.
    </p>

    <table width="100%" style="border:none; page-break-inside: avoid; margin-top: 20px;">
        <tr>
            <td width="60%" style="border:none;"></td> <!-- bikin kosong biar posisi ke kanan -->
            <td width="40%" style="text-align: center; vertical-align: top; border:none;">
                {{ $formData['tempat'] ?? '' }}, tanggal {{ now()->format('d F Y') }} <br>
                <div style="margin-top: 10px; margin-bottom: 5px;">
                @if($ttd_petani)
                    <img src="{{ $ttd_petani }}" style="width:250px; height:auto;">
                @endif
                <br>( {{ $formData['nama_petani'] ?? '' }} )<br>
                <small>Tanda tangan & nama terang</small>
            </td>
        </tr>
    </table>

    <table width="100%" style="border-collapse: collapse; margin-top:20px; font-size:11px;">
    <tr>
        <td colspan="2" style="border:1px solid #000; text-align:center; font-weight:bold; padding:5px;">
            Kolom catatan oleh Inspektur PT. ALTER TRADE INDONESIA yang bersangkutan
        </td>
    </tr>
    <tr>
        <td colspan="2" style="border:1px solid #000; padding:6px; text-align:justify;">
            Berdasarkan hasil inspeksi selama masa budidaya terhadap tambak diatas,
            Departemen Inspektur menegaskan bahwa isi PERNYATAAN PETANI di atas adalah benar
            tanpa terkecuali dan memenuhi standar sebagai udang Ecoshrimp.
            (Laporan inspeksi terlampir)
        </td>
    </tr>
    <tr>
        <td colspan="2" style="border:1px solid #000; padding:5px; width:50%; font-weight:bold;">
            Tanggal Inspeksi : {{ $formData['tgl_inspeksi'] ?? '' }} <br>
            Jam Inspeksi : {{ $formData['jam_inspeksi'] ?? '' }}
        </td>
    </tr>
    <tr>
        <td style="border:1px solid #000; text-align:left; vertical-align:top;">
            <div style="font-weight:bold;">Inspektur,</div>
            <br>
            @if($ttd_inspektur)
                <img src="{{ $ttd_inspektur }}" width="200">
            @endif
            <br>( {{ $formData['inspeksi'] ?? '' }} )
        </td>
        <td style="border:1px solid #000; text-align:left; vertical-align:top;">
            <div style="font-weight:bold;">Manajer Inspektur,</div>
            <br>
            @if($ttd_manajer)
                <img src="{{ $ttd_manajer }}" width="200">
            @endif
            <br>( {{ $formData['manajer'] ?? '' }} )
        </td>
    </tr>
    <tr>
        <td style="border:1px solid #000; text-align:left; padding:5px;">
            <small>Tanda tangan & nama terang</small>
        </td>
        <td style="border:1px solid #000; text-align:left; padding:5px;">
            <small>Tanda tangan & nama terang</small>
        </td>
    </tr>
</table>


</body>
</html>
