@extends('layout.inspektur.app')

@section('content')
<div class="container mt-5" style="max-width: 900px;">
    <div class="card shadow-lg border-0" style="border-radius: 1rem;">
        <div class="card-body p-4 p-lg-5">

            {{-- Tampilan Loading Awal --}}
            <div id="loader" class="text-center">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Memeriksa draf pendaftaran yang tersimpan...</p>
            </div>

            {{-- Konten Utama Setelah Loading --}}
            <div id="draft-options" class="d-none">
                {{-- Bagian Header dengan Judul dan Tombol Hapus Semua --}}
                <div id="draft-header" class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <h2 class="card-title mb-0">Pendaftaran Tambak</h2>
                        <p class="text-muted mb-0" id="draft-subtitle">Lanjutkan draf atau buat pendaftaran baru.</p>
                    </div>
                    {{-- Tombol Hapus Semua akan muncul di sini jika ada draf --}}
                    <div id="delete-all-container"></div>
                </div>

                {{-- Kontainer untuk daftar draf yang bisa di-scroll --}}
                <div id="draft-list-container" class="mb-4">
                    <div id="draft-list" class="row g-3">
                        {{-- Kartu Draf akan diisi oleh JavaScript di sini --}}
                    </div>
                </div>

                {{-- Tampilan jika tidak ada draf --}}
                <div id="no-draft-view" class="d-none text-center py-5">
                    <i class="bi bi-file-earmark-text" style="font-size: 4rem; color: #6c757d;"></i>
                    <h4 class="mt-3">Tidak Ada Draf Tersimpan</h4>
                    <p class="text-muted">Sepertinya belum ada pendaftaran yang Anda mulai.</p>
                </div>

                <div class="text-center pt-3 border-top">
                    <p class="text-muted mb-2">Siap untuk memulai?</p>
                    <a href="{{ route('registration.step1.create') }}" class="btn btn-lg btn-success rounded-pill px-4">
                        <i class="bi bi-plus-circle-fill me-2"></i> Buat Pendaftaran Baru
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT SECTION --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/idb.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', async function() {
    await idb.initDraft();
    const drafts = await idb.getAllDrafts('step1');

    const loader = document.getElementById('loader');
    const draftOptions = document.getElementById('draft-options');
    const draftList = document.getElementById('draft-list');
    const draftSubtitle = document.getElementById('draft-subtitle');
    const noDraftView = document.getElementById('no-draft-view');
    const draftListContainer = document.getElementById('draft-list-container');
    const deleteAllContainer = document.getElementById('delete-all-container');

    if (drafts && drafts.length > 0) {
        // Tampilkan subtitle dengan jumlah draf
        draftSubtitle.textContent = `Anda memiliki ${drafts.length} pendaftaran yang belum selesai.`;

        // Buat dan tampilkan tombol "Hapus Semua"
        const deleteAllButton = document.createElement('button');
        deleteAllButton.className = 'btn btn-outline-danger btn-sm';
        deleteAllButton.innerHTML = '<i class="bi bi-trash3 me-2"></i> Hapus Semua Draf';
        deleteAllButton.id = 'delete-all-btn';
        deleteAllContainer.appendChild(deleteAllButton);

        // Loop dan tampilkan setiap kartu draf
        drafts.forEach(draft => {
            const farmName = draft.nama_tambak || '(Nama tambak belum diisi)';
            const regKey = draft.reg;

            const cardHTML = `
                <div class="col-12 col-md-6" data-draft-card="${regKey}">
                    <div class="card h-100 card-hover-shadow">
                        <div class="card-body d-flex flex-column text-start p-3">
                            <h5 class="card-title text-primary text-truncate">${farmName}</h5>
                            <p class="card-text text-muted mb-3 small">Kode Registrasi: <strong>${regKey}</strong></p>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="{{ route('registration.step1.create') }}?reg=${regKey}" class="btn btn-primary btn-sm px-3">Lanjutkan</a>
                                <button type="button" class="btn btn-outline-danger btn-sm delete-draft-btn" data-reg="${regKey}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;
            draftList.insertAdjacentHTML('beforeend', cardHTML);
        });

    } else {
        // Jika tidak ada draf, tampilkan pesan khusus
        draftSubtitle.classList.add('d-none');
        draftListContainer.classList.add('d-none');
        noDraftView.classList.remove('d-none');
    }

    loader.classList.add('d-none');
    draftOptions.classList.remove('d-none');

    // --- EVENT LISTENERS ---

    // Event Listener untuk tombol hapus per draf
    draftList.addEventListener('click', async function(e) {
        const deleteButton = e.target.closest('.delete-draft-btn');
        if (!deleteButton) return;
        const regToDelete = deleteButton.dataset.reg;

        const result = await Swal.fire({
            title: `Hapus Draf ${regToDelete}?`,
            text: "Draf ini akan dihapus permanen dari semua step. Anda tidak bisa mengembalikannya.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (result.isConfirmed) {
            await idb.deleteAllDraftsForReg(regToDelete);
            const cardToRemove = draftList.querySelector(`[data-draft-card="${regToDelete}"]`);
            if (cardToRemove) cardToRemove.remove();
            Swal.fire('Dihapus!', `Draf ${regToDelete} telah dihapus.`, 'success');
            if (draftList.children.length === 0) {
                location.reload(); // Reload halaman agar tampilan menjadi "tidak ada draf"
            }
        } 
    });

    // Event Listener untuk tombol HAPUS SEMUA
    const deleteAllBtn = document.getElementById('delete-all-btn');
    if(deleteAllBtn){
        deleteAllBtn.addEventListener('click', async function() {
            const result = await Swal.fire({
                title: 'Hapus Semua Draf?',
                text: "Semua pendaftaran yang belum dikirim akan dihapus permanen dari browser ini. Tindakan ini tidak bisa dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Semua!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                await idb.deleteDatabase();
                Swal.fire('Berhasil!', 'Semua draf telah dihapus.', 'success')
                    .then(() => location.reload());
            }
        });
    }
});
</script>

{{-- Tambahan CSS untuk efek hover --}}
<style>
    .card-hover-shadow {
        transition: box-shadow .3s ease-in-out, transform .3s ease-in-out;
    }
    .card-hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
</style>
@endsection
