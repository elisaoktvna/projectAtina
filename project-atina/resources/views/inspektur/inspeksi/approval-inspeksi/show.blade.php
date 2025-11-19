@extends('layout.inspektur.app') {{-- Pastikan path layout ini benar --}}

@section('content')
<div class="container py-4">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Detail Persetujuan: {{ $inspection->kode_inspeksi }}</h3>
            <p class="text-muted">Bandingkan data master dengan data hasil inspeksi. Perubahan ditandai **kuning**.</p>
        </div>
        <a href="{{ route('inspeksi.approval.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <h5 class="alert-heading">Validasi Gagal!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <hr>

    {{-- ====================================================== --}}
    {{-- KARTU PERBANDINGAN DATA UTAMA (DENGAN PERBAIKAN LOGIKA TAMPILAN) --}}
    {{-- ====================================================== --}}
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

                        {{-- Kolom Tambahan --}}
                        <dt class="col-sm-5">Status Awal</dt>
                        <dd class="col-sm-7">{{ $originalPond->registered_by_initials ?? 'N/A' }}</dd>
                        <dt class="col-sm-5">Total Area (Ha)</dt>
                        <dd class="col-sm-7">{{ $originalPond->total_area ?? 'N/A' }}</dd>
                        <dt class="col-sm-5">Effective Area (Ha)</dt>
                        <dd class="col-sm-7">{{ $originalPond->effective_area ?? 'N/A' }}</dd>
                    </dl>
                </div>

                {{-- Kolom Data Baru (Hasil Inspeksi) - MENGGUNAKAN HELPER GLOBAL --}}
                <div class="col-md-6">
                    <h5 class="mb-3">Data Baru (Laporan)</h5>
                    <dl class="row dl-horizontal">
                        @php $oldNameFarmer = $originalPond->farmer->name_of_farmer ?? null; $formNameFarmer = $form['name_of_farmer'] ?? null; @endphp
                        <dt class="col-sm-5">Nama Pengelola</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldNameFarmer, $formNameFarmer) }}">
                            {{ getNewValue($oldNameFarmer, $formNameFarmer) }}
                        </dd>

                        @php $oldNameCaretaker = $originalPond->farmer->name_of_caretaker ?? null; $formNameCaretaker = $form['name_of_caretaker'] ?? null; @endphp
                        <dt class="col-sm-5">Nama Pendega</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldNameCaretaker, $formNameCaretaker) }}">
                            {{ getNewValue($oldNameCaretaker, $formNameCaretaker) }}
                        </dd>

                        @php $oldNameAssistant = $originalPond->farmer->assistant_of_farmer ?? null; $formNameAssistant = $form['assistant_of_farmer'] ?? null; @endphp
                        <dt class="col-sm-5">Nama Anemer</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldNameAssistant, $formNameAssistant) }}">
                            {{ getNewValue($oldNameAssistant, $formNameAssistant) }}
                        </dd>

                        @php $oldNameFarm = $originalPond->name_of_farm ?? null; $formNameFarm = $form['name_of_farm'] ?? null; @endphp
                        <dt class="col-sm-5">Nama Tambak</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldNameFarm, $formNameFarm) }}">
                            {{ getNewValue($oldNameFarm, $formNameFarm) }}
                        </dd>

                        @php $oldStatusAwal = $originalPond->registered_by_initials ?? null; $formStatusAwal = $form['status_awal'] ?? null; @endphp
                        <dt class="col-sm-5">Status Awal</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldStatusAwal, $formStatusAwal) }}">
                            {{ getNewValue($oldStatusAwal, $formStatusAwal) }}
                        </dd>

                        @php $oldTotalLuas = $originalPond->total_area ?? null; $formTotalLuas = $form['total_luas'] ?? null; @endphp
                        <dt class="col-sm-5">Total Area (Ha)</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldTotalLuas, $formTotalLuas) }}">
                            {{ getNewValue($oldTotalLuas, $formTotalLuas) }}
                        </dd>

                        @php $oldLuasEfektif = $originalPond->effective_area ?? null; $formLuasEfektif = $form['luas_efektif'] ?? null; @endphp
                        <dt class="col-sm-5">Effective Area (Ha)</dt>
                        <dd class="col-sm-7 {{ compareAndHighlight($oldLuasEfektif, $formLuasEfektif) }}">
                            {{ getNewValue($oldLuasEfektif, $formLuasEfektif) }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- KARTU DATA TEBAR, PANEN, DLL (TETAP SAMA) --}}
    {{-- ====================================================== --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="fas fa-plus-circle me-2"></i>Data Baru yang Akan Ditambahkan (dari Step 1 & 2)</h5>
        </div>
        <div class="card-body">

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
                                        @php $keterangan = $data['keterangan'] ?? null; @endphp
                                        <td>{{ is_array($keterangan) ? implode(', ', array_filter(\Illuminate\Support\Arr::flatten($keterangan))) : ($keterangan ?? '-') }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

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

    {{-- ====================================================== --}}
    {{-- KARTU AKSI (SESUAI LOGIKA JABATAN) --}}
    {{-- ====================================================== --}}
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-check-circle me-2"></i>Tindakan Persetujuan</h5>
        </div>
        <div class="card-body">

            {{-- TAMPILKAN TTD YANG SUDAH ADA --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Tanda Tangan Supervisor:</h6>
                    @if($inspection->ttd_supervisor)
                        <div class="border p-2 text-center">
                            <img src="{{ $inspection->ttd_supervisor }}" alt="TTD Supervisor" style="max-height: 100px; width: auto;">
                            <p class="mb-0 mt-2">
                                {{-- Gunakan relasi untuk ambil nama --}}
                                <strong>{{ $inspection->supervisor->nama ?? 'Supervisor' }}</strong><br>
                                <small>{{ $inspection->supervisor_approved_at->format('d M Y H:i') }}</small>
                            </p>
                        </div>
                    @else
                        <div class="border p-2 text-center text-muted" style="min-height: 100px; display: flex; align-items: center; justify-content: center;">
                            <span>(Belum ada TTD Supervisor)</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <h6>Tanda Tangan Manager:</h6>
                    @if($inspection->ttd_manager)
                        <div class="border p-2 text-center">
                            <img src="{{ $inspection->ttd_manager }}" alt="TTD Manager" style="max-height: 100px; width: auto;">
                            <p class="mb-0 mt-2">
                                <strong>{{ $inspection->manager->nama ?? 'Manager' }}</strong><br>
                                <small>{{ $inspection->manager_approved_at->format('d M Y H:i') }}</small>
                            </p>
                        </div>
                    @else
                        <div class="border p-2 text-center text-muted" style="min-height: 100px; display: flex; align-items: center; justify-content: center;">
                            <span>(Belum ada TTD Manager)</span>
                        </div>
                    @endif
                </div>
            </div>

            <hr>

            {{-- FORM AKSI PERSETUJUAN --}}
            {{-- Hanya tampilkan form jika Manager (final approver) belum TTD --}}
            @if(empty($inspection->ttd_manager))
                <form id="form-approve" action="{{ route('inspeksi.approval.process', $inspection->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        {{-- Kolom TTD (Dropdown Peran Dihapus) --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><b>Bubuhkan Tanda Tangan Anda:</b> <span class="text-danger">*</span></label>
                                <div class="w-100 border" style="height: 200px; background: #fff;">
                                    <canvas id="signature-pad-approval" class="signature-canvas"></canvas>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-warning mt-2" id="clear-signature">Hapus TTD</button>
                                <input type="hidden" name="ttd_approval_data" id="ttd_approval_data">
                            </div>
                        </div>

                        {{-- Kolom Tombol Aksi --}}
                        <div class="col-md-6">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check me-2"></i> Simpan Persetujuan
                                </button>
                            </div>
                            <div class="alert alert-info mt-3">
                                <small>
                                    {{-- Teks info diubah untuk mencerminkan logika 'jabatan' --}}
                                    Sistem akan mencatat tanda tangan Anda berdasarkan jabatan Anda
                                    (<b>{{ auth()->user()->jabatan ?? 'N/A' }}</b>).
                                    <ul>
                                        <li>Jika Anda <b>Supervisor</b>, TTD akan disimpan.</li>
                                        <li>Jika Anda <b>Manager</b>, laporan akan difinalisasi & PDF digenerate.</li>
                                    </ul>
                                </small>
                            </div>
                        </div>
                    </div>
                </form>

                <hr class="my-4">

                {{-- Form Tolak (terpisah) --}}
                <div class="text-center">
                    <p class="mb-2">Atau, jika laporan ini perlu direvisi:</p>
                    <form id="form-reject" action="{{ route('inspeksi.approval.reject', $inspection->id) }}" method="POST" class="d-inline-block">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-2"></i> Tolak Laporan
                        </button>
                    </form>
                </div>

            @else
                <div class="alert alert-success text-center">
                    <h5 class="alert-heading">Laporan Telah Disetujui</h5>
                    <p class="mb-0">Laporan ini telah disetujui sepenuhnya oleh Supervisor dan Manager.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Load Library --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<style>
    .signature-canvas {
        width: 100%;
        height: 198px; /* Sedikit lebih kecil dari container */
    }
    /* Tambahkan CSS untuk highlight */
    .bg-warning {
        background-color: #ffc107 !important; /* Warna kuning Bootstrap */
        padding: 0 5px; /* Sedikit padding agar highlight terlihat */
        border-radius: 3px;
        color: #000; /* Pastikan teks tetap hitam */
    }
    .fw-bold {
        font-weight: 700 !important;
    }
    /* Pastikan dd class col-sm-7 memiliki background transparan default */
    .dl-horizontal dd {
        background-color: transparent;
    }
</style>

<script>
    $(document).ready(function() {

        // ===================================
        // INISIALISASI SIGNATURE PAD
        // ===================================
        const canvas = document.getElementById('signature-pad-approval');
        let signaturePad = null;

        if (canvas) {
            // Logika untuk Hi-DPI screen
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad = new SignaturePad(canvas);
        }

        $('#clear-signature').on('click', function() {
            if (signaturePad) {
                signaturePad.clear();
            }
        });

        // ===================================
        // INTERCEPT FORM APPROVAL (LOGIKA JABATAN)
        // ===================================
        $('#form-approve').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const ttdInput = $('#ttd_approval_data');

            // Validasi: TTD tidak boleh kosong
            if (signaturePad && signaturePad.isEmpty()) {
                Swal.fire('Error', 'Tanda tangan tidak boleh kosong.', 'error');
                return;
            }
            // Simpan data TTD Base64 ke hidden input
            if (signaturePad) {
                ttdInput.val(signaturePad.toDataURL("image/png"));
            }

            // Pesan konfirmasi yang lebih umum
            Swal.fire({
                title: 'Simpan Persetujuan?',
                text: "Tanda tangan Anda akan direkam berdasarkan jabatan Anda. Lanjutkan?",
                icon: 'question',
                showCancelButton: true, confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...', text: 'Harap tunggu...',
                        allowOutsideClick: false, didOpen: () => { Swal.showLoading() }
                    });
                    form.submit(); // Lanjutkan pengiriman form
                }
            });
        });

        // ===================================
        // INTERCEPT FORM REJECT (TETAP SAMA)
        // ===================================
        $('#form-reject').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'TOLAK Laporan Ini?',
                text: "Laporan akan ditandai sebagai 'rejected' dan tidak akan diproses.",
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
