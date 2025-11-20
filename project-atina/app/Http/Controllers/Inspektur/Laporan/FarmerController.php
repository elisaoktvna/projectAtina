<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Exports\FarmerExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $query = Farmer::query();

        // Filter berdasarkan nama petani
        if ($request->filled('search')) {
            $query->where('name_of_farmer', 'like', '%' . $request->search . '%');
        }

        // Ambil jumlah data per halaman (default 10)
        $perPage = $request->get('per_page', 10);

        // Ambil data dengan pagination
        $farmers = $query->latest('created_at')->paginate($perPage);

        return view('inspektur.laporan.petani', compact('farmers'));
    }

    public function exportExcel(Request $request)
    {
        $search = $request->query('search');
        return Excel::download(new FarmerExport($search), 'laporan_petani_'.date('Y-m-d').'.xlsx');
    }
}
