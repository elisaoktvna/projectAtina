<?php

namespace App\Exports;

use App\Models\Pond;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PondReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithEvents, WithColumnWidths
{
    protected $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    /**
     * 1. Mengambil data (TIDAK BERUBAH)
     */
    public function collection()
    {
        $query = Pond::with([
            'farmer',
            'regency',
            'subdistrict',
            'village',
            'inspector',
            'registration'
        ]);

        if ($this->code) {
            $query->where('code', 'like', '%' . $this->code . '%');
        }

        return $query->latest('created_at')->get();
    }

    /**
     * 2. Menentukan Judul Kolom (TIDAK BERUBAH)
     * (Ini akan otomatis ditaruh di A2 oleh registerEvents)
     */
    public function headings(): array
    {
        return [
            'Reg',
            'Kode',
            'Nama Tambak',
            'Nama Petani',
            'Pendega',
            'Anemer',
            'Inspektur',
            'Kabupaten',
            'Kecamatan',
            'Desa',
            'Total Area (Ha)',
        ];
    }

    /**
     * 3. Memetakan data (TIDAK BERUBAH)
     */
    public function map($pond): array
    {
        return [
            $pond->registration->reg ?? '-',
            $pond->code,
            $pond->name_of_farm,
            $pond->farmer->name_of_farmer ?? '-',
            $pond->farmer->name_of_caretaker ?? '-',
            $pond->farmer->assistant_of_farmer ?? '-',
            $pond->inspector->nama ?? '-',
            $pond->regency?->regency_name ?? '-',
            $pond->subdistrict?->subdistrict_name ?? '-',
            $pond->village?->village_name ?? '-',
            $pond->total_area,
        ];
    }

    /**
     * 4. Mengatur Lebar Kolom (TIDAK BERUBAH)
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,   'B' => 12,  'C' => 25,  'D' => 20,
            'E' => 20,  'F' => 20,  'G' => 20,  'H' => 18,
            'I' => 18,  'J' => 18,  'K' => 12,
        ];
    }

    /**
     * 5. Mengatur Border (PERBAIKAN)
     */
    public function styles(Worksheet $sheet)
    {
        // PERBAIKAN: Mulai border dari A2 (karena A1 sekarang adalah judul)
        $range = 'A2:' . $sheet->getHighestDataColumn() . $sheet->getHighestDataRow();
        return [
            $range => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ],
        ];
    }

    /**
     * 6. Menambahkan Judul Laporan (PERBAIKAN)
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {

                // PERBAIKAN 1: Sisipkan 1 baris baru di paling atas
                $event->sheet->insertNewRowBefore(1, 1);

                // 2. Set Judul di A1 (baris baru)
                $event->sheet->setCellValue('A1', 'Laporan Data Tambak');

                // 3. Merge sel A1 sampai K1
                $event->sheet->mergeCells('A1:K1');

                // 4. Style Judul (Bold, Rata Kiri)
                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14]
                ]);

                // PERBAIKAN 2: Style Header sekarang ada di BARIS 2 (A2:K2)
                $event->sheet->getStyle('A2:K2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                ]);
            },
        ];
    }
}
