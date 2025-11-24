@php
    // Helper untuk checkbox (menampilkan centang '✔' atau spasi ' ')
    $check = function ($val) {
        return !empty($val) ? '✔' : ' ';
    };

    // Helper untuk radio button (menampilkan centang '✔' pada opsi yang sesuai)
    $radio = function ($val, $expected) {
        return isset($val) && $val == $expected ? '✔' : ' ';
    };

    // Helper $box untuk checkbox (menggunakan simbol kotak terisi '☑' atau kosong '☐')
    $box = function ($arr, $expected) {
        // Hanya centang jika $arr adalah array dan $expected ada di dalamnya
        return is_array($arr) && in_array($expected, $arr) ? '☑' : '☐';
    };

    // PASTIKAN $getData DITERIMA DARI PARENT VIEW
    if (!isset($getData)) {
        // Ini adalah fallback jika $getData tidak didefinisikan di view parent.
        $getData = function ($key) use ($form) {
            return $form[$key] ?? null;
        };
    }
@endphp

<style>
    /* PENTING: CSS untuk memastikan font DejaVu Sans digunakan pada simbol */
    .checkbox-container,
    .content,
    .content table {
        font-family: DejaVu Sans, sans-serif;
    }

    .content {
        font-size: 11px;
        padding-bottom: 30pt;
    }

    .note {
        font-size: 10px;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #000;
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
    }
</style>

<div class="content">

    <div class="note">
        Dengan menyerahkan laporan ini, inspektur internal/auditor eksternal menegaskan bahwa
        manajer tambak/penjaga tambak telah memahami dan menyetujui isi laporan ini.
    </div>

    {{-- 1. DETAIL DARI INSPEKSI --}}
    <h5>1. Detail dari Inspeksi</h5>
    <table style="font-size:10px;">
        <tr>
            <td style="width:33%; padding:1px;">
                <span style="font-weight:bold;">Reg / Kode Tambak:</span> {{ $form['identifier'] ?? '-' }}
            </td>
            <td style="width:33%; padding:1px;">
                <span style="font-weight:bold;">Status Awal:</span> {{ $getData('status_awal') ?? '-' }}
            </td>
            <td style="width:34%; padding:1px;">
                <span style="font-weight:bold;">Model Inspeksi:</span> {{ $form['model_inspeksi'] ?? '-' }}
            </td>
        </tr>
    </table>

    <table style="font-size:10px;">
        <thead>
            <tr>
                <th>Nama Inspektur</th>
                <th>Nama Petani & Kode</th>
                <th>Tanggal Kunjungan</th>
                <th>Jam Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">{{ $inspection->inspector->nama ?? ($form['nama_inspektur'] ?? '-') }}</td>
                <td class="text-center">{{ $getData('nama_petani_utama') ?? '-' }}</td>
                <td class="text-center">{{ $form['tanggal_kunjungan'] ?? '-' }}</td>
                <td class="text-center">
                    {{ ($form['jam_mulai'] ?? '-') . ' s/d ' . ($form['jam_selesai'] ?? '-') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div style="font-size:10px; margin-bottom:5px;">
        Orang yang hadir selama inspeksi,
        <strong>Nama:</strong> {{ $form['nama_hadir'] ?? '-' }}
        <strong style="margin-left: 15px;">Jabatan:</strong> {{ $form['jabatan_hadir'] ?? '-' }}
    </div>

    {{-- 2. OPERASIONAL --}}
    <h5 style="margin-top: 10px;">2. Operasional</h5>
    <table style="font-size:10px;">
        <tr>
            <td colspan="2" style="width:50%;">
                Nama Tambak : {{ $getData('name_of_farm') ?? ($originalPond->name_of_farm ?? '-') }} <br>
                Kecamatan : {{ $originalPond->subdistrict->subdistrict_name ?? '-' }}
            </td>
            <td style="width:50%;">
                Desa : {{ $originalPond->village->village_name ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="width:40%; padding-bottom: 10px;">
                <b>Nama</b><br>
                {{-- MENGGUNAKAN {!! $check($data) !!} --}}
                <span class="checkbox-container">[{!! $check($getData('name_of_farmer')) !!}] Pemilik / Pengelola: {{ $getData('name_of_farmer') ?? '-' }}</span><br>
                <span class="checkbox-container">[{!! $check($getData('assistant_of_farmer')) !!}] Asisten Petani: {{ $getData('assistant_of_farmer') ?? '-' }}</span><br>
                <span class="checkbox-container">[{!! $check($getData('name_of_caretaker')) !!}] Penjaga Tambak: {{ $getData('name_of_caretaker') ?? '-' }}</span>
            </td>
            <td style="width:40%; padding-bottom: 10px;">
                <b>Awal Budidaya</b><br>
                Sejak : {{ $getData('awal_budidaya_pemilik') ?? '-' }}<br>
                Sejak : {{ $getData('awal_budidaya_asisten') ?? '-' }}<br>
                Sejak : {{ $getData('awal_budidaya_penjaga') ?? '-' }}
            </td>
            <td style="width:20%; padding-bottom: 10px;">
                <b>Baca Tulis</b><br>
                {{-- MENGGUNAKAN {!! $radio($data) !!} --}}
                <span class="checkbox-container">[{!! $radio($getData('baca_tulis_pemilik'), 'bisa') !!}] Bisa &nbsp; [{!! $radio($getData('baca_tulis_pemilik'), 'tidak') !!}] Tidak</span> <br>
                <span class="checkbox-container">[{!! $radio($getData('baca_tulis_asisten'), 'bisa') !!}] Bisa &nbsp; [{!! $radio($getData('baca_tulis_asisten'), 'tidak') !!}] Tidak</span> <br>
                <span class="checkbox-container">[{!! $radio($getData('baca_tulis_penjaga'), 'bisa') !!}] Bisa &nbsp; [{!! $radio($getData('baca_tulis_penjaga'), 'tidak') !!}] Tidak</span>
            </td>
        </tr>
    </table>

    {{-- 3. DATA LAHAN & PENGOLAHAN --}}
    <h5 style="margin-top: 10px;">3. Data Lahan & Pengolahan</h5>
    <table style="font-size:10px;">
        <tr>
            <td style="width:40%;" valign="top">
                <b>Data Lahan</b><br>
                {{-- MENGGUNAKAN {!! $check($data) !!} --}}
                <span class="checkbox-container">[{!! $check($getData('total_luas')) !!}] Total Luas : {{ $getData('total_luas') ?? '-' }} Ha</span> <br>
                <span class="checkbox-container">[{!! $check($getData('luas_efektif')) !!}] Luas Efektif : {{ $getData('luas_efektif') ?? '-' }} Ha</span> <br>
                <span class="checkbox-container">[{!! $check($getData('jumlah_petakan')) !!}] Jumlah Petakan : {{ $getData('jumlah_petakan') ?? '-' }} &nbsp; </span>
                <span class="checkbox-container">[{!! $check($form['tandon_ket'] ?? null) !!}] Tandon : {{ $form['tandon_ket'] ?? '-' }}</span> <br>
                <span class="checkbox-container">[{!! $check($getData('petakan_pembagi')) !!}] Petakan Pembagi : {{ $getData('petakan_pembagi') ?? '-' }} &nbsp; </span>
                <span class="checkbox-container">[{!! $check($form['lainnya_ket'] ?? null) !!}] Lainnya : {{ $form['lainnya_ket'] ?? '-' }}</span>
            </td>
            <td style="width:60%;" valign="top">
                <b>Sistem Pengolahan Lahan:</b><br>
                @php $status_lahan = $getData('status_lahan') ?? ''; @endphp
                {{-- MENGGUNAKAN {!! $radio($data) !!} --}}
                <span class="checkbox-container">[{!! $radio($status_lahan, 'Milik Pribadi') !!}] Milik Pribadi &nbsp;
                [{!! $radio($status_lahan, 'Kolektif') !!}] Kolektif/Kerjasama &nbsp;
                [{!! $radio($status_lahan, 'Perusahaan') !!}] Perusahaan</span>
                <br>
                {{-- MENGGUNAKAN {!! $check(form['sewa']) !!} --}}
                <span class="checkbox-container">[{!! $check($form['sewa'] ?? null) !!}] Sewa dari: {{ $form['sewa_dari'] ?? '-' }} masa sewa sampai:
                {{ $form['sewa_sampai'] ?? '-' }}</span>
                <br>
                {{-- MENGGUNAKAN {!! $check(form['legalitas_lahan']) !!} --}}
                <span class="checkbox-container">[{!! $check($form['legalitas_lahan'] ?? null) !!}] Legalitas Lahan:
                {{ $getData('legalitas_lahan') ?? '-' }}</span>
                <br>
                {{-- MENGGUNAKAN {!! $check(form['jenis_ijin']) !!} --}}
                <span class="checkbox-container">[{!! $check($form['jenis_ijin'] ?? null) !!}] Jenis Ijin yang dimiliki: {{ $form['jenis_ijin'] ?? '-' }}</span>
                <br>
                {{-- MENGGUNAKAN {!! $check(form['pelanggaran']) !!} --}}
                <span class="checkbox-container">[{!! $check($form['pelanggaran'] ?? null) !!}] Apakah ada pelanggaran hukum terhadap operasional:
                {{ $form['pelanggaran'] ?? '-' }}</span>
            </td>
        </tr>
    </table>

    {{-- 4. TEBAR BENIH & PANEN --}}
    <h5 style="margin-top: 10px;">4. Tebar Benih & Panen</h5>
    <strong>● Tebar Benih</strong>

    {{-- WINDU --}}
    <div style="margin-left:5px; margin-top:5px; font-size:10px;">
        ➤ <strong>Windu</strong>
    </div>
    <table style="font-size:9px;">
        <thead>
            <tr>
                <th style="width:10%;">Tanggal</th>
                <th style="width:25%;">Tipe & Umur (Hari) Benur/Gelondongan</th>
                <th style="width:10%;">Jumlah Tebar</th>
                <th style="width:10%;">Petak Tebar</th>
                <th style="width:15%;">Asal Beli</th>
                <th style="width:30%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $winduData = array_filter($form['windu_data'] ?? [], 'array_filter'); @endphp
            @forelse($winduData as $row)
                <tr>
                    <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                    <td class="small-text">
                        PL: {{ $row['umur_benur'] ?? '-' }} &nbsp; GL: {{ $row['umur_gl'] ?? '-' }}
                        <br>Benur/Gelondongan: {{ ($row['tipe_benur'] ?? '') . ' ' . ($row['tipe_gl'] ?? '') }}
                    </td>
                    <td class="text-center">{{ $row['jumlah_tebar'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['kedokan'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['beli_dari'] ?? '-' }}</td>
                    {{-- KETERANGAN WINDU: MENGGUNAKAN {!! $box !!} --}}
                    <td class="small-text">
                        @php
                            // **PERBAIKAN:** Konversi string atau JSON ke array dengan benar
                            $keteranganData = $row['keterangan'] ?? [];
                            if (is_string($keteranganData)) {
                                // Jika string JSON, decode. Jika string biasa, wrap dalam array
                                $decoded = json_decode($keteranganData, true);
                                $keterangan = is_array($decoded) ? $decoded : [$keteranganData];
                            } else {
                                $keterangan = is_array($keteranganData) ? $keteranganData : [];
                            }
                        @endphp
                        <span class="checkbox-container">
                            {!! $box($keterangan, 'sudah') !!} Sudah &nbsp;
                            {!! $box($keterangan, 'rencana') !!} Rencana
                        </span><br>
                        <span class="checkbox-container">
                            {!! $box($keterangan, 'baik') !!} Baik &nbsp;
                            {!! $box($keterangan, 'cukup') !!} Cukup &nbsp;
                            {!! $box($keterangan, 'kurang') !!} Kurang &nbsp;
                            {!! $box($keterangan, 'gagal') !!} Gagal
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data tebar benih windu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- KETERANGAN TAMBAHAN TEBAR WINDU --}}
    <div style="font-size:10px; margin-top: 5px;">
        <span style="font-weight: bold;">Catatan penebaran:</span>
        Asal udang yang ditebar berasal dari pembenihan yang disetujui:

        @php $asal_windu = $form['windu_asal_disetujui'] ?? null; @endphp
        {{-- MENGGUNAKAN {!! !!} UNTUK OUTPUT UNICODE radio --}}
        <span class="checkbox-container" style="margin-left: 5px;">
            [{!! $radio($asal_windu, 'ya') !!}] Ya
        </span>
        <span class="checkbox-container" style="margin-left: 10px;">
            [{!! $radio($asal_windu, 'tidak') !!}] Tidak
        </span>

        {{-- MENGGUNAKAN {!! !!} UNTUK OUTPUT UNICODE check --}}
        <span class="checkbox-container" style="margin-left: 10px;">
            [{!! $check($form['windu_nota_pembelian'] ?? null) !!}] Nota pembelian
        </span>

        <span style="margin-left: 10px;">
            Nama/kode: {{ $form['windu_asal_nama_kode'] ?? '-' }}
        </span>

        {{-- KETERANGAN TIPE TEKS LENGKAP --}}
        <p style="margin: 3px 0 3px 0;">
            {{ $form['windu_catatan_penebaran_ket'] ?? ' ' }}
            {{ $form['windu_nota_pembelian_ket'] ?? ' ' }}
        </p>

        <p style="font-style:italic; margin: 3px 0;">
            (Inspektur melampirkan bukti foto pencatatan dan bukti pembelian benih jika tersedia)
        </p>
    </div>

    {{-- SPESIES LAINNYA --}}
    <div style="margin-left:5px; margin-top:5px; font-size:10px;">
        ➤ <strong>Species lainnya</strong>
    </div>
    <table style="font-size:9px;">
        <thead>
            <tr>
                <th style="width:10%;">Tanggal</th>
                <th style="width:15%;">Tipe & Umur (Hari)</th>
                <th style="width:15%;">Spesies</th>
                <th style="width:10%;">Jumlah Tebar</th>
                <th style="width:10%;">Petak Tebar</th>
                <th style="width:15%;">Asal Beli</th>
                <th style="width:25%;">Keterangan Sudah / Rencana:</th>
            </tr>
        </thead>
        <tbody>
            @php
                $allOtherData = array_merge(
                    array_map(
                        fn($r) => array_merge($r, ['spesies_display' => 'Bandeng']),
                        array_filter($form['bandeng_data'] ?? [], 'array_filter'),
                    ),
                    array_map(
                        fn($r) => array_merge($r, ['spesies_display' => $r['spesies'] ?? '-']),
                        array_filter($form['lainnya_data'] ?? [], 'array_filter'),
                    ),
                );
            @endphp

            @forelse($allOtherData as $row)
                <tr>
                    <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['tipe'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['spesies_display'] }}</td>
                    <td class="text-center">{{ $row['jumlah_tebar'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['kedokan'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['beli_dari'] ?? '-' }}</td>
                    {{-- KETERANGAN SPESIES LAINNYA: MENGGUNAKAN {!! $box !!} --}}
                    <td class="small-text">
                        @php
                            // **PERBAIKAN:** Konversi string atau JSON ke array dengan benar
                            $keteranganData = $row['keterangan'] ?? [];
                            if (is_string($keteranganData)) {
                                // Jika string JSON, decode. Jika string biasa, wrap dalam array
                                $decoded = json_decode($keteranganData, true);
                                $keterangan = is_array($decoded) ? $decoded : [$keteranganData];
                            } else {
                                $keterangan = is_array($keteranganData) ? $keteranganData : [];
                            }
                        @endphp
                        <span class="checkbox-container">
                            {!! $box($keterangan, 'sudah') !!} Sudah &nbsp;
                            {!! $box($keterangan, 'rencana') !!} Rencana
                        </span><br>
                        <span class="checkbox-container">
                            {!! $box($keterangan, 'baik') !!} Baik &nbsp;
                            {!! $box($keterangan, 'cukup') !!} Cukup <br>
                            {!! $box($keterangan, 'kurang') !!} Kurang &nbsp;
                            {!! $box($keterangan, 'gagal') !!} Gagal
                        </span>
                        {{-- Keterangan tambahan (jika ada di data asli, meskipun kolomnya "Sudah / Rencana") --}}
                        {{ $row['keterangan_lain'] ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data tebar benih spesies lain.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PANEN --}}
    {{-- Container ini penting untuk page-break-inside: avoid --}}
    <div style="page-break-inside: avoid;">
        <hr style="border: 0; border-top: 1px solid #000; margin: 5px 0;">
        <strong>● Panen</strong>
        <table style="font-size:10px;">
            <tr>
                <td style="width:50%; border-right: none;" valign="top">
                    <b>Pasca Panen</b><br>
                    {{-- Menggunakan {!! $check !!} untuk output unicode --}}
                    [{!! $check($form['pasca_panen'] ?? null) !!}] Kunjungan pasca panen (jelaskan): <br>
                    {{ $form['penanganan_pasca_panen'] ?? '-' }}
                </td>
                <td style="width:50%; border-left: none;" valign="top">
                    <strong>Cara panen yang pernah dilakukan (sebutkan):</strong><br>
                    {{ $form['cara_panen_lain'] ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="width:50%; border-top: none; padding-top: 5px;" valign="top">
                    {{-- Menggunakan {!! $check !!} untuk output unicode --}}
                    [{!! $check($form['pencatatan_hasil'] ?? null) !!}] Apakah ada pencatatan hasil panen: <br>
                    {{ $form['pencatatan_hasil_text'] ?? '-' }}
                </td>
                <td style="width:50%; border-top: none;" valign="top">
                    {{-- Kosong --}}
                </td>
            </tr>
        </table>
    </div>
</div>
