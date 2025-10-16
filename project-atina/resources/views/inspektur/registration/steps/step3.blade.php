@extends('inspektur.registration.index')

@section('registration-content')
    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">
                DAFTAR PERTANYAAN AWAL UNTUK <br>
                TAMBAK BUDIDAYA UDANG WINDU ECOSHRIMP<br>
                <small class="text-muted">-untuk pengelola-</small>
            </h3>
            <hr>
            <form id="form-step3" class="row g-3" method="POST" action="{{ route('registration.step3.store') }}" novalidate>
                @csrf

                {{-- Bagian 1: Detail Inspeksi --}}
                <strong>1. Detail dari Inspeksi</strong>
                <table class="table table-bordered align-middle">
                    <tr>
                        <td style="width: 33%; vertical-align: top;">
                            <label class="form-label">Tanggal Kunjungan:</label>
                            <input type="date" class="form-control mb-2" name="tanggal">
                            <label class="form-label">Jam Kunjungan:</label>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="time" class="form-control" name="jam_mulai">
                                <span>s/d</span>
                                <input type="time" class="form-control" name="jam_selesai">
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- Bagian 2: Operasional --}}
                <strong class="mt-4">2. Operasional</strong>
                <table class="table table-bordered">
                    <tr>
                        <td style="width: 40%;"><label class="form-label">Nama Tambak</label><input type="text"
                                class="form-control" name="nama_tambak" readonly></td>
                        <td style="width: 30%;"><label class="form-label">Kecamatan</label><input type="text"
                                class="form-control" name="nama_kecamatan" readonly></td>
                        <td style="width: 30%;"><label class="form-label">Desa</label><input type="text"
                                class="form-control" name="desa" readonly></td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <label class="form-label">Nama, sejak kapan, dan kemampuan baca tulis dari:</label>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="pemilik_anemer_radio" value="pengelola"><label
                                            class="form-check-label">Pengelola:</label></div>
                                    <input type="text" class="form-control mb-2 mt-1" name="nama_petani"
                                        placeholder="Nama Pengelola/pemilik">
                                    <label class="form-label">Sejak</label><input type="date" class="form-control mb-2"
                                        name="sejak_petani" placeholder="Tahun">
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="kemampuan_petani" value="bisa"><label
                                            class="form-check-label">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="kemampuan_petani" value="tidak"><label
                                            class="form-check-label">Tidak</label></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="pemilik_anemer_radio" value="anemer"><label
                                            class="form-check-label">Anemer:</label></div>
                                    <input type="text" class="form-control mb-2 mt-1" name="nama_anemer"
                                        placeholder="Nama Anemer">
                                    <label class="form-label">Sejak</label><input type="date" class="form-control mb-2"
                                        name="sejak_anemer" placeholder="Tahun">
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="kemampuan_anemer" value="bisa"><label
                                            class="form-check-label">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                            name="kemampuan_anemer" value="tidak"><label
                                            class="form-check-label">Tidak</label></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <label class="form-label">Pengambil Keputusan dalam Manajemen Lahan</label><br>
                            @foreach(['pengelola', 'anemer', 'pendega', 'kwintalan'] as $role)
                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox"
                                        name="keputusan[]" value="{{ $role }}"><label
                                        class="form-check-label">{{ ucfirst($role) }}</label></div>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Status Lahan</label>
                                    <select class="form-select" name="status_tanah" id="status_tanah">
                                        <option value="">-- Pilih --</option>
                                        <option value="Sertifikat">Sertifikat</option>
                                        <option value="Petok D">Petok (D)</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    <div id="statusTanahLainnya" style="display: none; margin-top:10px;"><label
                                            class="form-label">Keterangan Lainnya</label><input type="text"
                                            class="form-control" name="status_tanah_lainnya"></div>
                                    <label class="form-label mt-2">Cara Pembuktian:</label><br>
                                    @foreach(['fotokopi' => 'Fotokopi', 'bppn' => 'Konfirmasi dari BPPN'] as $val => $label)
                                        <div class="form-check"><input class="form-check-input" type="checkbox"
                                                name="pembuktian[]" value="{{ $val }}"><label
                                                class="form-check-label">{{ $label }}</label></div>
                                    @endforeach
                                    <input type="text" class="form-control mt-2" name="pembuktian_lain"
                                        placeholder="Lainnya...">
                                    <div class="row mt-2">
                                        <div class="col"><label class="form-label">Total Luas Lahan (ha)</label><input
                                                type="number" class="form-control" name="luas" readonly></div>
                                        <div class="col"><label class="form-label">Dibuka Tahun</label><input type="number"
                                                class="form-control" name="tahun_dibuka"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Status Pengelolaan Lahan</label>
                                    <select class="form-select" name="status_kepemilikan" id="status_kepemilikan">
                                        <option value="">-- Pilih --</option>
                                        <option value="Milik Pribadi">Pribadi</option>
                                        <option value="Kolektif">Kolektif</option>
                                        <option value="Perusahaan">Perusahaan</option>
                                        <option value="Sewa">Sewa</option>
                                    </select>
                                    <div class="mt-2" id="nama_perusahaan_wrapper" style="display:none;"><label
                                            class="form-label">Nama Perusahaan</label><input type="text"
                                            class="form-control" name="nama_perusahaan"></div>
                                    <div class="mt-2" id="sewa_wrapper" style="display:none;">
                                        <label class="form-label">Disewa dari</label><input type="text" class="form-control"
                                            name="disewa_dari">
                                        <label class="form-label mt-2">Masa Sewa</label>
                                        <div class="row">
                                            <div class="col"><input type="date" class="form-control"
                                                    name="tanggal_mulai_sewa"></div>
                                            <div class="col"><input type="date" class="form-control"
                                                    name="tanggal_selesai_sewa"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Benih</label>
                                    <label class="form-label mt-1">a) Hatchery PL</label><input type="text"
                                        class="form-control" name="hatchery_pl">
                                    <label class="form-label mt-1">b) Gelondongan</label><input type="text"
                                        class="form-control" name="gelondongan">
                                    <label class="form-label mt-1">c) Nener/Gelondongan bandeng</label><input type="text"
                                        class="form-control" name="nener">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Penjualan</label>
                                    <select class="form-select" name="penjualan" id="penjualanSelect">
                                        <option value="">-- Pilih --</option>
                                        <option value="lelang">Lelang</option>
                                        <option value="tebas">Tebas</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                    <div id="penjualanLainnyaWrapper" style="display: none; margin-top:10px;"><label
                                            class="form-label">Sebutkan Lainnya</label><input type="text"
                                            class="form-control" name="penjualan_lainnya"></div>
                                    <label class="form-label mt-2">Jelaskan cara & metode penjualan</label><textarea
                                        class="form-control mt-2" name="penjualan_keterangan"></textarea>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- Bagian 3: Pencatatan --}}
                <strong class="mt-4">3. Pencatatan</strong>
                <table class="table table-bordered">
                    <tr>
                        <td>
                            <label class="form-label">a) Apakah pembelian barang seperti benih, kapur, pupuk
                                dicatat?</label><br>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                    name="pencatatan_pembelian" value="tidak"><label class="form-check-label">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                    name="pencatatan_pembelian" value="ya"><label class="form-check-label">Ya</label></div>
                            <input type="text" class="form-control mt-2" name="pencatatan_pembelian_keterangan"
                                placeholder="Jelaskan bagaimana jika Ya">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label class="form-label">b) Apakah hasil panen/penjualan dicatat?</label><br>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                    name="pencatatan_penjualan" value="tidak"><label class="form-check-label">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                    name="pencatatan_penjualan" value="ya"><label class="form-check-label">Ya</label></div>
                            <input type="text" class="form-control mt-2" name="pencatatan_penjualan_keterangan"
                                placeholder="Jelaskan bagaimana jika Ya">
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered align-middle">
                    <tr>
                        <td style="width: 33%; vertical-align: top; text-align:center;">
                            <label class="form-label d-block mb-2">Tanda Tangan Inspektur:</label>
                            <div>
                                <canvas id="signature-pad-inspektur"
                                    style="border:1px solid #ccc; display:block; margin:0 auto;"></canvas>
                                <button type="button" id="clear-inspektur"
                                    class="btn btn-warning btn-sm mt-2">Hapus</button>
                                <input type="hidden" name="ttd_inspektur">
                            </div>
                        </td>

                        <td style="width: 34%; vertical-align: top; text-align:center;">
                            <label class="form-label d-block mb-2">Tanda Tangan Pengelola:</label>
                            <div>
                                <canvas id="signature-pad-hadir"
                                    style="border:1px solid #ccc; display:block; margin:0 auto;"></canvas>
                                <button type="button" id="clear-hadir" class="btn btn-warning btn-sm mt-2">Hapus</button>
                                <input type="hidden" name="ttd_hadir">
                            </div>
                        </td>

                    </tr>
                </table>

                {{-- Tombol Navigasi --}}
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali ke
                        Step 2</button>
                    <div>
                        <button type="reset" class="btn btn-danger me-2">Reset</button>
                        <button type="button" class="btn btn-success me-2" id="btnPreview"><i class="bi bi-printer"></i> Cetak PDF</button>
                        <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 4 <i
                                class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="{{ asset('js/idb.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function () {
            const form = document.getElementById('form-step3');
            const storeName = "step3";

     // ================== FUNGSI BARU UNTUK MENGATUR CANVAS ==================
    function resizeCanvas(canvasElement) {
        // Dapatkan rasio piksel perangkat untuk hasil yang tajam di layar retina
        const ratio = Math.max(window.devicePixelRatio || 1, 1);

        // Atur lebar dan tinggi ATRIBUT (resolusi internal) canvas
        // agar sesuai dengan lebar wadahnya (<td>)
        canvasElement.width = canvasElement.offsetWidth * ratio;
        canvasElement.height = canvasElement.offsetHeight * ratio;

        // Skalakan konteks gambar agar goresan sesuai
        canvasElement.getContext("2d").scale(ratio, ratio);
    }

    // 1. Ambil 'reg' dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const currentReg = urlParams.get('reg');
    if (!currentReg) {
        Swal.fire({ title: 'Error!', text: 'Nomor Pendaftaran (REG) tidak ditemukan.', icon: 'error' })
           .then(() => { window.location.href = `{{ route('registration.step1.create') }}`; });
        return;
    }
    const getCurrentReg = () => currentReg;

    const canvasInspektur = document.getElementById("signature-pad-inspektur");
    const canvasHadir = document.getElementById("signature-pad-hadir");

    resizeCanvas(canvasInspektur);
    resizeCanvas(canvasHadir);

    // 2. Setup Signature Pads
    const signaturePads = {
        ttd_inspektur: {
            pad: new SignaturePad(canvasInspektur),
            clearBtn: document.getElementById("clear-inspektur"),
        },
        ttd_hadir: {
            pad: new SignaturePad(canvasHadir),
            clearBtn: document.getElementById("clear-hadir"),
        }
    };

            //untuk tombol Cetak
            document.getElementById("btnPreview").addEventListener("click", () => {
                // Ambil semua data form
                const formData = new FormData(form);
                const query = new URLSearchParams(formData).toString();

                // Buka tab baru untuk preview PDF
                window.open(`{{ route('registration.step3.preview') }}?${query}`, '_blank');
            });

            function resizeCanvas(id, w, h) {
                const canvas = document.getElementById(id);
                canvas.width = w;   // ukuran asli (agar coretan sesuai kursor)
                canvas.height = h;
                canvas.style.width = w + "px";   // ukuran tampilan
                canvas.style.height = h + "px";
            }

            // Atur ukuran canvas biar pas
            resizeCanvas("signature-pad-inspektur", 400, 120);
            resizeCanvas("signature-pad-hadir", 400, 120);

            // 3. Inisialisasi & Muat Data Draf
            await idb.initDraft();
            await idb.restoreDraftToForm(form, currentReg, ['step1', storeName], signaturePads);

            // 4. Atur Auto-Save
            idb.setupAutoSave(form, getCurrentReg, storeName);
            for (const name in signaturePads) {
                const { pad, clearBtn } = signaturePads[name];
                idb.setupSignaturePad(pad, clearBtn, getCurrentReg, name, storeName);
            }

            // 5. Event Listeners untuk Tampilan (Toggle)
            document.getElementById('status_tanah').addEventListener('change', function () {
                document.getElementById('lainnyaInput').style.display = (this.value === 'Lainnya') ? 'block' : 'none';
            });
            document.getElementById('status_kepemilikan').addEventListener('change', function () {
                document.getElementById('nama_perusahaan_wrapper').style.display = (this.value === 'Perusahaan') ? 'block' : 'none';
                document.getElementById('sewa_wrapper').style.display = (this.value === 'Sewa') ? 'block' : 'none';
            });
            document.getElementById('penjualanSelect').addEventListener('change', function () {
                document.getElementById('penjualanLainnyaWrapper').style.display = (this.value === 'lainnya') ? 'block' : 'none';
            });

            // 6. Logika Tombol Navigasi
            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href = `{{ route('registration.step2.create') }}?reg=${encodeURIComponent(currentReg)}`;
            });
            document.getElementById("btnNext").addEventListener("click", async () => {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).', 'warning');
                    return;
                }
                window.location.href = `{{ route('registration.step4.create') }}?reg=${encodeURIComponent(currentReg)}`;
            });
        });
    </script>
@endsection
