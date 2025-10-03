<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Pond;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PondController extends Controller
{
    public function index()
    {
        $ponds = Pond::with(['farmer','subdistrict', 'inspector', 'registration'])->latest()->paginate(10);
        return view('inspektur.laporan.tambak', compact('ponds'));
    }
}
