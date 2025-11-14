<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\MilkfishSeedSpread;
use App\Http\Controllers\Controller;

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
}
