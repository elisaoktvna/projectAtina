<style>
    /* Menggabungkan dan menyesuaikan CSS */
    @page {
        margin: 15mm;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 14px;
        /* Ukuran font disesuaikan agar pas dalam satu halaman */
        line-height: 1.3;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid black;
        padding: 4px;
        /* Padding disamakan */
        vertical-align: top;
        font-size: 13px;
    }

    .no-border,
    .no-border td,
    .no-border th {
        border: none !important;
    }

    .center,
    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .bold {
        font-weight: bold;
    }

    /* Style untuk footer */
    .footer {
        position: fixed;
        bottom: -10mm;
        /* Disesuaikan dengan margin page */
        left: 0;
        right: 0;
        width: 100%;
    }

    .footer table {
        width: 100%;
    }

    .footer td {
        padding: 3px;
        font-size: 13px;
    }

    strong[style] {
        font-weight: normal !important;
    }

    /*Halaman Lampiran */
    .page-break {
        page-break-before: always;
    }

    .lampiran-title {
        text-align: center;
        font-weight: bold;
        font-size: 16px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .lampiran-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .lampiran-container img {
        width: 45%;
        height: 250px;
        object-fit: cover;
        border: 1px solid #000;
        padding: 3px;
    }
</style>

<table>
    <tr>
        <td style="width: 20%; text-align: center; vertical-align: middle;">
            
            <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width: 100px; height: auto;">
        </td>
        <td style="width: 80%; text-align: center; vertical-align: middle;">
            <div style="font-size: 16px; font-weight: bold;">DAFTAR PERTANYAAN AWAL UNTUK<br>TAMBAK BUDIDAYA UDANG WINDU
                ECOSHRIMP</div>
            <div style="font-size: 14px; font-weight: bold;">– untuk pengelola –</div>
        </td>
    </tr>
</table>
<br>


<table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
    <tr>
        <td
            style="width: 50%; border-right: none; border-bottom: 1px solid #000; border-top: none; border-left: none; vertical-align: top;">
            <b>(diisi oleh Project/ICS Manager):</b><br><br>
            Nomor pendaftaran :<?php echo e($registration->reg ?? '-'); ?>

        </td>
        <td
            style="width: 50%; border-left: none; border-bottom: 1px solid #000; border-top: none; vertical-align: top; line-height: 1.6;">
            <span style="display: inline-block; width: 90px;">Nama tambak</span> :
            <?php echo e($pond->name_of_farm ?? '-'); ?><br><br>
            <span style="display: inline-block; width: 90px;">Kode tambak</span> : <?php echo e($pond->code ?? '-'); ?>

        </td>
    </tr>
</table>

<p class="bold" style="margin-top:13px; margin-bottom: 5px;">1. Detail dari inspeksi</p>
<table>
    <tr>
        <td style="width: 33.3%; height: 120px; text-align:left; position:relative;">
            Nama inspektur & tanda tangan:
            <div class="text-center" style="margin-top: 8px; margin-bottom: 10px; height: 60px;">
                <?php if(!empty($draftData['ttd_inspektur'])): ?>
                    <img src="<?php echo e($draftData['ttd_inspektur']); ?>" alt="TTD Inspektur"
                        style="max-height: 55px; width: auto; display: block; margin: 0 auto;">
                <?php endif; ?>
            </div>
            <div style="position: absolute; bottom: 4px; left: 0; right: 0;" class="text-center">
                (<?php echo e($registration->inspector->nama ?? '-'); ?>)
            </div>
        </td>

        <td style="width: 33.3%;">
            Tanggal :
            <?php echo e(!empty($draftData['tanggal']) ? \Carbon\Carbon::parse($draftData['tanggal'])->format('d F Y') : '-'); ?><br><br>
            Jam kunjungan : <?php echo e($draftData['jam_mulai'] ?? '-'); ?>&nbsp;&nbsp;&nbsp; s/d
            &nbsp;&nbsp;&nbsp;<?php echo e($draftData['jam_selesai'] ?? '-'); ?>

        </td>

        <td style="width: 33.3%; height: 120px; text-align: left; position: relative; vertical-align: top;">
            Nama & tanda tangan pengelola yang hadir pada waktu inspeksi:
            <div class="text-center" style="margin-top: 10px; height: 70px;">
                <?php if(!empty($draftData['ttd_hadir'])): ?>
                    <img src="<?php echo e($draftData['ttd_hadir']); ?>" alt="TTD Hadir"
                        style="max-height: 60px; width: auto; margin-bottom: 10px;">
                <?php endif; ?>
            </div>
            <div class="text-center" style="margin-top: 5px;">
                (<?php echo e($draftData['nama_petani'] ?? '-'); ?>)<br>
                <small><i><?php echo e(($draftData['pemilik_anemer_radio'] ?? null) ? 'Sebagai ' . ucfirst($draftData['pemilik_anemer_radio']) : ''); ?></i></small>
            </div>
        </td>
    </tr>
</table>


<p class="bold" style="margin-top:10px; margin-bottom: 5px;">2. Operasional</p>
<table style="width: 100%; border-collapse: collapse; border: 1px solid #000; font-size: 13px; line-height: 1.4;">
    <tr style="border-bottom: 1px solid #000;">
        <td style="padding: 8px 10px; width: 25%; border: none; border-left: 1px solid #000; vertical-align: middle;">
            <div style="display: flex; align-items: center;">
                <strong style="width: 110px;">Nama tambak:</strong>
                <span style="flex: 1;"><?php echo e($pond->name_of_farm ?? '-'); ?></span>
            </div>
        </td>

        <td style="padding: 8px 10px; width: 40%; border: none; vertical-align: middle;">
            <div style="display: flex; align-items: center;">
                <strong style="width: 90px;">Kecamatan:</strong>
                <span style="flex: 1;"><?php echo e($draftData['nama_kecamatan'] ?? '-'); ?></span>
            </div>
        </td>

        <td style="padding: 8px 10px; width: 35%; border: none; border-right: 1px solid #000; vertical-align: middle;">
            <div style="display: flex; align-items: center;">
                <strong style="width: 60px;">Desa:</strong>
                <span style="flex: 1;"><?php echo e($pond->village->village_name ?? '-'); ?></span>
            </div>
        </td>
    </tr>

    <tr>
        <td colspan="3" style="border: 1px solid #000; padding: 6px 8px; text-align: left;">
            Nama, sejak kapan, dan kemampuan baca tulis dari:<br>
            <?php
                $isPengelolaChecked = isset($draftData['centang_pengelola']) && $draftData['centang_pengelola'] == '1';
                $isAnemerChecked = isset($draftData['centang_anemer']) && $draftData['centang_anemer'] == '1';

                $isPengelolaDataFilled = !empty($draftData['nama_pengelola']) || !empty($draftData['sejak_pengelola']) || !empty($draftData['kemampuan_pengelola']);
                $isAnemerDataFilled = !empty($draftData['nama_anemer']) || !empty($draftData['sejak_anemer']) || !empty($draftData['kemampuan_anemer']);
            ?>

            
            <?php if($isPengelolaChecked || $isPengelolaDataFilled): ?>
                <div style="margin-top: 6px;">
                    <span style="font-family: DejaVu Sans; font-size: 14px;"><?php echo $isPengelolaChecked ? '&#9745;' : '&#9744;'; ?> </span>
                    Pengelola: <?php echo e($draftData['nama_pengelola'] ?? $draftData['nama_petani'] ?? '_'); ?>

                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    sejak:
                    <?php echo e($draftData['sejak_pengelola'] ?? $draftData['sejak_petani'] ?? '-'); ?>                   
                     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <span>
                        <span style="font-family: DejaVu Sans; font-size: 14px;">
                            <?php echo ($draftData['kemampuan_pengelola'] ?? $draftData['kemampuan_petani'] ?? '') == 'bisa' ? '&#9745;' : '&#9744;'; ?>                        
                        </span> Bisa
                    </span>
                    &nbsp;
                    <span>
                        <span style="font-family: DejaVu Sans; font-size: 14px;">
                            <?php echo ($draftData['kemampuan_pengelola'] ?? $draftData['kemampuan_petani'] ?? '') == 'tidak' ? '&#9745;' : '&#9744;'; ?>                        
                        </span> Tidak
                    </span>
                </div>
            <?php endif; ?>

            
            <?php if($isAnemerChecked || $isAnemerDataFilled): ?>
                <div style="margin-top: 6px;">
                    <span style="font-family: DejaVu Sans; font-size: 14px;"><?php echo $isAnemerChecked ? '&#9745;' : '&#9744;'; ?></span>
                    Anemer: <?php echo e($draftData['nama_anemer'] ?? '-'); ?>

                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    sejak:
                    <?php echo e($draftData['sejak_anemer'] ?? '-'); ?>

                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <span>
                        <span style="font-family: DejaVu Sans; font-size: 14px;">
                            <?php echo ($draftData['kemampuan_anemer'] ?? '') == 'bisa' ? '&#9745;' : '&#9744;'; ?>

                        </span> Bisa
                    </span>
                    &nbsp;
                    <span>
                        <span style="font-family: DejaVu Sans; font-size: 14px;">
                            <?php echo ($draftData['kemampuan_anemer'] ?? '') == 'tidak' ? '&#9745;' : '&#9744;'; ?>

                        </span> Tidak
                    </span>
                </div>
            <?php endif; ?>

            
            <?php if(!$isPengelolaChecked && !$isPengelolaDataFilled && !$isAnemerChecked && !$isAnemerDataFilled): ?>
                <div style="margin-top: 6px;">
                    -
                </div>
            <?php endif; ?>
            
        </td>
    </tr>

    
    <tr>
        <td colspan="3" style="border: 1px solid #000; padding: 6px 8px; text-align: left;">
            Pengambil keputusan dalam manajemen lahan:<br>
            <?php
                $keputusan_list = ['pengelola', 'anemer', 'pendega', 'kwintalan'];
                $keputusan_data = $draftData['keputusan'] ?? [];
                if (is_string($keputusan_data)) {
                    $keputusan_data = json_decode($keputusan_data, true) ?? [];
                }
            ?>

            <?php $__currentLoopData = $keputusan_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keputusan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span style="display: inline-block; margin-right: 15px;">
                    <span style="font-family: DejaVu Sans; font-size: 14px;">
                        <?php echo in_array($keputusan, $keputusan_data) ? '&#9745;' : '&#9744;'; ?>

                    </span> <?php echo e(ucfirst($keputusan)); ?>

                </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </td>
    </tr>

    <tr>
        <!-- Kolom lebih lebar untuk Status Lahan -->
        <td style="border: 1px solid #000; padding: 6px 8px; width: 65%;">
            <b>Status Lahan:</b><br>
            <?php echo e(($draftData['status_tanah'] ?? '') === 'Lainnya'
    ? ($draftData['status_tanah_lainnya'] ?? '-')
    : ($draftData['status_tanah'] ?? '-')); ?>

            <br><br>
            Cara Pembuktian:
            <?php echo e(!empty($draftData['pembuktian']) ? implode(', ', $draftData['pembuktian']) : '-'); ?>

            <?php if(!empty($draftData['pembuktian_lain'])): ?>, <?php echo e($draftData['pembuktian_lain']); ?> <?php endif; ?>
            <br>
            Total Luas Lahan: <?php echo e($draftData['luas'] ?? '-'); ?> ha<br>
            Dibuka Tahun: <?php echo e($draftData['tahun_dibuka'] ?? '-'); ?>

        </td>

        <!-- Kolom lebih sempit untuk Status Pengelolaan -->
        <td colspan="2" style="border: 1px solid #000; padding: 6px 8px; width: 35%;">
            <b>Status Pengelolaan Lahan:</b><br>
            <?php echo e($draftData['status_kepemilikan'] ?? '-'); ?>

        </td>
    </tr>

    <tr>
        <!-- Kolom lebih lebar untuk Benih -->
        <td style="border: 1px solid #000; border-top: none; padding: 6px 8px; vertical-align: top; width: 65%;">
            <b>Benih</b><br>
            Nama suplier yang sering dipakai:<br>
            <div>a) Hatchery PL: <?php echo e($draftData['hatchery_pl'] ?? '-'); ?></div>
            <div>b) Gelondongan: <?php echo e($draftData['gelondongan'] ?? '-'); ?></div>
            <div>c) Nener/Gelondongan bandeng:
                <span style="white-space: nowrap;"><?php echo e($draftData['nener'] ?? '-'); ?></span>
            </div>
        </td>

        <!-- Kolom lebih sempit untuk Penjualan -->
        <td colspan="2"
            style="border: 1px solid #000; border-top: none; padding: 6px 8px; vertical-align: top; width: 35%;">
            <b>Penjualan:</b><br>
            <?php if(($draftData['penjualan'] ?? '') === 'lainnya'): ?>
                <?php echo e(ucfirst($draftData['penjualan_lainnya'] ?? '-')); ?>

            <?php else: ?>
                <?php echo e(ucfirst($draftData['penjualan'] ?? '-')); ?>

            <?php endif; ?>
            <br><br>
            (Jelaskan cara & metode penjualan yang dilakukan):<br>
            <?php echo e($draftData['penjualan_keterangan'] ?? '-'); ?>

        </td>
    </tr>

</table>



<p class="bold" style="margin-top:10px; margin-bottom: 5px;">3. Pencatatan</p>
<table>
    <tr>
        <td>
            a) Apakah pembelian barang seperti benih, kapur,pupuk dicatat?
            <?php echo e(ucfirst($draftData['pencatatan_pembelian'] ?? '?')); ?><br><br>
            Jelaskan bagaimana:&nbsp; <?php echo e($draftData['pencatatan_pembelian_keterangan'] ?? '-'); ?>

        </td>
    </tr>
    <tr>
        <td>
            b) Apakah hasil panen/penjualan dicatat?
            <?php echo e(ucfirst($draftData['pencatatan_penjualan'] ?? '?')); ?><br><br>
            Jelaskan bagaimana: &nbsp;<?php echo e($draftData['pencatatan_penjualan_keterangan'] ?? '-'); ?>

        </td>
    </tr>
</table>

<div class="footer">
    <table>
        <tr>
            <td style="width: 33.3%;">INS.I.F.01.00</td>
            <td style="width: 33.3%;" class="text-center">1 Juli 2019</td>
            <td style="width: 33.3%;" class="text-right">Halaman 1 dari 1</td>
        </tr>
    </table>
</div>

<!-- ==================== HALAMAN LAMPIRAN ==================== -->
<!-- ==================== HALAMAN LAMPIRAN ==================== -->
<div class="page-break"></div>

<style>
    .lampiran {
        margin-top: 25px;
        /* Agar tidak menempel header */
    }

    .lampiran-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 25px;
        margin-top: 10px;
        page-break-inside: avoid;
    }

    .lampiran-row {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 20px;
        page-break-inside: avoid;
    }

    .lampiran-item {
        width: 48%;
        margin-bottom: 25px;
        page-break-inside: avoid;
    }

    .lampiran-caption {
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 6px;
        text-align: left;
        /* Judul di kiri */
    }

    .lampiran-img {
        width: 100%;
        max-height: 190px;
        object-fit: contain;
        border: 1px solid #000;
        padding: 4px;
    }

    .pdf-box {
        width: 100%;
        height: 190px;
        border: 1px solid #000;
        background: #f1f1f1;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
        text-align: center;
    }
</style>

<div class="lampiran">
    <div class="lampiran-title">Lampiran Bukti Pendukung Step 3</div>

    <?php
        $foto_pembelian = [];
        if (!empty($draftData['pencatatan_pembelian_base64'])) {
            $foto_pembelian[] = [
                'base64' => $draftData['pencatatan_pembelian_base64'],
                'caption' => 'Bukti Catatan Pembelian',
                'is_pdf' => false,
            ];
        }

        $foto_penjualan = [];
        if (!empty($draftData['pencatatan_penjualan_base64'])) {
            $foto_penjualan[] = [
                'base64' => $draftData['pencatatan_penjualan_base64'],
                'caption' => 'Bukti Catatan Penjualan',
                'is_pdf' => false,
            ];
        }

        $foto_tambahan = [];
        if (!empty($draftData['pembuktian_step3_attachments'])) {
            $count = 1;
            foreach ($draftData['pembuktian_step3_attachments'] as $att) {
                if (!empty($att['base64'])) {
                    $is_pdf = isset($att['type']) && $att['type'] === 'application/pdf';
                    $foto_tambahan[] = [
                        'base64' => $att['base64'],
                        'caption' => $is_pdf ? "File PDF Bukti Tambahan" : "Foto Cara Pembuktian",
                        'is_pdf' => $is_pdf,
                    ];
                    $count++;
                }
            }
        }

        // Gabung semua lampiran
        $all_attachments = array_merge($foto_tambahan, $foto_pembelian, $foto_penjualan);

        // Break per 2 item
        $chunks = array_chunk($all_attachments, 2);

        // Pembuat nomor otomatis
        $nomor = 1;
    ?>

    <?php if(empty($all_attachments)): ?>
        <p class="text-center">Tidak ada lampiran bukti yang diunggah untuk Step 3.</p>
    <?php else: ?>
        <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="lampiran-row">

                <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="lampiran-item">

                        
                        <div class="lampiran-caption">
                            <?php echo e($nomor); ?>. <?php echo e($item['caption']); ?>

                        </div>

                        <?php if($item['is_pdf']): ?>
                            <div class="pdf-box">
                                <strong style="color: #d00;">DOKUMEN PDF</strong>
                                <span style="font-size: 12px;">(Tidak dapat ditampilkan)</span>
                            </div>
                        <?php else: ?>
                            <img src="<?php echo e($item['base64']); ?>" class="lampiran-img" alt="<?php echo e($item['caption']); ?>">
                        <?php endif; ?>

                    </div>

                    <?php $nomor++; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>


<!-- ==================== footer lampiran ==================== -->
<div class="footer">
    <table>
        <tr>
            <td style="width: 33.3%;">INS.I.F.01.00</td>
            <td style="width: 33.3%;" class="text-center">1 Juli 2019</td>
            <td style="width: 33.3%;" class="text-right">Halaman 2 dari 2</td>
        </tr>
    </table>
</div><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step3-pdf.blade.php ENDPATH**/ ?>