@php
    // Ambil REG dari URL, jika ada
    $currentReg = request()->query('reg');
    $currentRoute = request()->route()->getName();

    // Struktur baru dengan 'children' untuk step 4 dan turunannya
    $steps = [
        ['label' => 'Formulir Pendaftaran', 'route' => 'registration.step1.create'],
        ['label' => 'Pernyataan Petani', 'route' => 'registration.step2.create'],
        ['label' => 'Pertanyaan Pengelola', 'route' => 'registration.step3.create'],
        [
            'label' => 'Pertanyaan Pendega',
            'route' => 'registration.step4.create',
            'children' => [
                ['label' => 'Pendega', 'route' => 'registration.step4.create'],
                ['label' => 'Teknis Budidaya', 'route' => 'registration.step5.create'],
                ['label' => 'Panen & Pasca Panen', 'route' => 'registration.step6.create'],
                ['label' => 'Pencatatan', 'route' => 'registration.step7.create'],
            ]
        ]
    ];

    // Logika baru untuk menemukan step aktif, termasuk di dalam children
    $activeIndex = -1;
    foreach ($steps as $i => $step) {
        if ($step['route'] === $currentRoute) {
            $activeIndex = $i;
            break;
        }
        if (isset($step['children'])) {
            foreach ($step['children'] as $child) {
                if ($child['route'] === $currentRoute) {
                    $activeIndex = $i;
                    break 2;
                }
            }
        }
    }
@endphp
