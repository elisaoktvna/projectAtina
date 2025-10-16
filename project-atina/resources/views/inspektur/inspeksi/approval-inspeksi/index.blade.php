@extends('layout.inspektur.app') {{-- Sesuaikan dengan layout utama Anda --}}

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Daftar Persetujuan Laporan Inspeksi</h4>
                    <p class="card-text">Berikut adalah daftar laporan inspeksi yang menunggu persetujuan Anda.</p>
                </div>
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode Inspeksi</th>
                                    <th>Nama Tambak</th>
                                    <th>Petambak</th>
                                    <th>Tanggal Inspeksi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($inspections as $inspection)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $inspection->kode_inspeksi }}</strong></td>
                                        <td>{{ $inspection->pond->name_of_farm ?? 'N/A' }}</td>
                                        <td>{{ $inspection->pond->farmer->name_of_farmer ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($inspection->created_at)->translatedFormat('d F Y') }}</td>
                                        <td class="text-center">
                                            {{-- Tautan ini sesuai dengan route name 'show' Anda --}}
                                            <a href="{{ route('inspeksi.approval.show', $inspection->id) }}" class="btn btn-primary btn-sm">
                                                Tinjau & Bandingkan
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="mb-0">Tidak ada laporan inspeksi yang menunggu persetujuan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
