<style>
    /* CSS KHUSUS UNTUK STEP 6 */
    @page { margin: 15mm; }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 10px;
        line-height: 1.4;
    }

    .step6-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 6px;
    }

    .step6-table th, .step6-table td {
        border: 1px solid #000;
        padding: 3px;
        vertical-align: top;
    }

    .step6-table th {
        text-align: center;
        background: #f2f2f2;
        font-size: 9px;
    }

    h3 {
        margin: 4px 0;
        font-size: 11px;
        font-family: "Times New Roman", Times, serif;
    }

    /* Simbol bulat kecil dengan font DejaVu Sans agar rapi di PDF */
    .symbol-dot {
        font-family: "DejaVu Sans", sans-serif;
        font-size: 9px; /* lebih kecil dari teks judul */
        margin-right: 4px;
    }

    /* ✅ Checkbox proporsional dan rapi di PDF */
    .checkbox {
        display: inline-block;
        width: 10px;
        height: 10px;
        border: 1px solid #000;
        margin-right: 5px;
        vertical-align: middle;
        position: relative;
        box-sizing: border-box;
    }

    /* posisi centang */
    .checkbox.checked::after {
        content: "";
        position: absolute;
        top: 1px;
        left: 3px;
        width: 3px;
        height: 6px;
        border: solid #000;
        border-width: 0 1.5px 1.5px 0;
        transform: rotate(45deg);
    }

    .note {
        display: block;
        margin-top: 2px;
        font-size: 13px;
        font-style: normal;
    }

    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
        font-size: 9px;
    }

    .text-left { text-align: left; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
</style>

{{-- KONTEN STEP 6 --}}
<div>
    @php
        $budidaya = $draftData['budidaya'] ?? [];
        $panen = $draftData['panen'] ?? [];
    @endphp

    {{-- =================== BUDIDAYA =================== --}}
    <strong><span class="symbol-dot">•</span>Budidaya</strong><br>
    <table class="step6-table">
        <tr>
            <td rowspan="2" style="width:30%;">
                <strong>Penggunaan air tanah:</strong><br>
                <span class="checkbox {{ ($budidaya['air_tanah'] ?? '') == 'air_sumur' ? 'checked' : '' }}"></span> air sumur<br>
                <span class="checkbox {{ ($budidaya['air_tanah'] ?? '') == 'air_sungai' ? 'checked' : '' }}"></span> air sungai
            </td>
            <td style="width:35%;">
                <strong>Pompa</strong><br>
                <span class="checkbox {{ ($budidaya['pompa'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak pakai<br>
                <span class="checkbox {{ ($budidaya['pompa'] ?? '') == 'pakai' ? 'checked' : '' }}"></span> pakai
                @if(!empty($budidaya['catatan_pompa']))
                    <span class="note">Catatan: {{ $budidaya['catatan_pompa'] }}</span>
                @endif
            </td>
            <td style="width:35%;">
                <strong>Kincir</strong><br>
                <span class="checkbox {{ ($budidaya['kincir'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak pakai<br>
                <span class="checkbox {{ ($budidaya['kincir'] ?? '') == 'pakai' ? 'checked' : '' }}"></span> pakai
                @if(!empty($budidaya['catatan_kincir']))
                    <span class="note">Catatan: {{ $budidaya['catatan_kincir'] }}</span>
                @endif
            </td>
        </tr>

        <tr>
            <td>
                <strong>Penggunaan pengaman:</strong><br>
                <span class="checkbox {{ ($budidaya['pengaman'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak pakai<br>
                <span class="checkbox {{ ($budidaya['pengaman'] ?? '') == 'pakai' ? 'checked' : '' }}"></span> pakai
                @if(!empty($budidaya['catatan_pengaman']))
                    <span class="note">Catatan: {{ $budidaya['catatan_pengaman'] }}</span>
                @endif
            </td>
            <td>
                <strong>Pakan</strong><br>
                <span class="checkbox {{ ($budidaya['pakan'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak pakai<br>
                <span class="checkbox {{ ($budidaya['pakan'] ?? '') == 'pakai' ? 'checked' : '' }}"></span> pakai
                @if(!empty($budidaya['catatan_pakan']))
                    <span class="note">Catatan: {{ $budidaya['catatan_pakan'] }}</span>
                @endif
            </td>
        </tr>

        <tr>
            <td>
                <strong>Pencatatan penyakit:</strong><br>
                <span class="checkbox {{ ($budidaya['penyakit'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak ada<br>
                <span class="checkbox {{ ($budidaya['penyakit'] ?? '') == 'ada' ? 'checked' : '' }}"></span> ada pencatatan
                @if(!empty($budidaya['catatan_penyakit']))
                    <span class="note">Catatan: {{ $budidaya['catatan_penyakit'] }}</span>
                @endif
            </td>
            <td>
                <strong>Pencatatan kematian:</strong><br>
                <span class="checkbox {{ ($budidaya['kematian'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak ada<br>
                <span class="checkbox {{ ($budidaya['kematian'] ?? '') == 'ada' ? 'checked' : '' }}"></span> ada pencatatan
                @if(!empty($budidaya['catatan_kematian']))
                    <span class="note">Catatan: {{ $budidaya['catatan_kematian'] }}</span>
                @endif
            </td>
            <td>
                <strong>Pencatatan lumpur:</strong><br>
                <span class="checkbox {{ ($budidaya['lumpur'] ?? '') == 'tidak' ? 'checked' : '' }}"></span> tidak ada<br>
                <span class="checkbox {{ ($budidaya['lumpur'] ?? '') == 'ada' ? 'checked' : '' }}"></span> ada pencatatan
                @if(!empty($budidaya['catatan_lumpur']))
                    <span class="note">Catatan: {{ $budidaya['catatan_lumpur'] }}</span>
                @endif
            </td>
        </tr>
    </table>

    {{-- =================== PANEN =================== --}}
    <strong><span class="symbol-dot">•</span>Panen</strong><br>

    <span style="margin-left: 10px; font-weight: bold;">
        <span style="font-family:'DejaVu Sans';">➤</span> Windu
    </span>
    <span style="font-size: 13px;">(yang sudah dipanen dan rencana)</span>

    <table class="step6-table">
        <thead>
            <tr>
                <th>Tanggal</th><th>Umur (Hari)</th><th>Total (kg)</th>
                <th>Kedokan</th><th>Pembeli</th><th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($panen['panen_windu'] ?? [] as $item)
                @if(!empty($item['tanggal']))
                <tr>
                    <td>{{ $item['tanggal'] ?? '' }}</td>
                    <td class="text-center">{{ $item['umur'] ?? '' }}</td>
                    <td class="text-center">{{ $item['total_panen'] ?? '' }}</td>
                    <td class="text-center">{{ $item['kedokan'] ?? '' }}</td>
                    <td>{{ $item['pembeli'] ?? '' }}</td>
                    <td>{{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}</td>
                </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <span style="margin-left: 10px; font-weight: bold;">
        <span style="font-family:'DejaVu Sans';">➤</span> Bandeng
    </span>
    <span style="font-size: 13px;">(yang sudah dipanen dan rencana)</span>

    <table class="step6-table">
        <thead>
            <tr>
                <th>Tanggal</th><th>Umur (Bulan)</th><th>Total (kg)</th>
                <th>Kedokan</th><th>Pembeli</th><th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($panen['panen_bandeng'] ?? [] as $item)
                @if(!empty($item['tanggal']))
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                    <td class="text-center">{{ $item['umur'] ?? '' }}</td>
                    <td class="text-center">{{ $item['total_panen'] ?? '' }}</td>
                    <td class="text-center">{{ $item['kedokan'] ?? '' }}</td>
                    <td>{{ $item['pembeli'] ?? '' }}</td>
                    <td>{{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}</td>
                </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <span style="margin-left: 10px; font-weight: bold;">
        <span style="font-family:'DejaVu Sans';">➤</span> Lain-lain
    </span>
    <span style="font-size: 13px;">(werus, udang putih, resekan, dll)</span>

    <table class="step6-table">
        <thead>
            <tr><th>Tanggal</th><th>Jenis</th><th>Total (kg)</th><th>Pembeli</th><th>Keterangan</th></tr>
        </thead>
        <tbody>
            @forelse($panen['panen_lain'] ?? [] as $item)
                @if(!empty($item['tanggal']))
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                    <td>{{ $item['jenis'] ?? '' }}</td>
                    <td class="text-center">{{ $item['total_panen'] ?? '' }}</td>
                    <td>{{ $item['pembeli'] ?? '' }}</td>
                    <td class="text-center">{{ ucfirst($item['keterangan'] ?? '-') }}</td>
                </tr>
                @endif
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <table class="step6-table">
            <tr>
                <td style="width: 33.3%;">INS.I.F.04.00</td>
                <td class="text-center" style="width: 33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width: 33.3%;">Halaman 3 dari 5</td>
            </tr>
        </table>
    </div>
</div>
