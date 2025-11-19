@php
    // Helper untuk checkbox Dejavu Sans
    $box = fn($val) => !empty($val) ? '☑' : '☐';
@endphp
<div class="content">

    <h5>6. Kondisi Lingkungan (Lanjutan)</h5>
    <table>
        <tr>
            <td class="section-title">
                <strong>Kondisi Tanaman</strong><br>
                <div style="font-weight: normal;">
                    Jenis dan jumlah pohon di pematang (jelaskan): <br>
                    {{ $form['kondisi_tanaman'] ?? '-' }}
                </div>
            </td>
        </tr>
        <tr>
            <td>
                Sempadan curah, sungai, pantai (jelaskan):
                <div style="font-size:11px; margin-top:5px; line-height: 1.5;">
                    <span style="margin-right: 15px; white-space: nowrap;">
                        {!! $box($form['checkbox_anak_sungai'] ?? null) !!}
                        Sempadan anak sungai: {{ $form['sempadan_anak_sungai'] ?? '-' }} m
                    </span>
                    <span style="margin-right: 15px; white-space: nowrap;">
                        {!! $box($form['checkbox_sungai'] ?? null) !!}
                        Sempadan sungai: {{ $form['sempadan_sungai'] ?? '-' }} m
                    </span>
                    <span style="white-space: nowrap;">
                        {!! $box($form['checkbox_pantai'] ?? null) !!}
                        Sempadan pantai: {{ $form['sempadan_pantai'] ?? '-' }} m
                    </span>
                </div>
            </td>
        </tr>
    </table>

    <h5 style="margin-top: 10px;">7. Tenaga Kerja & Kesimpulan</h5>
    <div style="border:1px solid #000; padding:5px; font-size:11px; margin-bottom:8px;">
        <table style="width: 100%; font-size:11px; border: none;">
            <tr><td style="border:none;">Apakah ada Pekerja Anak: <span style="border-bottom:1px dotted #000;">{{ $form['pekerja_anak'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Sistem pembayaran upah: <span style="border-bottom:1px dotted #000;">{{ $form['sistem_upah'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Apakah pekerja ikut organisasi/asosiasi: <span style="border-bottom:1px dotted #000;">{{ $form['organisasi'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Kapan terakhir mengikuti pelatihan: <span style="border-bottom:1px dotted #000;">{{ $form['pelatihan'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Peralatan untuk keamanan kerja: <span style="border-bottom:1px dotted #000;">{{ $form['peralatan'] ?? '-' }}</span></td></tr>
            <tr><td style="border:none;">Keterlibatan perempuan: <span style="border-bottom:1px dotted #000;">{{ $form['perempuan'] ?? '-' }}</span></td></tr>
        </table>
    </div>

    <table>
        <tr>
            <td style="width:33%; min-height:70px; vertical-align: top;"><b>Jenis temuan:</b><br>{{ $form['jenis_temuan'] ?? '-' }}</td>
            <td style="width:33%; min-height:70px; vertical-align: top;"><b>Kriteria kepatuhan:</b><br>{{ $form['kriteria_kepatuhan'] ?? '-' }}</td>
            <td style="width:34%; min-height:70px; vertical-align: top;"><b>Kategori kepatuhan:</b><br>{{ $form['kategori_kepatuhan'] ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="min-height:100px; vertical-align: top;">
                <b>Kesimpulan inspeksi:</b> Sistem budidaya, pelanggaran, perubahan, udang (kapasitas, kondisi),
                bandeng (kapasitas, kondisi), rekomendasi, dll. <br>
                {{ $form['kesimpulan_inspeksi'] ?? '-' }}
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="min-height:100px; vertical-align: top;">
                <b>Training yang diberikan setelah Inspeksi:</b><br>
                {{ $form['training_setelah_inspeksi'] ?? '-' }}
                <br><br>
                <b>Memo Tambahan:</b> <br>
                {{ $form['memo_tambahan'] ?? '-' }}
            </td>
        </tr>
    </table>

    <h5 style="margin-top: 15px;">8. Verifikasi & Tanda Tangan</h5>

    <table class="text-center signature-table">
        <thead>
            <tr>
                <th>Interviewed</th>
                <th>Inspection by</th>
                <th>Verified by</th>
                <th>Approval by</th>
            </tr>
        </thead>
        <tbody>
            {{-- Baris untuk Tanda Tangan (Gambar) --}}
            <tr class="signature-row">
                <td>
                    {{-- TTD PETANI (dari $form) --}}
                    @if(!empty($form['ttd_interviewed']))
                        <img src="{{ $form['ttd_interviewed'] }}" alt="TTD Interviewed" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td>
                    {{-- TTD INSPEKTUR (dari $form) --}}
                    @if(!empty($form['ttd_inspection']))
                        <img src="{{ $form['ttd_inspection'] }}" alt="TTD Inspection" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td>
                    {{-- TTD SUPERVISOR (dari $inspection) --}}
                    @if(!empty($inspection->ttd_supervisor))
                        <img src="{{ $inspection->ttd_supervisor }}" alt="TTD Supervisor" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td>
                    {{-- TTD MANAGER (dari $inspection) --}}
                    @if(!empty($inspection->ttd_manager))
                        <img src="{{ $inspection->ttd_manager }}" alt="TTD Manager" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
            </tr>

            {{-- Baris untuk Nama & Jabatan --}}
            <tr class="name-row">
                <td>
                    Nama: {{ $form['interviewed_name'] ?? '-' }} <br>
                    (Farmer / Farm Manager)
                </td>
                <td>
                    Nama: {{ $inspection->inspector->nama ?? '-' }} <br>
                    (Inspector)
                </td>
                <td>
                    Nama: {{ $inspection->supervisor->nama ?? '-' }} <br>
                    (Supervisor Inspector)
                </td>
                <td>
                    Nama: {{ $inspection->manager->nama ?? '-' }} <br>
                    (Manager Inspector)
                </td>
            </tr>
        </tbody>
    </table>

    {{-- BAGIAN 9: LAMPIRAN FOTO --}}
    @php
        // Cek foto_panen (bisa jadi 'foto_panen[]' atau 'foto_panen')
        $fotoPanen = $form['foto_panen'] ?? ($form['foto_panen[]'] ?? []);
        if (!is_array($fotoPanen)) $fotoPanen = [$fotoPanen];
        $fotoPanen = array_filter($fotoPanen);
        $hasFotoPanen = !empty($fotoPanen);

        // Cek foto_bahan (bisa jadi 'foto_bahan[]' atau 'foto_bahan')
        $fotoBahan = $form['foto_bahan'] ?? ($form['foto_bahan[]'] ?? []);
        if (!is_array($fotoBahan)) $fotoBahan = [$fotoBahan];
        $fotoBahan = array_filter($fotoBahan);
        $hasFotoBahan = !empty($fotoBahan);
    @endphp

    @if($hasFotoPanen || $hasFotoBahan)
        <div class="page-break"></div>
        <h5>9. Lampiran Foto Catatan</h5>

        <div class="lampiran-container">

            {{-- Tampilkan Foto Catatan Panen --}}
            @if($hasFotoPanen)
                <h6>A. Foto Catatan Panen & Bukti Transaksi</h6>
                @foreach($fotoPanen as $foto)
                    @if(!empty($foto))
                        <img src="{{ $foto }}" alt="Foto Panen" class="lampiran-foto">
                    @endif
                @endforeach
                <div style="clear: both; margin-top: 15px;"></div>
            @endif

            {{-- Tampilkan Foto Bahan Penunjang --}}
            @if($hasFotoBahan)
                <h6>B. Foto Catatan Bahan Penunjang & Bukti Pembelian</h6>
                @foreach($fotoBahan as $foto)
                    @if(!empty($foto))
                        <img src="{{ $foto }}" alt="Foto Bahan" class="lampiran-foto">
                    @endif
                @endforeach
                <div style="clear: both;"></div>
            @endif

        </div>
    @endif

</div>
