<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MasterListController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query pond
        $query = Pond::with([
            'farmer',
            'registration',
            'inspector',
            'subdistrict',
            'latestShrimpSeedSpread',
            'latestMilkfishSeedSpread',
            'latestOtherSpeciesSeedSpread',
            'latestSupportingInput',
        ]);

        // Filter berdasarkan code (jika ada)
        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        // Ambil jumlah data per halaman dari request (default 10)
        $perPage = $request->get('per_page', 10);

        // Ambil data dengan pagination dinamis
        $ponds = $query->latest('created_at')->paginate($perPage);

        // Supaya query param (code & per_page) ikut terbawa ke pagination link
        $ponds->appends($request->all());

        return view('inspektur.laporan.master-list', compact('ponds'));
    }
}
