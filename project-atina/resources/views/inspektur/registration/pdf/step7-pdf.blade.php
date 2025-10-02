<style>
    /* CSS KHUSUS UNTUK STEP 7 SESUAI CONTOH ANDA */
    @page { margin: 15mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; margin: 10px; }
    .step7-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    .step7-table th, .step7-table td { border: 1px solid #000; padding: 3px; vertical-align: top; }
    .step7-table th { text-align: center; background: #f2f2f2; font-size: 9px; }
    h3 { margin: 6px 0; font-size: 12px; }
    .text-right { text-align: right; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; font-size: 9px; }
</style>

{{-- KONTEN STEP 7 --}}
<div>
    @php
        // Helper untuk checkbox (array)
        function checkbox($value, $array) {
            return in_array($value, (array) ($array ?? [])) ? '☑' : '☐';
        }
        // Helper untuk radio (string)
        function radio($value, $current) {
            return ($value == ($current ?? '')) ? '☑' : '☐';
        }
    @endphp

    {{-- ------------------------ Bagian Pencatatan ------------------------ --}}
    <h3>● Pencatatan</h3>
    <table class="step7-table">
        <tr>
            <td style="width:20%;"><b>Catatan Harian</b></td>
            <td style="width:20%;">Nama pengisi: {{ $draftData['catatan_harian_nama'] ?? '-' }}</td>
            <td style="width:20%;">
                {!! checkbox('baik', $draftData['catatan_harian_status']) !!} baik <br>
                {!! checkbox('cukup', $draftData['catatan_harian_status']) !!} cukup <br>
                {!! checkbox('kurang', $draftData['catatan_harian_status']) !!} kurang <br>
                {!! checkbox('tidak ada', $draftData['catatan_harian_status']) !!} tidak ada
            </td>
            <td style="width:40%;">Keterangan: {{ $draftData['catatan_harian_keterangan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td><b>Kegiatan Harian</b></td>
            <td>Nama pengisi: {{ $draftData['kegiatan_harian_nama'] ?? '-' }}</td>
            <td>
                {!! checkbox('baik', $draftData['kegiatan_harian_status']) !!} baik <br>
                {!! checkbox('cukup', $draftData['kegiatan_harian_status']) !!} cukup <br>
                {!! checkbox('kurang', $draftData['kegiatan_harian_status']) !!} kurang <br>
                {!! checkbox('tidak ada', $draftData['kegiatan_harian_status']) !!} tidak ada
            </td>
            <td>Keterangan: {{ $draftData['kegiatan_harian_keterangan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td><b>Data Panen</b><br><small>(siklus sebelumnya)</small></td>
            <td>Nama pengisi: {{ $draftData['data_panen_nama'] ?? '-' }}</td>
            <td>
                {!! checkbox('baik', $draftData['data_panen_status']) !!} baik <br>
                {!! checkbox('cukup', $draftData['data_panen_status']) !!} cukup <br>
                {!! checkbox('kurang', $draftData['data_panen_status']) !!} kurang <br>
                {!! checkbox('tidak ada', $draftData['data_panen_status']) !!} tidak ada
            </td>
            <td>Keterangan: {{ $draftData['data_panen_keterangan'] ?? '-' }}</td>
        </tr>
    </table>

    {{-- ------------------ Bagian Lingkungan & Kebersihan ------------------ --}}
    <h3>● Lingkungan & Kebersihan</h3>
    <table class="step7-table">
        <tr>
            <td colspan="2">
                <b>Potensi kontaminasi dan polusi</b> <small>[limbah, sampah, kotoran manusia dan hewan]</small>: <br>
                {!! checkbox('tambak sendiri', $draftData['kontaminasi']) !!} dari tambak sendiri &nbsp;
                {!! checkbox('lahan pertanian', $draftData['kontaminasi']) !!} dari lahan pertanian &nbsp;
                {!! checkbox('perkampungan', $draftData['kontaminasi']) !!} dari perkampungan &nbsp;
                {!! checkbox('tambak tetangga', $draftData['kontaminasi']) !!} dari tambak tetangga &nbsp;
                {!! checkbox('lain-lain', $draftData['kontaminasi']) !!} lain-lain <br>
                Jelaskan: <i>{{ $draftData['potensi_polusi'] ?? '-' }}</i>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <b>Kondisi kontaminasi dan polusi (apa, dari mana, bagaimana, kapan):</b><br>
                {{ $draftData['kondisi_kontaminasi'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="width:50%;">
                <b>Bagaimana anda membuang sampah di tambak:</b><br>
                Baterai: {{ $draftData['sampah_baterai'] ?? '-' }} <br>
                Plastik, kaleng dll: {{ $draftData['sampah_plastik'] ?? '-' }} <br>
                Lain-lain: {{ $draftData['sampah_lain'] ?? '-' }} <br><br>
                <b>Ada toilet di tambak?</b><br>
                {!! radio('ada', $draftData['toilet']) !!} Ada &nbsp;
                {!! radio('tidak', $draftData['toilet']) !!} Tidak
            </td>
            <td style="width:50%;">
                <b>Lingkungan sekitar (pilihan ganda OK)</b><br>
                {!! checkbox('lahan pertanian', $draftData['lingkungan']) !!} lahan pertanian &nbsp;
                {!! checkbox('berohan', $draftData['lingkungan']) !!} berohan &nbsp;
                {!! checkbox('tambak tradisi', $draftData['lingkungan']) !!} tambak tradisi <br>
                {!! checkbox('tambak intensif/semi', $draftData['lingkungan']) !!} tambak intensif/semi &nbsp;
                {!! checkbox('desa', $draftData['lingkungan']) !!} desa/perkampungan <br>
                {!! checkbox('perumahan', $draftData['lingkungan']) !!} perumahan &nbsp;
                {!! checkbox('pantai', $draftData['lingkungan']) !!} pantai &nbsp;
                {!! checkbox('curah', $draftData['lingkungan']) !!} curah &nbsp;
                {!! checkbox('sungai', $draftData['lingkungan']) !!} sungai <br>
                {!! checkbox('hutan bakau', $draftData['lingkungan']) !!} hutan bakau &nbsp;
                {!! checkbox('hutan lindung', $draftData['lingkungan']) !!} hutan lindung <br>
                {!! checkbox('lain lain', $draftData['lingkungan']) !!} lain lain: <i>{{ $draftData['lingkungan_lain_keterangan'] ?? '' }}</i>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <b>Kondisi tanaman</b><br>
                Jenis pohon di galengan: {{ $draftData['kondisi_tanaman'] ?? '-' }} <br>
                Jumlah pohon di galengan:
                {!! radio('baik', $draftData['jumlah_pohon']) !!} Baik &nbsp;
                {!! radio('cukup', $draftData['jumlah_pohon']) !!} Cukup &nbsp;
                {!! radio('kurang', $draftData['jumlah_pohon']) !!} Kurang
                &nbsp; | &nbsp; Keterangan: {{ $draftData['jumlah_pohon_ket'] ?? '-' }} <br><br>

                <b>Sempadan curah, sungai, pantai:</b><br>
                {!! radio('baik', $draftData['sempadan']) !!} Baik &nbsp;
                {!! radio('cukup', $draftData['sempadan']) !!} Cukup &nbsp;
                {!! radio('kurang', $draftData['sempadan']) !!} Kurang <br>
                Curah: {{ $draftData['sempadan_curah'] ?? '-' }} m &nbsp; | &nbsp;
                Sungai: {{ $draftData['sempadan_sungai'] ?? '-' }} m &nbsp; | &nbsp;
                Pantai: {{ $draftData['sempadan_pantai'] ?? '-' }} m
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <b>Apakah ada pembukaan lahan baru di sebelah lahan?</b><br>
                {!! radio('tidak', $draftData['pembukaan']) !!} Tidak &nbsp;
                {!! radio('ya', $draftData['pembukaan']) !!} Ya <br>
                Jelaskan: {{ $draftData['pembukaan_lahan'] ?? '-' }}
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="step7-table">
            <tr>
                <td style="width: 33.3%;">INS.I.F.04.00</td>
                <td class="text-center" style="width: 33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width: 33.3%;">Halaman 4 dari 5</td>
            </tr>
        </table>
    </div>
</div>
