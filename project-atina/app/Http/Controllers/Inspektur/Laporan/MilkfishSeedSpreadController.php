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
            // Ambil input pencarian dari form (name="search")
            $search = $request->input('search');
            $perPage = $request->input('per_page', 15);

            // Query utama dengan relasi
            $query = MilkfishSeedSpread::with(['pond.registration', 'pond.farmer', 'pond.inspector']);

            // Filter pencarian hanya jika ada keyword
            if (!empty($search)) {
                $query->whereHas('pond', function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name_of_farm', 'like', "%{$search}%");
                });
            }

            // Urutkan dan paginasi
            $spreads = $query->latest('created_at')->paginate($perPage);

            // Biar search & pagination tetap nyambung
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
