@extends('inspektur.inspeksi.index') {{-- Pastikan ini mengarah ke layout stepper utama Anda --}}

@section('inspeksi-content')
    <div class="card">
        <div class="card-body">
            <form id="form-inspeksi-step3" novalidate>
                <h3 class="card-title text-center">DAFTAR PERTANYAAN TAMBAK BUDIDAYA UDANG <br> (INSPEKSI RUTIN) - Bagian 3
                </h3>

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
                                    <input type="checkbox" name="checkbox_anak_sungai" value="1"
                                        class="form-check-input me-2">
                                    <label class="form-check-label me-2">Sempadan anak sungai:</label>
                                    <div class="input-group" style="width: 100px;">
                                        <input type="number" name="sempadan_anak_sungai" class="form-control"
                                            placeholder="0">
                                        <span class="input-group-text">m</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" name="checkbox_sungai" value="1"
                                        class="form-check-input me-2">
                                    <label class="form-check-label me-2">Sempadan sungai:</label>
                                    <div class="input-group" style="width: 100px;">
                                        <input type="number" name="sempadan_sungai" class="form-control" placeholder="0">
                                        <span class="input-group-text">m</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" name="checkbox_pantai" value="1"
                                        class="form-check-input me-2">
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
                            <div class="mb-2 row"><label class="col-sm-4 col-form-label">Apakah ada Pekerja Anak:</label>
                                <div class="col-sm-8"><input type="text" name="pekerja_anak" class="form-control"></div>
                            </div>
                            <div class="mb-2 row"><label class="col-sm-4 col-form-label">Sistem pembayaran upah:</label>
                                <div class="col-sm-8"><input type="text" name="sistem_upah" class="form-control"></div>
                            </div>
                            <div class="mb-2 row"><label class="col-sm-4 col-form-label">Apakah pekerja ikut
                                    organisasi/asosiasi:</label>
                                <div class="col-sm-8"><input type="text" name="organisasi" class="form-control"></div>
                            </div>
                            <div class="mb-2 row"><label class="col-sm-4 col-form-label">Kapan terakhir mengikuti
                                    pelatihan:</label>
                                <div class="col-sm-8"><input type="text" name="pelatihan" class="form-control"></div>
                            </div>
                            <div class="mb-2 row"><label class="col-sm-4 col-form-label">Peralatan untuk keamanan
                                    kerja:</label>
                                <div class="col-sm-8"><input type="text" name="peralatan" class="form-control"></div>
                            </div>
                            <div class="mb-2 row"><label class="col-sm-4 col-form-label">Keterlibatan perempuan:</label>
                                <div class="col-sm-8"><input type="text" name="perempuan" class="form-control"></div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered align-middle w-100 mt-2">
                    <tr>
                        <td style="vertical-align: top;"><label class="form-label">Jenis temuan:</label>
                            <textarea name="jenis_temuan" class="form-control mt-1" rows="3" placeholder="Tulis di sini..."></textarea>
                        </td>
                        <td style="vertical-align: top;"><label class="form-label">Kriteria kepatuhan:</label>
                            <textarea name="kriteria_kepatuhan" class="form-control mt-1" rows="3" placeholder="Tulis di sini..."></textarea>
                        </td>
                        <td style="vertical-align: top;"><label class="form-label">Kategori kepatuhan:</label>
                            <textarea name="kategori_kepatuhan" class="form-control mt-1" rows="3" placeholder="Tulis di sini..."></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3"><label class="form-label">Kesimpulan Inspeksi: <small><i>Sistem budidaya,
                                        reboisasi, pelanggaran, perubahan, udang (kapasitas,kondisi), bandeng (kapasitas,
                                        kondisi), rekomendasi, dll</i></small></label>
                            <textarea name="kesimpulan_inspeksi" class="form-control mt-1" rows="2"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3"><label class="form-label"><b>Training yang diberikan setelah
                                    Inspeksi:</b></label>
                            <textarea name="training_setelah_inspeksi" class="form-control mt-1" rows="3"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3"><label class="form-label"><b>Memo Tambahan:</b></label>
                            <textarea name="memo_tambahan" class="form-control mt-1" rows="3"></textarea>
                        </td>
                    </tr>
                </table>

                <h5 class="mb-3 mt-4"><b>8. Verifikasi & Tanda Tangan</b></h5>

                <table class="table table-bordered text-center align-middle mt-3"
                    style="table-layout: fixed; width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Interviewed</th>
                            <th style="width: 50%;">Inspection by</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="height: 150px;">
                            <td>
                                <label>nama & tanda tangan:</label>
                                <input type="text" class="form-control mb-2" name="interviewed_name">
                                <canvas id="signature-pad-interviewed" class="signature-canvas"></canvas>
                                <button type="button" class="btn-clear-signature btn btn-warning btn-sm mt-2"
                                    data-target-pad="interviewed">Hapus</button>
                                <input type="hidden" name="ttd_interviewed">
                            </td>
                            <td>
                                <label>tanda tangan:</label>
                                {{-- <input type="text" class="form-control mb-2" name="inspection_name"> --}}
                                <canvas id="signature-pad-inspection" class="signature-canvas"></canvas>
                                <button type="button" class="btn-clear-signature btn btn-warning btn-sm mt-2"
                                    data-target-pad="inspection">Hapus</button>
                                <input type="hidden" name="ttd_inspection">
                            </td>
                        </tr>
                        <tr>
                            <td>Farmer / Farm Manager</td>
                            <td>Inspector</td>
                        </tr>
                    </tbody>
                </table>

                {{-- Input untuk supervisor & manager tetap ada tapi disembunyikan agar nilainya terbawa jika ada di draf --}}
                <input type="hidden" name="supervisor_name">
                <input type="hidden" name="ttd_supervisor">
                <input type="hidden" name="manager_name">
                <input type="hidden" name="ttd_manager">

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" id="btn-to-step-2" class="btn btn-secondary"><i
                            class="bi bi-arrow-left-circle me-1"></i> Kembali ke Step 2</button>
                    <button type="button" id="btn-save-final" class="btn btn-success"><i
                            class="bi-box-arrow-in-up me-1"></i> Ajukan Laporan untuk Ditinjau</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Library & CSS --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .signature-canvas {
            border: 1px solid #ccc;
            width: 100%;
            height: 150px;
        }
    </style>

    <script>
        $(document).ready(function() {

            // ========================================================
            // [PERBAIKAN CSRF TOKEN]
            // Setup global AJAX untuk otomatis mengirim CSRF token
            // yang diambil dari <meta> tag di layout utama.
            // ========================================================
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // ========================================================
            //  INISIALISASI
            // ========================================================
            const form = $('#form-inspeksi-step3');
            const storeName = 'drafts_inspeksi';
            const draftId = new URLSearchParams(window.location.search).get('draft_id');

            if (!draftId) {
                alert("ID Draf tidak ditemukan! Kembali ke Step 1.");
                window.location.href = `{{ route('inspeksi.step1.create') }}`;
                return;
            }

            const getDraftId = () => draftId;

            // ========================================================
            //  INISIALISASI TANDA TANGAN
            // ========================================================
            const signaturePads = {};

            function initializeSignaturePads() {
                const canvases = {
                    interviewed: document.getElementById('signature-pad-interviewed'),
                    inspection: document.getElementById('signature-pad-inspection'),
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
            //  FUNGSI UTAMA
            // ========================================================
            async function initializePage() {
                if (typeof idbInspeksi === 'undefined') {
                    return console.error("idb-inspeksi.js tidak termuat.");
                }

                await idbInspeksi.init([storeName]);

                initializeSignaturePads(); // Inisialisasi canvas terlebih dahulu

                const draftData = await idbInspeksi.restoreData(storeName, draftId);

                if (draftData) {
                    await idbInspeksi.restoreToForm(form[0], draftData);

                    // Muat ulang tanda tangan dari draf jika ada
                    for (const key in signaturePads) {
                        if (draftData[`ttd_${key}`] && signaturePads[key]) {
                            signaturePads[key].fromDataURL(draftData[`ttd_${key}`]);
                        }
                    }
                }

                idbInspeksi.setupAutoSave(form[0], getDraftId, storeName);
            }

            // ========================================================
            //  EVENT LISTENERS
            // ========================================================
            $('#btn-to-step-2').on('click', function() {
                window.location.href = `{{ route('inspeksi.step2.create') }}?draft_id=${draftId}`;
            });

            $('#btn-save-final').on('click', async function() {
                const thisButton = $(this);
                if (thisButton.is(':disabled')) return;

                // Tampilkan konfirmasi sebelum kirim
                const confirmResult = await Swal.fire({
                    title: 'Ajukan Laporan?',
                    text: 'Pastikan semua data sudah benar sebelum dikirim.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Kirim Sekarang',
                    cancelButtonText: 'Periksa Dulu',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d'
                });

                if (!confirmResult.isConfirmed) return;

                thisButton.prop('disabled', true)
                    .html('<i class="spinner-border spinner-border-sm"></i> Memproses...');

                // 1. Simpan tanda tangan ke input hidden
                for (const key in signaturePads) {
                    if (signaturePads[key] && !signaturePads[key].isEmpty()) {
                        $(`input[name="ttd_${key}"]`).val(signaturePads[key].toDataURL("image/png"));
                    } else {
                        $(`input[name="ttd_${key}"]`).val('');
                    }
                }

                // 2. Simpan draf terbaru
                const currentData = Object.fromEntries(new FormData(form[0]));
                await idbInspeksi.updateData(storeName, draftId, currentData);
                const finalDraftData = await idbInspeksi.restoreData(storeName, draftId);

                if (!finalDraftData) {
                    await Swal.fire({
                        title: 'Gagal',
                        text: 'Gagal mengambil data draf final.',
                        icon: 'error',
                        confirmButtonColor: '#dc3545'
                    });
                    thisButton.prop('disabled', false)
                        .html('<i class="bi-box-arrow-in-up me-1"></i> Ajukan Laporan untuk Ditinjau');
                    return;
                }

                // 3. Cek koneksi internet
                if (!navigator.onLine) {
                    await Swal.fire({
                        title: 'Anda Sedang Offline',
                        text: 'Laporan Anda telah disimpan dengan aman di perangkat ini. Anda akan diarahkan ke halaman Draft.',
                        icon: 'info',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0d6efd'
                        }).then(() => {
                        // Arahkan ke halaman utama inspeksi (daftar draft)
                        window.location.href = `{{ route('inspeksi.index') }}`;
                    });

                    thisButton.prop('disabled', false)
                        .html('<i class="bi-box-arrow-in-up me-1"></i> Ajukan Laporan untuk Ditinjau');
                    return;
                }

                // 4. Pastikan id_pond ada; jika tidak ada, coba resolve dari 'identifier' lewat getPondDetails
                thisButton.html('<i class="spinner-border spinner-border-sm"></i> Mengirim ke server...');

                // helper to send as form-encoded (fallback)
                async function sendAsForm(url, dataObj) {
                    return $.ajax({
                        url: url,
                        type: 'POST',
                        data: dataObj
                        // [PERBAIKAN] Headers dihapus, ditangani $.ajaxSetup
                    });
                }

                try {
                    if (!finalDraftData.id_pond) {
                        if (finalDraftData.identifier) {
                            try {
                                const lookup = await $.ajax({
                                    url: `{{ route('inspeksi.getPondDetails') }}`,
                                    type: 'GET',
                                    data: { identifier: finalDraftData.identifier }
                                });
                                if (lookup && lookup.success && lookup.data && lookup.data.id) {
                                    finalDraftData.id_pond = lookup.data.id;
                                    console.debug('Auto-filled id_pond from lookup:', finalDraftData.id_pond);
                                } else {
                                    console.warn('Lookup getPondDetails did not return pond id for identifier', finalDraftData.identifier);
                                }
                            } catch (lookupErr) {
                                console.warn('Gagal melakukan lookup pond details:', lookupErr);
                            }
                        } else {
                            console.warn('Tidak ada identifier di finalDraftData; id_pond kosong.');
                        }
                    }

                    // Debug: tampilkan payload yang akan dikirim
                    console.debug('Final draft data to send:', finalDraftData);

                    // Kirim sebagai JSON untuk menghindari masalah serialisasi pada nested keys
                    const resp = await $.ajax({
                        url: `{{ route('inspeksi.store') }}`,
                        type: 'POST',
                        contentType: 'application/json; charset=utf-8',
                        data: JSON.stringify(finalDraftData)
                        // [PERBAIKAN] Headers dihapus, ditangani $.ajaxSetup
                    });

                    // Jika server mengembalikan object sukses, tampilkan kode inspeksi bila ada
                    if (resp && resp.success) {
                        await Swal.fire({
                            title: 'Berhasil!',
                            text: `Laporan berhasil diajukan!\nKode Inspeksi: ${resp.inspection_code || ''}`,
                            icon: 'success',
                            confirmButtonColor: '#28a745'
                        });

                        try {
                            await idbInspeksi.init(['drafts_inspeksi', 'master_tambak']);
                            await idbInspeksi.deleteData(storeName, draftId);
                            await idbInspeksi.clearStore('master_tambak');
                            console.log('Draf & master_tambak dihapus dari IndexedDB ✅');
                        } catch (e) {
                            console.warn('Gagal menghapus data IDB:', e);
                        }

                        window.location.href = `{{ route('dashboard.inspektur') }}`;
                    } else {
                        // Jika server merespon 200 tetapi sukses=false, tunjukkan pesan
                        await Swal.fire({
                            title: 'Gagal!',
                            text: (resp && resp.message) ? resp.message : 'Gagal menyimpan di server.',
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                        thisButton.prop('disabled', false).html('<i class="bi-box-arrow-in-up me-1"></i> Ajukan Laporan untuk Ditinjau');
                        return;
                    }
                } catch (jqErr) {
                    console.error('AJAX Error sending final draft (JSON):', jqErr);
                    // Coba fallback: kirim sebagai form-encoded jika JSON gagal
                    try {
                        console.debug('Mencoba fallback: mengirim sebagai form-encoded...');
                        const fbResp = await sendAsForm(`{{ route('inspeksi.store') }}`, finalDraftData);
                        if (fbResp && fbResp.success) {
                            await Swal.fire({
                                title: 'Berhasil!',
                                text: `Laporan berhasil diajukan!\nKode Inspeksi: ${fbResp.inspection_code || ''}`,
                                icon: 'success',
                                confirmButtonColor: '#28a745'
                            });
                            try { await idbInspeksi.init(['drafts_inspeksi','master_tambak']); await idbInspeksi.deleteData(storeName, draftId); await idbInspeksi.clearStore('master_tambak'); } catch(e){console.warn('Gagal menghapus IDB setelah fallback:', e);}
                            window.location.href = `{{ route('dashboard.inspektur') }}`;
                            return;
                        } else {
                            let msg = (fbResp && fbResp.message) ? fbResp.message : 'Gagal menyimpan di server (fallback).';
                            await Swal.fire({ title: 'Gagal Mengirim', text: msg, icon: 'warning', confirmButtonColor: '#ffc107' });
                        }
                    } catch (fallbackErr) {
                        console.error('Fallback form POST juga gagal:', fallbackErr);
                        let msg = 'Koneksi gagal atau server tidak merespon. Data Anda tetap aman tersimpan.';
                        if (fallbackErr && fallbackErr.responseJSON && fallbackErr.responseJSON.message) msg = fallbackErr.responseJSON.message;

                        // [PERBAIKAN] Tampilkan pesan error 419 jika itu masalahnya
                        if (fallbackErr.status === 419) {
                            msg = 'Sesi Anda telah berakhir. Silakan muat ulang halaman dan coba lagi.';
                        }

                        await Swal.fire({ title: 'Gagal Mengirim', text: msg, icon: 'warning', confirmButtonColor: '#ffc107' });
                    }
                } finally {
                    thisButton.prop('disabled', false).html('<i class="bi-box-arrow-in-up me-1"></i> Ajukan Laporan untuk Ditinjau');
                }
            });


            // Jalankan inisialisasi halaman
            initializePage();
        });
    </script>
@endpush
