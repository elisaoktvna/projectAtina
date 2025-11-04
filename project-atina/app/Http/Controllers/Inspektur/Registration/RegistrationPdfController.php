<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrationPdfController extends Controller
{
    public function preview(Request $request)
    {
        // Ambil semua data dari form (draft)
        $draftData = $request->all();

        // Defaults untuk mencegah "undefined index"
        $defaults = [
            'reg' => 'PREVIEW-' . now()->format('YmdHis'),
            'nama_petani' => null,
            'pemilik_anemer_radio' => null,
            // tambahkan key lain yang sering dipakai di view
        ];

        // Gabungkan defaults -> jika $draftData tidak punya key, default dipakai
        $draftData = array_merge($defaults, $draftData);

        // Buat objek registration agar kompatibel dengan view lama
        $registration = (object) $draftData;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('inspektur.registration.pdf.report', compact('registration', 'draftData'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Pendaftaran_Tambak.pdf');
    }


}
