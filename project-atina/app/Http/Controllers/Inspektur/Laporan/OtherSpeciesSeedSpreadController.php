<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\OtherSpeciesSeedSpread;

class OtherSpeciesSeedSpreadController extends Controller
{
    public function index()
    {
        $data = OtherSpeciesSeedSpread::with('pond.registration')->paginate(10);
        return view('inspektur.laporan.tebar-benih-lain', compact('data'));
    }
}
