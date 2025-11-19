<?php $__env->startSection('registration-content'); ?>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">
                DAFTAR PERTANYAAN AWAL UNTUK <br>
                TAMBAK BUDIDAYA UDANG WINDU ECOSHRIMP<br>
                <small class="text-muted">-untuk pendega-</small>
            </h3>
            <hr>
            <form id="form-step4" class="row g-3" method="POST" action="<?php echo e(route('registration.step4.store')); ?>" novalidate>
                <?php echo csrf_field(); ?>

                
                <strong>1. Detail dari Inspeksi</strong>
                <table class="table table-bordered align-middle">
                    <tr>
                        <td style="width: 33%; vertical-align: top;">
                            <label class="form-label">Tanggal Kunjungan:</label>
                            <input type="date" class="form-control mb-2" name="tanggal_step4"
                                value="<?php echo e(old('tanggal_step4', date('Y-m-d'))); ?>">
                                
                            <label class="form-label">Jam Kunjungan:</label>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="time" class="form-control" name="jam_mulai_step4">
                                <span>s/d</span>
                                <input type="time" class="form-control" name="jam_selesai_step4">
                            </div>
                        </td>
                    </tr>
                </table>

                
                <strong class="mt-4">2. Operasional</strong>
                <table class="table table-bordered">
                    
                    <tr>
                        <td style="width: 10%;"><label class="form-label">Nama Tambak</label><input type="text"
                                class="form-control" name="nama_tambak" readonly></td>
                        <td style="width: 10%;"><label class="form-label">Kecamatan</label><input type="text"
                                class="form-control" name="nama_kecamatan" readonly></td>
                        <td style="width: 80%;"><label class="form-label">Desa</label><input type="text"
                                class="form-control" name="desa" readonly></td>
                    </tr>
                    
                    <tr>
                        <td colspan="3">
                            <label class="form-label">Nama, sejak kapan, dan kemampuan baca tulis dari:</label>
                            <div class="row mt-2">
                                
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="centang_pendega"  id="centang_pendega" value="1">
                                        <label class="form-check-label" for="centang_pendega">Pendega:</label>
                                    </div>

                                    <input type="text" class="form-control mb-2 mt-1" name="nama_pendega"
                                        placeholder="Nama Pendega">
                                    <label class="form-label">Sejak</label>
                                    <input type="date" class="form-control mb-2" name="sejak_pendega" placeholder="Tahun">

                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_pendega" value="bisa" id="kemampuan_pendega_bisa">
                                            <label  class="form-check-label" for="kemampuan_pendega_bisa">Bisa</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_pendega" value="tidak" id="kemampuan_pendega_tidak">
                                            <label class="form-check-label" for="kemampuan_pendega_tidak">Tidak</label>
                                    </div>
                                </div>

                                
                                <div class="col-md-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox"  name="centang_kwintalan"  id="centang_kwintalan" value="1" >
                                           <label class="form-check-label" for="centang_kwintalan">Kwintalan:</label>
                                    </div>

                                    <input type="text" class="form-control mb-2 mt-1" name="nama_kwintalan" placeholder="Nama Kwintalan">
                                    <label class="form-label">Sejak</label>
                                    <input type="date" class="form-control mb-2" name="sejak_kwintalan" placeholder="Tahun">

                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio"  name="kemampuan_kwintalan" value="bisa" id="kemampuan_kwintalan_bisa" >
                                           <label class="form-check-label" for="kemampuan_kwintalan_bisa">Bisa</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kemampuan_kwintalan" value="tidak" id="kemampuan_kwintalan_tidak">
                                            <label class="form-check-label" for="kemampuan_kwintalan_tidak">Tidak</label>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    
                    <tr>
                        <td colspan="3">
                            <label class="form-label">Bagi hasil antara pemilik/penyewa, mandor, pendega, kwintalan
                                dari:</label><br>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                    name="pendapatan" value="bersih"><label class="form-check-label">Pendapatan
                                    Bersih</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                                    name="pendapatan" value="kotor"><label class="form-check-label">Pendapatan Kotor</label>
                            </div>
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered">
                                    <thead class="text-center">
                                        <tr>
                                            <th></th>
                                            <th>Windu</th>
                                            <th>Bandeng</th>
                                            <th>Werus</th>
                                            <th>Lain-lain</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = ['pengelola', 'mandor', 'pendega', 'kwintalan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e(ucfirst($role)); ?></td>
                                                <td><input type="text" class="form-control" name="<?php echo e($role); ?>_windu"></td>
                                                <td><input type="text" class="form-control" name="<?php echo e($role); ?>_bandeng"></td>
                                                <td><input type="text" class="form-control" name="<?php echo e($role); ?>_werus"></td>
                                                <td><input type="text" class="form-control" name="<?php echo e($role); ?>_lain"></td>
                                                <td><input type="ket" class="form-control" name="<?php echo e($role); ?>_ket"></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td style="width: 50%; vertical-align: top;">
                            <strong>Data Lahan</strong>
                            <div class="mt-2"><label class="form-label">Total Luas:</label><input type="text"
                                    class="form-control d-inline-block" name="luas" style="width: 80px;" readonly> ha</div>
                            <div class="mt-2"><label class="form-label">Luas Efektif:</label><input type="text"
                                    class="form-control d-inline-block" name="luas_efektif_ha" style="width: 80px;"> ha
                            </div>
                            <div class="mt-2">
                                <label class="form-label">Jumlah Kedokan:</label>
                                <input type="number" class="form-control mb-2" name="jumlah_kedokan"
                                    placeholder="Masukkan jumlah kedokan">

                                <label class="form-label">Jalon:</label>
                                <input type="number" class="form-control mb-2" name="jumlah_jalon"
                                    placeholder="Masukkan jumlah jalon">

                                <label class="form-label">Gutekan:</label>
                                <input type="number" class="form-control" name="jumlah_gutekan"
                                    placeholder="Masukkan jumlah gutekan">
                            </div>
                            <div class="mt-2"><label class="form-label">Lain-lain (apa dan berapa):</label><textarea
                                    class="form-control" name="lahan_lain_lain" rows="2"></textarea></div>
                        </td>
                        <td style="width: 50%; vertical-align: top;">
                            <strong>Sistem Budidaya</strong>

                            
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" name="sistem_budidaya" value="sekali"
                                    id="budidaya_sekali">
                                <label class="form-check-label" for="budidaya_sekali">Sekali tebar sekali panen</label>
                            </div>
                            <textarea class="form-control mt-1" name="sistem_budidaya_sekali_ket" rows="2"
                                placeholder="Masukkan keterangan (jika ada)..."></textarea>

                            
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" name="sistem_budidaya" value="lain"
                                    id="budidaya_lain">
                                <label class="form-check-label" for="budidaya_lain">Lain-lain, jelaskan:</label>
                            </div>
                            <textarea class="form-control mt-1" name="sistem_budidaya_lain_ket" rows="2"
                                placeholder="Masukkan penjelasan Lain-lain..."></textarea>
                        </td>
                    </tr>
                    
                    <tr>
                        <td style="width: 50%; vertical-align: top;">
                            <strong>Pasca Panen (Penanganan)</strong>
                            <div class="form-check mt-2"><input class="form-check-input" type="checkbox"
                                    name="penanganan_disimpan_sementara"><label class="form-check-label">Disimpan sementara
                                    di bok (bagaimana dan berapa lama)</label></div>
                            <textarea class="form-control mt-1" name="penanganan_disimpan_sementara_ket"
                                rows="3"></textarea>
                            <div class="form-check mt-2"><input class="form-check-input" type="checkbox"
                                    name="penanganan_langsung_gudang"><label class="form-check-label">Langsung dibawa ke
                                    gudang (bagaimana, berapa lama, penanganan jumlah kecil)</label></div>
                            <textarea class="form-control mt-1" name="penanganan_langsung_gudang_ket" rows="3"></textarea>
                        </td>
                        <td style="width: 50%; vertical-align: top;">
                            <strong>Pasca Panen (Cara Panen)</strong>
                            <label class="form-label mt-2">Cara panen yang pernah dilakukan (pilihan ganda OK):</label><br>
                            <?php $__currentLoopData = ['prayang', 'ragah', 'jala', 'kondom', 'elektrik']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cara): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox"
                                        name="cara_panen[]" value="<?php echo e($cara); ?>"><label
                                        class="form-check-label"><?php echo e(ucfirst($cara)); ?></label></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <div class="mt-2"><label class="form-label">Lainnya:</label><input type="text"
                                    class="form-control" name="cara_panen_lain"
                                    placeholder="Sebutkan cara lain jika ada..."></div>
                        </td>
                    </tr>
                </table>
                <table class="table table-bordered align-middle">
                    <tr>
                        <td style="width: 33%; vertical-align: top; text-align: center;">
                            <label class="form-label d-block mb-2">Tanda Tangan Inspektur:</label>
                            <div>
                                <canvas id="signature-pad-inspektur-step4"
                                    style="border:1px solid #ccc; display:block; margin:0 auto;"></canvas>
                                <button type="button" id="clear-inspektur-step4"
                                    class="btn btn-warning btn-sm mt-2">Hapus</button>
                                <input type="hidden" name="ttd_inspektur_step4">
                            </div>
                        </td>

                        <td style="width: 34%; vertical-align: top; text-align: center;">
                            <label class="form-label d-block mb-2">Tanda Tangan Pendega</label>
                            <div>
                                <canvas id="signature-pad-pendega-step4"
                                    style="border:1px solid #ccc; display:block; margin:0 auto;"></canvas>
                                <button type="button" id="clear-pendega-step4"
                                    class="btn btn-warning btn-sm mt-2">Hapus</button>
                                <input type="hidden" name="ttd_pendega_step4">
                            </div>
                        </td>

                    </tr>
                </table>

                
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali ke
                        Step 3</button>
                    <div>
                        <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                        <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 5 <i
                                class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="<?php echo e(asset('js/idb.js')); ?>"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function () {
            const form = document.getElementById('form-step4');
            const storeName = "step4";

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
                    .then(() => { window.location.href = `<?php echo e(route('registration.step1.create')); ?>`; });
                return;
            }
            const getCurrentReg = () => currentReg;

            const canvasInspektur4 = document.getElementById("signature-pad-inspektur-step4");
            const canvasHadir4 = document.getElementById("signature-pad-pendega-step4");

            resizeCanvas(canvasInspektur4);
            resizeCanvas(canvasHadir4);

            // 2. Setup Signature Pads
            const signaturePads = {
                ttd_inspektur_step4: {
                    pad: new SignaturePad(canvasInspektur4),
                    clearBtn: document.getElementById("clear-inspektur-step4"),
                },
                ttd_pendega_step4: {
                    pad: new SignaturePad(canvasHadir4),
                    clearBtn: document.getElementById("clear-pendega-step4"),
                }
            };

            // 3. Inisialisasi & Muat Data Draf
            await idb.initDraft();
            await idb.restoreDraftToForm(form, currentReg, ['step1', storeName], signaturePads);

            // 4. Atur Auto-Save
            idb.setupAutoSave(form, getCurrentReg, storeName);
            for (const name in signaturePads) {
                const { pad, clearBtn } = signaturePads[name];
                idb.setupSignaturePad(pad, clearBtn, getCurrentReg, name, storeName);
            }

            // 5. Logika Tombol Navigasi dengan SweetAlert
            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href = `<?php echo e(route('registration.step3.create')); ?>?reg=${encodeURIComponent(currentReg)}`;
            });

            document.getElementById("btnNext").addEventListener("click", async () => {
                if (!form.checkValidity() || signaturePads.ttd_inspektur_step4.pad.isEmpty() || signaturePads.ttd_pendega_step4.pad.isEmpty()) {
                    form.reportValidity();
                    Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*) dan kedua tanda tangan.', 'warning');
                    return;
                }

                const confirm = await Swal.fire({
                    title: "Lanjut ke Step 5?",
                    text: `Data untuk REG ${currentReg} akan disimpan sebagai draf.`,
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Lanjut",
                    cancelButtonText: "Batal",
                });

                if (confirm.isConfirmed) {

                     // ⬇️ TAMBAHKAN DI SINI — simpan tanggal ke draft
                        await idb.saveDraft(
                            currentReg,
                            'tanggal_step4',
                            document.querySelector('[name="tanggal_step4"]').value,
                            storeName
                        );
                    // tambahan
                    await idb.saveDraft(currentReg, 'step4_completed', true, storeName);
                    window.location.href = `<?php echo e(route('registration.step5.create')); ?>?reg=${encodeURIComponent(currentReg)}`;
                }
            });

            document.getElementById("btnReset").addEventListener("click", () => {
                Swal.fire({
                    title: 'Reset Form?',
                    text: "Semua isian di halaman ini akan dibersihkan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Reset',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Simpan data readonly sebelum reset
                        const readonlyData = {};
                        form.querySelectorAll('input[readonly]').forEach(input => {
                            readonlyData[input.name] = input.value;
                        });

                        form.reset();
                        for (const name in signaturePads) {
                            signaturePads[name].pad.clear();
                        }

                        // Kembalikan data readonly
                        for (const name in readonlyData) {
                            const input = form.querySelector(`input[name="${name}"]`);
                            if (input) input.value = readonlyData[name];
                        }

                        // Hapus draf step ini dari IDB
                        idb.saveDraft(currentReg, null, null, storeName, true); // Opsi `true` untuk menghapus
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('inspektur.registration.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/registration/steps/step4.blade.php ENDPATH**/ ?>