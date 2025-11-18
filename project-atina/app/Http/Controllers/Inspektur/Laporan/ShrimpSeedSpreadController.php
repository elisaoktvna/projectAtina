<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\ShrimpSeedSpread;
use App\Http\Controllers\Controller;

class ShrimpSeedSpreadController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = 15;

        $query = ShrimpSeedSpread::with(['pond.registration', 'pond.farmer', 'pond.inspector']);

        // Filter pencarian (diletakkan sebelum paginate)
        if ($search) {
            $query->whereHas('pond', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name_of_farm', 'like', "%{$search}%");
            });
        }

        // Urutkan dan paginasi setelah query sudah lengkap
        $spreads = $query->latest('created_at')
                         ->paginate($perPage)
                         ->appends($request->query());

        return view('inspektur.laporan.tebar-benih-windu', compact('spreads'));
    }

}
