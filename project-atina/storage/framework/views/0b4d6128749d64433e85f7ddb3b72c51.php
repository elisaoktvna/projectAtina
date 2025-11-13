<style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11px;
            line-height: 1.3;
            color: #000;

        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            vertical-align: top;
        }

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

        li {
            margin-bottom: 2px;
        }

        .bold {
            font-weight: bold;
        }

        .header-table {
            border: 1px solid black;
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 8px;
        }

        .header-table td {
            border: 1px solid black;
        }

        .title {
            font-weight: bold;
            font-size: 14px;
            line-height: 1.4;
        }

        /* Hindari tabel terpotong antar halaman */
        table, tr, td {
            page-break-inside: avoid;
        }

         .footer-bottom { position: fixed; bottom: 10mm; left: 0; right: 0; }
    .footer-bottom table { width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 10px; }
    .footer-bottom td { border: 1px solid #000; padding: 3px; }
    .page-sheet {
        page-break-after: always;
    }
    </style>

    <!-- Header -->
    <div class="page-sheet">
    <table class="header-table">
        <tr>
            <td style="width:18%; text-align:center; vertical-align:middle;">
                <img src="<?php echo e(public_path('asset/img/logo-atina.png')); ?>" style="width:70px; height:auto;">
            </td>
            <td style="width:82%; text-align:center; vertical-align:middle;">
                <div class="title">
                    KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU PT. ALTER TRADE INDONESIA <br>
                    WILAYAH SIDOARJO
                </div>
            </td>
        </tr>
    </table>

    <table style="border:1px solid black; font-size:12px;">
        <thead>
            <tr>
                <td style="width:5%;">No</td>
                <td style="width:20%;">TAHAPAN</td>
                <td style="width:30%;">STANDAR</td>
                <td style="width:15%;">DILARANG</td>
                <td style="width:30%;">SANKSI</td>
            </tr>
        </thead>

        <tbody>

            <!-- Sub Tahap 4.2 -->
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold" style="font-size:12px;"></td>
                <td>
                    <ul>
                        <li>Lokasi, peralatan dan penanganan tidak terkontaminasi bahan berbahaya dan jauh dari potensi kontaminasi hewan ternak dan bakteri yang membahayakan.</li>
                        <li>Hanya udang yang berasal dari tambak anggota dan memenuhi persyaratan dapat diterima.</li>
                        <li>Apabila mempunyai lebih dari 1 unit maka pengiriman harus dipisah dan tidak boleh dicampur pada saat pengiriman ke PT. ATINA.</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li>Bahan kimia yang dilarang: Natrium Bisulfit, Natrium Tripolifosfat (STP),
                        Natrium Metabisulfite, Malachite Green, Crystal Violet, dan senyawa Tributyltin (TBT).</li>
                    </ul>
                </td>
                <td>
                    <ul>
                        <li>Dilakukan pembinaan.</li>
                        <li>Udang tidak dibeli.</li>
                        <li>Tetap menjadi anggota.</li>
                    </ul>
                </td>
            </tr>

            <!-- Tahap 5 -->
            <tr>
                <td style="text-align:center; font-weight:bold;">5</td>
                <td colspan="4" class="bold">Lingkungan</td>
            </tr>

            <!-- Sub Tahap 5.1 -->
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">5.1 Lokasi Tambak</td>
                <td>
                    <ul>
                        <li>Lokasi tambak di area pasang surut air laut.</li>
                        <li>Memberikan bukti legalitas tanah tambak: sertifikat, bukti pajak, atau surat izin yang diakui pemerintah.</li>
                        <li>Ketentuan Lahan Tambak: <br>
                            WFM: Pembuatan/pendirian tambak maksimal tahun 1980.<br>
                            ASIC/Ecoshrimp: Maksimal tahun 1999, setelahnya harus memiliki izin dari pemerintah.
                        </li>
                    </ul>
                </td>
                <td>Tambak dari hasil alih fungsi hutan mangrove atau kawasan hutan lindung.</td>
                <td>
                    Ditemukan pelanggaran yang dilarang:
                    <ul>
                        <li><i>Sanksi Kategori Krisis</i></li>
                        <li>Udang tidak dibeli.</li>
                        <li>Dikeluarkan dari anggota.</li>
                    </ul>
                    Apabila pembuatan/berdirinya tambak:
                    <ul>
                        <li>Setelah tahun 1999: Dikeluarkan kecuali memiliki izin sah.</li>
                        <li>Tahun 1980–1999: ASIC & Ecoshrimp.</li>
                        <li>Sebelum tahun 1980: WFM.</li>
                    </ul>
                </td>
            </tr>

            <!-- Sub Tahap 5.2 -->
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">5.2 Pengelolaan Dampak Lingkungan</td>
                <td>
                    <ul>
                        <li>Petambak berperan aktif dalam pengelolaan lingkungan.</li>
                        <li>Mempertahankan atau menanam mangrove di sekitar area budidaya. Bila ada pengurangan wajib mengganti di lokasi lain.</li>
                        <li>Tidak membuang air ke lokasi area pertanian.</li>
                    </ul>
                </td>
                <td>-</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Mayor</i></li>
                        <li>Tetap menjadi anggota.</li>
                        <li>Penangguhan anggota sampai ada perbaikan pelanggaran.</li>
                    </ul>
                </td>
            </tr>

            <!-- Sub Tahap 5.3 -->
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">5.3 Penggunaan Air</td>
                <td>Pengisian air untuk budidaya berasal dari pasang surut air laut.</td>
                <td>Tidak diperbolehkan menggunakan air sumur di bawah 5 ppt untuk kegiatan budidaya.</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Mayor</i></li>
                        <li>Dilakukan pembinaan.</li>
                        <li>Tidak menggunakan lagi air sumur untuk keperluan budidaya.</li>
                    </ul>
                </td>
            </tr>

            <!-- Sub Tahap 5.4 -->
            <tr>
                <td style="text-align:center;"></td>
                <td class="bold">5.4 Pembuangan Air</td>
                <td>
                    <ul>
                        <li>Pertukaran air harian rata-rata per tambak tidak melebihi 10% dari volume tambak selama seluruh siklus produksi.</li>
                    </ul>
                </td>
                <td>-</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan.</li>
                    </ul>
                </td>
            </tr>

        </tbody>
    </table>


        
        <div class="footer-bottom">
        <table>
            <tr>
                <td style="width: 33.3%;">Dokumen No:INS.1KK.01.03</td>
                <td style="text-align: center; width: 33.3%;">02 Januari 2023</td>
                <td style="text-align: right" style="width: 33.3%;">Halaman 5 dari 7</td>
            </tr>
        </table>
    </div>
    </div>
<?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/kesepakatan-budidaya/pdf-kesepakatan/kesepakatan5-pdf.blade.php ENDPATH**/ ?>