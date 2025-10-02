<style>
    /* CSS KHUSUS UNTUK STEP 4 SESUAI CONTOH ANDA */
    @page { margin: 15mm; }
    body { font-family: "Times New Roman", Times, serif; font-size: 11px; margin: 0; line-height: 1.3; }
    .step4-table { border-collapse: collapse; width: 100%; }
    .step4-table th, .step4-table td { border: 1px solid #000; padding: 4px; vertical-align: top; }
    .no-border td, .no-border th { border: none !important; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; font-size: 9px; }
</style>

{{-- KONTEN STEP 4 --}}
<div>
    <table class="step4-table">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: middle;">
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                <div style="font-size: 14px; font-weight: bold;">DAFTAR PERTANYAAN AWAL UNTUK<br>TAMBAK BUDIDAYA UDANG WINDU ECOSHRIMP</div>
                <div style="font-size: 12px; font-style: italic;">– untuk pendega –</div>
            </td>
        </tr>
    </table>

    <p style="font-weight: bold; margin-top:10px; margin-bottom: 5px;">1. Detail dari inspeksi</p>
    <table class="step4-table">
        <tr>
            <td style="width: 33.3%;">
                Nama inspektur & tanda tangan:
                <div style="text-align: center; margin-top: 10px; height: 70px;">
                    @if(!empty($draftData['ttd_inspektur_step4']))
                        <img src="{{ $draftData['ttd_inspektur_step4'] }}" alt="TTD Inspektur" style="max-height: 70px; width: auto;">
                    @endif
                </div>
                <div style="text-align: center;">{{ $draftData['inspektur_step4'] ?? '-' }}</div>
            </td>
            <td style="width: 33.3%;">
                Tanggal : {{ !empty($draftData['tanggal_step4']) ? \Carbon\Carbon::parse($draftData['tanggal_step4'])->format('d F Y') : '-' }}<br><br>
                Jam kunjungan : {{ $draftData['jam_mulai_step4'] ?? '-' }} s/d {{ $draftData['jam_selesai_step4'] ?? '-' }}
            </td>
            <td style="width: 33.3%;">
                Nama & tanda tangan pendega yang hadir:
                <div style="text-align: center; margin-top: 10px; height: 70px;">
                    @if(!empty($draftData['ttd_pendega_step4']))
                        <img src="{{ $draftData['ttd_pendega_step4'] }}" alt="TTD Pendega" style="max-height: 70px; width: auto;">
                    @endif
                </div>
                <div style="text-align: center;">{{ $draftData['nama_pendega_hadir'] ?? '-' }}</div>
            </td>
        </tr>
    </table>

    {{-- 2. OPERASIONAL --}}
    <p style="font-weight: bold; margin-top:10px; margin-bottom: 5px;">2. Operasional</p>
    <table class="step4-table">
        <tr>
            <td>Nama tambak: {{ $pond->name_of_farm ?? '-' }}</td>
            <td>Kecamatan: {{ $draftData['nama_kecamatan'] ?? '-' }}</td>
            <td>Desa: {{ $pond->village ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3">
                Nama, sejak kapan, dan kemampuan baca tulis dari:<br>
                - <b>{{ ucfirst($draftData['status_pekerja_step4'] ?? 'Pekerja') }}:</b> {{ $draftData['nama_pendega'] ?? ($draftData['nama_kwintalan'] ?? '-') }},
                sejak {{ $draftData['sejak_pendega'] ?? ($draftData['sejak_kwintalan'] ?? '-') }},
                Kemampuan Baca Tulis: {{ ucfirst($draftData['kemampuan_pendega'] ?? ($draftData['kemampuan_kwintalan'] ?? '?')) }}
            </td>
        </tr>
    </table>

    {{-- Tabel Bagi Hasil --}}
    <table class="step4-table" style="margin-top: -1px;">
        <tr><td colspan="6">Bagi hasil antara pemilik/penyewa, mandor, pendega, kwintalan dari: <b>Pendapatan {{ ucfirst($draftData['pendapatan'] ?? '?') }}</b></td></tr>
        <tr class="text-center" style="background-color: #f2f2f2;">
            <td></td><td>Windu</td><td>Bandeng</td><td>Werus</td><td>Lain-lain</td><td>Keterangan</td>
        </tr>
        @foreach(['pengelola', 'mandor', 'pendega', 'kwintalan'] as $role)
            @if(!empty($draftData[$role.'_windu'])) {{-- Cek jika ada data untuk peran ini --}}
            <tr class="text-center">
                <td>{{ ucfirst($role) }}</td>
                <td>{{ $draftData[$role.'_windu'] ?? '-' }}</td>
                <td>{{ $draftData[$role.'_bandeng'] ?? '-' }}</td>
                <td>{{ $draftData[$role.'_werus'] ?? '-' }}</td>
                <td>{{ $draftData[$role.'_lain'] ?? '-' }}</td>
                <td>{{ $draftData[$role.'_ket'] ?? '-' }}</td>
            </tr>
            @endif
        @endforeach
    </table>

    {{-- Data Lahan & Budidaya --}}
    <table class="step4-table" style="margin-top: -1px;">
        <tr>
            <td style="width: 50%;">
                <b>Data lahan:</b><br>
                - Total Luas: {{ $draftData['luas'] ?? '-' }} ha<br>
                - Luas Efektif: {{ $draftData['luas_efektif_ha'] ?? '-' }} ha<br>
                - Jumlah Kedokan: {{ $draftData['jumlah_kedokan'] ?? '-' }} kedokan, {{ $draftData['jumlah_jalon'] ?? '-' }} jalon, {{ $draftData['jumlah_gutekan'] ?? '-' }} gutekan<br>
                - Lain-lain: {{ $draftData['lahan_lain_lain'] ?? '-' }}
            </td>
            <td style="width: 50%;">
                <b>Sistem budidaya:</b> {{ ($draftData['sistem_budidaya'] ?? '') === 'sekali' ? 'Sekali tebar sekali panen' : 'Lain-lain' }}<br>
                @if(($draftData['sistem_budidaya'] ?? '') === 'lain')
                    <small><i>"{{ $draftData['sistem_budidaya_lain_ket'] ?? '' }}"</i></small>
                @endif
            </td>
        </tr>
        <tr>
            <td>
                <b>Pasca Panen (Penanganan):</b><br>
                - Disimpan sementara: {{ isset($draftData['penanganan_disimpan_sementara']) ? 'Ya' : 'Tidak' }}
                @if(isset($draftData['penanganan_disimpan_sementara'])) <small><i>"{{ $draftData['penanganan_disimpan_sementara_ket'] ?? '' }}"</i></small> @endif <br>
                - Langsung gudang: {{ isset($draftData['penanganan_langsung_gudang']) ? 'Ya' : 'Tidak' }}
                @if(isset($draftData['penanganan_langsung_gudang'])) <small><i>"{{ $draftData['penanganan_langsung_gudang_ket'] ?? '' }}"</i></small> @endif
            </td>
            <td>
                <b>Pasca Panen (Cara Panen):</b><br>
                {{ !empty($draftData['cara_panen']) ? implode(', ', array_map('ucfirst', $draftData['cara_panen'])) : '-' }}
                @if(!empty($draftData['cara_panen_lain']))
                    , {{ $draftData['cara_panen_lain'] }}
                @endif
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="step4-table" width="100%">
            <tr>
                <td style="padding: 3px; font-size: 10px;">INS.I.F.01.00</td>
                <td class="text-center" style="padding: 3px; font-size: 10px;">1 Juli 2019</td>
                <td class="text-right" style="padding: 3px; font-size: 10px;">Halaman 1 dari 1</td>
            </tr>
        </table>
    </div>
</div>
