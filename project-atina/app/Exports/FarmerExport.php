<?php

namespace App\Exports;

use App\Models\Farmer;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class FarmerExport implements FromView, WithStyles, WithColumnWidths, WithEvents
{
    protected $search;

    public function __construct($search)
    {
        $this->search = $search;
    }

    public function view(): View
    {
        // Logika query ini HARUS SAMA PERSIS dengan di FarmerController@index
        $query = Farmer::query();

        if (!empty($this->search)) {
            $query->where('name_of_farmer', 'like', '%' . $this->search . '%');
        }

        $farmers = $query->latest('created_at')->get();

        // Mengarah ke file blade excel baru
        return view('inspektur.laporan.excel.farmer-excel', [
            'farmers' => $farmers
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

                // 2. Set Judul Utama (5 kolom: A-E)
                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue('A1', 'LIST OF FARMER PT. ALTER TRADE INDONESIA (ATINA) - SIDOARJO');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // 3. Set Judul Tanggal Update
                $sheet->mergeCells('A2:E2');
                $updateText = 'Update : ' . Carbon::now()->translatedFormat('F d, Y');
                $sheet->setCellValue('A2', $updateText);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // 4. Atur style Header (sekarang di baris 4)
                $headerRange = 'A4:E4';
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
        // Border diterapkan dari A2 (header di blade) sampai sel terakhir
        $dataRange = 'A1:E' . ($sheet->getHighestDataRow());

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
        // Sesuai 5 header baru Anda
        return [
            'A' => 5,   // No.
            'B' => 15,  // Code Of Farmer
            'C' => 30,  // Name of Farmer
            'D' => 40,  // Adress
            'E' => 20,  // Telpon Number
        ];
    }
}
