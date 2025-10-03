<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\ShrimpSeedSpread;
use App\Http\Controllers\Controller;

class ShrimpSeedSpreadController extends Controller
{
    public function index()
    {
        // Gunakan 'pond.registration' untuk memuat relasi pond DAN relasi registration milik pond
        $spreads = ShrimpSeedSpread::with('pond.registration')->get();

        return view('inspektur.laporan.tebar-benih-windu', compact('spreads'));
    }
}
