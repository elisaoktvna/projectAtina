@extends('layout.inspektur.app')

@push('styles')
    {{-- CSS untuk Select2 dan Stepper --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single { height: 38px; border: 1px solid #ced4da; padding-top: 5px;}
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
        .stepper{display:flex;justify-content:center;align-items:flex-start;margin:30px auto;position:relative;max-width:800px;width:100%;gap:10px}.stepper .step{display:flex;flex-direction:column;align-items:center;text-decoration:none;color:#6c757d;position:relative;flex:1}.stepper .step .circle{display:flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:50%;background:#ccc;color:#fff;font-weight:700;font-size:15px;z-index:2;transition:all .4s ease}.stepper .step p{margin-top:10px;font-size:14px;font-weight:500;text-align:center}.stepper .step.active .circle{background:#0d6efd}.stepper .step.active p{color:#0d6efd;font-weight:600}.stepper .step.completed .circle{background:#198754}.stepper .step.completed p{color:#198754}.stepper .step::after{content:"";position:absolute;top:21px;left:calc(50% + 21px);width:calc(100% - 42px);height:3px;background:#dee2e6;z-index:1;transition:background .4s ease}.stepper .step:last-child::after{display:none}.stepper .step.completed::after{background:#198754}
    </style>
@endpush

@section('content')
    @php
        $steps = [
            ['label' => 'Detail & Operasional', 'route' => 'inspeksi.step1.create'],
            ['label' => 'Pertanyaan Teknis', 'route' => 'inspeksi.step2.create'],
            ['label' => 'Finalisasi & Laporan', 'route' => 'inspeksi.step3.create'],
        ];
        $currentRoute = request()->route()->getName();
        $activeIndex = array_search($currentRoute, array_column($steps, 'route'));
        // Fallback jika route tidak ditemukan (misalnya halaman index)
        if ($activeIndex === false) $activeIndex = -1;
    @endphp

    <div class="stepper" id="stepper">
        @foreach($steps as $i => $step)
            @php
                $classes = '';
                if ($i === $activeIndex) $classes = 'active';
                elseif ($i < $activeIndex) $classes = 'completed';
            @endphp

            {{-- PERBAIKAN: Gunakan >= agar step aktif dan sebelumnya bisa diklik --}}
            <a href="{{ $activeIndex >= $i ? route($step['route'], ['kode_inspeksi' => request()->get('kode_inspeksi')]) : '#' }}" class="step {{ $classes }}">
                <div class="circle">{{ $i + 1 }}</div>
                <p>{{ $step['label'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-4">
        @yield('inspeksi-content')
    </div>
@endsection

@push('scripts')
    {{-- Meneruskan semua @push('scripts') dari halaman anak (seperti step1.blade.php) --}}
@endpush
