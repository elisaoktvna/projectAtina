<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\ShrimpSeedSpread;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ShrimpSeedSpreadExport;

class ShrimpSeedSpreadController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('code');
        $perPage = $request->input('per_page', 10);

        $query = ShrimpSeedSpread::with(['pond.registration']);

        // 🔍 Filter berdasarkan kode tambak
        if ($search) {
            $query->whereHas('pond', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%");
            });
        }

        // ✅ Gunakan paginate, bukan get()
        $spreads = $query->latest('created_at')->paginate($perPage);

        // Supaya saat pindah halaman, search & per_page tetap terbawa
        $spreads->appends($request->all());

        return view('inspektur.laporan.tebar-benih-windu', compact('spreads'));
    }

    public function exportExcel(Request $request)
    {
        $code = $request->query('code');
        return Excel::download(new ShrimpSeedSpreadExport($code), 'laporan_tebar_windu_'.date('Y-m-d').'.xlsx');
    }
}
