@php
    // Helper untuk checkbox Dejavu Sans
    $box = fn($val) => !empty($val) ? '☑' : '☐';
    // Helper untuk mengubah newline (\n) menjadi <br>
    $multiline = fn($text) => nl2br(e($text));

    // PASTIKAN $getData DITERIMA DARI PARENT VIEW
    if (!isset($getData)) {
        // Fallback jika lupa di-pass dari report.blade.php (walaupun seharusnya di-pass)
        $getData = fn($key) => $form[$key] ?? null;
    }

    // Tanggal yang diminta (Digunakan di file utama, tapi didefinisikan di sini untuk konteks)
    $fixed_date = '1 April 2024';
@endphp

<style>
    /* --- HANYA MENGUBAH ROTASI DI SINI --- */
    /* Menghapus transform: rotate(90deg); dari foto dokumen penebaran */
    .foto-item.foto-windu img {
        /* Hapus rotasi. Gunakan properti normal untuk potret/landscape */
        transform: none;
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 360px;
        object-fit: contain;
    }

    /* Tambahan CSS untuk Judul Terpusat Absolut */
    .centered-title-page {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        margin-top: -50px; /* Untuk mengompensasi header */
        /* PENTING: Untuk memastikan ini menempati halaman sendiri */
        page-break-after: always;
    }

    /* ... (CSS lainnya dipertahankan) ... */

    .content {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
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

    .checkbox-container {
        white-space: nowrap;
        font-family: DejaVu Sans, sans-serif;
    }

    /* --- CSS UNTUK KOTAK TANDA TANGAN --- */
    .signature-table td {
        height: 120px;
        padding: 0;
        text-align: center;
    }

    .signature-row td {
        height: 80px;
        vertical-align: middle;
        position: relative;
    }

    .signature-table img {
        max-height: 75px;
        width: auto;
        display: block;
        margin: auto;
    }

    .name-row td {
        height: 40px;
        font-size: 9px;
        vertical-align: top;
        padding-top: 5px;
        line-height: 1.2;
    }

    /* --- CSS UNTUK TENAGA KERJA & VERIFIKASI --- */
    .tenaga-kerja-box {
        border: 1px solid #000;
        padding: 5px;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .tenaga-kerja-box table td {
        border: none;
        padding: 0 0 2px 0;
        line-height: 1.4;
    }

    .dotted-line {
        border-bottom: 1px dotted #000;
        display: inline-block;
        min-width: 60%;
        margin-left: 5px;
    }

    /* --- CSS UNTUK LAMPIRAN FOTO --- */
    .lampiran-container {
        width: 100%;
    }

    .lampiran-container::after {
        content: "";
        display: table;
        clear: both;
    }

    .foto-item {
        float: left;
        width: 48%;
        margin: 1%;
        padding: 5px;
        border: 1px solid #eee;
        box-sizing: border-box;
        page-break-inside: avoid;
        height: 380px;
        text-align: center;
    }

    .foto-item img {
        width: 100%;
        height: 100%;
        max-height: 360px;
        object-fit: contain;
        vertical-align: middle;
    }
</style>


<div class="content">

    {{-- 5. KONDISI TANAMAN & SEMPADAN --}}
    <h5 style="margin-top: 0;">5. Kondisi tanaman (Lanjutan)</h5>
    <table style="margin-bottom: 10px;">
        <tr>
            <td style="border-bottom: none;">
                <strong>Kondisi tanaman</strong><br>
                Jenis dan jumlah pohon dipematang (jelaskan): <br>
                {!! $multiline($form['kondisi_tanaman'] ?? '-') !!}
            </td>
        </tr>
        <tr>
            <td style="border-top: none;">
                Sempadan curah, sungai, pantai (jelaskan):
                <div style="font-size:10px; margin-top:5px; line-height: 1.5;">
                    <span class="checkbox-container" style="margin-right: 15px;">
                        {!! $box($form['checkbox_anak_sungai'] ?? null) !!}
                        Sempadan anak sungai: <span class="dotted-line"
                            style="min-width: 50px;">{{ $form['sempadan_anak_sungai'] ?? '-' }}</span> m
                    </span>
                    <span class="checkbox-container" style="margin-right: 15px;">
                        {!! $box($form['checkbox_sungai'] ?? null) !!}
                        Sempadan sungai: <span class="dotted-line"
                            style="min-width: 50px;">{{ $form['sempadan_sungai'] ?? '-' }}</span> m
                    </span>
                    <span class="checkbox-container">
                        {!! $box($form['checkbox_pantai'] ?? null) !!}
                        Sempadan pantai: <span class="dotted-line"
                            style="min-width: 50px;">{{ $form['sempadan_pantai'] ?? '-' }}</span> m
                    </span>
                </div>
            </td>
        </tr>
    </table>

    {{-- 6. TENAGA KERJA --}}
    <h5 style="margin-top: 10px;">6. Tenaga Kerja</h5>

    {{-- Kotak Tenaga Kerja (Isian di sini umumnya single line) --}}
    <div class="tenaga-kerja-box">
        <table style="width: 100%; font-size:10px; border: none; margin-bottom: 0;">
            <tr>
                <td style="width:100%;">Apakah ada Pekerja Anak: <span
                        class="dotted-line">{{ $form['pekerja_anak'] ?? '-' }}</span></td>
            </tr>
            <tr>
                <td>Sistem pembayaran upah: <span class="dotted-line">{{ $form['sistem_upah'] ?? '-' }}</span></td>
            </tr>
            <tr>
                <td>Apakah pekerja ikut organisasi/asosiasi: <span
                        class="dotted-line">{{ $form['organisasi'] ?? '-' }}</span></td>
            </tr>
            <tr>
                <td>Kapan terakhir mengikuti pelatihan: <span class="dotted-line">{{ $form['pelatihan'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>Peralatan untuk keamanan kerja: <span class="dotted-line">{{ $form['peralatan'] ?? '-' }}</span>
                </td>
            </tr>
            <tr>
                <td>Keterlibatan perempuan: <span class="dotted-line">{{ $form['perempuan'] ?? '-' }}</span></td>
            </tr>
        </table>
    </div>

    {{-- Temuan, Kriteria, Kategori --}}
    <table style="margin-bottom: 10px;">
        <thead>
            <tr>
                <th style="width:33%;">Jenis temuan</th>
                <th style="width:33%;">Kriteria kepatuhan</th>
                <th style="width:34%;">Kategori kepatuhan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                {{-- Menggunakan $multiline --}}
                <td style="min-height:50px; vertical-align: top;">{!! $multiline($form['jenis_temuan'] ?? '-') !!}</td>
                <td style="min-height:50px; vertical-align: top;">{!! $multiline($form['kriteria_kepatuhan'] ?? '-') !!}</td>
                <td style="min-height:50px; vertical-align: top;">{!! $multiline($form['kategori_kepatuhan'] ?? '-') !!}</td>
            </tr>
        </tbody>
    </table>

    {{-- Kesimpulan Inspeksi --}}
    <table style="margin-bottom: 10px;">
        <tr>
            <td style="min-height:70px; vertical-align: top;">
                Kesimpulan Inspeksi : Sistem budidaya, reboisasi, pelanggaran, perubahan, udang (kapasitas, kondisi),
                bandeng (kapasitas, kondisi), rekomendasi, dll.
                <br>
                {{-- Menggunakan $multiline --}}
                {!! $multiline($form['kesimpulan_inspeksi'] ?? '-') !!}
            </td>
        </tr>
    </table>

    {{-- Training & Memo Tambahan --}}
    <table style="margin-bottom: 15px;">
        <tr>
            <td style="min-height:70px; vertical-align: top;">
                Training yang diberikan setelah Inspeksi:
                <br>
                {{-- Menggunakan $multiline --}}
                {!! $multiline($form['training_setelah_inspeksi'] ?? '-') !!}
                <br><br>
                Memo Tambahan:
                <br>
                {{-- Menggunakan $multiline --}}
                {!! $multiline($form['memo_tambahan'] ?? '-') !!}
            </td>
        </tr>
    </table>

    {{-- TABEL TANDA TANGAN --}}
    <table class="text-center signature-table">
        <thead>
            <tr>
                <th style="width: 25%;">Interviewed</th>
                <th style="width: 25%;">Inspection by</th>
                <th style="width: 25%;">Verified by</th>
                <th style="width: 25%;">Approval by</th>
            </tr>
        </thead>
        <tbody>
            {{-- Baris untuk Tanda Tangan (Gambar) --}}
            <tr class="signature-row">
                <td>
                    @if (!empty($form['ttd_interviewed']))
                        <img src="{{ $form['ttd_interviewed'] }}" alt="TTD Interviewed">
                    @endif
                </td>
                <td>
                    @if (!empty($form['ttd_inspection']))
                        <img src="{{ $form['ttd_inspection'] }}" alt="TTD Inspection">
                    @endif
                </td>
                <td>
                    @if (!empty($inspection->ttd_supervisor))
                        <img src="{{ $inspection->ttd_supervisor }}" alt="TTD Supervisor">
                    @endif
                </td>
                <td>
                    @if (!empty($inspection->ttd_manager))
                        <img src="{{ $inspection->ttd_manager }}" alt="TTD Manager">
                    @endif
                </td>
            </tr>

            {{-- Baris untuk Nama & Jabatan --}}
            <tr class="name-row">
                <td>
                    {{ $form['interviewed_name'] ?? '-' }} <br>
                    (Farmer / Farm Manager)
                </td>
                <td>
                    {{ $inspection->inspector->nama ?? '-' }} <br>
                    (Inspector)
                </td>
                <td>
                    {{ $inspection->supervisor->nama ?? '-' }} <br>
                    (Supervisor Inspector)
                </td>
                <td>
                    {{ $inspection->manager->nama ?? '-' }} <br>
                    (Manager Inspector)
                </td>
            </tr>
        </tbody>
    </table>

    {{-- BAGIAN TAMBAHAN: VERIFIKASI HASIL INSPEKSI (Ambil dari $form) --}}
    <h5 style="margin-top: 15px; border: none;">Verifikasi Hasil Inspeksi:</h5>
    <table style="border: none; font-size: 10px; margin-top: -5px;">
        <tr style="border: none;">
            <td style="border: none; width: 25%; padding: 0 5px 0 0;">Tanggal</td>
            <td style="border: none; width: 75%; padding: 0;">: <span class="dotted-line"
                    style="min-width: 80%;">{{ $form['verifikasi_tanggal'] ?? '-' }}</span></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none; padding: 0 5px 0 0;">Nama</td>
            <td style="border: none; padding: 0;">: <span class="dotted-line"
                    style="min-width: 80%;">{{ $form['verifikasi_nama'] ?? '-' }}</span></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none; padding: 0 5px 0 0;">Jabatan</td>
            <td style="border: none; padding: 0;">: <span class="dotted-line"
                    style="min-width: 80%;">{{ $form['verifikasi_jabatan'] ?? '-' }}</span></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none; padding: 0 5px 0 0;">Status Tambak</td>
            <td style="border: none; padding: 0;">: <span class="dotted-line"
                    style="min-width: 80%;">{{ $form['verifikasi_status_tambak'] ?? '-' }}</span></td>
        </tr>
    </table>

    {{-- ======================================================== --}}
    {{-- BAGIAN 9: LAMPIRAN FOTO (Pindah ke Halaman Baru) --}}
    {{-- ======================================================== --}}

    @php
        // Cek foto_windu (DARI STEP 1)
        $fotoWindu = $form['foto_windu'] ?? ($form['foto_windu[]'] ?? []);
        if (!is_array($fotoWindu)) {
            $fotoWindu = [$fotoWindu];
        }
        $fotoWindu = array_filter($fotoWindu);
        $hasFotoWindu = !empty($fotoWindu);

        // Cek foto_panen (DARI STEP 2)
        $fotoPanen = $form['foto_panen'] ?? ($form['foto_panen[]'] ?? []);
        if (!is_array($fotoPanen)) {
            $fotoPanen = [$fotoPanen];
        }
        $fotoPanen = array_filter($fotoPanen);
        $hasFotoPanen = !empty($fotoPanen);

        // Cek foto_bahan (DARI STEP 2)
        $fotoBahan = $form['foto_bahan'] ?? ($form['foto_bahan[]'] ?? []);
        if (!is_array($fotoBahan)) {
            $fotoBahan = [$fotoBahan];
        }
        $fotoBahan = array_filter($fotoBahan);
        $hasFotoBahan = !empty($fotoBahan);
    @endphp

    {{-- Tampilkan bagian ini HANYA jika ada salah satu dari foto --}}
    @if ($hasFotoWindu || $hasFotoPanen || $hasFotoBahan)

        {{-- PENTING: Pindah ke halaman baru untuk Judul Lampiran (Halaman 4) --}}
        <div class="page-break"></div>

        {{-- CONTAINER KHUSUS UNTUK MEMUSATKAN JUDUL DI TENGAH HALAMAN --}}
        {{-- HAPUSKAN HEIGHT 100VH dan MARGIN-TOP -50PX --}}
        <div style="text-align: center; margin-top: 50px;">
            <h5 style="font-size: 16px; border: none; display: block; width: 100%;">9. LAMPIRAN FOTO</h5>
        </div>

        {{-- Pindah ke halaman berikutnya untuk FOTO yang sebenarnya (Halaman 5 dan seterusnya) --}}
        {{-- <div class="page-break"></div> --}}

        <div class="lampiran-container">

            {{-- Halaman Foto dimulai di sini --}}

            {{-- Tampilkan Foto Dokumen Penebaran (dari Step 1) --}}
            @if ($hasFotoWindu)
                <h6
                    style="font-size: 12px; font-weight: bold; margin-top: 10px; margin-bottom: 10px; padding: 5px; background-color: #f8f8f8;">
                    A. Foto Dokumen Penebaran (Windu - Step 1)</h6>
                @forelse($fotoWindu as $foto)
                    @if (!empty($foto))
                        <div class="foto-item foto-windu">
                            <img src="{{ $foto }}" alt="Foto Penebaran">
                        </div>
                    @endif
                @empty
                    <p style="font-style: italic; margin-left: 5px;">Tidak ada foto lampiran dokumen penebaran.</p>
                @endforelse
                <div style="clear: both; margin-top: 15px;"></div>
            @endif

            {{-- Tampilkan Foto Catatan Panen --}}
            @if ($hasFotoPanen)
                <h6
                    style="font-size: 12px; font-weight: bold; margin-top: 10px; margin-bottom: 10px; padding: 5px; background-color: #f8f8f8;">
                    B. Foto Catatan Panen & Bukti Transaksi (Step 2)</h6>
                @forelse($fotoPanen as $foto)
                    @if (!empty($foto))
                        <div class="foto-item">
                            <img src="{{ $foto }}" alt="Foto Panen">
                        </div>
                    @endif
                @empty
                    <p style="font-style: italic; margin-left: 5px;">Tidak ada foto lampiran catatan panen.</p>
                @endforelse
                <div style="clear: both; margin-top: 15px;"></div>
            @endif

            {{-- Tampilkan Foto Bahan Penunjang --}}
            @if ($hasFotoBahan)
                <h6
                    style="font-size: 12px; font-weight: bold; margin-top: 10px; margin-bottom: 10px; padding: 5px; background-color: #f8f8f8;">
                    C. Foto Catatan Bahan Penunjang & Bukti Pembelian (Step 2)</h6>
                @forelse($fotoBahan as $foto)
                    @if (!empty($foto))
                        <div class="foto-item">
                            <img src="{{ $foto }}" alt="Foto Bahan">
                        </div>
                    @endif
                @empty
                    <p style="font-style: italic; margin-left: 5px;">Tidak ada foto lampiran catatan bahan penunjang.
                    </p>
                @endforelse
                <div style="clear: both;"></div>
            @endif

        </div>
    @endif

</div>
