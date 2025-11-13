<?php $__env->startSection('content'); ?>
<form action="<?php echo e(route('kesepakatan2.store2')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <table style="border:1px solid black; border-collapse:collapse; font-size:16px; width:100%;">
                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:18px;">
                    <tr>
                        <th style="border:1px solid black; width:5%;">No</th>
                        <th style="border:1px solid black; width:20%;">TAHAPAN</th>
                        <th style="border:1px solid black; width:30%;">STANDAR</th>
                        <th style="border:1px solid black; width:15%;">DILARANG</th>
                        <th style="border:1px solid black; width:30%;">SANKSI</th>
                    </tr>
                </thead>

                <tbody style="font-size:15px; line-height:1.5;">
                    <!-- Sub Tahap 1.3 -->
                    <tr>
                        <td style="border:1px solid black; text-align:center; background:#ffffff;"></td>

                        <td
                            style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            1.3 Pengendalian Hama
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="padding-left:18px; text-indent:-10px;">
                                <p style="margin:0;">∎ Saponin (berasal dari biji teh)</p>
                                <p style="margin:0;">∎ Tembakau</p>
                                <p style="margin:0;">∎ Tuba</p>
                            </div>
                            <p style="margin-top:5px;">Penggunaan selain bahan di atas harus melalui izin.</p>
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="padding-left:18px; text-indent:-10px;">
                                <p style="margin:0;">∎ Akodan®, Tiodan®, Bristan® dan jenis pestisida lainnya.</p>
                                <p style="margin:0;">∎ Decis®, Pegasus®, dan jenis insektisida lainnya.</p>
                                <p style="margin:0;">∎ Sianida</p>
                                <p style="margin:0;">∎ Bahan kimia sintetis lainnya.</p>
                            </div>
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <p style="margin:0;">Penggunaan bahan yang dilarang:</p>
                            <div style="padding-left:18px; text-indent:-10px;">
                                <p style="margin:0;">∎ Dikeluarkan dari anggota tambak ATINA.</p>
                                <p style="margin:0;">∎ Berlaku pararel produksi².</p>
                            </div>
                            <p style="margin:5px 0 0 0;">Untuk menjadi anggota:</p>
                            <div style="padding-left:18px; text-indent:-10px;">
                                <p style="margin:0;">∎ Sudah melalui 3 siklus¹ berturut-turut tidak menggunakan penunjang
                                    yang dilarang.</p>
                                <p style="margin:0;">∎ Membuat surat pernyataan.</p>
                                <p style="margin:0;">∎ Dilakukan inspeksi awal.</p>
                            </div>
                        </td>
                    </tr>

                    <!-- Tahap 2 -->
                    <tr>
                        <td rowspan="3"
                            style="font-weight:bold; font-size:16px; border:1px solid black; text-align:center; vertical-align:middle;">
                            2</td>
                        <td rowspan="3"
                            style="font-size:16px; border:1px solid black; font-weight:bold; vertical-align:middle; padding:8px;">
                            Penebaran benih
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Budidaya polikultur udang dan ikan. <br>
                            Kepadatan tebar benih menyesuaikan dengan kemampuan lahan
                            masing-masing tambak dengan direkomendasikan kepadatan:
                            <div style="padding-left:18px; text-indent:-10px;">
                                <p style="margin:0;">∎ Windu PL : 3-5 ekor / m²</p>
                                <p style="margin:0;">∎ Windu GL : 2-3 ekor / m²</p>
                                <p style="margin:0;">∎ Bandeng : 1 ekor / 2 m²</p>
                            </div>
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Dilarang menggunakan benih dari alam langsung.
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Penggunaan benih dari alam:<br>
                            <div style="padding-left:18px;">
                                ∎ <i>Sanksi Kategori Mayor</i><br>
                                ∎ Tidak boleh kirim selama 1 siklus¹
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Untuk tambak yang statusnya Ecoshrimp/ASIC, asal benih diketahui.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">-</td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Tidak diketahui asal benih:<br>
                            <div style="padding-left:18px;">
                                ∎ <i>Sanksi Kategori Minor</i><br>
                                ∎ Dilakukan pembinaan
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Untuk tambak yang statusnya WFM, asal benih harus dari pembenihan
                            yang sudah terdaftar di PT. ATINA dengan status WFM.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">-</td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Asal benih bukan dari pembenihan status WFM:<br>
                            <div style="padding-left:18px;">
                                ∎ <i>Sanksi Kategori Mayor</i><br>
                                ∎ Tidak boleh kirim selama 1 siklus¹
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td
                            style="border-top:1px solid black; border-left:1px solid black; border-right:1px solid black;
           border-bottom:none; text-align:center; font-weight:bold; font-size:16px; background:#ffffff;">
                            3
                        </td>
                        <td colspan="4"
                            style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            Masa Budidaya
                        </td>
                    </tr>
<tr>
                        <td rowspan="2"
                            style="font-weight:bold; font-size:16px; border:1px solid black; text-align:center; vertical-align:middle;">
                            </td>
                        <td rowspan="2"
                            style="font-size:16px; border:1px solid black; vertical-align:middle; padding:8px;">
                            3.1. Pengunaan bahan penunjang selama budidaya

                        </td>

<td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Menggunakan bahan-bahan alami bertujuan untuk memperbaiki kualitas air,
                            mempercepat tumbuhnya plankton, alga dan memperkaya pakan alami dalam tambak.
                            Rumput yang tumbuh disekitar area tambak, daun mangrove, rumput dalam air, dan bahan alami yang telah difermentasi dengan baik.
                        </td>

                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Dilarang menggunakan bahan Penunjang dengan merek: <br>
                            Lodan®, Raja Bandeng®, Ursal Cair®, Linex®
                        </td>


                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Penggunaan bahan penunjanng yang dilarang:<br>
                            <div style="padding-left:18px;">
                                ∎ <i>Sanksi Kategori Mayor</i><br>
                                ∎ Dikeluarkan dari anggota tambak ATINA. <br>
                                ∎ Berlaku pararel produksi²
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Bahan penunjang yang di rekomendasikan diantaranya: <br>
                            Calcium Carbonate (CaCO3), Kapur Ca(OH)2, Dolomit CaMg(CO3)2, Zeolit, Molase / Tetes tebu, atau yang mengandung bahan-bahan diatas.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                        Dilarang menggunakan probiotik hasil rekayasa genetik dan tidak mempunyai ijin edar.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Untuk menjadi anggota<br>
                            <div style="padding-left:18px;">
                                ∎ Sudah melalui 3 siklus¹ berturut turut tidak menggunakan penunjang yang dilarang.
                            </div>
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


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/kesepakatan-budidaya/step-kesepakatan/kesepakatan2.blade.php ENDPATH**/ ?>