<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\MilkfishSeedSpread;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MilkfishSeedSpreadExport;

class MilkfishSeedSpreadController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('code');
        $perPage = $request->input('per_page', 10);

        // Mulai query dengan relasi pond & registration
        $query = MilkfishSeedSpread::with(['pond.registration']);

        // Jika ada pencarian berdasarkan kode tambak
        if ($search) {
            $query->whereHas('pond', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%");
            });
        }

        // Gunakan pagination, bukan get()
        $spreads = $query->latest('created_at')->paginate($perPage);

        // Agar parameter search & per_page ikut di link pagination
        $spreads->appends($request->all());

        return view('inspektur.laporan.tebar-benih-bandeng', compact('spreads'));
    }

    public function exportExcel(Request $request)
    {
        // Ambil filter 'code' dari query string, jika ada
        $code = $request->query('code');

        // Siapkan nama file
        $fileName = 'laporan_tebar_bandeng_' . Carbon::now()->format('Y-m-d') . '.xlsx';

        // Panggil class Export dan kirimkan filter 'code'
        return Excel::download(new MilkfishSeedSpreadExport($code), $fileName);
    }
}
