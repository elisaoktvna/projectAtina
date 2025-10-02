<style>
        /* Menggabungkan dan menyesuaikan CSS */
        @page { margin: 15mm; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11px; /* Ukuran font disesuaikan agar pas dalam satu halaman */
            line-height: 1.3;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        td, th {
            border: 1px solid black;
            padding: 4px; /* Padding disamakan */
            vertical-align: top;
            font-size: 11px;
        }
        .no-border, .no-border td, .no-border th {
            border: none !important;
        }
        .center, .text-center {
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
            bottom: -10mm; /* Disesuaikan dengan margin page */
            left: 0;
            right: 0;
            width: 100%;
        }
        .footer table {
            width: 100%;
        }
        .footer td {
            padding: 3px;
            font-size: 10px;
        }
    </style>

    <table>
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                {{-- Logo Anda --}}
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                <div style="font-size: 14px; font-weight: bold;">DAFTAR PERTANYAAN AWAL UNTUK<br>TAMBAK BUDIDAYA UDANG WINDU ECOSHRIMP</div>
                <div style="font-size: 12px; font-style: italic;">– untuk pengelola –</div>
            </td>
        </tr>
    </table>
    <br>

    {{-- Info Atas - Data disesuaikan dari kode Anda --}}
    <table>
        <tr>
            <td style="width: 50%;">
                (diisi oleh Project/ICS Manager):<br><br>
                Nomor pendaftaran : <b>{{ $registration->reg ?? '-' }}</b>
            </td>
            <td style="width: 50%;">
                Nama tambak : <b>{{ $pond->name_of_farm ?? '-' }}</b><br><br>
                Kode tambak : <b>{{ $pond->code ?? '-' }}</b>
            </td>
        </tr>
    </table>

    <p class="bold" style="margin-top:10px; margin-bottom: 5px;">1. Detail dari inspeksi</p>
    <table>
        <tr>
            <td style="width: 33.3%; height: 100px; text-align:left; position:relative;">
                Nama inspektur & tanda tangan:
                <div class="text-center" style="margin-top: 5px; height: 60px;">
                    @if(!empty($draftData['ttd_inspektur']))
                        <img src="{{ $draftData['ttd_inspektur'] }}" alt="TTD Inspektur" style="max-height: 60px; width: auto;">
                    @endif
                </div>
                <div style="position: absolute; bottom: 4px; left: 0; right: 0;" class="text-center">
                    ({{ $draftData['inspektur'] ?? '-' }})
                </div>
            </td>
            <td style="width: 33.3%;">
                Tanggal : {{ !empty($draftData['tanggal']) ? \Carbon\Carbon::parse($draftData['tanggal'])->format('d F Y') : '-' }}<br><br>
                Jam kunjungan : {{ $draftData['jam_mulai'] ?? '-' }} s/d {{ $draftData['jam_selesai'] ?? '-' }}
            </td>
            <td style="width: 33.3%; height: 100px; text-align:left; position:relative;">
                Nama & tanda tangan orang yang hadir:
                <div class="text-center" style="margin-top: 5px; height: 60px;">
                     @if(!empty($draftData['ttd_hadir']))
                        <img src="{{ $draftData['ttd_hadir'] }}" alt="TTD Hadir" style="max-height: 60px; width: auto;">
                    @endif
                </div>
                <div style="position: absolute; bottom: 4px; left: 0; right: 0;" class="text-center">
                   ({{ $draftData['nama_pengelola_hadir'] ?? '-' }})
                   <br>
                   <small><i>{{ $draftData['pemilik_anemer_radio'] ? 'Sebagai ' . ucfirst($draftData['pemilik_anemer_radio']) : '' }}</i></small>
                </div>
            </td>
        </tr>
    </table>

    {{-- 2. OPERASIONAL --}}
    <p class="bold" style="margin-top:10px; margin-bottom: 5px;">2. Operasional</p>
    <table>
        <tr>
            <td>Nama tambak: {{ $pond->name_of_farm ?? '-' }}</td>
            <td>Kecamatan: {{ $draftData['nama_kecamatan'] ?? '-' }}</td>
            <td>Desa: {{ $pond->village ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3">
                Nama, sejak kapan, dan kemampuan baca tulis dari:<br>
                - <b>Pengelola:</b> {{ $draftData['nama_petani'] ?? '-' }}, sejak {{ $draftData['sejak_petani'] ?? '-' }}, Kemampuan Baca Tulis:
                <span style="font-family: DejaVu Sans; font-size: 14px;">
                    {!! (isset($draftData['kemampuan_petani']) && $draftData['kemampuan_petani'] == 'bisa') ? '&#9745;' : '&#9744;' !!}
                </span> Bisa
                <span style="font-family: DejaVu Sans; font-size: 14px; margin-left: 10px;">
                    {!! (isset($draftData['kemampuan_petani']) && $draftData['kemampuan_petani'] == 'tidak') ? '&#9745;' : '&#9744;' !!}
                </span> Tidak
                <br>
                - <b>Anemer:</b> {{ $draftData['nama_anemer'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="3">
                Pengambil keputusan dalam manajemen lahan:
                @php
                    $keputusan_list = ['pengelola', 'anemer', 'pendega', 'kwintalan', 'lainnya'];
                    $keputusan_data = $draftData['keputusan'] ?? [];
                @endphp
                @foreach($keputusan_list as $keputusan)
                    <span style="margin-left: 10px;">
                        <span style="font-family: DejaVu Sans; font-size: 14px;">
                            {!! in_array($keputusan, $keputusan_data) ? '&#9745;' : '&#9744;' !!}
                        </span> {{ ucfirst($keputusan) }}
                    </span>
                @endforeach
            </td>
        </tr>
        <tr>
            <td colspan="2">
                Status Lahan: <b>{{ $draftData['status_tanah'] ?? '-' }}</b><br>
                Cara Pembuktian: <b>{{ !empty($draftData['pembuktian']) ? implode(', ', $draftData['pembuktian']) : '-' }}
                @if(!empty($draftData['pembuktian_lain'])) ({{ $draftData['pembuktian_lain'] }}) @endif</b><br>
                Total Luas Lahan: <b>{{ $draftData['luas'] ?? '-' }} ha</b>, Dibuka Tahun: <b>{{ $draftData['tahun_dibuka'] ?? '-' }}</b>
            </td>
            <td>
                Status Pengelolaan Lahan: <b>{{ $draftData['status_kepemilikan'] ?? '-' }}</b>
            </td>
        </tr>
        <tr>
            <td>
                <b>Benih:</b><br>
                a) Hatchery PL: {{ $draftData['hatchery_pl'] ?? '-' }}<br>
                b) Gelondongan: {{ $draftData['gelondongan'] ?? '-' }}<br>
                c) Nener/Gelondongan bandeng: {{ $draftData['nener'] ?? '-' }}
            </td>
            <td colspan="2">
                <b>Penjualan:</b> {{ ucfirst($draftData['penjualan'] ?? '-') }}<br>
                <small><i>"{{ $draftData['penjualan_keterangan'] ?? '-' }}"</i></small>
            </td>
        </tr>
    </table>

    {{-- 3. Pencatatan --}}
    <p class="bold" style="margin-top:10px; margin-bottom: 5px;">3. Pencatatan</p>
    <table>
        <tr>
            <td>
                a) Apakah pembelian barang (benih, kapur, pupuk) dicatat? <b>{{ ucfirst($draftData['pencatatan_pembelian'] ?? '?') }}</b><br>
                <small><i>"{{ $draftData['pencatatan_pembelian_keterangan'] ?? '-' }}"</i></small>
            </td>
        </tr>
        <tr>
            <td>
                b) Apakah hasil panen/penjualan dicatat? <b>{{ ucfirst($draftData['pencatatan_penjualan'] ?? '?') }}</b><br>
                <small><i>"{{ $draftData['pencatatan_penjualan_keterangan'] ?? '-' }}"</i></small>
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

