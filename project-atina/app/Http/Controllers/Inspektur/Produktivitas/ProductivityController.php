<?php

namespace App\Http\Controllers\Inspektur\Produktivitas;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductivityController extends Controller
{

    public function index(Request $request)
{
    $query = Pond::where('farm_status', 'active')
        ->with([
            'farmer',
            'subdistrict',
            'village',
            'registration',
            'latestShrimpSeedSpread',
            'latestMilkfishSeedSpread',
            'latestFinishedHarvest'
        ]);

    // ==========================
    // 🔍 1. FILTER SEARCH
    // ==========================
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('code', 'like', "%$search%")
                ->orWhere('name_of_farm', 'like', "%$search%")
                ->orWhereHas('farmer', function ($f) use ($search) {
                    $f->where('name_of_farmer', 'like', "%$search%");
                });
        });
    }

    // ==========================
    // 📍 2. FILTER KABUPATEN
    // ==========================
    if ($request->filled('regency_id')) {
        $query->where('regency_id', $request->regency_id);
    }

    // ==========================
    // 🏠 3. FILTER KECAMATAN
    // ==========================
    if ($request->filled('subdistrict_id')) {
        $query->where('subdistrict_id', $request->subdistrict_id);
    }

    // ==========================
    // 🐟 4. FILTER KOMODITAS
    // ==========================
    if ($request->filled('species')) {
        if ($request->species == 'shrimp') {
            $query->whereHas('latestFinishedHarvest', function ($h) {
                $h->where('species', 'like', '%udang%');
            });
        }

        if ($request->species == 'milkfish') {
            $query->whereHas('latestFinishedHarvest', function ($h) {
                $h->where('species', 'like', '%bandeng%');
            });
        }
    }

    // Ambil data yang sudah difilter
    $ponds = $query->paginate(20)->appends($request->query());

    // ==========================================================
    // === PERHITUNGAN PRODUKTIVITAS (TETAP SAMA)
    // ==========================================================

    foreach ($ponds as $pond) {
        $pond->shrimp_harvest_kg = 0;
        $pond->shrimp_productivity = 0;
        $pond->shrimp_sr = 0;

        $pond->milkfish_harvest_kg = 0;
        $pond->milkfish_productivity = 0;
        $pond->milkfish_sr = 0;

        if ($h = $pond->latestFinishedHarvest) {

            $area = $pond->effective_area > 0 ? $pond->effective_area : 1;

            // ==========================
            // UDANG
            // ==========================
            if (str_contains(strtolower($h->species), 'udang')) {

                $pond->shrimp_harvest_kg = $h->total_kg;
                $pond->shrimp_productivity = $h->total_kg / $area;

                $est_ekor =
                    ($h->size_ll * 15) +
                    ($h->size_l  * 25) +
                    ($h->size_m  * 45) +
                    ($h->size_s  * 70) +
                    ($h->size_ss * 100) +
                    ($h->size_c  * 150);

                if ($pond->latestShrimpSeedSpread && $pond->latestShrimpSeedSpread->total_release > 0) {
                    $sr = ($est_ekor / $pond->latestShrimpSeedSpread->total_release) * 100;
                    $pond->shrimp_sr = min($sr, 100);
                }
            }

            // ==========================
            // BANDENG
            // ==========================
            elseif (str_contains(strtolower($h->species), 'bandeng')) {

                $pond->milkfish_harvest_kg = $h->total_kg;
                $pond->milkfish_productivity = $h->total_kg / $area;

                if ($pond->latestMilkfishSeedSpread && $pond->latestMilkfishSeedSpread->total_release > 0) {
                    $est_ekor = $h->total_kg * 4;
                    $sr = ($est_ekor / $pond->latestMilkfishSeedSpread->total_release) * 100;
                    $pond->milkfish_sr = min($sr, 100);
                }
            }
        }
    }

    return view('inspektur.laporan.produktifitas.index', compact('ponds'));
}

}
