@php
    // Ambil REG dari URL untuk memastikan semua link tab membawanya
    $currentReg = request()->query('reg');
    $currentRoute = request()->route()->getName();
@endphp

{{--
  Hanya tampilkan navigasi tab ini jika step yang sedang aktif memiliki "children".
  Variabel $steps dan $activeIndex ini didapat dari file index.blade.php utama.
--}}
@if(isset($steps[$activeIndex]['children']))
    <ul class="nav nav-tabs nav-fill mb-4">
        @foreach($steps[$activeIndex]['children'] as $child)
            <li class="nav-item">
                <a class="nav-link {{ $child['route'] === $currentRoute ? 'active fw-bold' : '' }}"
                   href="{{ route($child['route'], ['reg' => $currentReg]) }}">
                   {{ $child['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
@endif
