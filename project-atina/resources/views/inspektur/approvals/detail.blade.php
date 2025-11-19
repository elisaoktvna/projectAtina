@extends('layout.inspektur.app') {{-- Pastikan ini sesuai dengan layout Anda --}}

@section('content')
    <div class="container-fluid mt-4">

        {{-- 1. CARD UTAMA UNTUK MEMBUNGKUS SEMUA KONTEN --}}
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Detail Pendaftaran: <strong>{{ $registration->reg }}</strong>
                    </h4>
                    <small class="text-muted">Nama Tambak: {{ $registration->nama_tambak }}</small>
                </div>
                <div>
                    <a href="{{ route('approval.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>

            <div class="card-body">
                {{-- 2. KONTEN DETAIL DALAM ACCORDION --}}
                <div class="accordion" id="registrationDetailAccordion">

                    {{-- ======================= STEP 1: INFORMASI UMUM & PETANI ======================= --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <strong>Step 1: Informasi Umum & Petani</strong>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    {{-- Kolom Kiri --}}
                                    <div class="col-md-6">
                                        <h8>Informasi Tambak</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Nama Tambak</strong></td>
                                                <td>: {{ $registration->draft_data['nama_tambak'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Luas</strong></td>
                                                <td>: {{ $registration->draft_data['luas'] ?? 'N/A' }} Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Lokasi</strong></td>
                                                <td>: Desa {{ $registration->draft_data['desa'] ?? 'N/A' }}, Kec.
                                                    {{ $registration->draft_data['nama_kecamatan'] ?? 'N/A' }},
                                                    {{ $registration->draft_data['kabupaten'] ?? 'N/A' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sejarah Lahan</strong></td>
                                                <td>: {{ $registration->draft_data['sejarah_lahan'] ?? 'N/A' }}</td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-3">Status Lahan</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Kepemilikan</strong></td>
                                                <td>: {{ $registration->draft_data['status_kepemilikan'] ?? 'N/A' }}
                                                    @if (($registration->draft_data['status_kepemilikan'] ?? '') === 'Sewa')
                                                        <br><small class="text-muted">(Sewa dari
                                                            {{ \Carbon\Carbon::parse($registration->draft_data['tanggal_sewa_mulai'])->format('d M Y') }}
                                                            s/d
                                                            {{ \Carbon\Carbon::parse($registration->draft_data['tanggal_sewa_selesai'])->format('d M Y') }})</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status Tanah</strong></td>
                                                <td>: {{ $registration->draft_data['status_tanah'] ?? 'N/A' }}
                                                    @if (($registration->draft_data['status_tanah'] ?? '') === 'Lainnya')
                                                        ({{ $registration->draft_data['status_tanah_lainnya'] ?? '' }})
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    {{-- Kolom Kanan --}}
                                    <div class="col-md-6">
                                        <h8>Informasi Petani / Pengelola</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Nama Petani</strong></td>
                                                <td>: {{ $registration->draft_data['nama_petani'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Alamat</strong></td>
                                                <td>: {{ $registration->draft_data['alamat'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>No. HP</strong></td>
                                                <td>: {{ $registration->draft_data['hp'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>No. Telepon</strong></td>
                                                <td>: {{ $registration->draft_data['no_tlp'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Pendega</strong></td>
                                                <td>: {{ $registration->draft_data['nama_pendega'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Anemer</strong></td>
                                                <td>: {{ $registration->draft_data['nama_anemer'] ?? 'N/A' }}</td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-3">Rencana Budidaya</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Rencana Panen</strong></td>
                                                <td>: {{ $registration->draft_data['rencana_panen'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Umur Udang</strong></td>
                                                <td>: {{ $registration->draft_data['umur_udang'] ?? 'N/A' }} hari</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Rencana Jual</strong></td>
                                                <td>: {{ $registration->draft_data['rencana_jual'] ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>

                                <h8 class="mt-3">Tabel Pemakaian Pupuk/Pestisida/Kapur (3 Tahun)</h8>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th>Jenis</th>
                                            <th>Jumlah (kg)</th>
                                            <th>Bulan/Tahun</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $jenisItems = $registration->draft_data['jenis[]'] ?? [];
                                            $jumlahItems = $registration->draft_data['jumlah[]'] ?? [];
                                            $bulanTahunItems = $registration->draft_data['bulan_tahun[]'] ?? [];
                                        @endphp

                                        @if (!empty($jenisItems) && count(array_filter($jenisItems)) > 0)
                                            @foreach ($jenisItems as $index => $jenis)
                                                @if (!empty($jenis) || !empty($jumlahItems[$index] ?? ''))
                                                    <tr>
                                                        <td>{{ $jenis }}</td>
                                                        <td class="text-center">{{ $jumlahItems[$index] ?? '' }}</td>
                                                        <td class="text-center">{{ $bulanTahunItems[$index] ?? '' }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3" class="text-muted text-center">Tidak ada data pemakaian
                                                    yang diisi.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>

                                <hr>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h8>Tanda Tangan & Tanggal</h8>
                                        <p><strong>Tanggal Pengajuan:</strong>
                                            {{ !empty($registration->draft_data['tanggal']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal'])->format('d F Y') : 'N/A' }}
                                        </p>
                                        @if (!empty($registration->draft_data['ttd']))
                                            <img src="{{ $registration->draft_data['ttd'] }}" class="img-thumbnail"
                                                style="max-height: 150px;" alt="TTD Step 1">
                                        @else
                                            <p class="text-muted">(Tidak ada tanda tangan)</p>
                                        @endif
                                    </div>

                                   <div class="col-md-6">
                                        <h8>Lampiran Foto</h8>
                                        @if (!empty($registration->draft_data['form_attachments']))
                                            @foreach ($registration->draft_data['form_attachments'] as $attachment)
                                                <p class="mb-1">
                                                    <strong>{{ Str::headline(str_replace('_', ' ', $attachment['id'])) }}:</strong>
                                                </p>
                                                <img src="{{ $attachment['base64'] }}" class="img-thumbnail mb-2"
                                                    style="max-height: 200px;" alt="Lampiran">
                                            @endforeach
                                        @else
                                            <p class="text-muted">(Tidak ada lampiran)</p>
                                        @endif
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ======================= STEP 2: PERNYATAAN PETANI ======================= --}}
                    {{-- ======================= ITEM UNTUK STEP 2 (Tampilan Tabel) ======================= --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <strong>Step 2: Pernyataan Petani</strong>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">
                                <p class="text-muted">Berikut adalah pernyataan yang telah disetujui oleh petani atau
                                    pengelola.</p>
                                <table class="table table-sm table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="80%">Pernyataan</th>
                                            <th class="text-center">Jawaban</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Tidak menggunakan tenaga kerja di bawah umur.</td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q1'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Semua tenaga kerja resmi dan menerima upah dengan layak.</td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q2'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada diskriminasi dalam bentuk apapun di lingkungan kerja.</td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q3'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada kekerasan fisik atau verbal terhadap pekerja.</td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q4'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Pekerja berhak mendapatkan pelatihan K3 dan kebebasan berserikat.</td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q5'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada konflik dengan masyarakat sekitar terkait lahan.</td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q6'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Memiliki fungsi administratif untuk pencatatan produksi dan lacak balak.
                                            </td>
                                            <td class="text-center">
                                                <strong>{{ ucfirst($registration->draft_data['q7'] ?? '?') }}</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <hr>

                                <h5 class="mt-3">Tanda Tangan Pengelola</h5>
                                @if (!empty($registration->draft_data['ttd_step_2']))
                                    <img src="{{ $registration->draft_data['ttd_step_2'] }}" class="img-thumbnail"
                                        style="max-height: 150px;" alt="TTD Step 2">
                                @else
                                    <p class="text-muted">(Tidak ada tanda tangan)</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    {{-- end --}}

                    {{-- ======================= ITEM UNTUK STEP 3: RIWAYAT TAMBAK ======================= --}}
                    {{-- ======================= ITEM UNTUK STEP 3: RIWAYAT TAMBAK & SUMBER BENUR =======================
                    --}}
                    {{-- ======================= ITEM UNTUK STEP 3: RIWAYAT TAMBAK & OPERASIONAL =======================
                    --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <strong>Step 3: Riwayat Tambak, Operasional, & Pencatatan</strong>
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                {{-- Bagian 1: Detail Inspeksi --}}
                                <h8>1. Detail Inspeksi</h8>
                                <div class="row border rounded p-3 mb-4">
                                    <div class="col-md-4">
                                        <strong>Inspektur:</strong>
                                        <p class="mb-1">{{ $registration->inspector->nama ?? 'N/A' }}</p>
                                        @if (!empty($registration->draft_data['ttd_inspektur']))
                                            <img src="{{ $registration->draft_data['ttd_inspektur'] }}" class="img-thumbnail"
                                                style="max-height: 120px;" alt="TTD Inspektur">
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Tanggal & Waktu Kunjungan:</strong>
                                        <p class="mb-1">
                                            {{ !empty($registration->draft_data['tanggal']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal'])->format('d F Y') : 'N/A' }}
                                        </p>
                                        <p>Jam {{ $registration->draft_data['jam_mulai'] ?? '' }} s/d
                                            {{ $registration->draft_data['jam_selesai'] ?? '' }}
                                        </p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Dihadiri Oleh Pengelola:</strong>
                                        <p class="mb-1">{{ $registration->draft_data['nama_petani'] ?? 'N/A' }}
                                        </p>
                                        @if (!empty($registration->draft_data['ttd_hadir']))
                                            <img src="{{ $registration->draft_data['ttd_hadir'] }}" class="img-thumbnail"
                                                style="max-height: 120px;" alt="TTD Yang Hadir">
                                        @endif
                                    </div>
                                </div>

                                {{-- Bagian 2: Operasional --}}
                                <h8>2. Operasional</h8>
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Penanggung Jawab Utama</strong></td>
                                                <td>:
                                                    {{ ucfirst($registration->draft_data['pemilik_anemer_radio'] ?? 'N/A') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Pengelola</strong></td>
                                                <td>: {{ $registration->draft_data['nama_petani'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sejak</strong></td>
                                                <td>: {{ $registration->draft_data['sejak_petani'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kemampuan Baca Tulis</strong></td>
                                                <td>: {{ ucfirst($registration->draft_data['kemampuan_petani'] ?? '?') }}
                                                </td>
                                            </tr>
                                            @if (!empty($registration->draft_data['nama_anemer']))
                                                <tr>
                                                    <td><strong>Nama Anemer</strong></td>
                                                    <td>: {{ $registration->draft_data['nama_anemer'] ?? 'N/A' }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td><strong>Pengambil Keputusan</strong></td>
                                                <td>:
                                                    {{ !empty($registration->draft_data['keputusan']) ? implode(', ', array_map('ucfirst', $registration->draft_data['keputusan'])) : 'N/A' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Luas Lahan</strong></td>
                                                <td>: {{ $registration->draft_data['luas'] ?? 'N/A' }} Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tambak Dibuka Tahun</strong></td>
                                                <td>: {{ $registration->draft_data['tahun_dibuka'] ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Status Pengelolaan Lahan</strong></td>
                                                <td>: {{ $registration->draft_data['status_kepemilikan'] ?? 'N/A' }}</td>
                                            </tr>
                                            @if (($registration->draft_data['status_kepemilikan'] ?? '') === 'Sewa')
                                                <tr>
                                                    <td><strong>Disewa Dari</strong></td>
                                                    <td>: {{ $registration->draft_data['disewa_dari'] ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Masa Sewa</strong></td>
                                                    <td>:
                                                        {{ !empty($registration->draft_data['tanggal_mulai_sewa']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal_mulai_sewa'])->format('d M Y') : '' }}
                                                        -
                                                        {{ !empty($registration->draft_data['tanggal_selesai_sewa']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal_selesai_sewa'])->format('d M Y') : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td><strong>Status Tanah</strong></td>
                                                <td>: {{ $registration->draft_data['status_tanah'] ?? 'N/A' }}
                                                    @if (($registration->draft_data['status_tanah'] ?? '') === 'Lainnya')
                                                        ({{ $registration->draft_data['status_tanah_lainnya'] ?? '' }})
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="3">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <h8>Status Lahan</h8>
                                                            <p>{{ $registration->draft_data['status_tanah'] ?? 'N/A' }}
                                                                @if (($registration->draft_data['status_tanah'] ?? '') === 'Lainnya')
                                                                    ({{ $registration->draft_data['status_tanah_lainnya'] ?? '' }})
                                                                @endif
                                                            </p>
                                                            <label class="form-label">Cara Pembuktian:</label>
                                                            <p>
                                                                {{ !empty($registration->draft_data['pembuktian']) ? implode(', ', $registration->draft_data['pembuktian']) : 'N/A' }}
                                                                @if (!empty($registration->draft_data['pembuktian_lain']))
                                                                    <small class="text-muted d-block fst-italic">(Lainnya:
                                                                        {{ $registration->draft_data['pembuktian_lain'] }})</small>
                                                                @endif
                                                            </p>
                                                            
                                                            {{-- 👇 BLOK BARU UNTUK MENAMPILKAN FOTO TAMBAHAN DARI STEP 3 👇 --}}
                                                            <h8 class="mt-4">Bukti Pendukung Tambahan (Step 3)</h8>
                                                            @php
                                                                // Ambil lampiran tambahan dinamis dari Step 3
                                                                // Kunci ini harus sama dengan yang digunakan di JavaScript Step 3 untuk menyimpan (form_attachments_step3)
                                                                $attachments_step3 = $registration->draft_data['pembuktian_step3_attachments'] ?? [];
                                                            @endphp

                                                            @if (!empty($attachments_step3))
                                                                <div class="row">
                                                                    @foreach ($attachments_step3 as $attachment)
                                                                        @php
                                                                            $id = $attachment['id'] ?? 'lampiran_tak_dikenal';
                                                                            $name = Str::headline(str_replace(['lampiran_', '_'], ['', ' '], $id));
                                                                        @endphp
                                                                        <div class="col-6 mb-3">
                                                                            <p class="mb-1 small">
                                                                                <strong>{{ $name }}:</strong>
                                                                            </p>
                                                                            <img src="{{ $attachment['base64'] }}" class="img-thumbnail"
                                                                                style="max-height: 120px; width: 100%; object-fit: cover;" 
                                                                                alt="Bukti Tambahan">
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                <p class="text-muted small">(Tidak ada foto pendukung tambahan di Step 3)</p>
                                                            @endif
                                                            {{-- 👆 AKHIR BLOK BARU 👆 --}}
                                                            
                                                        <div class="col-md-6">
                                                            {{-- ... Sisa konten kolom kanan (Status Pengelolaan Lahan, Benih, Penjualan) ... --}}
                                                            {{-- Saya menghapus konten ini agar kode terlihat ringkas --}}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><strong>Sumber Benih (Hatchery PL)</strong></td>
                                                <td>: {{ $registration->draft_data['hatchery_pl'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sumber Benih (Gelondongan)</strong></td>
                                                <td>: {{ $registration->draft_data['gelondongan'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sumber Benih (Nener)</strong></td>
                                                <td>: {{ $registration->draft_data['nener'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Metode Penjualan</strong></td>
                                                <td>: {{ ucfirst($registration->draft_data['penjualan'] ?? '?') }}
                                                    @if (!empty($registration->draft_data['penjualan_keterangan']))
                                                        <small
                                                            class="text-muted d-block fst-italic">"{{ $registration->draft_data['penjualan_keterangan'] }}"</small>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <h8 class="mt-3">3. Pencatatan</h8>
                                <table class="table table-sm table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <strong>a) Apakah pembelian barang (benih, kapur, pupuk) dicatat?</strong>
                                            </td>
                                            <td width="50%">
                                                <strong>{{ ucfirst($registration->draft_data['pencatatan_pembelian'] ?? '?') }}</strong>
                                                @if (!empty($registration->draft_data['pencatatan_pembelian_keterangan']))
                                                    <small class="text-muted d-block fst-italic">"{{ $registration->draft_data['pencatatan_pembelian_keterangan'] }}"</small>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>b) Apakah hasil panen/penjualan dicatat?</strong>
                                            </td>
                                            <td>
                                                <strong>{{ ucfirst($registration->draft_data['pencatatan_penjualan'] ?? '?') }}</strong>
                                                @if (!empty($registration->draft_data['pencatatan_penjualan_keterangan']))
                                                    <small class="text-muted d-block fst-italic">"{{ $registration->draft_data['pencatatan_penjualan_keterangan'] }}"</small>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                {{-- 👇 BLOK BARU UNTUK MENAMPILKAN BUKTI FOTO PENCATATAN (KHUSUS STEP 3) 👇 --}}
                                <h8>Bukti Foto Pencatatan</h8>
                                <div class="row">
                                    @php
                                        $bukti_pembelian = $registration->draft_data['pencatatan_pembelian_base64'] ?? null;
                                        $bukti_penjualan = $registration->draft_data['pencatatan_penjualan_base64'] ?? null;
                                    @endphp

                                    @if ($bukti_pembelian)
                                        <div class="col-md-6 mb-3">
                                            <strong>Bukti Pembelian:</strong>
                                            <div class="mt-1 border p-2 text-center" style="min-height: 150px;">
                                                @if (str_contains($bukti_pembelian, 'data:image'))
                                                    <img src="{{ $bukti_pembelian }}" class="img-fluid" style="max-height: 120px;" alt="Bukti Pembelian">
                                                @else
                                                    <p class="text-info mt-3"><i class="bi bi-file-earmark-text fs-3"></i><br>Data File Non-Gambar</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if ($bukti_penjualan)
                                        <div class="col-md-6 mb-3">
                                            <strong>Bukti Penjualan:</strong>
                                            <div class="mt-1 border p-2 text-center" style="min-height: 150px;">
                                                @if (str_contains($bukti_penjualan, 'data:image'))
                                                    <img src="{{ $bukti_penjualan }}" class="img-fluid" style="max-height: 120px;" alt="Bukti Penjualan">
                                                @else
                                                    <p class="text-info mt-3"><i class="bi bi-file-earmark-text fs-3"></i><br>Data File Non-Gambar</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if (!$bukti_pembelian && !$bukti_penjualan)
                                        <div class="col-12">
                                            <p class="text-muted small">(Tidak ada bukti foto untuk bagian pencatatan.)</p>
                                        </div>
                                    @endif
                                </div>
                                {{-- 👆 AKHIR BLOK BARU 👆 --}}

                                <hr> {{-- Tambahkan garis horizontal agar tidak terlalu menyatu dengan bagian Tanda Tangan --}}

                                <table class="table table-bordered align-middle">
                                    {{-- ... (lanjutan isi Step 3: Tanda Tangan) ... --}}

                            </div>
                        </div>
                    </div>
                    {{-- end --}}

                    {{-- ======================= ITEM UNTUK STEP 4: PERTANYAAN UNTUK PENDEGA ======================= --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <strong>Step 4: Pertanyaan untuk Pendega</strong>
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                {{-- Bagian 1: Detail Inspeksi --}}
                                <h8>1. Detail Inspeksi</h8>
                                <div class="row border rounded p-3 mb-4">
                                    <div class="col-md-4">
                                        <strong>Inspektur:</strong>
                                        <p class="mb-1">{{ $registration->inspector->nama ?? 'N/A' }}</p>
                                        @if (!empty($registration->draft_data['ttd_inspektur_step4']))
                                            <img src="{{ $registration->draft_data['ttd_inspektur_step4'] }}"
                                                class="img-thumbnail" style="max-height: 120px;" alt="TTD Inspektur Step 4">
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Tanggal & Waktu Kunjungan:</strong>
                                        <p class="mb-1">
                                            {{ !empty($registration->draft_data['tanggal_step4']) ? \Carbon\Carbon::parse($registration->draft_data['tanggal_step4'])->format('d F Y') : 'N/A' }}
                                        </p>
                                        <p>Jam {{ $registration->draft_data['jam_mulai_step4'] ?? '' }} s/d
                                            {{ $registration->draft_data['jam_selesai_step4'] ?? '' }}
                                        </p>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Dihadiri Oleh Pendega:</strong>
                                        <p class="mb-1">{{ $registration->draft_data['nama_pendega'] ?? 'N/A' }}
                                        </p>
                                        @if (!empty($registration->draft_data['ttd_pendega_step4']))
                                            <img src="{{ $registration->draft_data['ttd_pendega_step4'] }}"
                                                class="img-thumbnail" style="max-height: 120px;" alt="TTD Pendega Step 4">
                                        @endif
                                    </div>
                                </div>

                                {{-- Bagian 2: Operasional --}}
                                <h8>2. Operasional</h8>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Informasi Pekerja</h5>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Status Pekerja</strong></td>
                                                <td>:
                                                    {{ ucfirst($registration->draft_data['status_pekerja_step4'] ?? 'N/A') }}
                                                </td>
                                            </tr>
                                            @if (($registration->draft_data['status_pekerja_step4'] ?? '') === 'pendega')
                                                <tr>
                                                    <td><strong>Nama Pendega</strong></td>
                                                    <td>: {{ $registration->draft_data['nama_pendega'] ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Sejak</strong></td>
                                                    <td>: {{ $registration->draft_data['sejak_pendega'] ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kemampuan Baca Tulis</strong></td>
                                                    <td>:
                                                        {{ ucfirst($registration->draft_data['kemampuan_pendega'] ?? '?') }}
                                                    </td>
                                                </tr>
                                            @elseif(($registration->draft_data['status_pekerja_step4'] ?? '') === 'kwintalan')
                                                <tr>
                                                    <td><strong>Nama Kwintalan</strong></td>
                                                    <td>: {{ $registration->draft_data['nama_kwintalan'] ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Sejak</strong></td>
                                                    <td>: {{ $registration->draft_data['sejak_kwintalan'] ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Kemampuan Baca Tulis</strong></td>
                                                    <td>:
                                                        {{ ucfirst($registration->draft_data['kemampuan_kwintalan'] ?? '?') }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>

                                        <h8 class="mt-3">Data Lahan</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Total Luas</strong></td>
                                                <td>: {{ $registration->draft_data['luas'] ?? 'N/A' }} Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Luas Efektif</strong></td>
                                                <td>: {{ $registration->draft_data['luas_efektif_ha'] ?? 'N/A' }} Ha</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jumlah Kedokan</strong></td>
                                                <td>: {{ $registration->draft_data['jumlah_kedokan'] ?? 'N/A' }} kedokan,
                                                    {{ $registration->draft_data['jumlah_jalon'] ?? 'N/A' }} jalon,
                                                    {{ $registration->draft_data['jumlah_gutekan'] ?? 'N/A' }} gutekan
                                                </td>
                                            </tr>
                                            @if (!empty($registration->draft_data['lahan_lain_lain']))
                                                <tr>
                                                    <td><strong>Lain-lain</strong></td>
                                                    <td>: {{ $registration->draft_data['lahan_lain_lain'] }}</td>
                                                </tr>
                                            @endif
                                        </table>

                                        <h8 class="mt-3">Sistem Budidaya</h8>
                                        <p>
                                            {{ ($registration->draft_data['sistem_budidaya'] ?? '') === 'sekali' ? 'Sekali tebar sekali panen' : 'Lain-lain' }}
                                            @if (($registration->draft_data['sistem_budidaya'] ?? '') === 'lain')
                                                <small
                                                    class="text-muted d-block fst-italic">"{{ $registration->draft_data['sistem_budidaya_lain_ket'] ?? '' }}"</small>
                                            @endif
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <h8>Pasca Panen</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Cara Panen</strong></td>
                                                <td>:
                                                    {{ !empty($registration->draft_data['cara_panen']) ? implode(', ', array_map('ucfirst', $registration->draft_data['cara_panen'])) : 'N/A' }}
                                                    @if (!empty($registration->draft_data['cara_panen_lain']))
                                                        <small class="text-muted d-block fst-italic">(Lainnya:
                                                            {{ $registration->draft_data['cara_panen_lain'] }})</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Penanganan (Simpan Sementara)</strong></td>
                                                <td>
                                                    {{ isset($registration->draft_data['penanganan_disimpan_sementara']) ? 'Ya' : 'Tidak' }}
                                                    @if (isset($registration->draft_data['penanganan_disimpan_sementara']))
                                                        <small
                                                            class="text-muted d-block fst-italic">"{{ $registration->draft_data['penanganan_disimpan_sementara_ket'] ?? '' }}"</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Penanganan (Langsung Gudang)</strong></td>
                                                <td>
                                                    {{ isset($registration->draft_data['penanganan_langsung_gudang']) ? 'Ya' : 'Tidak' }}
                                                    @if (isset($registration->draft_data['penanganan_langsung_gudang']))
                                                        <small
                                                            class="text-muted d-block fst-italic">"{{ $registration->draft_data['penanganan_langsung_gudang_ket'] ?? '' }}"</small>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>
                                <h8 class="mt-3">Skema Bagi Hasil (dari
                                    {{ ucfirst($registration->draft_data['pendapatan'] ?? '?') }})
                                </h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Peran</th>
                                                <th>Windu</th>
                                                <th>Bandeng</th>
                                                <th>Werus</th>
                                                <th>Lain-lain</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach (['pengelola', 'mandor', 'pendega', 'kwintalan'] as $role)
                                                @php
                                                    // Cek apakah ada data untuk baris ini agar tidak menampilkan baris kosong
                                                    $hasData =
                                                        !empty($registration->draft_data[$role . '_windu']) ||
                                                        !empty($registration->draft_data[$role . '_bandeng']) ||
                                                        !empty($registration->draft_data[$role . '_werus']) ||
                                                        !empty($registration->draft_data[$role . '_lain']) ||
                                                        !empty($registration->draft_data[$role . '_ket']);
                                                @endphp
                                                @if ($hasData)
                                                    <tr>
                                                        <td><strong>{{ ucfirst($role) }}</strong></td>
                                                        <td>{{ $registration->draft_data[$role . '_windu'] ?? '-' }}</td>
                                                        <td>{{ $registration->draft_data[$role . '_bandeng'] ?? '-' }}
                                                        </td>
                                                        <td>{{ $registration->draft_data[$role . '_werus'] ?? '-' }}</td>
                                                        <td>{{ $registration->draft_data[$role . '_lain'] ?? '-' }}</td>
                                                        <td>{{ $registration->draft_data[$role . '_ket'] ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- end --}}
                    {{-- ======================= ITEM UNTUK STEP 5: DATA TEKNIS BUDIDAYA ======================= --}}
                    {{-- ======================= ITEM UNTUK STEP 5: DATA TEKNIS BUDIDAYA (FIXED) =======================
                    --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                <strong>Step 5: Data Teknis Budidaya</strong>
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                @php
                                    // Definisikan variabel $tables untuk akses yang lebih mudah
                                    $tables = $registration->draft_data['tables'] ?? [];
                                @endphp

                                {{-- Tabel Tebar Benih Windu --}}
                                <h8 class="mt-2">● Tebar Benih: Windu</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tipe & Umur (hari)</th>
                                                <th>Jumlah Tebar</th>
                                                <th>Kedokan No.</th>
                                                <th>Beli Dari</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- Perbaikan: Akses data dari dalam $tables['tebar_windu'] --}}
                                            @forelse($tables['tebar_windu'] ?? [] as $item)
                                                {{-- Hanya tampilkan baris yang berisi tanggal (menghindari baris kosong) --}}
                                                @if (!empty($item['tanggal']))
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                                        </td>
                                                        <td>
                                                            @if (!empty($item['tipe_benur']))
                                                                Benur ({{ $item['umur_benur'] ?? '?' }} hari) <br>
                                                            @endif
                                                            @if (!empty($item['tipe_gl']))
                                                                Gelondongan ({{ $item['umur_gl'] ?? '?' }} hari)
                                                            @endif
                                                        </td>
                                                        <td>{{ $item['jumlah_tebar'] ?? '-' }}</td>
                                                        <td>{{ $item['kedokan'] ?? '-' }}</td>
                                                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                                                        <td>{{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data tebar
                                                        benih windu.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                {{-- Tabel Tebar Benih Bandeng --}}
                                <h8 class="mt-4">● Tebar Benih: Bandeng</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tipe</th>
                                                <th>Jumlah Tebar</th>
                                                <th>Kedokan No.</th>
                                                <th>Beli Dari</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- Perbaikan: Akses data dari dalam $tables['tebar_bandeng'] --}}
                                            @forelse($tables['tebar_bandeng'] ?? [] as $item)
                                                @if (!empty($item['tanggal']))
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                                        </td>
                                                        <td>{{ ucfirst($item['tipe'] ?? '-') }}</td>
                                                        <td>{{ $item['jumlah_tebar'] ?? '-' }}</td>
                                                        <td>{{ $item['kedokan'] ?? '-' }}</td>
                                                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                                                        <td>{{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data tebar
                                                        benih bandeng.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                {{-- Tabel Pengeringan --}}
                                <h8 class="mt-4">● Pengeringan</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Lama (hari)</th>
                                                <th>Kedokan No.</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- Perbaikan: Akses data dari dalam $tables['pengeringan'] --}}
                                            @forelse($tables['pengeringan'] ?? [] as $item)
                                                @if (!empty($item['tanggal_mulai']))
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($item['tanggal_mulai'])->format('d M Y') }}
                                                        </td>
                                                        <td>{{ !empty($item['tanggal_selesai']) ? \Carbon\Carbon::parse($item['tanggal_selesai'])->format('d M Y') : '-' }}
                                                        </td>
                                                        <td>{{ $item['lama'] ?? '-' }}</td>
                                                        <td>{{ $item['kedokan'] ?? '-' }}</td>
                                                        <td>{{ ucfirst($item['keterangan'] ?? '-') }}</td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-muted text-center">Tidak ada data
                                                        pengeringan.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                {{-- Tabel Pemakaian Bahan Penunjang --}}
                                <h8 class="mt-4">● Pemakaian Bahan Penunjang</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jenis/Nama Produk</th>
                                                <th>Kedokan No.</th>
                                                <th>Kuantitas (kg)</th>
                                                <th>Beli Dari</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- Perbaikan: Akses data dari dalam $tables['pemakaian_penunjang'] --}}
                                            @forelse($tables['pemakaian_penunjang'] ?? [] as $item)
                                                @if (!empty($item['tanggal']))
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                                        </td>
                                                        <td class="text-start">{{ $item['nama_produk'] ?? '-' }}</td>
                                                        <td>{{ $item['kedokan'] ?? '-' }}</td>
                                                        <td>{{ $item['kuantitas'] ?? '-' }}</td>
                                                        <td>{{ $item['beli_dari'] ?? '-' }}</td>
                                                        <td class="text-start">{{ $item['keterangan'] ?? '-' }}</td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data
                                                        pemakaian bahan penunjang.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- end --}}
                    {{-- ======================= ITEM UNTUK STEP 6: DATA PANEN DAN PASCA PANEN ======================= --}}
                    {{-- ======================= ITEM UNTUK STEP 6: DATA PANEN DAN PASCA PANEN (FIXED)
                    ======================= --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                <strong>Step 6: Data Panen dan Pasca Panen</strong>
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                @php
                                    // Definisikan variabel untuk akses yang lebih mudah
                                    $budidaya = $registration->draft_data['budidaya'] ?? [];
                                    $panen = $registration->draft_data['panen'] ?? [];
                                @endphp

                                {{-- Bagian 1: Budidaya --}}
                                <h8 class="mb-3">● Budidaya</h8>
                                <div class="row">
                                    <div class="col-md-4">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Penggunaan Air Tanah</strong></td>
                                                <td>:
                                                    {{ Str::headline(str_replace('_', ' ', $budidaya['air_tanah'] ?? '-')) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pencatatan Penyakit</strong></td>
                                                <td>: {{ ucfirst($budidaya['penyakit'] ?? '-') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td><small
                                                        class="text-muted fst-italic">"{{ $budidaya['catatan_penyakit'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Pompa</strong></td>
                                                <td>: {{ ucfirst($budidaya['pompa'] ?? '-') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kincir</strong></td>
                                                <td>: {{ ucfirst($budidaya['kincir'] ?? '-') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pengaman</strong></td>
                                                <td>: {{ ucfirst($budidaya['pengaman'] ?? '-') }}</td>
                                            </tr>
                                            @if (($budidaya['pengaman'] ?? '') === 'pakai')
                                                <tr>
                                                    <td><strong>Kondisi Pengaman</strong></td>
                                                    <td>: {{ ucfirst($budidaya['kondisi_pengaman'] ?? '-') }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td><strong>Pakan</strong></td>
                                                <td>: {{ ucfirst($budidaya['pakan'] ?? '-') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Temuan Kematian</strong></td>
                                                <td>: {{ ucfirst($budidaya['kematian'] ?? '-') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td><small
                                                        class="text-muted fst-italic">"{{ $budidaya['catatan_kematian'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pembuangan Lumpur</strong></td>
                                                <td>: {{ ucfirst($budidaya['lumpur'] ?? '-') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Catatan</strong></td>
                                                <td><small
                                                        class="text-muted fst-italic">"{{ $budidaya['catatan_lumpur'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <hr>

                                {{-- Bagian 2: Panen --}}
                                <h8 class="mt-4 mb-3">● Panen</h8>

                                {{-- Tabel Panen Windu --}}
                                <h8 class="mt-3">Panen: Windu</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal (mulai-selesai)</th>
                                                <th>Umur (hari)</th>
                                                <th>Total Panen (kg)</th>
                                                <th>Kedokan No.</th>
                                                <th>Pembeli</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($panen['panen_windu'] ?? [] as $item)
                                                @if (!empty($item['tanggal']))
                                                    <tr>
                                                        <td>{{ $item['tanggal'] ?? '-' }}</td>
                                                        <td>{{ $item['umur'] ?? '-' }}</td>
                                                        <td>{{ $item['total_panen'] ?? '-' }}</td>
                                                        <td>{{ $item['kedokan'] ?? '-' }}</td>
                                                        <td>{{ $item['pembeli'] ?? '-' }}</td>
                                                        <td class="text-start">
                                                            {{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data panen
                                                        windu.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Tabel Panen Bandeng --}}
                                <h8 class="mt-4">Panen: Bandeng</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Umur (bulan)</th>
                                                <th>Total Panen (kg)</th>
                                                <th>Kedokan No.</th>
                                                <th>Pembeli</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($panen['panen_bandeng'] ?? [] as $item)
                                                @if (!empty($item['tanggal']))
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                                        </td>
                                                        <td>{{ $item['umur'] ?? '-' }}</td>
                                                        <td>{{ $item['total_panen'] ?? '-' }}</td>
                                                        <td>{{ $item['kedokan'] ?? '-' }}</td>
                                                        <td>{{ $item['pembeli'] ?? '-' }}</td>
                                                        <td class="text-start">
                                                            {{ !empty($item['keterangan']) ? implode(', ', $item['keterangan']) : '-' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center">Tidak ada data panen
                                                        bandeng.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Tabel Panen Lain-lain --}}
                                <h8 class="mt-4">Panen: Lain-lain</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jenis</th>
                                                <th>Total Panen (kg)</th>
                                                <th>Pembeli</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($panen['panen_lain'] ?? [] as $item)
                                                @if (!empty($item['tanggal']))
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                                        </td>
                                                        <td class="text-start">{{ $item['jenis'] ?? '-' }}</td>
                                                        <td>{{ $item['total_panen'] ?? '-' }}</td>
                                                        <td class="text-start">{{ $item['pembeli'] ?? '-' }}</td>
                                                        <td>{{ ucfirst($item['keterangan'] ?? '-') }}</td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-muted text-center">Tidak ada data panen
                                                        lainnya.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- end --}}

                    {{-- ======================= ITEM UNTUK STEP 7: PENCATATAN, LINGKUNGAN & KEBERSIHAN
                    ======================= --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSeven">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                <strong>Step 7: Pencatatan, Lingkungan & Kebersihan</strong>
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                {{-- Bagian 1: Pencatatan --}}
                                <h8 class="mb-3">● Pencatatan</h8>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 20%;">Jenis Catatan</th>
                                                <th style="width: 20%;">Nama Pengisi</th>
                                                <th style="width: 20%;">Status</th>
                                                <th style="width: 40%;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Catatan Harian</strong></td>
                                                <td>{{ $registration->draft_data['catatan_harian_nama'] ?? '-' }}</td>
                                                <td>{{ !empty($registration->draft_data['catatan_harian_status']) ? implode(', ', $registration->draft_data['catatan_harian_status']) : '-' }}
                                                </td>
                                                <td><small
                                                        class="text-muted fst-italic">"{{ $registration->draft_data['catatan_harian_keterangan'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kegiatan Harian</strong></td>
                                                <td>{{ $registration->draft_data['kegiatan_harian_nama'] ?? '-' }}</td>
                                                <td>{{ !empty($registration->draft_data['kegiatan_harian_status']) ? implode(', ', $registration->draft_data['kegiatan_harian_status']) : '-' }}
                                                </td>
                                                <td><small
                                                        class="text-muted fst-italic">"{{ $registration->draft_data['kegiatan_harian_keterangan'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Data Panen</strong> <small>(Siklus Lalu)</small></td>
                                                <td>{{ $registration->draft_data['data_panen_nama'] ?? '-' }}</td>
                                                <td>{{ !empty($registration->draft_data['data_panen_status']) ? implode(', ', $registration->draft_data['data_panen_status']) : '-' }}
                                                </td>
                                                <td><small
                                                        class="text-muted fst-italic">"{{ $registration->draft_data['data_panen_keterangan'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>

                                {{-- Bagian 2: Lingkungan & Kebersihan --}}
                                <h8 class="mt-4 mb-3">● Lingkungan & Kebersihan</h8>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h8>Potensi & Kondisi Polusi</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Potensi Kontaminasi Dari</strong></td>
                                                <td>:
                                                    {{ !empty($registration->draft_data['kontaminasi']) ? implode(', ', $registration->draft_data['kontaminasi']) : '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Penjelasan Potensi Polusi</strong></td>
                                                <td>: <small
                                                        class="text-muted fst-italic">"{{ $registration->draft_data['potensi_polusi'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kondisi Kontaminasi</strong></td>
                                                <td>: <small
                                                        class="text-muted fst-italic">"{{ $registration->draft_data['kondisi_kontaminasi'] ?? '-' }}"</small>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Lingkungan Sekitar</strong></td>
                                                <td>:
                                                    {{ !empty($registration->draft_data['lingkungan']) ? implode(', ', $registration->draft_data['lingkungan']) : '-' }}
                                                    @if (!empty($registration->draft_data['lingkungan_lain_keterangan']))
                                                        <small class="text-muted d-block">(Lainnya:
                                                            {{ $registration->draft_data['lingkungan_lain_keterangan'] }})</small>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-3">Manajemen Sampah & Sanitasi</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Pembuangan Baterai</strong></td>
                                                <td>: {{ $registration->draft_data['sampah_baterai'] ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pembuangan Plastik, Kaleng, dll.</strong></td>
                                                <td>: {{ $registration->draft_data['sampah_plastik'] ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pembuangan Sampah Lainnya</strong></td>
                                                <td>: {{ $registration->draft_data['sampah_lain'] ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Ketersediaan Toilet</strong></td>
                                                <td>: {{ ucfirst($registration->draft_data['toilet'] ?? '?') }}</td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="col-md-6">
                                        <h8>Kondisi Tanaman & Sempadan</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Jenis Pohon di Galengan</strong></td>
                                                <td>: {{ $registration->draft_data['kondisi_tanaman'] ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jumlah Pohon</strong></td>
                                                <td>: {{ ucfirst($registration->draft_data['jumlah_pohon'] ?? '?') }}
                                                    @if (!empty($registration->draft_data['jumlah_pohon_ket']))
                                                        <small
                                                            class="text-muted d-block fst-italic">"{{ $registration->draft_data['jumlah_pohon_ket'] }}"</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Kondisi Sempadan</strong></td>
                                                <td>: {{ ucfirst($registration->draft_data['sempadan'] ?? '?') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sempadan Curah</strong></td>
                                                <td>: {{ $registration->draft_data['sempadan_curah'] ?? '-' }} m</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sempadan Sungai</strong></td>
                                                <td>: {{ $registration->draft_data['sempadan_sungai'] ?? '-' }} m</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sempadan Pantai</strong></td>
                                                <td>: {{ $registration->draft_data['sempadan_pantai'] ?? '-' }} m</td>
                                            </tr>
                                        </table>

                                        <h5 class="mt-3">Pembukaan Lahan Baru</h5>
                                        <p>
                                            <strong>Apakah ada pembukaan lahan baru di sebelah lahan?</strong><br>
                                            {{ ucfirst($registration->draft_data['pembukaan'] ?? '?') }}
                                            @if (($registration->draft_data['pembukaan'] ?? '') === 'ya')
                                                <small
                                                    class="text-muted d-block fst-italic">"{{ $registration->draft_data['pembukaan_lahan'] ?? '' }}"</small>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- end --}}
                    {{--  --}} 
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingEight">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                <strong>Step 8: Gambar Tambak & Memo Laporan</strong>
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    {{-- Kolom Kiri untuk Gambar --}}
                                    <div class="col-md-7">
                                        <h8>Hasil Gambar/Sketsa & Foto Tambak</h8>

                                        @php
                                            // Ambil kedua field data secara terpisah dari draft
                                            $gambarSketsa = $registration->draft_data['gambar_tambak'] ?? null;
                                            $gambarUpload = $registration->draft_data['gambar_tambak_upload_base64'] ?? null;
                                            
                                            // Cek apakah ada gambar yang tersimpan
                                            $hasImage = !empty($gambarSketsa) || !empty($gambarUpload);
                                        @endphp

                                        @if ($hasImage)

                                            {{-- Tampilkan SKETSA (dari Canvas) --}}
                                            @if (!empty($gambarSketsa))
                                                <h6 class="mt-3">1. Sketsa/Gambar Tangan</h6>
                                                <div class="border rounded p-2 mb-3 d-inline-block">
                                                    <img src="{{ $gambarSketsa }}"
                                                        class="img-fluid rounded" alt="Sketsa Tambak" style="max-height: 400px; width: auto;">
                                                </div>
                                            @endif

                                            {{-- Tampilkan FOTO UPLOAD --}}
                                            @if (!empty($gambarUpload))
                                                <h6 class="mt-3 @if(!empty($gambarSketsa)) mt-4 @endif">2. Foto Upload Tambak</h6>
                                                <div class="border rounded p-2 mb-3 d-inline-block">
                                                    <img src="{{ $gambarUpload }}"
                                                        class="img-fluid rounded" alt="Foto Tambak Upload" style="max-height: 400px; width: auto;">
                                                </div>
                                            @endif
                                            
                                        @else 
                                            {{-- Kondisi jika keduanya kosong --}}
                                            <p class="text-muted mt-3">(Tidak ada gambar sketsa atau foto upload.)</p>
                                        @endif
                                    </div>

                                    {{-- Kolom Kanan untuk Memo --}}
                                    <div class="col-md-5">
                                        <h8>Memo Laporan</h8>
                                        <div class="p-3 rounded"
                                            style="background-color: #f8f9fa; border: 1px solid #dee2e6; min-height: 200px;">
                                            <p class="text-muted fst-italic">
                                                "{!! nl2br(e($registration->draft_data['memo'] ?? 'Tidak ada memo laporan.')) !!}"
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ======================= ITEM UNTUK STEP 9: DATA FINAL & PETA TAMBAK ======================= --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingNine">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                <strong>Step 9: Data Final & Peta Tambak</strong>
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine"
                            data-bs-parent="#registrationDetailAccordion">
                            <div class="accordion-body">

                                <div class="row">
                                    {{-- Kolom Kiri untuk Data Lokasi dan Luas --}}
                                    <div class="col-md-5">
                                        <h8>Data Lokasi & Luas</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Koordinat Lokasi (GPS)</strong></td>
                                                <td>: {{ $registration->draft_data['koordinat_lokasi'] ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Alamat Terdeteksi</strong></td>
                                                <td>:
                                                    {{ $registration->draft_data['alamat_lokasi'] ?? '(Tidak ada koneksi saat pengambilan)' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tanggal Update</strong></td>
                                                <td>:
                                                    {{ !empty($registration->draft_data['update_date']) ? \Carbon\Carbon::parse($registration->draft_data['update_date'])->format('d F Y') : '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Luas</strong></td>
                                                <td>: {{ $registration->draft_data['total_luas'] ?? '-' }} m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Luas Efektif</strong></td>
                                                <td>: {{ $registration->draft_data['luas_efektif'] ?? '-' }} m²</td>
                                            </tr>
                                        </table>

                                        <h8 class="mt-4">Luas per Petak</h8>
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td width="50%"><strong>Petak 1</strong></td>
                                                <td>: {{ $registration->draft_data['luas_petak_1'] ?? '-' }} m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Petak 2</strong></td>
                                                <td>: {{ $registration->draft_data['luas_petak_2'] ?? '-' }} m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Petak 3</strong></td>
                                                <td>: {{ $registration->draft_data['luas_petak_3'] ?? '-' }} m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Tandon</strong></td>
                                                <td>: {{ $registration->draft_data['luas_tandon'] ?? '-' }} m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Petak Pembagi</strong></td>
                                                <td>: {{ $registration->draft_data['luas_petak_pembagi'] ?? '-' }} m²</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jarak Sepadan</strong></td>
                                                <td>: {{ $registration->draft_data['jarak_sepadan'] ?? '-' }} m</td>
                                            </tr>
                                        </table>
                                    </div>

                                    {{-- Kolom Kanan untuk Gambar Peta --}}
                                    <div class="col-md-7">
                                        <h8>Gambar Peta Tambak</h8>
                                        {{-- Ambil gambar yang di-upload base64 (prioritas utama) --}}
                                        @php
                                            $uploadedImage = $registration->draft_data['peta_tambak_upload_base64'] ?? null;
                                            $drawnImage = $registration->draft_data['gambar_peta_tambak'] ?? null;
                                            $imageSource = $uploadedImage ?: $drawnImage;
                                        @endphp
                                        @if (!empty($imageSource))
                                            <div class="border rounded p-2 d-inline-block">
                                                {{-- Gunakan $imageSource yang sudah dipilih (upload atau gambar) --}}
                                                <img src="{{ $imageSource }}"
                                                    class="img-fluid rounded" style="max-height: 500px;" alt="Gambar Peta Tambak">
                                            </div>
                                            
                                            {{-- Tampilkan informasi sumber gambar (opsional) --}}
                                            <p class="text-muted mt-2">
                                                Sumber Gambar: {{ !empty($uploadedImage) ? 'Upload File' : 'Canvas Gambar' }}
                                            </p>

                                        @else
                                            <p class="text-muted">(Tidak ada gambar peta tambak)</p>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- end --}}

                    {{-- Anda bisa melanjutkan pola ini untuk menampilkan data dari step-step lainnya --}}

                </div>
            </div>

            <div class="card-footer text-end bg-light">
                {{-- 3. TOMBOL AKSI UTAMA --}}
                <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle me-2"></i> Tolak Pendaftaran
                </button>
                <a href="{{ route('approval.showApproveForm', $registration->id) }}" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle me-2"></i> Lanjutkan ke Form Persetujuan
                </a>
            </div>
        </div>
    </div>

    {{-- 4. MODAL UNTUK FORM PENOLAKAN --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Pendaftaran: {{ $registration->reg }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                {{-- Pastikan route untuk reject sudah Anda definisikan di web.php --}}
                <form action="{{ route('approval.reject', $registration->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Anda akan menolak pendaftaran ini. Harap berikan alasan yang jelas di bawah ini.</p>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Alasan Penolakan <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" name="rejection_reason" id="rejection_reason" rows="4" required
                                minlength="10"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
