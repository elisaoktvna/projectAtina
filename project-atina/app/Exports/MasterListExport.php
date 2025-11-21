<?php

namespace App\Exports;

use App\Models\Pond;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings; // Kita pakai untuk memetakan nama kolom
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MasterListExport implements FromView, WithStyles, WithEvents, WithColumnWidths, WithHeadings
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
        // Query ini tetap sama
        $query = Pond::query();

        if ($this->code) {
            $query->where('code', 'like', '%' . $this->code . '%');
        }

        // [PERBAIKAN] Kita tambahkan eager loading untuk relasi bertingkat
        $ponds = $query->with([
            'registration', 'farmer', 'inspector',
            'regency', 'subdistrict', 'village',

            // Ini adalah relasi untuk data tebar benih (sudah ada)
            'shrimpSeedSpreads',
            'milkfishSeedSpreads',
            'otherSpeciesSeedSpreads',
            'supportingInputs',

            // [PERBAIKAN] Tambahkan ini untuk memuat data Inspektur dari setiap tebar benih
            'shrimpSeedSpreads.inspection.inspector',
            'milkfishSeedSpreads.inspection.inspector',
            'otherSpeciesSeedSpreads.inspection.inspector',
            'supportingInputs.inspection.inspector',

        ])->get();

        // Menunjuk ke file Blade
        return view('inspektur.laporan.excel.masterlist-excel', [
            'ponds' => $ponds
        ]);
    }

    /**
     * Mengatur border untuk semua data
     */
    public function styles(Worksheet $sheet)
    {
        // Baris 1-3 adalah Judul, Baris 4-5 adalah Header
        // Data dimulai dari baris 4 (header)
        $startCell = 'A4';
        $endCell = $sheet->getHighestDataColumn() . $sheet->getHighestDataRow();
        $range = $startCell . ':' . $endCell;

        return [
            // 1. Terapkan BORDER ke semua sel (header + data)
            $range => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'], // Hitam
                    ],
                ],
                // [TAMBAHAN] Pastikan text-wrapping aktif untuk data
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
                    'wrapText' => true,
                ],
            ],

            // 2. Styling Header (Baris 4 & 5)
            'A4:AZ5' => [ // 52 kolom (AZ)
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'wrapText' => true, // Izinkan header membungkus teks
                ],
            ],

            // [TAMBAHAN] Atur alignment default untuk kolom data
            'A6:J' . $sheet->getHighestDataRow() => [
                 'alignment' => [ 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP ],
            ],
            'O6:T' . $sheet->getHighestDataRow() => [
                 'alignment' => [ 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP ],
            ],
        ];
    }

    /**
     * Mengatur Freeze Panes (agar bisa di-scroll)
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Bekukan 20 kolom pertama (A sampai T) dan 5 baris pertama
                // Sel 'U6' adalah sel pertama yang akan bergerak
                $sheet->freezePane('U6');
            },
        ];
    }

    /**
     * Memberi tahu Maatwebsite nama kolom kita (untuk mapping)
     * Ini TIDAK akan membuat header baru, hanya untuk referensi
     */
    public function headings(): array
    {
        // 52 Kolom Sesuai Urutan di Blade
        return [
            // Info Tambak (20)
            'No', 'Reg', 'Code', 'Location', 'Name of Farms', 'Name of Farmer',
            'Assistant of Farmer', 'Name of Caretaker', 'Total Area (Ha)', 'Effective Area (Ha)',
            'Date', 'Hour', 'INISIAL / INTERNAL', 'Name of Inspector', 'Legality of Farms',
            'Total Pond', 'Date Agreement', 'Status of Farms', 'Register Members', 'Farm Location',

            // Shrimp (6)
            'Shrimp Date', 'Shrimp Pond', 'Shrimp Type', 'Shrimp Total', 'Shrimp Source', 'Shrimp Harvest Plan',

            // Milkfish (6)
            'Milkfish Date', 'Milkfish Pond', 'Milkfish Type', 'Milkfish Total', 'Milkfish Source', 'Milkfish Est. Harvest (Kg)',

            // Other Species (5)
            'Other Date', 'Other Species', 'Other Type', 'Other Total', 'Other Source',

            // Supporting Inputs (8)
            'Input Name', 'Input Date', 'Input Pond', 'Input Qty', 'Input Unit',
            'Input Allowed/Forbidden', 'Input Phase', 'Input Supplier',

            // Audit/Training (7)
            'Audit Findings', 'Audit Training Date', 'Audit Training Hour', 'Audit Legality',
            'Audit Certificate', 'Audit Location', 'Audit File Inspection'
        ];
    }

    /**
     * Mengatur lebar pasti untuk SETIAP kolom (A sampai AZ)
     * Inilah yang akan memperbaiki "kolom berantakan"
     */
    public function columnWidths(): array
    {
        return [
            // Info Tambak (A - T)
            'A' => 5,   // No
            'B' => 8,   // Reg
            'C' => 10,  // Code
            'D' => 15,  // Location
            'E' => 25,  // Name of Farms
            'F' => 20,  // Name of Farmer
            'G' => 20,  // Assistant of Farmer
            'H' => 20,  // Name of Caretaker
            'I' => 12,  // Total Area (Ha)
            'J' => 12,  // Effective Area (Ha)
            'K' => 12,  // Date
            'L' => 15,  // Hour
            'M' => 15,  // INISIAL / INTERNAL
            'N' => 20,  // Name of Inspector
            'O' => 18,  // Legality of Farms
            'P' => 12,  // Total Pond (TETAP ADA)
            'Q' => 15,  // Date Agreement
            'R' => 15,  // Status of Farms
            'S' => 15,  // Register Members
            'T' => 30,  // Farm Location

            // Shrimp (U - Z)
            'U' => 12,  // Date
            'V' => 8,   // Pond
            'W' => 15,  // Type
            'X' => 12,  // Total
            'Y' => 20,  // Source
            'Z' => 15,  // Harvest Plan

            // Milkfish (AA - AF)
            'AA' => 12, // Date
            'AB' => 8,  // Pond
            'AC' => 15, // Type
            'AD' => 12, // Total
            'AE' => 20, // Source
            'AF' => 15, // Est. Harvest (Kg)

            // Other Species (AG - AK)
            'AG' => 12, // Date
            'AH' => 15, // Species
            'AI' => 15, // Type
            'AJ' => 12, // Total
            'AK' => 20, // Source

            // Supporting Inputs (AL - AS)
            'AL' => 20, // Input Name
            'AM' => 12, // Date
            'AN' => 8,  // Pond
            'AO' => 10, // Qty
            'AP' => 10, // Unit
            'AQ' => 15, // Allowed/Forbidden
            'AR' => 12, // Phase
            'AS' => 20, // Supplier

            // Audit/Training (AT - AZ)
            'AT' => 20, // Findings
            'AU' => 15, // Training Date
            'AV' => 15, // Training Hour
            'AW' => 15, // Legality
            'AX' => 15, // Certificate
            'AY' => 20, // Location
            'AZ' => 20, // File Inspection
        ];
    }
}
