@extends('layout.inspektur.app')

@section('content')

<div class="container">
    <div class="card shadow-lg border-0 mx-auto">
        <div class="card-body">

            <h5 class="card-title text-center" style="font-size: 28px;">Tambah Kecamatan</h5>

            <form action="{{ route('kecamatan.store') }}" method="POST" id="form">
                @csrf

                <!-- Nama Kecamatan -->
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-2 col-form-label">Nama Kecamatan</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control form-control-lg" name="subdistrict_name" placeholder="Masukkan nama kecamatan" required>
                    </div>
                </div>

                <div class="d-flex justify-content-center mt-5">
                    <a href="/kecamatan" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
