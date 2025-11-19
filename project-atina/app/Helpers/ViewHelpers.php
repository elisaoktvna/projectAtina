<?php

if (!function_exists('compareAndHighlight')) {
    function compareAndHighlight($oldValue, $newValue) {
        $old = trim(strtolower($oldValue ?? ''));
        $new = trim(strtolower($newValue ?? ''));

        $isNewValuePresent = !is_null($newValue) && (string)$newValue !== '';

        // Highlight jika:
        // 1. Nilai baru ada DAN berbeda dari nilai lama (Change).
        // 2. Nilai baru ada DAN nilai lama kosong (Add).
        if ($isNewValuePresent && ($old !== $new || empty($old))) {
            return 'bg-warning fw-bold';
        }

        return '';
    }
}

if (!function_exists('getNewValue')) {
    function getNewValue($oldValue, $newValue, $label = 'N/A') {
        // Tampilkan nilai baru jika diisi (termasuk 0)
        if (!is_null($newValue) && (string)$newValue !== '') {
            return $newValue;
        }

        // Tampilkan nilai lama sebagai fallback (termasuk 0)
        if (!is_null($oldValue) && (string)$oldValue !== '') {
            return $oldValue;
        }

        return $label;
    }
}
