<?php

namespace App\Http\Controllers\Inspektur;

use App\Models\Subdistrict;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Farmer;
use App\Models\Pond;
use App\Models\Regency;
use App\Models\Village;

class DashboardController extends Controller
{
    public function index(Request $request)
        {
            $totalPetani = Farmer::count();
            $totalTambak = Pond::count();
            $totalArea = Pond::sum('total_area');
            $totalKecamatan = Subdistrict::count();
            $totalDesa = Village::count();

            $laporanKabupaten = Regency::with(['subdistricts.villages.ponds'])
                ->get()
                ->map(function($regency) {
                    return (object)[
                        'regency_name' => $regency->regency_name,
                        'total_petani' => $regency->subdistricts->flatMap->villages->flatMap->ponds->pluck('petani_id')->unique()->count(),
                        'total_tambak' => $regency->subdistricts->flatMap->villages->flatMap->ponds->count(),
                        'total_area' => $regency->subdistricts->flatMap->villages->flatMap->ponds->sum('total_area'),
                    ]; 
                });

            return view('Inspektur.dashboard', compact(
                'totalPetani', 'totalTambak', 'totalArea', 'laporanKabupaten', 'totalKecamatan', 'totalDesa'
            ));
        }
 }

