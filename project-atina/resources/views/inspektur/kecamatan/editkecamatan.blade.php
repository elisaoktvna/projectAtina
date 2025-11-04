@extends('layout.inspektur.app')

@section('content')

<div class="container mt-4">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 1000px;">
        <div class="card-header bg-primary text-white text-center py-3 rounded-top">
            <h5 class="mb-0" style="font-size: 24px;">Edit Kecamatan</h5>
        </div>

        <div class="card-body px-5 py-4">
            <form action="{{ route('kecamatan.update', $kecamatan->id) }}" method="POST" id="form">
                @csrf
                @method('PUT')

                <!-- Pilih Kabupaten -->
                <div class="row mb-4">
                    <label class="col-md-3 col-form-label fw-semibold">Kabupaten</label>
                    <div class="col-md-9">
                        <select name="regency_id" class="form-select form-select-lg" required>
                            <option value="" disabled>Pilih Kabupaten</option>
                            @foreach ($regencies as $regency)
                                <option value="{{ $regency->id }}"
                                    {{ $kecamatan->regency_id == $regency->id ? 'selected' : '' }}>
                                    {{ $regency->regency_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Nama Kecamatan -->
                <div class="row mb-4">
                    <label class="col-md-3 col-form-label fw-semibold">Nama Kecamatan</label>
                    <div class="col-md-9">
                        <input type="text"
                               name="subdistrict_name"
                               class="form-control form-control-lg"
                               value="{{ $kecamatan->subdistrict_name }}"
                               placeholder="Masukkan nama kecamatan"
                               required>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="{{ route('kecamatan.index') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i> Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
