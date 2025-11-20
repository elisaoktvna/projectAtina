{{-- desain --}}
<style>
    @page {
        margin: 15mm;
        size: A4;
    }

    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 13px;
        margin: 0;
        line-height: 1.3;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    .bordered th,
    .bordered td {
        border: 1px solid #000;
        padding: 4px;
    }

    .no-border td,
    .no-border th {
        border: none !important;
    }

    /* ✅ Hanya satu versi, hindari halaman kosong ganda */
    .page-break {
        page-break-before: always;
    }

    .center {
        text-align: center;
    }

    .right {
        text-align: right;
    }

    .v-top {
        vertical-align: top;
    }

    .dashed {
        border-bottom: 1px dashed #000;
    }

    .footer {
        font-size: 14px;
        position: fixed;
        bottom: -10mm;
        left: 0;
        right: 0;
    }
</style>

{{-- KONTEN STEP 1 --}}
<div>
    <table class="bordered" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle; border: 1px solid #000;">
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 100px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle; border: 1px solid #000;">
                <div style="font-size: 16px; font-weight: bold;">FORMULIR PENDAFTARAN TAMBAK</div>
            </td>
        </tr>
    </table>
    <div style="font-size: 12px; margin-top: 5px;">Diisi oleh proyek</div>

    <!-- Tabel Nomor Pendaftaran dan Kode Tambak (sejajar dengan Luas & Kecamatan) -->
    <table class="bordered" style="width: 100%; border: 1px solid #000; border-collapse: collapse; margin-top: 2px;">
        <tr>
            <td style="width: 30%; border: none; padding: 3px 5px;">
                Nomor Pendaftaran
            </td>
            <td style="width: 25%; border: none; padding: 3px 5px;">
                : {{ $registration->reg ?? '-' }}
            </td>
            <td style="width: 15%; border: none; padding: 3px 5px;">
                Kode Tambak
            </td>
            <td style="width: 30%; border: none; padding: 3px 5px;">
                : {{ $pond->code ?? '-' }}
            </td>
        </tr>
    </table>

    <div style="font-size: 12px; margin-top: 5px;">Diisi oleh petani</div>

    <!-- Tabel Utama Data Petani + Pemakaian + Tanda Tangan dibungkus satu border -->
    <table
        style="width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 13px; line-height: 1.4; margin-top: 4px;">
        <tr>
            <td style="padding: 8px; border: none;">

                <!-- Tabel Data Petani -->
                <table style="width: 100%; border: none; border-collapse: collapse;">
                    <tr>
                        <td style="width: 30%; border: none;">Nama Tambak</td>
                        <td style="border: none;">: {{ $pond->name_of_farm ?? '-' }}</td>
                        <td style="width: 15%; border: none;">Luas</td>
                        <td style="border: none;">: {{ $draftData['luas'] ?? '-' }} &nbsp;&nbsp;&nbsp;Ha</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Kabupaten</td>
                        <td style="border: none;">: {{ $pond->regency->regency_name ?? '-' }}</td>
                        <td style="border: none;">Kecamatan</td>
                        <td style="border: none;">: {{ $draftData['nama_kecamatan'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Desa</td>
                        <td colspan="3" style="border: none;">: {{ $pond->village->village_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Status Kepemilikan</td>
                        <td colspan="3" style="border: none;">: {{ $draftData['status_kepemilikan'] ?? '-' }}
                            @if(($draftData['status_kepemilikan'] ?? '') === 'Sewa')
                                (dari : &nbsp;&nbsp;
                                {{ !empty($draftData['tanggal_sewa_mulai']) ? \Carbon\Carbon::parse($draftData['tanggal_sewa_mulai'])->format('d-m-Y') : '...' }}
                                &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;
                                s/d &nbsp;&nbsp;
                                {{ !empty($draftData['tanggal_sewa_selesai']) ? \Carbon\Carbon::parse($draftData['tanggal_sewa_selesai'])->format('d-m-Y') : '...' }})
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="border: none;">Status Tanah</td>
                        <td colspan="3" style="border: none;">:
                            {{ ($draftData['status_tanah'] ?? '') === 'Lainnya' ? ($draftData['status_tanah_lainnya'] ?? '') : ($draftData['status_tanah'] ?? '-') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border: none;">Sejarah Lahan (3 tahun terakhir)</td>
                        <td colspan="3" style="border: none;">: {{ $draftData['sejarah_lahan'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Nama Pemilik / Penyewa / Pengelola</td>
                        <td colspan="3" style="border: none;">: {{ $farmer->name_of_farmer ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Alamat</td>
                        <td colspan="3" style="height: 25px; border: none;">: {{ $farmer->farm_location ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 30%; border: none;">Telepon</td>
                        <td style="border: none;">: {{ $farmer->telephone_number ?? '-' }}</td>
                        <td style="width: 15%; border: none;">Hp</td>
                        <td style="border: none;">: {{ $draftData['Hp'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Nama Anemer (bila ada)</td>
                        <td colspan="3" style="border: none;">: {{ $farmer->assistant_of_farmer ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Nama Pendega</td>
                        <td colspan="3" style="border: none;">: {{ $farmer->name_of_caretaker ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Rencana Panen Terdekat(bulan / tahun)</td>
                        <td style="border: none;">: {{ $draftData['rencana_panen'] ?? '-' }}</td>
                        <td style="border: none;">Umur Udang</td>
                        <td style="border: none;">: {{ $draftData['umur_udang'] ?? '-' }} &nbsp;&nbsp;&nbsp;hari</td>
                    </tr>
                    <tr>
                        <td style="border: none;">Rencana Jual</td>
                        <td colspan="3" style="border: none;">:
                            @php
                                $rencanaJual = $draftData['rencana_jual'] ?? '';
                                $rencanaJualLainnya = $draftData['rencana_jual_lainnya'] ?? '-';

                                switch ($rencanaJual) {
                                    case 'Lelang':
                                        $rencanaJualText = 'Lelang';
                                        break;
                                    case 'Atina':
                                        $rencanaJualText = 'PT. ALTER TRADE INDONESIA (ATINA)';
                                        break;
                                    case 'dll':
                                        $rencanaJualText = $rencanaJualLainnya ?: '-';
                                        break;
                                    default:
                                        $rencanaJualText = '-';
                                        break;
                                }
                            @endphp

                            {{ $rencanaJualText }}
                        </td>
                    </tr>

                </table>

                <!-- Tabel Pemakaian -->
                <div style="margin-top: 6px;"></div>
                <!-- Judul di luar tabel -->
                <p style="font-size: 13px; margin-bottom: 4px;">
                    Pemakaian jenis dan berat pupuk, pestisida, kapur dalam 3 tahun terakhir
                </p>
                <!-- Tabel data -->
                <table style="width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 13px;">
                    <tr style="background-color: #f2f2f2; text-align: center; font-weight: bold;">
                        <td style="width: 40%; border: 1px solid #000; padding: 4px;">Jenis</td>
                        <td style="width: 25%; border: 1px solid #000; padding: 4px;">Jumlah</td>
                        <td style="width: 35%; border: 1px solid #000; padding: 4px;">Bulan/Tahun</td>
                    </tr>

                    @php
                        $pemakaian = [];
                        if (isset($draftData['jenis[]'])) {
                            foreach ($draftData['jenis[]'] as $index => $jenis) {
                                if (!empty($jenis) || !empty($draftData['jumlah[]'][$index]) || !empty($draftData['bulan_tahun[]'][$index])) {
                                    $pemakaian[] = [
                                        'jenis' => $jenis,
                                        'jumlah' => $draftData['jumlah[]'][$index] ?? '',
                                        'bulan_tahun' => $draftData['bulan_tahun[]'][$index] ?? '',
                                    ];
                                }
                            }
                        }
                    @endphp

                    @if (count($pemakaian) > 0)
                        @foreach ($pemakaian as $item)
                            <tr>
                                <td style="height: 22px; border: 1px solid #000; padding: 4px;">{{ $item['jenis'] }}</td>
                                <td style="text-align: center; border: 1px solid #000; padding: 4px;">{{ $item['jumlah'] }}</td>
                                <td style="text-align: center; border: 1px solid #000; padding: 4px;">{{ $item['bulan_tahun'] }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3"
                                style="text-align: center; border: 1px solid #000; padding: 6px; font-style: italic;">
                                Tidak ada data
                            </td>
                        </tr>
                    @endif
                </table>

                <!-- Tanda Tangan & Footer -->
                <div style="margin-top: 10px;">
                    <p style="font-size: 13px; text-align: justify; border: none;">
                        Saya yang bertanda tangan di bawah ini menyatakan bahwa informasi yang saya berikan sesuai
                        dengan kenyataan,
                        <b>mengerti</b> dan <b>sanggup</b> untuk <b>memenuhi persyaratan sebagai petani udang
                            Ecoshrimp.</b>
                        Saya bersedia untuk diinspeksi dan menerima hak koordinasi Proyek Ecoshrimp untuk menentukan dan
                        menilai
                        kelayakan lahan sebagai tambak Ecoshrimp.
                    </p>

                    <table style="width: 100%; border: none; border-collapse: collapse;">
                        <tr>
                            <!-- Kolom kiri -->
                            <td style="width: 70%; vertical-align: bottom; border: none;">
                                Tanggal :
                                {{ !empty($draftData['tanggal']) ? \Carbon\Carbon::parse($draftData['tanggal'])->format('d F Y') : '' }}
                                <br>
                                <p style="margin-top: 4px; font-size: 12px;">* melampirkan foto kopi identitas</p>
                            </td>

                            <!-- Kolom kanan -->
                            <td style="width: 30%; text-align: center; border: none;">
                                Tanda Tangan
                                <div style="height: 60px; margin: 5px 0;">
                                    @if(!empty($draftData['ttd']))
                                        <img src="{{ $draftData['ttd'] }}" alt="TTD" style="height: 60px; width: auto;">
                                    @endif
                                </div>
                                ( {{ $farmer->name_of_farmer ?? '....................' }} )
                            </td>
                        </tr>
                    </table>

                </div>
            </td>
        </tr>
    </table>


    {{-- Footer Halaman --}}
    <div class="footer">
        <table class="bordered" width="100%">
            <tr>
                <td style="font-size:11px;">INS.I.F.01.00</td>
                <td class="center" style="font-size:11px;">1 Juli 2019</td>
                <td class="right" style="font-size:11px;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>

    {{-- ✅ Setelah semua tabel utama --}}
   <div class="page-break"></div>

    <style>
        /* ... CSS Anda sudah OK, tidak perlu diubah ... */
        .lampiran-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .lampiran-item {
            width: 100%;
            margin-bottom: 25px;
            page-break-inside: avoid;
            text-align: left;
        }

        .lampiran-caption {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
            text-align: left;
        }

        .lampiran-img {
            width: 100%;
            max-height: 90mm;
            object-fit: contain;
            border: 1px solid #000;
            padding: 4px;
        }
    </style>

    @php
        // Ambil semua lampiran foto identitas
        $attachments = [];
        if (!empty($draftData['form_attachments'])) {
            // Kita harus mengiterasi ini terlebih dahulu untuk membersihkan data
            foreach ($draftData['form_attachments'] as $att) {
                if (!empty($att['base64'])) {
                    $attachments[] = $att;
                }
            }
        }
    @endphp

    @if(count($attachments) > 0)
        <div class="lampiran-title">Lampiran Foto Identitas</div>

        @php 
            // Maksimal 4 foto per halaman
            $chunks = array_chunk($attachments, 4);
            $totalChunks = count($chunks);

            // Nomor otomatis
            $nomor = 1;
        @endphp

        @foreach($chunks as $chunkIndex => $chunk)
            <div style="{{ $chunkIndex + 1 < $totalChunks ? 'page-break-after: always;' : '' }}">

                @foreach($chunk as $attachment)

                    @php 
                        $id = $attachment['id'] ?? '';
                        $title = '';

                        // 👇 LOGIKA PERBAIKAN PENAMAAN DINAMIS 👇
                        if ($id === 'foto_ktp') {
                            $title = 'Foto KTP';
                        } elseif ($id === 'foto_petani') {
                            $title = 'Foto Petani';
                        } elseif ($id === 'foto_npwp') {
                            $title = 'Foto NPWP';
                        } elseif (str_starts_with($id, 'lampiran_tambahan_')) {
                            $number = str_replace('lampiran_tambahan_', '', $id);
                            $title = "Foto Tambahan " . $number;
                        } else {
                            // Fallback jika ID tidak dikenal
                            $title = Str::headline(str_replace('_', ' ', $id)); 
                        }
                        // 👆 AKHIR LOGIKA PERBAIKAN PENAMAAN DINAMIS 👆
                    @endphp

                    <div class="lampiran-item">

                        {{-- JUDUL KIRI + NOMOR --}}
                        <div class="lampiran-caption">
                            {{ $nomor }}. {{ $title }}
                        </div>

                        {{-- FOTO --}}
                        <img src="{{ $attachment['base64'] }}" 
                            class="lampiran-img"
                            alt="{{ $title }}">

                    </div>

                    @php $nomor++; @endphp

                @endforeach

            </div>
        @endforeach
    @endif

