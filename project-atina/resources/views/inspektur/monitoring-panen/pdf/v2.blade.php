<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG (INSPEKSI RUTIN)</title>
    <style>
        /* CSS untuk Styling Dasar */
        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            margin: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .logo-text {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .logo-text img {
            height: 25px; /* Sesuaikan ukuran logo */
            margin-right: 10px;
        }

        .title {
            font-size: 12pt;
            font-weight: bold;
        }

        .subtitle {
            font-size: 10pt;
            font-weight: normal;
        }

        .disclaimer {
            margin-bottom: 20px;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
        }

        h3 {
            font-size: 11pt;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .section-box {
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 15px;
        }

        /* Styling Form dan Input */
        .form-row {
            display: flex;
            margin-bottom: 5px;
        }

        .form-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding-right: 15px;
        }

        .form-field {
            display: flex;
            align-items: center;
            margin-bottom: 3px;
        }

        .form-label {
            min-width: 150px;
            font-weight: bold;
            display: block;
        }

        input[type="text"], input[type="date"], input[type="time"] {
            border: none;
            border-bottom: 1px dashed #000;
            flex-grow: 1;
            padding: 2px 0;
            margin-left: 5px;
            font-size: 9pt;
        }

        .input-line {
            border-bottom: 1px dashed #000;
            flex-grow: 1;
            margin-left: 5px;
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
        }

        .checkbox-item {
            margin-right: 15px;
            display: flex;
            align-items: center;
        }

        .checkbox-item label {
            font-weight: normal;
            margin-left: 3px;
        }

        .checkbox-item input[type="checkbox"] {
            margin-right: 3px;
        }

        .column-layout {
            display: flex;
            gap: 20px;
            margin-bottom: 10px;
        }

        .col-half {
            flex: 1;
        }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th {
            background-color: #f2f2f2;
            padding: 5px;
            text-align: center;
        }

        td {
            padding: 3px;
            height: 25px;
            vertical-align: top;
        }

        /* Footer */
        .footer {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #000;
            margin-top: 20px;
            padding-top: 5px;
        }
        .footer-right {
            text-align: right;
            line-height: 1.4;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo-text">
            ATINA
        </div>
        <div class="title">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG</div>
        <div class="subtitle">(INSPEKSI RUTIN)</div>
    </div>

    <p class="disclaimer">Dengan menyerahkan laporan ini, inspektur internal/auditor eksternal menegaskan bahwa manajer tambak/penjaga tambak telah memahami dan menyetujui isi laporan ini.</p>

    <h3>1. Detail dari Inspeksi</h3>

    <table>
        <tr>
            <td style="width: 30%;">Reg/Kode Tambak: <div class="input-line"></div></td>
            <td style="width: 30%;">Status Awal: <div class="input-line"></div></td>
            <td style="width: 40%;">Model Inspeksi: <div class="input-line"></div></td>
        </tr>
        <tr>
            <td>Nama Inspektur: <div class="input-line"></div></td>
            <td>Nama Petani & Kode: <div class="input-line"></div></td>
            <td>Tanggal Kunjungan: <div class="input-line"></div></td>
        </tr>
        <tr>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td>Jam Kunjungan: <div class="input-line"></div> s/d <div class="input-line"></div></td>
        </tr>
    </table>

    <div style="margin-bottom: 15px;">
        Orang yang hadir selama inspeksi, Nama: <input type="text" style="width: 35%;"> Jabatan: <input type="text" style="width: 35%;">
    </div>

    <h3>2. Operasional</h3>

    <div class="form-field">
        <span class="form-label" style="min-width: 100px;">Nama Tambak</span>
        <input type="text" style="width: 40%;">
    </div>
    <div class="form-field" style="margin-bottom: 10px;">
        <span class="form-label" style="min-width: 100px;">Kecamatan</span>
        <input type="text" style="width: 30%;">
        <span class="form-label" style="min-width: 50px;">Desa</span>
        <input type="text" style="width: 30%;">
    </div>

    <div class="column-layout">
        <div class="col-half">
            <h4>Nama</h4>
            <div class="checkbox-group" style="flex-direction: column;">
                <div class="form-field" style="margin-bottom: 5px;">
                    <input type="checkbox"><label>Pemilik / Pengelola</label> Sejak: <input type="text" style="width: 100px;">
                </div>
                <div class="form-field" style="margin-bottom: 5px;">
                    <input type="checkbox"><label>Asisten Petani</label> Sejak: <input type="text" style="width: 100px;">
                </div>
                <div class="form-field" style="margin-bottom: 5px;">
                    <input type="checkbox"><label>Penjaga tambak</label> Sejak: <input type="text" style="width: 100px;">
                </div>
            </div>
        </div>
        <div class="col-half">
            <h4>Awal Budidaya:</h4>
            <table style="width: auto;">
                <tr>
                    <td style="border: none;">
                        <div class="checkbox-item"><input type="checkbox"><label>Bisa</label></div>
                        <div class="checkbox-item"><input type="checkbox"><label>Bisa</label></div>
                        <div class="checkbox-item"><input type="checkbox"><label>Bisa</label></div>
                    </td>
                    <td style="border: none;">
                        <div class="checkbox-item"><input type="checkbox"><label>Tidak</label></div>
                        <div class="checkbox-item"><input type="checkbox"><label>Tidak</label></div>
                        <div class="checkbox-item"><input type="checkbox"><label>Tidak</label></div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="column-layout">
        <div class="col-half">
            <h4>Data Lahan</h4>
            <div class="form-field"><input type="checkbox"><label>Total Luas:</label> <input type="text"> Ha</div>
            <div class="form-field"><input type="checkbox"><label>Luas Efektif:</label> <input type="text"> Ha</div>
            <div class="form-field">
                <input type="checkbox"><label>Jumlah Petak:</label> <input type="text" style="flex: 0.5;">
                <input type="checkbox"><label>Tandon:</label> <input type="text" style="flex: 1;">
            </div>
            <div class="form-field">
                <input type="checkbox"><label>Petakan pembagi:</label> <input type="text" style="flex: 1;">
                <input type="checkbox"><label>Lainnya:</label> <input type="text" style="flex: 1;">
            </div>
        </div>
        <div class="col-half">
            <h4>Sistem Pengolahan Lahan</h4>
            <div class="checkbox-group" style="margin-bottom: 5px;">
                <div class="checkbox-item"><input type="checkbox"><label>Milik Pribadi</label></div>
                <div class="checkbox-item"><input type="checkbox"><label>Kolektif/Kerjasama</label></div>
                <div class="checkbox-item"><input type="checkbox"><label>Perusahaan</label></div>
            </div>
            <div class="form-field"><input type="checkbox"><label>Sewa dari:</label> <input type="text" style="flex: 1.5;"> masa sewa sampai: <input type="text" style="flex: 1;"></div>
            <div class="form-field"><input type="checkbox"><label>Legalitas lahan:</label> <input type="text"></div>
            <div class="form-field"><input type="checkbox"><label>Jenis izin yang dimiliki:</label> <input type="text"></div>
            <div class="form-field"><input type="checkbox"><label>Apakah ada pelanggaran hukum terhadap operasional:</label> <input type="text"></div>
        </div>
    </div>

    <h3>‣ Tebar Benih</h3>

    <h4>Windu</h4>
    <table>
        <tr>
            <th rowspan="2" style="width: 10%;">Tanggal</th>
            <th rowspan="2" style="width: 25%;">Tipe & Umur (Hari) Benur/Gelondongan</th>
            <th rowspan="2" style="width: 15%;">Jumlah Tebar</th>
            <th rowspan="2" style="width: 15%;">Petak Tebar</th>
            <th rowspan="2" style="width: 15%;">Asal Beli</th>
            <th style="width: 20%;">Keterangan</th>
        </tr>
        <tr>
            <th>Sudah / Rencana:</th>
        </tr>
        <tr>
            <td><div class="input-line"></div></td>
            <td>PL: <input type="text" style="width: 30%;"> GL: <input type="text" style="width: 30%;"></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td>Baik / Cukup / Kurang / Gagal</td>
        </tr>
        <tr>
            <td><div class="input-line"></div></td>
            <td>Benur/Gelondongan</td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td>Sudah / Rencana:</td>
        </tr>
        <tr>
            <td><div class="input-line"></div></td>
            <td>PL: <input type="text" style="width: 30%;"> GL: <input type="text" style="width: 30%;"></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td>Baik / Cukup / Kurang / Gagal</td>
        </tr>
    </table>

    <h4>Catatan penebaran</h4>
    <div class="form-field" style="margin-bottom: 10px;">
        Asal udang yang ditebar berasal dari pembenihan yang disetujui:
        <div class="checkbox-item"><input type="checkbox"><label>Ya</label></div>
        <div class="checkbox-item"><input type="checkbox"><label>Tidak</label></div>
        Nama/kode: <input type="text" style="flex-grow: 1;">
    </div>
    <div style="margin-bottom: 10px; font-style: italic;">
        (Inspektur melampirkan bukti foto pencatatan dan bukti pembelian benih jika tersedia)
    </div>
    <div class="form-field" style="margin-bottom: 15px;">
        <input type="checkbox"><label>Nota pembelian</label> <input type="text">
    </div>

    <h4>‣ Species lainnya</h4>
    <table>
        <tr>
            <th style="width: 10%;">Tanggal</th>
            <th style="width: 15%;">Tipe & Umur (Hari)</th>
            <th style="width: 15%;">Spesies</th>
            <th style="width: 15%;">Jumlah Tebar</th>
            <th style="width: 10%;">Petak Tebar</th>
            <th style="width: 15%;">Asal Beli</th>
            <th style="width: 20%;">Keterangan Sudah / Rencana:</th>
        </tr>
        <tr>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
        </tr>
        <tr>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
            <td><div class="input-line"></div></td>
        </tr>
    </table>

    <h3>‣ Panen</h3>

    <div class="column-layout">
        <div class="col-half">
            <h4>Pasca Panen</h4>
            <div class="form-field" style="align-items: flex-start; margin-bottom: 10px;">
                <input type="checkbox"><label>Kunjungan pasca panen (jelaskan):</label>
                <div style="flex-grow: 1;">
                    <input type="text" style="width: 100%; margin-bottom: 5px;">
                    <input type="text" style="width: 100%;">
                </div>
            </div>
            <div class="form-field">
                <input type="checkbox"><label>Apakah ada pencatatan hasil panen:</label> <input type="text">
            </div>
        </div>
        <div class="col-half">
            <div style="font-weight: bold; margin-bottom: 5px;">Cara panen yang pernah dilakukan (sebutkan):</div>
            <input type="text" style="width: 100%; margin-bottom: 5px;">
            <input type="text" style="width: 100%; margin-bottom: 5px;">
            <input type="text" style="width: 100%;">
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">
            INS.1.F.06.02
        </div>
        <div class="footer-right">
            1 April 2024<br>
            Halaman 1 dari 3
        </div>
    </div>

</body>
</html>
