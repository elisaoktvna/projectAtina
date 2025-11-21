@extends('layout.inspektur.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">

            {{-- Header Halaman --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold"><i class="bi bi-check-circle-fill text-warning me-2"></i> Daftar Persetujuan Laporan Inspeksi</h3>
                <a href="{{ route('inspeksi.approval.index') }}" class="btn text-white" style="background:#3f51b5;">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
            </div>

            <div class="card shadow-sm border-0">
                {{-- HEADER BIRU --}}
                <div class="card-header text-white fw-bold" style="background:#3f51b5;">
                    <i class="bi bi-file-earmark-check me-2"></i> Laporan Inspeksi Menunggu Persetujuan
                </div>

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif

                    {{-- Form Pencarian, Dropdown & Info Pagination --}}
                    <form action="{{ route('inspeksi.approval.index') }}" method="GET" class="row align-items-center mb-3 g-3">

                        {{-- Kolom Pencarian --}}
                        <div class="col-md-6 col-lg-5">
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="Cari berdasarkan kode inspeksi...">
                                <button type="submit" class="btn btn-primary">Cari</button>
                                @if(request('search'))
                                    <a href="{{ route('inspeksi.approval.index') }}" class="btn btn-secondary">Reset</a>
                                @endif
                            </div>
                        </div>

                        {{-- Dropdown Jumlah Data --}}
                        <div class="col-md-3 col-lg-3">
                            <div class="input-group">
                                <label class="input-group-text bg-light fw-semibold">Tampilkan</label>
                                <select name="per_page" class="form-select" onchange="this.form.submit()">
                                    @foreach ([10, 20, 50, 100] as $size)
                                        <option value="{{ $size }}" {{ request('per_page', 20) == $size ? 'selected' : '' }}>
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
                                Menampilkan <strong>{{ $inspections->firstItem() ?? 0 }}</strong> - <strong>{{ $inspections->lastItem() ?? 0 }}</strong>
                                dari <strong>{{ $inspections->total() }}</strong> data
                            </small>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Kode Inspeksi</th>
                                    <th>Nama Tambak</th>
                                    <th>Petambak</th>
                                    <th>Tanggal Inspeksi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inspections as $index => $inspection)
                                    <tr>
                                        {{-- Penomoran Pagination --}}
                                        <td>{{ $inspections->firstItem() + $index }}</td>

                                        <td><strong>{{ $inspection->kode_inspeksi }}</strong></td>
                                        <td>{{ $inspection->pond->name_of_farm ?? 'N/A' }}</td>
                                        <td>{{ $inspection->pond->farmer->name_of_farmer ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($inspection->created_at)->translatedFormat('d F Y') }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('inspeksi.approval.show', $inspection->id) }}" class="btn btn-primary btn-sm">
                                                Tinjau & Proses
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="mb-0 text-muted">Tidak ada laporan inspeksi yang menunggu persetujuan.</p>
                                        </td>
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
    </div>
</div>


@endsection
