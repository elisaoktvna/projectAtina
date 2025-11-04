<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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
        $farmers->appends($request->all());

        return view('inspektur.laporan.petani', compact('farmers'));
    }
}
