<style>
    /* 🎨 CSS KHUSUS UNTUK STEP 9 (Versi Perbaikan Tanpa Garis Atas Footer) */
    @page { margin: 15mm; }

    body {
        font-family: "Times New Roman", serif;
        font-size: 13px;
        line-height: 1.5;
        color: #000;
    }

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
        width: 80px;
        height: auto;
    }
    .header-title {
        text-align: center;
        font-size: 19px;
        font-weight: bold;
    }

    .info-table {
        width: 100%;
        margin: 10px 0;
        border-collapse: collapse;
        font-size: 13px;
    }
    .info-table td {
        padding: 3px 5px;
    }

    .main-box {
        border: 1px solid #000;
        padding: 10px;
        position: relative;
        margin-top: 5px;
    }

    .canvas-img {
        margin-top: 12px;
        max-width: 100%;
        border: 1px solid #ccc;
    }

    .luas-table {
        border-collapse: collapse;
        margin-top: 12px;
        font-size: 13px;
        width: 65%;
    }
    .luas-table td {
        border: 1px solid #000;
        padding: 5px;
    }

    .compass {
        position: absolute;
        top: 10px;
        right: 10px;
    }
    .compass img {
        width: 70px;
        height: auto;
    }

    .footer-icons {
        border: 1px solid #000;
        padding: 8px;
        margin-top: 15px;
        font-size: 13px;
    }
    .footer-icons table {
        width: 100%;
        border-collapse: collapse;
    }
    .footer-icons td {
        padding: 2px 6px;
    }

    .footer-bottom {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
    }
    .footer-bottom table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        border-left: 1px solid #000;
        border-right: 1px solid #000;
        border-bottom: 1px solid #000;
        border-top: none; /* ❌ hilangkan garis atas */
    }
    .footer-bottom td {
        border-left: 1px solid #000;
        border-right: 1px solid #000;
        border-top: none; /* ❌ hilangkan garis atas antar sel */
        border-bottom: 1px solid #000;
        padding: 4px;
    }

    .text-right { text-align: right; }
</style>


<div>
    <table class="header-table">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width: 100px; height: auto;">
            </td>
            <td class="header-title">PETA TAMBAK</td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td width="15%">Nama Tambak</td>
            <td width="35%">: <?php echo e($pond->name_of_farm ?? '-'); ?></td>
            <td width="15%">Reg / Kode</td>
            <td width="35%">: <?php echo e($registration->reg ?? '-'); ?> / <?php echo e($pond->code ?? '-'); ?></td>
        </tr>
        <tr>
            <td>Koordinat Lokasi</td>
            <td>: <?php echo e($draftData['koordinat_lokasi'] ?? '-'); ?></td>
            <td>Total Luas</td>
            <td>: <?php echo e($draftData['total_luas'] ?? $draftData['luas'] ?? '-'); ?> m²</td>
        </tr>
        <tr>
            <td>Update</td>
            <td>: <?php echo e(!empty($draftData['update_date']) ? \Carbon\Carbon::parse($draftData['update_date'])->format('d F Y') : '-'); ?></td>
            <td>Luas Efektif</td>
            <td>: <?php echo e($draftData['luas_efektif'] ?? '-'); ?> m²</td>
        </tr>
    </table>

    <div><b>Gambar Tambak:</b></div>
    <small>
        Sertakan posisi gubuk, pintu air utama & sekunder, nomor dan fungsi petakan; nama lahan tetangga, nama pengelola dan statusnya, lingkungan sekitar (sungai/anak sungai) beserta jarak sepadan (meter).
    </small>

    <div class="main-box">
        <table class="luas-table">
            <tr>
                <td colspan="2" style="font-weight:bold; background-color: #f2f2f2; text-align:center;">Luas per Petak</td>
            </tr>
            <tr>
                <td>Petak 1 : ± <?php echo e($draftData['luas_petak_1'] ?? 0); ?> m²</td>
                <td>Tandon : ± <?php echo e($draftData['luas_tandon'] ?? 0); ?> m²</td>
            </tr>
            <tr>
                <td>Petak 2 : ± <?php echo e($draftData['luas_petak_2'] ?? 0); ?> m²</td>
                <td>Petak Pembagi : ± <?php echo e($draftData['luas_petak_pembagi'] ?? 0); ?> m²</td>
            </tr>
            <tr>
                <td>Petak 3 : ± <?php echo e($draftData['luas_petak_3'] ?? 0); ?> m²</td>
                <td>Jarak Sepadan : ± <?php echo e($draftData['jarak_sepadan'] ?? 0); ?> m</td>
            </tr>
        </table>

        <div class="compass">
            <img src="<?php echo e(public_path('asset/img/mataangin.png')); ?>">
        </div>

        <?php if(!empty($draftData['gambar_peta_tambak'])): ?>
            <div style="margin-top: 18px; text-align:center;">
                <img src="<?php echo e($draftData['gambar_peta_tambak']); ?>" class="canvas-img" alt="Peta Tambak">
            </div>
        <?php endif; ?>
    </div>

    <div class="footer-icons">
        <table>
            <tr>
                <td width="15%">Keterangan:</td>
                <td>: No. Petakan</td>
                <td>: Gubuk</td>
                <td>: Pintu air utama</td>
                <td>: Pintu air sekunder</td>
            </tr>
            <tr>
                <td></td>
                <td>: Gubuk kecil / Canguk</td>
                <td>: Sungai</td>
                <td>: Anak sungai</td>
                <td>: Jarak sepadan</td>
            </tr>
        </table>
    </div>

    <div class="footer-bottom">
        <table>
            <tr>
                <td style="width: 33.3%;">INS.I.F.05.00</td>
                <td style="text-align: center; width: 33.3%;">1 Mei 2020</td>
                <td class="text-right" style="width: 33.3%;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>
</div>
<?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step9-pdf.blade.php ENDPATH**/ ?>