<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan kamu sudah install barryvdh/laravel-dompdf


class Step8Controller extends Controller
{
     public function create()
    {
        return view('inspektur.registration.steps.step8');
    }

    public function preview(Request $request)
    {
        // Ambil semua data form (tidak disimpan ke database)
        $draftData = $request->all();

        // Buat file PDF dari view
        $pdf = PDF::loadView('inspektur.registration.pdf.step8-pdf', compact('draftData'))
            ->setPaper('A4', 'portrait');

        // Tampilkan langsung di browser (preview)
        return $pdf->stream('step8-preview.pdf');
    }
}
