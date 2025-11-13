<?php $__env->startSection('content'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <?php
        // Ambil REG dari URL, jika ada
        $currentReg = request()->query('reg');
        $currentRoute = request()->route()->getName();

        // Struktur baru dengan 'children' untuk step 4 dan turunannya
        $steps = [
            ['label' => 'Formulir Pendaftaran', 'route' => 'registration.step1.create'],
            ['label' => 'Pernyataan Petani', 'route' => 'registration.step2.create'],
            ['label' => 'Pertanyaan Pengelola', 'route' => 'registration.step3.create'],
            [
                'label' => 'Pertanyaan Pendega', // Label folder utama
                'route' => 'registration.step4.create', // Halaman pertama di folder ini
                'children' => [
                    // Anak-anak dari Step 4
                    ['label' => 'Pendega', 'route' => 'registration.step4.create'],
                    ['label' => 'Teknis Budidaya', 'route' => 'registration.step5.create'],
                    ['label' => 'Panen & Pasca Panen', 'route' => 'registration.step6.create'],
                    ['label' => 'Pencatatan', 'route' => 'registration.step7.create'],
                    ['label' => 'Gambar Tambak & Memo Laporan', 'route' => 'registration.step8.create'],
                    ['label' => 'Peta Tambak', 'route' => 'registration.step9.create'],
                    ['label' => 'Data Final & Persetujuan', 'route' => 'registration.step10.create'],
                    // Tambahkan step 7, 8, 9 di sini jika ada
                ],
            ],
            // Tambahkan step utama lainnya di sini jika ada (misal: Step 10: Finalisasi)
        ];

        // Logika baru untuk menemukan step aktif, termasuk di dalam children
        $activeIndex = -1;
        foreach ($steps as $i => $step) {
            // Cek apakah route utama cocok
            if ($step['route'] === $currentRoute) {
                $activeIndex = $i;
                break;
            }
            // Jika tidak, cek apakah route ada di dalam children
            if (isset($step['children'])) {
                foreach ($step['children'] as $child) {
                    if ($child['route'] === $currentRoute) {
                        $activeIndex = $i; // Parent-nya yang dianggap aktif
                        break 2; // Keluar dari kedua loop
                    }
                }
            }
        }
    ?>

    <div class="stepper" id="stepper">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $classes = '';
                // Tentukan status step hanya berdasarkan REG dan index aktif
                if ($currentReg || $i === 0) {
                    // Step 1 bisa aktif tanpa REG
                    if ($i < $activeIndex) {
                        $classes = 'completed';
                    } elseif ($i === $activeIndex) {
                        $classes = 'active';
                    }
                }
            ?>

            <a href="<?php echo e($currentReg ? route($step['route'], ['reg' => $currentReg]) : route($step['route'])); ?>"
                class="step <?php echo e($classes); ?>" data-step-index="<?php echo e($i); ?>">
                <div class="circle"><?php echo e($i + 1); ?></div>
                <p><?php echo e($step['label']); ?></p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4">
        <?php echo $__env->yieldContent('registration-content'); ?>
    </div>

    
    <style>
        /* ... (Seluruh kode CSS Anda tetap sama, tidak perlu diubah) ... */
        .stepper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            margin: 30px auto;
            position: relative;
            max-width: 1000px;
            width: 100%;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .stepper .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #6c757d;
            position: relative;
            flex: 1;
            transition: transform 0.3s ease;
        }

        .stepper .step:hover {
            transform: scale(1.05);
        }

        .stepper .step .circle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ccc;
            color: #fff;
            font-weight: bold;
            font-size: 15px;
            z-index: 2;
            transition: all 0.4s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .stepper .step p {
            margin-top: 10px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            max-width: 180px;
            line-height: 1.3;
            transition: color 0.3s ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stepper .step.active .circle {
            background: #0d6efd;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);
        }

        .stepper .step.active p {
            color: #0d6efd;
            font-weight: 600;
        }

        .stepper .step.completed .circle {
            background: #198754;
        }

        .stepper .step.completed p {
            color: #198754;
            font-weight: 600;
        }

        .stepper .step::after {
            content: "";
            position: absolute;
            top: 21px;
            left: calc(50% + 21px);
            width: calc(100% - 42px);
            height: 3px;
            background: #dee2e6;
            z-index: 1;
            transition: background 0.4s ease;
        }

        .stepper .step:last-child::after {
            display: none;
        }

        .stepper .step.completed::after {
            background: #198754;
        }

        @media (max-width: 768px) {
            .stepper {
                justify-content: flex-start;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding: 10px 5px;
                gap: 30px;
                scrollbar-width: thin;
            }

            .stepper::-webkit-scrollbar {
                height: 6px;
            }

            .stepper::-webkit-scrollbar-thumb {
                background: #ccc;
                border-radius: 10px;
            }

            .stepper .step {
                min-width: 140px;
                flex: none;
            }

            .stepper .step p {
                white-space: normal;
                overflow: visible;
                text-overflow: unset;
                font-size: 12px;
                max-width: 120px;
                text-align: center;
            }
        }
    </style>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('js/idb.js')); ?>"></script>
    <script>
        document.addEventListener("DOMContentLoaded", async function() { // <--- Pastikan 'async' ada
            const stepper = document.getElementById('stepper');
            const steps = stepper.querySelectorAll('.step');

            // --- BARU: Inisialisasi IndexedDB ---
            // Kita harus menunggu IDB siap sebelum menambahkan event listener
            try {
                await idb.initDraft();
            } catch (err) {
                console.error("Gagal menginisialisasi IndexedDB:", err);
                Swal.fire('Error Kritis', 'Gagal memuat database draf. Aplikasi mungkin tidak berfungsi.',
                    'error');
                return; // Hentikan eksekusi jika IDB gagal
            }
            // --- AKHIR BLOK BARU ---

            const getActiveReg = () => {
                const urlParams = new URLSearchParams(window.location.search);
                const regFromUrl = urlParams.get('reg');
                if (regFromUrl) return regFromUrl;
                // Fallback jika 'reg' ada di input (meskipun di index.blade.php mungkin tidak ada)
                const regInput = document.getElementById('reg');
                return regInput ? regInput.value.trim() : null;
            };

            steps.forEach(stepLink => {
        stepLink.addEventListener('click', async function(event) { // 'async'
          // 1. LANGSUNG HENTIKAN NAVIGASI BAWAAN
          event.preventDefault();

          const stepIndex = parseInt(this.dataset.stepIndex, 10);
          const currentReg = getActiveReg();

          // Cek 1: Selalu izinkan kembali ke Step 1 (index 0)
          if (stepIndex === 0) {
            window.location.href = this.href; // Izinkan navigasi manual
            return;
          }

          // Cek 2: Jika target > Step 1 tapi REG tidak ada, blokir
          if (stepIndex > 0 && !currentReg) {
            Swal.fire({
              icon: 'warning',
              title: 'Akses Ditolak',
              text: 'Harap isi dan selesaikan Step 1 terlebih dahulu, terutama Nomor Pendaftaran (REG).',
            });
            return;
          }

          // --- INI LOGIKA PENGUNCIAN YANG SEBENARNYA ---

          // Untuk ke step 'stepIndex', kita harus cek 'stepIndex - 1'
          // Contoh: Klik Step 2 (index 1), kita cek step 1 (1-1 = 0? Bukan, harusnya step 1)
          // Klik Step 3 (index 2), kita cek step 2.

          // BUG FIX LOGIKA:
          // 'requiredStepNumber' adalah NOMOR step-nya, bukan index-nya.
          // Untuk klik Step 2 (index 1), kita harus cek step 1.
          // Untuk klik Step 3 (index 2), kita harus cek step 2.
          const requiredStepNumber = stepIndex; // stepIndex 1 -> step 1, stepIndex 2 -> step 2

          const storeToCheck = `step${requiredStepNumber}`;
          const flagToCheck = `step${requiredStepNumber}_completed`;

          try {
            // Lakukan pengecekan ke IDB
            const draftData = await idb.getDraft(currentReg, storeToCheck);

            if (draftData && draftData[flagToCheck]) {
              // JIKA LOLOS: Lakukan navigasi manual
              // PERBAIKAN BUG NAVIGASI: Pastikan REG terbawa
              const url = new URL(this.href);
              if (!url.searchParams.has('reg') && currentReg) {
                url.searchParams.set('reg', currentReg);
              }
              window.location.href = url.toString();
            } else {
              // JIKA GAGAL: Tampilkan alert
              Swal.fire({
                icon: 'error',
                title: 'Step Terkunci',
                text: `Anda harus menyelesaikan Step ${requiredStepNumber} terlebih dahulu untuk bisa melanjutkan.`,
              });
            }
          } catch (err) {
            console.error("Gagal membaca status step dari IDB:", err);
            Swal.fire('Error', 'Gagal memverifikasi status step. Navigasi dibatalkan.', 'error');
          }
        });
      });

            // Script untuk auto-scroll (tidak berubah)
            const activeStep = stepper.querySelector('.step.active');
            if (activeStep && window.innerWidth < 768) {
                activeStep.scrollIntoView({
                    behavior: 'smooth',
                    inline: 'center',
                    block: 'nearest'
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/index.blade.php ENDPATH**/ ?>