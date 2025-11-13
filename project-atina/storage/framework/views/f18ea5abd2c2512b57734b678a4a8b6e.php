<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pendaftaran Tambak - <?php echo e($registration->reg); ?></title>
</head>
<body>

    

    <?php echo $__env->make('inspektur.registration.pdf.step1-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step2-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step3-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

     <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step4-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

     <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step5-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

     <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step6-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

     <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step7-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

     <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step8-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

     <div style="page-break-after: always;"></div>

    <?php echo $__env->make('inspektur.registration.pdf.step9-pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>



</body>
</html>
<?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/registration/pdf/report.blade.php ENDPATH**/ ?>