<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class Step2Controller extends Controller
{
    public function create()
    {
        return view('inspektur.registration.steps.step2');
    }

    public function store(Request $request)
    {
        // === VALIDASI INPUT ===
        $validated = $request->validate([
            'q1' => 'required|string',
            'q2' => 'required|string',
            'q3' => 'required|string',
            'q4' => 'required|string',
            'q5' => 'required|string',
            'q6' => 'required|string',
            'q7' => 'required|string',
            'ttd' => 'nullable|string',
        ]);

        // === KEMBALIKAN NOTIF SUKSES DAN ARAHKAN KE STEP 3 ===
        return redirect()->route('registration.step3.create')->with([
            'success' => 'Data berhasil divalidasi. Silakan lanjut ke langkah berikutnya.',
        ]);
    }

    public function preview(Request $request)
    {
        $draftData = $request->all();

        $pdf = Pdf::loadView('inspektur.registration.pdf.step2-pdf', compact('draftData'))
                ->setPaper('A4', 'portrait');

        return $pdf->stream('step2-preview.pdf'); // untuk tampil langsung di browser
        // return $pdf->download('step2-preview.pdf'); // kalau mau langsung download
    }

}
