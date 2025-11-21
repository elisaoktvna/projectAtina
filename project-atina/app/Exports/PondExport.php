<?php

namespace App\Exports;

use App\Models\Pond;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class PondExport implements FromView, WithStyles, WithColumnWidths, WithEvents
{
    protected $search;

    public function __construct($search)
    {
        $this->search = $search;
    }

    public function view(): View
    {
        // Logika query ini SAMA PERSIS dengan di PondController@index
        $query = Pond::with(['farmer', 'regency', 'subdistrict', 'village', 'inspector', 'registration']);

        if (!empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name_of_farm', 'like', "%{$search}%")
                  ->orWhereHas('farmer', function ($farmerQuery) use ($search) {
                      $farmerQuery->where('name_of_farmer', 'like', "%{$search}%")
                                  ->orWhere('assistant_of_farmer', 'like', "%{$search}%")
                                  ->orWhere('name_of_caretaker', 'like', "%{$search}%");
                  });
            });
        }

        $ponds = $query->latest('created_at')->get();

        // Kita akan buat file view excel baru
        return view('inspektur.laporan.excel.pond-excel', [
            'ponds' => $ponds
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

                // 2. Set Judul Utama
                $sheet->mergeCells('A1:J1'); // 10 kolom (A-J)
                $sheet->setCellValue('A1', 'LIST ECOSHRIMP MEMBER OF PT. ALTER TRADE INDONESIA 2025 - SIDOARJO');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // 3. Set Judul Tanggal Update
                $sheet->mergeCells('A2:J2');
                // Menggunakan tanggal dinamis
                $updateText = 'Update : ' . Carbon::now()->translatedFormat('F d, Y');
                $sheet->setCellValue('A2', $updateText);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // 4. Atur style Header (sekarang di baris 4)
                $headerRange = 'A4:J4';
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
        // [PERBAIKAN] Data dimulai dari baris 2 (A2) di file blade,
        // yang akan menjadi baris 5 (A5) setelah 3 baris judul ditambahkan.
        // Kita targetkan baris data ASLI dari view, yaitu A2.

        // Baris 1 (A1:J1) adalah header di view.
        // Baris 2 (A2) adalah data pertama di view.
        $dataRange = 'A2:J' . ($sheet->getHighestDataRow());

        return [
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
        ];
    }

    /**
     * Atur lebar kolom
     */
    public function columnWidths(): array
    {
        // Sesuai 10 header baru Anda
        return [
            'A' => 10,  // Reg
            'B' => 10,  // Code
            'C' => 20,  // Subdistrict
            'D' => 25,  // Ponds Name
            'E' => 20,  // Farmer
            'F' => 20,  // Farmer Assistant
            'G' => 20,  // Pond Manager
            'H' => 15,  // Pond Area (Ha)
            'I' => 20,  // Coordinat Location
            'J' => 35,  // Ponds Address
        ];
    }
}
