<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\MilkfishSeedSpread;
use App\Http\Controllers\Controller;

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
}
