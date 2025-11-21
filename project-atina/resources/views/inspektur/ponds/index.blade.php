@extends('layout.inspektur.app')

@section('content')
    <div class="container-fluid py-4"> {{-- Diubah ke container-fluid agar lebih lebar --}}

        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold"><i class="bi bi-view-list me-2"></i> Daftar Tambak Terverifikasi</h3>
            {{-- Tombol Refresh --}}
            <a href="{{ route('ponds.index') }}" class="btn text-white" style="background:#3f51b5;">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        <div class="card shadow-sm border-0">

            {{-- HEADER BIRU BARU --}}
            <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i> Data Dokumen Tambak yang Telah Disetujui
            </div>

            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Form Pencarian, Dropdown Per Page & Info Pagination --}}
                <form action="{{ route('ponds.index') }}" method="GET" class="row align-items-center mb-3 g-3">

                    {{-- Kolom Pencarian --}}
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Cari kode atau nama tambak...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            @if (request('search'))
                                <a href="{{ route('ponds.index') }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>

                    {{-- Dropdown Jumlah Data --}}
                    <div class="col-md-3 col-lg-3">
                        <div class="input-group">
                            <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                            <select name="per_page" class="form-select" onchange="this.form.submit()">
                                @foreach ([10, 20, 50, 100] as $size)
                                    <option value="{{ $size }}"
                                        {{ request('per_page', 20) == $size ? 'selected' : '' }}>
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
                            Menampilkan <strong>{{ $ponds->firstItem() ?? 0 }}</strong> -
                            <strong>{{ $ponds->lastItem() ?? 0 }}</strong>
                            dari <strong>{{ $ponds->total() }}</strong> data
                        </small>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th style="width: 5%">No</th>
                                <th style="width: 15%">Kode Tambak</th>
                                <th style="width: 25%">Nama Tambak</th>
                                <th style="width: 25%">PDF Pendaftaran</th>
                                <th style="width: 25%">PDF Kesepakatan Budidaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ponds as $index => $pond)
                                <tr>
                                    {{-- Penomoran Pagination --}}
                                    <td class="text-center">{{ $ponds->firstItem() + $index }}</td>

                                    <td class="text-center"><strong>{{ $pond->code }}</strong></td>
                                    <td>{{ $pond->name_of_farm }}</td>

                                    <td class="text-center">
                                        {{-- INI ADALAH TOMBOL UNTUK MELIHAT PDF Pendaftaran --}}
                                        <a href="{{ route('ponds.view-pdf', $pond->code) }}" class="btn btn-info btn-sm"
                                            target="_blank">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                        </a>
                                    </td>

                                    <td class="text-center">
                                        {{-- INI ADALAH TOMBOL UNTUK MELIHAT PDF Kesepakatan Budidaya --}}
                                        <a href="{{ route('ponds.view-pdf-budidaya', $pond->code) }}"
                                            class="btn btn-info btn-sm" target="_blank">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada tambak yang terverifikasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINK --}}
                <div class="mt-4 mb-2 d-flex justify-content-center">
                    {{-- Gunakan appends untuk menjaga parameter pencarian dan per_page --}}
                    {{ $ponds->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
