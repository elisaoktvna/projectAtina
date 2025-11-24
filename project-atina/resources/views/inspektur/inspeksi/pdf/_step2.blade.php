@php
    // Helper untuk checkbox (menampilkan centang '✔' atau spasi ' ')
    $check = fn($val) => !empty($val) ? '✔' : ' ';
    // Helper untuk radio button (menampilkan centang '✔' pada opsi yang sesuai)
    $radio = fn($val, $expected) => isset($val) && $val == $expected ? '✔' : ' ';
    // Helper $box untuk checkbox Dejavu Sans (kotak dicentang/kosong)
    $box = fn($arr, $expected) => is_array($arr) && in_array($expected, $arr) ? '☑' : '☐';

    // PASTIKAN $getData DITERIMA DARI PARENT VIEW
    if (!isset($getData)) {
        // Fallback jika lupa di-pass dari report.blade.php (walaupun seharusnya di-pass)
        $getData = fn($key) => $form[$key] ?? null;
    }
@endphp

<style>
    /* ... (Kode CSS Anda) ... */
    .content {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        /* Tambahkan padding bawah untuk ruang footer */
        padding-bottom: 30pt;
    }

    h5 {
        font-size: 11px;
        font-weight: bold;
        border-bottom: 1px solid #000;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 5px;
        font-size: 10px;
        page-break-inside: avoid;
    }

    table,
    th,
    td {
        border: 1px solid #000;
        padding: 2px 3px;
    }

    th {
        background-color: #f2f2f2;
        text-align: center;
        font-weight: bold;
        vertical-align: middle;
    }

    td {
        vertical-align: top;
    }

    .text-center {
        text-align: center;
    }

    .small-text {
        font-size: 9px;
    }

    .checkbox-container {
        white-space: nowrap;
        font-family: DejaVu Sans, sans-serif;
    }
    /* ... (akhir CSS Anda) ... */
</style>

<div class="content">

    <h5>5. Detail Panen, Bahan Penunjang & Budidaya</h5>

    {{-- PANEN WINDU --}}
    <div style="margin-left:5px; margin-top:5px; font-size:10px;">➤ <strong>Windu</strong></div>
    <table style="font-size:9px;">
        <thead>
            <tr>
                <th style="width: 18%;">Periode</th>
                <th style="width: 13%;">Total Panen (kg)</th>
                <th style="width: 12%;">Petak Panen</th>
                <th style="width: 12%;">Pembeli</th>
                <th style="width: 45%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $panenWindu = array_filter($form['panen_windu'] ?? [], 'array_filter'); @endphp
            @forelse($panenWindu as $row)
                @php
                    // **PERBAIKAN:** Konversi string JSON atau array dengan benar
                    $keteranganData = $row['keterangan'] ?? [];
                    if (is_string($keteranganData)) {
                        $decoded = json_decode($keteranganData, true);
                        $keteranganArr = is_array($decoded) ? $decoded : [$keteranganData];
                    } else {
                        $keteranganArr = is_array($keteranganData) ? $keteranganData : [];
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $row['mulai'] ?? '-' }} s/d {{ $row['selesai'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['total_panen'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['petak'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['pembeli'] ?? '-' }}</td>
                    <td style="line-height: 1.3;">
                        {{-- MENGGUNAKAN {!! $box !!} --}}
                        <span class="checkbox-container">
                            {!! $box($keteranganArr, 'Sudah') !!} Sudah &nbsp;
                            {!! $box($keteranganArr, 'Rencana') !!} Rencana &nbsp;
                            {!! $box($keteranganArr, 'Baik') !!} Baik &nbsp;
                            {!! $box($keteranganArr, 'Cukup') !!} Cukup &nbsp;
                            {!! $box($keteranganArr, 'Kurang') !!} Kurang &nbsp;
                            {!! $box($keteranganArr, 'Gagal') !!} Gagal
                        </span><br>
                        <span class="checkbox-container">
                            {!! $box($keteranganArr, 'Total') !!} Total / &nbsp;
                            {!! $box($keteranganArr, 'Culik') !!} Culik / &nbsp;
                            {!! $box($keteranganArr, 'Sisa') !!} Sisa
                        </span>
                        {{ $row['keterangan_text'] ?? '' }}
                    </td>
                </tr>
            @empty
                {{-- Template baris kosong --}}
                <tr>
                    <td colspan="5" style="padding: 10px 3px;">
                        <div style="font-weight: bold; margin-bottom: 5px;">Windu</div>
                        <table style="border: none; width: 100%;">
                            <tr style="border: none;">
                                <td style="border: 1px solid #000; height: 15px;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000; font-size: 8px;">
                                    Sudah / Rencana ; Total / Culik / Sisa <br>
                                    Sudah / Rencana ; Baik / Cukup / Kurang / Gagal
                                </td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #000; height: 15px;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000; font-size: 8px;">
                                    Sudah / Rencana ; Baik / Cukup / Kurang / Gagal <br>
                                    Total / Culik / Sisa
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PANEN SPESIES LAINNYA --}}
    <div style="margin-left:5px; margin-top:5px; font-size:10px;">➤ <strong>Spesies lainnya</strong></div>
    <table style="font-size:9px;">
        <thead>
            <tr>
                <th style="width: 18%;">Periode</th>
                <th style="width: 12%;">Total Panen (kg)</th>
                <th style="width: 15%;">Spesies</th>
                <th style="width: 12%;">Petak Panen</th>
                <th style="width: 13%;">Pembeli</th>
                <th style="width: 30%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $panenLain = array_filter($form['spesies_lainnya'] ?? [], 'array_filter'); @endphp
            @forelse($panenLain as $row)
                @php
                    // **PERBAIKAN:** Konversi string JSON atau array dengan benar
                    $keteranganData = $row['keterangan'] ?? [];
                    if (is_string($keteranganData)) {
                        $decoded = json_decode($keteranganData, true);
                        $keteranganArr = is_array($decoded) ? $decoded : [$keteranganData];
                    } else {
                        $keteranganArr = is_array($keteranganData) ? $keteranganData : [];
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['total_panen'] ?? '' }}</td>
                    <td class="text-center">{{ $row['spesies'] ?? '' }}</td>
                    <td class="text-center">{{ $row['petak_panen'] ?? '' }}</td>
                    <td class="text-center">{{ $row['pembeli'] ?? '' }}</td>
                    <td style="line-height: 1.3;">
                        {{-- MENGGUNAKAN {!! $box !!} --}}
                        <span class="checkbox-container">
                            {!! $box($keteranganArr, 'Sudah') !!} Sudah &nbsp;
                            {!! $box($keteranganArr, 'Rencana') !!} Rencana
                        </span><br>
                        <span class="checkbox-container">
                            {!! $box($keteranganArr, 'Total') !!} Total / &nbsp;
                            {!! $box($keteranganArr, 'Culik') !!} Culik / &nbsp;
                            {!! $box($keteranganArr, 'Sisa') !!} Sisa
                        </span>
                        {{ $row['keterangan_text'] ?? '' }}
                    </td>
                </tr>
            @empty
                {{-- Template baris kosong --}}
                <tr>
                    <td colspan="6" style="padding: 10px 3px;">
                        <table style="border: none; width: 100%; font-size: 8px;">
                            <tr style="border: none;">
                                <td style="border: 1px solid #000; height: 15px; width: 18%;"></td>
                                <td style="border: 1px solid #000; width: 12%;"></td>
                                <td style="border: 1px solid #000; width: 15%;"></td>
                                <td style="border: 1px solid #000; width: 12%;"></td>
                                <td style="border: 1px solid #000; width: 13%;"></td>
                                <td style="border: 1px solid #000; width: 30%;">Sudah / Rencana ; Total / Culik / Sisa
                                </td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #000; height: 15px;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;">Sudah / Rencana ; Total / Culik / Sisa</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- CATATAN PANEN & BUKTI TRANSAKSI --}}
    <table style="font-size:10px;">
        <tr>
            <td style="width:50%;">
                Catatan Panen:
                <span class="checkbox-container">
                    [{!! $radio($form['catatan_panen'] ?? '', 'Tersedia') !!}] Tersedia
                </span>
                <span class="checkbox-container" style="margin-left: 10px;">
                    [{!! $radio($form['catatan_panen'] ?? '', 'Tidak Tersedia') !!}] Tidak Tersedia
                </span>
            </td>
            <td style="width:50%;">
                Petani mendapatkan bukti transaksi penjualan berupa nota:
                <span class="checkbox-container">
                    [{!! $radio($form['transaksi'] ?? '', 'Ya') !!}] Ya
                </span>
                <span class="checkbox-container" style="margin-left: 10px;">
                    [{!! $radio($form['transaksi'] ?? '', 'Tidak') !!}] Tidak
                </span>
                <span style="display: block;">Ket: {{ $form['transaksi_text'] ?? '-' }}</span>
            </td>
        </tr>
    </table>
    <p style="font-style:italic; font-size:9px; margin-top:0px;">
        (Inspektur melampirkan bukti foto pencatatan panen dan bukti transaksi penjualan)
    </p>

    {{-- BAHAN PENUNJANG --}}
    <div style="margin-top: 10px;">
        <strong>● Pemakaian Bahan Penunjang</strong> (antibiotik, pupuk, saponin, bengeran, pestisida, dll)
    </div>
    <table style="font-size:9px;">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Jenis/Nama produk</th>
                <th style="width: 12%;">Petak Penggunaan</th>
                <th style="width: 13%;">Kuantitas (Kg)</th>
                <th style="width: 20%;">Asal Beli</th>
                <th style="width: 20%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $bahan = array_filter($form['bahan_penunjang'] ?? [], 'array_filter'); @endphp
            @forelse($bahan as $row)
                <tr>
                    <td class="text-center">{{ $row['mulai'] ?? '-' }} s/d {{ $row['selesai'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['jenis_produk'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['petak_pengguna'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['kuantitas'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['asal_beli'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['keterangan'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="height: 15px;"></td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <table style="font-size:10px;">
        <tr>
            <td style="width:50%;">
                Catatan penggunaan bahan penunjang:
                <span class="checkbox-container">
                    [{!! $radio($form['catatan_penggunaan'] ?? '', 'Tersedia') !!}] Tersedia
                </span>
                <span class="checkbox-container" style="margin-left: 10px;">
                    [{!! $radio($form['catatan_penggunaan'] ?? '', 'Tidak Tersedia') !!}] Tidak Tersedia
                </span>
            </td>
            <td style="width:50%;">
                Petani mendapatkan bukti pembelian bahan penunjang:
                <span class="checkbox-container">
                    [{!! $radio($form['bukti'] ?? '', 'Ya') !!}] Ya, jelaskan:
                </span>
                <span class="checkbox-container" style="margin-left: 10px;">
                    [{!! $radio($form['bukti'] ?? '', 'Tidak') !!}] Tidak, jelaskan:
                </span>
                <span style="display: block;">Ket: {{ $form['bukti_text'] ?? '-' }}</span>
            </td>
        </tr>
    </table>
    <p style="font-style:italic; font-size:9px; margin-top:0px;">
        (Inspektur melampirkan bukti foto pencatatan penggunaan bahan penunjang dan bukti transaksi pembelian bahan
        penunjang)
    </p>

    {{-- BUDIDAYA --}}
    <div style="margin-top: 10px;">
        <strong>● Budidaya</strong>
    </div>
    <table style="font-size:10px;">
        <tr>
            <td style="width:33%;">Peralatan yang digunakan: {{ $form['peralatan_digunakan'] ?? '-' }}</td>
            <td style="width:33%;">Manajemen pengelolaan air: {{ $form['manajemen_air'] ?? '-' }}</td>
            <td style="width:34%;">Pengelolaan air buangan: {{ $form['pengelolaan_air_buangan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="border-top: none;">Manajemen pakan selama budidaya:
                {{ $form['manajemen_pakan'] ?? '-' }}</td>
        </tr>
    </table>

    {{-- 6. PREDATOR KONTROL --}}
    <div style="margin-top: 10px;">
        <strong>● Predator Kontrol</strong>
    </div>
    <table style="font-size:10px;">
        <tr>
            <td style="width:33%;">
                Predator atau satwa liar lainnya<br>dikendalikan dengan tindakan mematikan:
                <br>
                <span class="checkbox-container">
                    [{!! $radio($form['predator_mematikan'] ?? '', 'Ya') !!}] Ya, jelaskan
                </span>
                <span class="checkbox-container" style="margin-left: 10px;">
                    [{!! $radio($form['predator_mematikan'] ?? '', 'Tidak') !!}] Tidak
                </span>
                <span style="display: block;">Ket: {{ $form['predator_mematikan_ket'] ?? '-' }}</span>
            </td>
            <td style="width:33%;">
                Predator atau satwa liar lainnya<br>ditemukan mati tidak sengaja:
                <br>
                <span class="checkbox-container">
                    [{!! $radio($form['predator_mati'] ?? '', 'Ya') !!}] Ya, jelaskan
                </span>
                <span class="checkbox-container" style="margin-left: 10px;">
                    [{!! $radio($form['predator_mati'] ?? '', 'Tidak') !!}] Tidak
                </span>
                <span style="display: block;">Ket: {{ $form['predator_mati_ket'] ?? '-' }}</span>
            </td>
            <td style="width:34%;">
                Cara pencegahan predator masuk lokasi budidaya:
                <span style="display: block;">{{ $form['bahan_atau_alat'] ?? '-' }}</span>
            </td>
        </tr>
    </table>

    {{-- 4. LINGKUNGAN, KEBERSIHAN & MANAJEMEN PENYAKIT --}}
    <h5 style="margin-top: 10px;">4. Lingkungan, Kebersihan dan Manajemen Penyakit</h5>

    {{-- Container ini penting untuk page-break-inside: avoid --}}
    <div style="page-break-inside: avoid;">
        <table style="font-size:10px;">
            <tr>
                <td style="width:60%; border-right: none;">
                    Lahan budidaya dibangun pada tahun: {{ $form['tahun_budidaya'] ?? '-' }}
                </td>
                <td style="width:40%; border-left: none;">
                    Terjadi perluasan setelah tahun 1980:
                    <span class="checkbox-container">
                        [{!! $radio($form['perluasan'] ?? '', 'Ya') !!}] Ya, jelaskan
                    </span>
                    <span class="checkbox-container" style="margin-left: 10px;">
                        [{!! $radio($form['perluasan'] ?? '', 'Tidak') !!}] Tidak
                    </span>
                    <span style="display: block;">Ket: {{ $form['perluasan_keterangan'] ?? '-' }}</span>
                </td>
            </tr>
        </table>

        {{-- Pertanyaan-pertanyaan Lingkungan (Satu kolom per baris) --}}
        <table style="font-size:10px;">
            <tr>
                <td style="width:100%;">
                    Apakah lokasi tambak pada wilayah hutan lindung/konservasi, jelaskan:
                    <span style="display: block;">{{ $form['lokasi_hutan'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    Bagaimana pengelolaan sampah:
                    <span style="display: block;">{{ $form['pengelolaan_sampah'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    Lokasi tambak:
                    <span style="display: block;">{{ $form['lokasi_tambak'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    Apakah ada potensi kontaminasi terhadap budidaya dan produk:
                    <span style="display: block;">{{ $form['kontaminasi'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    Bagaimana mengelola buangan tidak mempengaruhi lingkungan pertanian:
                    <span style="display: block;">{{ $form['pengelolaan_buangan'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>
                    Bagaimana pengelolaan kesehatan udang, penanganan penyakit dan kematian udang (jelaskan):
                    <span style="display: block;">{{ $form['kesehatan_udang'] ?? '-' }}</span>
                </td>
            </tr>
        </table>
    </div>
    {{-- Akhir dari div page-break-inside: avoid --}}

</div>
