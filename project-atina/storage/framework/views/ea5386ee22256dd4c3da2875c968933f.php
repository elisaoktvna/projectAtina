<?php $__env->startSection('registration-content'); ?>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">Data Panen dan Pasca Panen</h3>
            <hr>
            <form id="form-step6" method="POST" action="<?php echo e(route('registration.step6.store')); ?>" novalidate>
                <?php echo csrf_field(); ?>

                
                <strong>● Budidaya</strong>
                <table class="table table-bordered align-middle" id="table-budidaya">
                    <tbody>
                        <tr>
                            <td rowspan="2" style="width: 30%; vertical-align: top;">
                                <strong>Penggunaan air tanah:</strong><br>
                                
                                
                                <label style="display: flex; align-items: center; gap: 8px;">
                                    <input type="radio" name="air_tanah" value="air_sumur" id="air_sumur_main">
                                    <span>Air Sumur</span>
                                    
                                    
                                    <div style="display: flex; align-items: center; gap: 5px; margin-left: 10px;">
                                        <label>
                                            <input type="radio" name="air_sumur_status" value="ada"> Ada
                                        </label>
                                        <label>
                                            <input type="radio" name="air_sumur_status" value="tidak_ada"> Tidak Ada
                                        </label>
                                    </div>
                                </label><br>
                                
                                
                                <label>
                                    <input type="radio" name="air_tanah" value="air_sungai" id="air_sungai_main"> Air Sungai
                                </label><br> 
                            </td>
                            <td style="width: 35%; vertical-align: top;">
                                <strong>Pompa</strong><br>
                                <label><input type="radio" name="pompa" value="tidak"> tidak pakai</label><br>
                                <label><input type="radio" name="pompa" value="pakai"> pakai, kapan</label><br>
                                <textarea name="catatan_pompa" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                            </td>
                            <td style="width: 35%; vertical-align: top;">
                                <strong>Kincir</strong><br>
                                <label><input type="radio" name="kincir" value="tidak"> tidak pakai</label><br>
                                <label><input type="radio" name="kincir" value="pakai"> pakai, kapan</label><br>
                                <textarea name="catatan_kincir" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">
                                <strong>Penggunaan pengaman:</strong><br>
                                <label><input type="radio" name="pengaman" value="tidak"> tidak pakai</label><br>
                                <label><input type="radio" name="pengaman" value="pakai"> pakai, sebutkan:</label><br>
                                <textarea name="catatan_pengaman" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                                <div class="mt-3">
                                    <strong>Kondisi:</strong><br>
                                    <label><input type="radio" name="kondisi_pengaman" value="baik"> Baik</label>
                                    <label class="ms-3"><input type="radio" name="kondisi_pengaman" value="rusak">
                                        Rusak</label>
                                </div>
                            </td>
                            <td style="vertical-align: top;">
                                <strong>Pakan</strong><br>
                                <label><input type="radio" name="pakan" value="tidak"> tidak pakai</label><br>
                                <label><input type="radio" name="pakan" value="pakai"> pakai, (kapan, kuantitas,
                                    jenis)</label><br>
                                <textarea name="catatan_pakan" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top;">
                                <strong>Pencatatan penyakit:</strong><br>
                                <label><input type="radio" name="penyakit" value="tidak"> tidak ada</label><br>
                                <label><input type="radio" name="penyakit" value="ada"> ada pencatatan</label><br>
                                <textarea name="catatan_penyakit" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                            </td>
                            <td style="vertical-align: top;">
                                <strong>Pencatatan temuan kematian:</strong><br>
                                <label><input type="radio" name="kematian" value="tidak"> tidak ada</label><br>
                                <label><input type="radio" name="kematian" value="ada"> ada pencatatan</label><br>
                                <textarea name="catatan_kematian" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                            </td>
                            <td style="vertical-align: top;">
                                <strong>Pencatatan pembuangan lumpur:</strong><br>
                                <label><input type="radio" name="lumpur" value="tidak"> tidak ada</label><br>
                                <label><input type="radio" name="lumpur" value="ada"> ada pencatatan</label><br>
                                <textarea name="catatan_lumpur" class="form-control mt-2"
                                    placeholder="Catatan tambahan..." rows="3"></textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <hr>

                
                
                <div class="mt-4">
                    <strong>● Panen: Windu</strong> <span class="text-muted">(yang sudah dipanen dan rencana)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal (mulai-selesai)</th>
                                    <th>Umur (hari)</th>
                                    <th>Total panen (kg)</th>
                                    <th>Kedokan No.</th>
                                    <th>Pembeli</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="panen_windu-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn"
                        data-table-key="panen_windu"><i class="bi bi-plus-circle"></i> Tambah Baris Windu</button>
                </div>
                
                <div class="mt-4">
                    <strong>● Panen: Bandeng</strong> <span class="text-muted">(yang sudah dipanen dan rencana)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Umur (bulan)</th>
                                    <th>Total panen (kg)</th>
                                    <th>Kedokan No.</th>
                                    <th>Pembeli</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="panen_bandeng-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn"
                        data-table-key="panen_bandeng"><i class="bi bi-plus-circle"></i> Tambah Baris Bandeng</button>
                </div>
                
                <div class="mt-4">
                    <strong>● Panen: Lain-lain</strong> <span class="text-muted">[werus, udang putih, resekan, dll] (yang
                        sudah dipanen)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Total panen (kg)</th>
                                    <th>Pembeli</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="panen_lain-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn"
                        data-table-key="panen_lain"><i class="bi bi-plus-circle"></i> Tambah Baris Lainnya</button>
                </div>

                
                <div class="d-flex justify-content-between mt-5">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i>
                        Kembali ke Step 5</button>
                    <div>
                        <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                        <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 7 <i
                                class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <template id="panen_windu-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal" placeholder="Contoh: 1-5 Jan"></td>
            <td><input type="number" class="form-control" data-name="umur" placeholder="hari"></td>
            <td><input type="number" class="form-control" data-name="total_panen"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td><input type="text" class="form-control" data-name="pembeli"></td>
            <td>
                <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal', 'total', 'culik', 'sisa']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox"
                            value="<?php echo e($ket); ?>" data-name="keterangan"><label
                            class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>
    <template id="panen_bandeng-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal"></td>
            <td><input type="number" class="form-control" data-name="umur" placeholder="Contoh: 4 atau ~4"></td>
            <td><input type="number" class="form-control" data-name="total_panen"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td><input type="text" class="form-control" data-name="pembeli"></td>
            <td>
                <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal', 'total', 'culik', 'sisa']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox"
                            value="<?php echo e($ket); ?>" data-name="keterangan"><label
                            class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>
    <template id="panen_lain-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal"></td>
            <td><input type="text" class="form-control" data-name="jenis"></td>
            <td><input type="number" class="form-control" data-name="total_panen"></td>
            <td><input type="text" class="form-control" data-name="pembeli"></td>
            <td>
                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" value="baik"
                        data-name="keterangan"><label>Baik</label></div>
                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" value="cukup"
                        data-name="keterangan"><label>Cukup</label></div>
                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" value="kurang"
                        data-name="keterangan"><label>Kurang</label></div>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('js/idb.js')); ?>"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            const form = document.getElementById("form-step6");
            const storeName = "step6";

            // 1. Ambil 'reg' dari URL
            const urlParams = new URLSearchParams(window.location.search);
            const currentReg = urlParams.get('reg');
            if (!currentReg) {
                Swal.fire({
                        title: 'Error!',
                        text: 'Nomor Pendaftaran (REG) tidak ditemukan.',
                        icon: 'error'
                    })
                    .then(() => {
                        window.location.href = `<?php echo e(route('registration.step1.create')); ?>`;
                    });
                return;
            }
            const getCurrentReg = () => currentReg;

            // 2. Konfigurasi
            const tableBudidaya = document.getElementById('table-budidaya');
            const tableConfigs = {
                panen_windu: {
                    tbody: document.getElementById('panen_windu-tbody'),
                    template: document.getElementById('panen_windu-template')
                },
                panen_bandeng: {
                    tbody: document.getElementById('panen_bandeng-tbody'),
                    template: document.getElementById('panen_bandeng-template')
                },
                panen_lain: {
                    tbody: document.getElementById('panen_lain-tbody'),
                    template: document.getElementById('panen_lain-template')
                },
            };

            // 3. Fungsi-fungsi Pengelola Data
            const saveData = () => {
                // Simpan data form Budidaya
                const budidayaData = {};
                form.querySelectorAll('#table-budidaya [name]').forEach(el => {
                    if (el.type === 'radio') {
                        if (el.checked) budidayaData[el.name] = el.value;
                    } else {
                        budidayaData[el.name] = el.value;
                    }
                });
                idb.saveDraft(currentReg, 'budidaya', budidayaData, storeName);

                // Simpan data semua tabel dinamis
                const allTablesData = {};
                for (const key in tableConfigs) {
                    const tableData = [];
                    tableConfigs[key].tbody.querySelectorAll('tr').forEach(row => {
                        const rowData = {};
                        row.querySelectorAll('[data-name]').forEach(input => {
                            const name = input.dataset.name;
                            if (input.type === 'checkbox') {
                                if (!rowData[name]) rowData[name] = [];
                                if (input.checked) rowData[name].push(input.value);
                            } else if (input.type === 'radio') {
                                if (input.checked) rowData[name] = input.value;
                            } else {
                                rowData[name] = input.value;
                            }
                        });
                        tableData.push(rowData);
                    });
                    allTablesData[key] = tableData;
                }
                idb.saveDraft(currentReg, 'panen', allTablesData, storeName);
            };

            const addRow = (tableKey, data = {}) => {
                /* ... (Fungsi ini sama seperti di Step 5, tidak perlu diubah) ... */ };
            const addRow_full = (tableKey, data = {}) => {
                const {
                    tbody,
                    template
                } = tableConfigs[tableKey];
                if (!template) {
                    console.error(`Template ${tableKey}-template tidak ditemukan!`);
                    return;
                }
                const newRow = template.content.cloneNode(true).querySelector('tr');
                const rowIndex = tbody.children.length;
                newRow.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.name = `${tableKey}_${radio.dataset.name}_${rowIndex}`;
                });
                for (const key in data) {
                    const value = data[key];
                    const inputs = newRow.querySelectorAll(`[data-name="${key}"]`);
                    if (!inputs.length) continue;
                    if (inputs[0].type === 'checkbox') {
                        inputs.forEach(i => {
                            if (Array.isArray(value)) i.checked = value.includes(i.value);
                        });
                    } else if (inputs[0].type === 'radio') {
                        inputs.forEach(i => {
                            if (i.value === value) i.checked = true;
                        });
                    } else {
                        inputs[0].value = value;
                    }
                }
                tbody.appendChild(newRow);
            };

            const loadData = async () => {
                const draft = await idb.getDraft(currentReg, storeName);
                // Muat data Budidaya
                const budidayaData = draft.budidaya || {};
                for (const name in budidayaData) {
                    const value = budidayaData[name];
                    const elements = form.querySelectorAll(`[name="${name}"]`);
                    elements.forEach(el => {
                        if (el.type === 'radio') {
                            if (el.value === value) el.checked = true;
                        } else {
                            el.value = value;
                        }
                    });
                }

                // Muat data tabel Panen
                const savedTables = draft.panen || {};
                for (const key in tableConfigs) {
                    tableConfigs[key].tbody.innerHTML = '';
                    const tableData = savedTables[key] || [];
                    if (tableData.length > 0) {
                        tableData.forEach(rowData => addRow_full(key, rowData));
                    } else {
                        for (let i = 0; i < 3; i++) addRow_full(key, {});
                    }
                }
            };

            // 4. Inisialisasi Halaman
            await idb.initDraft();
            await loadData();

            // 5. Event Listeners
            form.addEventListener('input', saveData);
            document.querySelectorAll('.add-row-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    addRow_full(btn.dataset.tableKey);
                    saveData();
                });
            });
            form.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-row-btn')) {
                    e.target.closest('tr').remove();
                    saveData();
                }
            });

            // 6. Navigasi
            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href =
                    `<?php echo e(route('registration.step5.create')); ?>?reg=${encodeURIComponent(currentReg)}`;
            });

            // ini perubahan
            document.getElementById("btnNext").addEventListener("click", async () => {

                // perubahan
                if (!form.checkValidity()) {
                    form.reportValidity();
                    Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).',
                        'warning');
                    return;
                }
                saveData();

                const confirm = await Swal.fire({
                    title: "Lanjut ke Step 7?",
                    text: "Pastikan semua data sudah benar.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Lanjut",
                    cancelButtonText: "Batal",
                });
                if (confirm.isConfirmed) {
                    await idb.saveDraft(currentReg, 'step6_completed', true, storeName);
                    window.location.href =
                        `<?php echo e(route('registration.step7.create')); ?>?reg=${encodeURIComponent(currentReg)}`;
                }
            });

            // akhir perubahan
            document.getElementById("btnReset").addEventListener("click", (e) => {
                e.preventDefault();
                Swal.fire({
                    title: 'Reset Form?',
                    text: "Semua isian di halaman ini akan dibersihkan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Reset',
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        // Hapus draf dari IDB
                        await idb.saveDraft(currentReg, 'budidaya', {}, storeName);
                        await idb.saveDraft(currentReg, 'panen', {}, storeName);
                        // Muat ulang form kosong
                        await loadData();
                    }
                });
            });
        });
       
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('inspektur.registration.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/steps/step6.blade.php ENDPATH**/ ?>