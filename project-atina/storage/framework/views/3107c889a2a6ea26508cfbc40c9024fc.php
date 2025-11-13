<style>
    /* 🎨 CSS KHUSUS UNTUK STEP 7 - Versi Checkbox CSS */
    @page { margin: 15mm; }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 10px;
    }

    .step7-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .step7-table th,
    .step7-table td {
        border: 1px solid #000;
        padding: 5px;
        vertical-align: top;
    }

    .step7-table th {
        text-align: center;
        background: #f2f2f2;
        font-weight: bold;
    }

    h3, strong {
        font-family: "Times New Roman", Times, serif;
        font-size: 12px;
        margin: 6px 0;
    }

    .text-right { text-align: right; }

    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
    }

   .checkbox {
    display: inline-block;
    width: 13px;
    height: 13px;
    border: 1px solid #000;
    margin-right: 5px;
    vertical-align: middle;
    position: relative;
    }

    .checkbox.checked::after {
        content: "";
        position: absolute;
        top: 1px;
        left: 4px;
        width: 3px;
        height: 6px;
        border: solid #000;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

</style>


<div>
    <?php
        function cssCheckbox($value, $array) {
            $checked = in_array($value, (array) ($array ?? [])) ? 'checked' : '';
            return '<span class="checkbox ' . $checked . '"></span>';
        }

        function cssRadio($value, $current) {
            $checked = ($value == ($current ?? '')) ? 'checked' : '';
            return '<span class="checkbox ' . $checked . '"></span>';
        }
    ?>

    
    <strong style="font-size: 13px;">• Pencatatan</strong><p></p>
    <table class="step7-table">
        <tr>
            <td style="width:20%;"><b>Catatan Harian</b></td>
            <td style="width:20%;">Nama orang yang mengisi dan statusnya:<br>
                <?php echo e($draftData['catatan_harian_nama'] ?? '-'); ?></td>
            <td style="width:20%;">
                <?php echo cssCheckbox('baik', $draftData['catatan_harian_status'] ?? []); ?> baik <br>
                <?php echo cssCheckbox('cukup', $draftData['catatan_harian_status'] ?? []); ?> cukup <br>
                <?php echo cssCheckbox('kurang', $draftData['catatan_harian_status'] ?? []); ?> kurang <br>
                <?php echo cssCheckbox('tidak ada', $draftData['catatan_harian_status'] ?? []); ?> tidak ada
            </td>
            <td style="width:40%;">Keterangan:<br><?php echo e($draftData['catatan_harian_keterangan'] ?? '-'); ?></td>
        </tr>

        <tr>
            <td><b>Kegiatan Harian</b></td>
            <td>Nama orang yang mengisi dan statusnya:<br>
                <?php echo e($draftData['kegiatan_harian_nama'] ?? '-'); ?></td>
            <td>
                <?php echo cssCheckbox('baik', $draftData['kegiatan_harian_status'] ?? []); ?> baik <br>
                <?php echo cssCheckbox('cukup', $draftData['kegiatan_harian_status'] ?? []); ?> cukup <br>
                <?php echo cssCheckbox('kurang', $draftData['kegiatan_harian_status'] ?? []); ?> kurang <br>
                <?php echo cssCheckbox('tidak ada', $draftData['kegiatan_harian_status'] ?? []); ?> tidak ada
            </td>
            <td>Keterangan:<br><?php echo e($draftData['kegiatan_harian_keterangan'] ?? '-'); ?></td>
        </tr>

        <tr>
            <td><b>Data Panen</b><br><small>(siklus sebelumnya; windu, bandeng, lain-lain)</small></td>
            <td>Nama orang yang mengisi dan statusnya:<br>
                <?php echo e($draftData['data_panen_nama'] ?? '-'); ?></td>
            <td>
                <?php echo cssCheckbox('baik', $draftData['data_panen_status'] ?? []); ?> baik <br>
                <?php echo cssCheckbox('cukup', $draftData['data_panen_status'] ?? []); ?> cukup <br>
                <?php echo cssCheckbox('kurang', $draftData['data_panen_status'] ?? []); ?> kurang <br>
                <?php echo cssCheckbox('tidak ada', $draftData['data_panen_status'] ?? []); ?> tidak ada
            </td>
            <td>Keterangan:<br><?php echo e($draftData['data_panen_keterangan'] ?? '-'); ?></td>
        </tr>
    </table>

    
    <strong style="font-size: 14px;">3. Lingkungan & Kebersihan</strong><p></p>
    <table class="step7-table">
        <tr>
            <td colspan="2">
                <b>Potensi kontaminasi dan polusi (apa, bagaimana?)</b> <small>[limbah, sampah, kotoran manusia dan hewan]:</small> <br><br>
                <?php echo cssCheckbox('tambak sendiri', $draftData['kontaminasi'] ?? []); ?> dari tambak sendiri &nbsp;
                <?php echo cssCheckbox('lahan pertanian', $draftData['kontaminasi'] ?? []); ?> dari lahan pertanian &nbsp;
                <?php echo cssCheckbox('perkampungan', $draftData['kontaminasi'] ?? []); ?> dari perkampungan &nbsp;
                <?php echo cssCheckbox('tambak tetangga', $draftData['kontaminasi'] ?? []); ?> dari tambak tetangga &nbsp;
                <?php echo cssCheckbox('lain-lain', $draftData['kontaminasi'] ?? []); ?> lain-lain <br><br>
                Keterangan: <i><?php echo e($draftData['potensi_polusi'] ?? '-'); ?></i>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b>Kondisi kontaminasi dan polusi:</b><br>
                <?php echo e($draftData['kondisi_kontaminasi'] ?? '-'); ?>

            </td>
        </tr>

        <tr>
            <td style="width:50%;">
                <b>Bagaimana anda membuang sampah di tambak:</b><br><br>
                Baterai: <?php echo e($draftData['sampah_baterai'] ?? '-'); ?> <br>
                Plastik, kaleng dll: <?php echo e($draftData['sampah_plastik'] ?? '-'); ?> <br>
                Lain-lain: <?php echo e($draftData['sampah_lain'] ?? '-'); ?> <br><br>
                <b>Ada toilet di tambak?</b><br>
                <?php echo cssRadio('ada', $draftData['toilet'] ?? ''); ?> Ada &nbsp;
                <?php echo cssRadio('tidak', $draftData['toilet'] ?? ''); ?> Tidak
            </td>

            <td style="width:50%;">
                <b>Lingkungan sekitar (pilihan ganda ok)</b><br>
                <?php $lingkungan = $draftData['lingkungan'] ?? []; ?>

                <?php $__currentLoopData = ['lahan pertanian','berohan','tambak tradisi','tambak intensif/semi','desa','perumahan','pantai','curah','sungai','hutan bakau','hutan lindung']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(in_array($opt, $lingkungan)): ?>
                        <span class="checkbox checked"></span> <?php echo e($opt); ?> &nbsp;
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if(in_array('lain lain', $lingkungan)): ?>
                    <span class="checkbox checked"></span> lain-lain:
                    <i><?php echo e($draftData['lingkungan_lain_keterangan'] ?? ''); ?></i>
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b>Kondisi tanaman</b><br>
                Jenis pohon yang ada di galengan: <br>
                <?php echo e($draftData['kondisi_tanaman'] ?? '-'); ?> <br><br>

                Jumlah pohon di galengan:
                <?php echo cssRadio('baik', $draftData['jumlah_pohon'] ?? ''); ?> Baik &nbsp;
                <?php echo cssRadio('cukup', $draftData['jumlah_pohon'] ?? ''); ?> Cukup &nbsp;
                <?php echo cssRadio('kurang', $draftData['jumlah_pohon'] ?? ''); ?> Kurang ;<br>
                (Jumlah & keterangan): <?php echo e($draftData['jumlah_pohon_ket'] ?? '-'); ?> <br><br>

                <b>Sempadan curah, sungai, pantai (jelaskan):</b><br>
                <?php echo cssRadio('baik', $draftData['sempadan'] ?? ''); ?> Baik &nbsp;
                <?php echo cssRadio('cukup', $draftData['sempadan'] ?? ''); ?> Cukup &nbsp;
                <?php echo cssRadio('kurang', $draftData['sempadan'] ?? ''); ?> Kurang <br>
                Sempadan curah: <?php echo e($draftData['sempadan_curah'] ?? '-'); ?> m &nbsp;|&nbsp;
                Sempadan sungai: <?php echo e($draftData['sempadan_sungai'] ?? '-'); ?> m &nbsp;|&nbsp;
                Sempadan pantai: <?php echo e($draftData['sempadan_pantai'] ?? '-'); ?> m
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b>Apakah ada pembukaan lahan baru di sebelah lahan?</b><br>
                <?php echo cssRadio('tidak', $draftData['pembukaan'] ?? ''); ?> Tidak &nbsp;
                <?php echo cssRadio('ya', $draftData['pembukaan'] ?? ''); ?> Ya <br><br>
                Keterangan: <?php echo e($draftData['pembukaan_lahan'] ?? '-'); ?>

            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="step7-table">
            <tr>
                <td style="width:33.3%;">INS.I.F.04.00</td>
                <td class="text-center" style="width:33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width:33.3%;">Halaman 4 dari 5</td>
            </tr>
        </table>
    </div>
</div>
<?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/pdf/step7-pdf.blade.php ENDPATH**/ ?>