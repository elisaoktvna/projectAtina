<style>
    @page {
        margin: 15mm;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 0;
        line-height: 1.3;
        position: relative;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* =========================
       TABEL UTAMA
    ========================== */
    .step4-table {
        border-collapse: collapse;
        width: 100%;
    }

    .step4-table th,
    .step4-table td {
        border: 1px solid #000;
        padding: 4px;
        vertical-align: top;
    }

    /* =========================
       CHECKBOX CUSTOM
    ========================== */
    .checkbox {
        display: inline-block;
        width: 12px;
        height: 12px;
        border: 1px solid #000;
        margin-right: 4px;
        vertical-align: middle;
        position: relative;
    }

    .checkbox.checked::after {
        content: "✓";
        font-family: "DejaVu Sans", sans-serif;
        font-size: 11px;
        position: absolute;
        top: -1px;
        left: 1px;
    }

    /* =========================
       TABEL DALAM (INNER TABLE)
    ========================== */
    .inner-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-top: 3px;
    }

    .inner-table td {
        border: none;
        padding: 2px 4px;
        vertical-align: middle;
    }

    .left {
        text-align: left;
        width: 38%;
    }

    .center {
        text-align: center;
        width: 24%;
    }

    .right {
        text-align: right;
        width: 38%;
    }

    .row-separator {
        height: 2px;
    }

    /* =========================
       FOOTER SELALU DI BAWAH
    ========================== */
    .content {
        flex: 1;
        padding-bottom: 40px;
        /* jarak dari footer */
    }

    .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #fff;
        padding-top: 3px;
    }

    .footer table {
        width: 100%;
        border-collapse: collapse;
    }

    .footer td {
        font-size: 10px;
        padding: 3px;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }
</style>


<div>
    <table class="step4-table">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width: 100px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                <div style="font-size: 16px; font-weight: bold;">DAFTAR PERTANYAAN AWAL UNTUK<br>TAMBAK BUDIDAYA UDANG
                    WINDU ECOSHRIMP</div>
                <div style="font-size: 14px; font-weight: bold;">– untuk pendega –</div>
            </td>
        </tr>
    </table>

    <p style="font-weight: bold; margin-top:10px; margin-bottom: 5px;">1. Detail dari inspeksi</p>
    <table class="step4-table">
        <tr>
            <td style="width: 33.3%;">
                Nama inspektur & tanda tangan:
                <div style="text-align: center; margin-top: 10px; height: 70px;">
                    <?php if(!empty($draftData['ttd_inspektur_step4'])): ?>
                        <img src="<?php echo e($draftData['ttd_inspektur_step4']); ?>" alt="TTD Inspektur"
                            style="max-height: 70px; width: auto;">
                    <?php endif; ?>
                </div>
                <div style="text-align: center;"><?php echo e($registration->inspector->nama ?? '-'); ?></div>
            </td>

            <td style="width: 33.3%;">
                Tanggal :
                <?php echo e(!empty($draftData['tanggal_step4']) ? \Carbon\Carbon::parse($draftData['tanggal_step4'])->format('d F Y') : '-'); ?><br><br>
                Jam kunjungan : <?php echo e($draftData['jam_mulai_step4'] ?? '-'); ?>&nbsp;s/d
                &nbsp;<?php echo e($draftData['jam_selesai_step4'] ?? '-'); ?>

            </td>

            <td style="width: 33.3%;">
                Nama & tanda tangan pendega yang hadir:
                <div style="text-align: center; margin-top: 10px; height: 70px;">
                    <?php if(!empty($draftData['ttd_pendega_step4'])): ?>
                        <img src="<?php echo e($draftData['ttd_pendega_step4']); ?>" alt="TTD Pendega"
                            style="max-height: 70px; width: auto;">
                    <?php endif; ?>
                </div>
                <div style="text-align: center;"><?php echo e($draftData['nama_pendega'] ?? '-'); ?></div>
            </td>
        </tr>
    </table>

    
    <p style="font-weight: bold; margin-top:10px; margin-bottom: 5px;">2. Operasional</p>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #000; font-size: 13px; line-height: 1.4;">
        <tr style="border-bottom: 1px solid #000;">
            <td
                style="padding: 8px 10px; width: 25%; border: none; border-left: 1px solid #000; vertical-align: middle;">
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

            <td
                style="padding: 8px 10px; width: 35%; border: none; border-right: 1px solid #000; vertical-align: middle;">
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
                   $isPendegaChecked = isset($draftData['centang_pendega']) && $draftData['centang_pendega'] == '1';
                   $isKwintalanChecked = isset($draftData['centang_kwintalan']) && $draftData['centang_kwintalan'] == '1';
                ?>

                
                <?php if($isPendegaChecked): ?>
                    <div style="margin-top: 6px;">
                        <span style="font-family: DejaVu Sans; font-size: 14px;">&#9745;</span>
                        Pendega:<?php echo e($draftData['nama_pendega'] ?? '-'); ?>

                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        sejak:
                        <?php echo e($draftData['sejak_pendega'] ?? '-'); ?>

                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span>
                            <span style="font-family: DejaVu Sans; font-size: 14px;">
                                <?php echo ($draftData['kemampuan_pendega'] ?? '') == 'bisa' ? '&#9745;' : '&#9744;'; ?>

                            </span> Bisa
                        </span>
                        &nbsp;
                        <span>
                            <span style="font-family: DejaVu Sans; font-size: 14px;">
                                <?php echo ($draftData['kemampuan_pendega'] ?? '') == 'tidak' ? '&#9745;' : '&#9744;'; ?>

                            </span> Tidak
                        </span>
                    </div>
                <?php endif; ?>

                
                <?php if($isKwintalanChecked): ?>
                    <div style="margin-top: 6px;">
                        <span style="font-family: DejaVu Sans; font-size: 14px;">&#9745;</span>
                        kwintalan: <?php echo e($draftData['nama_kwintalan'] ?? '-'); ?>

                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        sejak:
                        <?php echo e($draftData['sejak_kwintalan'] ?? '-'); ?>

                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span>
                            <span style="font-family: DejaVu Sans; font-size: 14px;">
                                <?php echo ($draftData['kemampuan_kwintalan'] ?? '') == 'bisa' ? '&#9745;' : '&#9744;'; ?>

                            </span> Bisa
                        </span>
                        &nbsp;
                        <span>
                            <span style="font-family: DejaVu Sans; font-size: 14px;">
                                <?php echo ($draftData['kemampuan_kwintalan'] ?? '') == 'tidak' ? '&#9745;' : '&#9744;'; ?>

                            </span> Tidak
                        </span>
                    </div>
                <?php endif; ?>
            </td>
        </tr>

        
        <tr>
            <td colspan="3" style="font-family: 'Times New Roman', Times, serif;">
                Bagi hasil antara pemilik/penyewa, mandor, pendega, kwintalan<br>

                <div style="margin: 4px 0;">
                    <span style="margin-right: 40px;">dari:&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="font-family: DejaVu Sans;">
                            
                            <?php echo (isset($draftData['pendapatan']) && trim(strtolower($draftData['pendapatan'])) === 'bersih') ? '&#9745;' : '&#9744;'; ?>

                        </span>
                        <span style="margin-left: 5px;">Pendapatan bersih</span>
                    </span>

                    <span>
                        <span style="font-family: DejaVu Sans;">
                            
                            <?php echo (isset($draftData['pendapatan']) && trim(strtolower($draftData['pendapatan'])) === 'kotor') ? '&#9745;' : '&#9744;'; ?>

                        </span>
                        <span style="margin-left: 5px;">Pendapatan kotor</span>
                    </span>
                </div>
                <table
                    style="width: 100%; border: 1px solid #000; border-collapse: collapse; margin-top: 5px; font-size: 13px;">
                    <tr style="background-color: #f2f2f2; text-align: center;">
                        <th style="border: 1px solid #000; padding: 4px; font-weight: normal;"></th>
                        <th style="border: 1px solid #000; padding: 4px; font-weight: normal;">Windu</th>
                        <th style="border: 1px solid #000; padding: 4px; font-weight: normal;">Bandeng</th>
                        <th style="border: 1px solid #000; padding: 4px; font-weight: normal;">Werus</th>
                        <th style="border: 1px solid #000; padding: 4px; font-weight: normal;">Lain-lain</th>
                        <th style="border: 1px solid #000; padding: 4px; font-weight: normal;">Keterangan</th>
                    </tr>

                    <?php
                        $roles = ['pengelola', 'mandor', 'pendega', 'kwintalan'];
                        $hasAnyData = false;
                    ?>

                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $hasData =
                                !empty($draftData[$role . '_windu']) ||
                                !empty($draftData[$role . '_bandeng']) ||
                                !empty($draftData[$role . '_werus']) ||
                                !empty($draftData[$role . '_lain']) ||
                                !empty($draftData[$role . '_ket']);
                        ?>

                        <?php if($hasData): ?>
                            <?php $hasAnyData = true; ?>
                            <tr style="text-align: center;">
                                <td style="border: 1px solid #000; padding: 4px;"><?php echo e(ucfirst($role)); ?></td>
                                <td style="border: 1px solid #000; padding: 4px;"><?php echo e($draftData[$role . '_windu'] ?? '-'); ?></td>
                                <td style="border: 1px solid #000; padding: 4px;"><?php echo e($draftData[$role . '_bandeng'] ?? '-'); ?>

                                </td>
                                <td style="border: 1px solid #000; padding: 4px;"><?php echo e($draftData[$role . '_werus'] ?? '-'); ?></td>
                                <td style="border: 1px solid #000; padding: 4px;"><?php echo e($draftData[$role . '_lain'] ?? '-'); ?></td>
                                <td style="border: 1px solid #000; padding: 4px;"><?php echo e($draftData[$role . '_ket'] ?? '-'); ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if(!$hasAnyData): ?>
                        <tr>
                            <td colspan="6"
                                style="border: 1px solid #000; padding: 6px; text-align: center; font-style: italic; color: #666;">
                                (Data belum diisi)
                            </td>
                        </tr>
                    <?php endif; ?>
                </table>
            </td>
        </tr>

        
        <tr>
            <td style="width: 50%; vertical-align: top; font-family: 'Times New Roman', Times, serif;">
                <b>Data lahan:</b><br>

                
                <span style="font-family: DejaVu Sans;">
                    <?php echo !empty($draftData['luas']) ? '&#9745;' : '&#9744;'; ?>

                </span>
                <span style="margin-left: 5px;">
                    Total Luas: <?php echo e($draftData['luas'] ?? '-'); ?> ha
                </span><br>

                
                <span style="font-family: DejaVu Sans;">
                    <?php echo !empty($draftData['luas_efektif_ha']) ? '&#9745;' : '&#9744;'; ?>

                </span>
                <span style="margin-left: 5px;">
                    Luas Efektif: <?php echo e($draftData['luas_efektif_ha'] ?? '-'); ?> ha
                </span><br>

                
                <span style="font-family: DejaVu Sans;">
                    
                    <?php echo (!empty($draftData['jumlah_kedokan']) || !empty($draftData['jumlah_jalon']) || !empty($draftData['jumlah_gutekan'])) ? '&#9745;' : '&#9744;'; ?>

                </span>
                <span style="margin-left: 5px;">
                    Jumlah Kedokan: <?php echo e($draftData['jumlah_kedokan'] ?? '-'); ?> |
                    Jalon: <?php echo e($draftData['jumlah_jalon'] ?? '-'); ?> |
                    Gutekan: <?php echo e($draftData['jumlah_gutekan'] ?? '-'); ?>

                </span><br>

                
                <span style="font-family: DejaVu Sans;">
                    <?php echo !empty($draftData['lahan_lain_lain']) ? '&#9745;' : '&#9744;'; ?>

                </span>
                <span style="margin-left: 5px;">
                    Lain-lain (apa dan berapa): <?php echo e($draftData['lahan_lain_lain'] ?? '-'); ?>

                </span>
            </td>

            <td colspan="2" style="vertical-align: top; font-family: 'Times New Roman', Times, serif;">
                <b>Sistem budidaya:</b><br>

                
                <?php if(isset($draftData['sistem_budidaya'])): ?>

                    
                    <?php if($draftData['sistem_budidaya'] === 'sekali'): ?>
                        <div style="margin-top: 3px;">
                            <span style="font-family: DejaVu Sans;">&#9745;</span>
                            <span style="margin-left: 5px;">Sekali tebar sekali panen</span>

                            
                            <?php if(!empty($draftData['sistem_budidaya_sekali_ket'])): ?>
                                <br><br>
                                    <b>Keterangan:</b><br> 
                                    <?php echo nl2br(e($draftData['sistem_budidaya_sekali_ket'])); ?>

                            <?php endif; ?>
                        </div>

                    
                    <?php elseif($draftData['sistem_budidaya'] === 'lain'): ?>
                        <div style="margin-top: 3px;">
                            <span style="font-family: DejaVu Sans;">&#9745;</span>
                            <span style="margin-left: 5px;">Lain-lain, jelaskan (pakai no. Kedokan)</span>
                            
                            <?php if(!empty($draftData['sistem_budidaya_lain_ket'])): ?> <br><br>
                                <b>Keterangan:</b><br>
                                 <?php echo nl2br(e($draftData['sistem_budidaya_lain_ket'])); ?>

                            <?php else: ?>
                                <br>
                                    <b>Penjelasan:</b> [Keterangan Kosong]
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    
                    <div style="margin-top: 3px;">[Sistem Budidaya belum dipilih]</div>
                <?php endif; ?>
            </td>
        </tr>

        
        <tr>
            <td style="vertical-align: top; font-family: 'Times New Roman', Times, serif;">
                <b>Paska Panen:</b><br>

                
                <?php if(!empty($draftData['penanganan_disimpan_sementara'])): ?>
                    <div style="margin-top: 3px;">
                        <span style="font-family: DejaVu Sans;">&#9745;</span>
                        <span style="margin-left: 5px;">Disimpan sementara di box (bagaimana dan berapa lama)</span><br>
                        <span><br>
                            <?php if(!empty($draftData['penanganan_disimpan_sementara_ket'])): ?>
                                <b>Keterangan:</b><br>
                                <?php echo nl2br(e($draftData['penanganan_disimpan_sementara_ket'])); ?>

                            <?php endif; ?>
                    </div>
                <?php endif; ?>

                
                <?php if(!empty($draftData['penanganan_langsung_gudang'])): ?>
                    <div style="margin-top: 5px;">
                        <span style="font-family: DejaVu Sans;">&#9745;</span>
                        <span style="margin-left: 5px;">
                            Langsung dibawa ke gudang (bagaimana dan berapa lama perjalanannya, bagaimana cara penanganan
                            dalam jumlah kecil)
                        </span><br><br>
                        <?php if(!empty($draftData['penanganan_langsung_gudang_ket'])): ?>
                            <b>Keterangan:</b><br>
                            <?php echo nl2br(e($draftData['penanganan_langsung_gudang_ket'])); ?>

                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </td>

            <td colspan="2" style="vertical-align: top; font-family: 'Times New Roman', Times, serif;">
                <b>Paska Panen:</b><br>
                <?php echo e(!empty($draftData['cara_panen']) ? implode(', ', array_map('ucfirst', $draftData['cara_panen'])) : '-'); ?>

                <?php if(!empty($draftData['cara_panen_lain'])): ?>
                    , <?php echo e($draftData['cara_panen_lain']); ?>

                <?php endif; ?>
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="step4-table" width="100%">
            <tr>
                <td style="padding: 3px; font-size: 10px;">INS.I.F.01.00</td>
                <td class="text-center" style="padding: 3px; font-size: 10px;">1 Juli 2019</td>
                <td class="text-right" style="padding: 3px; font-size: 10px;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>
</div><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step4-pdf.blade.php ENDPATH**/ ?>