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

        // Filter berdasarkan code (jika ada input dari request)
        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        // Ambil data dengan pagination
        $ponds = $query->latest('created_at')->paginate(25);

        // Supaya query param (code) ikut terbawa ke pagination link
        $ponds->appends($request->all());

        return view('inspektur.laporan.master-list', compact('ponds'));
    }
}
