<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Pond;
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

        // Jika ada pencarian berdasarkan code
        if (!empty($search)) {
            $query->where('code', 'like', '%' . $search . '%');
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
        $code = $request->query('code'); // Ambil filter 'code' dari URL

        return Excel::download(new PondReportExport($code), 'laporan_data_tambak_'.date('Y-m-d').'.xlsx');
    }
}
