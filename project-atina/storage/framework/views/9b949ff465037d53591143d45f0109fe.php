<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <title>Monitoring Panen - PT. Alter Trade Indonesia (Revisi Final)</title>
    <style>
        /* --- CSS UMUM --- */
        body {
            font-family: "Times New Roman", serif;
            font-size: 10pt;
            margin: 10px 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            table-layout: fixed;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: top;
            word-wrap: break-word;
            white-space: normal;
        }

        .no-border {
            border: none !important;
        }

        /* --- STYLING HEADER (BAGIAN YANG DIMODIFIKASI) --- */
        .header-logo-cell {
            width: 25%;
            text-align: center;
            padding: 0;
            /* border-right: none; <--- BARIS INI DIHAPUS */
        }

        .header-title-cell {
            width: 75%;
            text-align: center;
            vertical-align: middle;
            /* border-left: none; <--- BARIS INI DIHAPUS */
        }

        .header-title {
            font-size: 20pt;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }

        .sub-title {
            font-size: 11pt;
            font-style: italic;
            margin: 0;
            padding: 0;
        }

        .logo-box {
            height: 60px;
            line-height: 60px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* --- STYLING TANDA TANGAN (TTD) --- */
        .ttd-header {
            padding: 4px 5px;
            border-bottom: 1px solid #000;
            text-align: center;
            font-weight: bold;
        }

        .ttd-box {
            height: 75px;
            text-align: center;
            padding-top: 5px;
        }

        /* --- STYLING DATA PER BARIS (Flexbox untuk pelurusan tanpa garis vertikal & dengan jarak) --- */
        .bordered-flex-row {
            display: flex;
            /* Mengaktifkan Flexbox untuk pelurusan */
            justify-content: space-between;
            align-items: center;
            padding: 6px 5px;
        }

        .flex-item-33 {
            width: 33.33%;
            /* Untuk tiga kolom data per baris */
            flex-shrink: 0;
            padding-right: 80px;
            /* Menambah jarak horizontal */
        }

        .flex-item-22 {
            width: 33.33%;
            /* Untuk tiga kolom data per baris */
            flex-shrink: 0;
            padding-right: 60px;
            /* Menambah jarak horizontal */
        }

        .flex-item-50 {
            width: 50%;
            /* Untuk dua kolom data per baris */
            flex-shrink: 0;
            padding-right: 180px;
            /* Menambah jarak horizontal */
        }

        /* Item terakhir tidak perlu padding kanan agar tidak melebihi batas */
        .bordered-flex-row span:last-child {
            padding-right: 0;
        }

        /* --- STYLING SEKSI LAINNYA --- */
        .section-title {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .q-num {
            width: 3%;
            text-align: center;
            vertical-align: top;
        }

        .q-text {
            width: 97%;
            white-space: normal;
            word-wrap: break-word;
            line-height: 1.35;
        }
    </style>
</head>

<body>

    <table>
        <tr>
            <td class="header-logo-cell">
                <div class="logo-box">
                    **[LOGO ATINA]**
                    </div>
                </td>
            <td class="header-title-cell">
                <p class="header-title">MONITORING PANEN</p>
                <p class="sub-title">Untuk Panen Anggota Tambak PT. Alter Trade Indonesia</p>
                </td>
            </tr>
    </table>

    <table>
        <tr>
            <td colspan="4" style="width: 50%;">
                Tanggal : **20 November 2025** &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Periode panen : **PN-2025-25**<br> <br> <br>
                Jam kunjungan : **09:43** s/d **10:43**
                </td>
            <td colspan="2" style="width: 50%;">
                Kunjungan ini:<br>
                <input type="checkbox" checked> diberitahukan sebelumnya<br>
                <input type="checkbox"> tidak diberitahukan
                </td>
            </tr>
        <tr>
            <td colspan="2" style="width: 33.33%; padding: 0;">
                <div class="ttd-box" style="height: 100px; padding: 4px 5px;">
                    <div style="margin-bottom: 5px;">Nama & Tanda tangan Petugas Inspektur</div>
                    
                    <div style="text-align: center;">(**Inspektur**)</div>
                    </div>
                </td>

            <td colspan="2" style="width: 33.33%; padding: 0;">
                <div class="ttd-box" style="height: 100px; padding: 4px 5px;">
                    <div style="margin-bottom: 5px;">Nama & Tanda tangan orang yang hadir waktu
                        Inspektur dan jabatannya</div>
                    
                    <div style="text-align: center;">(**Hadir**)</div>
                    </div>
                </td>
            <td colspan="2" style="width: 33.33%; padding: 4px 5px;">
                Inspeksi terakhir adalah:<br>
                <input type="checkbox" checked> Monitoring panen<br>
                <input type="checkbox"> Inspeksi internal<br>
                <input type="checkbox"> Inspeksi eksternal
                </td>
            </tr>
    </table>

    <table style="margin-top:5px;">
        <tr>
            <td colspan="6" class="bordered-flex-row">
                <span class="flex-item-33">Nama Tambak : **Tambak Tengah**</span>
                <span class="flex-item-33">Reg : **-**</span>
                <span class="flex-item-33">Kode : **BU01**</span>
                </td>
            </tr>
        <tr>
            <td colspan="6" class="bordered-flex-row">
                <span class="flex-item-22">Pengelola &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                    **Sugianto **</span>
                <span class="flex-item-22">Anemer : **Joko**</span>
                <span class="flex-item-22">Pendega : **Fery**</span>
                </td>
            </tr>
        <tr>
            <td colspan="6" class="bordered-flex-row">
                <span class="flex-item-50">Jam kunjungan : **-** s/d **-**</span>
                <span class="flex-item-50">Umur udang saat panen : **90** hari</span>
                </td>
            </tr>
        <tr>
            <td colspan="6" style="padding: 6px 5px;">Kirim ke
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: **PT ATINA**</td>
            </tr>
    </table>

    <table style="margin-top:10px;">
        <tr>
            <td colspan="4" class="section-title">Metode panen</td>
            </tr>
        <tr>
            <td colspan="4">
                Prayang : **5** Prayang/titik &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Sebutkan kalau ada metode lain : **-**
                </td>
            </tr>
        <tr>
            <td colspan="4">Ragah/Jala : **4** Orang</td>
            </tr>
    </table>

    <table style="margin-top:10px;">
        <tr>
            <td colspan="6" class="section-title">Hasil panen dalam 1 periode panen</td>
            </tr>
        <tr>
            <th style="width:5%;">No</th>
            <th style="width:18%;">Tanggal</th>
            <th style="width:17%;">Jumlah panen</th>
            <th style="width:20%;">Size rata-rata</th>
            <th style="width:20%;">Di jual ke</th>
            <th style="width:20%;">Kondisi kualitas udang</th>
            </tr>
        <tr>
            <td>1</td>
            <td>**15/11/2025**</td>
            <td>**125** kg</td>
            <td>**50**</td>
            <td>**PT ABC**</td>
            <td>**Baik**</td>
            </tr>
        <tr>
            <td>2</td>
            <td>**18/11/2025**</td>
            <td>**150** kg</td>
            <td>**45**</td>
            <td>**PT XYZ**</td>
            <td>**Baik**</td>
            </tr>
        <tr>
            <td>3</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

        </tr>
        <tr>
            <td>4</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

        </tr>
        <tr>
            <td>5</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

        </tr>
    </table>

    <table style="margin-top:10px;">
        <tr>
            <td class="q-num">1.</td>
            <td class="q-text">Apakah ada potensi kontaminasi penanganan panen dan pasca panen :<br>**Ya,
                terdapat sisa es yang mencair di area timbang.**</td>
            </tr>
        <tr>
            <td class="q-num">2.</td>
            <td class="q-text">Sebutkan alat yang digunakan untuk proses panen dan pasca panen dan kondisinya
                :<br>**Jala (kondisi baik), timbangan (terkalibrasi), keranjang panen (bersih).**</td>
            </tr>
        <tr>
            <td class="q-num">3.</td>
            <td class="q-text">Apakah petani memahami standar panen dan penanganan pasca panen :<br>**Ya, petani
                sudah familiar dengan SOP, namun perlu peningkatan disiplin kebersihan.**</td>
            </tr>
        <tr>
            <td class="q-num">4.</td>
            <td class="q-text">Proses dan kondisi timbangan :<br>**Timbangan digital dalam kondisi baik, proses
                timbang dilakukan di area teduh. Hasil timbang dicatat rangkap.**</td>
            </tr>
        <tr>
            <td class="q-num">5.</td>
            <td class="q-text">Orang yang hadir pada saat kunjungan :<br>**Sugianto (Pengelola), Joko
                (Anemer).**</td>
            </tr>
        <tr>
            <td class="q-num">6.</td>
            <td class="q-text">Kondisi lingkungan sekitar :<br>**Lingkungan tambak bersih, tidak ada sampah
                plastik atau material kontaminasi di sekitar area panen.**</td>
            </tr>
        <tr>
            <td class="q-num">7.</td>
            <td class="q-text">Kesimpulan (sebutkan hasil temuan, ketidaksesuaian standar dan penggunaan bahan
                penunjang) :<br>**Secara umum sesuai standar. Ketidaksesuaian minor: penempatan sementara keranjang
                sebelum dicuci.**</td>
            </tr>
        <tr>
            <td class="q-num">8.</td>
            <td class="q-text">Penjelasan (Training standar yang disampaikan inspektur) :<br>**Disampaikan
                training singkat mengenai pentingnya mencuci keranjang segera setelah panen selesai dan sebelum
                disimpan.**</td>
            </tr>
    </table>

    <table style="margin-top:15px;">
        <tr>
            <td style="width:20%;">INS.1.F.11.01</td>
            <td style="text-align:center; width:60%;">27 Desember 2024</td>
            <td style="text-align:right; width:20%;">Halaman 1 dari 1</td>
            </tr>
    </table>

</body>

</html>
<?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/pdf/v2.blade.php ENDPATH**/ ?>