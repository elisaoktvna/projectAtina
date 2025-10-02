<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\MilkfishSeedSpread;
use App\Http\Controllers\Controller;

class MilkfishSeedSpreadController extends Controller
{
    public function index()
    {
        $spreads = MilkfishSeedSpread::with('pond')->latest()->get();
        return view('inspektur.laporan.tebar-benih-bandeng', compact('spreads'));
    }
}
