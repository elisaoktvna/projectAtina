<?php

namespace App\Http\Controllers\Inspektur\kesepakatan;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class Kesepakatan1Controller extends Controller
{
     public function index ()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan1');
    }

    public function store(Request $request)
    {
    if ($request->action === 'save') {
    // Kirim data ke view PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan1-pdf',
            )->setPaper('a4', 'landscape');

            // Stream PDF (tampilkan di browser)
            return $pdf->stream('kesepakatan-budidaya.pdf');
    }
    if ($request->action === 'pdf') {
        // Tombol "Next" ditekan → lanjut ke tahap berikut (misalnya ke kesepakatan5)
        return redirect()->route('kesepakatan2.index2');
    }
}

    // 2
    public function index2()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan2');
    }

     public function store2(Request $request)
    {
        if ($request->action === 'save') {
    // Kirim data ke view PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan2-pdf',
            )->setPaper('a4', 'landscape');

            // Stream PDF (tampilkan di browser)
            return $pdf->stream('kesepakatan-budidaya.pdf');
    }
     if ($request->action === 'pdf') {
        // Tombol "Next" ditekan → lanjut ke tahap berikut
        return redirect()->route('kesepakatan3.index3');
    }
}

     // 3
    public function index3()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan3');
    }

      public function store3(Request $request)
    {
        if ($request->action === 'save') {
    // Kirim data ke view PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan3-pdf',
            )->setPaper('a4', 'landscape');

            // Stream PDF (tampilkan di browser)
            return $pdf->stream('kesepakatan-budidaya.pdf');
    }
     if ($request->action === 'pdf') {
        // Tombol "Next" ditekan → lanjut ke tahap berikut
        return redirect()->route('kesepakatan4.index4');
    }
}

     // 4
    public function index4()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan4');
    }
    public function store4(Request $request)
    {
        if ($request->action === 'save') {
    // Kirim data ke view PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan4-pdf',
            )->setPaper('a4', 'landscape');

            // Stream PDF (tampilkan di browser)
            return $pdf->stream('kesepakatan-budidaya.pdf');
    }
     if ($request->action === 'pdf') {
        // Tombol "Next" ditekan → lanjut ke tahap berikut
        return redirect()->route('kesepakatan5.index5');
    }
}

    // 5
    public function index5()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan5');
    }

public function store5(Request $request)
    {
        if ($request->action === 'save') {
    // Kirim data ke view PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan5-pdf',
            )->setPaper('a4', 'landscape');

            // Stream PDF (tampilkan di browser)
            return $pdf->stream('kesepakatan-budidaya.pdf');
    }
     if ($request->action === 'pdf') {
        // Tombol "Next" ditekan → lanjut ke tahap berikut
        return redirect()->route('kesepakatan6.index6');
    }
}

    // 6
    public function index6()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan6');
    }

public function store6(Request $request)
{
    // Ambil data dari form (kalau ada)
    $data = (object)[
        'upah_nominal' => $request->input('upah_nominal'),
        'upah_periode' => $request->input('upah_periode'),
        'persen_udang' => $request->input('persen_udang'),
        'jenis_udang' => $request->input('jenis_udang'),
        'persen_ikan' => $request->input('persen_ikan'),
        'jenis_ikan' => $request->input('jenis_ikan'),
        'lainnya' => $request->input('lainnya'),
    ];

    if ($request->action === 'save') {
        // Generate PDF
        $pdf = Pdf::loadView(
            'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan6-pdf',
            compact('data')
        )->setPaper('a4', 'landscape');

        // Stream PDF (tampilkan di browser)
        return $pdf->stream('kesepakatan-budidaya.pdf');
    }

    if ($request->action === 'pdf') {
        // Tombol "Next" → lanjut ke tahap berikut
        return redirect()->route('kesepakatan7.index7');
    }

}


     // 7
    public function index7()
    {
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan7');
    }

    public function store7(Request $request)
{
    if ($request->action === 'save') {
        // Ambil semua data dari form
        $data = $request->all();

        // Kirim data ke view PDF
        $pdf = Pdf::loadView(
            'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.kesepakatan7-pdf',
            compact('data')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('kesepakatan-budidaya.pdf');
    }

}

}

