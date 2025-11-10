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

    {{-- KARTU DATA TEBAR BENIH, PANEN, & BAHAN PENUNJANG BARU --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-plus-circle me-2"></i>Data Baru yang Akan Ditambahkan (dari Step 1 & 2)</h5>
        </div>
        <div class="card-body">

            {{-- =================================== --}}
            {{-- SEKSI TEBAR BENIH (STEP 1)         --}}
            {{-- =================================== --}}

            {{-- Bagian Udang Windu --}}
            @if($winduExists)
                <h6 class="mt-2"><strong>1. Tebar Benih - Udang Windu (Step 1)</strong></h6>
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
                                @if(is_array($data) && !empty(array_filter($data)))
                                    <tr>
                                        <td>{{ $data['tanggal'] ?? '-' }}</td>
                                        <td>{{ number_format((float)($data['jumlah_tebar'] ?? 0)) }}</td>
                                        <td>{{ $data['kedokan'] ?? '-' }}</td>
                                        <td>{{ $data['beli_dari'] ?? '-' }}</td>
                                        <td>
                                            @if(!empty($data['tipe_benur']) && !empty($data['umur_benur'])) Benur ({{ $data['umur_benur'] }}) @endif
                                            @if(!empty($data['tipe_gl']) && !empty($data['umur_gl'])) Gelondongan ({{ $data['umur_gl'] }}) @endif
                                        </td>

                                        {{-- ================================================ --}}
                                        {{-- PERBAIKAN FINAL (BARIS 121) --}}
                                        {{-- ================================================ --}}
                                        @php $keterangan = $data['keterangan'] ?? null; @endphp
                                        <td>{{ is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-') }}</td>

                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Bagian Bandeng --}}
            @if($bandengExists)
                 <h6 class="mt-3"><strong>2. Tebar Benih - Bandeng (Step 1)</strong></h6>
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
                                @if(is_array($data) && !empty(array_filter($data)))
                                    <tr>
                                        <td>{{ $data['tanggal'] ?? '-' }}</td>
                                        <td>{{ $data['tipe'] ?? '-' }}</td>
                                        <td>{{ number_format((float)($data['jumlah_tebar'] ?? 0)) }}</td>
                                        <td>{{ $data['kedokan'] ?? '-' }}</td>
                                        <td>{{ $data['beli_dari'] ?? '-' }}</td>

                                        {{-- ================================================ --}}
                                        {{-- PERBAIKAN FINAL (TABEL BANDENG) --}}
                                        {{-- ================================================ --}}
                                        @php $keterangan = $data['keterangan'] ?? null; @endphp
                                        <td>{{ is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-') }}</td>

                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

             {{-- Bagian Spesies Lain --}}
            @if($lainnyaExists)
                 <h6 class="mt-3"><strong>3. Tebar Benih - Spesies Lain (Step 1)</strong></h6>
                 <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Spesies</th>
                                <th>Jumlah</th>
                                <th>Kedokan</th>
                                <th>Sumber</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form['lainnya_data'] as $data)
                                @if(is_array($data) && !empty(array_filter($data)))
                                    <tr>
                                        <td>{{ $data['tanggal'] ?? '-' }}</td>
                                        <td>{{ $data['spesies'] ?? '-' }}</td>
                                        <td>{{ number_format((float)($data['jumlah_tebar'] ?? 0)) }}</td>
                                        <td>{{ $data['kedokan'] ?? '-' }}</td>
                                        <td>{{ $data['beli_dari'] ?? '-' }}</td>

                                        {{-- ================================================ --}}
                                        {{-- PERBAIKAN FINAL (TABEL LAINNYA) --}}
                                        {{-- ================================================ --}}
                                        @php $keterangan = $data['keterangan'] ?? null; @endphp
                                        <td>{{ is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-') }}</td>

                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- =================================== --}}
            {{-- SEKSI PANEN & BAHAN (STEP 2)       --}}
            {{-- =================================== --}}

            {{-- Bagian Panen Windu --}}
            @if($panenWinduExists)
                <h6 class="mt-3"><strong>4. Panen - Windu (Step 2)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Periode Mulai</th>
                                <th>Periode Selesai</th>
                                <th>Total (kg)</th>
                                <th>Petak</th>
                                <th>Pembeli</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form['panen_windu'] as $data)
                                @if(is_array($data) && !empty(array_filter($data)))
                                    <tr>
                                        <td>{{ $data['mulai'] ?? '-' }}</td>
                                        <td>{{ $data['selesai'] ?? '-' }}</td>
                                        <td>{{ $data['total_panen'] ?? '0' }} kg</td>
                                        <td>{{ $data['petak'] ?? '-' }}</td>
                                        <td>{{ $data['pembeli'] ?? '-' }}</td>

                                        {{-- ================================================ --}}
                                        {{-- PERBAIKAN FINAL (TABEL PANEN WINDU) --}}
                                        {{-- ================================================ --}}
                                        <td>
                                            @php
                                                $keterangan = $data['keterangan'] ?? null;
                                                if (is_array($keterangan)) {
                                                    $keterangan = implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan)));
                                                }
                                            @endphp
                                            {{ $keterangan ?? '' }}
                                            <small class="d-block">{{ $data['keterangan_text'] ?? '' }}</small>
                                        </td>

                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Bagian Panen Spesies Lain --}}
            @if($panenLainnyaExists)
                <h6 class="mt-3"><strong>5. Panen - Spesies Lain (Step 2)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Total (kg)</th>
                                <th>Spesies</th>
                                <th>Petak</th>
                                <th>Pembeli</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form['spesies_lainnya'] as $data)
                                @if(is_array($data) && !empty(array_filter($data)))
                                    <tr>
                                        <td>{{ $data['tanggal'] ?? '-' }}</td>
                                        <td>{{ $data['total_panen'] ?? '0' }} kg</td>
                                        <td>{{ $data['spesies'] ?? '-' }}</td>
                                        <td>{{ $data['petak_panen'] ?? '-' }}</td>
                                        <td>{{ $data['pembeli'] ?? '-' }}</td>

                                        {{-- ================================================ --}}
                                        {{-- PERBAIKAN FINAL (TABEL PANEN LAINNYA) --}}
                                        {{-- ================================================ --}}
                                        @php $keterangan = $data['keterangan'] ?? null; @endphp
                                        <td>{{ is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-') }}</td>

                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Bagian Bahan Penunjang --}}
            @if($bahanPenunjangExists)
                <h6 class="mt-3"><strong>6. Bahan Penunjang (Step 2)</strong></h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Periode Mulai</th>
                                <th>Periode Selesai</th>
                                <th>Jenis Produk</th>
                                <th>Petak</th>
                                <th>Kuantitas</th>
                                <th>Asal Beli</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form['bahan_penunjang'] as $data)
                                @if(is_array($data) && !empty(array_filter($data)))
                                    <tr>
                                        <td>{{ $data['mulai'] ?? '-' }}</td>
                                        <td>{{ $data['selesai'] ?? '-' }}</td>
                                        <td>{{ $data['jenis_produk'] ?? '-' }}</td>
                                        <td>{{ $data['petak_pengguna'] ?? '-' }}</td>
                                        <td>{{ $data['kuantitas'] ?? '0' }} kg</td>
                                        <td>{{ $data['asal_beli'] ?? '-' }}</td>

                                        {{-- ================================================ --}}
                                        {{-- PERBAIKAN FINAL (TABEL BAHAN PENUNJANG) --}}
                                        {{-- ================================================ --}}
                                        @php $keterangan = $data['keterangan'] ?? null; @endphp
                                        <td>{{ is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-') }}</td>

                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif


            {{-- Pesan jika tidak ada data baru sama sekali --}}
            @if(!$winduExists && !$bandengExists && !$lainnyaExists && !$panenWinduExists && !$panenLainnyaExists && !$bahanPenunjangExists)
                <p class="text-center text-muted">Tidak ada data tebar benih, panen, atau bahan penunjang baru yang dilaporkan dalam inspeksi ini.</p>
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

                {{-- Form Setujui --}}
                <form id="form-approve" action="{{ route('inspeksi.approval.approve', $inspection->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check me-2"></i> Setujui & Perbarui Data
                    </button>
                </form>

                {{-- Form Tolak --}}
                <form id="form-reject" action="{{ route('inspeksi.approval.reject', $inspection->id) }}" method="POST">
                    @csrf
                    <button type"submit" class="btn btn-danger btn-lg">
                        <i class="fas fa-times me-2"></i> Tolak Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Script untuk jQuery dan SweetAlert --}}
@push('scripts')
{{-- 1. Load jQuery (Wajib ada sebelum SweetAlert jika menggunakan $(document).ready) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- 2. Load SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Intercept form persetujuan
        $('#form-approve').on('submit', function(e) {
            e.preventDefault(); // Hentikan pengiriman form
            const form = this;

            Swal.fire({
                title: 'Setujui Laporan Ini?',
                text: "Data master akan diperbarui dan data baru akan ditambahkan. Tindakan ini tidak dapat dibatalkan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Harap tunggu, data sedang disimpan.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    form.submit(); // Lanjutkan pengiriman form
                }
            });
        });

        // Intercept form penolakan
        $('#form-reject').on('submit', function(e) {
            e.preventDefault(); // Hentikan pengiriman form
            const form = this;

            Swal.fire({
                title: 'TOLAK Laporan Ini?',
                text: "Laporan akan ditandai sebagai 'rejected' dan tidak akan diproses.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Lanjutkan pengiriman form
                }
            });
        });
    });
</script>
@endpush
