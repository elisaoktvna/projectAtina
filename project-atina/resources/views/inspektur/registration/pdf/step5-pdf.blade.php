<style>
    /* 🎨 CSS KHUSUS UNTUK STEP 5 (Versi Rapi & Konsisten) */
    @page { margin: 15mm; }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 0;
        line-height: 1.4;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 12px;
    }

    th, td {
        border: 1px solid #000;
        padding: 4px 6px;
        font-size: 13px;
        vertical-align: top;
        line-height: 1.3;
    }

    th {
        text-align: center;
        font-weight: bold;
    }

    .section-title {
        font-weight: bold;
        margin: 10px 0 5px 0;
    }

    .sub-title {
        font-weight: bold;
        margin: 5px 0;
    }

    .footer {
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
    }

    .footer td {
        border: 1px solid #000;
        padding: 3px;
        font-size: 10px;
    }

    .text-center { text-align: center; }
    .text-right { text-align: right; }
</style>

{{-- =================== KONTEN STEP 5 =================== --}}
<div>
    @php
        $tables = $draftData['tables'] ?? [];
    @endphp

    {{-- =================== TEBAR BENIH =================== --}}
    <div class="section-title">• Tebar Benih</div>

    {{-- Windu --}}
    <div class="sub-title" style="margin-left: 20px;">
        <span style="font-family: 'DejaVu Sans';">➤</span>
        <span style="font-family: 'Times New Roman'; font-weight: bold;">Windu</span>
        <span style="font-weight: normal;">(yang sudah ditebar dan rencana)</span>
    </div>

   @php
    $dataTebar = collect($tables['tebar_windu'] ?? [])
        ->filter(function ($item) {
            // hanya tampilkan data yang memiliki minimal satu isi
            return !empty($item['tanggal']) ||
                   !empty($item['tipe_benur']) ||
                   !empty($item['tipe_gl']) ||
                   !empty($item['jumlah_tebar']) ||
                   !empty($item['kedokan']) ||
                   !empty($item['beli_dari']) ||
                   !empty($item['keterangan']);
        });
    @endphp

    <table style="width: 100%; border-collapse: collapse;" border="1">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe & Umur (hari)</th>
                <th>Jumlah tebar (R)</th>
                <th>Tebar di Kedokan No.</th>
                <th>Beli dari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @if($dataTebar->isNotEmpty())
                @foreach($dataTebar as $item)
                    <tr>
                        <td>{{ !empty($item['tanggal']) ? \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') : '-' }}</td>
                        <td>
                            @php
                                $tipeText = '';
                                if (!empty($item['tipe_benur'])) {
                                    $tipeText .= 'Benur (PL): ' . ($item['umur_benur'] ?? '-');
                                }
                                if (!empty($item['tipe_gl'])) {
                                    $tipeText .= ($tipeText ? '<br>' : '') . 'Gelondongan (GL): ' . ($item['umur_gl'] ?? '-');
                                }
                            @endphp
                            {!! $tipeText ?: '-' !!}
                        </td>
                        <td class="text-center">{{ $item['jumlah_tebar'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                        <td>
                            @if(!empty($item['keterangan']))
                                {{ is_array($item['keterangan']) ? implode(', ', $item['keterangan']) : $item['keterangan'] }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- Bandeng --}}
    <div class="sub-title" style="margin-left: 20px;">
        <span style="font-family: 'DejaVu Sans';">➤</span>
        <span style="font-family: 'Times New Roman'; font-weight: bold;">Bandeng</span>
        <span style="font-weight: normal;">(yang sudah ditebar dan rencana)</span>
    </div>

    @php
    $dataTebarBandeng = collect($tables['tebar_bandeng'] ?? [])
        ->filter(function ($item) {
            // tampilkan hanya data yang punya minimal satu isi
            return !empty($item['tanggal']) ||
                   !empty($item['tipe']) ||
                   !empty($item['jumlah_tebar']) ||
                   !empty($item['kedokan']) ||
                   !empty($item['beli_dari']) ||
                   !empty($item['keterangan']);
        });
    @endphp

    <table style="width: 100%; border-collapse: collapse;" border="1">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Jumlah tebar (R)</th>
                <th>Tebar di Kedokan No.</th>
                <th>Beli dari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @if($dataTebarBandeng->isNotEmpty())
                @foreach($dataTebarBandeng as $item)
                    <tr>
                        <td>{{ !empty($item['tanggal']) ? \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') : '-' }}</td>
                        <td>{{ ucfirst($item['tipe'] ?? '-') }}</td>
                        <td class="text-center">{{ $item['jumlah_tebar'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                        <td>
                            @if(!empty($item['keterangan']))
                                {{ is_array($item['keterangan']) ? implode(', ', $item['keterangan']) : $item['keterangan'] }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- =================== PENGERINGAN =================== --}}
    <div class="section-title">
        • Pengeringan <span style="font-weight: normal;">(yang sudah dilakukan dan rencana)</span>
    </div>

   @php
    $dataPengeringan = collect($tables['pengeringan'] ?? [])
        ->filter(function ($item) {
            // tampilkan hanya data yang memiliki minimal satu isi
            return !empty($item['tanggal_mulai']) ||
                   !empty($item['tanggal_selesai']) ||
                   !empty($item['lama']) ||
                   !empty($item['kedokan']) ||
                   !empty($item['keterangan']);
        });
    @endphp

    <table style="width: 100%; border-collapse: collapse;" border="1">
        <thead>
            <tr>
                <th style="width: 20%;">Tanggal mulai</th>
                <th style="width: 20%;">Tanggal selesai</th>
                <th style="width: 15%;">Lama (hari)</th>
                <th style="width: 15%;">Kedokan No.</th>
                <th style="width: 30%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @if($dataPengeringan->isNotEmpty())
                @foreach($dataPengeringan as $item)
                    <tr>
                        <td>
                            {{ !empty($item['tanggal_mulai']) 
                                ? \Carbon\Carbon::parse($item['tanggal_mulai'])->format('d-m-Y') 
                                : '-' }}
                        </td>
                        <td>
                            {{ !empty($item['tanggal_selesai']) 
                                ? \Carbon\Carbon::parse($item['tanggal_selesai'])->format('d-m-Y') 
                                : '-' }}
                        </td>
                        <td class="text-center">{{ $item['lama'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td>{{ ucfirst($item['keterangan'] ?? '-') }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data.</td>
                </tr>
            @endif
        </tbody>
    </table>


    {{-- =================== PEMAKAIAN BAHAN PENUNJANG =================== --}}
    <div class="section-title">
        • Pemakaian bahan penunjang <span style="font-weight: normal;">(antibiotik, pupuk, kapur, saponen, dll)</span>
    </div>

    @php
    $dataPenunjang = collect($tables['pemakaian_penunjang'] ?? [])
        ->filter(function ($item) {
            return !empty($item['tanggal']) ||
                   !empty($item['nama_produk']) ||
                   !empty($item['kedokan']) ||
                   !empty($item['kuantitas']) ||
                   !empty($item['beli_dari']) ||
                   !empty($item['keterangan']);
        });
    @endphp

    <table style="width: 100%; border-collapse: collapse;" border="1">
        <thead>
        <tr>
            <th style="width: 15%;">Tanggal</th>
            <th style="width: 25%;">Jenis / Nama produk</th>
            <th style="width: 10%;">Kedokan No.</th>
            <th style="width: 15%;">Kuantitas (kg)</th>
            <th style="width: 20%;">Beli dari</th>
            <th style="width: 15%;">Keterangan</th>
        </tr>
        </thead>
        <tbody>
            @if($dataPenunjang->isNotEmpty())
                @foreach($dataPenunjang as $item)
                    <tr>
                        <td>
                            {{ !empty($item['tanggal']) 
                                ? \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') 
                                : '-' }}
                        </td>
                        <td>{{ $item['nama_produk'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kuantitas'] ?? '-' }}</td>
                        <td >{{ $item['beli_dari'] ?? '-' }}</td>
                        <td>{{ ucfirst($item['keterangan'] ?? '-') }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data.</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- =================== FOOTER =================== --}}
    <div class="footer">
        <table>
            <tr>
                <td style="width: 33.3%;">INS.I.F.04.00</td>
                <td class="text-center" style="width: 33.3%;">1 Juli 2019</td>
                <td class="text-right" style="width: 33.3%;">Halaman 2 dari 5</td>
            </tr>
        </table>
    </div>
</div>
