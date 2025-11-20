<?php

namespace App\Exports;

use App\Models\ShrimpSeedSpread;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class ShrimpSeedSpreadExport implements FromView, WithStyles, WithColumnWidths, WithEvents
{
    protected $code; // Ini adalah query pencarian

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function view(): View
    {
        // Logika query ini SAMA PERSIS dengan di ShrimpSeedSpreadController@index
        $query = ShrimpSeedSpread::with([
            'pond.registration',
            'pond.farmer', // Kita butuh farmer untuk 'Name'
            'inspection.inspector' // Untuk data inspektur (jika ada)
        ]);

        if (!empty($this->code)) {
            $code = $this->code;
            $query->whereHas('pond', function($q_pond) use ($code) {
                $q_pond->where('code', 'like', '%' . $code . '%');
            });
        }

        $spreads = $query->latest('date')->get();

        // Mengarah ke file blade excel baru
        return view('inspektur.laporan.excel.shrimp-excel', [
            'spreads' => $spreads
        ]);
    }

    /**
     * Menambahkan Judul dan style header
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // 1. Sisipkan 3 baris baru di atas (untuk Judul)
                $sheet->insertNewRowBefore(1, 3);

                // 2. Set Judul Utama (11 kolom: A-K)
                $sheet->mergeCells('A1:K1');
                $sheet->setCellValue('A1', 'Shrimp Seed Spread Data');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // 3. Set Judul Tanggal Update
                $sheet->mergeCells('A2:K2');
                $updateText = 'Update : ' . Carbon::now()->translatedFormat('F d, Y');
                $sheet->setCellValue('A2', $updateText);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // 4. Atur style Header (sekarang di baris 4)
                $headerRange = 'A4:K4';
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }

    /**
     * Atur style untuk sel data
     */
    public function styles(Worksheet $sheet)
    {
        // Data di view (blade) dimulai dari baris 2 (A2)
        // Setelah 3 baris judul ditambahkan, data akan dimulai di A5
        $dataRange = 'A1:K' . ($sheet->getHighestDataRow());

        return [
            // Terapkan border ke semua sel (header + data)
            $dataRange => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_TOP, // Rata atas
                    'wrapText' => true,
                ],
            ],
            // Pastikan data No. rata tengah
            'A5:A' . ($sheet->getHighestDataRow()) => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

    /**
     * Atur lebar kolom
     */
    public function columnWidths(): array
    {
        // Sesuai 11 header baru Anda
        return [
            'A' => 5,   // No
            'B' => 10,  // Reg
            'C' => 10,  // Code
            'D' => 25,  // Name of Farm
            'E' => 12,  // Date
            'F' => 12,  // Number of Pond
            'G' => 10,  // Area
            'H' => 18,  // Type of Stock (PL/GL)
            'I' => 10,  // Total
            'J' => 20,  // Name
            'K' => 20,  // Name of Supplier
        ];
    }
}
