@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header Halaman & Tombol Kembali --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i> Riwayat Inspeksi Tambak</h3>
                <p class="text-muted mb-0">Tambak: <strong>{{ $pond->name_of_farm }} ({{ $pond->code }})</strong></p>
            </div>
            <a href="{{ route('lembar-kerja.inspeksi.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tambak
            </a>
        </div>

        <div class="card shadow-sm border-0">

            {{-- HEADER BIRU BARU --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-journal-text me-2"></i> Daftar Laporan Inspeksi yang Disetujui
            </div>

            <div class="card-body">

                {{-- Form Pencarian, Dropdown Per Page & Info Pagination --}}
                <form action="{{ route('lembar-kerja.inspeksi.show', $pond->id) }}" method="GET"
                    class="row align-items-center mb-3 g-3">

                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Cari Kode Inspeksi...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            @if (request('search'))
                                <a href="{{ route('lembar-kerja.inspeksi.show', $pond->id) }}"
                                    class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>

                    {{-- Dropdown Jumlah Data --}}
                    <div class="col-md-3 col-lg-3">
                        <div class="input-group">
                            <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                            <select name="per_page" class="form-select" onchange="this.form.submit()">
                                @foreach ([5, 10, 20, 50] as $size)
                                    {{-- Default 10 (riwayat spesifik) --}}
                                    <option value="{{ $size }}"
                                        {{ request('per_page', 10) == $size ? 'selected' : '' }}>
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
                            Menampilkan <strong>{{ $inspections->firstItem() ?? 0 }}</strong> -
                            <strong>{{ $inspections->lastItem() ?? 0 }}</strong>
                            dari <strong>{{ $inspections->total() }}</strong> data
                        </small>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th style="width: 5%">No</th>
                                <th style="width: 25%">Kode Inspeksi</th>
                                <th style="width: 25%">Tanggal Laporan</th>
                                <th style="width: 25%">Diinspeksi Oleh</th>
                                <th style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inspections as $index => $inspection)
                                <tr>
                                    {{-- Penomoran Pagination --}}
                                    <td class="text-center">{{ $inspections->firstItem() + $index }}</td>

                                    <td class="text-center"><strong>{{ $inspection->kode_inspeksi }}</strong></td>
                                    <td class="text-center">{{ $inspection->created_at->translatedFormat('d F Y') }}</td>

                                    <td>{{ $inspection->inspector->nama ?? 'N/A' }}</td>

                                    <td class="text-center">
                                        {{-- Tombol ini mengarah ke PDF-nya --}}
                                        <a href="{{ route('lembar-kerja.inspeksi.pdf', $inspection->id) }}"
                                            class="btn btn-info btn-sm" target="_blank">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada laporan inspeksi yang
                                        disetujui untuk tambak ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINK --}}
                <div class="mt-4 mb-2 d-flex justify-content-center">
                    {{-- Gunakan appends untuk menjaga parameter pencarian dan per_page --}}
                    {{ $inspections->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
