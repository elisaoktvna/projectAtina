@extends('layout.inspektur.app') {{-- Pastikan path layout ini benar --}}

@section('content')
<div class="container py-4">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Detail Persetujuan: {{ $inspection->kode_inspeksi }}</h3>
            <p class="text-muted">Bandingkan data master dengan data hasil inspeksi. Perubahan ditandai dengan latar kuning.</p>
        </div>
        <a href="{{ route('inspeksi.approval.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- NOTIFIKASI ERROR JIKA ADA --}}
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <hr>

    {{-- KARTU PERBANDINGAN DATA UTAMA --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-exchange-alt me-2"></i>Perbandingan Data Utama</h5>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- Kolom Data Lama (Master) --}}
                <div class="col-md-6 border-end">
                    <h5 class="mb-3">Data Lama (Tersimpan)</h5>
                    <dl class="row">
                        <dt class="col-sm-5">Nama Pengelola</dt>
                        <dd class="col-sm-7">{{ $originalPond->farmer->name_of_farmer ?? 'N/A' }}</dd>
                        <dt class="col-sm-5">Nama Pendega</dt>
                        <dd class="col-sm-7">{{ $originalPond->farmer->name_of_caretaker ?? 'N/A' }}</dd>
                        <dt class="col-sm-5">Nama Anemer</dt>
                        <dd class="col-sm-7">{{ $originalPond->farmer->assistant_of_farmer ?? 'N/A' }}</dd>
                        <dt class="col-sm-5">Nama Tambak</dt>
                        <dd class="col-sm-7">{{ $originalPond->name_of_farm ?? 'N/A' }}</dd>
                    </dl>
                </div>

                {{-- Kolom Data Baru (Hasil Inspeksi) --}}
                <div class="col-md-6">
                    <h5 class="mb-3">Data Baru (Laporan)</h5>
                    <dl class="row">
                        @php
                            function compareAndHighlight($original, $new) {
                                return ($original != $new && !is_null($new)) ? 'bg-warning rounded px-2' : '';
                            }
                        @endphp
                        <dt class="col-sm-5">Nama Pengelola</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($originalPond->farmer->name_of_farmer, $form['name_of_farmer'] ?? null) }}">
                            {{ $form['name_of_farmer'] ?? 'Tidak diisi' }}
                        </dd>
                        <dt class="col-sm-5">Nama Pendega</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($originalPond->farmer->name_of_caretaker, $form['name_of_caretaker'] ?? null) }}">
                            {{ $form['name_of_caretaker'] ?? 'Tidak diisi' }}
                        </dd>
                        <dt class="col-sm-5">Nama Anemer</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($originalPond->farmer->assistant_of_farmer, $form['assistant_of_farmer'] ?? null) }}">
                            {{ $form['assistant_of_farmer'] ?? 'Tidak diisi' }}
                        </dd>
                        <dt class="col-sm-5">Nama Tambak</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($originalPond->name_of_farm, $form['name_of_farm'] ?? null) }}">
                            {{ $form['name_of_farm'] ?? 'Tidak diisi' }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- KARTU DATA TEBAR BENIH BARU --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-plus-circle me-2"></i>Data Tebar Benih Baru yang Akan Ditambahkan</h5>
        </div>
        <div class="card-body">
            @php
                // Fungsi helper untuk memeriksa apakah ada baris data yang valid
                $hasValidData = function ($data) {
                    if (!isset($data) || !is_array($data)) return false;
                    $filteredData = array_filter($data, fn($row) => !empty(array_filter((array)$row)));
                    return !empty($filteredData);
                };

                $winduExists = $hasValidData($form['windu_data'] ?? null);
                $bandengExists = $hasValidData($form['bandeng_data'] ?? null);
                $lainnyaExists = $hasValidData($form['lainnya_data'] ?? null);
            @endphp

            {{-- Bagian Udang Windu --}}
            @if($winduExists)
                <h6 class="mt-2"><strong>1. Udang Windu</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Kedokan</th>
                                <th>Pemasok</th>
                                <th>Tipe/Umur</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form['windu_data'] as $data)
                                @if(!empty(array_filter((array)$data)))
                                    <tr>
                                        <td>{{ $data['tanggal'] ?? '-' }}</td>
                                        <td>{{ number_format((float)($data['jumlah_tebar'] ?? 0)) }}</td>
                                        <td>{{ $data['kedokan'] ?? '-' }}</td>
                                        <td>{{ $data['beli_dari'] ?? '-' }}</td>
                                        <td>
                                            @if(!empty($data['umur_benur'])) Benur ({{ $data['umur_benur'] }}) @endif
                                            @if(!empty($data['umur_gl'])) Gelondongan ({{ $data['umur_gl'] }}) @endif
                                        </td>
                                        <td>{{ isset($data['keterangan']) && is_array($data['keterangan']) ? implode(', ', array_filter($data['keterangan'])) : '-' }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Bagian Bandeng --}}
            @if($bandengExists)
                 <h6 class="mt-3"><strong>2. Bandeng</strong></h6>
                 <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                         <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Kedokan</th>
                                <th>Sumber</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form['bandeng_data'] as $data)
                                 @if(!empty(array_filter((array)$data)))
                                    <tr>
                                        <td>{{ $data['tanggal'] ?? '-' }}</td>
                                        <td>{{ $data['tipe'] ?? '-' }}</td>
                                        <td>{{ number_format((float)($data['jumlah_tebar'] ?? 0)) }}</td>
                                        <td>{{ $data['kedokan'] ?? '-' }}</td>
                                        <td>{{ $data['beli_dari'] ?? '-' }}</td>
                                        <td>{{ isset($data['keterangan']) && is_array($data['keterangan']) ? implode(', ', array_filter($data['keterangan'])) : '-' }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Pesan jika tidak ada data tebar sama sekali --}}
            @if(!$winduExists && !$bandengExists && !$lainnyaExists)
                <p class="text-center text-muted">Tidak ada data tebar benih baru yang dilaporkan dalam inspeksi ini.</p>
            @endif
        </div>
    </div>

    <hr>

    {{-- KARTU AKSI --}}
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-check-circle me-2"></i>Tindakan Persetujuan</h5>
        </div>
        <div class="card-body text-center">
            <p>Setelah meninjau perbandingan data, silakan setujui atau tolak laporan ini.</p>
            <div class="d-flex justify-content-center gap-2">

                <form action="{{ route('inspeksi.approval.approve', $inspection->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check me-2"></i> Setujui & Perbarui Data
                    </button>
                </form>

                <form action="{{ route('inspeksi.approval.reject', $inspection->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK laporan inspeksi ini?');">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="fas fa-times me-2"></i> Tolak Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
