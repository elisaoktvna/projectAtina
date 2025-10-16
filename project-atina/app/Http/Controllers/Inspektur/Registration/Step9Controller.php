<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan kamu sudah install barryvdh/laravel-dompdf


class Step9Controller extends Controller
{
      public function create()
    {
        return view('inspektur.registration.steps.step9');
    }

    public function preview(Request $request)
    {
        // Ambil semua data form (tidak disimpan ke database)
        $draftData = $request->all();

        // Isi default jika ada data kosong
        $draftData['tanggal'] = $draftData['tanggal'] ?? now()->format('Y-m-d');
        $draftData['inspektur'] = $draftData['inspektur'] ?? 'Belum diisi';

        // Load view PDF untuk step 9
        $pdf = PDF::loadView('inspektur.registration.pdf.step9-pdf', compact('draftData'))
            ->setPaper('A4', 'portrait');

        // Stream agar langsung tampil di browser
        return $pdf->stream('step9-preview.pdf');
    }

    
}
