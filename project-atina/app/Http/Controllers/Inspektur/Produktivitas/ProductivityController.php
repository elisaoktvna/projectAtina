<?php

namespace App\Http\Controllers\Inspektur\Produktivitas;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductivityController extends Controller
{

    public function index()
    {
        $ponds = Pond::where('farm_status', 'active')
            ->with([
                'farmer', 'subdistrict', 'village', 'registration',
                'latestShrimpSeedSpread', 'latestMilkfishSeedSpread',
                'latestFinishedHarvest'
            ])
            ->paginate(20);

        foreach ($ponds as $pond) {
            // --- Inisialisasi Nilai Default 0 ---
            $pond->shrimp_harvest_kg = 0;
            $pond->shrimp_productivity = 0;
            $pond->shrimp_sr = 0;

            $pond->milkfish_harvest_kg = 0;
            $pond->milkfish_productivity = 0;
            $pond->milkfish_sr = 0;

            // Cek apakah tambak ini sudah pernah panen
            if ($h = $pond->latestFinishedHarvest) {
                // Luas efektif (hindari pembagian dengan 0)
                $area = $pond->effective_area > 0 ? $pond->effective_area : 1;

                // ============================================================
                // PERHITUNGAN UDANG (SHRIMP)
                // ============================================================
                if (str_contains(strtolower($h->species), 'udang')) {
                    $pond->shrimp_harvest_kg = $h->total_kg;

                    // 1. Productivity (Kg/Ha)
                    $pond->shrimp_productivity = $h->total_kg / $area;

                    // 2. SR (%) - Menggunakan Estimasi Konversi Size
                    // (Ubah angka ini sesuai standar ATINA jika perlu)
                    $est_ekor = ($h->size_ll * 15) +  // Size LL ~ 15 ekor/kg
                                ($h->size_l  * 25) +  // Size L  ~ 25 ekor/kg
                                ($h->size_m  * 45) +  // Size M  ~ 45 ekor/kg
                                ($h->size_s  * 70) +  // Size S  ~ 70 ekor/kg
                                ($h->size_ss * 100)+  // Size SS ~ 100 ekor/kg
                                ($h->size_c  * 150);  // Curah   ~ 150 ekor/kg

                    // Jika ada data tebar benih, hitung persentasenya
                    if ($pond->latestShrimpSeedSpread && $pond->latestShrimpSeedSpread->total_release > 0) {
                        $sr = ($est_ekor / $pond->latestShrimpSeedSpread->total_release) * 100;
                        $pond->shrimp_sr = min($sr, 100); // Batasi maks 100%
                    }
                }

                // ============================================================
                // PERHITUNGAN BANDENG (MILKFISH)
                // ============================================================
                elseif (str_contains(strtolower($h->species), 'bandeng')) {
                    $pond->milkfish_harvest_kg = $h->total_kg;

                    // 1. Productivity (Kg/Ha)
                    $pond->milkfish_productivity = $h->total_kg / $area;

                    // 2. SR (%) - Estimasi Sederhana
                    // Asumsi rata-rata 1 kg bandeng isi 4 ekor
                    if ($pond->latestMilkfishSeedSpread && $pond->latestMilkfishSeedSpread->total_release > 0) {
                        $est_ekor_bandeng = $h->total_kg * 4;
                        $sr_bandeng = ($est_ekor_bandeng / $pond->latestMilkfishSeedSpread->total_release) * 100;
                        $pond->milkfish_sr = min($sr_bandeng, 100);
                    }
                }
            }
        }

        return view('inspektur.laporan.produktifitas.index', compact('ponds'));
    }
}
