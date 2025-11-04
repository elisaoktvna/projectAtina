<?php

namespace App\Http\Controllers\Inspektur;

use App\Models\Subdistrict;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // $tahun = $request->input('tahun'); // ambil dari select
        // $query = DB::table('ponds')
        //     ->join('subdistricts', 'ponds.subdistrict_id', '=', 'subdistricts.id')
        //     ->join('farmers', 'ponds.farmer_id', '=', 'farmers.id')
        //     ->select(
        //         'subdistricts.id as subdistrict_id',
        //         'subdistricts.subdistrict_name',
        //         DB::raw('COUNT(DISTINCT farmers.id) as total_petani'),
        //         DB::raw('COUNT(ponds.id) as total_tambak'),
        //         DB::raw('COALESCE(SUM(ponds.total_area),0) as total_luas')
        //     )
        //     ->groupBy('subdistricts.id','subdistricts.subdistrict_name')
        //     ->orderBy('subdistricts.subdistrict_name');

        // if ($tahun) {
        //     $query->whereYear('ponds.registration_date', $tahun);
        // }

        // $data = $query->get();

        // Ambil list tahun unik buat dropdown
        // $tahunList = DB::table('ponds')
        //     ->selectRaw('YEAR(registration_date) as tahun')
        //     ->whereNotNull('registration_date')
        //     ->groupBy('tahun')
        //     ->orderBy('tahun', 'desc')
        //     ->pluck('tahun');

        return view('inspektur.dashboard');
    }

    // public function grafikBenih(Request $request)
    // {
    //     $tahun = $request->tahun ?? date('Y');

    //     $data = Subdistrict::select('subdistricts.subdistrict_name')
    //         ->selectRaw('
    //             COALESCE(SUM(shrimp_seed_spreads.total_release),0) as shrimp,
    //             COALESCE(SUM(milkfish_seed_spreads.total_release),0) as milkfish,
    //             COALESCE(SUM(other_species_seed_spreads.total_release),0) as other
    //         ')
    //         ->leftJoin('ponds', 'subdistricts.id', '=', 'ponds.subdistrict_id')
    //         ->leftJoin('shrimp_seed_spreads', function($q) use ($tahun) {
    //             $q->on('ponds.id','=','shrimp_seed_spreads.id_pond')
    //             ->whereYear('shrimp_seed_spreads.date', $tahun);
    //         })
    //         ->leftJoin('milkfish_seed_spreads', function($q) use ($tahun) {
    //             $q->on('ponds.id','=','milkfish_seed_spreads.id_pond')
    //             ->whereYear('milkfish_seed_spreads.date', $tahun);
    //         })
    //         ->leftJoin('other_species_seed_spreads', function($q) use ($tahun) {
    //             $q->on('ponds.id','=','other_species_seed_spreads.id_pond')
    //             ->whereYear('other_species_seed_spreads.date', $tahun);
    //         })
    //         ->groupBy('subdistricts.subdistrict_name')
    //         ->get();

    //     return response()->json($data);

    // } compact('data', 'tahun', 'tahunList')
}
