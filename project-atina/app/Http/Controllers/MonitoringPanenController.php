<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonitoringPanenController extends Controller
{
    public function index() {
        return view('inspektur.monitoring.monitoring_panen');
    }

    public function rekappanen() {
        return view('inspektur.rekap_panen.rekap_panen');
    }
}
