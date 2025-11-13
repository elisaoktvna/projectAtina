<?php $__env->startSection('content'); ?>

<div class="container mt-4 mb-5">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 1000px; min-height: 550px;">
        <div class="card-header bg-primary text-white text-center py-3 rounded-top">
            <h5 class="mb-0" style="font-size: 24px;">Tambah Desa</h5>
        </div>

        <div class="card-body px-5 py-5">
            <form action="<?php echo e(route('villages.store')); ?>" method="POST" id="form">
                <?php echo csrf_field(); ?>

                <!-- Pilih Kabupaten -->
                <div class="row mb-4">
                    <label class="col-md-3 col-form-label fw-semibold">Kabupaten</label>
                    <div class="col-md-9">
                        <select name="regency_id" id="regency" class="form-select form-select-lg" required>
                            <option value="" disabled selected>Pilih Kabupaten</option>
                            <?php $__currentLoopData = $regencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $regency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($regency->id); ?>"><?php echo e($regency->regency_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                <!-- Pilih Kecamatan -->
                <div class="row mb-4">
                    <label class="col-md-3 col-form-label fw-semibold">Kecamatan</label>
                    <div class="col-md-9">
                        <select name="subdistrict_id" id="subdistrict" class="form-select form-select-lg" required>
                            <option value="" disabled selected>Pilih Kecamatan</option>
                        </select>
                    </div>
                </div>

                <!-- Nama Desa -->
                <div class="row mb-4">
                    <label class="col-md-3 col-form-label fw-semibold">Nama Desa</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control form-control-lg" name="village_name"
                            placeholder="Masukkan nama desa" required>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-center gap-3 mt-5">
                    <a href="<?php echo e(route('villages.index')); ?>" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#regency').on('change', function() {
        var regencyId = $(this).val();
        $('#subdistrict').html('<option value="">Memuat...</option>');

        $.ajax({
            url: '/get-subdistricts/' + regencyId,
            type: 'GET',
            success: function(data) {
                $('#subdistrict').empty().append('<option value="" disabled selected>Pilih Kecamatan</option>');
                $.each(data, function(key, subdistrict) {
                    $('#subdistrict').append('<option value="' + subdistrict.id + '">' + subdistrict.subdistrict_name + '</option>');
                });
            }
        });
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/Inspektur/villages/create.blade.php ENDPATH**/ ?>