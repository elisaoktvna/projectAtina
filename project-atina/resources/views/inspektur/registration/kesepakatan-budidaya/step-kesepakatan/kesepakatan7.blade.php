@extends('layout.inspektur.app')

@section('content')
    <style>
        .bullet-line {
            padding-left: 14px;
            text-indent: -8px;
        }
    </style>

    <form action="{{ route('kesepakatan7.store7') }}" method="POST" >
        @csrf
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <table style="border:1px solid black; border-collapse:collapse; font-size:16px; width:100%;">
                    <thead style="background:#f2f2f2; text-align:center; font-weight:bold; font-size:18px;">
                        <tr>
                            <td style="border:1px solid black; width:5%;">No</td>
                            <td style="border:1px solid black; width:20%;">TAHAPAN</td>
                            <td style="border:1px solid black; width:30%;">STANDAR</td>
                            <td style="border:1px solid black; width:15%;">DILARANG</td>
                            <td style="border:1px solid black; width:30%;">SANKSI</td>
                        </tr>
                    </thead>

                    <tbody style="font-size:15px;">

                        <!-- Sub Tahap 6.5 -->
                        <tr>
                            <td style="border-top:none; text-align:center; background:#ffffff;"></td>
                            <td
                                style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                                6.5. Training
                            </td>
                            <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                                Setiap pekerja medapatkan training baik dari pemberi kerja atau pihak lain, Adapun
                                jenis-jenis training di antaranya:
                                <div style="margin-top:3px;">
                                    <div class="bullet-line">∎ SOP budidaya.</div>
                                    <div class="bullet-line">∎ Kesehatan dan keselamatan kerja</div>
                                    <div class="bullet-line">∎ Kebencanaan/darurat.</div>
                                    <div class="bullet-line">∎ Hubungan kerja.</div>
                                </div>
            </div>
            </td>
            <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">-</td>
            <td style="border:1px solid black; padding:8px; background:#ffffff; vertical-align:top;">
                <div style="margin-top:3px;">
                    <div class="bullet-line">∎ <i>Sanksi Kategori Minor</i>.</div>
                    <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                </div>
            </td>
            </tr>

            {{-- Tahap 7 --}}
            <tr>
                <td
                    style="border-top:1px solid black; border-left:1px solid black; border-right:1px solid black;
                            border-bottom:none; text-align:center; font-weight:bold; font-size:16px; background:#ffffff;">
                    7
                </td>
                <td style="border:1px solid black; font-weight:bold; font-size:16px; padding:8px; background:#ffffff;">
                    Dokumen kegiatan budidaya</td>
                <td style="border:1px solid black; font-size:16px; padding:8px; background:#ffffff; vertical-align:top;">
                    Dokumentasi Kegiatan budidaya tersimpan. <br>
                    Budidaya udang harus menunjukkan tanggung jawab sosial atas manfaatnya bagi masyarakat setempat.
                    <div style="margin-top:3px;">
                        <div class="bullet-line">∎ Minimimun memiliki salah satu antaran lain: Sertifikat CBIB/Bukti
                            legalitas lahan (Copy Sertifikat, SPPT, atau Ijin Usaha).</div>
                        <div class="bullet-line">∎ Setiap pembelian benur, bahan penunjang nota disimpan dengan rapi dan
                            tercatat.</div>
                        <div class="bullet-line">∎ Setiap penjualan hasil perikanan tecatat dan nota disimpan.</div>
                        <div class="bullet-line">∎ Dokumen tersimpan minimal 3 tahun.</div>
                    </div>
                </td>
                <td style="border:1px solid black; font-size:16px; padding:8px; background:#ffffff; vertical-align:top;">
                    - </td>
                <td style="border:1px solid black; font-size:16px; padding:8px; background:#ffffff; vertical-align:top;">
                    <div style="margin-top:3px;">
                        <div class="bullet-line">∎ <i>Sanksi Kategori Minor</i></div>
                        <div class="bullet-line">∎ Dilakukan pembinaan.</div>
                    </div>
                </td>
            </tr>
            </tbody>
            </table>

             <p>Demikian surat kesepakatan standar budidaya udang windu Ecoshrimp ini sudah dipahami, apabila terdapat pelanggaran dalam kesepakatan ini yang tidak diketahui oleh PT. ATINA petambak dengan sukarela menyampaikan dan menerima ketentuan dalam standar ini dan setiap tambak akan diinspeksi minimal 1 kali dalam setahun.</p>

     <table style="width: 100%; border: 1px solid black; border-collapse: collapse; text-align: center; font-size: 14px;">
        <thead>
            <tr>
                <th style="border: 1px solid black; padding: 6px; width: 25%;">PETAMBAK / PENGELOLA</th>
                <th style="border: 1px solid black; padding: 6px; width: 25%;">
                    ISTRI / KELUARGA PEREMPUAN<br>
                    <small><em>(Coret apabila tidak ada)</em></small>
                </th>
                <th style="border: 1px solid black; padding: 6px; width: 25%;">PENJAGA TAMBAK</th>
                <th style="border: 1px solid black; padding: 6px; width: 25%;">PT. ALTER TRADE INDONESIA</th>
            </tr>
        </thead>
        <tbody>
            <tr style="height: 150px; vertical-align: top;">
                {{-- Petambak --}}
                <td style="border: 1px solid black; padding: 6px;">
                    <canvas id="signature-petambak" width="400" height="120" style="border:1px solid #ccc; width:100%; height:120px;"></canvas>
                    <button type="button" id="clear-petambak" class="btn btn-warning btn-sm mt-2">Hapus</button>
                    <input type="hidden" name="ttd_petambak" id="ttd-petambak">
                </td>

                {{-- Istri --}}
                <td style="border: 1px solid black; padding: 6px;">
                    <canvas id="signature-istri" width="400" height="120" style="border:1px solid #ccc; width:100%; height:120px;"></canvas>
                    <button type="button" id="clear-istri" class="btn btn-warning btn-sm mt-2">Hapus</button>
                    <input type="hidden" name="ttd_istri" id="ttd-istri">
                </td>

                {{-- Penjaga --}}
                <td style="border: 1px solid black; padding: 6px;">
                    <canvas id="signature-penjaga" width="400" height="120" style="border:1px solid #ccc; width:100%; height:120px;"></canvas>
                    <button type="button" id="clear-penjaga" class="btn btn-warning btn-sm mt-2">Hapus</button>
                    <input type="hidden" name="ttd_penjaga" id="ttd-penjaga">
                </td>

                {{-- PT ATI --}}
                <td style="border: 1px solid black; padding: 6px;">
                    <canvas id="signature-pt" width="400" height="120" style="border:1px solid #ccc; width:100%; height:120px;"></canvas>
                    <button type="button" id="clear-pt" class="btn btn-warning btn-sm mt-2">Hapus</button>
                    <input type="hidden" name="ttd_pt" id="ttd-pt">
                </td>
            </tr>

            {{-- Baris Nama --}}
            <tr style="height: 40px;">
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Nama: <input type="text" name="nama_petambak" style="border: none; border-bottom: 1px dotted black; width: 70%;">
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Nama: <input type="text" name="nama_istri" style="border: none; border-bottom: 1px dotted black; width: 70%;">
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Nama: <input type="text" name="nama_penjaga" style="border: none; border-bottom: 1px dotted black; width: 70%;">
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Nama: <input type="text" name="nama_pt" value="Harry Yuli Susanto" readonly style="border: none; background: transparent; width: 70%;">
                </td>
            </tr>

            {{-- Baris Tanggal --}}
            <tr style="height: 40px;">
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Tanggal: <input type="date" name="tgl_petambak" style="border: none; border-bottom: 1px dotted black;">
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Tanggal: <input type="date" name="tgl_istri" style="border: none; border-bottom: 1px dotted black;">
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Tanggal: <input type="date" name="tgl_penjaga" style="border: none; border-bottom: 1px dotted black;">
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 4px;">
                    Tanggal: <input type="date" name="tgl_pt" style="border: none; border-bottom: 1px dotted black;">
                </td>
            </tr>
        </tbody>
    </table>

<p><i>Note:<br>
1). Siklus budidaya adalah pergantian masa budidaya yang ditentukan berdasarkan pengeringan dan tebar benih. <br>
2). Pararel produksi adalah pengelolaan/manajemen budidaya yang lebih dari satu unit dikelola oleh penanggung jawab/pengelola yang sama. <br>
3). ICS (Internal Control System) adalah depertemen yang bertugas untuk mengawasi dan pembinaan standar biasa disebut Petugas Lapangan PT. ATINA.
</i></p>

         {{-- button --}}

            <div class="d-flex justify-content-end mt-4 gap-2">
                <button type="submit" name="action" value="back" class="btn btn-success">
                Kembali
                </button>
                <button type="submit" name="action" value="save" class="btn btn-primary">
                    Simpan dan Cetak Pdf
                </button>
            </div>
        </div>
        </div>
    </form>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    console.log('Script Tanda Tangan Dimuat...');

    // 1. Ambil elemen form & tombol PAKAI ID
    // Ini harusnya sudah PASTI ketemu
    const mainForm = document.getElementById('form-kesepakatan');
    const saveButton = document.getElementById('btn-simpan-pdf');

    // 2. Siapkan array untuk TTD
    const signaturePads = [];
    const signatures = [
        { id: 'petambak' },
        { id: 'istri' },
        { id: 'penjaga' },
        { id: 'pt' }
    ];

    // 3. Inisialisasi semua canvas
    signatures.forEach(sig => {
        const canvas = document.getElementById(`signature-${sig.id}`);
        const clearBtn = document.getElementById(`clear-${sig.id}`);
        const hiddenInput = document.getElementById(`ttd-${sig.id}`);

        if (canvas) {
            const pad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255,255,255,0)',
                penColor: 'black'
            });

            clearBtn.addEventListener('click', () => {
                pad.clear();
                hiddenInput.value = '';
            });

            signaturePads.push({ pad: pad, input: hiddenInput });
        } else {
            console.error(`ERROR: Canvas 'signature-${sig.id}' tidak ditemukan!`);
        }
    });


    // 4. Cek apakah form DAN tombolnya ketemu
    if (mainForm && saveButton) {

        console.log('BERHASIL! Form (id=form-kesepakatan) dan Tombol (id=btn-simpan-pdf) ditemukan. Siap diklik.');

        // 5. Tambahkan 'click listener' ke tombol
        saveButton.addEventListener('click', () => {
            console.log('Tombol simpan diklik. Memproses TTD...');

            signaturePads.forEach(item => {
                if (!item.pad.isEmpty()) {
                    item.input.value = item.pad.toDataURL('image/png');
                } else {
                    item.input.value = '';
                }
            });

            console.log('Semua TTD diproses. Mengirim form...');
            mainForm.submit();
        });

    } else {
        // Jika masih error, kita bisa tahu mana yang tidak ketemu
        if (!mainForm) {
            console.error('KESALAHAN: Form dengan id="form-kesepakatan" tidak ditemukan! Cek lagi HTML <form> kamu.');
        }
        if (!saveButton) {
            console.error('KESALAHAN: Tombol dengan id="btn-simpan-pdf" tidak ditemukan! Cek lagi HTML <button> kamu.');
        }
    }
</script>
@endsection
