<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\OtherSpeciesSeedSpread;
use App\Exports\OtherSpeciesSeedSpreadExport;

class OtherSpeciesSeedSpreadController extends Controller
{
    public function index(Request $request)
    {
        // Ambil kata pencarian dari input form
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);

        // Query utama
        $query = OtherSpeciesSeedSpread::with(['pond.registration']);

        // Filter hanya jika ada keyword
        if (!empty($search)) {
            $query->whereHas('pond', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name_of_farm', 'like', "%{$search}%");
            });
        }

        // Pagination
        $data = $query->latest('created_at')
                      ->paginate($perPage)
                      ->appends($request->all());

        return view('inspektur.laporan.tebar-benih-lain', compact('data'));
    }

    public function exportExcel(Request $request)
    {
        $code = $request->query('code');
        return Excel::download(new OtherSpeciesSeedSpreadExport($code), 'laporan_spesies_lain_'.date('Y-m-d').'.xlsx');
    }
}
