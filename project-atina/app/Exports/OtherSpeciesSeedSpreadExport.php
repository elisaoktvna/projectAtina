<?php

namespace App\Exports;

use App\Models\OtherSpeciesSeedSpread;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class OtherSpeciesSeedSpreadExport implements FromView, WithStyles, WithColumnWidths, WithEvents
{
    protected $code; // Ini adalah query pencarian

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function view(): View
    {
        $query = OtherSpeciesSeedSpread::with([
            'pond.registration',
            'pond.farmer',
            'inspection.inspector'
        ]);

        if (!empty($this->code)) {
            $code = $this->code;
            $query->whereHas('pond', function($q_pond) use ($code) {
                $q_pond->where('code', 'like', '%' . $code . '%');
            });
        }

        $spreads = $query->latest('date')->get();

        return view('inspektur.laporan.excel.otherspecies-export', [
            'spreads' => $spreads
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1, 3);

                // Header: 12 Kolom (A-L)
                $sheet->mergeCells('A1:L1');
                $sheet->setCellValue('A1', 'Other Seed Spread Data'); // Sesuai permintaan
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->mergeCells('A2:L2');
                $updateText = 'Update : ' . Carbon::now()->translatedFormat('F d, Y');
                $sheet->setCellValue('A2', $updateText);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $headerRange = 'A4:L4'; // Header di baris 4
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $dataRange = 'A1:L' . ($sheet->getHighestDataRow()); // Range dari header blade
        return [
            $dataRange => [
                'borders' => [
                    'allBorders' => [ 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN ],
                ],
                'alignment' => [ 'vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true ],
            ],
            'A5:A' . ($sheet->getHighestDataRow()) => [ // Data No.
                'alignment' => [ 'horizontal' => Alignment::HORIZONTAL_CENTER ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        // Sesuai 12 header permintaan
        return [
            'A' => 5,   // No
            'B' => 10,  // Reg
            'C' => 10,  // Code
            'D' => 25,  // Name of Farm
            'E' => 12,  // Date
            'F' => 12,  // Number of Pond
            'G' => 10,  // Area
            'H' => 15,  // Spesies
            'I' => 18,  // Type of Stock (PL/GL)
            'J' => 10,  // Total
            'K' => 20,  // Name
            'L' => 20,  // Name of Suplier
        ];
    }
}
