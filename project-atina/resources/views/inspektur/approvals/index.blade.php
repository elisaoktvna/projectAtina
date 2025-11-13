@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid mt-4"> {{-- Gunakan container-fluid untuk layout yang lebih lebar --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h3 class="mb-0"><i class="bi bi-list-check me-2"></i> Daftar Pendaftaran Menunggu Persetujuan</h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

        <div class="card-body">
            <form action="{{ route('approval.index') }}" method="GET" class="row align-items-center mb-3 g-3">
                {{-- Kolom Pencarian --}}
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari berdasarkan nomor REG...">
                        <button type="button" class="btn btn-primary" id="btnSearch">Cari</button>
                        @if(request('search'))
                            <a href="{{ route('approval.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </div>

                {{-- Dropdown Jumlah Data --}}
                <div class="col-md-3 col-lg-3">
                    <div class="input-group">
                        <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                        <select name="per_page" class="form-select" onchange="this.form.submit()">
                            @foreach ([10, 25, 50, 100] as $size)
                                <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                        <label class="input-group-text bg-light">Data</label>
                    </div>
                </div>

                {{-- Info Pagination --}}
                <div class="col-md-3 col-lg-4 text-md-end text-center">
                    <small class="text-muted">
                        Menampilkan <strong>{{ $registrations->firstItem() }}</strong> - <strong>{{ $registrations->lastItem() }}</strong>
                        dari <strong>{{ $registrations->total() }}</strong> data
                    </small>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No. REG</th>
                            <th scope="col">Nama Tambak</th>
                            <th scope="col">Inspektur</th>
                            <th scope="col">Tanggal Pengajuan</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <!-- PENTING: beri id dataBody supaya JS bisa update isi tabel -->
                    <tbody id="dataBody">
                        @forelse ($registrations as $registration)
                            <tr>
                                <td><strong>{{ $registration->reg }}</strong></td>
                                <td>{{ $registration->nama_tambak ?? 'N/A' }}</td>
                                <td>{{ $registration->inspector->nama ?? 'N/A' }}</td>
                                <td>{{ $registration->created_at->format('d M Y, H:i') }}</td>
                                <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                <td class="text-center">
                                    <a href="{{ route('approval.detail', $registration->id) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail & Proses
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada pendaftaran yang menunggu persetujuan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
            {{-- Tampilkan link pagination di luar div table-responsive --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
</div>
<script>
    (function(){
        const input = document.getElementById('searchInput');
        const tbody = document.getElementById('dataBody');
        let timer = null;

        if (!input || !tbody) {
            console.error('Element #searchInput atau #dataBody tidak ditemukan di DOM.');
            return;
        }

        input.addEventListener('keyup', function() {
            clearTimeout(timer);
            const q = this.value;

            // debounce 350ms agar tidak spam server tiap ketik
            timer = setTimeout(() => {
                const url = `{{ route('approval.search') }}?q=${encodeURIComponent(q)}`;

                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => {
                        if (!res.ok) throw new Error('Network response was not ok');
                        return res.json();
                    })
                    .then(data => {
                        tbody.innerHTML = '';

                        if (!data || data.length === 0) {
                            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada hasil ditemukan</td></tr>`;
                            return;
                        }

                        data.forEach(item => {
                        const kode = item.kode_inspeksi ?? 'N/A';
                        const tambak = item.pond?.name_of_farm ?? 'N/A';
                        const petani = item.pond?.farmer?.name_of_farmer ?? 'N/A';
                        const tanggal = item.created_at ? new Date(item.created_at).toLocaleString('id-ID') : '-';

                        tbody.innerHTML += `
                            <tr>
                                <td><strong>${escapeHtml(kode)}</strong></td>
                                <td>${escapeHtml(tambak)}</td>
                                <td>${escapeHtml(petani)}</td>
                                <td>${escapeHtml(tanggal)}</td>
                                <td><span class="badge bg-warning text-dark">Menunggu Persetujuan</span></td>
                                <td class="text-center">
                                    <a href="/inspeksi/approval/${item.id}/detail" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail & Proses
                                    </a>
                                </td>
                            </tr>
                        `;
                    });

                    .catch(err => {
                        console.error('Fetch error:', err);
                        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-3">Gagal mengambil data.</td></tr>`;
                    });
            }, 350);
        });

        // helper sederhana untuk mencegah injection (nilai dari server kita anggap aman, tapi tetap)
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    })();
    document.getElementById('btnSearch').addEventListener('click', () => {
        input.dispatchEvent(new Event('keyup'));
    });
</script>

@endsection
