<style>
    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 11px;
        line-height: 1.3;
        color: #000;
    }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid black; padding: 5px; vertical-align: top; }
    thead td {
        background: #f2f2f2;
        text-align: center;
        font-weight: bold;
        font-size: 12px;
    }
    ul {
        list-style-type: "∎ ";
        margin: 3px 0;
        padding-left: 15px;
    }
    li { margin-bottom: 2px; }
    .bold { font-weight: bold; }
    .center { text-align: center; }
    .title { font-weight: bold; font-size: 14px; line-height: 1.4; }
    .header-table {
        border: 1px solid black;
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 8px;
    }
    .bordered {
            margin-top: -30px;
            margin-bottom: 10px;
        }
        .bordered th,
    .bordered td {
        border: 1px solid #000;
        padding: 4px;
    }
    .signature { height: 100px; width: 100%; border: 1px solid #000; text-align: center; }
    table, tr, td { page-break-inside: avoid; }

    /* BUG 2 DIPERBAIKI:
      'position: fixed' DIHAPUS agar footer tidak menumpuk.
    */
    .footer-bottom {
        position: fixed;
        bottom: 10mm;
        left: 0;
        right: 0;
        width: 100%;
        margin-top: 15px; /* Memberi jarak dari konten di atasnya */
    }
    .footer-bottom table { width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 10px; }
    .footer-bottom td { border: 1px solid #000; padding: 3px; }

    /* BUG 3 DIPERBAIKI:
      'always' diubah menjadi 'avoid' karena ini halaman terakhir.
    */
    .page-sheet {
        page-break-after: always;
    }
    .page-sheet:last-child {
        page-break-after: avoid;
    }
</style>

    <!-- Header -->
    <div class="page-sheet">
<div>
        <table class="bordered">
            <tr>
                <td style="width: 20%; text-align: center; vertical-align: middle; margin-top: 10px;">
                    <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width: 80px; height: auto;">
                </td>
                <td style="width: 80%; text-align: center; vertical-align: middle;">
                    <div style="font-size: 16px; font-weight: bold;">KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU PT. ALTER
                        TRADE INDONESIA<br>
                        WILAYAH SIDOARJO</div>
                </td>
            </tr>
        </table>
        </div>

    <!-- Table Tahap 7 -->
    <table>
        <thead>
            <tr class="center bold" style="background:#f2f2f2;">
                <th style="width:5%;">No</th>
                <th style="width:20%;">Tahapan</th>
                <th style="width:30%;">Standar</th>
                <th style="width:15%;">Dilarang</th>
                <th style="width:30%;">Sanksi</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td class="center">6.5</td>
                <td class="bold">Training</td>
                <td style="font-size: 12px">
                    Setiap pekerja mendapatkan training baik dari pemberi kerja atau pihak lain. Jenis training:
                    <ul>
                        <li>SOP Budidaya</li>
                        <li>Kesehatan dan keselamatan kerja</li>
                        <li>Kebencanaan/darurat</li>
                        <li>Hubungan kerja</li>
                    </ul>
                </td>
                <td>-</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan</li>
                    </ul>
                </td>
            </tr>

            
            <tr>
                <td class="center">7</td>
                <td class="bold">Dokumen Kegiatan Budidaya</td>
                <td>
                    Dokumentasi kegiatan budidaya tersimpan dan menunjukkan tanggung jawab sosial bagi masyarakat.
                    <ul>
                        <li>Memiliki sertifikat CBIB / legalitas lahan.</li>
                        <li>Nota pembelian disimpan dengan rapi.</li>
                        <li>Nota penjualan disimpan dan tercatat.</li>
                        <li>Dokumen disimpan minimal 3 tahun.</li>
                    </ul>
                </td>
                <td>-</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan</li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:10px;">
        Demikian surat kesepakatan standar budidaya udang windu Ecoshrimp ini sudah dipahami, apabila terdapat pelanggaran dalam kesepakatan ini yang tidak diketahui oleh PT. ATINA petambak dengan sukarela menyampaikan dan menerima ketentuan dalam standar ini dan setiap tambak akan diinspeksi minimal 1 kali dalam setahun.
    </p>
<table style="width: 100%; border: 1px solid black; border-collapse: collapse; font-size: 14px; margin-bottom: 10px;">
    <tbody>
        <tr style="height: 40px;">
            
            <td style="border: 1px solid black; padding: 6px; width: 33.3%;">
                Nama tambak:
                
                
                <strong>&nbsp;<?php echo e($data['nama_tambak'] ?? ''); ?></strong>
            </td>

            
            <td style="border: 1px solid black; padding: 6px; width: 33.3%;">
                Kode tambak:
                <strong>&nbsp;<?php echo e($data['kode_tambak'] ?? ''); ?></strong>
            </td>

            
            <td style="border: 1px solid black; padding: 6px; width: 33.3%;">
                Asisten petani:
                <strong>&nbsp;<?php echo e($data['asisten_petani'] ?? ''); ?></strong>
            </td>
        </tr>

        <tr style="height: 40px;">
            
            <td style="border: 1px solid black; padding: 6px; width: 33.3%;">
                Pemilik / Pengelola:
                <strong>&nbsp;<?php echo e($data['nama_pemilik'] ?? ''); ?></strong>
            </td>

            
            <td style="border: 1px solid black; padding: 6px; width: 33.3%;">
                Desa:
                <strong>&nbsp;<?php echo e($data['desa'] ?? ''); ?></strong>
            </td>

            
            <td style="border: 1px solid black; padding: 6px; width: 33.3%;">
                Penjaga tambak:
                <strong>&nbsp;<?php echo e($data['penjaga_tambak_detail'] ?? ''); ?></strong>
            </td>
        </tr>
    </tbody>
</table>

   <table>
        <thead>
            <tr>
                <th>PETAMBAK / PENGELOLA</th>
                <th>ISTRI / KELUARGA PEREMPUAN<br><small><em>(Coret apabila tidak ada)</em></small></th>
                <th>PENJAGA TAMBAK</th>
                <th>PT. ALTER TRADE INDONESIA</th>
            </tr>
        </thead>
        <tbody>
    
    <tr class="ttd">
        
        
        <td style="width: 25%; vertical-align: top;">
            <?php if(!empty($data['ttd_petambak'])): ?>
                
                <img src="<?php echo e($data['ttd_petambak']); ?>" alt="TTD Petambak" style="width: 100%; max-height: 100px;">
            <?php else: ?>
                <span style="color:#999;">(Belum ada tanda tangan)</span>
            <?php endif; ?>
        </td>

        
        <td style="width: 25%; vertical-align: top;">
            <?php if(!empty($data['ttd_istri'])): ?>
                <img src="<?php echo e($data['ttd_istri']); ?>" alt="TTD Istri" style="width: 100%; max-height: 100px;">
            <?php else: ?>
                <span style="color:#999;">(Belum ada tanda tangan)</span>
            <?php endif; ?>
        </td>

        
        <td style="width: 25%; vertical-align: top;">
            <?php if(!empty($data['ttd_penjaga'])): ?>
                <img src="<?php echo e($data['ttd_penjaga']); ?>" alt="TTD Penjaga" style="width: 100%; max-height: 100px;">
            <?php else: ?>
                <span style="color:#999;">(Belum ada tanda tangan)</span>
            <?php endif; ?>
        </td>

        
        <td style="width: 25%; vertical-align: top;">
            <?php if(!empty($data['ttd_pt'])): ?>
                <img src="<?php echo e($data['ttd_pt']); ?>" alt="TTD PT ATI" style="width: 100%; max-height: 100px;">
            <?php else: ?>
                <span style="color:#999;">(Belum ada tanda tangan)</span>
            <?php endif; ?>
        </td>
    </tr>

    
    <tr>
        
        <td class="nama" style="width: 25%;">Nama: <?php echo e($data['nama_petambak'] ?? ''); ?></td>
        <td class="nama" style="width: 25%;">Nama: <?php echo e($data['nama_istri'] ?? ''); ?></td>
        <td class="nama" style="width: 25%;">Nama: <?php echo e($data['nama_penjaga'] ?? ''); ?></td>
        <td class="nama" style="width: 25%;">Nama: <?php echo e($data['nama_pt'] ?? 'Harry Yuli Susanto'); ?></td>
    </tr>

    
    <tr>
        
        <td class="tanggal" style="width: 25%;">Tanggal: <?php echo e($data['tgl_petambak'] ?? ''); ?></td>
        <td class="tanggal" style="width: 25%;">Tanggal: <?php echo e($data['tgl_istri'] ?? ''); ?></td>
        <td class="tanggal" style="width: 25%;">Tanggal: <?php echo e($data['tgl_penjaga'] ?? ''); ?></td>
        <td class="tanggal" style="width: 25%;">Tanggal: <?php echo e($data['tgl_pt'] ?? ''); ?></td>
    </tr>
</tbody>
    </table>


    <p style="margin-top:10px; font-size:11px;">
        <i>
            Note:<br>
            1) Siklus budidaya adalah pergantian masa budidaya yang ditentukan berdasarkan pengeringan dan tebar benih.<br>
            2) Pararel produksi adalah pengelolaan lebih dari satu unit tambak oleh pengelola yang sama.<br>
            3) ICS (Internal Control System) adalah departemen pengawasan PT. ATINA.
        </i>
    </p>

        
        <div class="footer-bottom">
        <table>
            <tr>
                <td style="width: 33.3%;">Dokumen No:INS.1KK.01.03</td>
                <td style="text-align: center; width: 33.3%;">02 Januari 2023</td>
                <td style="text-align: right" style="width: 33.3%;">Halaman 7 dari 7</td>
            </tr>
        </table>
    </div>
    </div>

<?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/kesepakatan-budidaya/pdf-kesepakatan/kesepakatan7-pdf.blade.php ENDPATH**/ ?>