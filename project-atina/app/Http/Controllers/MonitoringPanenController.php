<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MonitoringPanenController extends Controller
{
    public function index() {
        return view('inspektur.monitoring.monitoring_panen');
    }

    public function rekappanen() {
        return view('inspektur.rekap_panen.rekap_panen');
    }


     public function preview()
    {
        // hanya load layout kosong
        $pdf = Pdf::loadView('inspektur.monitoring-panen.pdf.v2')
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('Layout-Monitoring-Panen.pdf');
    }
}
