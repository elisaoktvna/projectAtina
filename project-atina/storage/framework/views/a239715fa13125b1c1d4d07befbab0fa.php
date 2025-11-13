<style>
    /* CSS KHUSUS UNTUK STEP 2 (font Times New Roman) */
    @page {
        margin: 15mm;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 0;
        line-height: 1.3;
    }

    h3,
    h4 {
        margin: 0;
        padding: 0;
        font-family: "Times New Roman", Times, serif;
    }

    .step2-table {
        border-collapse: collapse;
        width: 100%;
        font-family: "Times New Roman", Times, serif;
    }

    .step2-table th,
    .step2-table td {
        border: 1px solid #000;
        padding: 4px;
        font-family: "Times New Roman", Times, serif;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .no-border td {
        border: none !important;
        padding: 2px 4px;
        font-family: "Times New Roman", Times, serif;
    }

    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
        font-size: 13px;
        font-family: "Times New Roman", Times, serif;
    }
</style>


<div>
    <table class="step2-table">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle; border: 1px solid #000;">
                <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width: 100px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle; border: 1px solid #000;">
                <div style="font-size: 16px; font-weight: bold;">PERNYATAAN PETANI ECOSHRIMP</div>
                <div style="font-size: 14px; font-weight: bold;">(Untuk Pengelola)</div>
            </td>
        </tr>
    </table>

    <p style="margin-top: 5px;">Saya yang bertanda tangan di bawah ini menyatakan:</p>

    <table class="no-border" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td width="20%"><b>Nama Tambak</b></td>
            <td>: <?php echo e($draftData['nama_tambak'] ?? '-'); ?></td>

            <td width="15%"><b>Reg/Kode</b></td>
            <td style="width: 25%;">:
                <?php echo e($registration->reg ?? '-'); ?> &nbsp;/&nbsp; <?php echo e($pond->code ?? '-'); ?>

            </td>
        </tr>
        <tr>
            <td><b>Kecamatan</b></td>
            <td>: <?php echo e($draftData['nama_kecamatan'] ?? '-'); ?></td>

            <td><b>Desa</b></td>
            <td>:<?php echo e($draftData['desa'] ?? '-'); ?></td>
        </tr>
        <tr>
            <td><b>Pemilik / Pengelola</b></td>
            <td colspan="3">: <?php echo e($farmer->name_of_farmer ?? '-'); ?></td>
        </tr>
        <tr>
            <td><b>Anemer</b></td>
            <td>: <?php echo e($farmer->assistant_of_farmer ?? '-'); ?></td>

            <td><b>Pendega</b></td>
            <td>: <?php echo e($farmer->name_of_caretaker ?? '-'); ?></td>
        </tr>
    </table>

    <p style="font-family: 'Times New Roman', Times, serif; font-size: 13px;">
        Bahwa dalam proses budidaya udang saya sanggup akan melaksanakan fungsi hubungan sosial kemanusiaan dan
        masyarakat dan administratif yang meliputi sebagai berikut:
        <br>Berilah tanda [ <span style="font-family: 'DejaVu Sans', 'Arial Unicode MS', sans-serif;">&#10003;</span> ] 
        untuk jawaban yang benar pada kolom jawaban.
    </p>
   

    <table class="step2-table">
        <thead>
            <tr class="text-center">
                <th rowspan="2" width="5%">No.</th>
                <th rowspan="2">PENJELASAN</th>
                <th colspan="2">KESANGGUPAN</th>
            </tr>
            <tr class="text-center">
                <th width="10%">Ya</th>
                <th width="10%">Tidak</th>
            </tr>
        </thead>
        <tbody style="font-family: 'Times New Roman', Times, serif; font-size: 14px;">
            <?php
                $pertanyaan = [
                    ['no' => 1, 'teks' => 'Tidak menggunakan tenaga kerja di bawah umur.', 'key' => 'q1'],
                    ['no' => 2, 'teks' => 'Semua tenaga kerja resmi dan menerima upah dengan layak.', 'key' => 'q2'],
                    ['no' => 3, 'teks' => 'Tidak ada diskriminasi dalam bentuk apapun di lingkungan kerja.', 'key' => 'q3'],
                    ['no' => 4, 'teks' => 'Tidak ada kekerasan fisik atau verbal terhadap pekerja.', 'key' => 'q4'],
                    ['no' => 5, 'teks' => 'Pekerja berhak mendapatkan pelatihan K3 dan kebebasan berserikat.', 'key' => 'q5'],
                    ['no' => 6, 'teks' => 'Tidak ada konflik dengan masyarakat sekitar terkait lahan.', 'key' => 'q6'],
                    ['no' => 7, 'teks' => 'Memiliki fungsi administratif untuk pencatatan produksi dan lacak balak.', 'key' => 'q7'],
                ];
            ?>

            <?php $__currentLoopData = $pertanyaan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($p['no']); ?></td>
                    <td><?php echo e($p['teks']); ?></td>
                    <td class="text-center">
                        <?php if(strtolower($draftData[$p['key']] ?? '') === 'ya'): ?>
                            <span style="font-family: 'DejaVu Sans', 'Arial Unicode MS', sans-serif;">&#10003;</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if(strtolower($draftData[$p['key']] ?? '') === 'tidak'): ?>
                            <span style="font-family: 'DejaVu Sans', 'Arial Unicode MS', sans-serif;">&#10003;</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <p style="margin-top: 5px; margin-bottom: 5px;">
        Demikian pernyataan ini saya buat dengan sebenar-benarnya sebagai komitmen kami menjadi anggota tambak Ecoshrimp
        PT. Alter Trade Indonesia.
    </p>

    <table class="no-border" width="100%" style="page-break-inside: avoid; margin-top: 50px;">
        <tr>
            <td width="30%"></td>
            <td width="40%" class="text-center" style="vertical-align: top;">
                <?php echo e($draftData['desa'] ?? '-'); ?>, <?php echo e(now()->format('d F Y')); ?> <br>
                Yang membuat pernyataan,
                <div style="margin-top: 10px; margin-bottom: 5px; height: 80px;">
                    <?php if(!empty($draftData['ttd_step_2'])): ?>
                        <img src="<?php echo e($draftData['ttd_step_2']); ?>" alt="Tanda Tangan"
                            style="max-height: 80px; width: auto; display:block; margin: 0 auto;">
                    <?php endif; ?>
                </div>
                ( <?php echo e($farmer->name_of_farmer ?? '-'); ?> )<br>
                <small>Tanda tangan & nama terang pengelola</small>
            </td>
        </tr>
    </table>
</div>

<div class="footer">
    <table class="step2-table" width="100%">
        <tr>
            <td style="padding: 3px;">INS.I.F.01.00</td>
            <td class="text-center" style="padding: 3px;">1 Juli 2019</td>
            <td class="text-right" style="padding: 3px;">Halaman 1 dari 1</td>
        </tr>
    </table>
</div><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step2-pdf.blade.php ENDPATH**/ ?>