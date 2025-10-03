<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\MilkfishSeedSpread;
use App\Http\Controllers\Controller;

class MilkfishSeedSpreadController extends Controller
{
    public function index()
    {
        // Tambahkan .registration untuk memuat relasi bertingkat
        $spreads = MilkfishSeedSpread::with('pond.registration')->latest()->get();
        return view('inspektur.laporan.tebar-benih-bandeng', compact('spreads'));
    }
}
