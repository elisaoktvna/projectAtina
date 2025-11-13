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
            style="width: 50%; border-left: none; border-bottom: 1px solid #000; border-top: none; vertical-align: top;">
            Nama tambak : <?php echo e($pond->name_of_farm ?? '-'); ?><br><br>
            Kode tambak : <?php echo e($pond->code ?? '-'); ?>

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
                <small><i><?php echo e($draftData['pemilik_anemer_radio'] ? 'Sebagai ' . ucfirst($draftData['pemilik_anemer_radio']) : ''); ?></i></small>
            </div>
        </td>
    </tr>
</table>


<p class="bold" style="margin-top:10px; margin-bottom: 5px;">2. Operasional</p>
<table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
    <tr>
        <td style="border: none; padding: 4px;">
            Nama tambak: <?php echo e($pond->name_of_farm ?? '-'); ?>

        </td>
        <td style="border: none; padding: 4px;">
            Kecamatan: <?php echo e($draftData['nama_kecamatan'] ?? '-'); ?>

        </td>
        <td style="border: none; padding: 4px;">
            Desa: <?php echo e($pond->village ?? '-'); ?>

        </td>
    </tr>

    <tr>
        <td colspan="3" style="font-family: 'Times New Roman', Times, serif; font-size: 13px;">
            Nama, sejak kapan, dan kemampuan baca tulis dari:<br>
            <table style="width: 100%; border-collapse: collapse; border: none; margin-top: 3px;">
                
                <?php if(($draftData['pemilik_anemer_radio'] ?? '') === 'pengelola'): ?>
                    <tr>
                        <td style="padding: 4px; border: none; width: 40%;">
                            <span style="font-family: DejaVu Sans; font-size: 14px;">&#9745;</span>
                            Pengelola : <?php echo e($draftData['nama_petani'] ?? '-'); ?>

                        </td>
                        <td style="padding: 4px; border: none; width: 25%;">
                            sejak <?php echo e($draftData['sejak_petani'] ?? '-'); ?>

                        </td>
                        <td style="padding: 4px; border: none; width: 35%;">
                            <span style="margin-right: 15px;">
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    <?php echo (isset($draftData['kemampuan_petani']) && $draftData['kemampuan_petani'] == 'bisa') ? '&#9745;' : '&#9744;'; ?>

                                </span> Bisa
                            </span>
                            <span>
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    <?php echo (isset($draftData['kemampuan_petani']) && $draftData['kemampuan_petani'] == 'tidak') ? '&#9745;' : '&#9744;'; ?>

                                </span> Tidak
                            </span>
                        </td>
                    </tr>
                <?php endif; ?>

                
                <?php if(($draftData['pemilik_anemer_radio'] ?? '') === 'anemer'): ?>
                    <tr>
                        <td style="padding: 4px; border: none; width: 40%;">
                            <span style="font-family: DejaVu Sans; font-size: 14px;">&#9745;</span>
                            Anemer : <?php echo e($draftData['nama_anemer'] ?? '-'); ?>

                        </td>
                        <td style="padding: 4px; border: none; width: 25%;">
                            sejak <?php echo e($draftData['sejak_anemer'] ?? '-'); ?>

                        </td>
                        <td style="padding: 4px; border: none; width: 35%;">
                            <span style="margin-right: 15px;">
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    <?php echo (isset($draftData['kemampuan_anemer']) && $draftData['kemampuan_anemer'] == 'bisa') ? '&#9745;' : '&#9744;'; ?>

                                </span> Bisa
                            </span>
                            <span>
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    <?php echo (isset($draftData['kemampuan_anemer']) && $draftData['kemampuan_anemer'] == 'tidak') ? '&#9745;' : '&#9744;'; ?>

                                </span> Tidak
                            </span>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>
        </td>
    </tr>


    <tr>
        <td colspan="3"
            style="font-family: 'Times New Roman', Times, serif; font-size: 14px; padding: 4px; text-align: left; border: none;">
            Pengambil keputusan dalam manajemen lahan:<br>
            <?php
                $keputusan_list = ['pengelola', 'anemer', 'pendega', 'kwintalan'];
                $keputusan_data = $draftData['keputusan'] ?? [];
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
        <td colspan="2">
            <b>Status Lahan:</b><br>
            <?php echo e(($draftData['status_tanah'] ?? '') === 'Lainnya'
    ? ($draftData['status_tanah_lainnya'] ?? '-')
    : ($draftData['status_tanah'] ?? '-')); ?>

            <br><br>
            Cara Pembuktian: <?php echo e(!empty($draftData['pembuktian']) ? implode(', ', $draftData['pembuktian']) : '-'); ?>

            <?php if(!empty($draftData['pembuktian_lain'])): ?> ,&nbsp;<?php echo e($draftData['pembuktian_lain']); ?> <?php endif; ?><br>
            Total Luas Lahan: <?php echo e($draftData['luas'] ?? '-'); ?>&nbsp;&nbsp;&nbsp;&nbsp; ha <br>
            Dibuka Tahun: <?php echo e($draftData['tahun_dibuka'] ?? '-'); ?>

        </td>

        <td>
            <b>Status Pengelolaan Lahan</b><br>
            <?php echo e($draftData['status_kepemilikan'] ?? '-'); ?>

        </td>
    </tr>
    <tr>
        <td>
            <b>Benih</b><br>
            a) Hatchery PL: <?php echo e($draftData['hatchery_pl'] ?? '-'); ?><br>
            b) Gelondongan: <?php echo e($draftData['gelondongan'] ?? '-'); ?><br>
            c) Nener/Gelondongan bandeng: <?php echo e($draftData['nener'] ?? '-'); ?>

        </td>
        <td colspan="2">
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
</div><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step3-pdf.blade.php ENDPATH**/ ?>