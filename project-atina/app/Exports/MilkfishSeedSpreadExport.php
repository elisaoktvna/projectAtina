<?php

namespace App\Exports;

use App\Models\MilkfishSeedSpread;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class MilkfishSeedSpreadExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents
{
    protected $code;

    // Terima filter 'code' dari Controller
    public function __construct($code)
    {
        $this->code = $code;
    }

    /**
     * Mengambil data dan mengirimkannya ke view
     */
    public function collection()
    {
        // 1. Mulai query dengan semua relasi yang mungkin dibutuhkan
        $query = MilkfishSeedSpread::with([
            'pond.registration',
            'pond.farmer',
            'inspection.inspector'
        ]);

        // 2. Terapkan filter 'code' jika ada
        if (!empty($this->code)) {
            $searchCode = $this->code;
            $query->whereHas('pond', function($q_pond) use ($searchCode) {
                $q_pond->where('code', 'like', '%' . $searchCode . '%');
            });
        }

        // 3. Ambil data
        $spreads = $query->latest('date')->get();

        // 4. Map ke array sederhana untuk menghindari render HTML
        $rows = [];
        foreach ($spreads as $index => $spread) {
            $rows[] = [
                $index + 1,
                $spread->pond?->registration?->reg ?? '-',
                $spread->pond?->code ?? '-',
                $spread->pond?->name_of_farm ?? '-',
                $spread->date ? date('d-m-Y', strtotime($spread->date)) : '-',
                ($spread->type_of_stock ?? '-') . ' (' . ($spread->stock_age ?? 0) . ' hari)',
                $spread->total_release ?? '-',
                $spread->number_of_pond ?? '-',
                $spread->estimated_harvest_kg ?? '-',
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
            'Tipe & Umur (hari)',
            'Jumlah Tebar',
            'Kedokan No.',
            'Estimasi Panen (kg)',
        ];
    }

    /**
     * Menambahkan Judul dan Tanggal di atas tabel
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1, 3); // Tambah 3 baris kosong di baris 1

                // Judul Laporan (9 Kolom: A-I)
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'Laporan Data Tebar Benih Bandeng');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Tanggal Update
                $sheet->mergeCells('A2:I2');
                $updateText = 'Update : ' . Carbon::now()->translatedFormat('d F Y');
                $sheet->setCellValue('A2', $updateText);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Style untuk Header Tabel (sekarang di Baris 4)
                $headerRange = 'A4:I4';
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }

    /**
     * Mengatur style (border) untuk sel data
     */
    public function styles(Worksheet $sheet)
    {
        // Data dimulai dari baris 5 (A5), karena 3 baris judul + 1 baris header
        $dataRange = 'A5:I' . ($sheet->getHighestDataRow());

        return [
            $dataRange => [
                'borders' => [
                    'allBorders' => [ 'borderStyle' => Border::BORDER_THIN ],
                ],
                'alignment' => [ 'vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true ],
            ],
            // Kolom "No." rata tengah
            'A5:A' . ($sheet->getHighestDataRow()) => [
                'alignment' => [ 'horizontal' => Alignment::HORIZONTAL_CENTER ],
            ],
        ];
    }

    /**
     * Mengatur lebar kolom
     */
    public function columnWidths(): array
    {
        // Sesuai 9 header
        return [
            'A' => 5,   // No
            'B' => 10,  // Reg
            'C' => 10,  // Kode
            'D' => 25,  // Nama Tambak
            'E' => 12,  // Tanggal
            'F' => 18,  // Tipe & Umur (hari)
            'G' => 12,  // Jumlah Tebar
            'H' => 12,  // Kedokan No.
            'I' => 15,  // Estimasi Panen (kg)
        ];
    }
}
