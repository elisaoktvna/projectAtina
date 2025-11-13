<style>
    /* 🎨 CSS KHUSUS UNTUK STEP 6 (versi fix ukuran checkbox) */
    @page {
        margin: 15mm;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        line-height: 1.3;
        margin: 10px;
    }

    .step6-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 6px;
    }

    .step6-table th,
    .step6-table td {
        border: 1px solid #000;
        padding: 4px;
        vertical-align: top;
        font-size: 13px;
    }

    .step6-table th {
        text-align: center;
        background: #f2f2f2;
        font-size: 11px;
    }

    h3 {
        margin: 4px 0;
        font-size: 11px;
    }

    /* 🔘 Simbol bulat kecil */
    .symbol-dot {
        font-family: "DejaVu Sans", sans-serif;
        font-size: 9px;
        margin-right: 4px;
    }

    /* ✅ Checkbox kecil (stabil di DomPDF) */
    .checkbox {
        display: inline-block;
        width: 2.5mm;
        /* ukuran lebih kecil tapi proporsional */
        height: 2.5mm;
        border: 0.3mm solid #000;
        /* garis tipis */
        margin-right: 2mm;
        vertical-align: middle;
        position: relative;
        box-sizing: border-box;
        transform: scale(0.9);
        /* untuk jaga skala di font besar */
    }

    /* posisi centang */
    .checkbox.checked::after {
        content: "";
        position: absolute;
        top: 0.3mm;
        left: 0.8mm;
        width: 1mm;
        height: 2mm;
        border: solid #000;
        border-width: 0 0.3mm 0.3mm 0;
        transform: rotate(45deg);
    }

    .note {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        font-style: normal;
    }

    /* Footer */
    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
        width: 100%;
        font-size: 12px;
    }

    .footer table {
        width: 100%;
        border-collapse: collapse;
    }

    .footer td {
        border: 1px solid black;
        padding: 3px;
        font-size: 12px;
    }

    .text-left {
        text-align: left;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }
</style>


<div>
    <?php
        $budidaya = $draftData['budidaya'] ?? [];
        $panen = $draftData['panen'] ?? [];
    ?>

    
    <strong><span class="symbol-dot">•</span>Budidaya</strong><br>
    <table class="step6-table">
        <tr>
            <td rowspan="2" style="width:30%; vertical-align: top; font-family: 'Times New Roman', Times, serif;">
                <b>Penggunaan air tanah:</b><br>

                
                <div style="margin-top: 2px;">
                    <span style="font-family: DejaVu Sans;">
                        <?php echo (isset($budidaya['air_tanah']) && $budidaya['air_tanah'] == 'air_sumur') ? '&#9745;' : '&#9744;'; ?>

                    </span>
                    <span style="margin-left: 5px;">Air Sumur</span>
                </div>

                
                <?php if(isset($budidaya['air_tanah']) && $budidaya['air_tanah'] == 'air_sumur'): ?>
                    <div style="margin-left: 20px;">

                        
                        <span style="display: inline-block;">
                            <span style="font-family: DejaVu Sans;">
                                
                                <?php echo (isset($budidaya['air_sumur_status']) && $budidaya['air_sumur_status'] == 'ada') ? '&#9745;' : '&#9744;'; ?>

                            </span>
                            <span style="margin-left: 5px;">Ada</span>
                        </span>

                        
                        <span style="display: inline-block; margin-left: 15px;">
                            <span style="font-family: DejaVu Sans;">
                                
                                <?php echo (isset($budidaya['air_sumur_status']) && $budidaya['air_sumur_status'] == 'tidak_ada') ? '&#9745;' : '&#9744;'; ?>

                            </span>
                            <span style="margin-left: 5px;">Tidak Ada</span>
                        </span>
                    </div>
                <?php endif; ?>

                
                <div style="margin-top: 5px;">
                    <span style="font-family: DejaVu Sans;">
                        <?php echo (isset($budidaya['air_tanah']) && $budidaya['air_tanah'] == 'air_sungai') ? '&#9745;' : '&#9744;'; ?>

                    </span>
                    <span style="margin-left: 5px;">Air Sungai</span>
                </div>
            </td>

            <td style="width:35%;">
                <strong>Pompa</strong><br>
                <span class="checkbox <?php echo e(($budidaya['pompa'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                pakai<br>
                <span class="checkbox <?php echo e(($budidaya['pompa'] ?? '') == 'pakai' ? 'checked' : ''); ?>"></span> pakai
                <?php if(!empty($budidaya['catatan_pompa'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_pompa']); ?></span>
                <?php endif; ?>
            </td>
            <td style="width:35%;">
                <strong>Kincir</strong><br>
                <span class="checkbox <?php echo e(($budidaya['kincir'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                pakai<br>
                <span class="checkbox <?php echo e(($budidaya['kincir'] ?? '') == 'pakai' ? 'checked' : ''); ?>"></span> pakai
                <?php if(!empty($budidaya['catatan_kincir'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_kincir']); ?></span>
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <td>
                <strong>Penggunaan pengaman:</strong><br>
                <span class="checkbox <?php echo e(($budidaya['pengaman'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                pakai<br>
                <span class="checkbox <?php echo e(($budidaya['pengaman'] ?? '') == 'pakai' ? 'checked' : ''); ?>"></span> pakai
                <?php if(!empty($budidaya['catatan_pengaman'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_pengaman']); ?></span>
                <?php endif; ?>
            </td>
            <td>
                <strong>Pakan</strong><br>
                <span class="checkbox <?php echo e(($budidaya['pakan'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                pakai<br>
                <span class="checkbox <?php echo e(($budidaya['pakan'] ?? '') == 'pakai' ? 'checked' : ''); ?>"></span> pakai
                <?php if(!empty($budidaya['catatan_pakan'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_pakan']); ?></span>
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <td>
                <strong>Pencatatan penyakit:</strong><br>
                <span class="checkbox <?php echo e(($budidaya['penyakit'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                ada<br>
                <span class="checkbox <?php echo e(($budidaya['penyakit'] ?? '') == 'ada' ? 'checked' : ''); ?>"></span> ada
                pencatatan
                <?php if(!empty($budidaya['catatan_penyakit'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_penyakit']); ?></span>
                <?php endif; ?>
            </td>
            <td>
                <strong>Pencatatan kematian:</strong><br>
                <span class="checkbox <?php echo e(($budidaya['kematian'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                ada<br>
                <span class="checkbox <?php echo e(($budidaya['kematian'] ?? '') == 'ada' ? 'checked' : ''); ?>"></span> ada
                pencatatan
                <?php if(!empty($budidaya['catatan_kematian'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_kematian']); ?></span>
                <?php endif; ?>
            </td>
            <td>
                <strong>Pencatatan lumpur:</strong><br>
                <span class="checkbox <?php echo e(($budidaya['lumpur'] ?? '') == 'tidak' ? 'checked' : ''); ?>"></span> tidak
                ada<br>
                <span class="checkbox <?php echo e(($budidaya['lumpur'] ?? '') == 'ada' ? 'checked' : ''); ?>"></span> ada
                pencatatan
                <?php if(!empty($budidaya['catatan_lumpur'])): ?>
                    <span class="note">Catatan: <?php echo e($budidaya['catatan_lumpur']); ?></span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    
    <strong><span class="symbol-dot">•</span>Panen</strong><br>

    <span style="margin-left: 10px; font-weight: bold;">
        <span style="font-family:'DejaVu Sans';">➤</span> Windu
    </span>
    <span style="font-size: 13px;">(yang sudah dipanen dan rencana)</span>

    
    <?php
        $filteredPanenWindu = collect($panen['panen_windu'] ?? [])->filter(function ($item) {
            return !empty($item['tanggal']);
        })->all();
    ?>

    <table class="step6-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Umur (Hari)</th>
                <th>Total Panen (kg)</th>
                <th>Kedokan No.</th>
                <th>Pembeli</th>
                <th>Keterangan (rencana, kondisi, culik/sisa, dll)</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $filteredPanenWindu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <?php echo e(!empty($item['tanggal'])
                ? \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y')
                : '-'); ?>

                        </td>
                        <td class="text-center"><?php echo e($item['umur'] ?? '-'); ?></td>
                        <td class="text-center"><?php echo e($item['total_panen'] ?? '-'); ?></td>
                        <td class="text-center"><?php echo e($item['kedokan'] ?? '-'); ?></td>
                        <td><?php echo e($item['pembeli'] ?? '-'); ?></td>
                        <td><?php echo e(!empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-'); ?></td>
                    </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <span style="margin-left: 10px; font-weight: bold;">
        <span style="font-family:'DejaVu Sans';">➤</span> Bandeng
    </span>
    <span style="font-size: 13px;">(yang sudah dipanen dan rencana)</span>

    
    <?php
        $filteredPanenBandeng = collect($panen['panen_bandeng'] ?? [])->filter(function ($item) {
            return !empty($item['tanggal']);
        })->all();
    ?>

    <table class="step6-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Umur (Bulan)</th>
                <th>Total Panen (kg)</th>
                <th>Kedokan No.</th>
                <th>Pembeli</th>
                <th>Keterangan (rencana, kondisi, culik/sisa, dll)</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $filteredPanenBandeng; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <?php echo e(!empty($item['tanggal'])
                ? \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y')
                : '-'); ?>

                        </td>
                        <td class="text-center"><?php echo e($item['umur'] ?? '-'); ?></td>
                        <td class="text-center"><?php echo e($item['total_panen'] ?? '-'); ?></td>
                        <td class="text-center"><?php echo e($item['kedokan'] ?? '-'); ?></td>
                        <td><?php echo e($item['pembeli'] ?? '-'); ?></td>
                        <td><?php echo e(!empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-'); ?></td>
                    </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <span style="margin-left: 10px; font-weight: bold;">
        <span style="font-family:'DejaVu Sans';">➤</span> Lain-lain
    </span>
    <span style="font-size: 13px;">(werus, udang putih, resekan, dll)</span>

    
    <?php
        $filteredPanenLain = collect($panen['panen_lain'] ?? [])->filter(function ($item) {
            return !empty($item['tanggal']);
        })->all();
    ?>

    <table class="step6-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Total Panen (kg)</th>
                <th>Pembeli</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $filteredPanenLain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                
                <tr>
                    <td><?php echo e(\Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y')); ?></td>
                    <td><?php echo e($item['jenis'] ?? ''); ?></td>
                    <td class="text-center"><?php echo e($item['total_panen'] ?? ''); ?></td>
                    <td><?php echo e($item['pembeli'] ?? ''); ?></td>
                    <td class="text-center"><?php echo e(ucfirst($item['keterangan'] ?? '-')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <table class="step6-table">
            <tr>
                <td style="width: 33.3%;">INS.I.F.04.00</td>
                <td class="text-center" style="width: 33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width: 33.3%;">Halaman 3 dari 5</td>
            </tr>
        </table>
    </div>
</div><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step6-pdf.blade.php ENDPATH**/ ?>