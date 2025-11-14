<?php

namespace App\Http\Controllers\Inspektur;

use Carbon\Carbon;
use App\Models\Pond;
use App\Models\Farmer;
use App\Models\Regency;
use App\Models\Village;
use App\Models\Subdistrict;
use Illuminate\Http\Request;
use App\Models\ShrimpSeedSpread;
use App\Models\MilkfishSeedSpread;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\OtherSpeciesSeedSpread;

class DashboardController extends Controller
{
    public function index(Request $request)
        {
            $totalPetani = Farmer::count();
            $totalTambak = Pond::count();
            $totalArea = Pond::sum('total_area');
            $totalKecamatan = Subdistrict::count();
            $totalDesa = Village::count();
            $bulanIni = Carbon::now()->month;
            $tahunIni = Carbon::now()->year;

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


                // SHRIMP
                $shrimp = ShrimpSeedSpread::selectRaw('DAY(date) as hari, SUM(total_release) as total')
                    ->whereMonth('date', $bulanIni)
                    ->whereYear('date', $tahunIni)
                    ->groupBy('hari')
                    ->orderBy('hari')
                    ->get();

                // MILKFISH
                $milkfish = MilkfishSeedSpread::selectRaw('DAY(date) as hari, SUM(total_release) as total')
                    ->whereMonth('date', $bulanIni)
                    ->whereYear('date', $tahunIni)
                    ->groupBy('hari')
                    ->orderBy('hari')
                    ->get();

                // OTHER SPECIES
                $other = OtherSpeciesSeedSpread::selectRaw('DAY(date) as hari, SUM(total_release) as total')
                    ->whereMonth('date', $bulanIni)
                    ->whereYear('date', $tahunIni)
                    ->groupBy('hari')
                    ->orderBy('hari')
                    ->get();

                    $labels = collect(range(1, 31));

            return view('Inspektur.dashboard', compact(
                'totalPetani', 'totalTambak', 'totalArea', 'laporanKabupaten', 'totalKecamatan', 'totalDesa',
                'shrimp', 'milkfish', 'other', 'labels'
            ));
        }
 }

