<?php $__env->startSection('content'); ?>
<style>
    .bullet-line {
        padding-left: 14px;
        text-indent: -8px;
    }
</style>

<form action="<?php echo e(route('kesepakatan5.store5')); ?>" method="POST">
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

                    <!-- Sub Tahap 4.2 -->
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ Lokasi, peralatan dan penanganan tidak terkontaminasi bahan berbahaya dan jauh dari potensi kontaminasi hewan ternak dan bakteri yang membahayakan.</div>
                                <div class="bullet-line">∎ Hanya udang yang berasal dari tambak anggota dan memenuhi persyaratan dapat diterima.</div>
                                <div class="bullet-line">
                                    ∎ Apabila mempunyai lebih dari 1 unit maka pengiriman harus dipisah tidak boleh dicampur pada saat pengiriman ke PT. ATINA.

                                </div>
                            </div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="margin-top: 3px">
                                <div class="bullet-line">∎ Bahan kimia yang dilarang: Natrium Bisulfit, Natrium Tripolifosfat (STP),
                                     Natrium Metabisulfite, dan Malachite Green, Crystal Violet, dan senyawa Tributyltin (TBT)
                                </div>
                            </div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                <div class="bullet-line">∎ Udang tidak dibeli.</div>
                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                            </div>
                        </td>
                    </tr>

                    
                    <tr>
                        <td style="border-top:1px solid black; border-left:1px solid black; border-right:1px solid black;
                            border-bottom:none; text-align:center; font-weight:bold; font-size:16px; background:#ffffff;">
                            5
                        </td>
                        <td colspan="4" style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            Lingkungan
                        </td>
                    </tr>

                    <!-- Sub Tahap 5.1 -->
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            5.1 Lokasi Tambak
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Lokasi tambak diarea pasang surut air laut.</div>
                            <div class="bullet-line">∎ Memberikan bukti legalitas tanah tambak: Sertifikat/bukti pembayaran pajak/atau surat ijin yang diakui oleh pemerintah.</div>
                            <div class="bullet-line">∎ Ketentuan Lahan Tambak: <br> WFM: Pembuatan/pendirian tambak maksimal tahun 1980.
                                ASIC/Ecoshrimp: Pembuatan/pendirian tambak maksimal tahun 1999 apabila setelahnya harus mempunyai ijin dari pemerintah.</div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Tambak dari hasil alih fungsi hutan mangrove dan dikawasan hutan lindung.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Ditemukan pelanggaran yang dilarang:
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ <i>Sanksi Kategori Krisis</i></div>
                                <div class="bullet-line">∎ Udang tidak dibeli.</div>
                                <div class="bullet-line">∎ Dikeluarkan dari anggota.</div>
                            </div>
                            Apabila pembuatan / berdirinya tambak:
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ Setelah Tahun 1999 dikeluarkan anggota/mempunyai ijin yang sah.</div>
                                <div class="bullet-line">∎ Setelah tahun 1980-1999: ASIC & Ecoshrimp.</div>
                                <div class="bullet-line">∎ Sebelum tahun 1980: WFM.</div>
                            </div>
                        </td>
                    </tr>

                    
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            5.2 Pengelolaan dampak lingkungan
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Petambak berperan aktif dalam pengelolaan lingkungan.</div>
                            <div class="bullet-line">∎ Mempertahankan atau menanam pohon mangrove disekitar area kegiatan budidaya, apabila ada pengurangan wajib mengganti di tempat lain.</div>
                            <div class="bullet-line">∎ 	Tidak membuang air ke lokasi area pertanian.</div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            -
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ <i>Sanksi Kategori Mayor</i></div>
                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                <div class="bullet-line">∎ Penangguhan anggota sampai ada perbaikan pelanggaran.</div>
                            </div>
                        </td>
                    </tr>

                    
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            5.1 Penggunaan air
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            Pengisian air untuk bididaya dari pasang ssurut air laut.
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                        Tidak diperbolehkan menggunakan air sumur dibawah 5 ppt untuk kegiatan budidaya.</td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ <i>Sanksi Kategori Mayor</i></div>
                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                <div class="bullet-line">∎ Ridak menggunakan lagi air sumur untuk keperluan budidaya.</div>
                            </div>
                        </td>
                    </tr>

                    
                    <tr>
                        <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                        <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            5.4 Pembuangan air
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div class="bullet-line">∎ Pertukaran air harian rata-rata per tambak tidak melebihi 10% dari volume tambak, dihitung selama seluruh siklus produksi.</div>
                        </td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">-</td>
                        <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                            <div style="margin-top:3px;">
                                <div class="bullet-line">∎ <i>Sanksi Kategori Minor</i></div>
                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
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
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/kesepakatan-budidaya/step-kesepakatan/kesepakatan5.blade.php ENDPATH**/ ?>