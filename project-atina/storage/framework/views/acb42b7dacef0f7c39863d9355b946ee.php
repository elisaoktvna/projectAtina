<?php $__env->startPush('styles'); ?>
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single { height: 38px; border: 1px solid #ced4da; padding-top: 5px;}
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
        .stepper{display:flex;justify-content:center;align-items:flex-start;margin:30px auto;position:relative;max-width:800px;width:100%;gap:10px}.stepper .step{display:flex;flex-direction:column;align-items:center;text-decoration:none;color:#6c757d;position:relative;flex:1}.stepper .step .circle{display:flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:50%;background:#ccc;color:#fff;font-weight:700;font-size:15px;z-index:2;transition:all .4s ease}.stepper .step p{margin-top:10px;font-size:14px;font-weight:500;text-align:center}.stepper .step.active .circle{background:#0d6efd}.stepper .step.active p{color:#0d6efd;font-weight:600}.stepper .step.completed .circle{background:#198754}.stepper .step.completed p{color:#198754}.stepper .step::after{content:"";position:absolute;top:21px;left:calc(50% + 21px);width:calc(100% - 42px);height:3px;background:#dee2e6;z-index:1;transition:background .4s ease}.stepper .step:last-child::after{display:none}.stepper .step.completed::after{background:#198754}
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
        // Fallback jika route tidak ditemukan (misalnya halaman index)
        if ($activeIndex === false) $activeIndex = -1;
    ?>

    <div class="stepper" id="stepper">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $classes = '';
                if ($i === $activeIndex) $classes = 'active';
                elseif ($i < $activeIndex) $classes = 'completed';
            ?>

            
            <a href="<?php echo e($activeIndex >= $i ? route($step['route'], ['kode_inspeksi' => request()->get('kode_inspeksi')]) : '#'); ?>" class="step <?php echo e($classes); ?>">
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
    
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/inspeksi/index.blade.php ENDPATH**/ ?>