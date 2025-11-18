<style>
    /* CSS Dasar untuk PDF */
    body { font-family: sans-serif; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    th, td { border: 1px solid #000; padding: 5px; text-align: left; vertical-align: top; }
    .text-center { text-align: center; }
    .note { font-style: italic; font-size: 10px; margin-bottom: 15px; border-left: 3px solid #ccc; padding-left: 10px; }
    .small-text { font-size: 10px; }
    .signature-box { height: 70px; text-align: center; }
    .signature-image { max-width: 100px; max-height: 60px; display: block; margin: auto; }
</style>

@php
    // Helper untuk checkbox
    $check = fn($val) => !empty($val) ? '✔' : ' ';
    // Helper untuk radio button
    $radio = fn($val, $expected) => (isset($val) && $val == $expected) ? '✔' : ' ';
@endphp

<div class="content">

    <h1 class="text-center">LAPORAN INSPEKSI TAMBAK</h1>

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
                Kecamatan : {{ $form['subdistrict'] ?? $originalPond->subdistrict ?? '-' }}
            </td>
            <td style="width:50%;">
                Desa : {{ $form['village'] ?? $originalPond->village ?? '-' }}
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
                Sejak : {{ $form['awal_budidaya_pemilik'] ?? $originalPond->farmer->start_of_cultivation_owner ?? '-' }}<br>
                Sejak : {{ $form['awal_budidaya_asisten'] ?? $originalPond->farmer->start_of_cultivation_assistant ?? '-' }}<br>
                Sejak : {{ $form['awal_budidaya_penjaga'] ?? $originalPond->farmer->start_of_cultivation_caretaker ?? '-' }}
            </td>
            <td style="width:20%; vertical-align:top;">
                <b>Baca Tulis</b><br>
                @php $bt_pemilik = $form['baca_tulis_pemilik'] ?? $originalPond->farmer->literacy_owner ?? ''; @endphp
                [{{ $radio($bt_pemilik, 'bisa') }}] Bisa &nbsp; [{{ $radio($bt_pemilik, 'tidak') }}] Tidak <br>

                @php $bt_asisten = $form['baca_tulis_asisten'] ?? $originalPond->farmer->literacy_assistant ?? ''; @endphp
                [{{ $radio($bt_asisten, 'bisa') }}] Bisa &nbsp; [{{ $radio($bt_asisten, 'tidak') }}] Tidak <br>

                @php $bt_penjaga = $form['baca_tulis_penjaga'] ?? $originalPond->farmer->literacy_caretaker ?? ''; @endphp
                [{{ $radio($bt_penjaga, 'bisa') }}] Bisa &nbsp; [{{ $radio($bt_penjaga, 'tidak') }}] Tidak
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
                Jumlah Petakan : {{ $form['jumlah_petakan'] ?? $originalPond->number_of_plots ?? '-' }} <br>
                Petakan Pembagi : {{ $form['petakan_pembagi'] ?? '-' }} <br>
                Tandon : {{ $form['tandon_ket'] ?? '-' }} <br>
                Lainnya : {{ $form['lainnya_ket'] ?? '-' }}
            </td>
            <td style="width:60%;" valign="top">
                <strong>Sistem Pengolahan Lahan:</strong><br>
                @php $status_lahan = $form['status_lahan'] ?? $originalPond->legality_of_farm ?? ''; @endphp
                [{{ $radio($status_lahan, 'Milik Pribadi') }}] Milik Pribadi &nbsp;
                [{{ $radio($status_lahan, 'Kolektif') }}] Kolektif/Kerjasama &nbsp;
                [{{ $radio($status_lahan, 'Perusahaan') }}] Perusahaan
                <br><br>
                Sewa:
                [{{ $check($form['sewa'] ?? null) }}] dari {{ $form['sewa_dari'] ?? '-' }} s/d {{ $form['sewa_sampai'] ?? '-' }}
                <br><br>
                Legalitas Lahan: {{ $form['legalitas_lahan'] ?? $originalPond->land_legality ?? '-' }}
                <br><br>
                Jenis Ijin yang dimiliki: {{ $form['jenis_ijin'] ?? $originalPond->permit_type ?? '-' }}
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
                    @php $keterangan = is_array($row['keterangan'] ?? []) ? $row['keterangan'] : []; @endphp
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
            @if (empty($bandengData))
                <tr><td colspan="6" class="text-center">Tidak ada data tebar benih bandeng atau spesies lain.</td></tr>
            @endif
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
                <label class="fw-bold">Cara panen yang pernah dilakukan (sebutkan):</label>
                {{ $form['cara_panen_lain'] ?? '-' }}
            </td>
        </tr>
    </table>

    <div style="page-break-before: always;"></div>
    <h5>5. Bahan Penunjang</h5>
    <table>
        <thead>
            <tr>
                <th>Jenis Produk</th>
                <th>Petak Pengguna</th>
                <th>Kuantitas (kg/unit)</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Asal Beli</th>
            </tr>
        </thead>
        <tbody>
            @php $inputData = array_filter($form['bahan_penunjang'] ?? [], 'array_filter'); @endphp
            @forelse($inputData as $row)
            <tr>
                <td class="text-center">{{ $row['jenis_produk'] ?? '-' }}</td>
                <td class="text-center">{{ $row['petak_pengguna'] ?? '-' }}</td>
                <td class="text-center">{{ ($row['kuantitas'] ?? '-') . ' ' . ($row['unit'] ?? '') }}</td>
                <td class="text-center">{{ $row['mulai'] ?? '-' }}</td>
                <td class="text-center">{{ $row['selesai'] ?? '-' }}</td>
                <td class="text-center">{{ $row['asal_beli'] ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada data bahan penunjang.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px; font-size:11px;">
        <table style="width:100%; border:none;">
            <tr style="border:none;">
                <td style="width: 33%; text-align: center; border:none;">
                    <strong>Petani / Penjaga Tambak</strong><br><br><br><br>
                    <span style="border-bottom: 1px solid #000; padding: 0 10px;">{{ $form['name_of_farmer'] ?? $originalPond->farmer->name_of_farmer ?? '-' }}</span>
                </td>
                <td style="width: 33%; text-align: center; border:none;">
                    <strong>Supervisor</strong>
                    <div class="signature-box">
                        @if($inspection->ttd_supervisor)
                            <img src="data:image/png;base64,{{ $inspection->ttd_supervisor }}" class="signature-image" alt="Tanda Tangan Supervisor">
                        @else
                            <br><br><br>(TTD Belum Ada)
                        @endif
                    </div>
                    <span style="border-bottom: 1px solid #000; padding: 0 10px;">{{ $inspection->supervisor->nama ?? 'Nama Supervisor' }}</span>
                </td>
                <td style="width: 33%; text-align: center; border:none;">
                    <strong>Manager</strong>
                    <div class="signature-box">
                        @if($inspection->ttd_manager)
                            <img src="data:image/png;base64,{{ $inspection->ttd_manager }}" class="signature-image" alt="Tanda Tangan Manager">
                        @else
                            <br><br><br>(TTD Belum Ada)
                        @endif
                    </div>
                    <span style="border-bottom: 1px solid #000; padding: 0 10px;">{{ $inspection->manager->nama ?? 'Nama Manager' }}</span>
                </td>
            </tr>
        </table>
    </div>
</div>
