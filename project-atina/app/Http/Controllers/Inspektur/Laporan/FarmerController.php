<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FarmerController extends Controller
{
     public function index()
    {
        $farmers = Farmer::all();
        return view('inspektur.laporan.petani', compact('farmers'));
    }
}
