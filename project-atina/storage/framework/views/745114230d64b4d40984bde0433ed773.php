
<style>
    @page {
        margin: 15mm;
        size: A4;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 0;
        line-height: 1.3;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    .bordered th,
    .bordered td {
        border: 1px solid #000;
        padding: 4px;
    }

    .no-border td,
    .no-border th {
        border: none !important;
    }

    /* ✅ Hanya satu versi, hindari halaman kosong ganda */
    .page-break {
        page-break-before: always;
    }

    .center {
        text-align: center;
    }

    .right {
        text-align: right;
    }

    .v-top {
        vertical-align: top;
    }

    .dashed {
        border-bottom: 1px dashed #000;
    }

    .footer {
        font-size: 14px;
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
    }
</style>


<div>
    <table class="bordered" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle; border: 1px solid #000;">
                <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width: 100px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle; border: 1px solid #000;">
                <div style="font-size: 16px; font-weight: bold;">FORMULIR PENDAFTARAN TAMBAK</div>
            </td>
        </tr>
    </table>
    <div style="font-size: 12px; margin-top: 5px;">Diisi oleh proyek</div>

    <!-- Tabel Nomor Pendaftaran dan Kode Tambak (sejajar dengan Luas & Kecamatan) -->
    <table class="bordered" style="width: 100%; border: 1px solid #000; border-collapse: collapse; margin-top: 2px;">
        <tr>
            <td style="width: 30%; border: none; padding: 3px 5px;">
                Nomor Pendaftaran
            </td>
            <td style="width: 25%; border: none; padding: 3px 5px;">
                : <?php echo e($registration->reg ?? '-'); ?>

            </td>
            <td style="width: 15%; border: none; padding: 3px 5px;">
                Kode Tambak
            </td>
            <td style="width: 30%; border: none; padding: 3px 5px;">
                : <?php echo e($pond->code ?? '-'); ?>

            </td>
        </tr>
    </table>

    <div style="font-size: 12px; margin-top: 5px;">Diisi oleh petani</div>

    <!-- Tabel Utama Data Petani + Pemakaian + Tanda Tangan dibungkus satu border -->
    <table
        style="width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 13px; line-height: 1.4; margin-top: 4px;">
        <tr>
            <td style="padding: 8px; border: none;">

                <!-- Tabel Data Petani -->
                <table style="width: 100%; border: none; border-collapse: collapse;">
                    <tr>
                        <td style="width: 30%; border: none;">Nama Tambak</td>
                        <td style="border: none;">: <?php echo e($pond->name_of_farm ?? '-'); ?></td>
                        <td style="width: 15%; border: none;">Luas</td>
                        <td style="border: none;">: <?php echo e($draftData['luas'] ?? '-'); ?> &nbsp;&nbsp;&nbsp;Ha</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Kabupaten</td>
                        <td style="border: none;">: <?php echo e($pond->regency->regency_name ?? '-'); ?></td>
                        <td style="border: none;">Kecamatan</td>
                        <td style="border: none;">: <?php echo e($draftData['nama_kecamatan'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Desa</td>
                        <td colspan="3" style="border: none;">: <?php echo e($pond->village->village_name ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Status Kepemilikan</td>
                        <td colspan="3" style="border: none;">: <?php echo e($draftData['status_kepemilikan'] ?? '-'); ?>

                            <?php if(($draftData['status_kepemilikan'] ?? '') === 'Sewa'): ?>
                                (dari : &nbsp;&nbsp;
                                <?php echo e(!empty($draftData['tanggal_sewa_mulai']) ? \Carbon\Carbon::parse($draftData['tanggal_sewa_mulai'])->format('d-m-Y') : '...'); ?>

                                &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;
                                s/d &nbsp;&nbsp;
                                <?php echo e(!empty($draftData['tanggal_sewa_selesai']) ? \Carbon\Carbon::parse($draftData['tanggal_sewa_selesai'])->format('d-m-Y') : '...'); ?>)
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="border: none;">Status Tanah</td>
                        <td colspan="3" style="border: none;">:
                            <?php echo e(($draftData['status_tanah'] ?? '') === 'Lainnya' ? ($draftData['status_tanah_lainnya'] ?? '') : ($draftData['status_tanah'] ?? '-')); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="border: none;">Sejarah Lahan (3 tahun terakhir)</td>
                        <td colspan="3" style="border: none;">: <?php echo e($draftData['sejarah_lahan'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Nama Pemilik / Penyewa / Pengelola</td>
                        <td colspan="3" style="border: none;">: <?php echo e($farmer->name_of_farmer ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Alamat</td>
                        <td colspan="3" style="height: 25px; border: none;">: <?php echo e($farmer->farm_location ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="width: 30%; border: none;">Telepon</td>
                        <td style="border: none;">: <?php echo e($farmer->telephone_number ?? '-'); ?></td>
                        <td style="width: 15%; border: none;">Hp</td>
                        <td style="border: none;">: <?php echo e($draftData['Hp'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Nama Anemer (bila ada)</td>
                        <td colspan="3" style="border: none;">: <?php echo e($farmer->assistant_of_farmer ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Nama Pendega</td>
                        <td colspan="3" style="border: none;">: <?php echo e($farmer->name_of_caretaker ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td style="border: none;">Rencana Panen Terdekat(bulan / tahun)</td>
                        <td style="border: none;">: <?php echo e($draftData['rencana_panen'] ?? '-'); ?></td>
                        <td style="border: none;">Umur Udang</td>
                        <td style="border: none;">: <?php echo e($draftData['umur_udang'] ?? '-'); ?> &nbsp;&nbsp;&nbsp;hari</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Rencana Jual</td>
                        <td colspan="3" style="border: none;">:
                            <?php
                                $rencanaJual = $draftData['rencana_jual'] ?? '';
                                $rencanaJualLainnya = $draftData['rencana_jual_lainnya'] ?? '-';

                                switch ($rencanaJual) {
                                    case 'Lelang':
                                        $rencanaJualText = 'Lelang';
                                        break;
                                    case 'Atina':
                                        $rencanaJualText = 'PT. ALTER TRADE INDONESIA (ATINA)';
                                        break;
                                    case 'dll':
                                        $rencanaJualText = $rencanaJualLainnya ?: '-';
                                        break;
                                    default:
                                        $rencanaJualText = '-';
                                        break;
                                }
                            ?>

                            <?php echo e($rencanaJualText); ?>

                        </td>
                    </tr>

                </table>

                <!-- Tabel Pemakaian -->
                <div style="margin-top: 6px;"></div>
                <!-- Judul di luar tabel -->
                <p style="font-size: 13px; margin-bottom: 4px;">
                    Pemakaian jenis dan berat pupuk, pestisida, kapur dalam 3 tahun terakhir
                </p>
                <!-- Tabel data -->
                <table style="width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 13px;">
                    <tr style="background-color: #f2f2f2; text-align: center; font-weight: bold;">
                        <td style="width: 40%; border: 1px solid #000; padding: 4px;">Jenis</td>
                        <td style="width: 25%; border: 1px solid #000; padding: 4px;">Jumlah</td>
                        <td style="width: 35%; border: 1px solid #000; padding: 4px;">Bulan/Tahun</td>
                    </tr>

                    <?php
                        $pemakaian = [];
                        if (isset($draftData['jenis[]'])) {
                            foreach ($draftData['jenis[]'] as $index => $jenis) {
                                if (!empty($jenis) || !empty($draftData['jumlah[]'][$index]) || !empty($draftData['bulan_tahun[]'][$index])) {
                                    $pemakaian[] = [
                                        'jenis' => $jenis,
                                        'jumlah' => $draftData['jumlah[]'][$index] ?? '',
                                        'bulan_tahun' => $draftData['bulan_tahun[]'][$index] ?? '',
                                    ];
                                }
                            }
                        }
                    ?>

                    <?php if(count($pemakaian) > 0): ?>
                        <?php $__currentLoopData = $pemakaian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td style="height: 22px; border: 1px solid #000; padding: 4px;"><?php echo e($item['jenis']); ?></td>
                                <td style="text-align: center; border: 1px solid #000; padding: 4px;"><?php echo e($item['jumlah']); ?></td>
                                <td style="text-align: center; border: 1px solid #000; padding: 4px;"><?php echo e($item['bulan_tahun']); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3"
                                style="text-align: center; border: 1px solid #000; padding: 6px; font-style: italic;">
                                Tidak ada data
                            </td>
                        </tr>
                    <?php endif; ?>
                </table>

                <!-- Tanda Tangan & Footer -->
                <div style="margin-top: 10px;">
                    <p style="font-size: 13px; text-align: justify; border: none;">
                        Saya yang bertanda tangan di bawah ini menyatakan bahwa informasi yang saya berikan sesuai
                        dengan kenyataan,
                        <b>mengerti</b> dan <b>sanggup</b> untuk <b>memenuhi persyaratan sebagai petani udang
                            Ecoshrimp.</b>
                        Saya bersedia untuk diinspeksi dan menerima hak koordinasi Proyek Ecoshrimp untuk menentukan dan
                        menilai
                        kelayakan lahan sebagai tambak Ecoshrimp.
                    </p>

                    <table style="width: 100%; border: none; border-collapse: collapse;">
                        <tr>
                            <!-- Kolom kiri -->
                            <td style="width: 70%; vertical-align: bottom; border: none;">
                                Tanggal :
                                <?php echo e(!empty($draftData['tanggal']) ? \Carbon\Carbon::parse($draftData['tanggal'])->format('d F Y') : ''); ?>

                                <br>
                                <p style="margin-top: 4px; font-size: 12px;">* melampirkan foto kopi identitas</p>
                            </td>

                            <!-- Kolom kanan -->
                            <td style="width: 30%; text-align: center; border: none;">
                                Tanda Tangan
                                <div style="height: 60px; margin: 5px 0;">
                                    <?php if(!empty($draftData['ttd'])): ?>
                                        <img src="<?php echo e($draftData['ttd']); ?>" alt="TTD" style="height: 60px; width: auto;">
                                    <?php endif; ?>
                                </div>
                                ( <?php echo e($farmer->name_of_farmer ?? '....................'); ?> )
                            </td>
                        </tr>
                    </table>

                </div>
            </td>
        </tr>
    </table>


    
    <div class="footer">
        <table class="bordered" width="100%">
            <tr>
                <td style="font-size:11px;">INS.I.F.01.00</td>
                <td class="center" style="font-size:11px;">1 Juli 2019</td>
                <td class="right" style="font-size:11px;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>

    
    <div class="page-break"></div>

<style>
    .lampiran-title {
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        margin-top: 20px;
        margin-bottom: 25px;
        page-break-inside: avoid;
    }

    .lampiran-item {
        width: 100%;
        margin-bottom: 25px;
        page-break-inside: avoid;
        text-align: left;
    }

    .lampiran-caption {
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 6px;
        text-align: left;
    }

    .lampiran-img {
        width: 100%;
        max-height: 90mm;
        object-fit: contain;
        border: 1px solid #000;
        padding: 4px;
    }
</style>

<?php
    // Ambil semua lampiran foto identitas
    $attachments = [];
    if (!empty($draftData['form_attachments'])) {
        foreach ($draftData['form_attachments'] as $att) {
            if (!empty($att['base64'])) {
                $attachments[] = $att;
            }
        }
    }
?>

<?php if(count($attachments) > 0): ?>
    <div class="lampiran-title">Lampiran Foto Identitas</div>

    <?php 
        // Maksimal 4 foto per halaman
        $chunks = array_chunk($attachments, 4);
        $totalChunks = count($chunks);

        // Nomor otomatis
        $nomor = 1;
    ?>

    <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunkIndex => $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="<?php echo e($chunkIndex + 1 < $totalChunks ? 'page-break-after: always;' : ''); ?>">

            <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php 
                    $title = Str::headline(str_replace('_', ' ', $attachment['id'] ?? 'Lampiran')); 
                ?>

                <div class="lampiran-item">

                    
                    <div class="lampiran-caption">
                        <?php echo e($nomor); ?>. <?php echo e($title); ?>

                    </div>

                    
                    <img src="<?php echo e($attachment['base64']); ?>" 
                         class="lampiran-img"
                         alt="<?php echo e($title); ?>">

                </div>

                <?php $nomor++; ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step1-pdf.blade.php ENDPATH**/ ?>