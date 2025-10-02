<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\ShrimpSeedSpread;
use App\Http\Controllers\Controller;

class ShrimpSeedSpreadController extends Controller
{
    public function index()
    {
        $spreads = ShrimpSeedSpread::with('pond')->get();
        return view ('inspektur.laporan.tebar-benih-windu', compact('spreads'));
    }
}
