@extends('layout.inspektur.app')

@section('content')

<div class="container mt-4 mb-5">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 1000px; min-height: 500px;">

        <!-- Header biru -->
        <div class="card-header bg-primary text-white text-center py-3 rounded-top">
            <h5 class="mb-0" style="font-size: 24px;">Tambah Kabupaten</h5>
        </div>

        <!-- Body form -->
        <div class="card-body px-5 py-5">

            <form action="{{ route('regencies.store') }}" method="POST" id="form">
                @csrf

                <!-- Nama Kabupaten -->
                <div class="row mb-4 align-items-center">
                    <label class="col-md-3 col-form-label fw-semibold">Nama Kabupaten</label>
                    <div class="col-md-9">
                        <input type="text"
                               class="form-control form-control-lg"
                               name="regency_name"
                               placeholder="Masukkan nama kabupaten"
                               required>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-center gap-3 mt-5">
                    <a href="{{ route('regencies.index') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
