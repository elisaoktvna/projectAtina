@extends('layout.inspektur.app')

@section('content')
<div class="card">
    <div class="card-body">
        {{-- Form ini hanya untuk halaman ini, pengiriman final akan ditangani oleh JavaScript --}}
        <form id="form-inspeksi-step3" novalidate>
            <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN) - Bagian 3</h3>

            <h5 class="mb-3 mt-4"><b>6. Kondisi Lingkungan & Tenaga Kerja</b></h5>

            {{-- Kondisi Tanaman --}}
            <table class="table table-bordered align-middle w-100">
                <tr>
                    <td>
                        <label class="form-label"><b>Kondisi tanaman</b></label><br>
                        <small>Jenis dan jumlah pohon dipematang (jelaskan)</small>
                        <textarea name="kondisi_tanaman" class="form-control mt-2" rows="3" placeholder="Jelaskan"></textarea>
                    </td>
                </tr>
            </table>

            {{-- Sempadan --}}
            <table class="table table-bordered align-middle w-100 mt-2">
                <tr>
                    <td>
                        <label class="form-label"><b>Sempadan curah, sungai, pantai (jelaskan):</b></label>
                        <div class="d-flex align-items-center mt-2 flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="checkbox_anak_sungai" value="1" class="form-check-input me-2">
                                <label class="form-check-label me-2">Sempadan anak sungai:</label>
                                <div class="input-group" style="width: 100px;">
                                    <input type="number" name="sempadan_anak_sungai" class="form-control" placeholder="0">
                                    <span class="input-group-text">m</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="checkbox_sungai" value="1" class="form-check-input me-2">
                                <label class="form-check-label me-2">Sempadan sungai:</label>
                                <div class="input-group" style="width: 100px;">
                                    <input type="number" name="sempadan_sungai" class="form-control" placeholder="0">
                                    <span class="input-group-text">m</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="checkbox" name="checkbox_pantai" value="1" class="form-check-input me-2">
                                <label class="form-check-label me-2">Sempadan pantai:</label>
                                <div class="input-group" style="width: 100px;">
                                    <input type="number" name="sempadan_pantai" class="form-control" placeholder="0">
                                    <span class="input-group-text">m</span>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            {{-- Tenaga Kerja --}}
            <h5 class="mb-3 mt-4"><b>7. Tenaga Kerja & Kesimpulan</b></h5>
            <table class="table table-bordered align-middle w-100">
                <tr>
                    <td>
                        <div class="mb-2 row"><label class="col-sm-4 col-form-label">Apakah ada Pekerja Anak:</label><div class="col-sm-8"><input type="text" name="pekerja_anak" class="form-control"></div></div>
                        <div class="mb-2 row"><label class="col-sm-4 col-form-label">Sistem pembayaran upah:</label><div class="col-sm-8"><input type="text" name="sistem_upah" class="form-control"></div></div>
                        <div class="mb-2 row"><label class="col-sm-4 col-form-label">Apakah pekerja ikut organisasi/asosiasi:</label><div class="col-sm-8"><input type="text" name="organisasi" class="form-control"></div></div>
                        <div class="mb-2 row"><label class="col-sm-4 col-form-label">Kapan terakhir mengikuti pelatihan:</label><div class="col-sm-8"><input type="text" name="pelatihan" class="form-control"></div></div>
                        <div class="mb-2 row"><label class="col-sm-4 col-form-label">Peralatan untuk keamanan kerja:</label><div class="col-sm-8"><input type="text" name="peralatan" class="form-control"></div></div>
                        <div class="mb-2 row"><label class="col-sm-4 col-form-label">Keterlibatan perempuan:</label><div class="col-sm-8"><input type="text" name="perempuan" class="form-control"></div></div>
                    </td>
                </tr>
            </table>

            <table class="table table-bordered align-middle w-100 mt-2">
                <tr>
                    <td style="vertical-align: top;"><label class="form-label">Jenis temuan:</label><textarea name="jenis_temuan" class="form-control mt-1" rows="3" placeholder="Tulis di sini..."></textarea></td>
                    <td style="vertical-align: top;"><label class="form-label">Kriteria kepatuhan:</label><textarea name="kriteria_kepatuhan" class="form-control mt-1" rows="3" placeholder="Tulis di sini..."></textarea></td>
                    <td style="vertical-align: top;"><label class="form-label">Kategori kepatuhan:</label><textarea name="kategori_kepatuhan" class="form-control mt-1" rows="3" placeholder="Tulis di sini..."></textarea></td>
                </tr>
                <tr>
                    <td colspan="3"><label class="form-label">Kesimpulan Inspeksi: <small><i>Sistem budidaya, reboisasi, pelanggaran, perubahan, udang (kapasitas,kondisi), bandeng (kapasitas, kondisi), rekomendasi, dll</i></small></label><textarea name="kesimpulan_inspeksi" class="form-control mt-1" rows="2"></textarea></td>
                </tr>
                <tr>
                    <td colspan="3"><label class="form-label"><b>Training yang diberikan setelah Inspeksi:</b></label><textarea name="training_setelah_inspeksi" class="form-control mt-1" rows="3"></textarea></td>
                </tr>
                <tr>
                    <td colspan="3"><label class="form-label"><b>Memo Tambahan:</b></label><textarea name="memo_tambahan" class="form-control mt-1" rows="3"></textarea></td>
                </tr>
            </table>

            <h5 class="mb-3 mt-4"><b>8. Verifikasi & Tanda Tangan</b></h5>
            <div class="p-3 border rounded">
                <div class="mb-2 row align-items-center"><label for="tanggal_verifikasi" class="col-sm-2 col-form-label">Tanggal Verifikasi:</label><div class="col-sm-4"><input type="date" id="tanggal_verifikasi" name="tanggal_verifikasi" class="form-control form-control-sm"></div></div>
                <div class="mb-2 row align-items-center"><label for="nama_verifikasi" class="col-sm-2 col-form-label">Nama Verifikator:</label><div class="col-sm-4"><input type="text" id="nama_verifikasi" name="nama_verifikasi" class="form-control form-control-sm"></div></div>
                <div class="mb-2 row align-items-center"><label for="jabatan_verifikasi" class="col-sm-2 col-form-label">Jabatan Verifikator:</label><div class="col-sm-4"><input type="text" id="jabatan_verifikasi" name="jabatan_verifikasi" class="form-control form-control-sm"></div></div>
                <div class="mb-2 row align-items-center"><label for="status_tambak" class="col-sm-2 col-form-label">Status Tambak:</label><div class="col-sm-4"><input type="text" id="status_tambak" name="status_tambak" class="form-control form-control-sm"></div></div>
            </div>

            <table class="table table-bordered text-center align-middle mt-3" style="table-layout: fixed; width: 100%;">
                <thead><tr><th style="width: 25%;">Interviewed</th><th style="width: 25%;">Inspection by</th><th style="width: 25%;">Verified by</th><th style="width: 25%;">Approval by</th></tr></thead>
                <tbody>
                    <tr style="height: 150px;">
                        <td><label>Nama & tanda tangan:</label><input type="text" class="form-control mb-2" name="interviewed_name"><canvas id="signature-pad-interviewed" style="border:1px solid #ccc; width:100%; height:150px;"></canvas><button type="button" class="btn-clear-signature btn btn-warning btn-sm mt-2" data-target-pad="interviewed">Hapus</button><input type="hidden" name="ttd_interviewed"></td>
                        <td><label>Nama & tanda tangan:</label><input type="text" class="form-control mb-2" name="inspection_name"><canvas id="signature-pad-inspection" style="border:1px solid #ccc; width:100%; height:150px;"></canvas><button type="button" class="btn-clear-signature btn btn-warning btn-sm mt-2" data-target-pad="inspection">Hapus</button><input type="hidden" name="ttd_inspection"></td>
                        <td><label>Nama & tanda tangan:</label><input type="text" class="form-control mb-2" name="supervisor_name"><canvas id="signature-pad-supervisor" style="border:1px solid #ccc; width:100%; height:150px;"></canvas><button type="button" class="btn-clear-signature btn btn-warning btn-sm mt-2" data-target-pad="supervisor">Hapus</button><input type="hidden" name="ttd_supervisor"></td>
                        <td><label>Nama & tanda tangan:</label><input type="text" class="form-control mb-2" name="manager_name"><canvas id="signature-pad-manager" style="border:1px solid #ccc; width:100%; height:150px;"></canvas><button type="button" class="btn-clear-signature btn btn-warning btn-sm mt-2" data-target-pad="manager">Hapus</button><input type="hidden" name="ttd_manager"></td>
                    </tr>
                    <tr><td>Farmer / Farm Manager</td><td>Inspector</td><td>Supervisor Inspector</td><td>Manager Inspector</td></tr>
                </tbody>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" id="btn-to-step-2" class="btn btn-secondary"><i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Step 2</button>
                <button type="button" id="btn-save-final" class="btn btn-success"><i class="bi bi-check-circle me-1"></i> Simpan Laporan Final</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- CSS & JS libraries --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="{{ asset('js/idb-inspeksi.js') }}"></script>
<script>
$(document).ready(function() {
    // ========================================================
    //    INISIALISASI & KONFIGURASI
    // ========================================================
    const form = $('#form-inspeksi-step3');
    const storeName = 'drafts_inspeksi';
    const draftId = new URLSearchParams(window.location.search).get('draft_id');

    if (!draftId) {
        alert("ID Draf tidak ditemukan! Anda akan dikembalikan ke Step 1.");
        window.location.href = `{{ route('inspeksi.step1.create') }}`;
        return;
    }

    const getDraftId = () => draftId;

    // ========================================================
    //    INISIALISASI TANDA TANGAN
    // ========================================================
    const signaturePads = {};
    function initializeSignaturePads() {
        const canvases = {
            interviewed: document.getElementById('signature-pad-interviewed'),
            inspection: document.getElementById('signature-pad-inspection'),
            supervisor: document.getElementById('signature-pad-supervisor'),
            manager: document.getElementById('signature-pad-manager'),
        };

        for (const key in canvases) {
            if (canvases[key]) {
                const canvas = canvases[key];
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePads[key] = new SignaturePad(canvas);
            }
        }
    }

    $('.btn-clear-signature').on('click', function() {
        const targetKey = $(this).data('target-pad');
        if (signaturePads[targetKey]) {
            signaturePads[targetKey].clear();
        }
    });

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
            console.log("Memuat draf untuk Step 3:", draftData);
            await idbInspeksi.restoreToForm(form[0], draftData);

            // Inisialisasi Tanda Tangan SETELAH form di-render
            initializeSignaturePads();

            // Muat ulang tanda tangan dari draf jika ada
            for (const key in signaturePads) {
                if (draftData[`ttd_${key}`] && signaturePads[key]) {
                    signaturePads[key].fromDataURL(draftData[`ttd_${key}`]);
                }
            }
        } else {
            // Jika tidak ada draf, tetap inisialisasi TTD
            initializeSignaturePads();
        }

        idbInspeksi.setupAutoSave(form[0], getDraftId, storeName);
        console.log("Auto-save untuk Step 3 telah aktif.");
    }

    // ========================================================
    //    EVENT LISTENERS
    // ========================================================

    $('#btn-to-step-2').on('click', function() {
        window.location.href = `{{ route('inspeksi.step2.create') }}?draft_id=${draftId}`;
    });

    $('#btn-save-final').on('click', async function() {
        const thisButton = $(this);
        if (thisButton.is(':disabled')) return; // Mencegah klik ganda
        thisButton.prop('disabled', true).html('Menyimpan...');

        // 1. Simpan data tanda tangan terakhir ke dalam input hidden
        for (const key in signaturePads) {
            if (signaturePads[key] && !signaturePads[key].isEmpty()) {
                $(`input[name="ttd_${key}"]`).val(signaturePads[key].toDataURL("image/png"));
            } else {
                $(`input[name="ttd_${key}"]`).val('');
            }
        }

        // 2. Ambil data terakhir dari form dan simpan sekali lagi ke IDB
        const currentData = Object.fromEntries(new FormData(form[0]));
        await idbInspeksi.updateData(storeName, draftId, currentData);

        // 3. Ambil KESELURUHAN data draf dari IndexedDB
        const finalDraftData = await idbInspeksi.restoreData(storeName, draftId);

        if (!finalDraftData) {
            alert("Gagal mengambil data draf final. Proses dibatalkan.");
            thisButton.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Simpan Laporan Final');
            return;
        }

        console.log("Mengirim data final ke server:", finalDraftData);

        // 4. Kirim semua data ke server via AJAX
        $.ajax({
            url: ``, // Pastikan route ini ada
            type: 'POST',
            data: finalDraftData,
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    alert('Laporan berhasil disimpan! Kode Inspeksi: ' + response.inspection_code);
                    idbInspeksi.deleteData(storeName, draftId);
                    // Ganti dengan URL daftar inspeksi atau dashboard yang sesuai
                    window.location.href = '';
                } else {
                    alert('Gagal menyimpan di server: ' + (response.message || 'Terjadi kesalahan tidak diketahui.'));
                }
            },
            error: function(jqXHR) {
                console.error("AJAX Error:", jqXHR.responseText);
                alert("Terjadi kesalahan fatal saat mengirim data ke server. Cek konsol (F12) untuk detail.");
            },
            complete: function() {
                thisButton.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Simpan Laporan Final');
            }
        });
    });

    // Jalankan inisialisasi saat halaman dimuat
    initializePage();
});
</script>
@endpush
