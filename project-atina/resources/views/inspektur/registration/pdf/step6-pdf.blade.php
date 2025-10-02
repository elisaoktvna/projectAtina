<style>
    /* CSS KHUSUS UNTUK STEP 6 SESUAI CONTOH ANDA */
    @page { margin: 15mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; margin: 10px; }
    .step6-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
    .step6-table th, .step6-table td { border: 1px solid #000; padding: 3px; vertical-align: top; }
    .step6-table th { text-align: center; background: #f2f2f2; font-size: 9px; }
    h3 { margin: 4px 0; font-size: 11px; }
    .note { display: block; margin-top: 2px; font-size: 9px; font-style: italic; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; font-size: 9px; }
    .text-left { text-align: left; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
</style>

{{-- KONTEN STEP 6 --}}
<div>
    @php
        // Definisikan variabel untuk akses yang lebih mudah
        $budidaya = $draftData['budidaya'] ?? [];
        $panen = $draftData['panen'] ?? [];
    @endphp

    {{-- =================== BUDIDAYA =================== --}}
    <h3>● Budidaya</h3>
    <table class="step6-table">
        <tr>
            <td rowspan="2" style="width:30%;">
                <strong>Penggunaan air tanah:</strong><br>
                {{ ($budidaya['air_tanah'] ?? '') == 'air_sumur' ? '☑' : '☐' }} air sumur<br>
                {{ ($budidaya['air_tanah'] ?? '') == 'air_sungai' ? '☑' : '☐' }} air sungai
            </td>
            <td style="width:35%;">
                <strong>Pompa</strong><br>
                {{ ($budidaya['pompa'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak pakai<br>
                {{ ($budidaya['pompa'] ?? '') == 'pakai' ? '☑' : '☐' }} pakai
                @if(!empty($budidaya['catatan_pompa']))
                    <span class="note">Catatan: {{ $budidaya['catatan_pompa'] }}</span>
                @endif
            </td>
            <td style="width:35%;">
                <strong>Kincir</strong><br>
                {{ ($budidaya['kincir'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak pakai<br>
                {{ ($budidaya['kincir'] ?? '') == 'pakai' ? '☑' : '☐' }} pakai
                @if(!empty($budidaya['catatan_kincir']))
                    <span class="note">Catatan: {{ $budidaya['catatan_kincir'] }}</span>
                @endif
            </td>
        </tr>
        <tr>
            <td>
                <strong>Penggunaan pengaman:</strong><br>
                {{ ($budidaya['pengaman'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak pakai<br>
                {{ ($budidaya['pengaman'] ?? '') == 'pakai' ? '☑' : '☐' }} pakai
                @if(!empty($budidaya['catatan_pengaman']))
                    <span class="note">Catatan: {{ $budidaya['catatan_pengaman'] }}</span>
                @endif
            </td>
            <td>
                <strong>Pakan</strong><br>
                {{ ($budidaya['pakan'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak pakai<br>
                {{ ($budidaya['pakan'] ?? '') == 'pakai' ? '☑' : '☐' }} pakai
                @if(!empty($budidaya['catatan_pakan']))
                    <span class="note">Catatan: {{ $budidaya['catatan_pakan'] }}</span>
                @endif
            </td>
        </tr>
        <tr>
            <td>
                <strong>Pencatatan penyakit:</strong><br>
                {{ ($budidaya['penyakit'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak ada<br>
                {{ ($budidaya['penyakit'] ?? '') == 'ada' ? '☑' : '☐' }} ada pencatatan
                @if(!empty($budidaya['catatan_penyakit']))
                    <span class="note">Catatan: {{ $budidaya['catatan_penyakit'] }}</span>
                @endif
            </td>
            <td>
                <strong>Pencatatan kematian:</strong><br>
                {{ ($budidaya['kematian'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak ada<br>
                {{ ($budidaya['kematian'] ?? '') == 'ada' ? '☑' : '☐' }} ada pencatatan
                @if(!empty($budidaya['catatan_kematian']))
                    <span class="note">Catatan: {{ $budidaya['catatan_kematian'] }}</span>
                @endif
            </td>
            <td>
                <strong>Pencatatan lumpur:</strong><br>
                {{ ($budidaya['lumpur'] ?? '') == 'tidak' ? '☑' : '☐' }} tidak ada<br>
                {{ ($budidaya['lumpur'] ?? '') == 'ada' ? '☑' : '☐' }} ada pencatatan
                @if(!empty($budidaya['catatan_lumpur']))
                    <span class="note">Catatan: {{ $budidaya['catatan_lumpur'] }}</span>
                @endif
            </td>
        </tr>
    </table>

    {{-- =================== PANEN =================== --}}
    <h3>● Panen</h3>

    <span style="margin-left: 10px; font-weight: bold;">➤ Windu</span> <span style="font-size: 9px;">(yang sudah dipanen dan rencana)</span>
    <table class="step6-table">
        <thead>
            <tr><th>Tanggal</th><th>Umur (Hari)</th><th>Total (kg)</th><th>Kedokan</th><th>Pembeli</th><th>Keterangan</th></tr>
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

    <span style="margin-left: 10px; font-weight: bold;">➤ Bandeng</span> <span style="font-size: 9px;">(yang sudah dipanen dan rencana)</span>
    <table class="step6-table">
        <thead>
            <tr><th>Tanggal</th><th>Umur (Bulan)</th><th>Total (kg)</th><th>Kedokan</th><th>Pembeli</th><th>Keterangan</th></tr>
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

    <span style="margin-left: 10px; font-weight: bold;">➤ Lain-lain</span> <span style="font-size: 9px;">(werus, udang putih, resekan, dll)</span>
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
