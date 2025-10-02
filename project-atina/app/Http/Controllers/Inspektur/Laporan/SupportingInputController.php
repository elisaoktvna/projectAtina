<?php

namespace App\Http\Controllers\Inspektur\Laporan;

use Illuminate\Http\Request;
use App\Models\SupportingInput;
use App\Http\Controllers\Controller;

class SupportingInputController extends Controller
{
    public function index()
    {
        $data = SupportingInput::orderBy('date', 'desc')->paginate(10);
        return view('inspektur.laporan.bahan-penunjang', compact('data'));
    }
}
