<style>
    /* Menggabungkan dan menyesuaikan CSS */
    @page {
        margin: 15mm;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 14px;
        /* Ukuran font disesuaikan agar pas dalam satu halaman */
        line-height: 1.3;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid black;
        padding: 4px;
        /* Padding disamakan */
        vertical-align: top;
        font-size: 13px;
    }

    .no-border,
    .no-border td,
    .no-border th {
        border: none !important;
    }

    .center,
    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .bold {
        font-weight: bold;
    }

    /* Style untuk footer */
    .footer {
        position: fixed;
        bottom: -10mm;
        /* Disesuaikan dengan margin page */
        left: 0;
        right: 0;
        width: 100%;
    }

    .footer table {
        width: 100%;
    }

    .footer td {
        padding: 3px;
        font-size: 13px;
    }
</style>

<table>
    <tr>
        <td style="width: 20%; text-align: center; vertical-align: middle;">
            {{-- Logo Anda --}}
            <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 100px; height: auto;">
        </td>
        <td style="width: 80%; text-align: center; vertical-align: middle;">
            <div style="font-size: 16px; font-weight: bold;">DAFTAR PERTANYAAN AWAL UNTUK<br>TAMBAK BUDIDAYA UDANG WINDU
                ECOSHRIMP</div>
            <div style="font-size: 14px; font-weight: bold;">– untuk pengelola –</div>
        </td>
    </tr>
</table>
<br>

{{-- Info Atas - Data disesuaikan dari kode Anda --}}
<table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
    <tr>
        <td
            style="width: 50%; border-right: none; border-bottom: 1px solid #000; border-top: none; border-left: none; vertical-align: top;">
            <b>(diisi oleh Project/ICS Manager):</b><br><br>
            Nomor pendaftaran :{{ $registration->reg ?? '-' }}
        </td>
        <td
            style="width: 50%; border-left: none; border-bottom: 1px solid #000; border-top: none; vertical-align: top;">
            Nama tambak : {{ $pond->name_of_farm ?? '-' }}<br><br>
            Kode tambak : {{ $pond->code ?? '-' }}
        </td>
    </tr>
</table>

<p class="bold" style="margin-top:13px; margin-bottom: 5px;">1. Detail dari inspeksi</p>
<table>
    <tr>
        <td style="width: 33.3%; height: 120px; text-align:left; position:relative;">
            Nama inspektur & tanda tangan:
            <div class="text-center" style="margin-top: 8px; margin-bottom: 10px; height: 60px;">
                @if(!empty($draftData['ttd_inspektur']))
                    <img src="{{ $draftData['ttd_inspektur'] }}" alt="TTD Inspektur"
                        style="max-height: 55px; width: auto; display: block; margin: 0 auto;">
                @endif
            </div>
            <div style="position: absolute; bottom: 4px; left: 0; right: 0;" class="text-center">
                ({{ $registration->inspector->nama ?? '-' }})
            </div>
        </td>

        <td style="width: 33.3%;">
            Tanggal :
            {{ !empty($draftData['tanggal']) ? \Carbon\Carbon::parse($draftData['tanggal'])->format('d F Y') : '-' }}<br><br>
            Jam kunjungan : {{ $draftData['jam_mulai'] ?? '-' }}&nbsp;&nbsp;&nbsp; s/d
            &nbsp;&nbsp;&nbsp;{{ $draftData['jam_selesai'] ?? '-' }}
        </td>

        <td style="width: 33.3%; height: 120px; text-align: left; position: relative; vertical-align: top;">
            Nama & tanda tangan pengelola yang hadir pada waktu inspeksi:
            <div class="text-center" style="margin-top: 10px; height: 70px;">
                @if (!empty($draftData['ttd_hadir']))
                    <img src="{{ $draftData['ttd_hadir'] }}" alt="TTD Hadir"
                        style="max-height: 60px; width: auto; margin-bottom: 10px;">
                @endif
            </div>
            <div class="text-center" style="margin-top: 5px;">
                ({{ $draftData['nama_petani'] ?? '-' }})<br>
                <small><i>{{ $draftData['pemilik_anemer_radio'] ? 'Sebagai ' . ucfirst($draftData['pemilik_anemer_radio']) : '' }}</i></small>
            </div>
        </td>
    </tr>
</table>

{{-- 2. OPERASIONAL --}}
<p class="bold" style="margin-top:10px; margin-bottom: 5px;">2. Operasional</p>
<table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
    <tr>
        <td style="border: none; padding: 4px;">
            Nama tambak: {{ $pond->name_of_farm ?? '-' }}
        </td>
        <td style="border: none; padding: 4px;">
            Kecamatan: {{ $draftData['nama_kecamatan'] ?? '-' }}
        </td>
        <td style="border: none; padding: 4px;">
            Desa: {{ $pond->village ?? '-' }}
        </td>
    </tr>

    <tr>
        <td colspan="3" style="font-family: 'Times New Roman', Times, serif; font-size: 13px;">
            Nama, sejak kapan, dan kemampuan baca tulis dari:<br>
            <table style="width: 100%; border-collapse: collapse; border: none; margin-top: 3px;">
                {{-- Baris Pengelola --}}
                @if(($draftData['pemilik_anemer_radio'] ?? '') === 'pengelola')
                    <tr>
                        <td style="padding: 4px; border: none; width: 40%;">
                            <span style="font-family: DejaVu Sans; font-size: 14px;">&#9745;</span>
                            Pengelola : {{ $draftData['nama_petani'] ?? '-' }}
                        </td>
                        <td style="padding: 4px; border: none; width: 25%;">
                            sejak {{ $draftData['sejak_petani'] ?? '-' }}
                        </td>
                        <td style="padding: 4px; border: none; width: 35%;">
                            <span style="margin-right: 15px;">
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    {!! (isset($draftData['kemampuan_petani']) && $draftData['kemampuan_petani'] == 'bisa') ? '&#9745;' : '&#9744;' !!}
                                </span> Bisa
                            </span>
                            <span>
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    {!! (isset($draftData['kemampuan_petani']) && $draftData['kemampuan_petani'] == 'tidak') ? '&#9745;' : '&#9744;' !!}
                                </span> Tidak
                            </span>
                        </td>
                    </tr>
                @endif

                {{-- Baris Anemer --}}
                @if(($draftData['pemilik_anemer_radio'] ?? '') === 'anemer')
                    <tr>
                        <td style="padding: 4px; border: none; width: 40%;">
                            <span style="font-family: DejaVu Sans; font-size: 14px;">&#9745;</span>
                            Anemer : {{ $draftData['nama_anemer'] ?? '-' }}
                        </td>
                        <td style="padding: 4px; border: none; width: 25%;">
                            sejak {{ $draftData['sejak_anemer'] ?? '-' }}
                        </td>
                        <td style="padding: 4px; border: none; width: 35%;">
                            <span style="margin-right: 15px;">
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    {!! (isset($draftData['kemampuan_anemer']) && $draftData['kemampuan_anemer'] == 'bisa') ? '&#9745;' : '&#9744;' !!}
                                </span> Bisa
                            </span>
                            <span>
                                <span style="font-family: DejaVu Sans; font-size: 14px;">
                                    {!! (isset($draftData['kemampuan_anemer']) && $draftData['kemampuan_anemer'] == 'tidak') ? '&#9745;' : '&#9744;' !!}
                                </span> Tidak
                            </span>
                        </td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>


    <tr>
        <td colspan="3"
            style="font-family: 'Times New Roman', Times, serif; font-size: 14px; padding: 4px; text-align: left; border: none;">
            Pengambil keputusan dalam manajemen lahan:<br>
            @php
                $keputusan_list = ['pengelola', 'anemer', 'pendega', 'kwintalan'];
                $keputusan_data = $draftData['keputusan'] ?? [];
            @endphp
            @foreach($keputusan_list as $keputusan)
                <span style="display: inline-block; margin-right: 15px;">
                    <span style="font-family: DejaVu Sans; font-size: 14px;">
                        {!! in_array($keputusan, $keputusan_data) ? '&#9745;' : '&#9744;' !!}
                    </span> {{ ucfirst($keputusan) }}
                </span>
            @endforeach
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <b>Status Lahan:</b><br>
            {{ ($draftData['status_tanah'] ?? '') === 'Lainnya'
    ? ($draftData['status_tanah_lainnya'] ?? '-')
    : ($draftData['status_tanah'] ?? '-') }}
            <br><br>
            Cara Pembuktian: {{ !empty($draftData['pembuktian']) ? implode(', ', $draftData['pembuktian']) : '-' }}
            @if(!empty($draftData['pembuktian_lain'])) ,&nbsp;{{ $draftData['pembuktian_lain'] }} @endif<br>
            Total Luas Lahan: {{ $draftData['luas'] ?? '-' }}&nbsp;&nbsp;&nbsp;&nbsp; ha <br>
            Dibuka Tahun: {{ $draftData['tahun_dibuka'] ?? '-' }}
        </td>

        <td>
            <b>Status Pengelolaan Lahan</b><br>
            {{ $draftData['status_kepemilikan'] ?? '-' }}
        </td>
    </tr>
    <tr>
        <td>
            <b>Benih</b><br>
            a) Hatchery PL: {{ $draftData['hatchery_pl'] ?? '-' }}<br>
            b) Gelondongan: {{ $draftData['gelondongan'] ?? '-' }}<br>
            c) Nener/Gelondongan bandeng: {{ $draftData['nener'] ?? '-' }}
        </td>
        <td colspan="2">
            <b>Penjualan:</b><br>
            @if(($draftData['penjualan'] ?? '') === 'lainnya')
                {{ ucfirst($draftData['penjualan_lainnya'] ?? '-') }}
            @else
                {{ ucfirst($draftData['penjualan'] ?? '-') }}
            @endif
            <br><br>
            (Jelaskan cara & metode penjualan yang dilakukan):<br>
            {{ $draftData['penjualan_keterangan'] ?? '-' }}
        </td>
    </tr>
</table>

{{-- 3. Pencatatan --}}
<p class="bold" style="margin-top:10px; margin-bottom: 5px;">3. Pencatatan</p>
<table>
    <tr>
        <td>
            a) Apakah pembelian barang seperti benih, kapur,pupuk dicatat?
            {{ ucfirst($draftData['pencatatan_pembelian'] ?? '?') }}<br><br>
            Jelaskan bagaimana:&nbsp; {{ $draftData['pencatatan_pembelian_keterangan'] ?? '-' }}
        </td>
    </tr>
    <tr>
        <td>
            b) Apakah hasil panen/penjualan dicatat?
            {{ ucfirst($draftData['pencatatan_penjualan'] ?? '?') }}<br><br>
            Jelaskan bagaimana: &nbsp;{{ $draftData['pencatatan_penjualan_keterangan'] ?? '-' }}
        </td>
    </tr>
</table>

<div class="footer">
    <table>
        <tr>
            <td style="width: 33.3%;">INS.I.F.01.00</td>
            <td style="width: 33.3%;" class="text-center">1 Juli 2019</td>
            <td style="width: 33.3%;" class="text-right">Halaman 1 dari 1</td>
        </tr>
    </table>
</div>