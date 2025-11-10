<?php

namespace App\Exports;

use App\Models\Pond;
use Illuminate\Contracts\View\View; // <-- Ganti interface
use Maatwebsite\Excel\Concerns\FromView; // <-- Ganti interface

// Hapus semua interface lama (FromCollection, WithHeadings, WithMapping, dll)
// Kita hanya butuh FromView
class MasterListExport implements FromView
{
    protected $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        // 1. Ambil query dasar
        $query = Pond::query();

        // 2. Terapkan filter jika ada
        if ($this->code) {
            $query->where('code', 'like', '%' . $this->code . '%');
        }

        // 3. Eager Load SEMUA relasi yang kita butuhkan
        //    (Gunakan nama relasi jamak dari Langkah 1)
        $ponds = $query->with([
            'registration',
            'farmer',
            'inspector',
            'regency',      // <-- Relasi lokasi
            'subdistrict',  // <-- Relasi lokasi
            'village',      // <-- Relasi lokasi
            'shrimpSeedSpreads', // <-- Relasi Jamak
            'milkfishSeedSpreads', // <-- Relasi Jamak
            'otherSpeciesSeedSpreads', // <-- Relasi Jamak
            'supportingInputs' // <-- Relasi Jamak
        ])->get();

        // 4. Kirim data ke file Blade baru (yang akan kita buat di Langkah 3)
        return view('inspektur.laporan.excel.masterlist-excel', [
            'ponds' => $ponds
        ]);
    }
}
