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
                <table style="width: 100%; border: none; font-size:11px; margin-top:5px;">
                    <tr>
                        <td style="border:none; white-space:nowrap;">
                            {!! $box($form['checkbox_anak_sungai'] ?? null) !!}
                            Sempadan anak sungai: {{ $form['sempadan_anak_sungai'] ?? '-' }} m
                        </td>
                        <td style="border:none; white-space:nowrap;">
                            {!! $box($form['checkbox_sungai'] ?? null) !!}
                            Sempadan sungai: {{ $form['sempadan_sungai'] ?? '-' }} m
                        </td>
                        <td style="border:none; white-space:nowrap;">
                            {!! $box($form['checkbox_pantai'] ?? null) !!}
                            Sempadan pantai: {{ $form['sempadan_pantai'] ?? '-' }} m
                        </td>
                    </tr>
                </table>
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
            <td style="width:33%; height:70px;"><b>Jenis temuan:</b><br>{{ $form['jenis_temuan'] ?? '-' }}</td>
            <td style="width:33%; height:70px;"><b>Kriteria kepatuhan:</b><br>{{ $form['kriteria_kepatuhan'] ?? '-' }}</td>
            <td style="width:34%; height:70px;"><b>Kategori kepatuhan:</b><br>{{ $form['kategori_kepatuhan'] ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="height:100px;">
                <b>Kesimpulan inspeksi:</b> Sistem budidaya, pelanggaran, perubahan, udang (kapasitas, kondisi),
                bandeng (kapasitas, kondisi), rekomendasi, dll. <br>
                {{ $form['kesimpulan_inspeksi'] ?? '-' }}
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="height:100px;">
                <b>Training yang diberikan setelah Inspeksi:</b><br>
                {{ $form['training_setelah_inspeksi'] ?? '-' }}
                <br><br>
                <b>Memo Tambahan:</b> <br>
                {{ $form['memo_tambahan'] ?? '-' }}
            </td>
        </tr>
    </table>

    <h5 style="margin-top: 15px;">8. Verifikasi & Tanda Tangan</h5>
    <table class="text-center" style="font-size:11px; margin-top:5px;">
        <thead>
            <tr>
                <th style="width: 25%;">Interviewed</th>
                <th style="width: 25%;">Inspection by</th>
                <th style="width: 25%;">Verified by</th>
                <th style="width: 25%;">Approval by</th>
            </tr>
        </thead>
        <tbody>
            <tr style="height: 100px;">
                <td style="vertical-align: top;">
                    @if(!empty($form['ttd_interviewed']))
                        <img src="{{ $form['ttd_interviewed'] }}" alt="TTD Interviewed" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td style="vertical-align: top;">
                    @if(!empty($form['ttd_inspection']))
                        <img src="{{ $form['ttd_inspection'] }}" alt="TTD Inspection" style="max-height: 80px; width:auto; margin-top: 5px;">
                    @endif
                </td>
                <td style="vertical-align: top;">
                    {{-- TTD Supervisor akan diisi di langkah approval --}}
                </td>
                <td style="vertical-align: top;">
                    {{-- TTD Manager akan diisi di langkah approval --}}
                </td>
            </tr>
            <tr>
                <td>
                    {{-- PERBAIKAN: Menggunakan key 'interviewed_name' --}}
                    Nama: {{ $form['interviewed_name'] ?? '-' }} <br>
                    (Farmer / Farm Manager)
                </td>
                <td>
                    {{-- PERBAIKAN: Menggunakan key 'nama_inspektur' atau relasi --}}
                    Nama: {{ $form['nama_inspektur'] ?? $inspection->inspector->nama ?? '-' }} <br>
                    (Inspector)
                </td>
                <td>
                    Nama: <br>
                    (Supervisor Inspector)
                </td>
                <td>
                    Nama: <br>
                    (Manager Inspector)
                </td>
            </tr>
        </tbody>
    </table>
</div>
