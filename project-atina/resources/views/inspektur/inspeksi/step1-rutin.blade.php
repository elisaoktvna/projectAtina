@extends('inspektur.inspeksi.index') {{-- Pastikan ini mengarah ke layout stepper utama Anda --}}

@section('inspeksi-content')
    <div class="card">
        <div class="card-body">
            <form id="form-inspeksi-step1" novalidate>
                <input type="hidden" name="id_pond" id="id_pond">

                <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN)</h3>
                <div class="bg-light rounded mb-4 p-3 text-sm">
                    Dengan menyerahkan laporan ini, inspektur internal/auditor eksternal menegaskan bahwa manajer
                    tambak/penjaga tambak telah memahami dan menyetujui isi laporan ini.
                </div>

                {{-- ======================================================== --}}
                {{-- 1. Detail dari Inspeksi --}}
                {{-- ======================================================== --}}
                <h5 class="mb-3"><b>1. Detail dari Inspeksi</b></h5>
                <div class="row mb-3 align-items-end">
                    <div class="col-md-3">
                        <label for="pond_identifier" class="form-label fw-bold">Cari Reg / Kode Tambak</label>
                        <select name="identifier" id="pond_identifier" class="form-control" style="width: 100%;">
                            <option value="">-- Pilih atau Cari Tambak --</option>
                            @foreach ($registrations as $registration)
                                <option value="{{ $registration->reg }}" data-pond-id="{{ $registration->pond?->id }}">
                                    {{ $registration->reg }} /
                                    {{ $registration->pond?->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kode_inspeksi" class="form-label fw-bold">Kode Inspeksi</label>
                        <input type="text" class="form-control" id="kode_inspeksi" name="kode_inspeksi"
                            placeholder="Otomatis" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="status_awal" class="form-label fw-bold">Status Awal</label>
                        {{-- [FIX]: Sesuai permintaanmu, tidak readonly --}}
                        <input type="text" class="form-control" id="status_awal" name="status_awal"
                            placeholder="Status dari registrasi">
                    </div>
                    <div class="col-md-3">
                        <label for="model_inspeksi" class="form-label">Model Inspeksi</label>
                        {{-- [FIX]: Sesuai permintaanmu, tidak readonly --}}
                        <input type="text" class="form-control" id="model_inspeksi" name="model_inspeksi">
                    </div>
                </div>
                <table class="table table-bordered align-middle mb-4">
                    <thead class="text-center table-light">
                        <tr>
                            <th>Nama Inspektur</th>
                            <th>Nama Petani</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Jam Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" class="form-control" name="nama_inspektur"
                                    value="{{ Auth::user()->nama ?? 'Nama Inspektur' }}" readonly></td>
                            <td><input type="text" class="form-control" id="nama_petani_utama" name="nama_petani_utama"
                                    readonly>
                            </td>
                            <td><input type="date" class="form-control" name="tanggal_kunjungan"></td>
                            <td>
                                <div class="d-flex align-items-center gap-2"><input type="time" class="form-control"
                                        name="jam_mulai"><span>s/d</span><input type="time" class="form-control"
                                        name="jam_selesai"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- ======================================================== --}}
                {{-- PERBAIKAN: Orang yang Hadir (Termasuk Opsi Lainnya) --}}
                {{-- ======================================================== --}}
                <div class="bg-light rounded mb-4 p-3 d-flex align-items-start gap-2 text-sm flex-column">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span>Orang yang hadir:</span>
                        <select class="form-select w-auto" name="nama_hadir" id="select_nama_hadir">
                            <option value="">Pilih Nama</option>
                            {{-- PERBAIKAN: data-jabatan hanya sebagai nilai default/placeholder --}}
                            <option value="lainnya" data-jabatan="Lainnya">Lainnya (Isi Manual)</option>
                        </select>
                        <span>Jabatan:</span>
                        <input type="text" class="form-control w-auto" name="jabatan_hadir" id="jabatan_hadir_input"
                            placeholder="Jabatan" readonly>
                    </div>
                    {{-- Input manual untuk Pedega/Lainnya --}}
                    <input type="text" class="form-control w-auto mt-2" name="nama_hadir_manual" id="nama_hadir_manual"
                        placeholder="Tuliskan Nama Pedega / Yang Hadir" style="display: none;">
                </div>
                {{-- ======================================================== --}}

                {{-- ======================================================== --}}
                {{-- 2. Operasional --}}
                {{-- ======================================================== --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><b>2. Operasional</b></h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary toggle-edit-btn"
                        data-target="#operasional-data">
                        <i class="bi bi-pencil-square me-1"></i> Ubah Data
                    </button>
                </div>
                <div id="operasional-data" class="editable-section">
                    <table class="table table-bordered align-middle mb-4">
                        <tbody>
                            <tr>
                                <td>Nama Tambak <br><input type="text" name="name_of_farm" class="form-control" readonly>
                                </td>
                                <td>Desa <br><input type="text" name="village" class="form-control" readonly></td>
                                <td>Kecamatan <br><input type="text" name="subdistrict" class="form-control" readonly>
                                </td>
                            </tr>
                            <tr class="table-light text-center">
                                <th>Nama</th>
                                <th>Awal Budidaya</th>
                                <th>Kemampuan Baca Tulis</th>
                            </tr>
                            <tr>
                                <td>Pemilik / Pengelola<br><input type="text" name="name_of_farmer"
                                        class="form-control" readonly></td>
                                <td><input type="date" name="awal_budidaya_pemilik" class="form-control" readonly>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_pemilik" value="bisa" id="bisa_pemilik"
                                            disabled><label class="form-check-label" for="bisa_pemilik">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_pemilik" value="tidak" id="tidak_pemilik"
                                            disabled><label class="form-check-label" for="tidak_pemilik">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Asisten Petani<br><input type="text" name="assistant_of_farmer"
                                        class="form-control" readonly></td>
                                <td><input type="date" name="awal_budidaya_asisten" class="form-control" readonly>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_asisten" value="bisa" id="bisa_asisten"
                                            disabled><label class="form-check-label" for="bisa_asisten">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_asisten" value="tidak" id="tidak_asisten"
                                            disabled><label class="form-check-label" for="tidak_asisten">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Penjaga Tambak<br><input type="text" name="name_of_caretaker" class="form-control"
                                        readonly></td>
                                <td><input type="date" name="awal_budidaya_penjaga" class="form-control" readonly>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_penjaga" value="bisa" id="bisa_penjaga"
                                            disabled><label class="form-check-label" for="bisa_penjaga">Bisa</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input"
                                            type="radio" name="baca_tulis_penjaga" value="tidak" id="tidak_penjaga"
                                            disabled><label class="form-check-label" for="tidak_penjaga">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- ======================================================== --}}
                {{-- 3. Data Lahan & Pengolahan --}}
                {{-- ======================================================== --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><b>3. Data Lahan & Pengolahan</b></h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary toggle-edit-btn"
                        data-target="#lahan-data">
                        <i class="bi bi-pencil-square me-1"></i> Ubah Data
                    </button>
                </div>
                <div id="lahan-data" class="editable-section">
                    <table class="table table-bordered align-middle mb-4">
                        <tbody>
                            <tr class="table-secondary text-center">
                                <th style="width:40%">Data Lahan</th>
                                <th colspan="2" style="width:60%">Sistem Pengolahan Lahan</th>
                            </tr>
                            <tr>
                                <td valign="top">
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="total_luas" disabled><label
                                            class="form-check-label">Total Luas</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="total_luas" readonly> Ha
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="luas_efektif" disabled><label
                                            class="form-check-label">Luas Efektif</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="luas_efektif" readonly> Ha
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="jumlah_petakan" disabled><label
                                            class="form-check-label">Jumlah Petakan</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="jumlah_petakan" readonly>
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="petakan_pembagi" disabled><label
                                            class="form-check-label">Petakan Pembagi</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="petakan_pembagi" readonly>
                                    </div>
                                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="tandon" disabled><label
                                            class="form-check-label">Tandon</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="tandon_ket" readonly>
                                    </div>
                                    <div class="form-check"><input type="checkbox" class="form-check-input"
                                            name="data_lahan[]" value="lainnya" disabled><label
                                            class="form-check-label">Lainnya</label><input type="text"
                                            class="form-control d-inline-block w-50 ms-2" name="lainnya_ket" readonly>
                                    </div>
                                </td>
                                <td colspan="2" valign="top">
                                    <div class="form-check form-check-inline"><input type="radio"
                                            class="form-check-input" name="status_lahan" value="Milik Pribadi"
                                            disabled><label class="form-check-label">Milik Pribadi</label></div>
                                    <div class="form-check form-check-inline"><input type="radio"
                                            class="form-check-input" name="status_lahan" value="Kolektif" disabled><label
                                            class="form-check-label">Kolektif/Kerjasama</label></div>
                                    <div class="form-check form-check-inline"><input type="radio"
                                            class="form-check-input" name="status_lahan" value="Perusahaan"
                                            disabled><label class="form-check-label">Perusahaan</label></div>
                                    <div id="sewaWrapper" class="form-check mt-2" style="display:none;"><input
                                            type="checkbox" class="form-check-input" name="sewa" value="1"
                                            disabled><label class="form-check-label">Sewa dari</label><input
                                            type="date" class="form-control d-inline-block w-25 ms-2" name="sewa_dari"
                                            readonly><span class="ms-2">Masa sewa sampai</span><input type="date"
                                            class="form-control d-inline-block w-25 ms-2" name="sewa_sampai" readonly>
                                    </div>
                                    <div class="mt-3"><label class="form-label">Legalitas Lahan</label>
                                        <textarea class="form-control" name="legalitas_lahan" rows="2" readonly></textarea>
                                    </div>
                                    <div class="mt-3"><label class="form-label">Jenis Ijin yang dimiliki</label><input
                                            type="text" class="form-control" name="jenis_ijin" readonly></div>
                                    <div class="mt-3"><label class="form-label">Apakah ada pelanggaran hukum terhadap
                                            operasional</label>
                                        <textarea class="form-control" name="pelanggaran" rows="2" readonly></textarea>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- ======================================================== --}}
                {{-- 4. Tebar Benih & Panen --}}
                {{-- ======================================================== --}}
                <h5 class="mb-3"><b>4. Tebar Benih & Panen</b></h5>
                <strong>● Tebar Benih</strong>
                <div class="ms-3 mt-2">
                    ➤ <strong>Windu (Shrimp)</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-2">
                            <thead class="text-center table-light">
                                <tr>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th style="width: 20%;">Tipe & Umur (hari)</th>
                                    <th>Jumlah Tebar</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th style="width: 18%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="windu-tbody">
                                {{-- Loop ini adalah basis untuk 'template-row' --}}
                                @for ($i = 0; $i < 3; $i++)
                                    <tr>
                                        <td><input type="date" name="windu_data[{{ $i }}][tanggal]"
                                                class="form-control"></td>
                                        <td>
                                            <div class="form-check"><input type="checkbox" class="form-check-input"
                                                    name="windu_data[{{ $i }}][tipe_benur]"
                                                    onchange="toggleNextInput(this)"><label class="form-check-label">Benur
                                                    (PL):</label></div>
                                            <input type="number" class="form-control form-control-sm mt-1"
                                                name="windu_data[{{ $i }}][umur_benur]" placeholder="Umur"
                                                style="display: none;">

                                            <div class="form-check mt-2"><input type="checkbox" class="form-check-input"
                                                    name="windu_data[{{ $i }}][tipe_gl]"
                                                    onchange="toggleNextInput(this)"><label
                                                    class="form-check-label">Gelondongan (GL):</label></div>
                                            <input type="number" class="form-control form-control-sm mt-1"
                                                name="windu_data[{{ $i }}][umur_gl]" placeholder="Umur"
                                                style="display: none;">
                                        </td>
                                        <td><input type="number" name="windu_data[{{ $i }}][jumlah_tebar]"
                                                class="form-control"></td>
                                        <td><input type="text" name="windu_data[{{ $i }}][kedokan]"
                                                class="form-control"></td>
                                        <td><input type="text" name="windu_data[{{ $i }}][beli_dari]"
                                                class="form-control"></td>
                                        <td>
                                            @foreach (['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal'] as $ket)
                                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                                        value="{{ $ket }}"
                                                        name="windu_data[{{ $i }}][keterangan][]"><label
                                                        class="form-check-label">{{ ucfirst($ket) }}</label></div>
                                            @endforeach
                                        </td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i
                                                    class="bi bi-trash"></i></button></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row"
                        data-target="#windu-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>

                    {{-- [PERMINTAAN 2]: Menambahkan blok Upload Foto di sini --}}
                    <div class="mt-3 p-3 border rounded">
                        <div class="row g-3">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-check">
                                    <input class="form-check-input toggle-detail-trigger" type="checkbox" name="windu_catatan_penebaran"
                                        value="ya" id="catatan_penebaran">
                                    <label class="form-check-label" for="catatan_penebaran">
                                        Catatan penebaran
                                    </label>
                                </div>
                                {{-- INPUT BARU --}}
                                <input type="text" class="form-control form-control-sm mt-2 detail-input"
                                    name="windu_catatan_penebaran_ket" placeholder="Keterangan Catatan"
                                    style="display: none;">
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-check">
                                    <input class="form-check-input toggle-detail-trigger" type="checkbox" name="windu_nota_pembelian"
                                        value="ya" id="nota_pembelian">
                                    <label class="form-check-label" for="nota_pembelian">
                                        Nota pembelian
                                    </label>
                                </div>
                                {{-- INPUT BARU --}}
                                <input type="text" class="form-control form-control-sm mt-2 detail-input"
                                    name="windu_nota_pembelian_ket" placeholder="Keterangan Nota"
                                    style="display: none;">
                            </div>
                            <div class="col-12">
                                <label class="form-label mb-1">Asal udang yang ditebar berasal dari pembenihan yang
                                    disetujui:</label>
                                <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="windu_asal_disetujui"
                                            id="windu_asal_ya" value="ya">
                                        <label class="form-check-label" for="windu_asal_ya">Ya</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="windu_asal_disetujui"
                                            id="windu_asal_tidak" value="tidak">
                                        <label class="form-check-label" for="windu_asal_tidak">Tidak</label>
                                    </div>
                                    <div class="form-check mb-0 d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="radio" name="windu_asal_disetujui"
                                            id="windu_asal_nama" value="nama_kode">
                                        <label class="form-check-label" for="windu_asal_nama">Nama/kode:</label>
                                        <input type="text" name="windu_asal_nama_kode"
                                            class="form-control form-control-sm" style="width: 150px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <small class="d-block mt-3"><i>(Opsional: Lampirkan foto catatan penebaran atau nota
                                pembelian)</i></small>
                        <div class="photo-upload-area mt-2" id="photo-area-windu" data-name="foto_windu">
                            <div class="photo-upload-slot add-photo-btn"><i class="bi bi-plus-lg"></i></div>
                        </div>
                    </div>
                </div>

                <div class="ms-3 mt-3">
                    ➤ <strong>Bandeng (Milkfish)</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-2">
                            <thead class="text-center table-light">
                                <tr>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th style="width: 20%;">Tipe</th>
                                    <th>Jumlah Tebar</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th style="width: 18%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bandeng-tbody">
                                @for ($i = 0; $i < 3; $i++)
                                    <tr>
                                        <td><input type="date" name="bandeng_data[{{ $i }}][tanggal]"
                                                class="form-control"></td>
                                        <td>
                                            <div class="form-check"><input class="form-check-input" type="radio"
                                                    value="nener" name="bandeng_data[{{ $i }}][tipe]"><label
                                                    class="form-check-label">Nener</label></div>
                                            <div class="form-check"><input class="form-check-input" type="radio"
                                                    value="gelondongan"
                                                    name="bandeng_data[{{ $i }}][tipe]"><label
                                                    class="form-check-label">Gelondongan</label></div>
                                        </td>
                                        <td><input type="number" name="bandeng_data[{{ $i }}][jumlah_tebar]"
                                                class="form-control"></td>
                                        <td><input type="text" name="bandeng_data[{{ $i }}][kedokan]"
                                                class="form-control"></td>
                                        <td><input type="text" name="bandeng_data[{{ $i }}][beli_dari]"
                                                class="form-control"></td>
                                        <td>
                                            @foreach (['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal'] as $ket)
                                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                                        value="{{ $ket }}"
                                                        name="bandeng_data[{{ $i }}][keterangan][]"><label
                                                        class="form-check-label">{{ ucfirst($ket) }}</label></div>
                                            @endforeach
                                        </td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i
                                                    class="bi bi-trash"></i></button></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row"
                        data-target="#bandeng-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>

                <div class="ms-3 mt-3">
                    ➤ <strong>Spesies Lainnya</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-2">
                            <thead class="text-center table-light">
                                <tr>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th>Spesies</th>
                                    <th>Jumlah Tebar</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th style="width: 18%;">Keterangan</th>
                                    <th style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="lainnya-tbody">
                                @for ($i = 0; $i < 3; $i++)
                                    <tr>
                                        <td><input type="date" name="lainnya_data[{{ $i }}][tanggal]"
                                                class="form-control"></td>
                                        <td><input type="text" name="lainnya_data[{{ $i }}][spesies]"
                                                class="form-control"></td>
                                        <td><input type="number" name="lainnya_data[{{ $i }}][jumlah_tebar]"
                                                class="form-control"></td>
                                        <td><input type="text" name="lainnya_data[{{ $i }}][kedokan]"
                                                class="form-control"></td>
                                        <td><input type="text" name="lainnya_data[{{ $i }}][beli_dari]"
                                                class="form-control"></td>
                                        <td>
                                            @foreach (['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal'] as $ket)
                                                <div class="form-check"><input class="form-check-input" type="checkbox"
                                                        value="{{ $ket }}"
                                                        name="lainnya_data[{{ $i }}][keterangan][]"><label
                                                        class="form-check-label">{{ ucfirst($ket) }}</label></div>
                                            @endforeach
                                        </td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i
                                                    class="bi bi-trash"></i></button></td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row"
                        data-target="#lainnya-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>

                {{-- Bagian Panen --}}
                <div style="margin-left: 20px; margin-top: 10px;">
                    <strong>● Panen</strong>
                </div>
                <div class="px-4">
                    <table class="table table-bordered align-middle mt-2">
                        <tr>
                            <td style="width: 50%; vertical-align: top;">
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="pasca_panen" value="ya">
                                    <label class="form-check-label">Penanganan pasca panen (jelaskan):</label>
                                </div>
                                <textarea name="penanganan_pasca_panen" class="form-control" rows="2"
                                    placeholder="Contoh: disortir, dimasukkan ke cold box + es"></textarea>

                                <div class="form-check mt-3">
                                    <input type="checkbox" class="form-check-input" name="pencatatan_hasil"
                                        value="ya">
                                    <label class="form-check-label">Apakah ada pencatatan hasil panen:</label>
                                </div>
                                <input type="text" name="pencatatan_hasil_text" class="form-control mt-2"
                                    placeholder="Tuliskan hasil panen">
                            </td>
                            <td style="width: 50%; vertical-align: top;">
                                <label class="fw-bold">Cara panen yang pernah dilakukan (sebutkan):</label>
                                <textarea name="cara_panen_lain" class="form-control mt-2" rows="4"
                                    placeholder="Contoh: panen total, panen parsial, pakai jaring dll"></textarea>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" id="btnNext" class="btn btn-primary"><i
                            class="bi bi-arrow-right-circle me-1"></i> Lanjut & Simpan Draft</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- CSS Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            padding-top: 5px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .readonly-row {
            background-color: #e9ecef;
            opacity: 0.8;
            cursor: not-allowed;
        }

        .readonly-row input,
        .readonly-row .btn,
        .readonly-row .form-check-input {
            pointer-events: none;
        }

        .editable-section.editing-active {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: .25rem;
            padding: 1rem;
        }

        /* [PERUBAHAN CSS]: Menggunakan styling yg lebih baik untuk input readonly & upload foto */
        input[readonly]:not([type="radio"]):not([type="checkbox"]):not([name="jabatan_hadir"]),
        textarea[readonly],
        select[readonly] {
            background-color: #f8f9fa;
            /* Warna lebih terang */
            color: #212529;
            /* Teks lebih jelas */
            cursor: default;
            border-style: dashed;
            /* Menandakan ini data master */
        }

        /* === PERBAIKAN CSS JABATAN === */
        /* Styling untuk Jabatan yang dikunci secara dinamis oleh JS */
        .jabatan-locked {
            background-color: #f8f9fa !important;
            /* Warna master */
            border-style: dashed !important;
            color: #212529 !important;
            cursor: default !important;
        }

        /* [PERMINTAAN 2]: CSS untuk Upload Foto */
        .photo-upload-area {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .photo-upload-slot {
            width: 100px;
            height: 100px;
            border: 2px dashed #ccc;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .photo-upload-slot.add-photo-btn {
            font-size: 2.5rem;
            color: #aaa;
        }

        .photo-upload-slot.add-photo-btn:hover {
            background-color: #f8f9fa;
            color: #888;
        }

        .photo-upload-slot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-upload-slot .remove-photo-btn {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 24px;
            height: 24px;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            line-height: 1;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .photo-upload-slot:hover .remove-photo-btn {
            opacity: 1;
        }
    </style>

    {{-- JQuery & Select2 JS --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- Pustaka SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Pustaka IndexedDB diasumsikan sudah dimuat di layout utama (app.blade.php) --}}

    <script>
        $(document).ready(function() {
            const form = $('#form-inspeksi-step1');
            const pondIdentifierSelect = $('#pond_identifier');
            const storeName = 'drafts_inspeksi';
            const selectHadir = $('#select_nama_hadir'); // Definisikan di sini
            const manualInput = $('#nama_hadir_manual'); // Definisikan di sini
            const jabatanInput = $('#jabatan_hadir_input'); // Definisikan di sini

            pondIdentifierSelect.select2({
                placeholder: "Pilih atau Cari Tambak",
                allowClear: true,
                width: '100%'
            });

            // ========================================================
            // FUNGSI UTAMA (VERSI 4.1 - FINAL)
            // ========================================================
            async function loadPondData(identifier) {
                if (!identifier) {
                    resetFullForm();
                    return;
                }

                // [PERBAIKAN V4.0 - BAGIAN 1]
                // Hanya nonaktifkan pemilih, BUKAN seluruh form.
                pondIdentifierSelect.prop('disabled', true);

                // 1. Ambil Data Master
                let masterData;
                try {
                    const result = await $.ajax({
                        url: `{{ route('inspeksi.getPondDetails') }}`,
                        type: 'GET',
                        data: {
                            identifier
                        }
                    });
                    if (result.success && result.data) {
                        masterData = result.data;
                        await idbInspeksi.saveData('master_tambak', identifier, masterData);
                    } else {
                        throw new Error("Data tidak ditemukan di server.");
                    }
                } catch (error) {
                    const cachedMaster = await idbInspeksi.restoreData('master_tambak', identifier);
                    if (cachedMaster) masterData = cachedMaster;
                    else Swal.fire('Error',
                        'Gagal memuat detail tambak. Tidak ada koneksi dan tidak ada data cache.', 'error');
                }

                // 2. Ambil Data Draft
                const draftData = await idbInspeksi.restoreData(storeName, identifier);

                // 3. Populasi Form
                if (masterData && masterData.id) {
                    $('#id_pond').val(masterData.id);
                } else {
                    const opt = pondIdentifierSelect.find(`option[value="${identifier}"]`);
                    const pid = opt.data('pond-id');
                    if (pid) $('#id_pond').val(pid);
                    else $('#id_pond').val('');
                }

                // Memanggil populateFullForm versi V4
                populateFullForm(masterData, draftData);

                // 4. Kembalikan state

                // [PERBAIKAN V4.0 - BAGIAN 2]
                $('.editable-section:not(.editing-active)').find(
                    'input[type=radio], input[type=checkbox], select').prop('disabled', true);
                $('.editable-section:not(.editing-active)').find('input[type=text], input[type=date], textarea')
                    .prop('readonly', true);

                $('input[name="name_of_farm"], input[name="village"], input[name="subdistrict"]').prop(
                    'disabled', false).prop('readonly', true);

                // Kunci field yang PASTI readonly + Kunci Jabatan default
                $('input[name="nama_inspektur"], input[name="nama_petani_utama"], input[name="kode_inspeksi"]')
                    .prop('readonly', true);
                jabatanInput.prop('readonly', true).addClass('jabatan-locked');

                // Aktifkan kembali pemilih
                pondIdentifierSelect.prop('disabled', false);
                document.dispatchEvent(new CustomEvent('draftIdCreated', {
                    detail: {
                        draftId: identifier
                    }
                }));
            }

            // ========================================================
            //  Inisialisasi Halaman
            // ========================================================
            (async function initializePage() {
                if (typeof idbInspeksi === 'undefined') return console.error(
                    "Pustaka idb-inspeksi.js tidak ditemukan.");
                await idbInspeksi.init(['drafts_inspeksi', 'master_tambak']);

                // Simpan template dari baris pertama
                $('tbody[id$="-tbody"]').each(function() {
                    $(this).data('template-row', $(this).find('tr:first').prop('outerHTML'));
                });

                // Kosongkan tabel saat load, agar diisi oleh populateFullForm
                $('tbody[id$="-tbody"]').empty();

                const draftIdFromUrl = new URLSearchParams(window.location.search).get('draft_id');
                if (draftIdFromUrl) {
                    if ($(`#pond_identifier option[value="${draftIdFromUrl}"]`).length) {
                        pondIdentifierSelect.val(draftIdFromUrl).trigger('change.select2');
                        await loadPondData(draftIdFromUrl);
                    } else {
                        resetFullForm();
                    }
                } else {
                    resetFullForm();
                }

                setupAutoSave();
            })();

            // ========================================================
            //  Event Listeners
            // ========================================================
            pondIdentifierSelect.on('change', function() {
                const selectedId = $(this).val();
                if (selectedId) {
                    loadPondData(selectedId);
                } else {
                    resetFullForm();
                }
            });

            // PERBAIKAN: Listener untuk Jabatan Otomatis + Opsi Lainnya
            form.on('change', '#select_nama_hadir', function() {
                const selectedOption = $(this).find('option:selected');
                const nama_hadir = $(this).val();
                const jabatan = selectedOption.data('jabatan') || '';

                // Logika menampilkan input manual
                if (nama_hadir === 'lainnya') {
                    manualInput.show().val(''); // Tampilkan dan kosongkan
                    manualInput.prop('required', true);

                    // BUKA KUNCI Jabatan dan isi default/kosong
                    jabatanInput.prop('readonly', false).removeClass('jabatan-locked').val('');
                    jabatanInput.focus();

                } else {
                    manualInput.hide().val(''); // Sembunyikan input manual
                    manualInput.prop('required', false);

                    // KUNCI Jabatan dan isi nilainya otomatis dari data-jabatan
                    jabatanInput.val(jabatan);
                    jabatanInput.prop('readonly', true).addClass('jabatan-locked');
                }
            });

            // ========================================================
            // PERBAIKAN: Listener untuk Checkbox Detail Penebaran
            // ========================================================
            form.on('change', '.toggle-detail-trigger', function() {
                toggleDetailInput(this);
            });

            $('#btnNext').on('click', async function() {
                const validationErrors = validateStep1();
                if (validationErrors.length > 0) {
                    let errorHtml = '<ul class="text-start mb-0">';
                    validationErrors.forEach(err => {
                        errorHtml += `<li class="mb-1">${err}</li>`;
                    });
                    errorHtml += '</ul>';
                    Swal.fire({
                        icon: 'error',
                        title: 'Form Belum Lengkap!',
                        html: errorHtml,
                        confirmButtonText: 'Baik, saya lengkapi'
                    });
                    return;
                }
                const draftId = getDraftId();
                if (!draftId) return Swal.fire('Error', 'Harap pilih Tambak terlebih dahulu.', 'error');

                try {
                    let obj = getCleanFormDataObject();
                    obj.step1_completed = true;
                    await idbInspeksi.updateData(storeName, draftId, obj);
                    window.location.href =
                        `{{ route('inspeksi.step2.create') }}?draft_id=${encodeURIComponent(draftId)}`;
                } catch (err) {
                    console.error('Gagal menyimpan draft:', err);
                    Swal.fire('Error', 'Gagal menyimpan draft.', 'error');
                }
            });

            // Listener untuk checkbox Tipe Benur
            form.on('change', 'input[name*="[tipe_benur]"], input[name*="[tipe_gl]"]', function() {
                toggleNextInput(this);
            });

            $('.btn-add-row').on('click', function() {
                const $tbody = $($(this).data('target'));
                const $newRow = $($tbody.data('template-row')).clone(true);
                $newRow.removeClass('readonly-row');
                $newRow.find('input[type="text"], input[type="date"], input[type="number"], textarea').val(
                    '');
                $newRow.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);
                $newRow.find('input[name*="[umur_benur]"], input[name*="[umur_gl]"]').hide();
                $tbody.append($newRow);
                reindexRows($tbody);
            });

            form.on('click', '.btn-delete-row', function() {
                const $row = $(this).closest('tr');
                if ($row.hasClass('readonly-row')) return;
                const $tbody = $row.closest('tbody');
                if ($tbody.find('tr:not(.readonly-row)').length > 1) {
                    $row.remove();
                } else {
                    $row.find('input[type="text"], input[type="date"], input[type="number"], textarea').val(
                        '');
                    $row.find('input[type="checkbox"], input[type="radio"]').prop('checked', false);
                    $row.find('input[name*="[umur_benur]"], input[name*="[umur_gl]"]').hide();
                }
                reindexRows($tbody);
            });

            // Listener Tombol 'Ubah Data'
            $('.toggle-edit-btn').on('click', function() {
                const targetSelector = $(this).data('target');
                const $targetSection = $(targetSelector);
                const isEditing = $targetSection.hasClass('editing-active');

                if (isEditing) {
                    // Kunci Lagi
                    $targetSection.find('input, textarea, select').not(
                        '[name="name_of_farm"], [name="village"], [name="subdistrict"]').prop(
                        'readonly', true);
                    $targetSection.find('input[type=radio], input[type=checkbox], select').prop('disabled',
                        true);
                    $targetSection.removeClass('editing-active');
                    $(this).html('<i class="bi bi-pencil-square me-1"></i> Ubah Data').removeClass(
                        'btn-secondary').addClass('btn-outline-secondary');
                } else {
                    // Buka Kunci
                    $targetSection.find('input, textarea, select').prop('readonly', false).prop('disabled',
                        false);
                    $targetSection.find(
                            'input[name="name_of_farm"], input[name="village"], input[name="subdistrict"]')
                        .prop('readonly', true); // 3 field master tetap readonly
                    $targetSection.addClass('editing-active');
                    $(this).html('<i class="bi bi-lock-fill me-1"></i> Kunci Data').removeClass(
                        'btn-outline-secondary').addClass('btn-secondary');
                }
                // Logika sewa wrapper
                if (targetSelector === '#lahan-data') {
                    const statusLahan = $targetSection.find('input[name="status_lahan"]:checked').val();
                    if (statusLahan && statusLahan !== 'Milik Pribadi') {
                        $('#sewaWrapper').show();
                    } else {
                        $('#sewaWrapper').hide();
                    }
                }
            });

            // ========================================================
            //  Fungsi Upload Foto
            // ========================================================
            function createPhotoPreview(base64, name, container) {
                const previewHtml = `
                    <div class="photo-upload-slot">
                        <input type="hidden" name="${name}[]" value="${base64}">
                        <img src="${base64}" alt="Preview">
                        <button type="button" class="remove-photo-btn" aria-label="Hapus foto">&times;</button>
                    </div>
                `;
                $(container).find('.add-photo-btn').before(previewHtml);
            }

            function restorePhotos(draftData) {
                $('.photo-upload-area').each(function() {
                    const container = this;
                    const name = $(container).data('name');
                    let rawPhotos = draftData[`${name}[]`] || draftData[name];
                    let photos = [];
                    if (rawPhotos) {
                        photos = Array.isArray(rawPhotos) ? rawPhotos : [rawPhotos];
                    }
                    $(container).find('.photo-upload-slot:not(.add-photo-btn)').remove();
                    if (photos.length > 0) {
                        photos.forEach(base64 => {
                            if (base64) {
                                createPhotoPreview(base64, name, container);
                            }
                        });
                    }
                });
            }

            form.on('click', '.add-photo-btn', function() {
                const area = $(this).closest('.photo-upload-area');
                const fileInput = $('<input type="file" accept="image/*" multiple style="display: none;">');
                fileInput.click();
                fileInput.on('change', function(event) {
                    const files = event.target.files;
                    if (!files || files.length === 0) return;
                    for (const file of files) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const base64 = e.target.result;
                            const name = area.data('name');
                            createPhotoPreview(base64, name, area);
                            form.trigger('input');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });

            form.on('click', '.remove-photo-btn', function() {
                $(this).closest('.photo-upload-slot').remove();
                form.trigger('input');
            });


            // ========================================================
            //  Fungsi-Fungsi Pembantu
            // ========================================================
            const getDraftId = () => pondIdentifierSelect.val() || null;

            function setupAutoSave() {
                if (typeof idbInspeksi !== 'undefined') {
                    let saveTimer;
                    form.on('input change', () => {
                        clearTimeout(saveTimer);
                        saveTimer = setTimeout(async () => {
                            const id = getDraftId();
                            if (id) {
                                let data = getCleanFormDataObject();
                                await idbInspeksi.updateData(storeName, id, data);
                            }
                        }, 500);
                    });
                }
            }

            function reindexRows(tbody) {
                $(tbody).find('tr').each(function(rowIndex) {
                    $(this).find('[name]').each(function() {
                        const currentName = $(this).attr('name');
                        if (currentName) $(this).attr('name', currentName.replace(/\[\d+\]/g,
                            `[${rowIndex}]`));
                    });
                });
            }

            function toggleNextInput(checkbox) {
                const inputUmur = checkbox.closest('.form-check')?.nextElementSibling;
                if (inputUmur && inputUmur.tagName === 'INPUT') {
                    inputUmur.style.display = checkbox.checked ? 'block' : 'none';
                    if (!checkbox.checked) inputUmur.value = '';
                }
            }

            // FUNGSI BARU UNTUK INPUT DETAIL (Catatan/Nota)
            function toggleDetailInput(checkbox) {
                // Ambil input teks yang berada tepat setelah input checkbox (saat ini strukturnya sejajar)
                const $detailInput = $(checkbox).closest('.form-check').next('.detail-input');

                if ($detailInput.length) {
                    if (checkbox.checked) {
                        $detailInput.show();
                    } else {
                        $detailInput.hide().val(''); // Sembunyikan dan kosongkan nilainya
                    }
                }
            }


            // Fungsi reset saat tidak ada tambak dipilih
            function resetFullForm() {
                const selectedPond = pondIdentifierSelect.val();
                form[0].reset();
                pondIdentifierSelect.val(selectedPond).trigger('change.select2');
                // PERBAIKAN: Reset daftar hadir dengan opsi manual
                selectHadir.empty().append(
                    '<option value="">Pilih Nama</option><option value="lainnya" data-jabatan="Lainnya">Lainnya (Isi Manual)</option>'
                    );
                manualInput.hide().val(''); // PERBAIKAN: Sembunyikan input manual
                jabatanInput.prop('readonly', true).addClass('jabatan-locked').val(''); // PERBAIKAN: Kunci jabatan
                $('.editable-section').removeClass('editing-active').find('input, textarea, select').prop(
                    'readonly', true).prop('disabled', true);
                $('.toggle-edit-btn').html('<i class="bi bi-pencil-square me-1"></i> Ubah Data').removeClass(
                    'btn-secondary').addClass('btn-outline-secondary');

                $('.photo-upload-slot:not(.add-photo-btn)').remove();
                $('#sewaWrapper').hide();

                $('tbody[id$="-tbody"]').each(function() {
                    const $tbody = $(this);
                    $tbody.empty(); // Kosongkan dulu
                    for (let i = 0; i < 3; i++) {
                        if ($tbody.data('template-row')) {
                            const $newRow = $($tbody.data('template-row')).clone(true);
                            $newRow.removeClass('readonly-row');
                            $newRow.find(
                                'input[type="text"], input[type="date"], input[type="number"], textarea'
                                ).val('');
                            $newRow.find('input[type="checkbox"], input[type="radio"]').prop('checked',
                                false);
                            $newRow.find('input[name*="[umur_benur]"], input[name*="[umur_gl]"]').hide();
                            $tbody.append($newRow);
                        }
                    }
                    reindexRows($tbody);
                });

                // PERBAIKAN: Panggil toggle untuk detail input saat reset
                $('.toggle-detail-trigger').each(function() {
                    toggleDetailInput(this);
                });
            }

            // =================================================================
            // FUNGSI PENGISIAN FORM UTAMA (VERSI 4.1 - FINAL)
            // =================================================================
            function populateFullForm(masterData, draftData) {

                // [PERBAIKAN V4.0 - BAGIAN 3]
                const selectedPond = pondIdentifierSelect.val();

                $('.editable-section').each(function() {
                    const $section = $(this);
                    $section.removeClass('editing-active');
                    $(`.toggle-edit-btn[data-target="#${$section.attr('id')}"]`)
                        .html('<i class="bi bi-pencil-square me-1"></i> Ubah Data')
                        .removeClass('btn-secondary').addClass('btn-outline-secondary');
                });
                $('#sewaWrapper').hide();
                form[0].reset();
                pondIdentifierSelect.val(selectedPond).trigger('change.select2');

                $('tbody[id$="-tbody"]').empty();
                $('.photo-upload-slot:not(.add-photo-btn)').remove();
                // PERBAIKAN: Reset daftar hadir dengan opsi manual
                selectHadir.empty().append(
                    '<option value="">Pilih Nama</option><option value="lainnya" data-jabatan="Lainnya">Lainnya (Isi Manual)</option>'
                    );
                manualInput.hide().val('');
                jabatanInput.prop('readonly', true).addClass('jabatan-locked').val('');
                // --- Akhir Perbaikan V4.0 ---


                // Helper pengisi data (sudah benar, tidak memicu autosave)
                const fillWithDraftPriority = (selector, masterVal, draftVal) => {
                    const value = (draftVal !== undefined && draftVal !== null && draftVal !== "") ? draftVal :
                        masterVal;
                    if (value != null) {
                        form.find(selector).val(value);
                    }
                };
                const fillRadioWithDraftPriority = (name, masterVal, draftVal) => {
                    const value = (draftVal !== undefined && draftVal !== null) ? draftVal : masterVal;
                    if (value) {
                        form.find(`input[name="${name}"][value="${value}"]`).prop('checked', true);
                    }
                };

                // Tahap 1: Isi data master & draf secara bersamaan
                if (masterData) {
                    const farmer = masterData.farmer || {};
                    const d = draftData || {}; // Buat objek draf kosong jika null

                    fillWithDraftPriority('#nama_petani_utama', farmer.name_of_farmer, null);
                    fillWithDraftPriority('input[name="status_awal"]', masterData.registered_by_initials, d
                        .status_awal);
                    fillWithDraftPriority('input[name="model_inspeksi"]', null, d.model_inspeksi);

                    // Mengisi Operasional
                    fillWithDraftPriority('input[name="name_of_farm"]', masterData.name_of_farm, d.name_of_farm);
                    fillWithDraftPriority('input[name="village"]', masterData.village?.village_name, d.village);
                    fillWithDraftPriority('input[name="subdistrict"]', masterData.subdistrict?.subdistrict_name, d
                        .subdistrict);

                    fillWithDraftPriority('input[name="name_of_farmer"]', farmer.name_of_farmer, d.name_of_farmer);
                    fillWithDraftPriority('input[name="awal_budidaya_pemilik"]', farmer.start_of_cultivation_owner,
                        d.awal_budidaya_pemilik);
                    fillRadioWithDraftPriority('baca_tulis_pemilik', farmer.literacy_owner, d.baca_tulis_pemilik);

                    fillWithDraftPriority('input[name="assistant_of_farmer"]', farmer.assistant_of_farmer, d
                        .assistant_of_farmer);
                    fillWithDraftPriority('input[name="awal_budidaya_asisten"]', farmer
                        .start_of_cultivation_assistant, d.awal_budidaya_asisten);
                    fillRadioWithDraftPriority('baca_tulis_asisten', farmer.literacy_assistant, d
                        .baca_tulis_asisten);

                    fillWithDraftPriority('input[name="name_of_caretaker"]', farmer.name_of_caretaker, d
                        .name_of_caretaker);
                    fillWithDraftPriority('input[name="awal_budidaya_penjaga"]', farmer
                        .start_of_cultivation_caretaker, d.awal_budidaya_penjaga);
                    fillRadioWithDraftPriority('baca_tulis_penjaga', farmer.literacy_caretaker, d
                        .baca_tulis_penjaga);

                    // Mengisi Lahan
                    fillWithDraftPriority('input[name="total_luas"]', masterData.total_area, d.total_luas);
                    fillWithDraftPriority('input[name="luas_efektif"]', masterData.effective_area, d.luas_efektif);
                    fillWithDraftPriority('input[name="jumlah_petakan"]', masterData.number_of_plots, d
                        .jumlah_petakan);
                    fillWithDraftPriority('input[name="petakan_pembagi"]', masterData.petakan_pembagi, d
                        .petakan_pembagi);
                    fillWithDraftPriority('textarea[name="legalitas_lahan"]', masterData.land_legality, d
                        .legalitas_lahan);
                    fillWithDraftPriority('input[name="jenis_ijin"]', masterData.jenis_ijin, d.jenis_ijin);
                    fillWithDraftPriority('textarea[name="pelanggaran"]', masterData.pelanggaran, d.pelanggaran);
                    fillRadioWithDraftPriority('status_lahan', masterData.legality_of_farm, d.status_lahan);

                    if (form.find('input[name="status_lahan"]:checked').val() !== 'Milik Pribadi') $('#sewaWrapper')
                        .show();

                    // Mengisi Orang Hadir (Master Data)
                    if (farmer.name_of_farmer) selectHadir.append(
                        `<option value="${farmer.name_of_farmer}" data-jabatan="Pemilik / Pengelola">${farmer.name_of_farmer}</option>`
                        );
                    if (farmer.assistant_of_farmer && farmer.assistant_of_farmer.trim() !== '-' && farmer
                        .assistant_of_farmer.trim() !== '') selectHadir.append(
                        `<option value="${farmer.assistant_of_farmer}" data-jabatan="Asisten Petani">${farmer.assistant_of_farmer}</option>`
                        );
                    if (farmer.name_of_caretaker) selectHadir.append(
                        `<option value="${farmer.name_of_caretaker}" data-jabatan="Penjaga Tambak">${farmer.name_of_caretaker}</option>`
                        );

                    // Isi sisa form dari draf (yang tidak ada di master)
                    if (draftData) {
                        fillWithDraftPriority('input[name="tanggal_kunjungan"]', null, d.tanggal_kunjungan);
                        fillWithDraftPriority('input[name="jam_mulai"]', null, d.jam_mulai);
                        fillWithDraftPriority('input[name="jam_selesai"]', null, d.jam_selesai);
                        fillWithDraftPriority('textarea[name="penanganan_pasca_panen"]', null, d
                            .penanganan_pasca_panen);
                        fillWithDraftPriority('input[name="pencatatan_hasil_text"]', null, d.pencatatan_hasil_text);
                        fillWithDraftPriority('textarea[name="cara_panen_lain"]', null, d.cara_panen_lain);

                        // Isi checkbox dari draft
                        if (d.pasca_panen) form.find('input[name="pasca_panen"]').prop('checked', true);
                        if (d.pencatatan_hasil) form.find('input[name="pencatatan_hasil"]').prop('checked', true);
                        if (d.windu_catatan_penebaran) form.find('input[name="windu_catatan_penebaran"]').prop(
                            'checked', true);
                        if (d.windu_nota_pembelian) form.find('input[name="windu_nota_pembelian"]').prop('checked',
                            true);

                        // PERBAIKAN: Isi input detail jika ada di draft
                        fillWithDraftPriority('input[name="windu_catatan_penebaran_ket"]', null, d.windu_catatan_penebaran_ket);
                        fillWithDraftPriority('input[name="windu_nota_pembelian_ket"]', null, d.windu_nota_pembelian_ket);


                        if (d.windu_asal_disetujui) fillRadioWithDraftPriority('windu_asal_disetujui', null, d
                            .windu_asal_disetujui);
                        if (d.windu_asal_nama_kode) fillWithDraftPriority('input[name="windu_asal_nama_kode"]',
                            null, d.windu_asal_nama_kode);


                        // PERBAIKAN: Set 'Orang Hadir' & Jabatan (Draft)
                        if (d.nama_hadir) {
                            if (selectHadir.find(`option[value="${d.nama_hadir}"]`).length) {
                                // 1. Nama hadir adalah salah satu dari master
                                selectHadir.val(d.nama_hadir);
                                const selectedOption = selectHadir.find('option:selected');
                                jabatanInput.val(selectedOption.data('jabatan') || '');
                                jabatanInput.prop('readonly', true).addClass('jabatan-locked');
                                manualInput.hide().val('');
                            } else {
                                // 2. Nama hadir diisi manual (nilai d.nama_hadir bukan di master, kemungkinan dari d.nama_hadir_manual sebelumnya)
                                selectHadir.val('lainnya');
                                manualInput.show().val(d.nama_hadir);
                                jabatanInput.val(d.jabatan_hadir || '');
                                jabatanInput.prop('readonly', false).removeClass('jabatan-locked');
                            }
                        }

                        // Restore Foto
                        if (typeof restorePhotos === 'function') {
                            restorePhotos(d);
                        }
                    }

                    // Tahap 2: Isi RIWAYAT (DINAMIS) dari master
                    const lockAndFillRow = ($tbody, seedData, type) => {
                        if (!seedData || !Object.keys(seedData).length || !seedData.date) return;
                        const $row = $($tbody.data('template-row')).clone(true); // Selalu CLONE
                        if ($row.length === 0) return;
                        $row.addClass('readonly-row').find('input, select, button').prop('disabled', true);
                        $row.find('.btn-delete-row').hide();
                        $row.find('[name$="[tanggal]"]').val(seedData.date);
                        $row.find('[name$="[jumlah_tebar]"]').val(seedData.total_release);
                        $row.find('[name$="[kedokan]"]').val(seedData.number_of_pond);
                        if (type === 'windu') {
                            $row.find('[name$="[beli_dari]"]').val(seedData.name_of_supplier);
                            const stockType = String(seedData.type_of_stock).toLowerCase();
                            if (stockType.includes('benur')) {
                                $row.find('[name$="[tipe_benur]"]').prop('checked', true);
                                $row.find('[name$="[umur_benur]"]').val(seedData.stock_age).show();
                            }
                            if (stockType.includes('gl')) {
                                $row.find('[name$="[tipe_gl]"]').prop('checked', true);
                                $row.find('[name$="[umur_gl]"]').val(seedData.stock_age).show();
                            }
                        } else {
                            $row.find('[name$="[beli_dari]"]').val(seedData.source_of_stock);
                            if (type === 'bandeng' && seedData.type_of_stock) {
                                $row.find(`[name$="[tipe]"][value="${seedData.type_of_stock.toLowerCase()}"]`)
                                    .prop('checked', true);
                            }
                            if (type === 'lainnya') {
                                $row.find('[name$="[spesies]"]').val(seedData.species);
                            }
                        }
                        if (seedData.keterangan_array && Array.isArray(seedData.keterangan_array)) {
                            seedData.keterangan_array.forEach(ketValue => {
                                if (ketValue) $row.find(
                                    `input[name$="[keterangan][]"][value="${ketValue.trim().toLowerCase()}"]`
                                    ).prop('checked', true);
                            });
                        }
                        $tbody.append($row); // APPEND (Tambah) baris riwayat
                    };
                    lockAndFillRow($('#windu-tbody'), masterData.latest_shrimp_seed_spread, 'windu');
                    lockAndFillRow($('#bandeng-tbody'), masterData.latest_milkfish_seed_spread, 'bandeng');
                    lockAndFillRow($('#lainnya-tbody'), masterData.latest_other_species_seed_spread, 'lainnya');
                }

                // Tahap 3: Isi data DRAFT (DINAMIS)
                ['windu', 'bandeng', 'lainnya'].forEach(type => {
                    const dataKey = `${type}_data`;
                    const $tbody = $(`#${type}-tbody`);
                    const templateRow = $tbody.data('template-row');

                    // Support both structured arrays and flattened draft keys (e.g. "windu_data[0][tanggal]")
                    let draftArray = [];
                    if (draftData && draftData[dataKey] && Array.isArray(draftData[dataKey])) {
                        draftArray = draftData[dataKey];
                    } else if (draftData) {
                        // Reconstruct array from flattened keys
                        const rowPattern = new RegExp('^' + type +
                            '_data\\\[(\\d+)\\\]\\\[(.+?)\\\](?:\\\[\\\])?$');
                        Object.keys(draftData).forEach(k => {
                            const m = k.match(rowPattern);
                            if (!m) return;
                            const idx = parseInt(m[1], 10);
                            const field = m[2];
                            draftArray[idx] = draftArray[idx] || {};
                            const val = draftData[k];
                            if (field === 'keterangan') {
                                draftArray[idx].keterangan = draftArray[idx].keterangan || [];
                                if (Array.isArray(val)) draftArray[idx].keterangan = draftArray[idx]
                                    .keterangan.concat(val.filter(v => v !== ''));
                                else if (val !== '') draftArray[idx].keterangan.push(val);
                            } else {
                                draftArray[idx][field] = val;
                            }
                        });
                        draftArray = draftArray.filter(r => r && Object.keys(r).length > 0);
                        if (draftArray.length) console.log(
                            `  📋 Reconstructed ${dataKey} from flattened keys:`, draftArray);
                    }

                    if (draftArray && Array.isArray(draftArray) && draftArray.length > 0) {
                        draftArray.forEach((rowData) => {
                            if (!rowData || (!rowData.tanggal && !rowData.jumlah_tebar && !rowData
                                    .kedokan && !rowData.beli_dari && !rowData.tipe_benur && !
                                    rowData.tipe_gl && !rowData.tipe && !rowData.spesies)) return;
                            const $newRow = $(templateRow).clone(true);
                            $newRow.removeClass('readonly-row');
                            $newRow.find('[name$="[tanggal]"]').val(rowData.tanggal || '');
                            $newRow.find('[name$="[jumlah_tebar]"]').val(rowData.jumlah_tebar ||
                                '');
                            $newRow.find('[name$="[kedokan]"]').val(rowData.kedokan || '');
                            $newRow.find('[name$="[beli_dari]"]').val(rowData.beli_dari || '');
                            if (type === 'lainnya') {
                                $newRow.find('[name$="[spesies]"]').val(rowData.spesies || '');
                            }
                            if (rowData.keterangan && Array.isArray(rowData.keterangan)) {
                                rowData.keterangan.forEach(ketValue => {
                                    if (ketValue) $newRow.find(
                                        `input[name$="[keterangan][]"]`).each(
                                        function() {
                                            if ($(this).val().toLowerCase() === String(
                                                    ketValue).trim().toLowerCase()) $(
                                                this).prop('checked', true);
                                        });
                                });
                            }
                            if (type === 'windu') {
                                if (rowData.tipe_benur) {
                                    $newRow.find('[name$="[tipe_benur]"]').prop('checked', true);
                                    $newRow.find('[name$="[umur_benur]"]').val(rowData.umur_benur ||
                                        '').show();
                                }
                                if (rowData.tipe_gl) {
                                    $newRow.find('[name$="[tipe_gl]"]').prop('checked', true);
                                    $newRow.find('[name$="[umur_gl]"]').val(rowData.umur_gl || '')
                                        .show();
                                }
                            } else if (type === 'bandeng') {
                                if (rowData.tipe) {
                                    $newRow.find(`input[name$="[tipe]"][value="${rowData.tipe}"]`)
                                        .prop('checked', true);
                                }
                            }
                            $tbody.append($newRow); // APPEND (Tambah) baris draft
                        });
                    }

                    // Tahap 4: Jika tidak ada baris yang bisa diedit, tambahkan 3 baris kosong
                    if ($tbody.find('tr:not(.readonly-row)').length === 0) {
                        for (let i = 0; i < 3; i++) {
                            if ($tbody.data('template-row')) {
                                const $newRow = $($tbody.data('template-row')).clone(true);
                                $newRow.removeClass('readonly-row');
                                $newRow.find(
                                    'input[type="text"], input[type="date"], input[type="number"], textarea'
                                    ).val('');
                                $newRow.find('input[type="checkbox"], input[type="radio"]').prop('checked',
                                    false);
                                $newRow.find('input[name*="[umur_benur]"], input[name*="[umur_gl]"]')
                                    .hide();
                                $tbody.append($newRow);
                            }
                        }
                    }

                    reindexRows($tbody); // Re-index SEMUA baris
                });

                // Panggil toggle di akhir
                $('input[name*="[tipe_benur]"], input[name*="[tipe_gl]"]', form).each(function() {
                    toggleNextInput(this);
                });

                // PERBAIKAN: Panggil toggle untuk detail input (Catatan/Nota) di akhir populasi
                $('.toggle-detail-trigger').each(function() {
                    toggleDetailInput(this);
                });
            }

            // Fungsi Validasi
            function validateStep1() {
                const errors = [];
                if (!$('#pond_identifier').val()) errors.push('<b>Kode Tambak</b> harus dipilih.');
                if (!$('input[name="tanggal_kunjungan"]').val()) errors.push(
                    '<b>Tanggal Kunjungan</b> harus diisi.');
                if (!$('input[name="jam_mulai"]').val() || !$('input[name="jam_selesai"]').val()) errors.push(
                    '<b>Jam Kunjungan</b> harus diisi.');
                if (selectHadir.val() === 'lainnya' && manualInput.val().trim() === '') errors.push(
                    'Opsi <b>Lainnya</b> dipilih, mohon isi nama yang hadir.');
                if (selectHadir.val() !== '' && jabatanInput.val().trim() === '') errors.push(
                    '<b>Jabatan</b> orang yang hadir harus diisi.'); // PERBAIKAN: Validasi jabatan jika ada yang dipilih
                return errors;
            }

            // Fungsi Mengambil Data Form (Sudah Benar)
            function getCleanFormDataObject() {
                // --- Langkah 1: Nonaktifkan input di baris riwayat (readonly-row) ---
                const readonlyRowInputs = form.find('.readonly-row [name]');
                readonlyRowInputs.prop('disabled', true);

                // --- Langkah 2: Aktifkan sementara input di bagian Operasional & Lahan ---
                const lockedSections = form.find('#operasional-data, #lahan-data');
                const lockedInputs = lockedSections.find('input, textarea, select');
                const originalStates = [];
                lockedInputs.each(function() {
                    const $el = $(this);
                    originalStates.push({
                        el: $el,
                        readonly: $el.prop('readonly'),
                        disabled: $el.prop('disabled')
                    });
                    $el.prop('readonly', false).prop('disabled', false);
                });

                // --- Langkah 3: Ambil Data Formulir ---
                const fd = new FormData(form[0]);
                let obj = {};
                if (typeof idbInspeksi?._formDataToObject === 'function') {
                    obj = idbInspeksi._formDataToObject(fd);
                } else {
                    fd.forEach((value, key) => {
                        if (key.endsWith('[]')) {
                            const newKey = key.slice(0, -2);
                            if (!obj[newKey]) obj[newKey] = [];
                            obj[newKey].push(value);
                        } else {
                            obj[key] = value;
                        }
                    });
                }

                // --- Langkah 3.5: Finalisasi data Hadir ---
                // Jika nama_hadir adalah 'lainnya' DAN input manual diisi, timpa nama_hadir dengan nama manual.
                if (selectHadir.val() === 'lainnya' && obj.nama_hadir_manual && obj.nama_hadir_manual.trim() !==
                    '') {
                    obj.nama_hadir = obj.nama_hadir_manual;
                    // Simpan juga jabatan_hadir yang diinput manual
                    obj.jabatan_hadir = jabatanInput.val();
                } else if (selectHadir.val() === 'lainnya') {
                    // Jika 'lainnya' dipilih tapi input manual kosong, hapus nama_hadir agar validasi bekerja, atau set ke null
                    obj.nama_hadir = null;
                    delete obj.nama_hadir_manual;
                } else {
                    // Jika memilih dari master, jabatan sudah diisi otomatis di listener
                    delete obj.nama_hadir_manual;
                }

                // --- Langkah 4: Kembalikan State Asli ---
                originalStates.forEach(state => {
                    state.el.prop('readonly', state.readonly);
                    state.el.prop('disabled', state.disabled);
                });
                readonlyRowInputs.prop('disabled', false);

                // PERBAIKAN: Kembalikan state input manual dan jabatan yang dikunci
                if (selectHadir.val() === 'lainnya') {
                    manualInput.show();
                    // Biarkan jabatanInput tetap terbuka (readonly=false)
                } else {
                    manualInput.hide();
                    jabatanInput.prop('readonly', true).addClass('jabatan-locked');
                }


                // --- Langkah 5: Bersihkan Data Checkbox Array (Tebar Benih) ---
                obj = collectCheckboxData(obj); // Panggil fungsi perbaikan

                delete obj['foto_windu']; // Hapus file input jika ada

                return obj;
            }

            // Fungsi Membersihkan Checkbox (Sudah Benar)
            function collectCheckboxData(formDataObject) {
                ['windu', 'bandeng', 'lainnya'].forEach(type => {
                    const dataKey = `${type}_data`;
                    if (formDataObject[dataKey] && Array.isArray(formDataObject[dataKey])) {

                        const cleanDataArray = [];

                        // Loop ini memproses array data dari FormData (yang TIDAK termasuk readonly-row)
                        formDataObject[dataKey].forEach((rowData, index) => {
                            if (!rowData) return;

                            // 1. Dapatkan baris DOM yang benar (HANYA YANG BISA DIEDIT)
                            const $row = $(`#${type}-tbody tr:not(.readonly-row)`).eq(index);

                            if ($row.length === 0) return;

                            // 2. Ambil ATRIBUT NAMA ASLI dari baris itu untuk mendapatkan index-nya
                            const nameAttr = $row.find('[name]').attr('name');
                            if (!nameAttr) return;

                            const match = nameAttr.match(/\[(\d+)\]/);
                            if (!match) return;

                            const rowIndex = match[1]; // Ini adalah index DOM yang asli

                            // 3. Buat 'key' pencarian HANYA berdasarkan rowIndex yang benar
                            const key = `${dataKey}[${rowIndex}][keterangan][]`;

                            // 4. Cari checkbox yang dicentang di DALAM baris itu
                            const checkedValues = $row.find(`input[name='${key}']:checked`).map(
                                function() {
                                    return $(this).val();
                                }).get();

                            delete rowData['keterangan[]']; // Hapus artefak
                            rowData.keterangan = checkedValues; // Set array yang bersih

                            cleanDataArray.push(rowData);
                        });

                        formDataObject[dataKey] = cleanDataArray;
                    }
                });
                return formDataObject;
            }
        });
    </script>
@endpush
