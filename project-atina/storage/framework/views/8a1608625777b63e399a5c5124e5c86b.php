<?php $__env->startPush('styles'); ?>
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single { height: 38px; border: 1px solid #ced4da; padding-top: 5px;}
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }

        /* CSS Stepper (Tidak diubah) */
        .stepper{display:flex;justify-content:center;align-items:flex-start;margin:30px auto;position:relative;max-width:800px;width:100%;gap:10px}.stepper .step{display:flex;flex-direction:column;align-items:center;text-decoration:none;color:#6c757d;position:relative;flex:1}.stepper .step .circle{display:flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:50%;background:#ccc;color:#fff;font-weight:700;font-size:15px;z-index:2;transition:all .4s ease}.stepper .step p{margin-top:10px;font-size:14px;font-weight:500;text-align:center}.stepper .step.active .circle{background:#0d6efd}.stepper .step.active p{color:#0d6efd;font-weight:600}.stepper .step.completed .circle{background:#198754}.stepper .step.completed p{color:#198754}.stepper .step::after{content:"";position:absolute;top:21px;left:calc(50% + 21px);width:calc(100% - 42px);height:3px;background:#dee2e6;z-index:1;transition:background .4s ease}.stepper .step:last-child::after{display:none}.stepper .step.completed::after{background:#198754}

        /* CSS TAMBAHAN UNTUK STEP YANG TIDAK AKTIF */
        .stepper .step.disabled {
            pointer-events: none;
            cursor: not-allowed;
            color: #adb5bd;
        }
        .stepper .step.disabled .circle {
            background-color: #e9ecef;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $steps = [
            ['label' => 'Detail & Operasional', 'route' => 'inspeksi.step1.create'],
            ['label' => 'Pertanyaan Teknis', 'route' => 'inspeksi.step2.create'],
            ['label' => 'Finalisasi & Laporan', 'route' => 'inspeksi.step3.create'],
        ];
        $currentRoute = request()->route()->getName();
        $activeIndex = array_search($currentRoute, array_column($steps, 'route'));
        $draftId = request()->get('draft_id');

        if (!$draftId && $activeIndex > 0) {
            echo "<script>window.location.href = '".route($steps[0]['route'])."';</script>";
            exit();
        }
    ?>

    <div class="stepper" id="stepper" data-draft-id="<?php echo e($draftId); ?>" data-active-index="<?php echo e($activeIndex); ?>">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                // HANYA TENTUKAN KELAS 'active' DI PHP UNTUK INITIAL LOAD. JS AKAN MENGATUR SISANYA.
                $classes = ($i === $activeIndex) ? 'active' : '';
            ?>
            <a href="#" data-route="<?php echo e(route($step['route'])); ?>" class="step <?php echo e($classes); ?>">
                <div class="circle"><?php echo e($i + 1); ?></div>
                <p><?php echo e($step['label']); ?></p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4">
        <?php echo $__env->yieldContent('inspeksi-content'); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', async function() {
            const stepper = document.getElementById('stepper');
            if (!stepper) return;

            const draftId = stepper.dataset.draftId;
            const activeIndex = parseInt(stepper.dataset.activeIndex, 10);
            const storeName = 'drafts_inspeksi';
            const stepLinks = stepper.querySelectorAll('.step');

            /**
             * Memperbarui UI stepper berdasarkan data draft yang tersimpan
             * @param {object|null} draftData - Objek draft dari IndexedDB
             */
            function updateStepperUI(draftData) {
                if (!draftId) {
                    // Hanya Step 1 yang bisa diakses jika belum ada draftId
                    stepLinks.forEach((link, index) => {
                        if (index > 0) link.classList.add('disabled');
                        else link.href = link.dataset.route;

                        if (index === 0) link.classList.add('active');
                    });
                    return;
                }

                // 1. Tentukan INDEX dari step tertinggi yang sudah selesai.
                // Jika step 3 memiliki data (misal TTD/kesimpulan), itu dianggap selesai.
                const hasStep3Data = draftData?.ttd_inspection || draftData?.kesimpulan_inspeksi;

                let highestCompletedIndex = -1;
                if (hasStep3Data) {
                    highestCompletedIndex = 2;
                } else if (draftData?.step2_completed) {
                    highestCompletedIndex = 1;
                } else if (draftData?.step1_completed) {
                    highestCompletedIndex = 0;
                }


                stepLinks.forEach((link, index) => {

                    // Bersihkan kelas status
                    link.classList.remove('completed', 'disabled');
                    if (index !== activeIndex) {
                        link.classList.remove('active');
                    }

                    const baseRoute = link.dataset.route;

                    // Status selesai (untuk warna hijau)
                    const isCompletedByData = index <= highestCompletedIndex;

                    // Status sudah dilewati (untuk navigasi mundur/warna)
                    const isPassed = index < activeIndex;

                    // 2. Tentukan apakah link bisa diklik (isAccessible):

                    let isAccessible = isPassed; // Default: Navigasi mundur selalu ON

                    // Navigasi Maju (berdasarkan highestCompletedIndex)
                    if (index === 0) { // Step 1
                        isAccessible = true;
                    } else if (index === 1) { // Step 2
                        // Akses Step 2 jika Step 1 selesai (highestCompletedIndex >= 0)
                        isAccessible = isAccessible || (highestCompletedIndex >= 0);
                    } else if (index === 2) { // Step 3
                        // Akses Step 3 jika Step 2 selesai (highestCompletedIndex >= 1)
                        isAccessible = isAccessible || (highestCompletedIndex >= 1);
                    }

                    if (isAccessible) {
                        link.href = `${baseRoute}?draft_id=${draftId}`;

                        // Terapkan kelas 'completed' (HIJAU) jika sudah selesai (data) ATAU sudah dilewati
                        // DAN BUKAN step yang sedang aktif
                        if ((isCompletedByData || isPassed) && index !== activeIndex) {
                            link.classList.add('completed');
                        }
                    } else {
                        // Jika index lebih besar dari yang bisa diakses
                        link.classList.add('disabled');
                        link.href = '#';
                    }
                });
            }

            // --- INSIALISASI ---
            if (typeof idbInspeksi !== 'undefined') {
                try {
                    await idbInspeksi.init([storeName]);
                    if (draftId) {
                        const draftData = await idbInspeksi.restoreData(storeName, draftId);
                        updateStepperUI(draftData);
                    } else {
                        updateStepperUI(null);
                    }
                } catch (error) {
                    console.error("Gagal inisialisasi IndexedDB untuk stepper:", error);
                    updateStepperUI(null);
                }
            } else {
                console.error("idb-inspeksi.js tidak ditemukan. Pastikan sudah dimuat di layout utama.");
                updateStepperUI(null);
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/inspeksi/index.blade.php ENDPATH**/ ?>