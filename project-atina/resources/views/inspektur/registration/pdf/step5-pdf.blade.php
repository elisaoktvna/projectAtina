<style>
    /* CSS KHUSUS UNTUK STEP 5 SESUAI CONTOH */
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

{{-- KONTEN STEP 5 --}}
<div>
    @php
        $tables = $draftData['tables'] ?? [];
    @endphp

    {{-- =================== TEBAR BENIH =================== --}}
    <div class="section-title">• Tebar Benih</div>

    {{-- Windu --}}
    <div class="sub-title" style="margin-left: 20px;">
        <span style="font-family: 'DejaVu Sans';">➤</span>
        <span style="font-family: 'Times New Roman'; font-weight: bold;"> Windu </span>
        <span style="font-weight: normal;">(yang sudah ditebar dan rencana)</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe & Umur (hari)</th>
                <th>Jumlah tebar</th>
                <th>Tebar di Kedokan No.</th>
                <th>Beli dari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tables['tebar_windu'] ?? [] as $item)
                @if(!empty($item['tanggal']))
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                        <td>
                            @if(!empty($item['tipe_benur'])) Benur (PL): {{ $item['umur_benur'] ?? '-' }} @endif
                            @if(!empty($item['tipe_gl']))<br>Gelondongan (GL): {{ $item['umur_gl'] ?? '-' }}@endif
                        </td>
                        <td class="text-center">{{ $item['jumlah_tebar'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                        <td>{{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Bandeng --}}
    <div class="sub-title" style="margin-left: 20px;">
        <span style="font-family: 'DejaVu Sans';">➤</span>
        <span style="font-family: 'Times New Roman'; font-weight: bold;"> Bandeng </span>
        <span style="font-weight: normal;">(yang sudah ditebar dan rencana)</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Jumlah tebar</th>
                <th>Tebar di Kedokan No.</th>
                <th>Beli dari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tables['tebar_bandeng'] ?? [] as $item)
                @if(!empty($item['tanggal']))
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                        <td>{{ ucfirst($item['tipe'] ?? '-') }}</td>
                        <td class="text-center">{{ $item['jumlah_tebar'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                        <td>{{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- =================== PENGERINGAN =================== --}}
    <div class="section-title">
        <span style="font-weight: bold;">• Pengeringan </span>
        <span style="font-weight: normal;">(yang sudah dilakukan dan rencana)</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal mulai</th>
                <th>Tanggal selesai</th>
                <th>Lama (hari)</th>
                <th>Kedokan No.</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tables['pengeringan'] ?? [] as $item)
                @if(!empty($item['tanggal_mulai']))
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal_mulai'])->format('d-m-Y') }}</td>
                        <td>{{ !empty($item['tanggal_selesai']) ? \Carbon\Carbon::parse($item['tanggal_selesai'])->format('d-m-Y') : '-' }}</td>
                        <td class="text-center">{{ $item['lama'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td>{{ ucfirst($item['keterangan'] ?? '-') }}</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- =================== PEMAKAIAN BAHAN PENUNJANG =================== --}}
    <div class="section-title">• Pemakaian bahan penunjang (antibiotik, pupuk, kapur, saponen, dll)</div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis / Nama produk</th>
                <th>Kedokan No.</th>
                <th>Kuantitas (kg)</th>
                <th>Beli dari</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tables['pemakaian_penunjang'] ?? [] as $item)
                @if(!empty($item['tanggal']))
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                        <td>{{ $item['nama_produk'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kedokan'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['kuantitas'] ?? '-' }}</td>
                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                        <td>{{ $item['keterangan'] ?? '-' }}</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            @endforelse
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
