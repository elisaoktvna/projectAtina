@extends('inspektur.registration.index') {{-- Saya samakan layout-nya dengan step 9 --}}

@section('registration-content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center">Formulir Persetujuan (Step 10 dari 10)</h3>
            <p class="text-center text-muted">Harap baca semua lembar kesepakatan sebelum menyelesaikan.</p>

            {{--
            Form ini akan menyimpan data Step 10 (TTD, nama, tgl, status setuju) ke IDB.
            Tombol submit final akan mengambil data GABUNGAN dari SEMUA step.
        --}}
            <form id="form-step10" novalidate>
                @csrf

                <!-- 1. NAVIGASI TAB UNTUK 7 LEMBAR -->
                <ul class="nav nav-tabs" id="agreementTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="lembar1-tab" data-bs-toggle="tab" data-bs-target="#lembar1"
                            type="button" role="tab" aria-controls="lembar1" aria-selected="true">Lembar 1</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lembar2-tab" data-bs-toggle="tab" data-bs-target="#lembar2"
                            type="button" role="tab" aria-controls="lembar2" aria-selected="false">Lembar 2</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lembar3-tab" data-bs-toggle="tab" data-bs-target="#lembar3"
                            type="button" role="tab" aria-controls="lembar3" aria-selected="false">Lembar 3</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lembar4-tab" data-bs-toggle="tab" data-bs-target="#lembar4"
                            type="button" role="tab" aria-controls="lembar4" aria-selected="false">Lembar 4</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lembar5-tab" data-bs-toggle="tab" data-bs-target="#lembar5"
                            type="button" role="tab" aria-controls="lembar5" aria-selected="false">Lembar 5</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lembar6-tab" data-bs-toggle="tab" data-bs-target="#lembar6"
                            type="button" role="tab" aria-controls="lembar6" aria-selected="false">Lembar 6</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lembar7-tab" data-bs-toggle="tab" data-bs-target="#lembar7"
                            type="button" role="tab" aria-controls="lembar7" aria-selected="false">Lembar 7</button>
                    </li>
                </ul>

                <!-- 2. KONTEN TAB (Scrollable) -->
                <div class="tab-content p-3 border border-top-0" id="agreementTabContent"
                    style="max-height: 500px; overflow-y: auto; background-color: #fdfdfd;">

                    <!-- ====== ISI LEMBAR 1 ====== -->
                    <div class="tab-pane fade show active" id="lembar1" role="tabpanel" aria-labelledby="lembar1-tab">
                        {{-- Konten dari kesepakatan1.blade.php --}}
                        <h2 class="card-title text-center" style="font-size: 1.5rem; margin-top: 1rem;">
                            KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU <br>
                            WILAYAH SIDOARJO
                        </h2>
                        <h5><b>Ecoshrimp</b></h5>
                        <p>
                            Ecoshrimp dijankan untuk memberikan manfaat kepada petani dan konsumen. <br>
                            Ecoshrimp ditujukan untuk mampu meningkatkan taraf sosial, ekonomi, dan kelestarian lingkungan
                            bagi petani
                            dan komunitas lokal. <br>
                            Ecoshrimp ditujukan untuk mengedepankan keamanan pangan dan berperan dalam budidaya udang yang
                            berkelanjutan
                            bagi konsumen. <br>
                            Dengan komitmen ini kita harus berusaha untuk mewujudkanya dengan saling berhubungan baik dan
                            saling
                            menguntungkan. <br>
                        </p>

                        <h5><b>Definisi Ecoshrimp</b></h5>
                        <p>
                            Ecoshrimp dibudidayakan secara tradisional dengan sistem budidaya tanpa pakan buatan tambahan
                            dan tidak
                            menggunakan obat-obatan kimia sintetis dan dilakukan konfirmasi sebelum pembelian.
                        </p>

                        <h5><b>Standar Budidaya udang windu yang terima oleh PT. Alter Trade Indonesia (PT. ATINA)</b></h5>
                        <p>
                            Berdasarkan prinsip dasar Ecoshrimp dan definisi Ecoshrimp, PT. ATINA membeli udang setelah
                            mengkonfirmasi
                            standar budidaya Ecoshrimp sebagai berikut:
                        </p>
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <td style="border:1px solid black; width:5%; padding: 5px;">No</td>
                                        <td style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">STANDAR</td>
                                        <td style="border:1px solid black; width:15%; padding: 5px;">DILARANG</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">SANKSI</td>
                                    </tr>
                                </thead>
                                <tbody style="font-size:13px;">
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; font-weight:bold; background:#ffffff;">
                                            1</td>
                                        <td colspan="4"
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            Persiapan Budidaya
                                        </td>
                                    </tr>
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; padding:8px; background:#ffffff;">
                                            1.1 Pengeringan
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Pengeringan dilaksanakan minimal 1 kali dalam setahun, lama pengeringan
                                            menyesuaikan kualitas
                                            tanah tambak.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">
                                            -
                                        </td>
                                        <td style="border:1px solid black; padding:8px; background:#ffffff;">
                                            Tidak mematuhi standar:<br>
                                            <div style="padding-left:12px;">
                                                ∎ Surat rekomendasi.<br>
                                                ∎ <i><b>Sanksi Kategori Minor.</b><br></i>
                                                ∎ Tetap menjadi anggota².<br>
                                                ∎ Dilakukan training.
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; padding:8px; background:#ffffff;">
                                            1.2. Pengolahan Tanah
                                        </td>
                                        <td style="border:1px solid black; padding:8px; background:#ffffff;">
                                            Penggunaan bahan penunjang pada saat pengolahan tanah disesuaikan dengan
                                            kebutuhan, dicatat
                                            jenis, dosis dan waktunya.
                                            Jenis bahan penunjang yang diperbolehkan: <br>
                                            <div style="padding-left:12px;">
                                                ∎ Kompos<br>
                                                ∎ Bokasi <br>
                                                ∎ Pupuk organik buatan sendiri/buatan pabrik <br>
                                                ∎ Calcium Carbonate (CaCO3) <br>
                                                ∎ Kapur Ca(OH)2 <br>
                                                ∎ Dolomit CaMg(CO3)2<br>
                                                ∎ Zeolit <br>
                                                ∎ Probiotik yang telah memiliki ijin edar <br>
                                                ∎ Molase/tetes tebu<br>
                                                ∎ Atau bahan yang dibuat dari item diatas
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top; ">
                                            ∎ Kompos yang dibuat dari kotoran ayam dan tinja manusia.<br>
                                            ∎ Jenis Pupuk Kimia Sintetis.<br>
                                            ∎ Jenis Pestisida dan Herbisida.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff;  vertical-align:top;">
                                            Penggunaan bahan yang dilarang: <br>
                                            <div style="padding-left:12px;">
                                                ∎ <i><b>Sanksi Kategori Mayor</b></i><br>
                                                ∎ Dikeluarkan dari anggota tambak ATINA.<br>
                                                ∎ Berlaku pararel produksi²<br>
                                            </div>
                                            Untuk menjadi anggota:<br>
                                            <div style="padding-left:12px;">
                                                ∎ Sudah melalui 3 siklus¹ berturut turut tidak menggunakan penunjang yang
                                                dilarang.<br>
                                                ∎ Membuat surat pernyataan.<br>
                                                ∎ Dilakukan inspeksi awal.
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; padding:8px; background:#ffffff;">
                                            1.3. Pembasmian hama predator
                                        </td>
                                        <td style="border:1px solid black; padding:8px; background:#ffffff;">
                                            Pembasmian hama predator apabila diperlukan menggunakan bahan tidak berbahaya
                                            untuk lingkungan,
                                            seperti:
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top; ">
                                            Bahan penunjang selain yang dicantumkan dikolom rekomendasi, termasuk:
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff;  vertical-align:top;">
                                            Penggunaan bahan yang dilarang: <br>
                                            <div style="padding-left:12px;">
                                                ∎ <i><b>Sanksi Kategori Kritis</b></i><br>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 1 ====== -->

                    <!-- ====== ISI LEMBAR 2 ====== -->
                    <div class="tab-pane fade" id="lembar2" role="tabpanel" aria-labelledby="lembar2-tab">
                        {{-- Konten dari kesepakatan2.blade.php --}}
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <th style="border:1px solid black; width:5%; padding: 5px;">No</th>
                                        <th style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</th>
                                        <th style="border:1px solid black; width:30%; padding: 5px;">STANDAR</th>
                                        <th style="border:1px solid black; width:15%; padding: 5px;">DILARANG</th>
                                        <th style="border:1px solid black; width:30%; padding: 5px;">SANKSI</th>
                                    </tr>
                                </thead>

                                <tbody style="font-size:13px; line-height:1.5;">
                                    <!-- Sub Tahap 1.3 Lanjutan -->
                                    <tr>
                                        <td style="border:1px solid black; text-align:center; background:#ffffff;"></td>

                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            1.3 Pengendalian Hama
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="padding-left:18px; text-indent:-10px;">
                                                <p style="margin:0;">∎ Saponin (berasal dari biji teh)</p>
                                                <p style="margin:0;">∎ Tembakau</p>
                                                <p style="margin:0;">∎ Tuba</p>
                                            </div>
                                            <p style="margin-top:5px;">Penggunaan selain bahan di atas harus melalui izin.
                                            </p>
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="padding-left:18px; text-indent:-10px;">
                                                <p style="margin:0;">∎ Akodan®, Tiodan®, Bristan® dan jenis pestisida
                                                    lainnya.</p>
                                                <p style="margin:0;">∎ Decis®, Pegasus®, dan jenis insektisida lainnya.</p>
                                                <p style="margin:0;">∎ Sianida</p>
                                                <p style="margin:0;">∎ Bahan kimia sintetis lainnya.</p>
                                            </div>
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <p style="margin:0;">Penggunaan bahan yang dilarang:</p>
                                            <div style="padding-left:18px; text-indent:-10px;">
                                                <p style="margin:0;">∎ Dikeluarkan dari anggota tambak ATINA.</p>
                                                <p style="margin:0;">∎ Berlaku pararel produksi².</p>
                                            </div>
                                            <p style="margin:5px 0 0 0;">Untuk menjadi anggota:</p>
                                            <div style="padding-left:18px; text-indent:-10px;">
                                                <p style="margin:0;">∎ Sudah melalui 3 siklus¹ berturut-turut tidak
                                                    menggunakan penunjang
                                                    yang dilarang.</p>
                                                <p style="margin:0;">∎ Membuat surat pernyataan.</p>
                                                <p style="margin:0;">∎ Dilakukan inspeksi awal.</p>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Tahap 2 -->
                                    <tr>
                                        <td rowspan="3"
                                            style="font-weight:bold; font-size:14px; border:1px solid black; text-align:center; vertical-align:middle;">
                                            2
                                        </td>
                                        <td rowspan="3"
                                            style="font-size:14px; border:1px solid black; font-weight:bold; vertical-align:middle; padding:8px;">
                                            Penebaran benih
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Budidaya polikultur udang dan ikan. <br>
                                            Kepadatan tebar benih menyesuaikan dengan kemampuan lahan
                                            masing-masing tambak dengan direkomendasikan kepadatan:
                                            <div style="padding-left:18px; text-indent:-10px;">
                                                <p style="margin:0;">∎ Windu PL : 3-5 ekor / m²</p>
                                                <p style="margin:0;">∎ Windu GL : 2-3 ekor / m²</p>
                                                <p style="margin:0;">∎ Bandeng : 1 ekor / 2 m²</p>
                                            </div>
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang menggunakan benih dari alam langsung.
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Penggunaan benih dari alam:<br>
                                            <div style="padding-left:18px;">
                                                ∎ <i><b>Sanksi Kategori Mayor</b></i><br>
                                                ∎ Tidak boleh kirim selama 1 siklus¹
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Untuk tambak yang statusnya Ecoshrimp/ASIC, asal benih diketahui.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">
                                            -</td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak diketahui asal benih:<br>
                                            <div style="padding-left:18px;">
                                                ∎ <i><b>Sanksi Kategori Minor</b></i><br>
                                                ∎ Dilakukan pembinaan
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Untuk tambak yang statusnya WFM, asal benih harus dari pembenihan
                                            yang sudah terdaftar di PT. ATINA dengan status WFM.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">
                                            -</td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Asal benih bukan dari pembenihan status WFM:<br>
                                            <div style="padding-left:18px;">
                                                ∎ <i><b>Sanksi Kategori Mayor</b></i><br>
                                                ∎ Tidak boleh kirim selama 1 siklus¹
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Tahap 3 -->
                                    <tr>
                                        <td
                                            style="border-top:1px solid black; border-left:1px solid black; border-right:1px solid black; border-bottom:none; text-align:center; font-weight:bold; font-size:14px; background:#ffffff; padding: 8px;">
                                            3
                                        </td>
                                        <td colspan="4"
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            Masa Budidaya
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2"
                                            style="font-weight:bold; font-size:14px; border:1px solid black; text-align:center; vertical-align:middle;">
                                        </td>
                                        <td rowspan="2"
                                            style="font-size:14px; border:1px solid black; vertical-align:middle; padding:8px;">
                                            3.1. Pengunaan bahan penunjang selama budidaya
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Menggunakan bahan-bahan alami bertujuan untuk memperbaiki kualitas air,
                                            mempercepat tumbuhnya plankton, alga dan memperkaya pakan alami dalam tambak.
                                            Rumput yang tumbuh disekitar area tambak, daun mangrove, rumput dalam air, dan
                                            bahan alami yang telah difermentasi dengan baik.
                                        </td>

                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang menggunakan bahan Penunjang dengan merek: <br>
                                            Lodan®, Raja Bandeng®, Ursal Cair®, Linex®
                                        </td>


                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Penggunaan bahan penunjanng yang dilarang:<br>
                                            <div style="padding-left:18px;">
                                                ∎ <i><b>Sanksi Kategori Mayor</b></i><br>
                                                ∎ Dikeluarkan dari anggota tambak ATINA. <br>
                                                ∎ Berlaku pararel produksi²
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Bahan penunjang yang di rekomendasikan diantaranya: <br>
                                            Calcium Carbonate (CaCO3), Kapur Ca(OH)2, Dolomit CaMg(CO3)2, Zeolit, Molase /
                                            Tetes tebu, atau yang mengandung bahan-bahan diatas.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang menggunakan probiotik hasil rekayasa genetik dan tidak mempunyai ijin
                                            edar.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Untuk menjadi anggota<br>
                                            <div style="padding-left:18px;">
                                                ∎ Sudah melalui 3 siklus¹ berturut turut tidak menggunakan penunjang yang
                                                dilarang.
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 2 ====== -->

                    <!-- ====== ISI LEMBAR 3 ====== -->
                    <div class="tab-pane fade" id="lembar3" role="tabpanel" aria-labelledby="lembar3-tab">
                        {{-- Konten dari kesepakatan3.blade.php --}}
                        <style>
                            .bullet-line {
                                padding-left: 14px;
                                text-indent: -8px;
                                margin-bottom: 0.25rem;
                            }
                        </style>
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <td style="border:1px solid black; width:5%; padding: 5px;">No</td>
                                        <td style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">STANDAR</td>
                                        <td style="border:1px solid black; width:15%; padding: 5px;">DILARANG</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">SANKSI</td>
                                    </tr>
                                </thead>

                                <tbody style="font-size:13px; line-height: 1.5;">

                                    <!-- Sub Tahap 3.1 Lanjutan -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Probiotik dengan nama organism yang jelas, misalnya: Rica®, EM4®, Petrofish®.
                                            Boster®, Pertrogrow®, Bio Elbe®.
                                            Apabila ada penggunaan bahan penunjang diluar yang telah ditentukan harus
                                            memberitahukan sebelumnya penggunan dan seijin Manajer Inspektur PT. ATINA
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Membuat surat pernyataan.</div>
                                            <div class="bullet-line">∎ Dilakukan inspeksi awal.</div>
                                        </td>
                                    </tr>

                                    <!-- Sub Tahap 3.2 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.2. Sumber Pakan
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Tidak ada pakan buatan tambahan.</div>
                                            <div class="bullet-line">∎ Pakan alami yang tumbuh ditambak.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang menggunakan pakan buatan.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Penggunaan bahan penunjang yang dilarang:
                                            <div class="bullet-line">∎ <i><b>Sangsi Kategori Mayor</b></i></div>
                                            <div class="bullet-line">∎ Dikeluarkan dari anggota tambak ATINA.</div>
                                            <div class="bullet-line">∎ Berlaku pararel produksi²</div>
                                            Untuk menjadi anggota kembali:
                                            <div class="bullet-line">∎ Sudah melalui 2 siklus¹ berturut turut tidak
                                                menggunakan penunjang yang dilarang.</div>
                                            <div class="bullet-line">∎ Membuat surat pernyataan.</div>
                                            <div class="bullet-line">∎ Dilakukan inspeksi awal.</div>
                                        </td>
                                    </tr>

                                    <!-- Sub Tahap 3.3 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.3. Pasokan Oksigen
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Pasokan oksigen secara alami dari budidaya
                                                polikultur udang dan ikan.</div>
                                            <div class="bullet-line">∎ Pada waktu yang diperlukan diperbolehkan menggunakan
                                                peralatan tetapi tidak digunakan secara terus menerus.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang menggunakan kincir atau peralatan lain untuk menambah kadar oksigen
                                            secara terus menerus.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak mematuhi standar:
                                            <div class="bullet-line">∎ <i><b>Sangsi Kategori Minor</b></i></div>
                                            <div class="bullet-line">∎ Dilakukan pembinaan</div>
                                            <div class="bullet-line">∎ Tetap menjadi anggota</div>
                                        </td>
                                    </tr>

                                    {{-- Tahap 3.4 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td colspan="4"
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.4. Manajemen Kesehatan Udang
                                        </td>
                                    </tr>

                                    <!-- Sub Tahap 3.4.1 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.4.1 Pencegahan Penyakit
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Pengeringan minimal 1 kali dalam setahun.</div>
                                            <div class="bullet-line">∎ Budidaya polikultur.</div>
                                            <div class="bullet-line">∎ Pembasmian hama sebelum tebar benih apabila
                                                diperlukan.</div>
                                            <div class="bullet-line">∎ Penggunaan bahan penunjang untuk penanganan dan
                                                pecegahan penyakit dari bahan alami.</div>
                                            <div class="bullet-line">∎ Petakan tambak disaran memiliki parit (caren) yang
                                                lebih dalam, yang tingginya sekitar 80 cm dan dataran tinggi dangkal
                                                (pelataran) dengan air setinggi minimal 50 cm.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Menggunakan antibiotik dan bahan kimia sintetis lainnya.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Penggunaan bahan penunjang yang dilarang:
                                            <div class="bullet-line">∎ <i><b>Sanksi Kategori Mayor.</b></i></div>
                                            <div class="bullet-line">∎ Dikeluarkan dari anggota tambak.</div>
                                            <div class="bullet-line">∎ Berlaku pararel produksi².</div>
                                            Untuk menjadi anggota kembali:
                                            <div class="bullet-line">∎ Sudah melalui 3 siklus¹ berturut turut tidak
                                                menggunakan penunjang yang dilarang.</div>
                                            <div class="bullet-line">∎ Membuat surat pernyataan.</div>
                                            <div class="bullet-line">∎ Dilakukan inspeksi awal.</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 3 ====== -->

                    <!-- ====== ISI LEMBAR 4 ====== -->
                    <div class="tab-pane fade" id="lembar4" role="tabpanel" aria-labelledby="lembar4-tab">
                        {{-- Konten dari kesepakatan4.blade.php --}}
                        <style>
                            .bullet-line {
                                padding-left: 14px;
                                text-indent: -8px;
                                margin-bottom: 0.25rem;
                            }
                        </style>
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <td style="border:1px solid black; width:5%; padding: 5px;">No</td>
                                        <td style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">STANDAR</td>
                                        <td style="border:1px solid black; width:15%; padding: 5px;">DILARANG</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">SANKSI</td>
                                    </tr>
                                </thead>
                                <tbody style="font-size:13px; line-height: 1.5;">
                                    <!-- Sub Tahap 3.4.2 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.4.2. Pemantauan Penyakit </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Pemantauan pertumbuhan dan kesehatan udang dilakukan setiap hari <div
                                                style="margin-top:3px;">
                                                <div class="bullet-line">∎ Pemantauan dilakukan pada pagi dan sore hari.
                                                </div>
                                                <div class="bullet-line">∎ Lakukan pencatatan pertumbuhan dan kesehatan
                                                    udang.</div>
                                                <div class="bullet-line"> ∎ Harus memeriksa dan mencatat, setidaknya sekali
                                                    dalam 1
                                                    bulan, serta pada kanal minimal 1 kali 1 bulan dalam 1 aliran. Parameter
                                                    yang diuji:
                                                    Kualitas air ditambak. Minimal: Suhu, Oksigen terlarut (DO), Salinitas,
                                                    pH air.
                                                </div>
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; text-align:center;">
                                            -</td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak
                                            mematuhi standar <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Sub Tahap 3.4.3 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.4.3. Respon Penyakit </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line"> ∎ Apabila ditemukan udang mati massal yang
                                                diindikasikan dari
                                                virus atau penyakit udang harus diambil dan dikubur, agar tidak
                                                mengkontaminasi pada
                                                lingkungan sekitar dan lapor ke petugas ICS³/Penyuluh Perikanan serta
                                                tetangga tambak
                                                dan catat dalam buku. </div>
                                            <div class="bullet-line"> ∎ Penanganan air yang terkontaminasi virus dan
                                                penyakit harus
                                                diendapkan sebelum dibuang ke sungai. </div>
                                            <div class="bullet-line"> ∎ Apabila udang mati disebabkan selain virus dan
                                                penyakit, udang
                                                yang mati dan tidak layak dikonsumsi harus dikubur tanpa perlu ada
                                                penanganan air.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line"> ∎ Dilarang membuang air langsung ke perairan apabila
                                                ditemukan
                                                kematian massal yang diakibatkan oleh patogen/virus. </div>
                                            <div class="bullet-line"> ∎ Dilarang membuang udang yang mati ke sungai atau
                                                area terbuka.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak
                                            mematuhi standar: <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Sub Tahap 3.4.4 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            3.4.4. Respon terhadap Biosecurity & Pelepasan udang </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Setiap pintu masuk dan keluar air dipasang
                                                jaring/filter
                                                pengaman.</div>
                                            <div class="bullet-line">∎ Pastikan pematang tidak bocor dan mudah roboh.</div>
                                            <div class="bullet-line">∎ Apabila ada udang/ikan yang dipelihara lepas ke
                                                perairan maka
                                                lapor ke petugas ICS³/Penyuluh Perikanan dan catat dalam buku.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Memasukan dan mengeluarkan air tanpa saringan/filter air. </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak
                                            mematuhi standar: <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    {{-- Tahap 4 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; font-weight:bold; font-size:14px; background:#ffffff;">
                                            4 </td>
                                        <td colspan="4"
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            Panen </td>
                                    </tr>
                                    <!-- Sub Tahap 4.1 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            4.1 Proses Panen </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Cara panen tidak membebani udang maupun lingkungan.
                                            </div>
                                            <div class="bullet-line">∎ Rekomendasi panen dengan Bagan (penangkap dari jaring), Prayang (alat tangkap dari bambu), Ragah (tangkap dengan tangan),
                                                Jala, dan alat
                                                tangkap tradisional lainnya yang tidak membahayakan pangan dan lingkungan.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang cara panen dengan setrum/elektrik dan bahan kimia. </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Ditemukan pelanggaran: <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Mayor</b></i></div>
                                                <div class="bullet-line">∎ Udang tidak dibeli.</div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    {{-- Sub Tahap 4.2 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            4.2. Pasca Panen </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Setelah panen secepatnya dimasukkan dalam cool box
                                                dan es yang
                                                telah disediakan oleh PT. ATINA.</div>
                                            <div class="bullet-line">∎ Suhu dalam box sampai pengiriman di pabrik tidak
                                                lebih dari 4°C.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Bukan udang bermalam.</div>
                                            <div class="bullet-line">∎ Tidak terkontaminasi bahan kimia dan bakteri yang
                                                merugikan.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak
                                            mematuhi standar dan pelanggaran yang dilarang: <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Mayor</b></i></div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 4 ====== -->

                    <!-- ====== ISI LEMBAR 5 ====== -->
                    <div class="tab-pane fade" id="lembar5" role="tabpanel" aria-labelledby="lembar5-tab">
                        {{-- Konten dari kesepakatan5.blade.php --}}
                        <style>
                            .bullet-line {
                                padding-left: 14px;
                                text-indent: -8px;
                                margin-bottom: 0.25rem;
                            }
                        </style>
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <td style="border:1px solid black; width:5%; padding: 5px;">No</td>
                                        <td style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">STANDAR</td>
                                        <td style="border:1px solid black; width:15%; padding: 5px;">DILARANG</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">SANKSI</td>
                                    </tr>
                                </thead>

                                <tbody style="font-size:13px; line-height: 1.5;">

                                    <!-- Sub Tahap 4.2 Lanjutan -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ Lokasi, peralatan dan penanganan tidak
                                                    terkontaminasi bahan berbahaya dan jauh dari potensi kontaminasi hewan
                                                    ternak dan bakteri yang membahayakan.</div>
                                                <div class="bullet-line">∎ Hanya udang yang berasal dari tambak anggota dan
                                                    memenuhi persyaratan dapat diterima.</div>
                                                <div class="bullet-line">
                                                    ∎ Apabila mempunyai lebih dari 1 unit maka pengiriman harus dipisah
                                                    tidak boleh dicampur pada saat pengiriman ke PT. ATINA.
                                                </div>
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top: 3px">
                                                <div class="bullet-line">∎ Bahan kimia yang dilarang: Natrium Bisulfit,
                                                    Natrium Tripolifosfat (STP),
                                                    Natrium Metabisulfite, dan Malachite Green, Crystal Violet, dan senyawa
                                                    Tributyltin (TBT)
                                                </div>
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Udang tidak dibeli.</div>
                                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Tahap 5 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; font-weight:bold; font-size:14px; background:#ffffff;">
                                            5
                                        </td>
                                        <td colspan="4"
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            Lingkungan
                                        </td>
                                    </tr>

                                    <!-- Sub Tahap 5.1 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            5.1 Lokasi Tambak
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Lokasi tambak diarea pasang surut air laut.</div>
                                            <div class="bullet-line">∎ Memberikan bukti legalitas tanah tambak:
                                                Sertifikat/bukti pembayaran pajak/atau surat ijin yang diakui oleh
                                                pemerintah.</div>
                                            <div class="bullet-line">∎ Ketentuan Lahan Tambak: <br> WFM:
                                                Pembuatan/pendirian tambak maksimal tahun 1980.
                                                ASIC/Ecoshrimp: Pembuatan/pendirian tambak maksimal tahun 1999 apabila
                                                setelahnya harus mempunyai ijin dari pemerintah.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tambak dari hasil alih fungsi hutan mangrove dan dikawasan hutan lindung.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Ditemukan pelanggaran yang dilarang:
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Krisis</b></i></div>
                                                <div class="bullet-line">∎ Dikeluarkan dari anggota.</div>
                                            </div>
                                            Apabila pembuatan / berdirinya tambak:
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ Setelah Tahun 1999 dikeluarkan anggota/mempunyai
                                                    ijin yang sah.</div>
                                                <div class="bullet-line">∎ Setelah tahun 1980-1999: ASIC & Ecoshrimp.</div>
                                                <div class="bullet-line">∎ Sebelum tahun 1980: WFM.</div>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Sub Tahap 5.2 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            5.2 Pengelolaan dampak lingkungan
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Petambak berperan aktif dalam pengelolaan
                                                lingkungan.</div>
                                            <div class="bullet-line">∎ Mempertahankan atau menanam pohon mangrove disekitar
                                                area kegiatan budidaya, apabila ada pengurangan wajib mengganti di tempat
                                                lain.</div>
                                            <div class="bullet-line">∎ Tidak membuang air ke lokasi area pertanian.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            -
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Mayor</b></i></div>
                                                <div class="bullet-line">∎ Tetap menjadi anggota.</div>
                                                <div class="bullet-line">∎ Penangguhan anggota sampai ada perbaikan
                                                    pelanggaran.</div>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Sub Tahap 5.3 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            5.3 Penggunaan air
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Pengisian air untuk bididaya dari pasang ssurut air laut.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak diperbolehkan menggunakan air sumur dibawah 5 ppt untuk kegiatan budidaya.
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Mayor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Tidak menggunakan lagi air sumur untuk keperluan
                                                    budidaya.</div>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Sub Tahap 5.4 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            5.4 Pembuangan air
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Pertukaran air harian rata-rata per tambak tidak
                                                melebihi 10% dari volume tambak, dihitung selama seluruh siklus produksi.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            -</td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 5 ====== -->

                    <!-- ====== ISI LEMBAR 6 ====== -->
                    <div class="tab-pane fade" id="lembar6" role="tabpanel" aria-labelledby="lembar6-tab">
                        {{-- Konten dari kesepakatan6.blade.php --}}
                        <style>
                            .bullet-line {
                                padding-left: 14px;
                                text-indent: -8px;
                                margin-bottom: 0.25rem;
                            }
                        </style>
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <td style="border:1px solid black; width:5%; padding: 5px;">No</td>
                                        <td style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">STANDAR</td>
                                        <td style="border:1px solid black; width:15%; padding: 5px;">DILARANG</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">SANKSI</td>
                                    </tr>
                                </thead>
                                <tbody style="font-size:13px; line-height: 1.5;">
                                    <!-- Sub Tahap 5.4 Lanjutan -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ Untuk mencegah pencemaran limbah, air limbah
                                                    tambak tidak
                                                    boleh dibuang ke badan air tawar atau area pertanian.</div>
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                        </td>
                                    </tr>
                                    {{-- Tahap 6 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; font-weight:bold; font-size:14px; background:#ffffff;">
                                            6 </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            Sosial </td>
                                        <td
                                            style="border:1px solid black; font-size:14px; padding:8px; background:#ffffff;">
                                            Budidaya udang harus
                                            dilakukan dengan cara yang bertanggung jawab secara sosial, yang tidak
                                            membahayakan mata pencaharian
                                            para petani udang dan masyarakat. </td>
                                        <td
                                            style="border:1px solid black; font-size:14px; padding:8px; background:#ffffff;">
                                            - </td>
                                        <td
                                            style="border:1px solid black; font-size:14px; padding:8px; background:#ffffff;">
                                            - </td>
                                    </tr>
                                    <!-- Sub Tahap 6.1 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            6.1
                                            Tenaga Kerja </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Tidak ada pekerja dibawah usia minimum sesuai dengan
                                                peraturan Nasional dan
                                                ILO, pekerja muda (15-18 tahun) boleh bekerja ditambak, dengan catatan:
                                                tidak melakukan pekerjaan
                                                berat yang membahayakan pekerja, termasuk dengan zat dan bahan kimia
                                                berbahaya.</div>
                                            <div class="bullet-line">∎ Pekerja anak (dibawah 15 tahun): tidak boleh bekerja
                                                ditambak.</div>
                                            <div class="bullet-line">∎ Tidak ada kekerasan, pelecehan terhadap pekerja baik
                                                secara verbal maupun
                                                Tindakan.</div>
                                            <div class="bullet-line">∎ Pekerja memiliki kebebasan berserikat.</div>
                                            <div class="bullet-line">∎ Kesetaraan dan non-diskriminasi.</div>
                                            <div class="bullet-line">∎ Setiap pekerja berhak menerima pelatihan K3.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Dilarang memperkerjakan anak dibawah umur.</div>
                                            <div class="bullet-line">∎ Tidak ada kerja paksa, perdagangan manusia atau
                                                praktik perbudakan.</div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Ditemukan
                                            pelanggaran yang dilarang: <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    {{-- Sub Tahap 6.2 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            6.2
                                            Pengupahan </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div class="bullet-line">∎ Semua pekerja resmi dan upah yang layak.</div>

                                            {{-- INI ADALAH INPUT FIELD BARU --}}
                                            <div class="bullet-line"
                                                style="margin-top: 12px; font-size: 13px; line-height: 1.8;"> <span
                                                    style="font-weight: bold;">∎</span> Sistem pengupahan dengan:
                                                <em>(coret yang tidak perlu)</em>
                                                <br>
                                                Bulanan/harian : Rp
                                                <input type="number" name="upah_nominal"
                                                    class="form-control form-control-sm d-inline"
                                                    style="width: 120px; border: none; border-bottom: 1px dotted black; text-align: center; background: transparent; padding: 0;">
                                                /
                                                <input type="text" name="upah_periode"
                                                    class="form-control form-control-sm d-inline" placeholder="bulan/hari"
                                                    style="width: 100px; border: none; border-bottom: 1px dotted black; text-align: center; background: transparent; padding: 0;">
                                                <br>
                                                Persentase hasil: udang
                                                <input type="number" name="persen_udang"
                                                    class="form-control form-control-sm d-inline"
                                                    style="width: 50px; border: none; border-bottom: 1px dotted black; text-align: center; background: transparent; padding: 0;">
                                                %
                                                <select name="jenis_udang" class="form-select form-select-sm d-inline"
                                                    style="border: none; border-bottom: 1px dotted black; width: 90px; background: transparent; padding: 0.25rem;">
                                                    <option value="bersih">Bersih</option>
                                                    <option value="kotor">Kotor</option>
                                                </select>
                                                ; ikan
                                                <input type="number" name="persen_ikan"
                                                    class="form-control form-control-sm d-inline"
                                                    style="width: 50px; border: none; border-bottom: 1px dotted black; text-align: center; background: transparent; padding: 0;">
                                                %
                                                <select name="jenis_ikan" class="form-select form-select-sm d-inline"
                                                    style="border: none; border-bottom: 1px dotted black; width: 90px; background: transparent; padding: 0.25rem;">
                                                    <option value="bersih">Bersih</option>
                                                    <option value="kotor">Kotor</option>
                                                </select>
                                                <br>
                                                Lainnya:
                                                <input type="text" name="lainnya"
                                                    class="form-control form-control-sm d-inline"
                                                    style="border: none; border-bottom: 1px dotted black; width: 70%; background: transparent; padding: 0;">
                                            </div>
                                            {{-- AKHIR DARI INPUT FIELD BARU --}}

                                            <div class="bullet-line">∎ Sistem pinjaman sementara atau dalam waktu tertentu
                                                disepakati antar pemberi
                                                kerja dan penerima kerja dijelaskan dalam dokumen terpisah.</div>
                                            <div class="bullet-line">∎ Pekerja mendapat Jaminan Kesehatan.</div>
                                            <div class="bullet-line">∎ Tidak ada pemotongan hak gaji ketika mengundurkan
                                                diri atau selama bekerja.
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dilarang tidak
                                            membayar upah. </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Mayor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                                <div class="bullet-line">∎ Penangguhan anggota sampai ada perbaikan
                                                    pelanggaran.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    {{-- Sub Tahap 6.3 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            6.3
                                            Komunitas </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Menghargai
                                            masyarakat sekitar tambak, akses masyarakat lokal tidak terganggu. </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Tidak boleh ada
                                            konflik pada masyarakat sekitar.</td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    {{-- Sub Tahap 6.4 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            6.4
                                            Kebebasan berorganisasi </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Setiap pekerja
                                            tambak diberi kebebasan untuk berkelompok dan berorganisasi, dan mendapat
                                            kesempatan menyampaikan
                                            pendapat. </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Pelarangan
                                            berorganiasasi, mendapat intimidasi ketika berkelompok. </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 6 ====== -->

                    <!-- ====== ISI LEMBAR 7 ====== -->
                    <div class="tab-pane fade" id="lembar7" role="tabpanel" aria-labelledby="lembar7-tab">
                        {{-- Konten dari kesepakatan7.blade.php --}}
                        <style>
                            .bullet-line {
                                padding-left: 14px;
                                text-indent: -8px;
                                margin-bottom: 0.25rem;
                            }
                        </style>
                        <div class="table-responsive">
                            <table style="border:1px solid black; border-collapse:collapse; font-size:14px; width:100%;">
                                <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:15px;">
                                    <tr>
                                        <td style="border:1px solid black; width:5%; padding: 5px;">No</td>
                                        <td style="border:1px solid black; width:20%; padding: 5px;">TAHAPAN</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">STANDAR</td>
                                        <td style="border:1px solid black; width:15%; padding: 5px;">DILARANG</td>
                                        <td style="border:1px solid black; width:30%; padding: 5px;">SANKSI</td>
                                    </tr>
                                </thead>
                                <tbody style="font-size:13px; line-height: 1.5;">
                                    <!-- Sub Tahap 6.5 -->
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; background:#ffffff;">
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            6.5. Training
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            Setiap pekerja medapatkan training baik dari pemberi kerja atau pihak lain,
                                            Adapun
                                            jenis-jenis training di antaranya:
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ SOP budidaya.</div>
                                                <div class="bullet-line">∎ Kesehatan dan keselamatan kerja</div>
                                                <div class="bullet-line">∎ Kebencanaan/darurat.</div>
                                                <div class="bullet-line">∎ Hubungan kerja.</div>
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            -</td>
                                        <td
                                            style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i>.</div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Tahap 7 --}}
                                    <tr>
                                        <td
                                            style="border:1px solid black; padding: 8px; text-align:center; font-weight:bold; font-size:14px; background:#ffffff;">
                                            7
                                        </td>
                                        <td
                                            style="border:1px solid black; font-weight:bold; font-size:14px; padding:8px; background:#ffffff;">
                                            Dokumen kegiatan budidaya</td>
                                        <td
                                            style="border:1px solid black; font-size:14px; padding:8px; background:#ffffff; vertical-align:top;">
                                            Dokumentasi Kegiatan budidaya tersimpan. <br>
                                            Budidaya udang harus menunjukkan tanggung jawab sosial atas manfaatnya bagi
                                            masyarakat setempat.
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ Minimimun memiliki salah satu antaran lain:
                                                    Sertifikat CBIB/Bukti
                                                    legalitas lahan (Copy Sertifikat, SPPT, atau Ijin Usaha).</div>
                                                <div class="bullet-line">∎ Setiap pembelian benur, bahan penunjang nota
                                                    disimpan dengan rapi dan
                                                    tercatat.</div>
                                                <div class="bullet-line">∎ Setiap penjualan hasil perikanan tecatat dan
                                                    nota disimpan.</div>
                                                <div class="bullet-line">∎ Dokumen tersimpan minimal 3 tahun.</div>
                                            </div>
                                        </td>
                                        <td
                                            style="border:1px solid black; font-size:14px; padding:8px; background:#ffffff; vertical-align:top;">
                                            - </td>
                                        <td
                                            style="border:1px solid black; font-size:14px; padding:8px; background:#ffffff; vertical-align:top;">
                                            <div style="margin-top:3px;">
                                                <div class="bullet-line">∎ <i><b>Sanksi Kategori Minor</b></i></div>
                                                <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <p class="fw-bold text-success p-3" style="background-color: #e6f7ff; border-radius: 5px;">
                            Anda telah sampai di lembar terakhir.
                            Silakan centang kotak persetujuan dan berikan tanda tangan di bawah untuk melanjutkan.
                        </p>
                    </div>
                    <!-- ====== AKHIR ISI LEMBAR 7 ====== -->
                </div>

                <!-- ====== [PERBAIKAN] BLOK PERSETUJUAN (SEBELUM TTD) ====== -->
                <div class="form-check mt-4 p-3 border rounded" style="background-color: #f8f9fa;">
                    <input class="form-check-input" type="checkbox" id="setuju_checkbox" name="status_persetujuan"
                        value="setuju" required disabled>
                    <label class="form-check-label fw-bold" for="setuju_checkbox">
                        Saya telah membaca dan menyetujui SEMUA 7 LEMBAR kesepakatan di atas.
                    </label>
                    <small id="agreementWarning" class="form-text text-danger d-block mt-1">
                        *Harap baca semua lembar (klik semua tab sampai "Lembar 7") untuk mengaktifkan kotak persetujuan
                        ini.
                    </small>
                </div>
                <!-- ====== AKHIR BLOK PERSETUJUAN ====== -->


                <!-- 3. TANDA TANGAN & PERSETUJUAN (BLOK BARU DARI LEMBAR 7) -->
                <div class="mt-4">
                    <p>Demikian surat kesepakatan standar budidaya udang windu Ecoshrimp ini sudah dipahami, apabila
                        terdapat pelanggaran dalam kesepakatan ini yang tidak diketahui oleh PT. ATINA petambak dengan
                        sukarela menyampaikan dan menerima ketentuan dalam standar ini dan setiap tambak akan diinspeksi
                        minimal 1 kali dalam setahun.</p>

                    <div class="table-responsive">
                        <table
                            style="width: 100%; border: 1px solid black; border-collapse: collapse; text-align: center; font-size: 13px;">
                            <thead style="font-size: 14px;">
                                <tr>
                                    <th style="border: 1px solid black; padding: 6px; width: 25%;">PETAMBAK / PENGELOLA
                                    </th>
                                    <th style="border: 1px solid black; padding: 6px; width: 25%;">
                                        ISTRI / KELUARGA PEREMPUAN<br>
                                        <small><em>(Coret apabila tidak ada)</em></small>
                                    </th>
                                    <th style="border: 1px solid black; padding: 6px; width: 25%;">PENJAGA TAMBAK</th>
                                    <th style="border: 1px solid black; padding: 6px; width: 25%;">PT. ALTER TRADE
                                        INDONESIA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="height: 150px; vertical-align: top;">
                                    {{-- Petambak --}}
                                    <td style="border: 1px solid black; padding: 6px;">
                                        <canvas id="signature-petambak" class="signature-canvas"
                                            style="border:1px solid #ccc; width:100%; height:120px; background-color: #f8f9fa;"></canvas>
                                        <button type="button" id="clear-petambak"
                                            class="btn btn-outline-warning btn-sm mt-2 clear-signature">Hapus</button>
                                        <input type="hidden" name="ttd_petambak" id="ttd_petambak">
                                    </td>

                                    {{-- Istri --}}
                                    <td style="border: 1px solid black; padding: 6px;">
                                        <canvas id="signature-istri" class="signature-canvas"
                                            style="border:1px solid #ccc; width:100%; height:120px; background-color: #f8f9fa;"></canvas>
                                        <button type="button" id="clear-istri"
                                            class="btn btn-outline-warning btn-sm mt-2 clear-signature">Hapus</button>
                                        <input type="hidden" name="ttd_istri" id="ttd_istri">
                                    </td>

                                    {{-- Penjaga --}}
                                    <td style="border: 1px solid black; padding: 6px;">
                                        <canvas id="signature-penjaga" class="signature-canvas"
                                            style="border:1px solid #ccc; width:100%; height:120px; background-color: #f8f9fa;"></canvas>
                                        <button type="button" id="clear-penjaga"
                                            class="btn btn-outline-warning btn-sm mt-2 clear-signature">Hapus</button>
                                        <input type="hidden" name="ttd_penjaga" id="ttd_penjaga">
                                    </td>

                                    {{-- PT ATI (PLACEHOLDER) --}}
                                    <td
                                        style="border: 1px solid black; padding: 6px; vertical-align: middle; background: #eee;">
                                        <div style="color: #6c757d; font-style: italic; font-size: 12px;">
                                            (Akan ditandatangani oleh<br>PT. ATINA<br>saat proses approval)
                                        </div>
                                        <input type="hidden" name="ttd_pt" id="ttd_pt" value="">
                                    </td>
                                </tr>

                                {{-- Baris Nama --}}
                                <tr style="height: 40px;">
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Nama: <input type="text" name="nama_petambak"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: 70%;"
                                            required>
                                    </td>
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Nama: <input type="text" name="nama_istri"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: 70%;">
                                    </td>
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Nama: <input type="text" name="nama_penjaga"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: 70%;">
                                    </td>
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Nama: <input type="text" name="nama_pt" value="Harry Yuli Susanto" readonly
                                            class="form-control form-control-sm"
                                            style="border: none; background: transparent; display: inline; width: 70%;">
                                    </td>
                                </tr>

                                {{-- Baris Tanggal --}}
                                <tr style="height: 40px;">
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Tanggal: <input type="date" name="tgl_petambak"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: auto;"
                                            required>
                                    </td>
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Tanggal: <input type="date" name="tgl_istri"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: auto;">
                                    </td>
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Tanggal: <input type="date" name="tgl_penjaga"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: auto;">
                                    </td>
                                    <td style="border: 1px solid black; text-align: left; padding: 4px;">
                                        Tanggal: <input type="date" name="tgl_pt"
                                            class="form-control form-control-sm"
                                            style="border: none; border-bottom: 1px dotted black; background: transparent; display: inline; width: auto;"
                                            readonly>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-3"><i>Note:<br>
                            1). Siklus budidaya adalah pergantian masa budidaya yang ditentukan berdasarkan pengeringan dan
                            tebar benih. <br>
                            2). Pararel produksi adalah pengelolaan/manajemen budidaya yang lebih dari satu unit dikelola
                            oleh penanggung jawab/pengelola yang sama. <br>
                            3). ICS (Internal Control System) adalah depertemen yang bertugas untuk mengawasi dan pembinaan
                            standar biasa disebut Petugas Lapangan PT. ATINA.
                        </i></p>

                </div>

                <!-- 4. TOMBOL NAVIGASI FINAL -->
                <div class="d-flex justify-content-between align-items-center mt-5">
                    <button type="button" class="btn btn-secondary" id="btnBackToStep9">
                        <i class="bi bi-arrow-left"></i> Kembali ke Step 9
                    </button>

                    <button type="button" class="btn btn-success btn-lg" id="btnFinalSubmit">
                        <i class="bi bi-check-circle-fill"></i> Simpan & Selesaikan Pendaftaran
                    </button>
                </div>
            </form> {{-- End form --}}
        </div> {{-- End card-body --}}
    </div> {{-- End card --}}
@endsection


{{--
==================================================================================
SCRIPT SECTION (PERBAIKAN)
==================================================================================
--}}
@push('scripts')
    {{-- Library untuk Tanda Tangan, Pop-up, dan Offline DB --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/idb.js') }}"></script> {{-- Pastikan path ini benar --}}

    <script>
        document.addEventListener("DOMContentLoaded", async function() {

            // --- 1. DEFINISI VARIABEL UTAMA ---
            const formStep10 = document.getElementById('form-step10');
            const storeName = "step10"; // Nama store di IndexedDB

            const lastTabButton = document.getElementById('lembar7-tab'); // Tombol tab terakhir
            const urlParams = new URLSearchParams(window.location.search);
            const currentReg = urlParams.get('reg'); // Ambil 'reg' dari URL

            // [BARU] Ambil checkbox "Setuju"
            const setujuCheckbox = document.getElementById('setuju_checkbox');
            const agreementWarning = document.getElementById('agreementWarning');

            // !! BARU: Logika untuk multiple signature pads
            const signaturePads = {}; // Objek untuk menampung signature pad instances
            const signatureConfigs = [{
                    id: 'petambak'
                },
                {
                    id: 'istri'
                },
                {
                    id: 'penjaga'
                },
                // { id: 'pt' } // <-- TTD PT tidak diinisialisasi, karena itu untuk approval
            ];

            signatureConfigs.forEach(sig => {
                const canvas = document.getElementById(`signature-${sig.id}`);
                const clearBtn = document.getElementById(`clear-${sig.id}`);

                // [PERBAIKAN 1]: Menggunakan ID yang benar (ttd_petambak, bukan ttd-petambak)
                const hiddenInput = document.getElementById(`ttd_${sig.id}`);

                if (!canvas) return; // Safety check

                const pad = new SignaturePad(canvas, {
                    backgroundColor: 'rgb(248, 249, 250)', // Samakan dengan style canvas
                    penColor: 'black'
                });
                signaturePads[sig.id] = pad; // Simpan instance pad-nya

                const savePad = () => {
                    const dataURL = pad.isEmpty() ? "" : pad.toDataURL('image/png');
                    if (hiddenInput) hiddenInput.value = dataURL;

                    // [PERBAIKAN 2]: Menggunakan template literal yang benar (dgn backtick `)
                idb.saveDraft(currentReg, `ttd_${sig.id}`, dataURL, storeName);
            };

            clearBtn.addEventListener('click', (e) => {
                e.preventDefault(); // Cegah form submit jika tombol ada di dalam form
                pad.clear();
                savePad();
            });

            // [PERBAIKAN 3]: Ganti 'mouseup' & 'touchend' ke 'endStroke'
            // Ini lebih efisien dan menangkap semua cara user selesai menulis
            pad.addEventListener('endStroke', savePad);

            // Nonaktifkan pad saat load
            pad.off();
            canvas.style.pointerEvents = 'none';
            canvas.style.opacity = '0.7';
            clearBtn.disabled = true;
        });
        // --- AKHIR BLOK TTD BARU ---

        // --- 2. FUNGSI-FUNGSI BANTU ---
        function resizeCanvas() {
            // Atur ulang ukuran canvas saat layar resize/load
            const ratio = Math.max(window.devicePixelRatio || 1, 1);

            signatureConfigs.forEach(sig => {
                const canvas = document.getElementById(`signature-${sig.id}`);
                if (!canvas) return;
                const pad = signaturePads[sig.id];

                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                if (pad) pad.fromData(pad.toData()); // Gambar ulang tanda tangan
            });
        }

        // --- 3. INISIALISASI HALAMAN ---
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas(); // Panggil saat load

        // Cek REG Wajib ada
        if (!currentReg) {
            Swal.fire('Error!', 'Nomor Pendaftaran (REG) tidak ditemukan di URL.', 'error')
                .then(() => window.location.href = `{{ route('registration.step1.create') }}`);
            return;
        }

        // Inisialisasi IndexedDB
        await idb.initDraft(); // Pastikan idb.js-mu sudah di-update untuk mengenal 'step10'

        // --- 4. MEMUAT & MENGISI DATA DRAF DARI IDB ---
        try {
            // Buat objek untuk restore signature pads
            const padsToRestore = {};
            if (signaturePads.petambak) padsToRestore.ttd_petambak = {
                pad: signaturePads.petambak
            };
            if (signaturePads.istri) padsToRestore.ttd_istri = {
                pad: signaturePads.istri
            };
            if (signaturePads.penjaga) padsToRestore.ttd_penjaga = {
                pad: signaturePads.penjaga
            };

            // Restore form (termasuk checkbox 'setuju', nama, tgl, upah, dll)
            await idb.restoreDraftToForm(formStep10, currentReg, [storeName], padsToRestore);

            // Cek apakah TTD sudah diaktifkan sebelumnya
            const draft = await idb.getDraft(currentReg, storeName);
            if (draft.signatures_enabled === true) {
                // Jika sudah diaktifkan, langsung aktifkan
                signatureConfigs.forEach(sig => {
                    const canvas = document.getElementById(`signature-${sig.id}`);
                    const clearBtn = document.getElementById(`clear-${sig.id}`);
                    if (signaturePads[sig.id]) signaturePads[sig.id].on();
                    if (canvas) {
                        canvas.style.pointerEvents = 'auto';
                        canvas.style.opacity = '1';
                    }
                    if (clearBtn) clearBtn.disabled = false;
                });
                // Aktifkan juga checkbox setuju
                setujuCheckbox.disabled = false;
                agreementWarning.style.display = 'none';
            }

        } catch (e) {
            console.error("Gagal memuat draf Step 10:", e);
        }

        // --- 5. PENGATURAN EVENT LISTENER ---

        // Auto-save form (untuk SEMUA input: checkbox setuju, nama, tanggal, upah, dll)
        idb.setupAutoSave(formStep10, () => currentReg, storeName);

        // Event Listener untuk Tab Persetujuan
        // Saat tab terakhir (lembar 7) ditampilkan...
        lastTabButton.addEventListener('shown.bs.tab', async function(event) {

            // Cek apakah TTD sudah di-enable
            const draft = await idb.getDraft(currentReg, storeName);
            if (draft.signatures_enabled === true)
        return; // Sudah diaktifkan, jangan tampilkan pop-up lagi

            // [UPDATE] Aktifkan CHECKBOX SETUJU
            setujuCheckbox.disabled = false;
            agreementWarning.style.display = 'none';

            // [UPDATE] Aktifkan semua pad TTD
            signatureConfigs.forEach(sig => {
                const canvas = document.getElementById(`signature-${sig.id}`);
                const clearBtn = document.getElementById(`clear-${sig.id}`);
                if (signaturePads[sig.id]) signaturePads[sig.id].on();
                if (canvas) {
                    canvas.style.pointerEvents = 'auto';
                    canvas.style.opacity = '1';
                }
                if (clearBtn) clearBtn.disabled = false;
            });

            // Simpan status 'aktif' ke IDB
            await idb.saveDraft(currentReg, 'signatures_enabled', true, storeName);

            // Beri notifikasi kecil
            Swal.fire({
                title: 'Persetujuan Siap',
                text: 'Anda telah membaca semua lembar. Silakan centang kotak persetujuan dan berikan tanda tangan.',
                icon: 'info',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        });

        // Tombol Kembali ke Step 9
        document.getElementById("btnBackToStep9").addEventListener("click", () => {
            window.location.href =
                `{{ route('registration.step9.create') }}?reg=${encodeURIComponent(currentReg)}`;
        });

        // Tombol Submit Final
        document.getElementById("btnFinalSubmit").addEventListener("click", async () => {

            // [UPDATE] VALIDASI 1: Cek apakah Checkbox Setuju sudah dicentang
            if (!setujuCheckbox.checked) {
                // Cek dulu apakah checkboxnya masih disabled
                if (setujuCheckbox.disabled) {
                    return Swal.fire('Belum Selesai',
                        'Anda harus membaca semua 7 lembar kesepakatan terlebih dahulu (klik semua tab sampai "Lembar 7").',
                        'warning');
                } else {
                    return Swal.fire('Persetujuan Diperlukan',
                        'Anda harus mencentang kotak "Saya telah membaca dan menyetujui..."',
                        'warning');
                }
            }

            // [UPDATE] VALIDASI 2: Cek TTD Petambak (wajib)
            if (signaturePads.petambak && signaturePads.petambak.isEmpty()) {
                document.getElementById('signature-petambak').style.borderColor = 'red';
                return Swal.fire('Tanda Tangan Diperlukan',
                    'Tanda tangan "Petambak / Pengelola" wajib diisi.', 'warning');
            } else {
                document.getElementById('signature-petambak').style.borderColor = '#ccc';
            }

            // [UPDATE] VALIDASI 3: Cek form (nama & tgl petambak)
            if (!formStep10.checkValidity()) {
                formStep10.reportValidity(); // Tampilkan 'required' bubble
                return Swal.fire('Data Belum Lengkap',
                    'Harap isi "Nama" dan "Tanggal" di bawah tanda tangan Petambak.',
                    'warning');
            }

            // Konfirmasi terakhir
            const result = await Swal.fire({
                title: 'Selesaikan Pendaftaran?',
                text: "Pastikan semua data sudah benar. Data akan dikirim ke server dan tidak bisa diubah lagi.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Ya, Selesaikan!',
                cancelButtonText: 'Batal',
            });

            if (!result.isConfirmed) return; // Batal jika user menekan 'Batal'

            // Tandai step 10 selesai di IDB
            await idb.saveDraft(currentReg, 'step10_completed', true, storeName);

            // Cek koneksi
            if (navigator.onLine) {
                // Jika ONLINE, kirim data
                await submitFinalDataToServer(currentReg);
            } else {
                // Jika OFFLINE, simpan di draft
                const offlineResult = await Swal.fire({
                    title: 'Anda Sedang Offline',
                    html: "Data Anda aman tersimpan di draf.<br>Anda dapat kembali ke beranda atau tetap di halaman ini. Draf akan dikirim otomatis saat kembali online.",
                    icon: 'info',
                    showCancelButton: true,
                    // [PERBAIKAN] Menggunakan URL yang benar untuk "Beranda"
                    // Ganti '/dashboard/inspektur' jika URL beranda-mu berbeda
                    confirmButtonText: 'Kembali ke Beranda',
                    cancelButtonText: 'Tetap di Halaman Ini',
                    reverseButtons: true // Agar tombol biru (Beranda) ada di kanan
                });

                if (offlineResult.isConfirmed) {
                    // [PERBAIKAN] Arahkan ke route dashboard. Ganti jika salah.
                    // Menggunakan url() helper agar lebih aman
                    window.location.href = '{{ url('/registration/start') }}';
                }
            }
        });

        // --- 6. FUNGSI SUBMIT FINAL (PINDAHAN DARI STEP 9) ---
        async function submitFinalDataToServer(regToSubmit) {

            // (Kita nonaktifkan sementara sesuai permintaanmu di chat sebelumnya)
            // ==========================================================
            // ===== LOGIKA FINALIZE DINONAKTIFKAN SEMENTARA =========
            // ==========================================================
            // console.log("Fungsi submitFinalDataToServer dipanggil, tapi logika fetch dinonaktifkan sementara.");

            // // HANYA UNTUK TESTING VIEW:
            // Swal.fire('TESTING BERHASIL', 'Fungsi submit dipanggil. (Logika fetch dinonaktifkan sementara).', 'success')
            //    .then(() => window.location.href = '/dashboard/inspektur'); // Pura-pura redirect
            // return;
            // ==========================================================


            Swal.fire({
                title: 'Menggabungkan & Mengirim Data...',
                text: `Mencoba mengirim data untuk REG: ${regToSubmit}`,
                didOpen: () => Swal.showLoading(),
                allowOutsideClick: false
            });

            // PENTING: Pastikan 'step10' ada di array ini
            const allStepNames = [
                'step1', 'step2', 'step3', 'step4', 'step5', 'step6', 'step7',
                'step8', 'step9', 'step10'
            ];

            const combinedData = await idb.getCombinedDraft(regToSubmit, allStepNames);
            combinedData.reg = regToSubmit; // Tambahkan REG ke data

            try {
                const response = await fetch("{{ route('registration.finalize') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(combinedData)
                });

                const responseData = await response.json();

                if (response.ok) {
                    // SUKSES
                    await idb.deleteAllDraftsForReg(regToSubmit); // Hapus semua draf
                    Swal.fire('Sukses!', 'Pendaftaran berhasil dikirim dan menunggu approval.',
                            'success')
                        .then(() => window.location.href =
                        '/dashboard/inspektur'); // Arahkan ke dashboard
                    return;
                }

                // GAGAL: REG BENTROK (422)
                if (response.status === 422 && responseData.errors && responseData.errors.reg) {
                    const {
                        value: newReg
                    } = await Swal.fire({
                        title: 'Nomor Pendaftaran Bentrok!',
                        html: `Nomor REG "<b>${regToSubmit}</b>" sudah digunakan di server.<br>Silakan masukkan nomor pendaftaran baru untuk draft ini.`,
                            icon: 'warning',
                            input: 'number',
                            inputLabel: 'Nomor Pendaftaran Baru',
                            inputPlaceholder: 'Masukkan nomor unik baru',
                            showCancelButton: true,
                            confirmButtonText: 'Simpan & Kirim Ulang',
                            cancelButtonText: 'Batal',
                            inputValidator: (value) => {
                                if (!value) return 'Anda harus mengisi nomor baru!';
                                if (value == regToSubmit)
                                return 'Nomor baru tidak boleh sama dengan yang lama!';
                            }
                        });

                        if (newReg) {
                            Swal.fire({
                                title: 'Mengganti Nomor REG...',
                                text: 'Mohon tunggu...',
                                didOpen: () => Swal.showLoading()
                            });
                            await idb.renameAllDraftsForReg(regToSubmit, newReg); // Ganti nama REG di IDB
                            Swal.close();
                            await submitFinalDataToServer(newReg); // Coba submit lagi dengan REG baru
                        }
                    } else {
                        // GAGAL: Validasi Lainnya (termasuk TTD / 'Setuju' kosong)
                        let errorMessage = responseData.message || 'Terjadi kesalahan di server.';
                        if (responseData.errors) {

                            if (responseData.errors.status_persetujuan) {
                                errorMessage = 'Anda harus mencentang kotak "Saya menyetujui..."';
                            } else if (responseData.errors.ttd_petambak) {
                                errorMessage = 'Tanda tangan Petambak wajib diisi.';
                            } else if (responseData.errors.nama_petambak) {
                                errorMessage = 'Nama Petambak wajib diisi.';
                            } else if (responseData.errors.tgl_petambak) {
                                errorMessage = 'Tanggal TTD Petambak wajib diisi.';
                            } else {
                                errorMessage = Object.values(responseData.errors).flat().join('<br>');
                            }
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Validasi!',
                            html: errorMessage
                        });
                    }
                } catch (error) {
                    // GAGAL: Jaringan Error
                    console.error('Fetch Error:', error);
                    Swal.fire('Error Jaringan!',
                        'Gagal terhubung ke server. Data Anda tetap aman di draf. Coba lagi nanti.',
                        'error');
                }
            }

        });
    </script>
@endpush
