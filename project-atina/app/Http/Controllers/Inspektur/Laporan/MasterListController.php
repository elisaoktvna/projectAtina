<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MasterListController extends Controller
{
    public function index()
    {
        // Mengambil data POND sebagai data utama.
        // `with([...])` adalah Eager Loading untuk efisiensi query.
        $ponds = Pond::with([
                        'farmer',
                        'registration',
                        'inspector',
                        'subdistrict',
                        'latestShrimpSeedSpread',
                        'latestMilkfishSeedSpread',
                        'latestOtherSpeciesSeedSpread',
                        'latestSupportingInput',
                    ])
                    ->latest('created_at') // Mengurutkan tambak dari yang terbaru dibuat
                    ->paginate(25); // Menggunakan pagination agar tidak berat

        // Mengirim variabel 'ponds' ke view.
        return view('inspektur.laporan.master-list', compact('ponds'));
    }
}
