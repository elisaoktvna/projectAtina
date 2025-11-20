<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Pond;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\MasterListExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class MasterListController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query pond
        $query = Pond::with([
            'farmer',
            'registration',
            'inspector',
            'regency',
            'subdistrict',
            'village',
            'latestShrimpSeedSpread',
            'latestMilkfishSeedSpread',
            'latestOtherSpeciesSeedSpread',
            'latestSupportingInput',
        ]);

        // Filter berdasarkan code (jika ada)
        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        // Ambil jumlah data per halaman dari request (default 10)
        $perPage = $request->get('per_page', 10);

        // Ambil data dengan pagination dinamis
        $ponds = $query->latest('created_at')->paginate($perPage);

        // Supaya query param (code & per_page) ikut terbawa ke pagination link
        $ponds->appends($request->all());

        return view('inspektur.laporan.master-list', compact('ponds'));
    }

    public function exportExcel(Request $request)
    {
        $code = $request->query('code'); // Ambil filter 'code' dari URL

        return Excel::download(new MasterListExport($code), 'masterlist_'.date('Y-m-d').'.xlsx');
    }

    // --- METHOD BARU UNTUK PDF ---
    public function exportPdf(Request $request)
    {
        // 1. Ambil query yang SAMA PERSIS dengan di collection() export Excel
        $query = Pond::with([
            'registration',
            'farmer',
            'inspector',
            'regency',      // <-- TAMBAHKAN INI
            'subdistrict',
            'village',
            'latestShrimpSeedSpread',
            'latestMilkfishSeedSpread',
            'latestOtherSpeciesSeedSpread',
            'latestSupportingInput'
        ]);

        if ($request->filled('code')) {
             $query->where('code', 'like', '%' . $request->code . '%');
        }

        // 2. Ambil SEMUA data (tanpa paginate)
        $ponds = $query->get();

        // 3. Load view PDF yang sudah kita buat
        $pdf = Pdf::loadView('inspektur.laporan.pdf.masterlist_pdf', compact('ponds'));

        // 4. Atur kertas jadi LANDSCAPE agar muat
        $pdf->setPaper('a4', 'landscape');

        // 5. Download
        return $pdf->download('masterlist_'.date('Y-m-d').'.pdf');
    }

   public function showHistory(Request $request, Pond $pond, $type)
    {
        $query = null;
        $title = 'Riwayat Tebar Benih';
        $pondName = $pond->name_of_farm ?? 'N/A';

        // [PERBAIKAN 1] Ambil 'per_page' dari request, default-nya 15
        $perPage = $request->get('per_page', 15);

        // Tentukan query berdasarkan $type
        switch ($type) {
            case 'shrimp':
                $query = $pond->shrimpSeedSpreads()->latest('date');
                $title = 'Riwayat Tebar Benih Udang (Shrimp) - ' . $pondName;
                break;
            case 'milkfish':
                $query = $pond->milkfishSeedSpreads()->latest('date');
                $title = 'Riwayat Tebar Benih Bandeng (Milkfish) - ' . $pondName;
                break;
            case 'other':
                $query = $pond->otherSpeciesSeedSpreads()->latest('date');
                $title = 'Riwayat Tebar Spesies Lain - ' . $pondName;
                break;
            default:
                abort(404, 'Jenis data tidak valid.');
        }

        // [PERBAIKAN 2] Ambil data dengan pagination dinamis
        $history = $query->paginate($perPage);

        // [PERBAIKAN 3] Pastikan 'per_page' tetap ada di link pagination
        $history->appends($request->all());

        return view('inspektur.laporan.history', compact('pond', 'history', 'title', 'type'));
    }
}
