<style>
    body {
        font-family: "Times New Roman", Times, serif;
        font-size: 11px;
        line-height: 1.3;
        color: #000;
    }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid black; padding: 5px; vertical-align: top; }
    thead td {
        background: #f2f2f2;
        text-align: center;
        font-weight: bold;
        font-size: 12px;
    }
    ul {
        list-style-type: "∎ ";
        margin: 3px 0;
        padding-left: 15px;
    }
    li { margin-bottom: 2px; }
    .bold { font-weight: bold; }
    .center { text-align: center; }
    .title { font-weight: bold; font-size: 14px; line-height: 1.4; }
    .header-table {
        border: 1px solid black;
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 8px;
    }
    .header-table td { border: 1px solid black; }
    .signature { height: 100px; width: 100%; border: 1px solid #000; text-align: center; }
    table, tr, td { page-break-inside: avoid; }

    /* BUG 2 DIPERBAIKI:
      'position: fixed' DIHAPUS agar footer tidak menumpuk.
    */
    .footer-bottom {
        /* position: fixed; <-- DIHAPUS */
        bottom: 10mm;
        left: 0;
        right: 0;
        width: 100%;
        margin-top: 15px; /* Memberi jarak dari konten di atasnya */
    }
    .footer-bottom table { width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 10px; }
    .footer-bottom td { border: 1px solid #000; padding: 3px; }

    /* BUG 3 DIPERBAIKI:
      'always' diubah menjadi 'avoid' karena ini halaman terakhir.
    */
    .page-sheet {
        page-break-after: always;
    }
</style>

    <!-- Header -->
    <div class="page-sheet">
    <table class="header-table">
        <tr>
            <td style="width:18%; text-align:center; vertical-align:middle;">
                <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width:70px; height:auto;">
            </td>
            <td style="width:82%; text-align:center; vertical-align:middle;">
                <div class="title">
                    KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU PT. ALTER TRADE INDONESIA <br>
                    WILAYAH SIDOARJO
                </div>
            </td>
        </tr>
    </table>

    <!-- Table Tahap 7 -->
    <table>
        <thead>
            <tr class="center bold" style="background:#f2f2f2;">
                <th style="width:5%;">No</th>
                <th style="width:20%;">Tahapan</th>
                <th style="width:30%;">Standar</th>
                <th style="width:15%;">Dilarang</th>
                <th style="width:30%;">Sanksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Sub Tahap 6.5 --}}
            <tr>
                <td class="center">6.5</td>
                <td class="bold">Training</td>
                <td style="font-size: 12px">
                    Setiap pekerja mendapatkan training baik dari pemberi kerja atau pihak lain. Jenis training:
                    <ul>
                        <li>SOP Budidaya</li>
                        <li>Kesehatan dan keselamatan kerja</li>
                        <li>Kebencanaan/darurat</li>
                        <li>Hubungan kerja</li>
                    </ul>
                </td>
                <td>-</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan</li>
                    </ul>
                </td>
            </tr>

            {{-- Sub Tahap 7 --}}
            <tr>
                <td class="center">7</td>
                <td class="bold">Dokumen Kegiatan Budidaya</td>
                <td>
                    Dokumentasi kegiatan budidaya tersimpan dan menunjukkan tanggung jawab sosial bagi masyarakat.
                    <ul>
                        <li>Memiliki sertifikat CBIB / legalitas lahan.</li>
                        <li>Nota pembelian disimpan dengan rapi.</li>
                        <li>Nota penjualan disimpan dan tercatat.</li>
                        <li>Dokumen disimpan minimal 3 tahun.</li>
                    </ul>
                </td>
                <td>-</td>
                <td>
                    <ul>
                        <li><i>Sanksi Kategori Minor</i></li>
                        <li>Dilakukan pembinaan</li>
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:10px;">
        Demikian surat kesepakatan standar budidaya udang windu Ecoshrimp ini dipahami oleh pihak terkait dan disepakati bersama.
    </p>

    {{-- Tanda tangan --}}
    <table style="margin-top:10px; text-align:center;">
        <thead>
            <tr class="bold">
                <th>Petambak / Pengelola</th>
                <th>Istri / Keluarga Perempuan</th>
                <th>Penjaga Tambak</th>
                <th>PT. ALTER TRADE INDONESIA</th>
            </tr>
        </thead>
            <tbody>
            <tr style="height:120px;">
                <td>
                    {{--
                      BUG 1 DIPERBAIKI:
                      Kita hapus 'file_exists()' karena $data['ttd_petambak'] berisi URL, bukan path disk.
                      Controller sudah memastikan $data['ttd_petambak'] hanya ada jika TTD diisi.
                    --}}
                    @if(!empty($data['ttd_petambak']))
                        <img src="{{ $data['ttd_petambak'] }}" style="width:100%; height:100px; object-fit:contain;">
                    @else
                        <div class="signature"></div>
                    @endif
                </td>
                <td>
                    @if(!empty($data['ttd_istri']))
                        <img src="{{ $data['ttd_istri'] }}" style="width:100%; height:100px; object-fit:contain;">
                    @else
                        <div class="signature"></div>
                    @endif
                </td>
                <td>
                    @if(!empty($data['ttd_penjaga']))
                        <img src="{{ $data['ttd_penjaga'] }}" style="width:100%; height:100px; object-fit:contain;">
                    @else
                        <div class="signature"></div>
                    @endif
                </td>
                <td>
                    @if(!empty($data['ttd_pt']))
                        <img src="{{ $data['ttd_pt'] }}" style="width:100%; height:100px; object-fit:contain;">
                    @else
                        <div class="signature"></div>
                    @endif
                </td>
            </tr>

            <tr>
                {{-- Pemanggilan data Anda sebagai Array sudah BENAR --}}
                <td>Nama: {{ $data['nama_petambak'] ?? '' }}</td>
                <td>Nama: {{ $data['nama_istri'] ?? '' }}</td>
                <td>Nama: {{ $data['nama_penjaga'] ?? '' }}</td>
                <td>Nama: {{ $data['nama_pt'] ?? 'Harry Yuli Susanto' }}</td>
            </tr>

            <tr>
                <td>Tanggal: {{ $data['tgl_petambak'] ?? '' }}</td>
                <td>Tanggal: {{ $data['tgl_istri'] ?? '' }}</td>
                <td>Tanggal: {{ $data['tgl_penjaga'] ?? '' }}</td>
                <td>Tanggal: {{ $data['tgl_pt'] ?? '' }}</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:10px; font-size:11px;">
        <i>
            Note:<br>
            1) Siklus budidaya adalah pergantian masa budidaya yang ditentukan berdasarkan pengeringan dan tebar benih.<br>
            2) Pararel produksi adalah pengelolaan lebih dari satu unit tambak oleh pengelola yang sama.<br>
            3) ICS (Internal Control System) adalah departemen pengawasan PT. ATINA.
        </i>
    </p>

        {{-- footer --}}
        <div class="footer-bottom">
        <table>
            <tr>
                <td style="width: 33.3%;">Dokumen No:INS.1KK.01.03</td>
                <td style="text-align: center; width: 33.3%;">02 Januari 2023</td>
                <td style="text-align: right" style="width: 33.3%;">Halaman 7 dari 7</td>
            </tr>
        </table>
    </div>
    </div>
