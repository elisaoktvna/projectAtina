@extends('inspektur.registration.index')

@section('registration-content')
<div class="card">
    <div class="card-body text-center">
        <h3 class="card-title">Halaman Step 9</h3>

        <h1>Halo saya elisa</h1>
        <p class="text-muted">Fitur untuk Step 9 sedang dalam pengembangan.</p>

        {{-- ================================= --}}
        {{-- TOMBOL NAVIGASI --}}
        {{-- ================================= --}}
        <div class="mt-5">
            {{-- Tombol ini sekarang mengarah ke Step 6 dengan membawa REG --}}
            <a href="{{ route('registration.step8.create', ['reg' => request()->query('reg')]) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Kembali ke Step 8
            </a>

            {{-- Tombol "Next" bisa ditambahkan di sini nanti --}}
            {{-- <a href="{{ route('registration.step8.create', ['reg' => request()->query('reg')]) }}" class="btn btn-primary">Next</a> --}}
        </div>

    </div>
</div>
@endsection
