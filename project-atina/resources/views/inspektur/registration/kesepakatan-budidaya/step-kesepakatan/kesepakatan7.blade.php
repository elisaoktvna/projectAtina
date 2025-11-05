@extends('layout.inspektur.app')

@section('content')
    <style>
        .bullet-line {
            padding-left: 14px;
            text-indent: -8px;
        }
    </style>

    <form action="{{ route('kesepakatan7.store7') }}" method="POST" id="form-kesepakatan">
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

        <table style="width: 100%; border: 1px solid black; border-collapse: collapse; font-size: 14px; margin-bottom: 10px;">
    <tbody>
        <tr style="height: 55px;"> {{-- Tingginya saya tambah dikit --}}

            {{-- Kolom 1 (33.3%) --}}
            <td style="border: 1px solid black; padding: 6px; width: 33.3%; vertical-align: top;">
                {{-- Label (Nama) ditaruh di atas --}}
                <label for="nama_tambak">Nama tambak:</label> <br>
                {{-- Inputnya pakai garis bawah, kayak formulir kertas --}}
                <input type="text" id="nama_tambak" name="nama_tambak" style="border: none; border-bottom: 1px dotted #333; width: 100%; background: transparent; margin-top: 5px; font-size: 14px;">
            </td>

            {{-- Kolom 2 (33.3%) --}}
            <td style="border: 1px solid black; padding: 6px; width: 33.3%; vertical-align: top;">
                <label for="kode_tambak">Kode tambak:</label> <br>
                <input type="text" id="kode_tambak" name="kode_tambak" style="border: none; border-bottom: 1px dotted #333; width: 100%; background: transparent; margin-top: 5px; font-size: 14px;">
            </td>

            {{-- Kolom 3 (33.3%) --}}
            <td style="border: 1px solid black; padding: 6px; width: 33.3%; vertical-align: top;">
                <label for="asisten_petani">Asisten petani:</label> <br>
                <input type="text" id="asisten_petani" name="asisten_petani" style="border: none; border-bottom: 1px dotted #333; width: 100%; background: transparent; margin-top: 5px; font-size: 14px;">
            </td>
        </tr>

        <tr style="height: 55px;">
            {{-- Kolom 1 (33.3%) --}}
            <td style="border: 1px solid black; padding: 6px; width: 33.3%; vertical-align: top;">
                <label for="nama_pemilik">Pemilik / Pengelola:</label> <br>
                <input type="text" id="nama_pemilik" name="nama_pemilik" style="border: none; border-bottom: 1px dotted #333; width: 100%; background: transparent; margin-top: 5px; font-size: 14px;">
            </td>

            {{-- Kolom 2 (33.3%) --}}
            <td style="border: 1px solid black; padding: 6px; width: 33.3%; vertical-align: top;">
                <label for="desa">Desa:</label> <br>
                <input type="text" id="desa" name="desa" style="border: none; border-bottom: 1px dotted #333; width: 100%; background: transparent; margin-top: 5px; font-size: 14px;">
            </td>

            {{-- Kolom 3 (33.3%) --}}
            <td style="border: 1px solid black; padding: 6px; width: 33.3%; vertical-align: top;">
                <label for="penjaga_tambak_detail">Penjaga tambak:</label> <br>
                <input type="text" id="penjaga_tambak_detail" name="penjaga_tambak_detail" style="border: none; border-bottom: 1px dotted #333; width: 100%; background: transparent; margin-top: 5px; font-size: 14px;">
            </td>
        </tr>
    </tbody>
</table>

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
    console.log('Script TTD (mode SUBMIT) Dimuat...');

    // 1. Ambil form berdasarkan ID
    const mainForm = document.getElementById('form-kesepakatan');

    // 2. Siapkan array TTD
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

        if (canvas && clearBtn && hiddenInput) {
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
            console.error(`ERROR: Elemen TTD '${sig.id}' tidak lengkap.`);
        }
    });

    // 4. CEGAT EVENT 'SUBMIT' PADA FORM
    if (mainForm) {

        mainForm.addEventListener('submit', (event) => {
            console.log('Form di-submit, CEGAT!');

            // Cek apakah yang diklik adalah tombol 'save',
            // bukan tombol 'back'
            const action = event.submitter ? event.submitter.value : 'save';

            if (action === 'save') {
                console.log('Aksi "SAVE". Memproses TTD...');

                // Ambil data TTD dari SEMUA canvas
                signaturePads.forEach(item => {
                    if (!item.pad.isEmpty()) {
                        item.input.value = item.pad.toDataURL('image/png');
                    } else {
                        item.input.value = ''; // Pastikan kosong jika memang kosong
                    }
                });

                console.log('TTD diproses. Melanjutkan submit...');
                // Form akan melanjutkan submit-nya secara otomatis
                // setelah fungsi ini selesai.
            } else {
                console.log('Aksi "BACK". Tidak perlu proses TTD.');
            }
        });

    } else {
        console.error('ERROR: Form id="form-kesepakatan" tidak ditemukan!');
    }
</script>
@endsection
