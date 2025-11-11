<style>
    /* Style asli kamu, tidak diubah */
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
        list-style-type: "∎ "; /* dompdf mungkin tidak bisa render ini, 'disc' lebih aman */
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
    .bordered {
        margin-top: -30px;
        margin-bottom: 10px;
    }
    .bordered th, .bordered td {
        border: 1px solid #000;
        padding: 4px;
    }

    /* Ukuran box TTD dari kode kamu sebelumnya */
    .signature-img {
        width: 100%;
        height: 90px;
        object-fit: contain;
    }
    .signature-box-empty {
        height: 90px;
        color: #999;
        font-style: italic;
        text-align: center;
        padding-top: 30px;
        background-color: #f9f9f9;
    }

    table, tr, td, tbody { page-break-inside: avoid; }

    /* [PERBAIKAN CSS 1] 'position: fixed' DIHAPUS agar footer tidak menumpuk */
    .footer-bottom {
        width: 100%;
        margin-top: 15px; /* Memberi jarak dari konten di atasnya */
    }
    .footer-bottom table { width: 100%; border: 1px solid #000; border-collapse: collapse; font-size: 10px; }
    .footer-bottom td { border: 1px solid #000; padding: 3px; }

    /* [PERBAIKAN CSS 2] 'always' diubah menjadi 'avoid' */
    .page-sheet {
        page-break-after: avoid;
    }
</style>

<div class="page-sheet">
    <div>
        <table class="bordered">
            <tr>
                <td style="width: 20%; text-align: center; vertical-align: middle; margin-top: 10px;">
                    <img src="{{ public_path('asset/img/logo-atina.png') }}" style="width: 80px; height: auto;">
                </td>
                <td style="width: 80%; text-align: center; vertical-align: middle;">
                    <div style="font-size: 16px; font-weight: bold;">KESEPAKATAN STANDAR BUDIDAYA UDANG WINDU PT. ALTER
                        TRADE INDONESIA<br>
                        WILAYAH SIDOARJO</div>
                </td>
            </tr>
        </table>
    </div>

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
                <td class="center bold">6.5</td>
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
                <td class="center bold">7</td>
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
        Demikian surat kesepakatan standar budidaya udang windu Ecoshrimp ini sudah dipahami, apabila terdapat pelanggaran dalam kesepakatan ini yang tidak diketahui oleh PT. ATINA petambak dengan sukarela menyampaikan dan menerima ketentuan dalam standar ini dan setiap tambak akan diinspeksi minimal 1 kali dalam setahun.
    </p>

    {{-- ========================================================= --}}
    {{-- ===== [PERBAIKAN] Tabel Detail Tambak (Variabel Diperbaiki) ===== --}}
    {{-- ========================================================= --}}
    <table style="width: 100%; border: 1px solid black; border-collapse: collapse; font-size: 11px; margin-bottom: 10px;">
        <tbody>
            <tr style="height: 35px;">
                <td style="border: 1px solid black; padding: 5px; width: 33.3%;">
                    Nama tambak:
                    <strong>&nbsp;{{ $formData['nama_tambak'] ?? '...' }}</strong>
                </td>
                <td style="border: 1px solid black; padding: 5px; width: 33.3%;">
                    Kode tambak:
                    {{-- $pond didapat dari controller --}}
                    <strong>&nbsp;{{ $pond->code ?? '...' }}</strong>
                </td>
                <td style="border: 1px solid black; padding: 5px; width: 33.3%;">
                    Asisten petani:
                    {{-- Kunci JSON dari Step 2 --}}
                    <strong>&nbsp;{{ $formData['nama_anemer'] ?? '...' }}</strong>
                </td>
            </tr>
            <tr style="height: 35px;">
                <td style="border: 1px solid black; padding: 5px; width: 33.3%;">
                    Pemilik / Pengelola:
                     {{-- Kunci JSON dari Step 2 --}}
                    <strong>&nbsp;{{ $formData['nama_petani'] ?? '...' }}</strong>
                </td>
                <td style="border: 1px solid black; padding: 5px; width: 33.3%;">
                    Desa:
                     {{-- Kunci JSON dari Step 1 --}}
                    <strong>&nbsp;{{ $formData['desa'] ?? '...' }}</strong>
                </td>
                <td style="border: 1px solid black; padding: 5px; width: 33.3%;">
                    Penjaga tambak:
                     {{-- Kunci JSON dari Step 2 --}}
                    <strong>&nbsp;{{ $formData['nama_pendega'] ?? '...' }}</strong>
                </td>
            </tr>
        </tbody>
    </table>
    {{-- ========================================================= --}}
    {{-- ================== AKHIR TABEL DETAIL =================== --}}
    {{-- ========================================================= --}}


    {{-- ========================================================= --}}
    {{-- ===== [PERBAIKAN] Tabel Tanda Tangan (Variabel Diperbaiki) ===== --}}
    {{-- ========================================================= --}}
    <table>
        <thead>
            <tr>
                <th style="width: 25%;">PETAMBAK / PENGELOLA</th>
                <th style="width: 25%;">ISTRI / KELUARGA PEREMPUAN<br><small><em>(Coret apabila tidak ada)</em></small></th>
                <th style="width: 25%;">PENJAGA TAMBAK</th>
                <th style="width: 25%;">PT. ALTER TRADE INDONESIA</th>
            </tr>
        </thead>
        <tbody>
            {{-- Baris tanda tangan (Gambar) --}}
            <tr style="height: 100px;">
                <td style="width: 25%; vertical-align: top; padding: 5px;">
                    @if (!empty($formData['ttd_petambak']))
                        <img src="{{ $formData['ttd_petambak'] }}" alt="TTD Petambak" class="signature-img">
                    @else
                        <div class="signature-box-empty">(Belum ada tanda tangan)</div>
                    @endif
                </td>
                <td style="width: 25%; vertical-align: top; padding: 5px;">
                    @if (!empty($formData['ttd_istri']))
                        <img src="{{ $formData['ttd_istri'] }}" alt="TTD Istri" class="signature-img">
                    @else
                        <div class="signature-box-empty">(Belum ada tanda tangan)</div>
                    @endif
                </td>
                <td style="width: 25%; vertical-align: top; padding: 5px;">
                    @if (!empty($formData['ttd_penjaga']))
                        <img src="{{ $formData['ttd_penjaga'] }}" alt="TTD Penjaga" class="signature-img">
                    @else
                        <div class="signature-box-empty">(Belum ada tanda tangan)</div>
                    @endif
                </td>
                <td style="width: 25%; vertical-align: top; padding: 5px;">
                    {{-- Mengambil TTD dari $registration yang baru disimpan --}}
                    @if (!empty($registration->ttd_approver))
                        <img src="{{ $registration->ttd_approver }}" alt="TTD PT ATINA" class="signature-img">
                    @else
                        <div class="signature-box-empty" style="background: #e9f5ff; color: #0056b3;">
                            (Diapprove secara digital)
                        </div>
                    @endif
                </td>
            </tr>

            {{-- Baris Nama --}}
            <tr style="height: 35px; vertical-align: bottom;">
                <td style="width: 25%; padding: 5px;">Nama: <strong>{{ $formData['nama_petambak'] ?? '...' }}</strong></td>
                <td style="width: 25%; padding: 5px;">Nama: <strong>{{ $formData['nama_istri'] ?? '...' }}</strong></td>
                <td style="width: 25%; padding: 5px;">Nama: <strong>{{ $formData['nama_penjaga'] ?? '...' }}</strong></td>
                <td style="width: 25%; padding: 5px;">Nama:
                    {{-- Mengambil nama dari relasi approver --}}
                    <strong>{{ $registration->approver->nama ?? 'Approver ATINA' }}</strong>
                </td>
            </tr>

            {{-- Baris Tanggal --}}
            <tr style="height: 35px; vertical-align: bottom;">
                <td style="width: 25%; padding: 5px;">Tanggal:
                    {{-- Menambahkan format tanggal --}}
                    <strong>{{ $formData['tgl_petambak'] ? \Carbon\Carbon::parse($formData['tgl_petambak'])->isoFormat('D MMM YYYY') : '...' }}</strong>
                </td>
                <td style="width: 25%; padding: 5px;">Tanggal:
                    <strong>{{ $formData['tgl_istri'] ? \Carbon\Carbon::parse($formData['tgl_istri'])->isoFormat('D MMM YYYY') : '...' }}</strong>
                </td>
                <td style="width: 25%; padding: 5px;">Tanggal:
                    <strong>{{ $formData['tgl_penjaga'] ? \Carbon\Carbon::parse($formData['tgl_penjaga'])->isoFormat('D MMM YYYY') : '...' }}</strong>
                </td>
                <td style="width: 25%; padding: 5px;">Tanggal:
                    {{-- Mengambil tanggal approval --}}
                    <strong>{{ $registration->approved_at ? $registration->approved_at->isoFormat('D MMM YYYY') : '...' }}</strong>
                </td>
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

    {{-- footer (CSS sudah diperbaiki di atas) --}}
    <div class="footer-bottom">
        <table>
            <tr>
                <td style="width: 33.3%;">Dokumen No:INS.1KK.01.03</td>
                <td style="text-align: center; width: 33.3%;">02 Januari 2023</td>
                <td style="text-align: right; width: 33.3%;">Halaman 7 dari 7</td>
            </tr>
        </table>
    </div>
</div>
