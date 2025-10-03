<?php

namespace App\Http\Controllers\Inspektur\kesepakatan;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class Kesepakatan1Controller extends Controller
{
     public function index ()
    {
        return view('inspektur.Form_Pendaftaran_Tambak.kesepakatan1');
    }
    public function store(Request $request)
    {
     // Kirim ke view PDF
        $pdf = Pdf::loadView('inspektur.pdf.inspeksif2', compact('formData'))
                  ->setPaper('a4', 'portrait'); // ✅ portrait, bukan potrait
     // Stream PDF (tampilkan di browser)
        return $pdf->stream('laporan-inspeksif2.pdf');
}
}
