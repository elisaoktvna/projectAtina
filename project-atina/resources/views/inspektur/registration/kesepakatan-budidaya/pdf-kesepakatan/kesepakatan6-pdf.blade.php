<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kesepakatan Budidaya - Tahap 6 (Sosial)</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 50px 20px;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11px;
            line-height: 1.3;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            vertical-align: top;
        }

        thead td {
            background: #f2f2f2;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
        }

        ul {
            list-style-type: "∎ ";
            margin: 3px 0;
            padding-left: 15px;
        }

        li {
            margin-bottom: 2px;
        }

        .bold { font-weight: bold; }
        .center { text-align: center; }
        .title { font-weight: bold; font-size: 14px; line-height: 1.4; }

        .header-table {
            border: 1px solid black;
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 8px;
        }

        .header-table td {
            border: 1px solid black;
        }

        /* Hindari tabel terpotong antar halaman */
        table, tr, td { page-break-inside: avoid; }

         .footer-bottom { position: fixed; bottom: 10mm; left: 0; right: 0; }
    .footer-bottom table { width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 10px; }
    .footer-bottom td { border: 1px solid #000; padding: 3px; }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width:18%; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width:70px; height:auto;">
            </td>
            <td style="width:82%; text-align:center; vertical-align:middle;">
                <div class="title">
                    KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU PT. ALTER TRADE INDONESIA <br>
                    WILAYAH SIDOARJO
                </div>
            </td>
        </tr>
    </table>

    <!-- Table -->
    <table style="border:1px solid black; font-size:12px;">
        <thead>
            <tr>
                <td style="width:5%;">No</td>
                <td style="width:20%;">TAHAPAN</td>
                <td style="width:30%;">STANDAR</td>
                <td style="width:15%;">DILARANG</td>
                <td style="width:30%;">SANKSI</td>
            </tr>
        </thead>

        <tbody>

            {{-- Sub Tahap 5.4 --}}
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold"></td>
                <td>
                    <ul>
                        <li>Untuk mencegah pencemaran limbah, air limbah tambak tidak boleh dibuang ke badan air tawar atau area pertanian.</li>
                    </ul>
                </td>
                <td>-</td>
                <td>-</td>
            </tr>

            {{-- 6 - Sosial --}}
            <tr>
                <td class="center bold">6</td>
                <td class="bold">Sosial</td>
                <td>Budidaya udang harus dilakukan dengan cara yang bertanggung jawab secara sosial dan tidak membahayakan mata pencaharian masyarakat sekitar.</td>
                <td>-</td>
                <td>-</td>
            </tr>

            {{-- 6.1 Tenaga Kerja --}}
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">6.1 Tenaga Kerja</td>
                <td>
                    <ul>
                        <li>Tidak ada pekerja di bawah usia minimum sesuai peraturan Nasional dan ILO.</li>
                        <li>Pekerja anak (di bawah 15 tahun) tidak boleh bekerja di tambak.</li>
                        <li>Tidak ada kekerasan atau pelecehan terhadap pekerja.</li>
                        <li>Pekerja memiliki kebebasan berserikat.</li>
                        <li>Kesetaraan dan non-diskriminasi.</li>
                        <li>Setiap pekerja berhak menerima pelatihan K3.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li>Dilarang memperkerjakan anak di bawah umur.</li>
                        <li>Tidak ada kerja paksa, perdagangan manusia, atau perbudakan.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan.</li>
                    </ul>
                </td>
            </tr>

            {{-- 6.2 Pengupahan --}}
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">6.2 Pengupahan</td>
                <td>
                    <ul>
                        <li>Semua pekerja resmi dan mendapat upah layak.</li>
                        <li>
                            Sistem pengupahan dengan: <em>(coret yang tidak perlu)</em><br>
                            Bulanan/harian : Rp {{ $data->upah_nominal ?? '................' }} / {{ $data->upah_periode ?? '...........' }}<br>
                            Persentase hasil: Udang {{ $data->persen_udang ?? '...' }}% ({{ ucfirst($data->jenis_udang ?? '...') }});
                            Ikan {{ $data->persen_ikan ?? '...' }}% ({{ ucfirst($data->jenis_ikan ?? '...') }})<br>
                            Lainnya: {{ $data->lainnya ?? '.............................................................' }}
                        </li>
                        <li>Sistem pinjaman disepakati antar pemberi dan penerima kerja dalam dokumen terpisah.</li>
                        <li>Pekerja mendapat Jaminan Kesehatan.</li>
                        <li>Tidak ada pemotongan hak gaji secara tidak sah.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li>Dilarang tidak membayar upah.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Mayor</i></li>
                        <li>Dilakukan pembinaan.</li>
                        <li>Penangguhan anggota sampai ada perbaikan.</li>
                    </ul>
                </td>
            </tr>

            {{-- 6.3 Komunitas --}}
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">6.3 Komunitas</td>
                <td>
                    <ul>
                        <li>Menghargai masyarakat sekitar tambak dan menjaga akses masyarakat lokal.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li>Tidak boleh ada konflik dengan masyarakat sekitar.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan.</li>
                    </ul>
                </td>
            </tr>

            {{-- 6.4 Training --}}
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">6.4 Training</td>
                <td>
                    <ul>
                        <li>Pekerja diberi kebebasan berorganisasi dan menyampaikan pendapat.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li>Pelarangan berorganisasi atau intimidasi terhadap pekerja.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan.</li>
                    </ul>
                </td>
            </tr>

        </tbody>
    </table>


        {{-- footer --}}
        <div class="footer-bottom">
        <table>
            <tr>
                <td style="width: 33.3%;">Dokumen No:INS.1KK.01.03</td>
                <td style="text-align: center; width: 33.3%;">02 Januari 2023</td>
                <td style="text-align: right" style="width: 33.3%;">Halaman 6 dari 7</td>
            </tr>
        </table>
    </div>
</body>
</html>
