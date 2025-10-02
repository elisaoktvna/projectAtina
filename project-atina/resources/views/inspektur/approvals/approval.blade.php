@extends('layout.inspektur.app')

@section('content')
    <div class="container mt-4" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0"><i class="bi bi-check2-circle me-2"></i>Formulir Persetujuan Pendaftaran</h3>
            </div>
            <div class="card-body p-4">
                
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        <strong>Gagal!</strong> {{ session('error') }}
                    </div>
                @endif

                <div class="alert alert-light border">
                    <p class="mb-1"><strong>No. Registrasi:</strong> {{ $registration->reg }}</p>
                    <p class="mb-0"><strong>Nama Tambak:</strong> {{ $registration->draft_data['nama_tambak'] ?? 'N/A' }}
                    </p>
                </div>

                <p class="mt-3">Anda akan menyetujui pendaftaran ini. Silakan lengkapi data di bawah ini untuk finalisasi.
                </p>
                <hr>

                <form action="{{ route('approval.approve', $registration->id) }}" method="POST">
                    @csrf
                    {{-- KODE TAMBAK FINAL --}}
                    <div class="mb-3">
                        <label for="code" class="form-label"><strong>Kode Tambak Final</strong> <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg @error('code') is-invalid @enderror"
                            id="code" name="code" value="{{ old('code') }}" required
                            style="text-transform: uppercase;" placeholder="Contoh: SIDO-001">
                        <div class="form-text">Kode ini akan menjadi ID resmi untuk tambak di masterlist. Input akan
                            otomatis menjadi huruf kapital.</div>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- INPUT BARU: INISIAL INTERNAL --}}
                    <div class="mb-3">
                        <label for="registered_by_initials" class="form-label"><strong>Inisial Internal
                                Pendaftar</strong></label>
                        <input type="text" class="form-control @error('registered_by_initials') is-invalid @enderror"
                            id="registered_by_initials" name="registered_by_initials"
                            value="{{ old('registered_by_initials') }}" style="text-transform: uppercase;"
                            placeholder="Contoh: RZ">
                        <div class="form-text">Inisial petugas internal yang pertama kali mendaftarkan.</div>
                        @error('registered_by_initials')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- STATUS TAMBAK --}}
                    {{-- STATUS TAMBAK --}}
                    <div class="mb-3">
                        <label for="farm_status" class="form-label"><strong>Status Tambak</strong></label>
                        <select name="farm_status" id="farm_status" class="form-select @error('farm_status') is-invalid @enderror">

                            {{-- Nilai 'active' akan terpilih secara default --}}
                            <option value="active" @if(old('farm_status', 'active') == 'active') selected @endif>Aktif</option>

                            <option value="inactive" @if(old('farm_status') == 'inactive') selected @endif>Tidak Aktif</option>

                            {{-- Opsi yang hilang telah ditambahkan --}}
                            <option value="other" @if(old('farm_status') == 'other') selected @endif>Lainnya</option>

                        </select>
                        @error('farm_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <a href="{{ route('approval.detail', $registration->id) }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi & Buat Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
