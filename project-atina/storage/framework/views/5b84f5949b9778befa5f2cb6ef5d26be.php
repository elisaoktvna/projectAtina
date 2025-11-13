<?php $__env->startSection('registration-content'); ?>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title text-center">Data Teknis Budidaya</h3>
            <hr>
            <form id="form-step5" method="POST" action="<?php echo e(route('registration.step5.store')); ?>" novalidate>
                <?php echo csrf_field(); ?>

                
                <div class="mt-4">
                    <strong>● Tebar Benih: Windu</strong>
                    <span class="text-muted">(yang sudah ditebar dan rencana)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe & Umur (hari)</th>
                                    <th>Jumlah Tebar (R)</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="windu-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn" data-table-key="tebar_windu">
                        <i class="bi bi-plus-circle"></i> Tambah Baris Windu
                    </button>
                </div>

                
                <div class="mt-4">
                    <strong>● Tebar Benih: Bandeng</strong>
                    <span class="text-muted">(yang sudah ditebar dan rencana)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Jumlah Tebar (R)</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bandeng-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn"
                        data-table-key="tebar_bandeng">
                        <i class="bi bi-plus-circle"></i> Tambah Baris Bandeng
                    </button>
                </div>

                
                <div class="mt-4">
                    <strong>● Tebar Benih: Spesies Lainnya</strong>
                    <span class="text-muted">(Nila, Lele, dll. yang sudah ditebar dan rencana)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Spesies</th>
                                    <th>Jumlah Tebar (R)</th>
                                    <th>Kedokan No.</th>
                                    <th>Beli Dari</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="spesies_lainnya-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn"
                        data-table-key="tebar_spesies_lainnya">
                        <i class="bi bi-plus-circle"></i> Tambah Baris Spesies Lain
                    </button>
                </div>
                

                
                <div class="mt-4">
                    <strong>● Pengeringan</strong>
                    <span class="text-muted">(yang sudah dilakukan dan rencana)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Lama (hari)</th>
                                    <th>Kedokan No.</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pengeringan-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn" data-table-key="pengeringan">
                        <i class="bi bi-plus-circle"></i> Tambah Baris Pengeringan
                    </button>
                </div>

                
                <div class="mt-4">
                    <strong>● Pemakaian bahan penunjang</strong>
                    <span class="text-muted">(antibiotik, pupuk, kapur, saponen, dll)</span>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-2">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis/Nama Produk</th>
                                    <th>Kedokan No.</th>
                                    <th>Kuantitas (kg)</th>
                                    <th>Beli Dari</th>
                                    <th>Keterangan</th>
                                    <th style="width: 50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="penunjang-tbody"></tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm add-row-btn"
                        data-table-key="pemakaian_penunjang">
                        <i class="bi bi-plus-circle"></i> Tambah Baris Bahan
                    </button>
                </div>

                
                <div class="d-flex justify-content-between mt-5">
                    <button type="button" class="btn btn-secondary" id="btnBack"><i class="bi bi-arrow-left"></i> Kembali
                        ke Step 4</button>
                    <div>
                        <button type="button" class="btn btn-danger me-2" id="btnReset">Reset</button>
                        <button type="button" class="btn btn-primary" id="btnNext">Lanjut ke Step 6 <i
                                class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    
    
    <template id="tebar_windu-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal"></td>
            <td>
                <div class="form-check"><input type="checkbox" class="form-check-input" data-name="tipe_benur"
                        onchange="toggleNextInput(this)"><label class="form-check-label">Benur (PL):</label></div>
                <input type="number" class="form-control form-control-sm mt-1" data-name="umur_benur" placeholder="Umur"
                    style="display: none;">
                <div class="form-check mt-2"><input type="checkbox" class="form-check-input" data-name="tipe_gl"
                        onchange="toggleNextInput(this)"><label class="form-check-label">Gelondongan (GL):</label></div>
                <input type="number" class="form-control form-control-sm mt-1" data-name="umur_gl" placeholder="Umur"
                    style="display: none;">
            </td>
            <td><input type="number" class="form-control" data-name="jumlah_tebar"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td><input type="text" class="form-control" data-name="beli_dari"></td>
            <td>
                <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-check"><input class="form-check-input" type="checkbox" value="<?php echo e($ket); ?>"
                            data-name="keterangan"><label class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>

    <template id="tebar_bandeng-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal"></td>
            <td>
                <div class="form-check"><input class="form-check-input" type="radio" value="nener"
                        data-name="tipe"><label class="form-check-label">Nener</label></div>
                <div class="form-check"><input class="form-check-input" type="radio" value="gelondongan"
                        data-name="tipe"><label class="form-check-label">Gelondongan</label></div>
            </td>
            <td><input type="number" class="form-control" data-name="jumlah_tebar"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td><input type="text" class="form-control" data-name="beli_dari"></td>
            <td>
                <?php $__currentLoopData = ['sudah', 'rencana', 'baik', 'cukup', 'kurang', 'gagal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-check"><input class="form-check-input" type="checkbox" value="<?php echo e($ket); ?>"
                            data-name="keterangan"><label class="form-check-label"><?php echo e(ucfirst($ket)); ?></label></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>

    
    <template id="tebar_spesies_lainnya-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal"></td>
            <td><input type="text" class="form-control" data-name="spesies" placeholder="Cth: Nila"></td>
            <td><input type="number" class="form-control" data-name="jumlah_tebar"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td><input type="text" class="form-control" data-name="beli_dari"></td>
            <td><input type="text" class="form-control" data-name="keterangan"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>

    <template id="pengeringan-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal_mulai"></td>
            <td><input type="date" class="form-control" data-name="tanggal_selesai"></td>
            <td><input type="text" class="form-control" data-name="lama"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td>
                <div class="form-check"><input class="form-check-input" type="radio" value="sudah"
                        data-name="keterangan"><label class="form-check-label">Sudah</label></div>
                <div class="form-check"><input class="form-check-input" type="radio" value="rencana"
                        data-name="keterangan"><label class="form-check-label">Rencana</label></div>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>

    <template id="pemakaian_penunjang-template">
        <tr>
            <td><input type="date" class="form-control" data-name="tanggal"></td>
            <td><input type="text" class="form-control" data-name="nama_produk"></td>
            <td><input type="text" class="form-control" data-name="kedokan"></td>
            <td><input type="number" class="form-control" data-name="kuantitas"></td>
            <td><input type="text" class="form-control" data-name="beli_dari"></td>
            <td><input type="text" class="form-control" data-name="keterangan"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row-btn">X</button></td>
        </tr>
    </template>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('js/idb.js')); ?>"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            const form = document.getElementById("form-step5");
            const storeName = "step5";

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

            // 2. Konfigurasi Tabel Dinamis
            const tableConfigs = {
                tebar_windu: {
                    tbody: document.getElementById('windu-tbody'),
                    template: document.getElementById('tebar_windu-template')
                },
                tebar_bandeng: {
                    tbody: document.getElementById('bandeng-tbody'),
                    template: document.getElementById('tebar_bandeng-template')
                },
                tebar_spesies_lainnya: {
                    tbody: document.getElementById('spesies_lainnya-tbody'),
                    template: document.getElementById('tebar_spesies_lainnya-template')
                },
                pengeringan: {
                    tbody: document.getElementById('pengeringan-tbody'),
                    template: document.getElementById('pengeringan-template')
                },
                pemakaian_penunjang: {
                    tbody: document.getElementById('penunjang-tbody'),
                    template: document.getElementById('pemakaian_penunjang-template')
                },
            };

            // 3. Fungsi-fungsi untuk Mengelola Tabel

            // ==========================================================
            // PERBAIKAN: Definisi fungsi ini dipindahkan ke atas
            // ==========================================================
            window.toggleNextInput = (checkbox, shouldSave = true) => {
                const input = checkbox.closest('div').nextElementSibling;
                if (input) {
                    input.style.display = checkbox.checked ? 'block' : 'none';
                    if (!checkbox.checked) input.value = '';
                }
                if (shouldSave) saveAllTables();
            };

            const saveAllTables = () => {
                const allData = {};
                for (const key in tableConfigs) {
                    const tableData = [];
                    tableConfigs[key].tbody.querySelectorAll('tr').forEach(row => {
                        const rowData = {};
                        row.querySelectorAll('[data-name]').forEach(input => {
                            const name = input.dataset.name;
                            if (input.type === 'checkbox') {
                                const isGroup = Array.from(row.querySelectorAll(
                                    `[data-name="${name}"]`)).length > 1;
                                if (isGroup) {
                                    if (!rowData[name]) rowData[name] = [];
                                    if (input.checked) rowData[name].push(input.value);
                                } else {
                                    if (input.checked) rowData[name] = true;
                                    else rowData[name] = false;
                                }
                            } else if (input.type === 'radio') {
                                if (input.checked) rowData[name] = input.value;
                            } else {
                                rowData[name] = input.value;
                            }
                        });
                        tableData.push(rowData);
                    });
                    allData[key] = tableData;
                }
                idb.saveDraft(currentReg, 'tables', allData, storeName);
            };

            const addRow = (tableKey, data = {}) => {
                const {
                    tbody,
                    template
                } = tableConfigs[tableKey];
                if (!template) {
                    console.error(`Template untuk tabel "${tableKey}" tidak ditemukan!`);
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
                    if (inputs.length === 0) continue;

                    if (inputs[0].type === 'checkbox') {
                        inputs.forEach(input => {
                            if (Array.isArray(value)) input.checked = value.includes(input.value);
                            else if (value === true) input.checked = true;
                        });
                    } else if (inputs[0].type === 'radio') {
                        inputs.forEach(input => {
                            if (input.value === value) input.checked = true;
                        });
                    } else {
                        inputs[0].value = value;
                    }
                }
                tbody.appendChild(newRow);
                // Panggil toggleNextInput setelah baris ditambahkan
                newRow.querySelectorAll('input[type="checkbox"][onchange]').forEach(cb => {
                    if (cb.checked) window.toggleNextInput(cb, false);
                });
            };

            const loadAllTables = async () => {
                const draft = await idb.getDraft(currentReg, storeName);
                const savedTables = draft.tables || {};
                for (const key in tableConfigs) {
                    tableConfigs[key].tbody.innerHTML = '';
                    const tableData = savedTables[key] || [];
                    if (tableData.length > 0) {
                        tableData.forEach(rowData => addRow(key, rowData));
                    } else {
                        for (let i = 0; i < 3; i++) addRow(key, {});
                    }
                }
            };

            // 4. Inisialisasi Halaman
            await idb.initDraft();
            await loadAllTables();

            // 5. Event Listeners
            form.addEventListener('input', saveAllTables);

            document.querySelectorAll('.add-row-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    addRow(btn.dataset.tableKey, {});
                    saveAllTables();
                });
            });

            form.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-row-btn')) {
                    e.target.closest('tr').remove();
                    saveAllTables();
                }
            });

            // 6. Navigasi
            document.getElementById("btnBack").addEventListener("click", () => {
                window.location.href =
                    `<?php echo e(route('registration.step4.create')); ?>?reg=${encodeURIComponent(currentReg)}`;
            });

            document.getElementById("btnNext").addEventListener("click", async (e) => {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    Swal.fire('Perhatian', 'Harap lengkapi semua field yang wajib diisi (*).',
                        'warning');
                    return;
                }
                saveAllTables();

                const confirm = await Swal.fire({
                    title: "Lanjut ke Step 6?",
                    text: "Pastikan semua data sudah benar.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Lanjut",
                    cancelButtonText: "Batal",
                });
                if (confirm.isConfirmed) {
                    await idb.saveDraft(currentReg, 'step5_completed', true, storeName);
                    window.location.href =
                        `<?php echo e(route('registration.step6.create')); ?>?reg=${encodeURIComponent(currentReg)}`;
                }
            });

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
                        await idb.saveDraft(currentReg, 'tables', {}, storeName);
                        await loadAllTables();
                    }
                });
            });
        });


    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('inspektur.registration.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/steps/step5.blade.php ENDPATH**/ ?>