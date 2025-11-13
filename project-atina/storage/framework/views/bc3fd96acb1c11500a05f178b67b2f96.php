<?php $__env->startSection('content'); ?>
    <div class="container mt-4" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0"><i class="bi bi-check2-circle me-2"></i>Formulir Persetujuan Pendaftaran</h3>
            </div>
            <div class="card-body p-4">

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><strong>Gagal!</strong> <?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <div class="alert alert-light border">
                    <p class="mb-1"><strong>No. Registrasi:</strong> <?php echo e($registration->reg); ?></p>
                    <p class="mb-0"><strong>Nama Tambak:</strong> <?php echo e($registration->draft_data['nama_tambak'] ?? 'N/A'); ?></p>
                </div>

                <p class="mt-3">Anda akan menyetujui pendaftaran ini. Silakan lengkapi data di bawah ini untuk finalisasi.</p>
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
                        <label for="registered_by_initials" class="form-label"><strong>Inisial Internal Pendaftar</strong></label>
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


                    
                    
                    
                    <div class="mb-3">
                        <label for="signature-canvas" class="form-label"><strong>Tanda Tangan Approver (PT. ATINA)</strong></label>
                        <div class="w-100 border rounded" style="background-color: #f8f9fa;">
                            <canvas id="signature-canvas" class="signature-canvas"
                                style="width:100%; height:150px;"></canvas>
                        </div>
                        <button type="button" id="clear-signature" class="btn btn-outline-warning btn-sm mt-2">
                            <i class="bi bi-eraser me-1"></i> Hapus Tanda Tangan
                        </button>

                        
                        <input type="hidden" name="ttd_approver" id="ttd_approver_input">

                        <?php $__errorArgs = ['ttd_approver'];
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




<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('signature-canvas');
        const hiddenInput = document.getElementById('ttd_approver_input');
        const clearBtn = document.getElementById('clear-signature');

        // Inisialisasi SignaturePad
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(248, 249, 250)', // Warna background canvas
            penColor: 'black'
        });

        // Fungsi untuk resize canvas (penting untuk responsif)
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear(); // Hapus TTD saat resize
            hiddenInput.value = ''; // Kosongkan input
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas(); // Panggil saat halaman pertama kali dimuat

        // Simpan data TTD ke input tersembunyi setiap selesai menulis
        signaturePad.addEventListener('endStroke', () => {
            if (!signaturePad.isEmpty()) {
                hiddenInput.value = signaturePad.toDataURL('image/png');
            }
        });

        // Aksi tombol Hapus
        clearBtn.addEventListener('click', () => {
            signaturePad.clear();
            hiddenInput.value = '';
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\project\projectAtina\project-atina\resources\views/inspektur/approvals/approval.blade.php ENDPATH**/ ?>