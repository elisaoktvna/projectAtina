@php
    // Helper untuk checkbox
    $check = fn($val) => !empty($val) ? '✔' : ' ';
    // Helper untuk radio button
    $radio = fn($val, $expected) => (isset($val) && $val == $expected) ? '✔' : ' ';
@endphp
<div class="content">

    <div class="note">
        Dengan menyerahkan laporan ini, inspektur internal/auditor eksternal menegaskan bahwa
        manajer tambak/penjaga tambak telah memahami dan menyetujui isi laporan ini.
    </div>

    <h5>1. Detail dari Inspeksi</h5>
    <table style="font-size:11px;">
        <tr>
            <td style="padding:2px;">
                <span style="font-weight:bold;">Reg / Kode Tambak:</span>
                {{ $form['identifier'] ?? '-' }}
            </td>
            <td style="padding:2px;">
                <span style="font-weight:bold;">Status Awal:</span>
                {{ $form['status_awal'] ?? $originalPond->registered_by_initials ?? '-' }}
            </td>
            <td style="padding:2px;">
                <span style="font-weight:bold;">Model Inspeksi:</span>
                {{ $form['model_inspeksi'] ?? '-' }}
            </td>
        </tr>
    </table>

    <table style="font-size:11px;">
        <thead class="text-center">
            <tr>
                <th>Nama Inspektur</th>
                <th>Nama Petani</th>
                <th>Tanggal Kunjungan</th>
                <th>Jam Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">{{ $inspection->inspector->nama ?? $form['nama_inspektur'] ?? '-' }}</td>
                <td class="text-center">{{ $form['nama_petani_utama'] ?? $originalPond->farmer->name_of_farmer ?? '-' }}</td>
                <td class="text-center">{{ $form['tanggal_kunjungan'] ?? '-' }}</td>
                <td class="text-center">
                    {{ ($form['jam_mulai'] ?? '-') . ' s/d ' . ($form['jam_selesai'] ?? '-') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div style="font-size:11px; margin-bottom:5px;">
        Orang yang hadir:
        <strong>Nama:</strong> {{ $form['nama_hadir'] ?? '-' }}
        <strong style="margin-left: 15px;">Jabatan:</strong> {{ $form['jabatan_hadir'] ?? '-' }}
    </div>

    <h5>2. Operasional</h5>
    <table style="font-size:11px;">
        <tr>
            <td colspan="2" style="width:50%;">
                Nama Tambak : {{ $form['name_of_farm'] ?? $originalPond->name_of_farm ?? '-' }} <br>
                Kecamatan : {{ $form['subdistrict'] ?? $originalPond->subdistrict->subdistrict_name ?? '-' }}
            </td>
            <td style="width:50%;">
                Desa : {{ $form['village'] ?? $originalPond->village->village_name ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="width:40%; vertical-align:top;">
                <b>Nama</b><br>
                Pemilik / Pengelola: {{ $form['name_of_farmer'] ?? $originalPond->farmer->name_of_farmer ?? '-' }}<br>
                Asisten Petani: {{ $form['assistant_of_farmer'] ?? $originalPond->farmer->assistant_of_farmer ?? '-' }}<br>
                Penjaga Tambak: {{ $form['name_of_caretaker'] ?? $originalPond->farmer->name_of_caretaker ?? '-' }}
            </td>
            <td style="width:40%; vertical-align:top;">
                <b>Awal Budidaya</b><br>
                Sejak : {{ $form['awal_budidaya_pemilik'] ?? '-' }}<br>
                Sejak : {{ $form['awal_budidaya_asisten'] ?? '-' }}<br>
                Sejak : {{ $form['awal_budidaya_penjaga'] ?? '-' }}
            </td>
            <td style="width:20%; vertical-align:top;">
                <b>Baca Tulis</b><br>
                [{{ $radio($form['baca_tulis_pemilik'] ?? '', 'bisa') }}] Bisa &nbsp; [{{ $radio($form['baca_tulis_pemilik'] ?? '', 'tidak') }}] Tidak <br>
                [{{ $radio($form['baca_tulis_asisten'] ?? '', 'bisa') }}] Bisa &nbsp; [{{ $radio($form['baca_tulis_asisten'] ?? '', 'tidak') }}] Tidak <br>
                [{{ $radio($form['baca_tulis_penjaga'] ?? '', 'bisa') }}] Bisa &nbsp; [{{ $radio($form['baca_tulis_penjaga'] ?? '', 'tidak') }}] Tidak
            </td>
        </tr>
    </table>

    <h5>3. Data Lahan & Pengolahan</h5>
    <table style="font-size:11px;">
        <tr>
            <td style="width:40%;" valign="top">
                <b>Data Lahan</b><br>
                Total Luas : {{ $form['total_luas'] ?? $originalPond->total_area ?? '-' }} Ha <br>
                Luas Efektif : {{ $form['luas_efektif'] ?? $originalPond->effective_area ?? '-' }} Ha <br>
                Jumlah Petakan : {{ $form['jumlah_petakan'] ?? '-' }} <br>
                Petakan Pembagi : {{ $form['petakan_pembagi'] ?? '-' }} <br>
                Tandon : {{ $form['tandon_ket'] ?? '-' }} <br>
                Lainnya : {{ $form['lainnya_ket'] ?? '-' }}
            </td>
            <td style="width:60%;" valign="top">
                <strong>Sistem Pengolahan Lahan:</strong><br>
                 @php $status_lahan = $form['status_lahan'] ?? $originalPond->legality_of_farm ?? ''; @endphp
                [{{ $radio($form['status_lahan'] ?? '', 'Milik Pribadi') }}] Milik Pribadi &nbsp;
                [{{ $radio($form['status_lahan'] ?? '', 'Kolektif') }}] Kolektif/Kerjasama &nbsp;
                [{{ $radio($form['status_lahan'] ?? '', 'Perusahaan') }}] Perusahaan
                <br><br>
                Sewa:
                [{{ $check($form['sewa'] ?? null) }}] dari {{ $form['sewa_dari'] ?? '-' }} s/d {{ $form['sewa_sampai'] ?? '-' }}
                <br><br>
                Legalitas Lahan: {{ $form['legalitas_lahan'] ?? '-' }}
                <br><br>
                Jenis Ijin yang dimiliki: {{ $form['jenis_ijin'] ?? '-' }}
                <br><br>
                Pelanggaran hukum operasional: {{ $form['pelanggaran'] ?? '-' }}
            </td>
        </tr>
    </table>

    <h5>4. Tebar Benih & Panen</h5>
    <strong>● Tebar Benih</strong>
    <div style="margin-left:10px; margin-top:5px; font-size:12px;">
        ➤ <strong>Windu (Shrimp)</strong>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe & Umur</th>
                <th>Jumlah Tebar</th>
                <th>Kedokan No.</th>
                <th>Beli Dari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $winduData = array_filter($form['windu_data'] ?? [], 'array_filter'); @endphp
            @forelse($winduData as $row)
            <tr>
                <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                <td class="small-text">
                    <div>
                        [{{ $check($row['tipe_benur'] ?? null) }}] Benur (PL): {{ $row['umur_benur'] ?? '-' }}
                    </div>
                    <div>
                        [{{ $check($row['tipe_gl'] ?? null) }}] Gelondongan (GL): {{ $row['umur_gl'] ?? '-' }}
                    </div>
                </td>
                <td class="text-center">{{ $row['jumlah_tebar'] ?? '-' }}</td>
                <td class="text-center">{{ $row['kedokan'] ?? '-' }}</td>
                <td class="text-center">{{ $row['beli_dari'] ?? '-' }}</td>
                <td class="small-text">
                    @php $keterangan = $row['keterangan'] ?? []; @endphp
                    [{{ in_array('sudah', $keterangan) ? '✔' : ' ' }}] Sudah
                    [{{ in_array('rencana', $keterangan) ? '✔' : ' ' }}] Rencana <br>
                    [{{ in_array('baik', $keterangan) ? '✔' : ' ' }}] Baik
                    [{{ in_array('cukup', $keterangan) ? '✔' : ' ' }}] Cukup <br>
                    [{{ in_array('kurang', $keterangan) ? '✔' : ' ' }}] Kurang
                    [{{ in_array('gagal', $keterangan) ? '✔' : ' ' }}] Gagal
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada data tebar benih windu.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-left:10px; margin-top:5px; font-size:12px;">
        ➤ <strong>Bandeng (Milkfish) & Spesies Lainnya</strong>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Spesies</th>
                <th>Tipe</th>
                <th>Jumlah Tebar</th>
                <th>Kedokan No.</th>
                <th>Beli Dari</th>
            </tr>
        </thead>
        <tbody>
            @php $bandengData = array_filter($form['bandeng_data'] ?? [], 'array_filter'); @endphp
            @forelse($bandengData as $row)
            <tr>
                <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                <td class="text-center">Bandeng</td>
                <td class="text-center">{{ $row['tipe'] ?? '-' }}</td>
                <td class="text-center">{{ $row['jumlah_tebar'] ?? '-' }}</td>
                <td class="text-center">{{ $row['kedokan'] ?? '-' }}</td>
                <td class="text-center">{{ $row['beli_dari'] ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada data tebar benih bandeng.</td></tr>
            @endforelse

            @php $lainnyaData = array_filter($form['lainnya_data'] ?? [], 'array_filter'); @endphp
            @forelse($lainnyaData as $row)
            <tr>
                <td class="text-center">{{ $row['tanggal'] ?? '-' }}</td>
                <td class="text-center">{{ $row['spesies'] ?? '-' }}</td>
                <td class="text-center">-</td>
                <td class="text-center">{{ $row['jumlah_tebar'] ?? '-' }}</td>
                <td class="text-center">{{ $row['kedokan'] ?? '-' }}</td>
                <td class="text-center">{{ $row['beli_dari'] ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada data tebar benih spesies lain.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="font-style:italic; font-size:10px; margin-top:0px;">
        (Inspektur melampirkan bukti foto pencatatan panen dan bukti benih jika tersedia)
    </p>

    <strong>● Panen (dari Step 1)</strong>
    <table>
        <tr>
            <td style="width:50%;" valign="top">
                [{{ $check($form['pasca_panen'] ?? null) }}] Penanganan pasca panen: <br>
                {{ $form['penanganan_pasca_panen'] ?? '-' }}
                <br><br>
                [{{ $check($form['pencatatan_hasil'] ?? null) }}] Pencatatan hasil panen: <br>
                {{ $form['pencatatan_hasil_text'] ?? '-' }}
            </td>
            <td style="width:50%;" valign="top">
                <strong>Cara panen yang pernah dilakukan:</strong><br>
                {{ $form['cara_panen_lain'] ?? '-' }}
            </td>
        </tr>
    </table>
</div>
