@extends('inspektur.inspeksi.index') {{-- Pastikan ini mengarah ke layout stepper utama Anda --}}

@section('inspeksi-content')
<div class="card">
    <div class="card-body">
        <form id="form-inspeksi-step1" novalidate>
            <input type="hidden" name="id_pond" id="id_pond">

            <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN)</h3>
            <div class="bg-light rounded mb-4 p-3 text-sm">
                Dengan menyerahkan laporan ini, inspektur internal/auditor eksternal menegaskan bahwa manajer tambak/penjaga tambak telah memahami dan menyetujui isi laporan ini.
            </div>

            {{-- ======================================================== --}}
            {{-- 1. Detail dari Inspeksi --}}
            {{-- ======================================================== --}}
            <h5 class="mb-3"><b>1. Detail dari Inspeksi</b></h5>
            <div class="row mb-3 align-items-end">
                <div class="col-md-4">
                    <label for="pond_identifier" class="form-label fw-bold">Cari Reg / Kode Tambak</label>
                    <select name="identifier" id="pond_identifier" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih atau Cari Tambak --</option>
                        @foreach($registrations as $registration)
                            <option value="{{ $registration->reg }}">{{ $registration->reg }} / {{ $registration->pond?->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="kode_inspeksi" class="form-label fw-bold">Kode Inspeksi</label>
                    <input type="text" class="form-control" id="kode_inspeksi" name="kode_inspeksi" placeholder="Akan dibuat otomatis setelah disimpan" readonly>
                </div>
                <div class="col-md-4">
                    <label for="model_inspeksi" class="form-label">Model Inspeksi</label>
                    <input type="text" class="form-control" id="model_inspeksi" name="model_inspeksi">
                </div>
            </div>
            <table class="table table-bordered align-middle mb-4">
                <thead class="text-center table-light"><tr><th>Nama Inspektur</th><th>Nama Petani</th><th>Tanggal Kunjungan</th><th>Jam Kunjungan</th></tr></thead>
                <tbody><tr><td><input type="text" class="form-control" name="nama_inspektur" value="{{ Auth::user()->nama ?? 'Nama Inspektur' }}" readonly></td><td><input type="text" class="form-control" id="nama_petani_utama" name="nama_petani_utama"></td><td><input type="date" class="form-control" name="tanggal_kunjungan"></td><td><div class="d-flex align-items-center gap-2"><input type="time" class="form-control" name="jam_mulai"><span>s/d</span><input type="time" class="form-control" name="jam_selesai"></div></td></tr></tbody>
            </table>
            <div class="bg-light rounded mb-4 p-3 d-flex align-items-center gap-2 text-sm flex-wrap">
                <span>Orang yang hadir:</span>
                <select class="form-select w-auto" name="nama_hadir" id="select_nama_hadir"><option value="">Pilih Nama</option></select>
                <span>Jabatan:</span>
                <input type="text" class="form-control w-auto" name="jabatan_hadir" placeholder="Jabatan">
            </div>

            {{-- ======================================================== --}}
            {{-- 2. Operasional --}}
            {{-- ======================================================== --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><b>2. Operasional</b></h5>
                <button type="button" class="btn btn-sm btn-outline-secondary toggle-edit-btn" data-target="#operasional-data">
                    <i class="bi bi-pencil-square me-1"></i> Ubah Data
                </button>
            </div>
            <div id="operasional-data" class="editable-section">
                <table class="table table-bordered align-middle mb-4">
                     <tbody>
                        <tr>
                            <td>Nama Tambak <br><input type="text" name="name_of_farm" class="form-control" readonly></td>
                            <td>Desa <br><input type="text" name="village" class="form-control" readonly></td>
                            <td>Kecamatan <br><input type="text" name="subdistrict" class="form-control" readonly></td>
                        </tr>
                        <tr class="table-light text-center"><th>Nama</th><th>Awal Budidaya</th><th>Status Awal & Baca Tulis</th></tr>
                        <tr>
                            <td>Pemilik / Pengelola<br><input type="text" name="name_of_farmer" class="form-control" readonly></td>
                            <td><input type="date" name="awal_budidaya_pemilik" class="form-control" readonly></td>
                            <td rowspan="3">
                                <label class="form-label">Status Awal</label>
                                <input type="text" name="status_awal" class="form-control mb-2" readonly>
                                <label class="form-label">Kemampuan Baca Tulis</label>
                                <div class="form-check"><input class="form-check-input" type="radio" name="baca_tulis" value="bisa" id="bisa" disabled><label class="form-check-label" for="bisa">Bisa</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="baca_tulis" value="tidak" id="tidak" disabled><label class="form-check-label" for="tidak">Tidak</label></div>
                            </td>
                        </tr>
                        <tr>
                            <td>Asisten Petani<br><input type="text" name="assistant_of_farmer" class="form-control" readonly></td>
                            <td><input type="date" name="awal_budidaya_asisten" class="form-control" readonly></td>
                        </tr>
                        <tr>
                            <td>Penjaga Tambak<br><input type="text" name="name_of_caretaker" class="form-control" readonly></td>
                            <td><input type="date" name="awal_budidaya_penjaga" class="form-control" readonly></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- ======================================================== --}}
            {{-- 3. Data Lahan & Pengolahan --}}
            {{-- ======================================================== --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><b>3. Data Lahan & Pengolahan</b></h5>
                <button type="button" class="btn btn-sm btn-outline-secondary toggle-edit-btn" data-target="#lahan-data">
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
                            {{-- Kolom Data Lahan --}}
                            <td valign="top">
                                <div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="data_lahan[]" value="total_luas" disabled><label class="form-check-label">Total Luas</label><input type="text" class="form-control d-inline-block w-50 ms-2" name="total_luas" readonly> Ha</div>
                                <div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="data_lahan[]" value="luas_efektif" disabled><label class="form-check-label">Luas Efektif</label><input type="text" class="form-control d-inline-block w-50 ms-2" name="luas_efektif" readonly> Ha</div>
                                <div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="data_lahan[]" value="jumlah_petakan" disabled><label class="form-check-label">Jumlah Petakan</label><input type="text" class="form-control d-inline-block w-50 ms-2" name="jumlah_petakan" readonly></div>
                                <div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="data_lahan[]" value="petakan_pembagi" disabled><label class="form-check-label">Petakan Pembagi</label><input type="text" class="form-control d-inline-block w-50 ms-2" name="petakan_pembagi" readonly></div>
                                <div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="data_lahan[]" value="tandon" disabled><label class="form-check-label">Tandon</label><input type="text" class="form-control d-inline-block w-50 ms-2" name="tandon_ket" readonly></div>
                                <div class="form-check"><input type="checkbox" class="form-check-input" name="data_lahan[]" value="lainnya" disabled><label class="form-check-label">Lainnya</label><input type="text" class="form-control d-inline-block w-50 ms-2" name="lainnya_ket" readonly></div>
                            </td>
                            {{-- Kolom Sistem Pengolahan Lahan --}}
                            <td colspan="2" valign="top">
                                <div class="form-check form-check-inline"><input type="radio" class="form-check-input" name="status_lahan" value="Milik Pribadi" disabled><label class="form-check-label">Milik Pribadi</label></div>
                                <div class="form-check form-check-inline"><input type="radio" class="form-check-input" name="status_lahan" value="Kolektif" disabled><label class="form-check-label">Kolektif/Kerjasama</label></div>
                                <div class="form-check form-check-inline"><input type="radio" class="form-check-input" name="status_lahan" value="Perusahaan" disabled><label class="form-check-label">Perusahaan</label></div>
                                <div id="sewaWrapper" class="form-check mt-2" style="display:none;"><input type="checkbox" class="form-check-input" name="sewa" value="1" disabled><label class="form-check-label">Sewa dari</label><input type="date" class="form-control d-inline-block w-25 ms-2" name="sewa_dari" readonly><span class="ms-2">Masa sewa sampai</span><input type="date" class="form-control d-inline-block w-25 ms-2" name="sewa_sampai" readonly></div>
                                <div class="mt-3"><label class="form-label">Legalitas Lahan</label><textarea class="form-control" name="legalitas_lahan" rows="2" readonly></textarea></div>
                                <div class="mt-3"><label class="form-label">Jenis Ijin yang dimiliki</label><input type="text" class="form-control" name="jenis_ijin" readonly></div>
                                <div class="mt-3"><label class="form-label">Apakah ada pelanggaran hukum terhadap operasional</label><textarea class="form-control" name="pelanggaran" rows="2" readonly></textarea></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- ======================================================== --}}
            {{-- Tebar Benih & Panen --}}
            {{-- ======================================================== --}}
            <h5 class="mb-3"><b>4. Tebar Benih & Panen</b></h5>
            <strong>● Tebar Benih</strong>
            <div class="ms-3 mt-2">
                ➤ <strong>Windu (Shrimp)</strong>
                <table class="table table-bordered align-middle mt-2">
                    <thead class="text-center table-light"><tr><th>Tanggal</th><th>Tipe & Umur</th><th>Jumlah Tebar</th><th>Asal Beli</th><th style="width: 5%;">Aksi</th></tr></thead>
                    <tbody id="windu-tbody">
                        @for ($i = 0; $i < 3; $i++)
                        <tr>
                            <td><input type="date" name="windu_data[{{$i}}][date]" class="form-control"></td>
                            <td><input type="text" name="windu_data[{{$i}}][type_of_stock]" class="form-control"></td>
                            <td><input type="number" name="windu_data[{{$i}}][total_release]" class="form-control"></td>
                            <td><input type="text" name="windu_data[{{$i}}][name_of_supplier]" class="form-control"></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i class="bi bi-trash"></i></button></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#windu-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>
            <div class="ms-3 mt-3">
                 ➤ <strong>Spesies Lainnya</strong>
                <div class="row"><div class="col-md-3"><select id="select_species_type" class="form-select"><option value="">Pilih Jenis</option><option value="bandeng">Bandeng (Milkfish)</option><option value="lainnya">Lainnya</option></select></div></div>
                <div id="form_bandeng" style="display: none;">
                    <table class="table table-bordered align-middle mt-2"><thead class="text-center table-light"><tr><th>Tgl</th><th>Tipe</th><th>Jumlah</th><th>Est. Panen (Kg)</th><th style="width: 5%;">Aksi</th></tr></thead>
                        <tbody id="bandeng-tbody">
                           @for ($i = 0; $i < 3; $i++)
                           <tr>
                               <td><input type="date" name="bandeng_data[{{$i}}][date]" class="form-control"></td>
                               <td><input type="text" name="bandeng_data[{{$i}}][type_of_stock]" class="form-control"></td>
                               <td><input type="number" name="bandeng_data[{{$i}}][total_release]" class="form-control"></td>
                               <td><input type="number" name="bandeng_data[{{$i}}][estimated_harvest_kg]" class="form-control"></td>
                               <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i class="bi bi-trash"></i></button></td>
                           </tr>
                           @endfor
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#bandeng-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>
                <div id="form_lainnya" style="display: none;">
                     <table class="table table-bordered align-middle mt-2"><thead class="text-center table-light"><tr><th>Tgl</th><th>Spesies</th><th>Jumlah</th><th>Ket.</th><th style="width: 5%;">Aksi</th></tr></thead>
                         <tbody id="lainnya-tbody">
                            @for ($i = 0; $i < 3; $i++)
                            <tr>
                                <td><input type="date" name="lainnya_data[{{$i}}][date]" class="form-control"></td>
                                <td><input type="text" name="lainnya_data[{{$i}}][species]" class="form-control"></td>
                                <td><input type="number" name="lainnya_data[{{$i}}][total_release]" class="form-control"></td>
                                <td><input type="text" name="lainnya_data[{{$i}}][remarks]" class="form-control"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endfor
                         </tbody>
                    </table>
                     <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#lainnya-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- ▼▼▼ PERBAIKAN: BAGIAN PANEN SESUAI ACUAN BARU ▼▼▼ --}}
            {{-- ======================================================== --}}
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
                            <textarea name="penanganan_pasca_panen" class="form-control" rows="2" placeholder="Contoh: disortir, dimasukkan ke cold box + es"></textarea>

                            <div class="form-check mt-3">
                                <input type="checkbox" class="form-check-input" name="pencatatan_hasil" value="ya">
                                <label class="form-check-label">Apakah ada pencatatan hasil panen:</label>
                            </div>
                            <input type="text" name="pencatatan_hasil_text" class="form-control mt-2" placeholder="Tuliskan hasil panen">
                        </td>
                        <td style="width: 50%; vertical-align: top;">
                            <label class="fw-bold">Cara panen yang pernah dilakukan (sebutkan):</label>
                            <textarea name="cara_panen_lain" class="form-control mt-2" rows="4" placeholder="Contoh: panen total, panen parsial, pakai jaring dll"></textarea>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="button" id="btnNext" class="btn btn-primary"><i class="bi bi-arrow-right-circle me-1"></i> Lanjut & Simpan Draft</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- CSS Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Penyesuaian tinggi Select2 agar cocok dengan input Bootstrap */
    .select2-container .select2-selection--single { height: 38px; border: 1px solid #ced4da; padding-top: 5px; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
    /* Style untuk menandakan section yang aktif diedit */
    .editable-section.editing-active {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: .25rem;
        padding: 1rem;
        transition: background-color 0.3s;
    }
</style>

{{-- JQuery & Select2 JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- Pustaka IndexedDB --}}
<script src="{{ asset('js/idb-inspeksi.js') }}"></script>
<script>
$(document).ready(function() {
    // 1. ========================================================
    //    INISIALISASI
    // ========================================================
    const form = $('#form-inspeksi-step1');
    const pondIdentifierSelect = $('#pond_identifier');
    const storeName = 'drafts_inspeksi';

    if ($.fn.select2) {
        pondIdentifierSelect.select2({ placeholder: "Pilih atau Cari Tambak", allowClear: true, width: '100%' });
    } else {
        console.error("KRITIS: Pustaka Select2 GAGAL dimuat.");
    }

    const getDraftId = () => form.find('input[name="id_pond"]').val();

    // 2. ========================================================
    //    FUNGSI UTAMA (AJAX, POPULATE, RESET)
    // ========================================================

    /**
     * Membersihkan seluruh form ke kondisi awal yang bersih.
     */
    function resetFullForm() {
        form[0].reset(); // Reset nilai input standar
        pondIdentifierSelect.val(null).trigger('change.select2'); // Reset select2
        resetDynamicData(); // Reset bagian dinamis
    }

    /**
     * Membersihkan data dinamis (tabel & section edit) tanpa menyentuh pilihan utama.
     */
    function resetDynamicData() {
        $('#select_nama_hadir').empty().append('<option value="">Pilih Nama</option>');

        $('.editable-section').each(function() {
            const $section = $(this);
            const $button = $(`.toggle-edit-btn[data-target="#${$section.attr('id')}"]`);
            if ($section.hasClass('editing-active')) {
                $section.find('input, textarea, select').not('[name="name_of_farm"], [name="village"], [name="subdistrict"]').prop('readonly', true);
                $section.find('input[type=radio], select').prop('disabled', true);
                $section.removeClass('editing-active');
                $button.html('<i class="bi bi-pencil-square me-1"></i> Ubah Data').removeClass('btn-secondary').addClass('btn-outline-secondary');
            }
        });

        $('tbody[id$="-tbody"]').each(function() {
            const $tbody = $(this);
            const initialRowCount = 3;
            $tbody.find('tr:gt(' + (initialRowCount - 1) + ')').remove();
            $tbody.find('tr').each(function() {
                $(this).find('input, textarea').val('');
            });
             while ($tbody.find('tr').length < initialRowCount) {
                const $newRow = $tbody.find('tr:first').clone(true);
                $newRow.find('input, textarea').val('');
                $tbody.append($newRow);
            }
            reindexRows($tbody);
        });
    }

    /**
     * Mengisi form dengan data dari AJAX.
     */
    function populateForm(data) {
        if (!data) return;

        resetDynamicData();

        const fill = (selector, value) => form.find(selector).val(value || '').trigger('input');

        const farmer = data.farmer || {};
        const subdistrict = data.subdistrict || {};
        const shrimp = data.latest_shrimp_seed_spread || {};
        const milkfish = data.latest_milkfish_seed_spread || {};
        const other = data.latest_other_species_seed_spread || {};

        fill('input[name="id_pond"]', data.id);
        fill('#nama_petani_utama', farmer.name_of_farmer);
        fill('input[name="name_of_farm"]', data.name_of_farm);
        fill('input[name="village"]', data.village);
        fill('input[name="subdistrict"]', subdistrict.subdistrict_name);
        fill('input[name="name_of_farmer"]', farmer.name_of_farmer);
        fill('input[name="assistant_of_farmer"]', farmer.assistant_of_farmer);
        fill('input[name="name_of_caretaker"]', farmer.name_of_caretaker);
        fill('input[name="status_awal"]', data.registered_by_initials);
        fill('input[name="total_luas"]', data.total_area);
        fill('input[name="luas_efektif"]', data.effective_area);
        fill('input[name="jumlah_petakan"]', data.number_of_plots);
        fill('textarea[name="legalitas_lahan"]', data.legality_of_farm);

        // Memilih radio button "Sistem Pengolahan Lahan" berdasarkan data `legality_of_farm`
        if (data.legality_of_farm) {
            // Nilai dari DB (misal: "pribadi") akan mencentang radio button dengan value yang sama.
            form.find(`input[name="status_lahan"][value="${data.legality_of_farm}"]`).prop('checked', true).trigger('change');
        }

        const selectHadir = $('#select_nama_hadir');
        if (farmer.name_of_farmer) selectHadir.append(`<option value="${farmer.name_of_farmer}">${farmer.name_of_farmer}</option>`);
        if (farmer.name_of_caretaker) selectHadir.append(`<option value="${farmer.name_of_caretaker}">${farmer.name_of_caretaker}</option>`);
        if (farmer.assistant_of_farmer) selectHadir.append(`<option value="${farmer.assistant_of_farmer}">${farmer.assistant_of_farmer}</option>`);

        fill('input[name="windu_data[0][date]"]', shrimp.date);
        fill('input[name="windu_data[0][type_of_stock]"]', shrimp.type_of_stock);
        fill('input[name="windu_data[0][total_release]"]', shrimp.total_release);
        fill('input[name="windu_data[0][name_of_supplier]"]', shrimp.name_of_supplier);
        fill('input[name="bandeng_data[0][date]"]', milkfish.date);
        fill('input[name="bandeng_data[0][type_of_stock]"]', milkfish.type_of_stock);
        fill('input[name="bandeng_data[0][total_release]"]', milkfish.total_release);
        fill('input[name="bandeng_data[0][estimated_harvest_kg]"]', milkfish.estimated_harvest_kg);
        fill('input[name="lainnya_data[0][date]"]', other.date);
        fill('input[name="lainnya_data[0][species]"]', other.species);
        fill('input[name="lainnya_data[0][total_release]"]', other.total_release);
        fill('input[name="lainnya_data[0][remarks]"]', other.remarks);
    }

    async function initializeOffline() {
        if (typeof idbInspeksi === 'undefined') {
            return console.error("Pustaka idb-inspeksi.js tidak termuat. Fitur offline tidak aktif.");
        }
        try {
            await idbInspeksi.init(['drafts_inspeksi']);
            idbInspeksi.setupAutoSave(form[0], getDraftId, storeName);
            console.log("Sistem offline (IndexedDB) berhasil diinisialisasi.");

            const draftIdFromUrl = new URLSearchParams(window.location.search).get('draft_id');
            if (draftIdFromUrl) {
                const draftData = await idbInspeksi.restoreData(storeName, draftIdFromUrl);
                if (draftData && draftData.identifier) {
                    if(pondIdentifierSelect.val() !== draftData.identifier) {
                        pondIdentifierSelect.val(draftData.identifier).trigger('change');
                    }
                }
            }
        } catch (error) {
            console.error("Inisialisasi Offline Gagal:", error);
        }
    }


    // 3. ========================================================
    //    EVENT LISTENERS
    // ========================================================

    pondIdentifierSelect.on('change', function() {
        const identifier = $(this).val();

        // PERBAIKAN: Logika reset yang benar
        if (!identifier || identifier === '') {
            resetFullForm();
            return;
        }

        pondIdentifierSelect.prop('disabled', true);
        $.ajax({
            url: `{{ route('inspeksi.getPondDetails') }}`, type: 'GET', data: { identifier: identifier },
            success: (result) => {
                if (result.success && result.data) {
                    populateForm(result.data);
                } else {
                    alert(result.message || "Data tidak ditemukan.");
                    resetFullForm();
                }
            },
            error: (jqXHR) => {
                console.error("AJAX Error:", jqXHR.responseText);
                alert("Gagal mengambil data dari server.");
            },
            complete: () => {
                pondIdentifierSelect.prop('disabled', false);
            }
        });
    });

    $('.toggle-edit-btn').on('click', function() {
        const targetSelector = $(this).data('target');
        const $targetSection = $(targetSelector);
        const isReadonly = $targetSection.find('input, textarea').first().is('[readonly]');

        if (isReadonly) {
            $targetSection.find('input, textarea, select').prop('readonly', false).prop('disabled', false);
            $targetSection.addClass('editing-active');
            $(this).html('<i class="bi bi-lock-fill me-1"></i> Kunci Data').removeClass('btn-outline-secondary').addClass('btn-secondary');
        } else {
            $targetSection.find('input, textarea, select').not('[name="name_of_farm"], [name="village"], [name="subdistrict"]').prop('readonly', true);
            $targetSection.find('input[type=radio], select').prop('disabled', true);
            $targetSection.removeClass('editing-active');
            $(this).html('<i class="bi bi-pencil-square me-1"></i> Ubah Data').removeClass('btn-secondary').addClass('btn-outline-secondary');
        }
    });

    $('.btn-add-row').on('click', function() {
        const targetSelector = $(this).data('target');
        const $tbody = $(targetSelector);
        const $newRow = $tbody.find('tr:first').clone(true);
        $newRow.find('input, textarea').val('');
        $tbody.append($newRow);
        reindexRows($tbody);
    });

    form.on('click', '.btn-delete-row', function() {
        const $row = $(this).closest('tr');
        const $tbody = $row.closest('tbody');
        if ($tbody.find('tr').length > 1) {
            $row.remove();
            reindexRows($tbody);
        } else {
            alert('Tidak bisa menghapus baris terakhir.');
        }
    });

    function reindexRows(tbody) {
        const $tbody = $(tbody);
        $tbody.find('tr').each(function(rowIndex) {
            $(this).find('input, textarea, select').each(function() {
                const currentName = $(this).attr('name');
                if (currentName) {
                    const newName = currentName.replace(/\[\d+\]/, `[${rowIndex}]`);
                    $(this).attr('name', newName);
                }
            });
        });
    }

    $('input[name="status_lahan"]').on('change', function() {
        // Tampilkan 'sewaWrapper' jika pilihan BUKAN 'pribadi'
        if (this.value !== 'Milik Pribadi' && this.checked) {
            $('#sewaWrapper').show();
        } else {
            $('#sewaWrapper').hide();
        }
    }).trigger('change');

    $('#select_species_type').on('change', function(){ $('#form_bandeng').toggle($(this).val() === 'bandeng'); $('#form_lainnya').toggle($(this).val() === 'lainnya'); });

    $('#btnNext').on('click', function() {
        const draftId = getDraftId();
        if (!draftId) {
            return alert('Harap pilih Tambak terlebih dahulu untuk menyimpan draf.');
        }
        window.location.href = `{{ route('inspeksi.step2.create') }}?draft_id=${encodeURIComponent(draftId)}`;
    });

    initializeOffline();
});
</script>
@endpush

