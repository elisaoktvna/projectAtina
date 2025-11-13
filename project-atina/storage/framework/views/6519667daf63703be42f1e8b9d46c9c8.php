<?php $__env->startSection('content'); ?>
    <div class="container mt-4" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0"><i class="bi bi-check2-circle me-2"></i>Formulir Persetujuan Pendaftaran</h3>
            </div>
            <div class="card-body p-4">

                <?php if(session('success')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-danger">
                        <strong>Gagal!</strong> <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <div class="alert alert-light border">
                    <p class="mb-1"><strong>No. Registrasi:</strong> <?php echo e($registration->reg); ?></p>
                    <p class="mb-0"><strong>Nama Tambak:</strong> <?php echo e($registration->draft_data['nama_tambak'] ?? 'N/A'); ?>

                    </p>
                </div>

                <p class="mt-3">Anda akan menyetujui pendaftaran ini. Silakan lengkapi data di bawah ini untuk finalisasi.
                </p>
                <hr>

                <form action="<?php echo e(route('approval.approve', $registration->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label for="code" class="form-label"><strong>Kode Tambak Final (Otomatis)</strong></label>

                        <input type="text" class="form-control form-control-lg"
                            id="code" name="code" value="<?php echo e($previewCode); ?>" disabled
                            style="text-transform: uppercase; background-color: #e9ecef;">

                        <div class="form-text">Kode ini di-generate otomatis oleh sistem berdasarkan Kecamatan.</div>

                        <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="mb-3">
                        <label for="registered_by_initials" class="form-label"><strong>Inisial Internal
                                Pendaftar</strong></label>
                        <input type="text" class="form-control <?php $__errorArgs = ['registered_by_initials'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            id="registered_by_initials" name="registered_by_initials"
                            value="<?php echo e(old('registered_by_initials')); ?>" style="text-transform: uppercase;"
                            placeholder="Contoh: Eco, dll">
                        <div class="form-text">Inisial petugas internal yang pertama kali mendaftarkan.</div>
                        <?php $__errorArgs = ['registered_by_initials'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    
                    <div class="mb-3">
                        <label for="farm_status" class="form-label"><strong>Status Tambak</strong></label>
                        <select name="farm_status" id="farm_status" class="form-select <?php $__errorArgs = ['farm_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">

                            
                            <option value="active" <?php if(old('farm_status', 'active') == 'active'): ?> selected <?php endif; ?>>Aktif</option>

                            <option value="inactive" <?php if(old('farm_status') == 'inactive'): ?> selected <?php endif; ?>>Tidak Aktif</option>

                            
                            <option value="other" <?php if(old('farm_status') == 'other'): ?> selected <?php endif; ?>>Lainnya</option>

                        </select>
                        <?php $__errorArgs = ['farm_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <a href="<?php echo e(route('approval.detail', $registration->id)); ?>" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi & Buat Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/approvals/approval.blade.php ENDPATH**/ ?>