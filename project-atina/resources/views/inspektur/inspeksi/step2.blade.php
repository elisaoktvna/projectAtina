@extends('inspektur.inspeksi.index') {{-- Pastikan ini mengarah ke layout stepper utama Anda --}}

@section('inspeksi-content')
<div class="card">
    <div class="card-body">
        <form id="form-inspeksi-step2" novalidate>
            <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN) - Bagian 2</h3>

            <h5 class="mb-3 mt-4"><b>5. Detail Panen, Bahan Penunjang & Budidaya</b></h5>

            {{-- Bagian Panen Windu --}}
            <strong>● Panen</strong>
            <div class="ms-3 mt-2">
                ➤ <strong>Windu</strong>
                <table class="table table-bordered align-middle">
                    <thead class="text-center table-light">
                        <tr>
                            <th style="width: 20%">Periode</th>
                            <th style="width: 15%">Total Panen (kg)</th>
                            <th>Petak Panen</th>
                            <th>Pembeli</th>
                            <th style="width: 35%">Keterangan</th>
                            <th style="width: 5%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="panen-windu-tbody">
                        @for ($i = 0; $i < 3; $i++)
                        <tr>
                            <td><div class="d-flex align-items-center gap-2"><input type="date" name="panen_windu[{{$i}}][mulai]" class="form-control w-auto"><span>s/d</span><input type="date" name="panen_windu[{{$i}}][selesai]" class="form-control w-auto"></div></td>
                            <td><input type="number" name="panen_windu[{{$i}}][total_panen]" class="form-control" placeholder="kg"></td>
                            <td><input type="text" name="panen_windu[{{$i}}][petak]" class="form-control"></td>
                            <td><input type="text" name="panen_windu[{{$i}}][pembeli]" class="form-control"></td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Sudah"><label class="form-check-label">Sudah</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Rencana"><label class="form-check-label">Rencana</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Baik"><label class="form-check-label">Baik</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Cukup"><label class="form-check-label">Cukup</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Kurang"><label class="form-check-label">Kurang</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Gagal"><label class="form-check-label">Gagal</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Total"><label class="form-check-label">Total</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Culik"><label class="form-check-label">Culik</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="panen_windu[{{$i}}][keterangan][]" value="Sisa"><label class="form-check-label">Sisa</label></div>
                                </div>
                                <input type="text" name="panen_windu[{{$i}}][keterangan_text]" class="form-control mt-1" placeholder="Keterangan tambahan">
                            </td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i class="bi bi-trash"></i></button></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#panen-windu-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>

            <div class="ms-3 mt-3">
                ➤ <strong>Spesies lainnya</strong>
                <table class="table table-bordered align-middle mt-2">
                    <thead class="text-center table-light">
                        <tr>
                            <th style="width: 15%">Periode</th>
                            <th style="width: 10%">Total Panen (kg)</th>
                            <th>Spesies</th>
                            <th>Petak Panen</th>
                            <th>Pembeli</th>
                            <th style="width: 25%">Keterangan</th>
                            <th style="width: 5%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="panen-lainnya-tbody">
                        @for ($i = 0; $i < 3; $i++)
                            <tr>
                                <td><input type="date" name="spesies_lainnya[{{ $i }}][tanggal]" class="form-control form-control-sm w-auto"></td>
                                <td><input type="number" name="spesies_lainnya[{{ $i }}][total_panen]" class="form-control" placeholder="kg"></td>
                                <td><input type="text" name="spesies_lainnya[{{ $i }}][spesies]" class="form-control"></td>
                                <td><input type="text" name="spesies_lainnya[{{ $i }}][petak_panen]" class="form-control"></td>
                                <td><input type="text" name="spesies_lainnya[{{ $i }}][pembeli]" class="form-control"></td>
                                <td><input type="text" name="spesies_lainnya[{{ $i }}][keterangan]" class="form-control"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#panen-lainnya-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>

            <div class="mt-3 p-3 border rounded">
                <div class="mb-2 d-flex align-items-center gap-4"><label>Catatan Panen:</label><div class="form-check"><input type="radio" class="form-check-input" name="catatan_panen" value="Tersedia"><label class="form-check-label">Tersedia</label></div><div class="form-check"><input type="radio" class="form-check-input" name="catatan_panen" value="Tidak Tersedia"><label class="form-check-label">Tidak Tersedia</label></div></div>
                <div class="d-flex align-items-center gap-4"><label>Petani mendapat bukti transaksi penjualan berupa nota:</label><div class="form-check"><input type="radio" class="form-check-input" name="transaksi" value="Tidak"><label class="form-check-label">Tidak</label></div><div class="form-check"><input type="radio" class="form-check-input" name="transaksi" value="Ya"><label class="form-check-label">Ya, jelaskan</label></div><input type="text" name="transaksi_text" class="form-control form-control-sm d-inline-block" style="width: 200px;" placeholder="..."></div>
                <small class="d-block mt-2"><i>(Inspektur melampirkan bukti foto pencatatan panen dan bukti transaksi penjualan)</i></small>
            </div>

            <strong class="d-block mt-4">● Pemakaian Bahan Penunjang</strong> <small>(antibiotik, pupuk, saporin, bengeran, pestisida, dll)</small>
            <div class="ms-3 mt-2">
                <table class="table table-bordered align-middle mt-2">
                    <thead class="text-center table-light"><tr><th style="width: 20%">Tanggal</th><th>Jenis/Nama Produk</th><th>Petak</th><th>Kuantitas (Kg)</th><th>Asal Beli</th><th>Keterangan</th><th style="width: 5%;">Aksi</th></tr></thead>
                    <tbody id="bahan-penunjang-tbody">
                        @for ($i = 0; $i < 3; $i++)
                        <tr>
                            <td><div class="d-flex align-items-center gap-2"><input type="date" name="bahan_penunjang[{{$i}}][mulai]" class="form-control w-auto"><span>s/d</span><input type="date" name="bahan_penunjang[{{$i}}][selesai]" class="form-control w-auto"></div></td>
                            <td><input type="text" name="bahan_penunjang[{{$i}}][jenis_produk]" class="form-control"></td>
                            <td><input type="text" name="bahan_penunjang[{{$i}}][petak_pengguna]" class="form-control"></td>
                            <td><input type="number" name="bahan_penunjang[{{$i}}][kuantitas]" class="form-control" placeholder="kg"></td>
                            <td><input type="text" name="bahan_penunjang[{{$i}}][asal_beli]" class="form-control"></td>
                            <td><input type="text" name="bahan_penunjang[{{$i}}][keterangan]" class="form-control"></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger btn-delete-row"><i class="bi bi-trash"></i></button></td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-row" data-target="#bahan-penunjang-tbody"><i class="bi bi-plus-circle me-1"></i>Tambah Baris</button>
            </div>

            <div class="mt-3 p-3 border rounded">
                <div class="mb-2 d-flex align-items-center gap-4"><label>Catatan penggunaan bahan penunjang:</label><div class="form-check"><input type="radio" class="form-check-input" name="catatan_penggunaan" value="Tersedia"><label class="form-check-label">Tersedia</label></div><div class="form-check"><input type="radio" class="form-check-input" name="catatan_penggunaan" value="Tidak Tersedia"><label class="form-check-label">Tidak Tersedia</label></div></div>
                <div class="d-flex align-items-center gap-4"><label>Petani mendapatkan bukti pembelian bahan penunjang:</label><div class="form-check"><input type="radio" class="form-check-input" name="bukti" value="Tidak"><label class="form-check-label">Tidak</label></div><div class="form-check"><input type="radio" class="form-check-input" name="bukti" value="Ya"><label class="form-check-label">Ya, jelaskan</label></div><input type="text" name="bukti_text" class="form-control form-control-sm d-inline-block" style="width: 200px;" placeholder="..."></div>
                <small class="d-block mt-2"><i>(Inspektur melampirkan bukti foto pencatatan bahan penunjang dan bukti transaksi pembelian bahan penunjang)</i></small>
            </div>

            <strong class="d-block mt-4">● Budidaya</strong>
            <table class="table table-bordered align-middle mt-2">
                <tr>
                    <td><label class="form-label">Peralatan yang digunakan:</label><textarea name="peralatan_digunakan" class="form-control" rows="3"></textarea></td>
                    <td><label class="form-label">Manajemen pengelolaan air:</label><textarea name="manajemen_air" class="form-control" rows="3"></textarea></td>
                    <td><label class="form-label">Pengelolaan air buangan:</label><textarea name="pengelolaan_air_buangan" class="form-control" rows="3"></textarea></td>
                    <td><label class="form-label">Manajemen pakan selama budidaya:</label><textarea name="manajemen_pakan" class="form-control" rows="3"></textarea></td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4"><b>6. Predator Kontrol</b></h5>
            <table class="table table-bordered align-middle mt-2">
                <tr>
                    <td><label class="form-label">Predator/satwa liar dikendalikan dengan tindakan mematikan:</label><div class="mt-1"><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mematikan" value="Ya"><label class="form-check-label">Ya</label></div><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mematikan" value="Tidak"><label class="form-check-label">Tidak</label></div></div><textarea name="predator_mematikan_ket" class="form-control mt-2" rows="2" placeholder="Keterangan..."></textarea></td>
                    <td><label class="form-label">Predator/satwa liar pernah ditemukan mati tidak sengaja:</label><div class="mt-1"><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mati" value="Ya"><label class="form-check-label">Ya</label></div><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="predator_mati" value="Tidak"><label class="form-check-label">Tidak</label></div></div><textarea name="predator_mati_ket" class="form-control mt-2" rows="2" placeholder="Keterangan..."></textarea></td>
                    <td><label class="form-label">Cara pencegahan predator masuk:</label><textarea name="bahan_atau_alat" class="form-control mt-1" rows="3"></textarea></td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4"><b>7. Lingkungan, Kebersihan & Manajemen Penyakit</b></h5>
            <table class="table table-bordered align-middle">
            <tr>
            <td style="width: 40%; vertical-align: top;">
            <label class="form-label">Lahan budidaya dibangun pada tahun :</label>
            <input type="text" name="tahun_budidaya" class="form-control mt-1">
        </td>

        <td style="width: 60%; vertical-align: top;">
            <label class="form-label">Terjadi perluasan wilayah setelah tahun 1980 :</label>
            <div class="mt-1">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="perluasan" id="perluasan_tidak" value="Tidak" onclick="togglePerluasan(false)">
                    <label class="form-check-label" for="perluasan_tidak">Tidak</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="perluasan" id="perluasan_ya" value="Ya" onclick="togglePerluasan(true)">
                    <label class="form-check-label" for="perluasan_ya">Ya, Jelaskan</label>
                </div>
            </div>

            <!-- Bagian inputan tambahan -->
            <div id="perluasan_input" class="mt-2" style="display: none;">
                <textarea name="perluasan_keterangan" class="form-control" rows="2" placeholder="Jelaskan jika Ya..."></textarea>
            </div>
        </td>

            </tr>
            <tr>
                <td colspan="2">
                    <label class="form-label"><b>Apakah lokasi tambak pada wilayah hutan lindung/konservasi, jelaskan :</b></label>
                    <textarea name="lokasi_hutan" class="form-control mt-1" rows="3"></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label class="form-label">Bagaimana pengelolaan sampah :</label>
                    <textarea name="pengelolaan_sampah" class="form-control mt-1" rows="2"></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label class="form-label">Lokasi tambak :</label>
                    <input type="text" name="lokasi_tambak" class="form-control mt-1">
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label class="form-label">Apakah ada potensi kontaminasi terhadap budidaya dan produk :</label>
                    <textarea name="kontaminasi" class="form-control mt-1" rows="2"></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label class="form-label">Bagaimana mengelola buangan tidak mempengaruhi lingkungan pertanian :</label>
                    <textarea name="pengelolaan_buangan" class="form-control mt-1" rows="2"></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label class="form-label"><b>Bagaimana pengelolaan kesehatan udang, penanganan penyakit dan kematian udang (jelaskan) :</b></label>
                    <textarea name="kesehatan_udang" class="form-control mt-1" rows="3"></textarea>
                </td>
            </tr>
        </table>

            {{-- Tombol Navigasi --}}
            <div class="d-flex justify-content-between mt-4">
                <button type="button" id="btn-to-step-1" class="btn btn-secondary"><i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Step 1</button>
                <button type="button" id="btn-to-step-3" class="btn btn-primary">Lanjut ke Step 3 <i class="bi bi-arrow-right-circle ms-1"></i></button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- CSS & JS libraries --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/idb-inspeksi.js') }}"></script>
<script>
$(document).ready(function() {
    // ========================================================
    //    INISIALISASI & KONFIGURASI
    // ========================================================
    const form = $('#form-inspeksi-step2');
    const storeName = 'drafts_inspeksi';
    const draftId = new URLSearchParams(window.location.search).get('draft_id');

    if (!draftId) {
        alert("ID Draf tidak ditemukan! Anda akan dikembalikan ke Step 1.");
        window.location.href = `{{ route('inspeksi.step1.create') }}`;
        return;
    }

    const getDraftId = () => draftId;

    // ========================================================
    //    FUNGSI UTAMA
    // ========================================================

    async function initializePage() {
        if (typeof idbInspeksi === 'undefined') {
            return console.error("idb-inspeksi.js tidak termuat.");
        }

        await idbInspeksi.init([storeName]);
        const draftData = await idbInspeksi.restoreData(storeName, draftId);

        if (draftData) {
            console.log("Memuat draf untuk Step 2:", draftData);
            await idbInspeksi.restoreToForm(form[0], draftData);
        }

        idbInspeksi.setupAutoSave(form[0], getDraftId, storeName);
        console.log("Auto-save untuk Step 2 telah aktif.");
    }

    // ========================================================
    //    EVENT LISTENERS
    // ========================================================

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

    $('.btn-add-row').on('click', function() {
        const targetSelector = $(this).data('target');
        const $tbody = $(targetSelector);
        const $newRow = $tbody.find('tr:first').clone(true);
        $newRow.find('input, textarea').val('');
        $newRow.find('input[type=checkbox]').prop('checked', false);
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
            $row.find('input, textarea').val('');
            $row.find('input[type=checkbox]').prop('checked', false);
            alert('Baris terakhir tidak bisa dihapus, isinya telah dikosongkan.');
        }
    });

    // Tombol navigasi
    $('#btn-to-step-1').on('click', function() {
        window.location.href = `{{ route('inspeksi.step1.create') }}?draft_id=${draftId}`;
    });

    $('#btn-to-step-3').on('click', function() {
        window.location.href = `{{ route('inspeksi.step3.create') }}?draft_id=${draftId}`;
    });

    // Jalankan inisialisasi saat halaman dimuat
    initializePage();
});
</script>
@endpush
