<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Pond;
use App\Exports\PondExport;
use Illuminate\Http\Request;
use App\Exports\PondReportExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class PondController extends Controller
{
    public function index(Request $request)
    {
        // Query data dengan relasi
        $query = Pond::with(['farmer', 'regency', 'subdistrict', 'village', 'inspector', 'registration']);

        // Filter search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                ->orWhere('name_of_farm', 'like', "%{$search}%")
                ->orWhereHas('farmer', function($q2) use ($search) {
                    $q2->where('name_of_farmer', 'like', "%{$search}%");
                });
            });
        }

        // Pagination tetap 10 per halaman, query string search tetap terbawa
        $ponds = $query->paginate(15)->appends($request->query());

        return view('inspektur.laporan.tambak', compact('ponds'));
    }

   public function exportExcel(Request $request)
    {
        // [PERBAIKAN] Ambil 'code' sebagai $search agar logikanya sama
        $search = $request->query('code');
        return Excel::download(new PondExport($search), 'laporan_tambak_'.date('Y-m-d').'.xlsx');
    }
}
