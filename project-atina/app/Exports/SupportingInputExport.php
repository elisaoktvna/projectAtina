<?php

namespace App\Exports;

use App\Models\SupportingInput;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class SupportingInputExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents
{
    protected $code; // Ini adalah query pencarian

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function collection()
    {
        $query = SupportingInput::with([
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

        // Gunakan created_at daripada start_date yang tidak ada
        $spreads = $query->latest('created_at')->get();

        // Map ke array sederhana
        $rows = [];
        foreach ($spreads as $index => $spread) {
            $rows[] = [
                $index + 1,
                $spread->pond?->registration?->reg ?? '-',
                $spread->pond?->code ?? '-',
                $spread->pond?->name_of_farm ?? '-',
                $spread->date ? date('d-m-Y', strtotime($spread->date)) : '-',
                $spread->product_name ?? '-',
                $spread->quantity ?? '-',
                $spread->unit ?? '-',
                $spread->name_of_supplier ?? '-',
            ];
        }

        return collect($rows);
    }

    public function headings(): array
    {
        return [
            'No',
            'Reg',
            'Kode',
            'Nama Tambak',
            'Tanggal',
            'Jenis / Nama Produk',
            'Kuantitas (kg)',
            'Unit',
            'Sumber',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1, 3);

                // Header: 9 Kolom (A-I)
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'Supporting Input Data');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->mergeCells('A2:I2');
                $updateText = 'Update : ' . Carbon::now()->translatedFormat('F d, Y');
                $sheet->setCellValue('A2', $updateText);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $headerRange = 'A4:I4'; // Header di baris 4
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $dataRange = 'A1:I' . ($sheet->getHighestDataRow()); // Range dari header blade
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
            // Pusatkan beberapa kolom
            'G5:H' . ($sheet->getHighestDataRow()) => [
                'alignment' => [ 'horizontal' => Alignment::HORIZONTAL_CENTER ],
            ]
        ];
    }

    public function columnWidths(): array
    {
        // Sesuai 9 header di blade Anda
        return [
            'A' => 5,   // No
            'B' => 10,  // Reg
            'C' => 10,  // Kode
            'D' => 25,  // Nama Tambak
            'E' => 12,  // Tanggal
            'F' => 25,  // Jenis / Nama Produk
            'G' => 12,  // Kedokan No
            'H' => 12,  // Kuantitas (kg)
            'I' => 20,  // Beli Dari
        ];
    }
}
