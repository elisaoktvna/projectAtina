<?php $__env->startPush('styles'); ?>
    <style>
        /* Style baru untuk area scroll dan card draft */
        .draft-scroll-area {
            max-height: 60vh; /* Batasi tinggi maksimal, misal 60% dari tinggi viewport */
            overflow-y: auto; /* Tambahkan scrollbar jika konten melebihi max-height */
            padding-right: 10px; /* Beri sedikit ruang untuk scrollbar */
        }

        .draft-card {
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            padding: 1rem;
            margin-bottom: 0.75rem;
            transition: box-shadow .15s ease-in-out, border-color .15s ease-in-out;
        }
        .draft-card:hover {
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
            border-color: #b3c1d1;
        }

        .draft-card .draft-info h6 {
            font-weight: 600;
            color: #212529;
        }

        .draft-actions {
            border-top: 1px solid #e9ecef;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="card-title">Mulai Inspeksi</h4>
                <p class="card-category">Lanjutkan draft yang tersimpan atau mulai inspeksi baru.</p>
            </div>
            <a href="<?php echo e(route('inspeksi.step1.create')); ?>" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Lakukan Inspeksi Baru
            </a>
        </div>
        <div class="card-body">
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Draft Tersimpan</h5>
                <button class="btn btn-danger btn-sm" id="btn-delete-all-drafts" style="display: none;">
                    <i class="bi bi-trash-fill me-1"></i> Hapus Semua
                </button>
            </div>

            
            <div class="draft-scroll-area" id="draft-list-container">
                
            </div>

            
            <div id="loading-indicator" class="text-center p-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat draft...</p>
            </div>

            
            <div id="no-draft-message" class="text-center p-5" style="display: none;">
                <i class="bi bi-journal-x fs-1 text-muted"></i>
                <h5 class="mt-3">Tidak Ada Draft Tersimpan</h5>
                <p class="text-muted">Silakan mulai inspeksi baru.</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    $(document).ready(async function() {
        const container = $('#draft-list-container');
        const loadingIndicator = $('#loading-indicator');
        const noDraftMessage = $('#no-draft-message');
        const btnDeleteAll = $('#btn-delete-all-drafts');
        const storeName = 'drafts_inspeksi';

        if (typeof idbInspeksi === 'undefined') {
            loadingIndicator.hide();
            noDraftMessage.show().find('p').text('Gagal memuat pustaka database lokal.');
            return;
        }

        await idbInspeksi.init([storeName]);
        const allDrafts = await idbInspeksi.getAll(storeName);

        loadingIndicator.hide();

        if (allDrafts.length === 0) {
            noDraftMessage.show();
        } else {
            btnDeleteAll.show(); // Tampilkan tombol Hapus Semua jika ada draft
            allDrafts.forEach(draft => {
                let continueUrl = `<?php echo e(route('inspeksi.step1.create')); ?>?draft_id=${draft.id}`;
                let progressText = "Tersimpan di: <strong>Step 1</strong>";

                if (draft.step2_completed) {
                    continueUrl = `<?php echo e(route('inspeksi.step3.create')); ?>?draft_id=${draft.id}`;
                    progressText = "Tersimpan di: <strong>Step 3</strong>";
                } else if (draft.step1_completed) {
                    continueUrl = `<?php echo e(route('inspeksi.step2.create')); ?>?draft_id=${draft.id}`;
                    progressText = "Tersimpan di: <strong>Step 2</strong>";
                }

                // Variabel 'isComplete' dan 'statusBadge' masih dipertahankan untuk info visual
                const isComplete = draft.step1_completed && draft.step2_completed;
                const statusBadge = isComplete ? `<span class="badge bg-success">Siap Dikirim</span>` : `<span class="badge bg-warning text-dark">Belum Selesai</span>`;

                // [DIHAPUS] Logika const submitButtonHtml telah dihapus dari sini

                const draftCard = `
                    <div class="draft-card" id="draft-card-${draft.id}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="draft-info">
                                <h6 class="mb-1">Kode Tambak: ${draft.identifier || 'Belum dipilih'}</h6>
                                <p class="mb-1 text-muted">Petani: ${draft.nama_petani_utama || 'N/A'}</p>
                            </div>
                            ${statusBadge}
                        </div>
                        <div class="draft-actions d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <small class="text-muted">${progressText}</small>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-danger btn-sm btn-delete-draft" data-draft-id="${draft.id}" title="Hapus Draft Ini"><i class="bi bi-trash"></i></button>
                                <a href="${continueUrl}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil-square"></i> Lanjutkan</a>
                                </div>
                        </div>
                    </div>`;
                container.append(draftCard);
            });
        }

        // ========================================================
        //  EVENT LISTENERS UNTUK AKSI HAPUS
        // ========================================================

        // [PERBAIKAN HAPUS SATU DRAFT]
        container.on('click', '.btn-delete-draft', async function() {
            const button = $(this);
            const draftIdToDelete = button.attr('data-draft-id');
            const draftCard = $(`#draft-card-${draftIdToDelete}`);

            const result = await Swal.fire({
                title: 'Anda yakin?',
                text: "Draft ini akan dihapus secara permanen dari perangkat Anda!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                try {
                    // Langkah 1: Hapus dari database
                    await idbInspeksi.deleteData(storeName, draftIdToDelete);

                    // Langkah 2: HANYA jika database berhasil, hapus UI dan beri notif sukses
                    draftCard.fadeOut(300, function() {
                        $(this).remove();
                        if (container.children().length === 0) {
                            noDraftMessage.show();
                            btnDeleteAll.hide();
                        }
                    });
                    Swal.fire('Terhapus!', 'Draft telah dihapus.', 'success');

                } catch (error) {
                    // Langkah 3: Jika database gagal, tampilkan error dan JANGAN HAPUS KARTU
                    console.error("Gagal menghapus draf dari IDB:", error);
                    Swal.fire(
                        'Gagal!',
                        'Terjadi kesalahan saat menghapus draf dari database lokal.',
                        'error'
                    );
                }
            }
        });

        // [PERBAIKAN HAPUS SEMUA DRAFT]
        btnDeleteAll.on('click', async function() {
            const result = await Swal.fire({
                title: 'Hapus SEMUA Draft?',
                text: "Tindakan ini tidak dapat dibatalkan. Semua inspeksi yang belum terkirim akan hilang.",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Semua!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                try {
                    // Langkah 1: Hapus dari database
                    await idbInspeksi.clearStore(storeName);

                    // Langkah 2: HANYA jika database berhasil, bersihkan UI dan beri notif sukses
                    container.fadeOut(300, function() {
                        $(this).empty().show();
                        noDraftMessage.show();
                        btnDeleteAll.hide();
                    });
                    Swal.fire('Berhasil!', 'Semua draft telah dihapus.', 'success');

                } catch (error) {
                    // Langkah 3: Jika database gagal, tampilkan error
                    console.error("Gagal membersihkan store IDB:", error);
                    Swal.fire(
                        'Gagal!',
                        'Terjadi kesalahan saat menghapus semua draf.',
                        'error'
                    );
                }
            }
        });

        // [DIHAPUS] Seluruh event listener 'container.on('click', '.btn-submit-draft', ...)' telah dihapus.

    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layout.inspektur.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\MIF Semester 5\Apk Atina\projectAtina\project-atina\resources\views/inspektur/inspeksi/start.blade.php ENDPATH**/ ?>