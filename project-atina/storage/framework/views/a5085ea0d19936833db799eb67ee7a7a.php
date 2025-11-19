<style>
    /* CSS KHUSUS UNTUK STEP 8 SESUAI CONTOH ANDA */
    @page { margin: 15mm; }
    body { font-family: "Times New Roman", serif; font-size: 12px; line-height: 1.4; }
    .main-box { border: 1px solid #000; padding: 8px; }
    .title { font-weight: bold; margin-bottom: 5px; }
    .canvas-box { min-height: 200px; text-align: center; } /* Tambahkan text-align dan min-height */
    .canvas-box img { max-width: 100%; border: 1px solid #ccc; }
    .divider { border-top: 1px solid #000; margin: 10px 0; }
    .memo-box { border: 1px solid #000; padding: 6px; }
    .memo-header { font-weight: bold; text-align: center; margin-bottom: 4px; }
    .memo-instruction { font-size: 11px; font-style: italic; margin-bottom: 6px; text-align: center; }
    .memo-body { min-height: 150px; padding: 5px; text-align: left; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; }
    .footer table { border-collapse: collapse; width: 100%; }
    .footer td { border: 1px solid #000; padding: 3px; font-size: 10px; }
    .text-right { text-align: right; }
</style>


<div>
    <div class="main-box">
        <div class="title">Gambar Tambak</div>
        <small>
            Sertakan penunjuk arah: posisi gubuk, lahan & tukuan; jumlah pohon di tiap galengan.<br>
            Luas (ha) tiap kedok (GPS) :
        </small>

        <div class="canvas-box">
            <?php if(!empty($draftData['gambar_tambak'])): ?>
                <img src="<?php echo e($draftData['gambar_tambak']); ?>" alt="Gambar Tambak">
            <?php else: ?>
                <p><i>(Belum ada gambar/sketsa)</i></p>
            <?php endif; ?>
        </div>

        <div class="divider"></div>

        <div class="memo-box">
            <div class="memo-header">MEMO LAPORAN</div>
            <div class="memo-instruction">
                Jelaskan menurut anda keadaan pada saat inspeksi tentang:
                <em>Sistem budidaya, reboisasi, pelanggaran, udang (kapasitas, kondisi),
                bandeng (kapasitas, kondisi), rekomendasi, dll.</em>
            </div>
            <hr>
            <div class="memo-body">
                <?php if(!empty($draftData['memo'])): ?>
                    
                    <?php echo nl2br(e($draftData['memo'])); ?>

                <?php else: ?>
                    <p><i>(Belum ada memo laporan)</i></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="footer">
        <table>
            <tr>
                <td style="width: 33.3%;">INS.I.F.04.00</td>
                <td style="text-align: center; width: 33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width: 33.3%;">Halaman 4 dari 5</td>
            </tr>
        </table>
    </div>
</div>

<!-- ==================== HALAMAN LAMPIRAN GAMBAR TAMBAK ==================== -->
<div class="page-break"></div>
<style>
    .lampiran-tambak-title {
        text-align: center;
        font-weight: bold;
        font-size: 16px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }
    .lampiran-tambak-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }
    .lampiran-tambak-container img {
        width: 55%;
        height: 400px;
        object-fit: cover;
        border: 1px solid #000;
        padding: 3px;
    }
</style>

<div class="lampiran-tambak">
    <div class="lampiran-tambak-title">Lampiran Gambar Tambak</div>

    <?php
        // Ambil gambar upload saja (Base64)
        $uploadedImage = $draftData['gambar_tambak_upload_base64'] ?? null;

        // Jika gambar upload banyak (array), ambil maksimal 4
        if (is_array($uploadedImage)) {
            $maxGambarTambak = array_slice($uploadedImage, 0, 4);
        } else {
            // Jika hanya satu gambar
            $maxGambarTambak = !empty($uploadedImage) ? [$uploadedImage] : [];
        }
    ?>

    <div class="lampiran-tambak-container">
        <?php $__empty_1 = true; $__currentLoopData = $maxGambarTambak; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if(!empty($foto)): ?>
                <img src="<?php echo e($foto); ?>" alt="Gambar Tambak">
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-center"><i>Tidak ada foto upload yang diunggah.</i></p>
        <?php endif; ?>
    </div>
</div>



<?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step8-pdf.blade.php ENDPATH**/ ?>