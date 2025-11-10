<?php

namespace App\Http\Controllers\Inspektur\kesepakatan;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class Kesepakatan1Controller extends Controller
{
    public function index(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan1');
    }

    public function store(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan2.index2');
    }

    // 2
    public function index2(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan2');
    }

    public function store2(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan3.index3');
    }

    // 3
    public function index3(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan3');
    }

    public function store3(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan4.index4');
    }

    // 4
    public function index4(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan4');
    }
    public function store4(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan5.index5');
    }

    // 5
    public function index5(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan5');
    }

    public function store5(Request $request)
    {
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan6.index6');
    }

    // 6
    public function index6(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan6');
    }

    public function store6(Request $request)
    {
        // Validasi WAJIB di backend
    $validatedData = $request->validate([
        'upah_nominal' => 'required',
        'upah_periode' => 'required',
        'persen_udang' => 'nullable|numeric', // 'nullable' berarti boleh kosong
        'persen_ikan' => 'nullable|numeric'
    ]);
        $data_lama = $request->session()->get('kesepakatan_data', []);
        $data_baru = $request->except('_token', 'action');
        $data_lengkap = array_merge($data_lama, $data_baru);
        $request->session()->put('kesepakatan_data', $data_lengkap);

        return redirect()->route('kesepakatan7.index7');
    }


    // 7 (Final Step)
    public function index7(Request $request)
    {
        $data = $request->session()->get('kesepakatan_data', []);
        return view('inspektur.registration.kesepakatan-budidaya.step-kesepakatan.kesepakatan7', compact('data'));
    }
   public function store7(Request $request)
    {
        if ($request->action === 'save') {

            $data_lama = $request->session()->get('kesepakatan_data', []);
            $data_baru = $request->except('_token', 'action');
            $data = array_merge($data_lama, $data_baru);

            //
            // INI KUNCI AGAR PDF TIDAK ERROR SAAT ADA TTD
            //
            Pdf::setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

            // Buat PDF
            $pdf = Pdf::loadView(
                'inspektur.registration.kesepakatan-budidaya.pdf-kesepakatan.index',
                compact('data')
            )->setPaper('a4', 'landscape');

            $request->session()->forget('kesepakatan_data');
            return $pdf->stream('kesepakatan-budidaya.pdf');
        }

        // Ini untuk tombol 'back'
        return redirect()->route('kesepakatan6.index6');
    }
}
//  return redirect()->route('kesempakatan6.index6');
//  //digunaakn untuk tombol bak
