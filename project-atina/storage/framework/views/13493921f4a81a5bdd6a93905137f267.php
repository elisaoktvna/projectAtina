<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>Dashboard - Manajemen Atina</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="<?php echo e(asset('assets/img/atina.png')); ?>" rel="icon">
    <link href="<?php echo e(asset('asset/img/apple-touch-icon.png')); ?>" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?php echo e(asset('asset/vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('asset/vendor/bootstrap-icons/bootstrap-icons.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('asset/vendor/boxicons/css/boxicons.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('asset/vendor/quill/quill.snow.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('asset/vendor/quill/quill.bubble.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('asset/vendor/remixicon/remixicon.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('asset/vendor/simple-datatables/style.css')); ?>" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="<?php echo e(asset('asset/css/style.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <script>
        if ('serviceWorker' in navigator) {
            // Gunakan event 'load' agar tidak memblokir render halaman
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js') // Path /sw.js sudah benar
                    .then(reg => {
                        console.log('Service Worker berhasil didaftarkan dengan scope: ', reg.scope);
                    })
                    .catch(err => {
                        console.warn('Pendaftaran Service Worker gagal:', err);
                    });
            });
        }
    </script>
</head>

<body>

    <!-- ======= Header ======= -->
    <?php echo $__env->make('layout.inspektur.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <?php echo $__env->make('layout.inspektur.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- End Sidebar-->

    <main id="main" class="main">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-octagon me-1"></i>
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <?php echo $__env->make('layout.inspektur.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="<?php echo e(route('support.send')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="modal-header">
                        <h5 class="modal-title" id="supportModalLabel">Hubungi Support</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p>
                            Kirimkan pesan Anda langsung ke tim support.
                            Pesan ini akan dikirim dari email Anda yang terdaftar:
                            
                            <b><?php echo e(auth()->user()->email); ?></b>
                        </p>
                        <hr>

                        <div class="mb-3">
                            <label for="supportSubject" class="form-label">Subjek</label>
                            
                            <input type="text" class="form-control" id="supportSubject" name="subject"
                                value="Bantuan Aplikasi Inspeksi" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="supportMessage" class="form-label">Pesan Anda</label>
                            <textarea class="form-control" id="supportMessage" name="message" rows="5"
                                placeholder="Tolong jelaskan masalah yang Anda alami..." required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Vendor JS Files -->
    <script src="<?php echo e(asset('asset/vendor/apexcharts/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/chart.js/chart.umd.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/echarts/echarts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/quill/quill.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/simple-datatables/simple-datatables.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/tinymce/tinymce.min.js')); ?>"></script>
    <script src="<?php echo e(asset('asset/vendor/php-email-form/validate.js')); ?>"></script>

    <!-- Template Main JS File -->
    <script src="<?php echo e(asset('asset/js/main.js')); ?>"></script>
    <!-- Library SignaturePad -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="<?php echo e(asset('js/idb.js')); ?>"></script>
    <script src="<?php echo e(asset('js/idb-inspeksi.js')); ?>"></script>
    <script src="<?php echo e(asset('js/db_harvest.js')); ?>"></script>
    <!-- 2. Load Truk Pengirim (Sync) -->
    <script src="<?php echo e(asset('js/sync_harvest.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html>
<?php /**PATH D:\ProjectAtina\project-atina\resources\views/layout/inspektur/app.blade.php ENDPATH**/ ?>