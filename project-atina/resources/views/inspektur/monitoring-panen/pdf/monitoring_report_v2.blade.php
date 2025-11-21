<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <title>Monitoring Panen - PT. Alter Trade Indonesia</title>
    <style>
        /* --- CSS UMUM --- */
        body {
            font-family: "Times New Roman", serif;
            font-size: 10pt;
            margin: 10px 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            table-layout: fixed;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: top;
            word-wrap: break-word;
            white-space: normal;
        }

        .no-border {
            border: none !important;
        }

        /* --- STYLING HEADER (BAGIAN YANG DIMODIFIKASI) --- */
        .header-logo-cell {
            width: 25%;
            text-align: center;
            padding: 0;
            /* border-right: none; <--- BARIS INI DIHAPUS */
        }

        .header-title-cell {
            width: 75%;
            text-align: center;
            vertical-align: middle;
            /* border-left: none; <--- BARIS INI DIHAPUS */
        }

        .header-title {
            font-size: 20pt;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }

        .sub-title {
            font-size: 11pt;
            font-style: italic;
            margin: 0;
            padding: 0;
        }

        .logo-box {
            height: 60px;
            line-height: 60px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* --- STYLING TANDA TANGAN (TTD) --- */
        .ttd-header {
            padding: 4px 5px;
            border-bottom: 1px solid #000;
            text-align: center;
            font-weight: bold;
        }

        .ttd-box {
            height: 75px;
            text-align: center;
            padding-top: 5px;
        }

        /* --- STYLING DATA PER BARIS (Flexbox untuk pelurusan tanpa garis vertikal & dengan jarak) --- */
        .bordered-flex-row {
            display: flex;
            /* Mengaktifkan Flexbox untuk pelurusan */
            justify-content: space-between;
            align-items: center;
            padding: 6px 5px;
        }

        .flex-item-33 {
            width: 33.33%;
            /* Untuk tiga kolom data per baris */
            flex-shrink: 0;
            padding-right: 80px;
            /* Menambah jarak horizontal */
        }

        .flex-item-22 {
            width: 33.33%;
            /* Untuk tiga kolom data per baris */
            flex-shrink: 0;
            padding-right: 60px;
            /* Menambah jarak horizontal */
        }

        .flex-item-50 {
            width: 50%;
            /* Untuk dua kolom data per baris */
            flex-shrink: 0;
            padding-right: 180px;
            /* Menambah jarak horizontal */
        }

        /* Item terakhir tidak perlu padding kanan agar tidak melebihi batas */
        .bordered-flex-row span:last-child {
            padding-right: 0;
        }

        /* --- STYLING SEKSI LAINNYA --- */
        .section-title {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .q-num {
            width: 3%;
            text-align: center;
            vertical-align: top;
        }

        .q-text {
            width: 97%;
            white-space: normal;
            word-wrap: break-word;
            line-height: 1.35;
        }

        /* --- PERBAIKAN KHUSUS NAMA TTD (Tambahan) --- */
        .ttd-name-fix {
            text-align: center;
            /* Memastikan teks berada di tengah */
            word-break: break-word;
            /* Memecah kata panjang */
            overflow: hidden;
            /* Menyembunyikan jika masih keluar batas */
            max-width: 100%;
            /* Memastikan tidak melebihi lebar parent */
        }
    </style>
</head>

<body>

    <table>
        <tr>
            <td class="header-logo-cell">
                <div class="logo-box">
                    {{-- PERBAIKAN 1: Menambahkan tag <img> untuk Logo --}}
                    <img src="{{ public_path('asset/img/logo-atina.png') }}" alt="Logo ATINA" style="height:55px;">
                </div>
            </td>
            <td class="header-title-cell">
                <p class="header-title">MONITORING PANEN</p>
                <p class="sub-title">Untuk Panen Anggota Tambak PT. Alter Trade Indonesia</p>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="4" style="width: 50%;">
                Tanggal : {{ $data['tanggal_kunjungan'] }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Periode panen : {{ $data['periode_panen'] }}<br> <br> <br>
                Jam kunjungan : {{ $data['jam_mulai'] }} s/d {{ $data['jam_selesai'] }}
            </td>
            <td colspan="2" style="width: 50%;">
                Kunjungan ini:<br>
                {{-- Pemanggilan $check($data['kunjungan_type'], 'diberitahukan') untuk checkbox --}}
                <input type="checkbox" @if ($data['kunjungan_type'] == 'diberitahukan') checked @endif> diberitahukan
                sebelumnya<br>
                <input type="checkbox" @if ($data['kunjungan_type'] == 'tidak_diberitahukan') checked @endif> tidak
                diberitahukan
            </td>
        </tr>
        <tr>
            <td colspan="2" style="width: 33.33%; padding: 0;">
                <div class="ttd-box" style="height: 100px; padding: 4px 5px;">
                    <div style="margin-bottom: 5px;">Nama & Tanda tangan Petugas Inspektur</div>
                    {{-- Ganti dengan pemanggilan image jika menggunakan Blade/PHP/Laravel: --}}
                    @if (isset($data['ttd_inspektur_path']))
                        <img src="{{ $image_helper($data['ttd_inspektur_path']) }}" height="65">
                    @else
                        {{-- Placeholder untuk TTD --}}
                        <div style="height: 65px; margin: 5px 0;"></div>
                    @endif
                    {{-- PERBAIKAN 2: Menambahkan class ttd-name-fix --}}
                    <div class="ttd-name-fix">
                        ({{ $data['inspektur'] }})
                    </div>
                </div>
            </td>

            <td colspan="2" style="width: 33.33%; padding: 0;">
                <div class="ttd-box" style="height: 100px; padding: 4px 5px;">
                    <div style="margin-bottom: 5px;">Nama & Tanda tangan orang yang hadir waktu
                        Inspektur dan jabatannya</div>
                    {{-- Ganti dengan pemanggilan image jika menggunakan Blade/PHP/Laravel: --}}
                    @if (isset($data['ttd_hadir_path']))
                        <img src="{{ $image_helper($data['ttd_hadir_path']) }}" height="65">
                    @else
                        {{-- Placeholder untuk TTD --}}
                        <div style="height: 65px; margin: 5px 0;"></div>
                    @endif
                    {{-- PERBAIKAN 2: Menambahkan class ttd-name-fix --}}
                    <div class="ttd-name-fix">
                        ({{ $data['nama_hadir'] }})
                    </div>
                </div>
            </td>
            <td colspan="2" style="width: 33.33%; padding: 4px 5px;">
                Inspeksi terakhir adalah:<br>
                {{-- Pemanggilan $check($data['inspeksi_terakhir'],'monitoring') untuk checkbox --}}
                <input type="checkbox" @if ($data['inspeksi_terakhir'] == 'monitoring') checked @endif> Monitoring panen<br>
                <input type="checkbox" @if ($data['inspeksi_terakhir'] == 'internal') checked @endif> Inspeksi internal<br>
                <input type="checkbox" @if ($data['inspeksi_terakhir'] == 'eksternal') checked @endif> Inspeksi eksternal
            </td>
        </tr>
    </table>

    <table style="margin-top:5px;">
        <tr>
            <td colspan="6" class="bordered-flex-row">
                <span class="flex-item-33">Nama Tambak : {{ $data['nama_tambak'] }}</span>
                <span class="flex-item-33">Reg : {{ $data['reg'] }}</span>
                <span class="flex-item-33">Kode : {{ $data['kode'] }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6" class="bordered-flex-row">
                <span class="flex-item-22">Pengelola &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:
                    {{ $data['pengelola'] }}</span>
                <span class="flex-item-22">Anemer : {{ $data['anemer'] }}</span>
                <span class="flex-item-22">Pendega : {{ $data['pendega'] }}</span>
            </td>
        </tr>
        <tr>
            <td colspan="6" class="bordered-flex-row">
                <span class="flex-item-50">Jam kunjungan : {{ $data['jam_mulai2'] }} s/d
                    {{ $data['jam_selesai2'] }}</span>
                <span class="flex-item-50">Umur udang saat panen : {{ $data['umur_udang'] }} hari</span>
            </td>
        </tr>
        <tr>
            <td colspan="6" style="padding: 6px 5px;">Kirim ke
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $data['kirim_ke'] }}</td>
        </tr>
    </table>

    <table style="margin-top:10px;">
        <tr>
            <td colspan="4" class="section-title">Metode panen</td>
        </tr>
        <tr>
            <td colspan="4">
                Prayang : {{ $data['prayang'] }} Prayang/titik &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Sebutkan kalau ada metode lain : {{ $data['metode_lain'] }}
            </td>
        </tr>
        <tr>
            <td colspan="4">Ragah/Jala : {{ $data['ragah'] }} Orang</td>
        </tr>
    </table>

    <table style="margin-top:10px;">
        <tr>
            <td colspan="6" class="section-title">Hasil panen dalam 1 periode panen</td>
        </tr>
        <tr>
            <th style="width:5%;">No</th>
            <th style="width:18%;">Tanggal</th>
            <th style="width:17%;">Jumlah panen</th>
            <th style="width:20%;">Size rata-rata</th>
            <th style="width:20%;">Di jual ke</th>
            <th style="width:20%;">Kondisi kualitas udang</th>
        </tr>
        {{-- Loop untuk data hasil panen --}}
        @php $row = 1; @endphp
        @foreach ($data['hasil_panen_batch'] as $p)
            <tr>
                <td>{{ $row++ }}</td>
                <td>{{ $p['tanggal'] }}</td>
                <td>{{ $p['jumlah'] }} kg</td>
                <td>{{ $p['size'] }}</td>
                <td>{{ $p['dijual'] }}</td>
                <td>{{ $p['kondisi'] ?? '' }}</td>
            </tr>
        @endforeach

        {{-- Tambah baris kosong hingga mencapai 5 baris --}}
        @for ($i = $row; $i <= 5; $i++)
            <tr>
                <td>{{ $i }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endfor
    </table>

    <table style="margin-top:10px;">
        <tr>
            <td class="q-num">1.</td>
            <td class="q-text">Apakah ada potensi kontaminasi penanganan panen dan pasca panen
                :<br>{{ $data['q1'] }}</td>
        </tr>
        <tr>
            <td class="q-num">2.</td>
            <td class="q-text">Sebutkan alat yang digunakan untuk proses panen dan pasca panen dan kondisinya
                :<br>{{ $data['q2'] }}</td>
        </tr>
        <tr>
            <td class="q-num">3.</td>
            <td class="q-text">Apakah petani memahami standar panen dan penanganan pasca panen
                :<br>{{ $data['q3'] }}</td>
        </tr>
        <tr>
            <td class="q-num">4.</td>
            <td class="q-text">Proses dan kondisi timbangan :<br>{{ $data['q4'] }}</td>
        </tr>
        <tr>
            <td class="q-num">5.</td>
            <td class="q-text">Orang yang hadir pada saat kunjungan :<br>{{ $data['q5'] }}</td>
        </tr>
        <tr>
            <td class="q-num">6.</td>
            <td class="q-text">Kondisi lingkungan sekitar :<br>{{ $data['q6'] }}</td>
        </tr>
        <tr>
            <td class="q-num">7.</td>
            <td class="q-text">Kesimpulan (sebutkan hasil temuan, ketidaksesuaian standar dan penggunaan bahan
                penunjang) :<br>{{ $data['q7'] }}</td>
        </tr>
        <tr>
            <td class="q-num">8.</td>
            <td class="q-text">Penjelasan (Training standar yang disampaikan inspektur) :<br>{{ $data['q8'] }}
            </td>
        </tr>
    </table>

    <table style="margin-top:15px;">
        <tr>
            <td style="width:20%;">INS.1.F.11.01</td>
            <td style="text-align:center; width:60%;">27 Desember 2024</td>
            <td style="text-align:right; width:20%;">Halaman 1 dari 1</td>
        </tr>
    </table>

</body>

</html>
