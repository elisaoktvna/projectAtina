 <?php $__env->startSection('content'); ?>
    <style>
        .bullet-line {
            padding-left: 14px;
            text-indent: -8px;
        }
    </style>
    <form action="<?php echo e(route('kesepakatan6.store6')); ?>" method="POST"> <?php echo csrf_field(); ?> <div class="card shadow-sm mb-4">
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
                    <tbody style="font-size:15px;"> <!-- Sub Tahap 5.4 -->
                        <tr>
                            <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                            <td
                                style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                            </td>
                            <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                <div style="margin-top:3px;">
                                    <div class="bullet-line">∎ Untuk mencegah pencemaran limbah, air limbah tambak tidak
                                        boleh dibuang ke badan air tawar atau area pertanian.</div>
                                </div>
            </div>
            </td>
            <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                <div style="margin-top: 3px"> </div>
            </td>
            <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                <div style="margin-top:3px;"> </div>
            </td>
            </tr>

            
            <tr>
                <td
                    style="border-top:1px solid black; border-left:1px solid black; border-right:1px solid black; border-bottom:none; text-align:center; font-weight:bold; font-size:16px; background:#ffffff;">
                    6 </td>
                <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                    Sosial </td>
                <td style="border:1px solid black; font-size:16px; padding:8px; background:#ffffff;"> Budidaya udang harus
                    dilakukan dengan cara yang bertanggung jawab secara sosial, yang tidak membahayakan mata pencaharian
                    para petani udang dan masyarakat. </td>
                <td style="border:1px solid black; font-size:16px; padding:8px; background:#ffffff;"> - </td>
                <td style="border:1px solid black; font-size:16px; padding:8px; background:#ffffff;"> - </td>
            </tr>

            <!-- Sub Tahap 6.1 -->
            <tr>
                <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;"> 6.1
                    Tenaga Kerja </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                    <div class="bullet-line">∎ Tidak ada pekerja dibawah usia minimum sesuai dengan peraturan Nasional dan
                        ILO, pekerja muda (15-18 tahun) boleh bekerja ditambak, dengan catatan: tidak melakukan pekerjaan
                        berat yang membahayakan pekerja, termasuk dengan zat dan bahan kimia berbahaya.</div>
                    <div class="bullet-line">∎ Pekerja anak (dibawah 15 tahun): tidak boleh bekerja ditambak.</div>
                    <div class="bullet-line">∎ Tidak ada kekerasan, pelecehan terhadap pekerja baik secara verbal maupun
                        Tindakan.</div>
                    <div class="bullet-line">∎ Pekerja memiliki kebebasan berserikat.</div>
                    <div class="bullet-line">∎ Kesetaraan dan non-diskriminasi.</div>
                    <div class="bullet-line">∎ Setiap pekerja berhak menerima pelatihan K3.</div>
                </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                    <div class="bullet-line">∎ Dilarang memperkerjakan anak dibawah umur.</div>
                    <div class="bullet-line">∎ Tidak ada kerja paksa, perdagangan manusia atau praktik perbudakan.</div>
                </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;"> Ditemukan
                    pelanggaran yang dilarang: <div style="margin-top:3px;">
                        <div class="bullet-line">∎ <i>Sanksi Kategori Minor</i></div>
                        <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                    </div>
                </td>
            </tr>

            
            <tr>
                <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;"> 6.2
                    Pengupahan </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
        <div class="bullet-line">∎ Semua pekerja resmi dan upah yang layak.</div>
        <div class="bullet-line" style="margin-top: 12px; font-size: 14px; line-height: 1.8;"> <span
                style="font-weight: bold;">∎</span> Sistem pengupahan dengan: <em>(coret yang tidak perlu)</em>
            Bulanan/harian : Rp

            
            <input type="text" name="upah_nominal" id="upah_nominal"
                style="border: none; border-bottom: 1px dotted black; width: 100px; text-align: center;"> /

            
            <input type="text" name="upah_periode" id="upah_periode"
                style="border: none; border-bottom: 1px dotted black; width: 100px; text-align: center;"> <br>

            
            Persentase hasil: udang <input type="text" name="persen_udang"
                style="border: none; border-bottom: 1px dotted black; width: 40px; text-align: center;"> %
            <select name="jenis_udang" style="border: none; border-bottom: 1px dotted black; width: 80px;">
                <option value="bersih">Bersih</option>
                <option value="kotor">Kotor</option>
            </select>; ikan <input type="text" name="persen_ikan"
                style="border: none; border-bottom: 1px dotted black; width: 40px; text-align: center;"> %
            <select name="jenis_ikan" style="border: none; border-bottom: 1px dotted black; width: 80px;">
                <option value="bersih">Bersih</option>
                <option value="kotor">Kotor</option>
            </select> <br> Lainnya: <input type="text" name="lainnya"
                style="border: none; border-bottom: 1px dotted black; width: 70%;">
        </div>
                    <div class="bullet-line">∎ Sistem pinjaman sementara atau dalam waktu tertentu disepakati antar pemberi
                        kerja dan penerima kerja dijelaskan dalam dokumen terpisah.</div>
                    <div class="bullet-line">∎ Pekerja mendapat Jaminan Kesehatan.</div>
                    <div class="bullet-line">∎ Tidak ada pemotongan hak gaji ketika mengundurkan diri atau selama bekerja.
                    </div>
                </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;"> Dilarang tidak
                    membayar upah. </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                    <div style="margin-top:3px;">
                        <div class="bullet-line">∎ <i>Sanksi Kategori Mayor</i></div>
                        <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                        <div class="bullet-line">∎ Penangguhan anggota sampai ada perbaikan pelanggaran.</div>
                    </div>
                </td>
            </tr>

            
            <tr>
                <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;"> 6.1
                    Komunitas </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;"> Menghargai
                    masyarakat sekitar tambak, akses masyarakat lokal tidak terganggu. </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;"> Tidak boleh ada
                    konflik pada masyarakat sekitar.</td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                    <div style="margin-top:3px;">
                        <div class="bullet-line">∎ <i>Sanksi Kategori Minor</i></div>
                        <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                    </div>
                </td>
            </tr>

            
            <tr>
                <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;"> 6.4
                    Training </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;"> Setiap pekerja
                    tambak diberi kebebasan untuk berkelompok dan berorganisasi, dan mendapat kesempatan menyampaikan
                    pendapat. </td>
                <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;"> Pelarangan
                    berorganiasasi, mendapat intimidasi ketika berkelompok. </td>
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
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/kesepakatan-budidaya/step-kesepakatan/kesepakatan6.blade.php ENDPATH**/ ?>