<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kesepakatan Standar Budidaya - Tahap 3</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 15px 20px;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11px;
            line-height: 1.25;
            color: #000;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid black;
            padding: 4px 6px;
            vertical-align: top;
            word-wrap: break-word;
            font-size: 11px;
        }

        thead th {
            background: #f2f2f2;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }

        ul {
            margin: 0;
            padding-left: 15px;
            font-size: 11px;
        }

        li {
            margin-bottom: 2px;
        }

        .bold {
            font-weight: bold;
        }

        h3 {
            text-align: center;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            line-height: 1.3;
        }

         .footer-bottom { position: fixed; bottom: 10mm; left: 0; right: 0; }
    .footer-bottom table { width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 10px; }
    .footer-bottom td { border: 1px solid #000; padding: 3px; }
    </style>
</head>
<body>
     <table class="header-table" style="border:1px solid black; border-collapse:collapse; width:100%; margin-bottom:6px;">
    <tr>
        <td style="width:18%; text-align:center; vertical-align:middle; border:1px solid black;">
            <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width:70px; height:auto;">
        </td>
        <td style="width:82%; text-align:center; vertical-align:middle; border:1px solid black;">
            <div class="title">
                KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU PT. ALTER TRADE INDONESIA <br>
                WILAYAH SIDOARJO
            </div>
        </td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th style="width:4%;">No</th>
            <th style="width:15%;">TAHAPAN</th>
            <th style="width:30%;">STANDAR</th>
            <th style="width:18%;">DILARANG</th>
            <th style="width:33%;">SANKSI</th>
        </tr>
    </thead>

    <tbody>
        {{-- Tahap 3.1 --}}
        <tr>
            <td style="text-align:center;"></td>
            <td class="bold"></td>
            <td>
                Probiotik dengan nama organism yang jelas, misalnya: Rica®, EM4®, Petrofish®, Boster®, Pertrogrow®, Bio Elbe®.
                Apabila ada penggunaan bahan penunjang diluar yang telah ditentukan harus memberitahukan sebelumnya penggunaan dan seijin Manajer Inspektur PT. ATINA.
            </td>
            <td style="text-align:center;">-</td>
            <td>
                <ul>
                    <li>Membuat surat pernyataan.</li>
                    <li>Dilakukan inspeksi awal.</li>
                </ul>
            </td>
        </tr>

        {{-- Tahap 3.2 --}}
        <tr>
            <td style="text-align:center;"></td>
            <td class="bold">3.2. Sumber Pakan</td>
            <td>
                <ul>
                    <li>Tidak ada pakan buatan tambahan.</li>
                    {{-- tidak ada pakan buatan tambahan --}}
                    <li>Pakan alami yang tumbuh ditambak.</li>
                </ul>
            </td>
            <td>Dilarang menggunakan pakan buatan.</td>
            <td>
                Penggunaan bahan penunjang yang dilarang:
                <ul>
                    <li><i>Sanksi Kategori Mayor</i></li>
                    <li>Dikeluarkan dari anggota tambak ATINA.</li>
                    <li>Berlaku pararel produksi².</li>
                </ul>
                Untuk menjadi anggota kembali:
                <ul>
                    <li>Sudah melalui 2 siklus¹ berturut-turut tidak menggunakan penunjang yang dilarang.</li>
                    <li>Membuat surat pernyataan.</li>
                    <li>Dilakukan inspeksi awal.</li>
                </ul>
            </td>
        </tr>

        {{-- Tahap 3.3 --}}
        <tr>
            <td style="text-align:center;"></td>
            <td class="bold">3.3. Pasokan Oksigen</td>
            <td>
                <ul>
                    <li>Pasokan oksigen secara alami dari budidaya polikultur udang dan ikan.</li>
                    <li>Pada waktu yang diperlukan diperbolehkan menggunakan peralatan tetapi tidak digunakan secara terus menerus.</li>
                </ul>
            </td>
            <td>
                Dilarang menggunakan kincir atau peralatan lain untuk menambah kadar oksigen secara terus menerus.
            </td>
            <td>
                Tidak mematuhi standar:
                <ul>
                    <li><i>Sanksi Kategori Minor</i></li>
                    <li>Dilakukan pembinaan</li>
                    <li>Tetap menjadi anggota</li>
                </ul>
            </td>
        </tr>

        {{-- Tahap 3.4 --}}
        <tr>
            <td class="bold" style="text-align:center;">3.4</td>
            <td colspan="4" class="bold">Manajemen Kesehatan Udang</td>
        </tr>

        {{-- Sub Tahap 3.4.1 --}}
        <tr>
            <td style="text-align:center;"></td>
            <td class="bold">3.4.1 Pencegahan Penyakit</td>
            <td>
                <ul>
                    <li>Pengeringan minimal 1 kali dalam setahun.</li>
                    <li>Budidaya polikultur.</li>
                    <li>Pembasmian hama sebelum tebar benih apabila diperlukan.</li>
                    <li>Penggunaan bahan penunjang untuk penanganan dan pencegahan penyakit dari bahan alami.</li>
                    <li>Petakan tambak disaran memiliki parit (caren) yang lebih dalam (tinggi ±80 cm) dan pelataran dangkal dengan air minimal 50 cm.</li>
                </ul>
            </td>
            <td>Menggunakan antibiotik dan bahan kimia sintetis lainnya.</td>
            <td>
                Penggunaan bahan penunjang yang dilarang:
                <ul>
                    <li><i>Sanksi Kategori Mayor</i></li>
                    <li>Dikeluarkan dari anggota tambak.</li>
                    <li>Berlaku pararel produksi².</li>
                </ul>
                Untuk menjadi anggota kembali:
                <ul>
                    <li>Sudah melalui 3 siklus¹ berturut-turut tidak menggunakan penunjang yang dilarang.</li>
                    <li>Membuat surat pernyataan.</li>
                    <li>Dilakukan inspeksi awal.</li>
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
                <td style="text-align: right" style="width: 33.3%;">Halaman 3 dari 7</td>
            </tr>
        </table>
    </div>
</body>
</html>
