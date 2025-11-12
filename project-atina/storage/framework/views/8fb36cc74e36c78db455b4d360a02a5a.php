<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Tambak</title>
    <style>
        @page { margin: 15mm; size: A4; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12px; margin: 0; line-height: 1.3; }
        table { border-collapse: collapse; width: 100%; }
        .bordered th, .bordered td { border: 1px solid #000; padding: 4px; }
        .no-border td, .no-border th { border: none !important; }
        .page-break { page-break-after: always; }
        .center { text-align: center; }
        .right { text-align: right; }
        .v-top { vertical-align: top; }
        .dashed { border-bottom: 1px dashed #000; }
        .footer { font-size: 9px; position: fixed; bottom: -10mm; left: 0; right: 0; }
    </style>
</head>
<body>

<div>
    <!-- Header -->
    <table class="bordered">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                <img src="logo-atina.png" style="width: 80px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                <div style="font-size: 16px; font-weight: bold;">FORMULIR PENDAFTARAN TAMBAK</div>
            </td>
        </tr>
    </table>

    <!-- Nomor Registrasi -->
    <table class="bordered" style="margin-top: 5px;">
        <tr>
            <td colspan="2" style="border: none; font-size: 11px; padding: 2px;">Diisi oleh Proyek</td>
        </tr>
        <tr>
            <td style="width: 50%;">Nomor Pendaftaran : 12345</td>
            <td style="width: 50%;">Kode Tambak : TMB-001</td>
        </tr>
    </table>

    <div style="font-size: 11px; margin-top: 5px;">Diisi oleh petani</div>

    <!-- Data Petani -->
    <table style="font-size: 12px; line-height: 1.4; margin-top: 4px; border: 1px solid #000; border-collapse: collapse; width: 100%;">
        <tr>
            <td style="width: 30%; border: 1px solid #000;">Nama Tambak</td>
            <td style="border: 1px solid #000;">: Tambak Jaya</td>
            <td style="width: 15%; border: 1px solid #000;">Luas</td>
            <td style="border: 1px solid #000;">: 2 Ha</td>
        </tr>
        <tr>
            <td>Kabupaten</td>
            <td>: Sidoarjo</td>
            <td>Kecamatan</td>
            <td>: Buduran</td>
        </tr>
        <tr>
            <td>Desa</td>
            <td colspan="3">: Sawohan</td>
        </tr>
        <tr>
            <td>Status Kepemilikan</td>
            <td colspan="3">: Sewa (01-01-2023 s/d 01-01-2025)</td>
        </tr>
        <tr>
            <td>Status Tanah</td>
            <td colspan="3">: Pribadi</td>
        </tr>
        <tr>
            <td>Sejarah Lahan (3 thn terakhir)</td>
            <td colspan="3">: Tambak udang</td>
        </tr>
        <tr>
            <td>Nama Pemilik / Pengelola</td>
            <td colspan="3">: Budi Santoso</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td colspan="3" style="height: 25px;">: Jl. Tambak Asri No.10</td>
        </tr>
        <tr>
            <td>Telepon / HP</td>
            <td colspan="3">: 081234567890</td>
        </tr>
        <tr>
            <td>Nama Anemer</td>
            <td colspan="3">: Andi</td>
        </tr>
        <tr>
            <td>Nama Pendega</td>
            <td colspan="3">: Siti</td>
        </tr>
        <tr>
            <td>Rencana Panen Terdekat</td>
            <td>: Januari 2026</td>
            <td>Umur Udang</td>
            <td>: 90 hari</td>
        </tr>
        <tr>
            <td>Rencana Jual</td>
            <td colspan="3">: Pasar Lokal</td>
        </tr>
    </table>

    <!-- Pemakaian -->
    <table class="bordered" style="margin-top: -1px;">
        <tr><td colspan="3" style="font-size: 11px;">Pemakaian jenis dan berat pupuk, pestisida, kapur dalam 3 tahun terakhir</td></tr>
        <tr style="background-color: #f2f2f2; text-align: center;">
            <td style="width: 40%;">Jenis</td>
            <td style="width: 25%;">Jumlah (kg)</td>
            <td style="width: 35%;">Bulan/Tahun</td>
        </tr>
        <tr><td>Kapur</td><td style="text-align: center;">100</td><td style="text-align: center;">01/2024</td></tr>
        <tr><td>Pupuk Urea</td><td style="text-align: center;">50</td><td style="text-align: center;">02/2024</td></tr>
        <tr><td>Pestisida</td><td style="text-align: center;">10</td><td style="text-align: center;">03/2024</td></tr>
        <tr><td></td><td></td><td></td></tr>
    </table>

    <!-- Tanda Tangan -->
    <div style="margin-top: 10px;">
        <p style="font-size: 11px; text-align: justify;">
            Saya yang bertanda tangan dibawah ini menyatakan bahwa informasi yang saya berikan sesuai dengan kenyataan,
            <b>mengerti</b> dan <b>sanggup</b> untuk memenuhi persyaratan sebagai petani udang Ecoshrimp...
        </p>

        <table class="no-border">
            <tr>
                <td style="width: 70%; vertical-align: bottom;">
                    Tanggal : 03 Oktober 2025
                </td>
                <td style="width: 30%; text-align: center;">
                    Tanda Tangan
                    <div style="height: 60px; margin: 5px 0;">
                        <img src="ttd.png" alt="TTD" style="height: 60px; width: auto;">
                    </div>
                    ( Budi Santoso )
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <table class="bordered" width="100%">
            <tr>
                <td style="font-size:11px;">INS.I.F.01.00</td>
                <td class="center" style="font-size:11px;">1 Juli 2019</td>
                <td class="right" style="font-size:11px;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
<?php /**PATH D:\project\projectAtina\project-atina\resources\views/pdfhtml/formulir-1.blade.php ENDPATH**/ ?>