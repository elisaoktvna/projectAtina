@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold"><i class="bi bi-list-check me-2"></i> Daftar Pendaftaran Menunggu Persetujuan</h3>
            {{-- Tombol Refresh --}}
            <a href="{{ route('approval.index') }}" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        <div class="card shadow-sm border-0">

            {{-- HEADER BIRU --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-person-badge me-2"></i> Pengajuan Pendaftaran Anggota Baru
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Form Pencarian (Menggunakan Tombol untuk memicu JS) --}}
                <form action="{{ route('approval.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                                class="form-control" placeholder="Cari berdasarkan nomor REG...">
                            {{-- Tombol Cari memanggil JS --}}
                            <button type="button" class="btn btn-primary" id="btnSearch">Cari</button>
                            @if (request('search'))
                                <a href="{{ route('approval.index') }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>

                    {{-- Info Pagination (Diletakkan di sini untuk konsistensi layout) --}}
                    <div class="col-md-6 col-lg-7 text-md-end text-center">
                        <small class="text-muted">
                            Menampilkan <strong>{{ $registrations->firstItem() ?? 0 }}</strong> -
                            <strong>{{ $registrations->lastItem() ?? 0 }}</strong>
                            dari <strong>{{ $registrations->total() }}</strong> data
                        </small>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 5%">No</th>
                                <th scope="col" style="width: 15%">No. REG</th>
                                <th scope="col" style="width: 25%">Nama Tambak</th>
                                <th scope="col" style="width: 20%">Inspektur</th>
                                <th scope="col" style="width: 15%">Tanggal Pengajuan</th>
                                <th scope="col" style="width: 10%">Status</th>
                                <th scope="col" class="text-center" style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        {{-- PENTING: beri id dataBody supaya JS bisa update isi tabel --}}
                        <tbody id="dataBody">
                            @forelse ($registrations as $index => $registration)
                                <tr>
                                    <td>{{ $registrations->firstItem() + $index }}</td>
                                    <td><strong>{{ $registration->reg }}</strong></td>
                                    <td>{{ $registration->nama_tambak ?? 'N/A' }}</td>
                                    <td>{{ $registration->inspector->nama ?? 'N/A' }}</td>
                                    <td>{{ $registration->created_at->format('d M Y, H:i') }}</td>
                                    <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                    <td class="text-center">
                                        <a href="{{ route('approval.detail', $registration->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Tidak ada pendaftaran yang menunggu persetujuan saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINK --}}
                <div class="mt-4 mb-2 d-flex justify-content-center">
                    {{-- Link ini hanya berfungsi pada load awal dan setelah reset --}}
                    {{ $registrations->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
    <script>
        (function() {
            const input = document.getElementById('searchInput');
            const tbody = document.getElementById('dataBody');
            let timer = null;

            // Pastikan route untuk detail sudah benar. Sesuaikan jika diperlukan.
            const detailRouteBase = '{{ url('inspeksi/approval') }}';

            if (!input || !tbody) {
                console.error('Element #searchInput atau #dataBody tidak ditemukan di DOM.');
                return;
            }

            input.addEventListener('keyup', function() {
                clearTimeout(timer);
                const q = this.value;

                // debounce 350ms agar tidak spam server tiap ketik
                timer = setTimeout(() => {
                    // Catatan: Jika Anda menggunakan pagination di controller,
                    // pencarian AJAX ini akan mengabaikan pagination saat ini.
                    const url = `{{ route('approval.search') }}?q=${encodeURIComponent(q)}`;

                    fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => {
                            if (!res.ok) throw new Error('Network response was not ok');
                            return res.json();
                        })
                        .then(data => {
                            tbody.innerHTML = ''; // Kosongkan tabel

                            if (!data || data.length === 0) {
                                tbody.innerHTML =
                                    `<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada hasil ditemukan</td></tr>`;
                                // Hapus link pagination manual jika ada
                                document.querySelector('.pagination')?.remove();
                                return;
                            }

                            // Tampilkan data hasil AJAX
                            data.forEach(item => {
                                const kode = item.reg ?? 'N/A';
                                const tambak = item.nama_tambak ?? 'Tidak Ada Nama';
                                const inspektur = item.inspector?.nama ?? 'N/A';
                                // Mengubah format tanggal agar lebih rapi
                                const createdDate = item.created_at ? new Date(item
                                    .created_at).toLocaleDateString('id-ID', {
                                    day: 'numeric',
                                    month: 'short',
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                }) : '-';

                                tbody.innerHTML += `
                        <tr>
                            <td>#</td> {{-- Karena data AJAX tidak membawa index pagination, kita gunakan '#' --}}
                            <td><strong>${escapeHtml(kode)}</strong></td>
                            <td>${escapeHtml(tambak)}</td>
                            <td>${escapeHtml(inspektur)}</td>
                            <td>${escapeHtml(createdDate)}</td>
                            <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                            <td class="text-center">
                                <a href="${detailRouteBase}/${item.id}/detail" class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    `;
                            });
                        })
                        .catch(err => {
                            console.error('Fetch error:', err);
                            tbody.innerHTML =
                                `<tr><td colspan="7" class="text-center text-danger py-3">Gagal mengambil data.</td></tr>`;
                        });
                }, 350);
            });

            // helper sederhana untuk mencegah injection
            function escapeHtml(text) {
                if (text === null || text === undefined) return '';
                return String(text)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            document.getElementById('btnSearch').addEventListener('click', () => {
                input.dispatchEvent(new Event('keyup'));
            });
        })();
    </script>
@endsection
