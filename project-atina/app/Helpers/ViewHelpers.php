<?php

if (!function_exists('compareAndHighlight')) {
    /**
     * Memberikan kelas CSS 'bg-warning' jika nilai baru berbeda
     * dengan nilai lama dan nilai baru tidak kosong.
     */
    function compareAndHighlight($original, $new) {
        // Normalisasi null/kosong untuk perbandingan
        $original = $original ?? '';
        $new = $new ?? '';

        // Hanya tandai jika nilainya BERBEDA dan nilai BARU tidak kosong
        return ($original != $new && $new !== '') ? 'bg-warning rounded px-2' : '';
    }
}

if (!function_exists('hasValidData')) {
    /**
     * Memeriksa apakah sebuah array memiliki setidaknya satu
     * sub-array yang berisi data valid (tidak semua null/kosong).
     */
    function hasValidData($data) {
        if (!isset($data) || !is_array($data)) {
            return false;
        }

        // Filter semua baris yang tidak valid
        $filteredData = array_filter($data, function($row) {
            // Sebuah baris dianggap valid jika:
            // 1. Ini adalah array
            // 2. Tidak kosong (setelah memfilter nilai null/kosong di dalamnya)
            return is_array($row) && !empty(array_filter($row));
        });

        // Kembalikan true jika ada setidaknya satu baris valid
        return !empty($filteredData);
    }
}
