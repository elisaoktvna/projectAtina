<?php

namespace App\Http\Controllers\Inspektur\kesepakatan;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class Kesepakatan1Controller extends Controller
{
     public function index ()
    {
        return view('inspektur.registration.kesepakatan-budidaya.kesepakatan1');
    }
    public function store(Request $request)
    {

  // Kirim data ke view PDF
        $pdf = Pdf::loadView(
            'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan1-pdf',
        )->setPaper('a4', 'landscape');

        // Stream PDF (tampilkan di browser)
        return $pdf->stream('kesepakatan-budidaya.pdf');
}
}
