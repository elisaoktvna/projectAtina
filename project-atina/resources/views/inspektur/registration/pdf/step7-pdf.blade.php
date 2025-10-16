<style>
    /* 🎨 CSS KHUSUS UNTUK STEP 7 - Versi Checkbox CSS */
    @page { margin: 15mm; }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 10px;
    }

    .step7-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .step7-table th,
    .step7-table td {
        border: 1px solid #000;
        padding: 5px;
        vertical-align: top;
    }

    .step7-table th {
        text-align: center;
        background: #f2f2f2;
        font-weight: bold;
    }

    h3, strong {
        font-family: "Times New Roman", Times, serif;
        font-size: 12px;
        margin: 6px 0;
    }

    .text-right { text-align: right; }

    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
    }

    /* ✅ Checkbox CSS Style */
    .checkbox {
        display: inline-block;
        width: 10px;
        height: 8px;
        border: 1px solid #000;
        margin-right: 4px;
        vertical-align: middle;
        position: relative;
    }

    .checkbox.checked::after {
        content: "";
        position: absolute;
        left: 2px;
        top: 1px;
        width: 6px;
        height: 10px;
        border: solid #000;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }
</style>

{{-- 🧾 KONTEN STEP 7 --}}
<div>
    @php
        function cssCheckbox($value, $array) {
            $checked = in_array($value, (array) ($array ?? [])) ? 'checked' : '';
            return '<span class="checkbox ' . $checked . '"></span>';
        }

        function cssRadio($value, $current) {
            $checked = ($value == ($current ?? '')) ? 'checked' : '';
            return '<span class="checkbox ' . $checked . '"></span>';
        }
    @endphp

    {{-- ------------------------ Bagian Pencatatan ------------------------ --}}
    <strong style="font-size: 13px;">• Pencatatan</strong><p></p>
    <table class="step7-table">
        <tr>
            <td style="width:20%;"><b>Catatan Harian</b></td>
            <td style="width:20%;">Nama orang yang mengisi dan statusnya:<br>
                {{ $draftData['catatan_harian_nama'] ?? '-' }}</td>
            <td style="width:20%;">
                {!! cssCheckbox('baik', $draftData['catatan_harian_status'] ?? []) !!} baik <br>
                {!! cssCheckbox('cukup', $draftData['catatan_harian_status'] ?? []) !!} cukup <br>
                {!! cssCheckbox('kurang', $draftData['catatan_harian_status'] ?? []) !!} kurang <br>
                {!! cssCheckbox('tidak ada', $draftData['catatan_harian_status'] ?? []) !!} tidak ada
            </td>
            <td style="width:40%;">Keterangan:<br>{{ $draftData['catatan_harian_keterangan'] ?? '-' }}</td>
        </tr>

        <tr>
            <td><b>Kegiatan Harian</b></td>
            <td>Nama orang yang mengisi dan statusnya:<br>
                {{ $draftData['kegiatan_harian_nama'] ?? '-' }}</td>
            <td>
                {!! cssCheckbox('baik', $draftData['kegiatan_harian_status'] ?? []) !!} baik <br>
                {!! cssCheckbox('cukup', $draftData['kegiatan_harian_status'] ?? []) !!} cukup <br>
                {!! cssCheckbox('kurang', $draftData['kegiatan_harian_status'] ?? []) !!} kurang <br>
                {!! cssCheckbox('tidak ada', $draftData['kegiatan_harian_status'] ?? []) !!} tidak ada
            </td>
            <td>Keterangan:<br>{{ $draftData['kegiatan_harian_keterangan'] ?? '-' }}</td>
        </tr>

        <tr>
            <td><b>Data Panen</b><br><small>(siklus sebelumnya; windu, bandeng, lain-lain)</small></td>
            <td>Nama orang yang mengisi dan statusnya:<br>
                {{ $draftData['data_panen_nama'] ?? '-' }}</td>
            <td>
                {!! cssCheckbox('baik', $draftData['data_panen_status'] ?? []) !!} baik <br>
                {!! cssCheckbox('cukup', $draftData['data_panen_status'] ?? []) !!} cukup <br>
                {!! cssCheckbox('kurang', $draftData['data_panen_status'] ?? []) !!} kurang <br>
                {!! cssCheckbox('tidak ada', $draftData['data_panen_status'] ?? []) !!} tidak ada
            </td>
            <td>Keterangan:<br>{{ $draftData['data_panen_keterangan'] ?? '-' }}</td>
        </tr>
    </table>

    {{-- ------------------ Bagian Lingkungan & Kebersihan ------------------ --}}
    <strong style="font-size: 14px;">3. Lingkungan & Kebersihan</strong><p></p>
    <table class="step7-table">
        <tr>
            <td colspan="2">
                <b>Potensi kontaminasi dan polusi (apa, bagaimana?)</b> <small>[limbah, sampah, kotoran manusia dan hewan]:</small> <br><br>
                {!! cssCheckbox('tambak sendiri', $draftData['kontaminasi'] ?? []) !!} dari tambak sendiri &nbsp;
                {!! cssCheckbox('lahan pertanian', $draftData['kontaminasi'] ?? []) !!} dari lahan pertanian &nbsp;
                {!! cssCheckbox('perkampungan', $draftData['kontaminasi'] ?? []) !!} dari perkampungan &nbsp;
                {!! cssCheckbox('tambak tetangga', $draftData['kontaminasi'] ?? []) !!} dari tambak tetangga &nbsp;
                {!! cssCheckbox('lain-lain', $draftData['kontaminasi'] ?? []) !!} lain-lain <br><br>
                Keterangan: <i>{{ $draftData['potensi_polusi'] ?? '-' }}</i>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b>Kondisi kontaminasi dan polusi:</b><br>
                {{ $draftData['kondisi_kontaminasi'] ?? '-' }}
            </td>
        </tr>

        <tr>
            <td style="width:50%;">
                <b>Bagaimana anda membuang sampah di tambak:</b><br><br>
                Baterai: {{ $draftData['sampah_baterai'] ?? '-' }} <br>
                Plastik, kaleng dll: {{ $draftData['sampah_plastik'] ?? '-' }} <br>
                Lain-lain: {{ $draftData['sampah_lain'] ?? '-' }} <br><br>
                <b>Ada toilet di tambak?</b><br>
                {!! cssRadio('ada', $draftData['toilet'] ?? '') !!} Ada &nbsp;
                {!! cssRadio('tidak', $draftData['toilet'] ?? '') !!} Tidak
            </td>

            <td style="width:50%;">
                <b>Lingkungan sekitar (pilihan ganda OK)</b><br>
                @php $lingkungan = $draftData['lingkungan'] ?? []; @endphp

                @foreach (['lahan pertanian','berohan','tambak tradisi','tambak intensif/semi','desa','perumahan','pantai','curah','sungai','hutan bakau','hutan lindung'] as $opt)
                    @if(in_array($opt, $lingkungan))
                        <span class="checkbox checked"></span> {{ $opt }} &nbsp;
                    @endif
                @endforeach

                @if(in_array('lain lain', $lingkungan))
                    <span class="checkbox checked"></span> lain-lain:
                    <i>{{ $draftData['lingkungan_lain_keterangan'] ?? '' }}</i>
                @endif
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b>Kondisi tanaman</b><br>
                Jenis pohon yang ada di galengan: <br>
                {{ $draftData['kondisi_tanaman'] ?? '-' }} <br>

                Jumlah pohon di galengan:
                {!! cssRadio('baik', $draftData['jumlah_pohon'] ?? '') !!} Baik &nbsp;
                {!! cssRadio('cukup', $draftData['jumlah_pohon'] ?? '') !!} Cukup &nbsp;
                {!! cssRadio('kurang', $draftData['jumlah_pohon'] ?? '') !!} Kurang
                ; (Jumlah & keterangan): {{ $draftData['jumlah_pohon_ket'] ?? '-' }} <br><br>

                <b>Sempadan curah, sungai, pantai (jelaskan):</b><br>
                {!! cssRadio('baik', $draftData['sempadan'] ?? '') !!} Baik &nbsp;
                {!! cssRadio('cukup', $draftData['sempadan'] ?? '') !!} Cukup &nbsp;
                {!! cssRadio('kurang', $draftData['sempadan'] ?? '') !!} Kurang <br>
                Sempadan curah: {{ $draftData['sempadan_curah'] ?? '-' }} m &nbsp;|&nbsp;
                Sempadan sungai: {{ $draftData['sempadan_sungai'] ?? '-' }} m &nbsp;|&nbsp;
                Sempadan pantai: {{ $draftData['sempadan_pantai'] ?? '-' }} m
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b>Apakah ada pembukaan lahan baru di sebelah lahan?</b><br>
                {!! cssRadio('tidak', $draftData['pembukaan'] ?? '') !!} Tidak &nbsp;
                {!! cssRadio('ya', $draftData['pembukaan'] ?? '') !!} Ya <br><br>
                Keterangan: {{ $draftData['pembukaan_lahan'] ?? '-' }}
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="step7-table">
            <tr>
                <td style="width:33.3%;">INS.I.F.04.00</td>
                <td class="text-center" style="width:33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width:33.3%;">Halaman 4 dari 5</td>
            </tr>
        </table>
    </div>
</div>
