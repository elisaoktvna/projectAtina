<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monitoring Panen</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 10pt;
            margin: 10px 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse; /* PENTING */
            font-size: 10pt;
            table-layout: fixed;
        }
        td, th {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: top;
            word-wrap: break-word;
            white-space: normal;
        }
        .no-border { border: none !important; }
        .header-title { font-size: 20pt; font-weight: bold; }
        .sub-title { font-size: 11pt; font-style: italic; }
        .section-title {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .check-box { font-family: DejaVu Sans, sans-serif; }
        .line-dot { border-bottom: 1px dotted #000; }
        .ttd-box {
            height: 75px;
            text-align: center;
            border-top: 1px solid #000; /* Border pemisah antara teks judul dan kotak TTD */
            padding-top: 5px;
        }

        /* Tambahan khusus untuk pertanyaan */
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
        <td style="width:25%; text-align:center; border-right: none;">
            <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" alt="Logo ATINA" style="height:55px;">
        </td>
        <td style="text-align:center; border-left: none;">
            <div class="header-title">MONITORING PANEN</div>
            <div class="sub-title">Untuk Panen Anggota Tambak PT. Alter Trade Indonesia</div>
        </td>
    </tr>
</table>

<table>
    <tr>
        <td colspan="2" style="width:40%;">Tanggal : <?php echo e($data['tanggal_kunjungan']); ?></td>

        <td style="width:20%;">Periode panen : <?php echo e($data['periode_panen']); ?></td>

        <td colspan="2" rowspan="2" style="width:20%;">
            Kunjungan ini:<br>
            <?php echo $check($data['kunjungan_type'], 'diberitahukan'); ?> diberitahukan sebelumnya<br>
            <?php echo $check($data['kunjungan_type'], 'tidak_diberitahukan'); ?> tidak diberitahukan
        </td>
    </tr>

    <tr>
        <td style="width:20%;">Jam kunjungan : <?php echo e($data['jam_mulai']); ?> s/d <?php echo e($data['jam_selesai']); ?></td>

        <td colspan="2" style="text-align:center;">Nama & Tanda tangan orang yang hadir waktu Inspektur dan jabatannya</td>
    </tr>

    <tr>
        <td colspan="2" style="padding: 0;">
            <div style="padding: 4px 5px; border-bottom: 1px solid #000;">Nama & Tanda tangan Petugas Inspektur</div>
            <div class="ttd-box" style="border:none; height: 75px;">
                <?php if($data['ttd_inspektur_path']): ?>
                    <img src="<?php echo e($image_helper($data['ttd_inspektur_path'])); ?>" height="65">
                <?php endif; ?>
                <br>(<?php echo e($data['inspektur']); ?>)
            </div>
        </td>

        <td style="padding: 0;">
            <div class="ttd-box" style="border:none; height: 75px;">
                <?php if($data['ttd_hadir_path']): ?>
                    <img src="<?php echo e($image_helper($data['ttd_hadir_path'])); ?>" height="65">
                <?php endif; ?>
                <br>(<?php echo e($data['nama_hadir']); ?>)
            </div>
        </td>

        <td colspan="2">
            Inspeksi terakhir adalah:<br>
            <?php echo $check($data['inspeksi_terakhir'],'monitoring'); ?> Monitoring panen<br>
            <?php echo $check($data['inspeksi_terakhir'],'internal'); ?> Inspeksi internal<br>
            <?php echo $check($data['inspeksi_terakhir'],'eksternal'); ?> Inspeksi eksternal
        </td>
    </tr>
</table>

<table style="margin-top:5px;">
    <tr>
        <td colspan="2" style="width:33.3%;">Nama Tambak : <?php echo e($data['nama_tambak']); ?></td>
        <td colspan="2" style="width:33.3%;">Reg : <?php echo e($data['reg']); ?></td>
        <td colspan="2" style="width:33.3%;">Kode : <?php echo e($data['kode']); ?></td>
    </tr>

    <tr>
        <td colspan="2">Pengelola : <?php echo e($data['pengelola']); ?></td>
        <td colspan="2">Anemer : <?php echo e($data['anemer']); ?></td>
        <td colspan="2">Pendega : <?php echo e($data['pendega']); ?></td>
    </tr>

    <tr>
        <td colspan="3" style="width:50%;">Jam kunjungan : <?php echo e($data['jam_mulai2']); ?> s/d <?php echo e($data['jam_selesai2']); ?></td>
        <td colspan="3" style="width:50%;">Umur udang saat panen : <?php echo e($data['umur_udang']); ?> hari</td>
    </tr>

    <tr>
        <td colspan="6">Kirim ke : <?php echo e($data['kirim_ke']); ?></td>
    </tr>
</table>

<table style="margin-top:10px;">
    <tr>
        <td colspan="4" class="section-title">Metode panen</td>
    </tr>
    <tr>
        <td colspan="2" style="width:50%;">Prayang : <?php echo e($data['prayang']); ?> Prayang/titik</td>
        <td colspan="2" style="width:50%;">Sebutkan kalau ada metode lain : <?php echo e($data['metode_lain']); ?></td>
    </tr>
    <tr>
        <td colspan="4">Ragah/Jala : <?php echo e($data['ragah']); ?> Orang</td>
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

    <?php $row=1; ?>
    <?php $__currentLoopData = $data['hasil_panen_batch']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($row++); ?></td>
        <td><?php echo e($p['tanggal']); ?></td>
        <td><?php echo e($p['jumlah']); ?> kg</td>
        <td><?php echo e($p['size']); ?></td>
        <td><?php echo e($p['dijual']); ?></td>
        <td><?php echo e($p['kondisi'] ?? ''); ?></td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php for($i=$row; $i<=5; $i++): ?>
    <tr>
        <td><?php echo e($i); ?></td>
        <td></td><td></td><td></td><td></td><td></td>
    </tr>
    <?php endfor; ?>
</table>

<table style="margin-top:10px;">
    <tr>
        <td class="q-num">1.</td>
        <td class="q-text">Apakah ada potensi kontaminasi penanganan panen dan pasca panen :<br><?php echo e($data['q1']); ?></td>
    </tr>
    <tr>
        <td class="q-num">2.</td>
        <td class="q-text">Sebutkan alat yang digunakan untuk proses panen dan pasca panen dan kondisinya :<br><?php echo e($data['q2']); ?></td>
    </tr>
    <tr>
        <td class="q-num">3.</td>
        <td class="q-text">Apakah petani memahami standar panen dan penanganan pasca panen :<br><?php echo e($data['q3']); ?></td>
    </tr>
    <tr>
        <td class="q-num">4.</td>
        <td class="q-text">Proses dan kondisi timbangan :<br><?php echo e($data['q4']); ?></td>
    </tr>
    <tr>
        <td class="q-num">5.</td>
        <td class="q-text">Orang yang hadir pada saat kunjungan :<br><?php echo e($data['q5']); ?></td>
    </tr>
    <tr>
        <td class="q-num">6.</td>
        <td class="q-text">Kondisi lingkungan sekitar :<br><?php echo e($data['q6']); ?></td>
    </tr>
    <tr>
        <td class="q-num">7.</td>
        <td class="q-text">Kesimpulan (sebutkan hasil temuan, ketidaksesuaian standar dan penggunaan bahan penunjang) :<br><?php echo e($data['q7']); ?></td>
    </tr>
    <tr>
        <td class="q-num">8.</td>
        <td class="q-text">Penjelasan (Training standar yang disampaikan inspektur) :<br><?php echo e($data['q8']); ?></td>
    </tr>
</table>

<table class="no-border" style="margin-top:15px;">
    <tr>
        <td class="no-border" style="width:20%;">INS.1.F.11.01</td>
        <td class="no-border" style="text-align:center; width:60%;">27 Desember 2024</td>
        <td class="no-border" style="text-align:right; width:20%;">Halaman 1 dari 1</td>
    </tr>
</table>

</body>
</html>
<?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/monitoring-panen/pdf/monitoring_report_v2.blade.php ENDPATH**/ ?>