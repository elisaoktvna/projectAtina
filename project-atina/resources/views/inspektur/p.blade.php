@extends('inspektur.inspeksi.index') {{-- WAJIB: Gunakan layout stepper agar JS terhubung --}}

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
                        {{-- PERBAIKAN: Loop menggunakan '$registrations' dari Controller --}}
                        @foreach($registrations as $registration)
                            <option value="{{ $registration->reg }}">{{ $registration->reg }} / {{ $registration->pond?->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="kode_inspeksi" class="form-label fw-bold">Kode Inspeksi</label>
                    <input type="text" class="form-control" id="kode_inspeksi" name="kode_inspeksi" placeholder="Contoh: INSP/TMK01/10/25">
                </div>
                <div class="col-md-4">
                    <label for="model_inspeksi" class="form-label">Model Inspeksi</label>
                    <input type="text" class="form-control" id="model_inspeksi" name="model_inspeksi">
                </div>
            </div>

            <table class="table table-bordered align-middle mb-4">
                <thead class="text-center table-light">
                    <tr><th>Nama Inspektur</th><th>Nama Petani</th><th>Tanggal Kunjungan</th><th>Jam Kunjungan</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" class="form-control" name="nama_inspektur" value="{{ Auth::user()->nama ?? 'Nama Inspektur' }}" readonly></td>
                        <td><input type="text" class="form-control" id="nama_petani_utama" name="nama_petani_utama"></td>
                        <td><input type="date" class="form-control" name="tanggal_kunjungan"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2"><input type="time" class="form-control" name="jam_mulai"><span>s/d</span><input type="time" class="form-control" name="jam_selesai"></div>
                        </td>
                    </tr>
                </tbody>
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
            <h5 class="mb-3"><b>2. Operasional</b></h5>
            <table class="table table-bordered align-middle mb-4">
                <tbody>
                    <tr>
                        <td>Nama Tambak <br><input type="text" id="name_of_farm" name="name_of_farm" class="form-control" readonly></td>
                        <td>Desa <br><input type="text" id="village" name="village" class="form-control" readonly></td>
                        <td>Kecamatan <br><input type="text" id="subdistrict" name="subdistrict" class="form-control" readonly></td>
                    </tr>
                    <tr class="table-light text-center"><th>Nama</th><th>Awal Budidaya</th><th>Status Awal & Baca Tulis</th></tr>
                    <tr>
                        <td>Pemilik / Pengelola<br><input type="text" id="name_of_farmer" name="name_of_farmer" class="form-control" readonly></td>
                        <td><input type="date" class="form-control" name="awal_budidaya_pemilik"></td>
                        <td rowspan="3">
                            <label class="form-label">Status Awal</label>
                            <input type="text" class="form-control mb-2" id="status_awal" name="status_awal" readonly>
                            <label class="form-label">Kemampuan Baca Tulis</label>
                            <div class="form-check"><input class="form-check-input" type="radio" name="baca_tulis" value="bisa" id="bisa"><label class="form-check-label" for="bisa">Bisa</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="baca_tulis" value="tidak" id="tidak"><label class="form-check-label" for="tidak">Tidak</label></div>
                        </td>
                    </tr>
                    <tr>
                        <td>Asisten Petani<br><input type="text" id="assistant_of_farmer" name="assistant_of_farmer" class="form-control" readonly></td>
                        <td><input type="date" class="form-control" name="awal_budidaya_asisten"></td>
                    </tr>
                    <tr>
                        <td>Penjaga Tambak<br><input type="text" id="name_of_caretaker" name="name_of_caretaker" class="form-control" readonly></td>
                        <td><input type="date" class="form-control" name="awal_budidaya_penjaga"></td>
                    </tr>
                </tbody>
            </table>

            <table class="table table-bordered align-middle mb-4">
                <tbody>
                    <tr class="table-light text-center"><th style="width:40%">Data Lahan</th><th>Sistem Pengolahan Lahan</th></tr>
                    <tr>
                        <td valign="top">
                            <div class="input-group mb-2"><span class="input-group-text" style="width: 120px;">Total Luas</span><input type="text" class="form-control" name="total_luas" id="total_luas"><span class="input-group-text">Ha</span></div>
                            <div class="input-group mb-2"><span class="input-group-text" style="width: 120px;">Luas Efektif</span><input type="text" class="form-control" name="luas_efektif" id="luas_efektif"><span class="input-group-text">Ha</span></div>
                            <div class="input-group mb-2"><span class="input-group-text" style="width: 120px;">Jml. Petakan</span><input type="text" class="form-control" name="jumlah_petakan"></div>
                        </td>
                        <td valign="top">
                            <div>
                                <div class="form-check form-check-inline"><input type="radio" class="form-check-input" name="status_lahan" id="lahan_pribadi" value="pribadi"><label class="form-check-label" for="lahan_pribadi">Milik Pribadi</label></div>
                                <div class="form-check form-check-inline"><input type="radio" class="form-check-input" name="status_lahan" id="lahan_kolektif" value="kolektif"><label class="form-check-label" for="lahan_kolektif">Kolektif/Kerjasama</label></div>
                            </div>
                            <div id="sewaWrapper" class="mt-2" style="display:none;">Sewa dari <input type="date" class="form-control d-inline-block w-auto" name="sewa_dari"> s/d <input type="date" class="form-control d-inline-block w-auto" name="sewa_sampai"></div>
                            <div class="mt-3"><label class="form-label">Legalitas Lahan</label><textarea class="form-control" name="legalitas_lahan" id="legalitas_lahan" rows="2"></textarea></div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <strong>● Tebar Benih</strong>
            <div class="ms-3 mt-2">
                ➤ <strong>Windu (Shrimp)</strong>
                <table class="table table-bordered align-middle mt-2">
                    <thead class="text-center table-light"><tr><th>Tanggal</th><th>Tipe & Umur</th><th>Jumlah Tebar</th><th>Asal Beli</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><input type="date" name="windu_date" class="form-control"></td>
                            <td><input type="text" name="windu_type_of_stock" class="form-control"></td>
                            <td><input type="number" name="windu_total_release" class="form-control"></td>
                            <td><input type="text" name="windu_name_of_supplier" class="form-control"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="ms-3 mt-3">
                 ➤ <strong>Spesies Lainnya</strong>
                <div class="row"><div class="col-md-3"><select id="select_species_type" name="species_type" class="form-select"><option value="">Pilih Jenis</option><option value="bandeng">Bandeng (Milkfish)</option><option value="lainnya">Lainnya</option></select></div></div>
                <div id="form_bandeng" style="display: none;">
                    <table class="table table-bordered align-middle mt-2"><thead class="text-center table-light"><tr><th>Tgl</th><th>Tipe</th><th>Jumlah</th><th>Est. Panen (Kg)</th></tr></thead>
                        <tbody><tr><td><input type="date" name="bandeng_date" class="form-control"></td><td><input type="text" name="bandeng_type_of_stock" class="form-control"></td><td><input type="number" name="bandeng_total_release" class="form-control"></td><td><input type="number" name="bandeng_estimated_harvest_kg" class="form-control"></td></tr></tbody>
                    </table>
                </div>
                <div id="form_lainnya" style="display: none;">
                     <table class="table table-bordered align-middle mt-2"><thead class="text-center table-light"><tr><th>Tgl</th><th>Spesies</th><th>Jumlah</th><th>Ket.</th></tr></thead>
                        <tbody><tr><td><input type="date" name="lainnya_date" class="form-control"></td><td><input type="text" name="lainnya_species" class="form-control"></td><td><input type="number" name="lainnya_total_release" class="form-control"></td><td><input type="text" name="lainnya_remarks" class="form-control"></td></tr></tbody>
                    </table>
                </div>
            </div>

            <strong class="d-block mt-4">● Panen</strong>
            <div class="px-4 mt-2">
                <table class="table table-bordered">
                    <tr>
                        <td style="width: 50%;"><label class="fw-bold">Penanganan pasca panen (jelaskan):</label><textarea name="penanganan_pasca_panen" class="form-control mt-1" rows="2"></textarea></td>
                        <td style="width: 50%;"><label class="fw-bold">Cara panen (sebutkan):</label><textarea name="cara_panen_lain" class="form-control mt-1" rows="2"></textarea></td>
                    </tr>
                </table>
            </div>

            {{-- Tombol Navigasi --}}
            <div class="d-flex justify-content-end mt-4">
                <button type="button" id="btnNext" class="btn btn-primary"><i class="bi bi-arrow-right-circle me-1"></i> Lanjut ke Step 2</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- JQuery & Select2 --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- Pustaka IndexedDB --}}
<script src="{{ asset('js/idb-inspeksi.js') }}"></script>
<script>
$(document).ready(function() {
    // 1. INISIALISASI
    const form = document.getElementById('form-inspeksi-step1');
    const inputKodeInspeksi = document.getElementById('kode_inspeksi');
    const storeName = 'drafts_inspeksi';
    $('#pond_identifier').select2({ placeholder: "Pilih atau Cari Tambak", allowClear: true, width: '100%' });
    const getDraftId = () => inputKodeInspeksi.value.trim();

    // 2. FUNGSI UTAMA
    function populateForm(data) {
        if(!data) return;
        const fill = (selector, value) => $(selector).val(value || '').trigger('input');

        const farmer = data.farmer || {};
        const subdistrict = data.subdistrict || {};
        const shrimp = data.latest_shrimp_seed_spread || {};
        const milkfish = data.latest_milkfish_seed_spread || {};
        const other = data.latest_other_species_seed_spread || {};

        fill('#id_pond', data.id);
        fill('#nama_petani_utama', farmer.name_of_farmer);
        fill('#name_of_farmer', farmer.name_of_farmer);
        fill('#assistant_of_farmer', farmer.assistant_of_farmer);
        fill('#name_of_caretaker', farmer.name_of_caretaker);
        fill('#subdistrict', subdistrict.subdistrict_name);
        fill('#name_of_farm', data.name_of_farm);
        fill('#village', data.village);
        fill('#status_awal', data.registered_by_initials);
        fill('#total_luas', data.total_area);
        fill('#luas_efektif', data.effective_area);
        fill('#legalitas_lahan', data.legality_of_farm);

        const selectHadir = $('#select_nama_hadir').empty().append('<option value="">Pilih</option>');
        if (farmer.name_of_farmer) selectHadir.append(`<option value="${farmer.name_of_farmer}">${farmer.name_of_farmer}</option>`);
        if (farmer.name_of_caretaker) selectHadir.append(`<option value="${farmer.name_of_caretaker}">${farmer.name_of_caretaker}</option>`);
        if (farmer.assistant_of_farmer) selectHadir.append(`<option value="${farmer.assistant_of_farmer}">${farmer.assistant_of_farmer}</option>`);
        selectHadir.trigger('input');

        $(`input[name="status_lahan"][value="${data.legality_of_farm}"]`).prop('checked', true).trigger('change');

        // Mengisi data tebar benih terakhir
        fill('input[name="windu_date"]', shrimp.date);
        fill('input[name="windu_type_of_stock"]', shrimp.type_of_stock);
        fill('input[name="windu_total_release"]', shrimp.total_release);
        fill('input[name="windu_name_of_supplier"]', shrimp.name_of_supplier);

        fill('input[name="bandeng_date"]', milkfish.date);
        fill('input[name="bandeng_type_of_stock"]', milkfish.type_of_stock);
        fill('input[name="bandeng_total_release"]', milkfish.total_release);
        fill('input[name="bandeng_estimated_harvest_kg"]', milkfish.estimated_harvest_kg);

        fill('input[name="lainnya_date"]', other.date);
        fill('input[name="lainnya_species"]', other.species);
        fill('input[name="lainnya_total_release"]', other.total_release);
        fill('input[name="lainnya_remarks"]', other.remarks);
    }

    async function initializeOffline() {
        try {
            await idbInspeksi.init(['drafts_inspeksi', 'drafts_monitoring']);
            idbInspeksi.setupAutoSave(form, getDraftId, storeName);
            const kodeInspeksiFromUrl = new URLSearchParams(window.location.search).get('kode_inspeksi');
            if (kodeInspeksiFromUrl) {
                inputKodeInspeksi.value = kodeInspeksiFromUrl;
                const draftData = await idbInspeksi.restoreData(storeName, getDraftId());
                if (draftData) {
                    await idbInspeksi.restoreToForm(form, draftData);
                    if (draftData.identifier) {
                        $('#pond_identifier').val(draftData.identifier).trigger('change');
                    }
                }
            }
        } catch (error) {
            console.error("Inisialisasi Offline Gagal:", error);
            alert("Gagal memuat sistem offline. Fitur auto-save tidak akan berfungsi.");
        }
    }

    // 3. EVENT LISTENERS
    initializeOffline();

    $('#pond_identifier').on('change', function() {
        const identifier = $(this).val();
        if (!identifier) return;
        $.ajax({
            url: `{{ route('inspeksi.getPondDetails') }}`, type: 'GET', data: { identifier: identifier },
            success: (result) => {
                if (result.success) {
                    // PENTING: Untuk Debugging, lihat data yang diterima di console
                    console.log("Data AJAX diterima:", result.data);
                    populateForm(result.data);
                } else {
                    alert(result.message);
                }
            },
            error: (jqXHR, status, error) => {
                console.error("AJAX Error:", status, error, jqXHR.responseText);
                alert("Gagal mengambil data tambak. Cek console (F12) untuk detail.");
            }
        });
    });

    $('#btnNext').on('click', function() {
        if (!getDraftId()) return alert('Harap isi Kode Inspeksi.');
        if (!$('#pond_identifier').val()) return alert('Harap pilih Tambak.');
        window.location.href = `{{ route('inspeksi.step2.create') }}?kode_inspeksi=${encodeURIComponent(getDraftId())}`;
    });

    $('input[name="status_lahan"]').on('change', function() {
        $('#sewaWrapper').toggle(this.value !== 'pribadi' && this.checked);
    }).trigger('change');
});
</script>
@endpush
