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
        // Ambil parameter pencarian & jumlah data per halaman
        $search = $request->input('code');
        $perPage = $request->input('per_page', 10); // default 10 data per halaman

        // Query data dengan relasi
        $query = Pond::with(['farmer', 'regency', 'subdistrict', 'village', 'inspector', 'registration']);

            if (!empty($search)) {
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

        // Pagination
        $ponds = $query->latest('created_at')->paginate($perPage);

        // Agar query string (search dan per_page) tetap terbawa di pagination
        $ponds->appends($request->all());

        // Kirim ke view
        return view('inspektur.laporan.tambak', compact('ponds'));
    }

   public function exportExcel(Request $request)
    {
        // [PERBAIKAN] Ambil 'code' sebagai $search agar logikanya sama
        $search = $request->query('code');
        return Excel::download(new PondExport($search), 'laporan_tambak_'.date('Y-m-d').'.xlsx');
    }
}
