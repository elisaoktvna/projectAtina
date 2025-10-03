{{-- desain --}}
<style>
    /* CSS LENGKAP UNTUK STEP 1 SESUAI CONTOH ANDA */
    @page { margin: 15mm; size: A4; }
    body { font-family: "Times New Roman", Times, serif; font-size: 12px; margin: 0; line-height: 1.3; }
    table { border-collapse: collapse; width: 100%; }
    .bordered th, .bordered td { border: 1px solid #000; padding: 4px; }
    .no-border td, .no-border th { border: none !important; }
    .page-break { page-break-after: always; }
    .center { text-align: center; }
    .right { text-align: right; }
    .v-top { vertical-align: top; }
    .dashed { border-bottom: 1px dashed #000; }
    .footer { font-size: 9px; position: fixed; bottom: -10mm; left: 0; right: 0; }
</style>

{{-- KONTEN STEP 1 --}}
<div>
    <table class="bordered">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                <div style="font-size: 16px; font-weight: bold;">FORMULIR PENDAFTARAN TAMBAK</div>
            </td>
        </tr>
    </table>

    <table class="bordered" style="margin-top: 5px;">
        <tr>
            <td colspan="2" style="border: none; font-size: 11px; padding: 2px;">Diisi oleh Proyek</td>
        </tr>
        <tr>
            <td style="width: 50%;">Nomor Pendaftaran : {{ $registration->reg ?? '-' }}</td>
            <td style="width: 50%;">Kode Tambak :{{ $pond->code ?? '-' }}</td>
        </tr>
    </table>

    <div style="font-size: 11px; margin-top: 5px;">Diisi oleh petani</div>

    {{-- Tabel Utama Data Petani --}}
    <table style="font-size: 12px; line-height: 1.4; margin-top: 4px; border: 1px solid #000; border-collapse: collapse; width: 100%;">
    <tr>
        <td style="width: 30%; border: 1px solid #000;">Nama Tambak</td>
        <td style="border: 1px solid #000;">: {{ $pond->name_of_farm ?? '-' }}</td>
        <td style="width: 15%; border: 1px solid #000;">Luas</td>
        <td style="border: 1px solid #000;">: {{ $draftData['luas'] ?? '-' }} Ha</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Kabupaten</td>
        <td style="border: 1px solid #000;">: {{ $pond->regency ?? '-' }}</td>
        <td style="border: 1px solid #000;">Kecamatan</td>
        <td style="border: 1px solid #000;">: {{ $draftData['nama_kecamatan'] ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Desa</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $pond->village ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Status Kepemilikan</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $draftData['status_kepemilikan'] ?? '-' }}
            @if(($draftData['status_kepemilikan'] ?? '') === 'Sewa')
                (Sewa dari {{ !empty($draftData['tanggal_sewa_mulai']) ? \Carbon\Carbon::parse($draftData['tanggal_sewa_mulai'])->format('d-m-Y') : '...' }}
                s/d {{ !empty($draftData['tanggal_sewa_selesai']) ? \Carbon\Carbon::parse($draftData['tanggal_sewa_selesai'])->format('d-m-Y') : '...' }})
            @endif
        </td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Status Tanah</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ ($draftData['status_tanah'] ?? '') === 'Lainnya' ? ($draftData['status_tanah_lainnya'] ?? '') : ($draftData['status_tanah'] ?? '-') }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Sejarah Lahan (3 thn terakhir)</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $draftData['sejarah_lahan'] ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Nama Pemilik / Pengelola</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $farmer->name_of_farmer ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Alamat</td>
        <td colspan="3" style="border: 1px solid #000; height: 25px;">: {{ $farmer->farm_location ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Telepon / HP</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $farmer->telephone_number ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Nama Anemer</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $farmer->assistant_of_farmer ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Nama Pendega</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ $farmer->name_of_caretaker ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Rencana Panen Terdekat</td>
        <td style="border: 1px solid #000;">: {{ $draftData['rencana_panen'] ?? '-' }}</td>
        <td style="border: 1px solid #000;">Umur Udang</td>
        <td style="border: 1px solid #000;">: {{ $draftData['umur_udang'] ?? '-' }} hari</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000;">Rencana Jual</td>
        <td colspan="3" style="border: 1px solid #000;">: {{ ($draftData['rencana_jual'] ?? '') === 'dll' ? ($draftData['rencana_jual_lainnya'] ?? '-') : ($draftData['rencana_jual'] ?? '-') }}</td>
    </tr>
    </table>


    {{-- Tabel Pemakaian --}}
    <table class="bordered" style="margin-top: -1px;">
        <tr><td colspan="3" style="font-size: 11px;">Pemakaian jenis dan berat pupuk, pestisida, kapur dalam 3 tahun terakhir</td></tr>
        <tr style="background-color: #f2f2f2; text-align: center;">
            <td style="width: 40%;">Jenis</td>
            <td style="width: 25%;">Jumlah (kg)</td>
            <td style="width: 35%;">Bulan/Tahun</td>
        </tr>
        @php
            $pemakaian = [];
            if (isset($draftData['jenis[]'])) {
                foreach ($draftData['jenis[]'] as $index => $jenis) {
                    if (!empty($jenis) || !empty($draftData['jumlah[]'][$index])) {
                        $pemakaian[] = [
                            'jenis' => $jenis,
                            'jumlah' => $draftData['jumlah[]'][$index] ?? '',
                            'bulan_tahun' => $draftData['bulan_tahun[]'][$index] ?? '',
                        ];
                    }
                }
            }
            $maxRows = max(count($pemakaian), 4); // Tampil minimal 4 baris
        @endphp

        @for ($i = 0; $i < $maxRows; $i++)
            @php
                $item = $pemakaian[$i] ?? ['jenis' => '', 'jumlah' => '', 'bulan_tahun' => ''];
            @endphp
            <tr>
                <td style="height: 20px;">{{ $item['jenis'] }}</td>
                <td style="text-align: center;">{{ $item['jumlah'] }}</td>
                <td style="text-align: center;">{{ $item['bulan_tahun'] }}</td>
            </tr>
        @endfor
    </table>

    {{-- Tanda Tangan & Footer --}}
    <div style="margin-top: 10px;">
        <p style="font-size: 11px; text-align: justify;">Saya yang bertanda tangan dibawah ini menyatakan bahwa informasi yang saya berikan sesuai dengan kenyataan, <b>mengerti</b> dan <b>sanggup</b> untuk memenuhi persyaratan sebagai petani udang Ecoshrimp...</p>

        <table class="no-border">
            <tr>
                <td style="width: 70%; vertical-align: bottom;">
                    Tanggal : {{ !empty($draftData['tanggal']) ? \Carbon\Carbon::parse($draftData['tanggal'])->format('d F Y') : '' }}
                </td>
                <td style="width: 30%; text-align: center;">
                    Tanda Tangan
                    <div style="height: 60px; margin: 5px 0;">
                        @if(!empty($draftData['ttd']))
                            <img src="{{ $draftData['ttd'] }}" alt="TTD" style="height: 60px; width: auto;">
                        @else
                            (....................)
                        @endif
                    </div>
                    ( {{ $farmer->name_of_farmer ?? '....................' }} )
                </td>
            </tr>
        </table>
    </div>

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

    {{-- Lampiran akan dibuat di halaman terpisah --}}
    @if(!empty($draftData['form_attachments']))
        @foreach($draftData['form_attachments'] as $attachment)
            <div class="page-break"></div>
            <h3 style="text-align: center; margin-bottom: 20px;">Lampiran: {{ Str::headline(str_replace('_', ' ', $attachment['id'])) }}</h3>
            <div style="text-align: center;">
                 <img src="{{ $attachment['base64'] }}" style="max-width: 100%; max-height: 250mm; object-fit: contain; border: 1px solid #ccc; padding: 5px;">
            </div>
        @endforeach
    @endif
</div>
