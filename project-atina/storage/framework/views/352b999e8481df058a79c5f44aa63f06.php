<?php $__env->startSection('content'); ?>
<style>
    .bullet-line {
        padding-left: 14px;
        text-indent: -8px;
    }
</style>

<form action="<?php echo e(route('kesepakatan3.store3')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <table style="border:1px solid black; border-collapse:collapse; font-size:16px; width:100%;">
                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:18px;">
                    <tr>
                        <td style="border:1px solid black; width:5%;">No</td>
                        <td style="border:1px solid black; width:20%;">TAHAPAN</td>
                        <td style="border:1px solid black; width:30%;">STANDAR</td>
                        <td style="border:1px solid black; width:15%;">DILARANG</td>
                        <td style="border:1px solid black; width:30%;">SANKSI</td>
                    </tr>
                </thead>

                <tbody style="font-size:15px;">

                    <!-- Sub Tahap 3.1 -->
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;"></td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Probiotik dengan nama organism yang jelas, misalnya: Rica®, EM4®, Petrofish®. Boster®, Pertrogrow®, Bio Elbe®.
                            Apabila ada penggunaan bahan penunjang diluar yang telah ditentukan harus memberitahukan sebelumnya penggunan dan seijin Manajer Inspektur PT. ATINA
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;"></td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Membuat surat pernyataan.</div>
                            <div class="bullet-line">∎ Dilakukan inspeksi awal.</div>
                        </td>
                    </tr>

                    <!-- Sub Tahap 3.2 -->
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            3.2. Sumber Pakan
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Tidak ada pakan buatan tambahan.</div>
                            <div class="bullet-line">∎ Pakan alami yang tumbuh ditambak.</div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Dilarang menggunakan pakan buatan.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Penggunaan bahan penunjang yang dilarang:
                            <div class="bullet-line">∎ <i>Sangsi Kategori Mayor</i></div>
                            <div class="bullet-line">∎ Dikeluarkan dari anggota tambak ATINA.</div>
                            <div class="bullet-line">∎ Berlaku pararel produksi²</div>
                            Untuk menjadi anggota kembali:
                            <div class="bullet-line">∎ Sudah melalui 2 siklus¹ berturut turut tidak menggunakan penunjang yang dilarang.</div>
                            <div class="bullet-line">∎ Membuat surat pernyataan.</div>
                            <div class="bullet-line">∎ Dilakukan inspeksi awal.</div>
                        </td>
                    </tr>

                    <!-- Sub Tahap 3.3 -->
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            3.3. Pasokan Oksigen
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Pasokan oksigen secara alami dari budidaya polikultur udang dan ikan.</div>
                            <div class="bullet-line">∎ Pada waktu yang diperlukan diperbolehkan menggunakan peralatan tetapi tidak digunakan secara terus menerus.</div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Dilarang menggunakan kincir atau peralatan lain untuk menambah kadar oksigen secara terus menerus.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Tidak mematuhi standar:
                            <div class="bullet-line">∎ <i>Sangsi Kategori Minor</i></div>
                            <div class="bullet-line">∎ Dilakukan pembinaan</div>
                            <div class="bullet-line">∎ Tetap menjadi anggota</div>
                        </td>
                    </tr>

                    
                    <tr>
                        <td style="border-top:1px solid black; border-left:1px solid black; border-right:1px solid black; border-bottom:none; text-align:center; font-weight:bold; font-size:16px; background:#ffffff;"></td>
                        <td colspan="4" style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            3.4. Manajemen Kesehatan Udang
                        </td>
                    </tr>

                    <!-- Sub Tahap 3.4.1 -->
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            3.4.1 Pencegahan Penyakit
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Pengeringan minimal 1 kali dalam setahun.</div>
                            <div class="bullet-line">∎ Budidaya polikultur.</div>
                            <div class="bullet-line">∎ Pembasmian hama sebelum tebar benih apabila diperlukan.</div>
                            <div class="bullet-line">∎ Penggunaan bahan penunjang untuk penanganan dan pecegahan penyakit dari bahan alami.</div>
                            <div class="bullet-line">∎ Petakan tambak disaran memiliki parit (caren) yang lebih dalam, yang tingginya sekitar 80 cm dan dataran tinggi dangkal (pelataran) dengan air setinggi minimal 50 cm.</div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Menggunakan antibiotik dan bahan kimia sintetis lainnya.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Penggunaan bahan penunjang yang dilarang:
                            <div class="bullet-line">∎ <i>Sanksi Kategori Mayor.</i></div>
                            <div class="bullet-line">∎ Dikeluarkan dari anggota tambak.</div>
                            <div class="bullet-line">∎ Berlaku pararel produksi².</div>
                            Untuk menjadi anggota kembali:
                            <div class="bullet-line">∎ Sudah melalui 3 siklus¹ berturut turut tidak menggunakan penunjang yang dilarang.</div>
                            <div class="bullet-line">∎ Membuat surat pernyataan.</div>
                            <div class="bullet-line">∎ Dilakukan inspeksi awal.</div>
                        </td>
                    </tr>
                </tbody>
            </table>

            
           <div class="d-flex justify-content-end mt-4 gap-2">
    <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary">
        Kembali
    </a>
    <button type="submit" class="btn btn-primary">
        Lanjut
    </button>
</div>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/kesepakatan-budidaya/step-kesepakatan/kesepakatan3.blade.php ENDPATH**/ ?>