<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Manajemen Pengguna</h3>
            <a href="<?php echo e(route('pengguna.create')); ?>" class="btn btn-primary">Tambah Pengguna</a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($users->firstItem() + $index); ?></td>
                                    <td><?php echo e($user->nama); ?></td>
                                    <td><?php echo e($user->username); ?></td>
                                    <td>
                                        <?php switch($user->role->name):
                                            case ('inspektur_admin'): ?>
                                                Admin
                                            <?php break; ?>

                                            <?php case ('inspektur_petugas'): ?>
                                                Petugas
                                            <?php break; ?>

                                            <?php case ('inspektur_approved'): ?>
                                                Approver
                                            <?php break; ?>

                                            <?php default: ?>
                                                
                                                <?php echo e($user->role->name); ?>

                                        <?php endswitch; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo e(route('pengguna.edit', $user->id)); ?>"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="<?php echo e(route('pengguna.destroy', $user->id)); ?>" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada data pengguna.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <?php echo e($users->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\ProjectAtina\project-atina\resources\views/inspektur/setting/pengguna/index.blade.php ENDPATH**/ ?>